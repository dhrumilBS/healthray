<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry;

use Duplicator\Core\MigrationMng;
use Duplicator\Core\UniqueId;
use Duplicator\Core\Upgrade\UpgradePlugin;
use Duplicator\Installer\Core\InstState;
use Duplicator\Installer\Utils\Telemetry\TelemetryProtocol;
use Duplicator\Libs\Snap\SnapUtil;
use Duplicator\Libs\Snap\SnapWP;
use Duplicator\Libs\WpUtils\WpDbUtils;
use Duplicator\Models\Storages\AbstractStorageEntity;
use Duplicator\Models\TemplateEntity;
use Duplicator\Package\AutoTune\AutoTuneSessionEntity;
use Duplicator\Package\Create\BuildComponents;
use Duplicator\Package\DupPackage;
use Duplicator\Package\PackageUtils;
use Duplicator\Utils\UsageStatistics\StatsBootstrap;
use Duplicator\Utils\UsageStatistics\StatsUtil;

/**
 * Collects the normalized, telemetry-owned core snapshot fields.
 */
class TelemetrySnapshotData
{
    /** @var int Most entries a list of the snapshot carries */
    const LIST_CAP = 100;

    /**
     * Collect fields that have the same meaning in every plugin variant.
     *
     * @return array<string, mixed>
     */
    public static function collect(): array
    {
        $state       = TelemetryEntity::getInstance();
        $installInfo = UpgradePlugin::getInstallInfo();
        $migrateData = MigrationMng::getMigrationData();
        $theme       = wp_get_theme();

        $data = [
            'identifier'                       => UniqueId::getInstance()->getIdentifier(),
            'plugin'                           => 'dup-' . strtolower(DUPLICATOR____TYPE),
            'plugin_version'                   => DUPLICATOR_VERSION,
            'php_version'                      => SnapUtil::getVersion(phpversion(), 3),
            'wp_version'                       => get_bloginfo('version'),
            'pinstall_date'                    => isset($installInfo['time']) ? date('Y-m-d H:i:s', $installInfo['time']) : null,
            'pinstall_version'                 => $installInfo['version'] ?? null,
            'servertype'                       => StatsUtil::getServerFamily(),
            'db_engine'                        => strtolower(WpDbUtils::getDbEngine()),
            'db_version'                       => WpDbUtils::getVersion(),
            'is_multisite'                     => is_multisite(),
            'sites_count'                      => count(SnapWP::getSitesIds()),
            'user_count'                       => SnapWP::getUsersCount(),
            'timezoneoffset'                   => get_option('gmt_offset'),
            'locale'                           => get_locale(),
            'wp_environment_type'              => wp_get_environment_type(),
            'am_family'                        => StatsUtil::getAmFamily(),
            'themename'                        => $theme->get('Name'),
            'themeversion'                     => $theme->get('Version'),
            'site_size_mb'                     => $state->getSiteSizeMB(),
            'site_num_files'                   => $state->getSiteNumFiles(),
            'site_db_size_mb'                  => $state->getSiteDbSizeMB(),
            'site_db_num_tbl'                  => $state->getSiteDbNumTables(),
            'lifetime_backups_built'           => $state->getBuildCount(),
            'first_backup_date'                => self::dateOrNull($state->getFirstBackupDate()),
            'packages_build_last_date'         => self::dateOrNull($state->getBuildLastDate()),
            'last_backup_local_date'           => self::dateOrNull($state->getLastBackupLocalDate()),
            'last_backup_offsite_date'         => self::dateOrNull($state->getLastBackupOffsiteDate()),
            'packages_build_failed_count'      => $state->getBuildFailedCount(),
            'packages_build_failed_last_date'  => self::dateOrNull($state->getBuildFailedLastDate()),
            'current_backups_count'            => PackageUtils::getNumCompletePackages([DupPackage::getType()]),
            'packages_build_comp_full_count'   => $state->getPackagesBuildCompFullCount(),
            'packages_build_comp_dbonly_count' => $state->getPackagesBuildCompDbOnlyCount(),
            'settings_archive_build_mode'      => StatsUtil::getArchiveBuildMode(),
            'settings_db_build_mode'           => StatsUtil::getDbBuildMode(),
            'settings_usage_enabled'           => StatsBootstrap::isTrackingAllowed(),
            'used_recovery_point_count'        => $state->getUsedRecoveryCount(),
            'is_recovered_site'                => (bool) $migrateData->recoveryMode,
            'is_migrated_site'                 => $migrateData->installType !== InstState::TYPE_NOT_SET,
            'email'                            => get_bloginfo('admin_email'),
            'templates'                        => self::templatesList(),
            'storages'                         => self::storagesList(),
        ];

        $data = array_merge($data, TelemetryProtocol::lastInstallationFields($migrateData), self::collectAutoTuneData());

        return StatsUtil::sanitizeFields($data, [
            'identifier'                      => 'string|max:44',
            'plugin'                          => 'string|max:25',
            'plugin_version'                  => 'string|max:25',
            'php_version'                     => 'string|max:25',
            'wp_version'                      => 'string|max:25',
            'pinstall_date'                   => '?string|max:25',
            'pinstall_version'                => '?string|max:25',
            'servertype'                      => 'string|max:25',
            'db_engine'                       => 'string|max:25',
            'db_version'                      => 'string|max:25',
            'timezoneoffset'                  => 'string|max:10',
            'locale'                          => 'string|max:10',
            'wp_environment_type'             => 'string|max:25',
            'source_identifier'               => 'string|max:44',
            'install_type'                    => 'string|max:25',
            'install_logic_modes'             => 'string|max:100',
            'install_time'                    => 'string|max:25',
            'themename'                       => 'string|max:255',
            'themeversion'                    => 'string|max:25',
            'packages_build_last_date'        => '?string|max:25',
            'first_backup_date'               => '?string|max:25',
            'packages_build_failed_last_date' => '?string|max:25',
            'last_backup_local_date'          => '?string|max:25',
            'last_backup_offsite_date'        => '?string|max:25',
            'autotune_last_date'              => '?string|max:25',
            'email'                           => 'string|max:255',
        ]);
    }

    /**
     * Describe each template, without its name: kind, whether it is a default template or the template of
     * the manual Backups, and the characteristics the template actions report, from the same source.
     *
     * @return string JSON list
     */
    private static function templatesList(): string
    {
        $templates = TemplateEntity::getAll();
        $list      = [];
        foreach (array_slice(is_array($templates) ? $templates : [], 0, self::LIST_CAP) as $template) {
            $fields = TelemetryActions::templateParams($template);
            $entry  = [
                'kind'           => self::templateKind($template),
                'default'        => (bool) $template->is_default,
                'manual'         => (bool) $template->is_manual,
                'components'     => (string) $fields['components'],
                'encrypted'      => (bool) $fields['encrypted'],
                'file_filters'   => (bool) $fields['file_filters'],
                'db_filters'     => (bool) $fields['db_filters'],
                'prefill_basic'  => (bool) $fields['prefill_basic'],
                'prefill_cpanel' => (bool) $fields['prefill_cpanel'],
            ];

            /**
             * The entry of a template in the snapshot list: who owns a characteristic of the template adds it here,
             * under the name its template actions report it with
             *
             * @param array<string,mixed> $entry    Entry with the characteristics already known
             * @param TemplateEntity      $template Template
             */
            $list[] = (array) apply_filters('duplicator_telemetry_snapshot_template', $entry, $template);
        }

        return (string) wp_json_encode($list);
    }

    /**
     * The kind of a template by its components: the core knows a full and a database only template
     *
     * @param TemplateEntity $template Template
     *
     * @return string
     */
    private static function templateKind(TemplateEntity $template): string
    {
        $kind = BuildComponents::getActionFromComponents($template->components) === BuildComponents::COMP_ACTION_DB ? 'dbonly' : 'full';

        /**
         * The kind of a template in telemetry, for the components an addon defines
         *
         * @param string         $kind     Kind the core gives
         * @param TemplateEntity $template Template
         */
        return (string) apply_filters('duplicator_telemetry_template_kind', $kind, $template);
    }

    /**
     * Describe each configured storage, without its name: type, side, state and last successful copy of a Backup.
     * A storage hidden from the customer, such as one of unknown type or the incremental one, is not listed.
     *
     * @return string JSON list
     */
    private static function storagesList(): string
    {
        $storages = AbstractStorageEntity::getAll();
        $storages = array_filter(
            is_array($storages) ? $storages : [],
            fn(AbstractStorageEntity $storage): bool => !$storage::isHidden()
        );
        $state    = TelemetryEntity::getInstance();
        $list     = [];
        foreach (array_slice(array_values($storages), 0, self::LIST_CAP) as $storage) {
            $list[] = [
                'type'              => TelemetryEvents::storageTypeName($storage),
                'local'             => $storage->isLocal(),
                // The outcome of the last check: building the snapshot never contacts a storage
                'valid'             => $state->isStorageValid($storage->getId()),
                'last_success_date' => self::dateOrNull($state->getStorageLastSuccess($storage->getId())),
            ];
        }

        return (string) wp_json_encode($list);
    }

    /**
     * How the last AutoTune session ended and when
     *
     * @return array{autotune_last_status:string,autotune_last_date:?string}
     */
    private static function collectAutoTuneData(): array
    {
        $session = AutoTuneSessionEntity::getInstance();
        switch ($session->getStatus()) {
            case AutoTuneSessionEntity::STATUS_NONE:
                $status = 'never';
                break;
            case AutoTuneSessionEntity::STATUS_RUNNING:
                $status = 'running';
                break;
            default:
                $status = AutoTuneTelemetry::statusSubtype($session->getStatus());
                break;
        }

        return [
            'autotune_last_status' => $status,
            'autotune_last_date'   => self::dateOrNull($session->getEndedAt()),
        ];
    }

    /**
     * Convert a persisted timestamp to the wire date representation.
     *
     * @param int $timestamp Unix timestamp, or zero when never observed
     *
     * @return ?string
     */
    public static function dateOrNull(int $timestamp): ?string
    {
        return $timestamp === 0 ? null : date('Y-m-d H:i:s', $timestamp);
    }
}
