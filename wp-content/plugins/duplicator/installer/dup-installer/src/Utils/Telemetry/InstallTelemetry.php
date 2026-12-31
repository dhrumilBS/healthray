<?php

declare(strict_types=1);

namespace Duplicator\Installer\Utils\Telemetry;

use DUPX_ArchiveConfig;
use DUPX_Ctrl_ajax;
use DUPX_DB;
use Duplicator\Installer\Cli\CliInstaller;
use Duplicator\Installer\Core\InstState;
use Duplicator\Installer\Core\Params\PrmMng;
use Duplicator\Installer\Utils\Log\Log;
use Duplicator\Libs\Snap\SnapDB;
use Duplicator\Libs\Snap\SnapURL;
use Duplicator\Libs\Snap\SnapUtil;
use ErrorException;
use Exception;
use Throwable;
use VendorDuplicator\WpOrg\Requests\Requests;

/**
 * Follows the installation through the installer actions and sends its start and its end as the migration event
 *
 * An installation starts with the first deploy action after the parameters of the first step, and ends once: completed
 * when the site update is done, failed when the installer shows the error that stops it. Its state is the installer
 * parameter PrmMng::PARAM_INSTALL_STATE; the events are built from the installation data when they are sent, only when
 * the Backup descriptor allows it. An installation without an end was abandoned and sends nothing more. Telemetry
 * never changes the outcome of an action: its own failures go to the log only.
 */
final class InstallTelemetry
{
    /** @var string Step of an installer action: before it runs */
    const OUTCOME_BEFORE = 'before';

    /** @var string Step of an installer action: it completed without ending the installation */
    const OUTCOME_SUCCESS = 'success';

    /** @var string Step of an installer action: it completed the installation */
    const OUTCOME_COMPLETED = 'completed';

    /** @var string Step of an installer action: it failed */
    const OUTCOME_FAILURE = 'failure';

    /** @var int Timeout of a request to the worker, in seconds */
    const HTTP_TIMEOUT = 5;

    /** @var int Connection timeout of a request to the worker, in seconds */
    const HTTP_CONNECT_TIMEOUT = 3;

    /** @var int Most redirects of a request to the worker */
    const HTTP_MAX_REDIRECTS = 2;

    /** @var int[] PHP errors that stop the request */
    const FATAL_ERRORS = [
        E_ERROR,
        E_PARSE,
        E_CORE_ERROR,
        E_COMPILE_ERROR,
        E_USER_ERROR,
    ];

    /** @var ?self */
    private static $instance;

    /** @var string Deploy action running in this request, empty when none */
    private $runningAction = '';

    /** @var bool Whether the shutdown check of this request is registered */
    private $shutdownRegistered = false;

    /**
     * Get instance
     *
     * @return self
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Class constructor
     */
    private function __construct()
    {
    }

    /**
     * Start of the installation in progress, in seconds with microseconds; 0 when none started
     *
     * @return float
     */
    public static function getStartedAt(): float
    {
        return self::state()['startedAt'];
    }

    /**
     * Before an installer action: the parameters of the first step leave an open installation unfinished, the first
     * deploy action after them starts a new one
     *
     * @param string $action Installer action
     *
     * @return void
     */
    public function beforeAction(string $action): void
    {
        try {
            if ($action === DUPX_Ctrl_ajax::ACTION_SET_PARAMS_S1 && self::isOpen()) {
                Log::info('INSTALLATION: started again, the previous one is left unfinished');
            }
            self::apply($action, self::OUTCOME_BEFORE);

            if (!self::isDeployAction($action)) {
                return;
            }
            $this->runningAction = $action;
            if (!$this->shutdownRegistered) {
                register_shutdown_function([$this, 'onShutdown']);
                $this->shutdownRegistered = true;
            }
        } catch (Throwable $e) {
            self::logError($e);
        }
    }

    /**
     * After an installer action that completed: the site update that is done completes the installation, a database
     * install that reports an error fails it, as the installer page shows that error without a retry
     *
     * @param string $action Installer action
     * @param mixed  $result Result of the action
     *
     * @return void
     */
    public function afterSuccess(string $action, $result): void
    {
        try {
            $this->runningAction = '';
            if ($action === DUPX_Ctrl_ajax::ACTION_DBINSTALL && is_array($result) && !empty($result['is_error'])) {
                self::apply(
                    $action,
                    self::OUTCOME_FAILURE,
                    new Exception('Database install error: ' . ($result['error_msg'] ?? '')),
                    1
                );
            } elseif ($action === DUPX_Ctrl_ajax::ACTION_WEBSITE_UPDATE && self::isSiteUpdateDone($result)) {
                self::apply($action, self::OUTCOME_COMPLETED);
            } else {
                self::apply($action, self::OUTCOME_SUCCESS);
            }
        } catch (Throwable $e) {
            self::logError($e);
        }
    }

    /**
     * After an installer action that failed: the failure that the installer shows, once the attempts of the action
     * are over, fails the installation
     *
     * @param string    $action  Installer action
     * @param Throwable $failure Cause of the failure
     *
     * @return void
     */
    public function afterFailure(string $action, Throwable $failure): void
    {
        try {
            $this->runningAction = '';
            self::apply($action, self::OUTCOME_FAILURE, $failure, self::attempts());
        } catch (Throwable $e) {
            self::logError($e);
        }
    }

    /**
     * A PHP error that stopped the request fails the deploy action in progress
     *
     * @return void
     */
    public function onShutdown(): void
    {
        if ($this->runningAction === '') {
            return;
        }

        $error = error_get_last();
        if ($error === null || !in_array($error['type'], self::FATAL_ERRORS, true)) {
            return;
        }

        $this->afterFailure(
            $this->runningAction,
            new ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line'])
        );
    }

    /**
     * Next state of the installation after a step of an installer action, and the phase it sends, empty when none
     *
     * @param array{startedAt:float,ended:bool,failedAction:string,failures:int} $state    State of the installation
     * @param string                                                             $action   Installer action
     * @param string                                                             $outcome  One of the OUTCOME_* constants
     * @param int                                                                $attempts Attempts of a deploy action before its failure ends the installation
     * @param float                                                              $now      Current time, in seconds with microseconds
     *
     * @return array{0:array{startedAt:float,ended:bool,failedAction:string,failures:int},1:string}
     */
    public static function transition(array $state, string $action, string $outcome, int $attempts, float $now): array
    {
        $open = $state['startedAt'] > 0 && !$state['ended'];

        if ($action === DUPX_Ctrl_ajax::ACTION_SET_PARAMS_S1) {
            if ($outcome === self::OUTCOME_BEFORE && $state['startedAt'] > 0) {
                return [
                    self::newState(0.0, false),
                    '',
                ];
            }
            return [
                $state,
                '',
            ];
        }

        if (!self::isDeployAction($action)) {
            return [
                $state,
                '',
            ];
        }

        if ($outcome === self::OUTCOME_BEFORE) {
            return $open ? [
                $state,
                '',
            ] : [
                self::newState($now, false),
                TelemetryProtocol::MIGRATION_PHASE_START,
            ];
        }

        if (!$open) {
            return [
                $state,
                '',
            ];
        }

        switch ($outcome) {
            case self::OUTCOME_COMPLETED:
                return [
                    self::newState($state['startedAt'], true),
                    TelemetryProtocol::MIGRATION_PHASE_COMPLETED,
                ];
            case self::OUTCOME_FAILURE:
                $failures = ($state['failedAction'] === $action ? $state['failures'] + 1 : 1);
                if ($failures >= $attempts) {
                    return [
                        self::newState($state['startedAt'], true),
                        TelemetryProtocol::MIGRATION_PHASE_FAILED,
                    ];
                }
                return [
                    self::newState($state['startedAt'], false, $action, $failures),
                    '',
                ];
            default:
                return [
                    $state['failures'] > 0 ? self::newState($state['startedAt'], false) : $state,
                    '',
                ];
        }
    }

    /**
     * Apply a step of an installer action to the installation: save its next state and send the phase it reaches
     *
     * @param string     $action   Installer action
     * @param string     $outcome  One of the OUTCOME_* constants
     * @param ?Throwable $failure  Cause of the failure, null when none
     * @param int        $attempts Attempts of a deploy action before its failure ends the installation
     *
     * @return void
     */
    private static function apply(string $action, string $outcome, ?Throwable $failure = null, int $attempts = 1): void
    {
        $state = self::state();
        [
            $next,
            $phase,
        ]      = self::transition($state, $action, $outcome, $attempts, microtime(true));
        if ($next !== $state) {
            self::setState($next['startedAt'], $next['ended'], $next['failedAction'], $next['failures']);
        }

        switch ($phase) {
            case TelemetryProtocol::MIGRATION_PHASE_START:
                self::send($phase);
                return;
            case TelemetryProtocol::MIGRATION_PHASE_COMPLETED:
                self::send($phase, ['duration' => round(microtime(true) - $next['startedAt'], 2)]);
                return;
            case TelemetryProtocol::MIGRATION_PHASE_FAILED:
                $code = ($failure === null ? 0 : $failure->getCode());
                self::send($phase, [
                    'duration'      => round(microtime(true) - $next['startedAt'], 2),
                    'failure_phase' => $action,
                    'failure_code'  => is_int($code) ? $code : 0,
                    'error_message' => $failure === null ? '' : TelemetryProtocol::fingerprint(
                        self::relativeFile($failure->getFile()),
                        $failure->getLine(),
                        $failure->getMessage()
                    ),
                ]);
                return;
            default:
                return;
        }
    }

    /**
     * Send the migration event of the installation in a phase, when the Backup descriptor allows it
     *
     * @param string               $phase       One of the TelemetryProtocol::MIGRATION_PHASE_* constants
     * @param array<string,scalar> $extraFields Fields of the end
     *
     * @return void
     */
    private static function send(string $phase, array $extraFields = []): void
    {
        $config = DUPX_ArchiveConfig::getInstance();
        if (!$config->telemetryEnabled || strlen($config->sourceIdentifier) === 0 || strlen($config->telemetryUrl) === 0) {
            return;
        }

        $event           = TelemetryProtocol::migrationEvent(InstState::getMigrationData(), $phase);
        $event['fields'] = array_merge($event['fields'], $extraFields);

        $siteUrl = (string) PrmMng::getInstance()->getValue(PrmMng::PARAM_URL_NEW);
        $body    = [
            'identifier'       => $config->sourceIdentifier,
            'site_url'         => $siteUrl,
            'is_local'         => SnapURL::isLocal($siteUrl),
            'variant'          => $config->dup_type,
            'php_version'      => TelemetryProtocol::phpVersion(),
            'wp_version'       => $config->version_wp,
            'db_version'       => self::dbVersion(),
            'web_server'       => TelemetryProtocol::webServer(),
            'server_memory'    => TelemetryProtocol::iniMb('memory_limit'),
            'server_timeout'   => (int) SnapUtil::phpIniGet('max_execution_time', 0, 'int'),
            'plugin_version'   => DUPX_VERSION,
            'protocol_version' => TelemetryProtocol::PROTOCOL_VERSION,
            'timestamp'        => gmdate('c'),
            'events'           => [$event],
        ];

        self::post(rtrim($config->telemetryUrl, '/') . TelemetryProtocol::ROUTE_EVENTS, $body, $phase, $siteUrl);
    }

    /**
     * POST an events payload to the worker and log its answer; a failure is logged only
     *
     * @param string              $url     Address of the route
     * @param array<string,mixed> $body    Payload
     * @param string              $phase   Phase sent, for the log
     * @param string              $siteUrl Address of the installed site, for the user agent
     *
     * @return void
     */
    private static function post(string $url, array $body, string $phase, string $siteUrl): void
    {
        $json = json_encode($body);
        if ($json === false) {
            Log::info('TELEMETRY ' . $phase . ' NOT SENT: the payload can\'t be encoded');
            return;
        }
        Log::info('TELEMETRY ' . $phase . ' PAYLOAD: ' . $json, Log::LV_DEBUG);

        try {
            $response = Requests::post(
                $url,
                [
                    'Content-Type' => 'application/json',
                    'User-Agent'   => 'Duplicator/' . DUPX_VERSION . '; ' . $siteUrl,
                ],
                $json,
                [
                    'timeout'         => self::HTTP_TIMEOUT,
                    'connect_timeout' => self::HTTP_CONNECT_TIMEOUT,
                    'redirects'       => self::HTTP_MAX_REDIRECTS,
                    'verify'          => self::caBundle(),
                ]
            );
            Log::info('TELEMETRY ' . $phase . ' SENT, HTTP ' . $response->status_code);
        } catch (Throwable $e) {
            Log::info('TELEMETRY ' . $phase . ' NOT SENT: ' . $e->getMessage());
        }
    }

    /**
     * CA bundle to verify the worker with: the one PHP is configured with, otherwise the one of the archive
     *
     * @return string|true
     */
    private static function caBundle()
    {
        foreach (['curl.cainfo', 'openssl.cafile'] as $directive) {
            $file = (string) SnapUtil::phpIniGet($directive, '');
            if ($file !== '' && is_readable($file)) {
                return $file;
            }
        }
        return true;
    }

    /**
     * Engine and version of the destination database server, without selecting a database that may not exist yet
     *
     * @return string
     */
    private static function dbVersion(): string
    {
        if (InstState::dbDoNothing()) {
            return 'unknown';
        }

        $params = PrmMng::getInstance();
        $dbh    = DUPX_DB::connect(
            $params->getValue(PrmMng::PARAM_DB_HOST),
            $params->getValue(PrmMng::PARAM_DB_USER),
            $params->getValue(PrmMng::PARAM_DB_PASS)
        );
        if ($dbh === null) {
            return 'unknown';
        }

        try {
            return TelemetryProtocol::dbVersion(SnapDB::getDBEngine($dbh), (string) DUPX_DB::getVersion($dbh));
        } finally {
            mysqli_close($dbh);
        }
    }

    /**
     * State of the installation, from the installer parameter
     *
     * @return array{startedAt:float,ended:bool,failedAction:string,failures:int}
     */
    private static function state(): array
    {
        $state = (array) PrmMng::getInstance()->getValue(PrmMng::PARAM_INSTALL_STATE);
        return [
            'startedAt'    => (float) ($state['startedAt'] ?? 0),
            'ended'        => (bool) ($state['ended'] ?? false),
            'failedAction' => (string) ($state['failedAction'] ?? ''),
            'failures'     => (int) ($state['failures'] ?? 0),
        ];
    }

    /**
     * Save the state of the installation in the installer parameter
     *
     * @param float  $startedAt    Start of the installation, 0 when none started
     * @param bool   $ended        Whether its end was reached
     * @param string $failedAction Deploy action whose last attempt failed
     * @param int    $failures     Consecutive failed attempts of that action
     *
     * @return void
     */
    private static function setState(float $startedAt, bool $ended, string $failedAction = '', int $failures = 0): void
    {
        $params = PrmMng::getInstance();
        $params->setValue(PrmMng::PARAM_INSTALL_STATE, self::newState($startedAt, $ended, $failedAction, $failures));
        $params->save();
    }

    /**
     * State of an installation
     *
     * @param float  $startedAt    Start of the installation, 0 when none started
     * @param bool   $ended        Whether its end was reached
     * @param string $failedAction Deploy action whose last attempt failed
     * @param int    $failures     Consecutive failed attempts of that action
     *
     * @return array{startedAt:float,ended:bool,failedAction:string,failures:int}
     */
    private static function newState(float $startedAt, bool $ended, string $failedAction = '', int $failures = 0): array
    {
        return [
            'startedAt'    => $startedAt,
            'ended'        => $ended,
            'failedAction' => $failedAction,
            'failures'     => $failures,
        ];
    }

    /**
     * Whether an installation started and did not reach its end
     *
     * @return bool
     */
    private static function isOpen(): bool
    {
        $state = self::state();
        return $state['startedAt'] > 0 && !$state['ended'];
    }

    /**
     * Whether the result of the site update says it is done
     *
     * @param mixed $result Result of the site update action
     *
     * @return bool
     */
    private static function isSiteUpdateDone($result): bool
    {
        $report = (is_array($result) && is_array($result['step3'] ?? null)) ? $result['step3'] : [];
        return (int) ($report['chunk'] ?? 0) !== 1 && (int) ($report['pass'] ?? 0) === 1;
    }

    /**
     * Attempts of a deploy action before its failure is the one the installer shows: those of the installer page, the
     * first one on the command line
     *
     * @return int
     */
    private static function attempts(): int
    {
        return CliInstaller::isActive() ? 1 : DUPX_Ctrl_ajax::DEPLOY_ATTEMPTS;
    }

    /**
     * Whether an action is a step of the installation
     *
     * @param string $action Installer action
     *
     * @return bool
     */
    private static function isDeployAction(string $action): bool
    {
        return in_array(
            $action,
            [
                DUPX_Ctrl_ajax::ACTION_DB_GUNZIP,
                DUPX_Ctrl_ajax::ACTION_EXTRACTION,
                DUPX_Ctrl_ajax::ACTION_DBINSTALL,
                DUPX_Ctrl_ajax::ACTION_WEBSITE_UPDATE,
            ],
            true
        );
    }

    /**
     * File of a failure relative to the installer folder, whose name changes with the installation, or its base name
     *
     * @param string $file File path
     *
     * @return string
     */
    private static function relativeFile(string $file): string
    {
        $file = str_replace('\\', '/', $file);
        $root = str_replace('\\', '/', DUPX_INIT) . '/';
        if (strpos($file, $root) === 0) {
            return 'dup-installer/' . substr($file, strlen($root));
        }
        return basename($file);
    }

    /**
     * Log a failure of the telemetry, which never stops the installation
     *
     * @param Throwable $e Failure
     *
     * @return void
     */
    private static function logError(Throwable $e): void
    {
        try {
            Log::info('TELEMETRY ERROR: ' . $e->getMessage());
        } catch (Throwable $logError) {
            // The log can be the problem itself
        }
    }
}
