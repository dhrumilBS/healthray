<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry\Actions;

use Duplicator\Core\Exceptions\DupliException;
use Duplicator\Core\Models\Api\EntityApiException;
use Duplicator\Core\Requester;
use Duplicator\Models\ActivityLog\AbstractLogEvent;
use Duplicator\Models\Storages\AbstractStorageAdapter;
use Duplicator\Utils\Logging\DupLog;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryClient;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryEvents;
use ErrorException;
use Throwable;

/**
 * Tracks the actions of the plugin for telemetry. Every execution of an action is counted by how it
 * ended and, when a failure stopped it, leaves that one error. Actions are designed
 * not to contain one another: only one runs at a time.
 * Tracking never changes the outcome of the action it observes.
 */
class ActionTracker
{
    const CRON_HOOK = 'duplicator_telemetry_actions_cron';

    const OUTCOME_OK      = 'ok';
    const OUTCOME_FAILED  = 'failed';
    const OUTCOME_HANDLED = 'handled';

    /** @var int Position of the numeric free field with the peak memory, in MB, of a request stopped by a fatal error: the last one */
    const PEAK_MEMORY_FIELD = ActionDefinition::MAX_NUMBER_FIELDS - 1;

    /** @var ?array{action:ActionDefinition,origin:string,params:array<string,mixed>,start:float,cause:?array<string,mixed>} Action in progress */
    private static $current;
    /** @var array<string,ActionDefinition> Declared actions, by key */
    private static $definitions = [];
    /** @var ?ActionStore */
    private static $store;
    /** @var bool */
    private static $shutdownRegistered = false;

    /**
     * Declare an action and the names of its free fields. An action used without being declared has none.
     *
     * @param string   $action       Action key, as object.verb
     * @param string[] $textFields   Names of the text parameters with few possible values, counted by value
     * @param string[] $numberFields Names of the numeric parameters, sent only with an error
     *
     * @return void
     */
    public static function define(string $action, array $textFields = [], array $numberFields = []): void
    {
        self::$definitions[$action] = new ActionDefinition($action, $textFields, $numberFields);
    }

    /**
     * Whether an action was declared
     *
     * @param string $action Action key
     *
     * @return bool
     */
    public static function isDefined(string $action): bool
    {
        return isset(self::$definitions[$action]);
    }

    /**
     * Run an operation that reports how it ended without throwing, such as a test that returns false, as an action:
     * $failureOf tells from its result the failure that stopped it. A thrown failure is recorded and rises.
     * Failures of the storage operations in between are kept as its cause.
     *
     * @template T
     *
     * @param string                                             $action    Action key
     * @param callable():T                                       $operation What the action does
     * @param callable(T):?Throwable                             $failureOf The failure a result means, null for a success
     * @param array<string,mixed>|callable():array<string,mixed> $params    Parameters, or a function returning them
     * @param mixed                                              $context   What the action works on, given to who adds parameters
     *
     * @return T
     */
    public static function runChecked(string $action, callable $operation, callable $failureOf, $params = [], $context = null)
    {
        if (!self::begin($action, $params, $context)) {
            return $operation();
        }

        try {
            $result = $operation();
        } catch (Throwable $failure) {
            self::end($failure);
            throw $failure;
        }

        try {
            $failure = $failureOf($result);
        } catch (Throwable $e) {
            // The result goes back unchanged; only this execution is not tracked
            self::$current = null;
            DupLog::traceException($e, 'Telemetry action outcome not read: ' . $action);
            return $result;
        }
        self::end($failure);

        return $result;
    }

    /**
     * Run a callback as an action: count it and, when a failure stops it, record the failure and let it rise.
     *
     * @template T
     *
     * @param string                                             $action   Action key
     * @param callable():T                                       $callback What the action does
     * @param array<string,mixed>|callable():array<string,mixed> $params   Parameters, or a function returning them, by the names the action declares
     * @param mixed                                              $context  What the action works on, such as an entity, given to who adds parameters
     *
     * @return T
     */
    public static function run(string $action, callable $callback, $params = [], $context = null)
    {
        return self::runChecked($action, $callback, static fn($result): ?Throwable => null, $params, $context);
    }

    /**
     * Run a part of an action whose success is known only later: a failure that stops it is one failed
     * execution of the action and rises, a completed call counts nothing. count() counts the success when it happens.
     *
     * @template T
     *
     * @param string                                             $action   Action key
     * @param callable():T                                       $callback The part of the action
     * @param array<string,mixed>|callable():array<string,mixed> $params   Parameters, or a function returning them
     * @param mixed                                              $context  What the action works on, given to who adds parameters
     *
     * @return T
     */
    public static function watch(string $action, callable $callback, $params = [], $context = null)
    {
        try {
            return $callback();
        } catch (Throwable $failure) {
            self::fail($action, $failure, $params, $context);
            throw $failure;
        }
    }

    /**
     * Count one successful execution of an action that completed elsewhere.
     *
     * @param string                                             $action  Action key
     * @param array<string,mixed>|callable():array<string,mixed> $params  Parameters, or a function returning them
     * @param mixed                                              $context What the action works on, given to who adds parameters
     *
     * @return void
     */
    public static function count(string $action, $params = [], $context = null): void
    {
        if (self::begin($action, $params, $context)) {
            self::end();
        }
    }

    /**
     * Count one execution of an action that a failure stopped elsewhere.
     *
     * @param string                                             $action  Action key
     * @param Throwable                                          $failure The failure that stopped it
     * @param array<string,mixed>|callable():array<string,mixed> $params  Parameters, or a function returning them
     * @param mixed                                              $context What the action works on, given to who adds parameters
     *
     * @return void
     */
    public static function fail(string $action, Throwable $failure, $params = [], $context = null): void
    {
        if (self::begin($action, $params, $context)) {
            self::end($failure);
        }
    }

    /**
     * A storage operation failed without stopping anything. It is not an error by itself: it is kept as
     * the original cause in case a failure then stops the action in progress.
     *
     * @param AbstractStorageAdapter $adapter   Adapter of the storage
     * @param string                 $operation Name of the failed operation
     * @param DupliException         $failure   The classified failure
     *
     * @return void
     */
    public static function onStorageOperationFailed(AbstractStorageAdapter $adapter, string $operation, DupliException $failure): void
    {
        try {
            if (self::$current !== null && self::$current['cause'] === null) {
                self::$current['cause'] = self::errorFields($failure, $operation);
            }
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry storage failure not kept');
        }
    }

    /**
     * Send the rows of the period, then start a new one. A failed send keeps the rows for the next try.
     *
     * @return void
     */
    public static function cronSend(): void
    {
        try {
            if (!TelemetryClient::isEnabled()) {
                return;
            }

            $store = self::getStore();
            $store->persist();
            foreach (array_chunk($store->getEvents(), TelemetryEvents::EVENT_CAP) as $chunk) {
                if (!TelemetryEvents::sendBatch($chunk)) {
                    return;
                }
            }
            $store->startNewPeriod();
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry action rows not sent');
        }
    }

    /**
     * Close what the request left open and write what it collected. A fatal error fails the action
     * in progress; an exit without one, such as a response that ends the request, completes it.
     *
     * @return void
     */
    public static function onShutdown(): void
    {
        try {
            if (self::$current !== null) {
                $error = error_get_last();
                $fatal = $error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true);
                if ($fatal) {
                    self::$current['params']['peak_memory'] = memory_get_peak_usage(true) / MB_IN_BYTES;
                    self::end(new ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']));
                } else {
                    self::end();
                }
            }
            self::getStore()->persist();
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry action rows not saved');
        }
    }

    /**
     * Drop every stored row, as when usage tracking is turned off.
     *
     * @return void
     */
    public static function clear(): void
    {
        self::$current = null;
        self::getStore()->clear();
    }

    /**
     * @return ActionStore
     */
    public static function getStore(): ActionStore
    {
        if (self::$store === null) {
            self::$store = new ActionStore();
        }

        return self::$store;
    }

    /**
     * Open an action. False when telemetry is off or tracking failed: the action then runs untracked.
     *
     * @param string                                             $action  Action key
     * @param array<string,mixed>|callable():array<string,mixed> $params  Parameters, or a function returning them
     * @param mixed                                              $context What the action works on, given to who adds parameters
     *
     * @return bool
     */
    private static function begin(string $action, $params, $context = null): bool
    {
        try {
            if (!TelemetryClient::isEnabled()) {
                return false;
            }
            if (is_callable($params)) {
                $params = $params();
            }
            /**
             * Parameters of an execution of a telemetry action. An addon adds here the ones it owns,
             * by the names the action declares; a parameter nobody gives stays empty.
             *
             * @param array<string,mixed> $params  Parameters of the execution
             * @param string              $action  Action key
             * @param mixed               $context What the action works on, such as an entity
             */
            $params = (array) apply_filters('duplicator_telemetry_action_params', $params, $action, $context);

            $definition = self::$definitions[$action] ?? new ActionDefinition($action);
            /**
             * Names of the text free fields of a telemetry action, in the order of their position. Who owns a
             * parameter of the action adds its name here, after the declared ones, and gives its value on
             * duplicator_telemetry_action_params.
             *
             * @param string[] $textFields Names of the text parameters the action declares
             * @param string   $action     Action key
             */
            $textFields = array_values((array) apply_filters('duplicator_telemetry_action_fields', $definition->getTextFields(), $action));
            if ($textFields !== $definition->getTextFields()) {
                $definition = new ActionDefinition($action, $textFields, $definition->getNumberFields());
            }

            self::$current = [
                'action' => $definition,
                'origin' => self::getOrigin(),
                'params' => $params,
                'start'  => microtime(true),
                'cause'  => null,
            ];
            self::registerShutdown();

            return true;
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry action not tracked: ' . $action);
            return false;
        }
    }

    /**
     * Close the action in progress and collect how it ended. A request that was not valid is not an
     * execution: it is neither counted nor an error, unless a storage operation failed before it was refused.
     *
     * @param ?Throwable $failure The failure that stopped the action, null when it completed
     *
     * @return void
     */
    private static function end(?Throwable $failure = null): void
    {
        try {
            $frame         = self::$current;
            self::$current = null;
            if ($frame === null || ($failure !== null && self::isInvalidRequest($failure) && $frame['cause'] === null)) {
                return;
            }

            $outcome = self::OUTCOME_OK;
            $error   = null;
            if ($failure !== null) {
                // The original cause says more than the failure it led to
                $error   = $frame['cause'] ?? self::errorFields($failure, '');
                $outcome = $error['severity'] === TelemetryEvents::SEVERITY_HANDLED ? self::OUTCOME_HANDLED : self::OUTCOME_FAILED;
            }

            $numbers = $frame['action']->numberValues($frame['params']);
            if (isset($frame['params']['peak_memory'])) {
                $numbers[self::PEAK_MEMORY_FIELD] = round((float) $frame['params']['peak_memory'], 1);
            }
            self::getStore()->add(
                $frame['action']->getKey(),
                $frame['origin'],
                $frame['action']->textValues($frame['params']),
                $numbers,
                $outcome,
                $error,
                microtime(true) - $frame['start']
            );
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry action outcome not collected');
        }
    }

    /**
     * @param Throwable $failure   A failure
     * @param string    $operation Technical operation that failed
     *
     * @return array{failure_code:int,severity:string,error_message:string,operation:string}
     */
    private static function errorFields(Throwable $failure, string $operation): array
    {
        $fields = TelemetryEvents::buildFailureFields($failure, '', '');

        return [
            'failure_code'  => (int) $fields['failure_code'],
            'severity'      => (string) $fields['severity'],
            'error_message' => (string) $fields['error_message'],
            'operation'     => $operation,
        ];
    }

    /**
     * Whether a failure only says the request was not valid, such as a missing field or an item that does not exist.
     *
     * @param Throwable $failure A failure
     *
     * @return bool
     */
    private static function isInvalidRequest(Throwable $failure): bool
    {
        if ($failure instanceof EntityApiException) {
            return $failure->getErrorCode() !== EntityApiException::CODE_FAILED;
        }

        return $failure instanceof DupliException && $failure->getCode() === DupliException::CODE_INVALID_REQUEST;
    }

    /**
     * @return void
     */
    private static function registerShutdown(): void
    {
        if (!self::$shutdownRegistered) {
            self::$shutdownRegistered = true;
            register_shutdown_function([self::class, 'onShutdown']);
        }
    }

    /**
     * Who asked for the action: the type an entry point set, otherwise the plugin itself in a
     * scheduled task or a request without a logged-in user, and the admin pages elsewhere.
     *
     * @return string One of the Requester::TYPE_* constants
     */
    private static function getOrigin(): string
    {
        if (AbstractLogEvent::getCurrentVia() !== '') {
            return AbstractLogEvent::getCurrentVia();
        }

        return wp_doing_cron() || !is_user_logged_in() ? Requester::TYPE_SYSTEM : Requester::TYPE_UI;
    }
}
