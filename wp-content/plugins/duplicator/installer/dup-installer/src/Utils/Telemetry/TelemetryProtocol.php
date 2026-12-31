<?php

declare(strict_types=1);

namespace Duplicator\Installer\Utils\Telemetry;

use Duplicator\Installer\Core\InstState;
use Duplicator\Installer\Models\MigrateData;
use Duplicator\Installer\Package\PComponents;
use Duplicator\Libs\Snap\SnapServer;
use Duplicator\Libs\Snap\SnapUtil;

/**
 * The telemetry protocol shared by the plugin and the installer: its definitions and the values both build the same
 * way. When and how each one sends stays in its own code.
 */
final class TelemetryProtocol
{
    /** @var int Version of the wire protocol, bumped when the shape of an event or the meaning of a field changes */
    const PROTOCOL_VERSION = 7;

    const ROUTE_SNAPSHOT = '/snapshot';
    const ROUTE_EVENTS   = '/events';
    const ROUTE_NUDGES   = '/nudges';

    /** @var string Event of an installation, from its start to the first login on the installed site */
    const EVENT_MIGRATION = 'migration';

    /** @var string The installer started the installation */
    const MIGRATION_PHASE_START = 'start';
    /** @var string The installer completed the installation */
    const MIGRATION_PHASE_COMPLETED = 'completed';
    /** @var string The installer showed the error that stopped the installation */
    const MIGRATION_PHASE_FAILED = 'failed';
    /** @var string The plugin of the installed site saw the first login */
    const MIGRATION_PHASE_FIRST_LOGIN = 'first_login';

    /** @var int Bytes in a megabyte */
    private const MB_IN_BYTES = 1048576;

    /**
     * Migration event of an installation in one of its phases, with the install type as its sub type
     *
     * @param MigrateData $data  Migration data of the installation
     * @param string      $phase One of the MIGRATION_PHASE_* constants
     *
     * @return array{event_type:string,event_sub_type:string,fields:array<string,scalar>}
     */
    public static function migrationEvent(MigrateData $data, string $phase): array
    {
        $fields  = self::migrationFields($data, $phase);
        $subType = (string) $fields['install_type'];
        unset($fields['install_type']);

        return [
            'event_type'     => self::EVENT_MIGRATION,
            'event_sub_type' => $subType,
            'fields'         => $fields,
        ];
    }

    /**
     * Fields of the migration event of an installation in one of its phases; `install_type` is the sub type of the event
     *
     * @param MigrateData $data  Migration data of the installation
     * @param string      $phase One of the MIGRATION_PHASE_* constants
     *
     * @return array<string,scalar>
     */
    public static function migrationFields(MigrateData $data, string $phase): array
    {
        return [
            'install_type'          => self::installTypeName($data->installType),
            'phase'                 => $phase,
            'source_identifier'     => (string) $data->sourceIdentifier,
            'install_started_at'    => (float) $data->installStartedAt,
            'source_plugin'         => (string) $data->plugin,
            'source_plugin_version' => (string) $data->installerVersion,
            'logic_modes'           => self::logicModeNames($data->logicModes),
            'template'              => self::templateName($data->template),
            'archive_type'          => (string) $data->archiveType,
            'components'            => self::componentNames($data->components),
            'restore_backup_mode'   => (bool) $data->restoreBackupMode,
            'source_phpv'           => SnapUtil::getVersion($data->phpVersion, 3),
            'target_phpv'           => SnapUtil::getVersion((string) phpversion(), 3),
            'site_size'             => round((float) $data->siteSize / self::MB_IN_BYTES, 2),
            'site_files_count'      => (int) $data->siteNumFiles,
            'site_db_size'          => round((float) $data->siteDbSize / self::MB_IN_BYTES, 2),
            'site_db_tables_count'  => (int) $data->siteDBNumTables,
        ];
    }

    /**
     * The last installation of a site, as its snapshot sends it, kept until the next one: empty values on a site never
     * installed from a Backup
     *
     * @param MigrateData $data Migration data of the site
     *
     * @return array{source_identifier:string,install_type:string,install_logic_modes:string,install_time:string}
     */
    public static function lastInstallationFields(MigrateData $data): array
    {
        if ($data->installType === InstState::TYPE_NOT_SET) {
            return [
                'source_identifier'   => '',
                'install_type'        => '',
                'install_logic_modes' => '',
                'install_time'        => '',
            ];
        }
        return [
            'source_identifier'   => (string) $data->sourceIdentifier,
            'install_type'        => self::installTypeName($data->installType),
            'install_logic_modes' => self::logicModeNames($data->logicModes),
            'install_time'        => (string) $data->installTime,
        ];
    }

    /**
     * Telemetry names of package components, comma separated
     *
     * @param string[] $components Package components, PComponents::COMP_* values
     *
     * @return string
     */
    public static function componentNames(array $components): string
    {
        $names = [
            PComponents::COMP_DB             => 'db',
            PComponents::COMP_CORE           => 'core',
            PComponents::COMP_PLUGINS        => 'plugins',
            PComponents::COMP_PLUGINS_ACTIVE => 'plugins_active',
            PComponents::COMP_THEMES         => 'themes',
            PComponents::COMP_THEMES_ACTIVE  => 'themes_active',
            PComponents::COMP_UPLOADS        => 'uploads',
            PComponents::COMP_OTHER          => 'other',
        ];

        $result = [];
        foreach ($components as $component) {
            if (isset($names[$component])) {
                $result[] = $names[$component];
            }
        }
        return implode(',', $result);
    }

    /**
     * Identify a failure by its location and a digest of its message, never by its text: `<file>:<line>:<hash>`
     *
     * Only the first line of the message is hashed: throw sites put variable detail on the following lines so it
     * stays in logs without fragmenting the fingerprint.
     *
     * @param string $file    File of the failure, already made relative by the caller
     * @param int    $line    Line of the failure
     * @param string $message Raw message of the failure
     *
     * @return string
     */
    public static function fingerprint(string $file, int $line, string $message): string
    {
        $firstLine = substr($message, 0, strcspn($message, "\r\n"));

        return $file . ':' . $line . ':' . sha1(self::normalizeMessage($firstLine));
    }

    /**
     * PHP version of the environment block: `<version>|<os>`
     *
     * @return string
     */
    public static function phpVersion(): string
    {
        return SnapUtil::getVersion((string) phpversion(), 3) . '|' . strtolower(PHP_OS);
    }

    /**
     * Web server of the environment block: the family with its short version, such as `apache/2.4`, or the family alone
     * when the server exposes no version
     *
     * @return string
     */
    public static function webServer(): string
    {
        $parsed = SnapServer::parseServerSoftware(SnapServer::getServerSoftware());
        return $parsed['version'] === '' ? $parsed['family'] : $parsed['family'] . '/' . $parsed['version'];
    }

    /**
     * Database of the environment block: `<engine>_<major.minor>`, the engine alone when the version is unknown
     *
     * @param string $engine  Database engine, such as mysql or mariadb
     * @param string $version Database server version, empty or 0 when unknown
     *
     * @return string
     */
    public static function dbVersion(string $engine, string $version): string
    {
        $engine  = strtolower($engine);
        $version = SnapUtil::getVersion($version, 2);
        if ($engine === '') {
            return 'unknown';
        }

        return ($version === '' || $version === '0') ? $engine : $engine . '_' . $version;
    }

    /**
     * A PHP ini byte size directive in MB; unlimited or empty is 0
     *
     * @param string $directive Ini directive name
     *
     * @return float
     */
    public static function iniMb(string $directive): float
    {
        $raw = (string) SnapUtil::phpIniGet($directive, '');
        if ($raw === '' || (int) $raw < 0) {
            return 0.0;
        }

        $bytes = (float) SnapUtil::convertToBytes($raw);
        return $bytes <= 0 ? 0.0 : round($bytes / self::MB_IN_BYTES, 2);
    }

    /**
     * Normalize a message so that the same kind of failure gives the same text whatever paths and numbers it carries
     *
     * Every path-like token, POSIX or Windows, absolute or relative, becomes `<path>`, then every remaining number
     * becomes `<num>`, so no absolute path ever reaches the hash input.
     *
     * @param string $message Raw message
     *
     * @return string Normalized message, never sent as it is, only hashed
     */
    private static function normalizeMessage(string $message): string
    {
        $message = str_replace('\\', '/', $message);

        // A run of path segments needs at least one slash, so plain words are left untouched
        $message = preg_replace('#[A-Za-z]:/[^\s\'"]*|/?(?:[^\s/\'"]+/)+[^\s/\'"]*#', '<path>', $message);

        return (string) preg_replace('/\d+/', '<num>', (string) $message);
    }

    /**
     * Telemetry name of an install type
     *
     * @param int $type One of the InstState::TYPE_* constants
     *
     * @return string
     */
    private static function installTypeName($type): string
    {
        switch ($type) {
            case InstState::TYPE_SINGLE:
                return 'single';
            case InstState::TYPE_STANDALONE:
                return 'standalone';
            case InstState::TYPE_MSUBDOMAIN:
                return 'msubdomain';
            case InstState::TYPE_MSUBFOLDER:
                return 'msubfolder';
            case InstState::TYPE_SINGLE_ON_SUBDOMAIN:
                return 'single_on_subdomain';
            case InstState::TYPE_SINGLE_ON_SUBFOLDER:
                return 'single_on_subfolder';
            case InstState::TYPE_SUBSITE_ON_SUBDOMAIN:
                return 'subsite_on_subdomain';
            case InstState::TYPE_SUBSITE_ON_SUBFOLDER:
                return 'subsite_on_subfolder';
            case InstState::TYPE_RBACKUP_SINGLE:
                return 'rbackup_single';
            case InstState::TYPE_RBACKUP_MSUBDOMAIN:
                return 'rbackup_msubdomain';
            case InstState::TYPE_RBACKUP_MSUBFOLDER:
                return 'rbackup_msubfolder';
            case InstState::TYPE_RECOVERY_SINGLE:
                return 'recovery_single';
            case InstState::TYPE_RECOVERY_MSUBDOMAIN:
                return 'recovery_msubdomain';
            case InstState::TYPE_RECOVERY_MSUBFOLDER:
                return 'recovery_msubfolder';
            default:
                return 'not_set';
        }
    }

    /**
     * Telemetry names of the logic modes of an installation, comma separated
     *
     * @param string[] $modes InstState::LOGIC_MODE_* values
     *
     * @return string
     */
    private static function logicModeNames(array $modes): string
    {
        $names = [
            InstState::LOGIC_MODE_IMPORT         => 'IMPORT',
            InstState::LOGIC_MODE_RECOVERY       => 'RECOVERY',
            InstState::LOGIC_MODE_CLASSIC        => 'CLASSIC',
            InstState::LOGIC_MODE_OVERWRITE      => 'OVERWRITE',
            InstState::LOGIC_MODE_BRIDGE         => 'BRIDGE',
            InstState::LOGIC_MODE_RESTORE_BACKUP => 'RESTORE',
            InstState::LOGIC_MODE_CLI            => 'CLI',
            InstState::LOGIC_MODE_STAGING        => 'STAGING',
        ];

        $result = [];
        foreach ($modes as $mode) {
            if (isset($names[$mode])) {
                $result[] = $names[$mode];
            }
        }
        return implode(',', $result);
    }

    /**
     * Telemetry name of an installer template
     *
     * @param string $template Installer template
     *
     * @return string
     */
    private static function templateName($template): string
    {
        switch ($template) {
            case 'base':
                return 'CLASSIC_BASE';
            case 'import-base':
                return 'IMPORT_BASE';
            case 'import-advanced':
                return 'IMPORT_ADV';
            case 'recovery':
                return 'RECOVERY';
            case 'default':
            default:
                return 'CLASSIC_ADV';
        }
    }
}
