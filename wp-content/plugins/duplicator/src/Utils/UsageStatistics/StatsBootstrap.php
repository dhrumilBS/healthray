<?php

namespace Duplicator\Utils\UsageStatistics;

use Duplicator\Models\ActivityLog\LogEventBackupCreate;
use Duplicator\Models\DynamicGlobalEntity;
use Duplicator\Models\Storages\AbstractStorageEntity;
use Duplicator\Package\AbstractPackage;
use Duplicator\Package\Create\BuildComponents;
use Duplicator\Utils\CronUtils;
use Duplicator\Utils\Logging\DupLog;
use Duplicator\Utils\UsageStatistics\Telemetry\Actions\ActionTracker;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryActions;
use Duplicator\Utils\UsageStatistics\Telemetry\AutoTuneTelemetry;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryClient;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryEvents;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryNudges;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetrySnapshot;
use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryEntity;
use Throwable;

/**
 * Bootstraps the usage-tracking consent gate and the telemetry subsystem:
 * hook registration, cron schedules, and the local counters feed.
 */
class StatsBootstrap
{
    const USAGE_TRACKING_KEY = 'usage_tracking';

    const SNAPSHOT_CRON_HOOK = 'duplicator_telemetry_snapshot_cron';
    const NUDGES_CRON_HOOK   = 'duplicator_telemetry_nudges_cron';

    /** @var int Most recent Backup events of the activity log read to find the last Backup of each side */
    const LOG_EVENTS_LOOKUP_LIMIT = 500;

    /**
     * Init WordPress hooks without collecting or sending data.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action(self::SNAPSHOT_CRON_HOOK, [TelemetrySnapshot::class, 'cronSend']);
        add_action(self::NUDGES_CRON_HOOK, [TelemetryNudges::class, 'cronFetch']);
        add_action(ActionTracker::CRON_HOOK, [ActionTracker::class, 'cronSend']);
        add_action('duplicator_storage_operation_failed', [ActionTracker::class, 'onStorageOperationFailed'], 10, 3);
        add_action('duplicator_after_activation', [self::class, 'syncScheduleAndSendSnapshot']);
        add_action('duplicator_after_deactivation', [self::class, 'unschedule']);

        TelemetryEvents::init();
        AutoTuneTelemetry::init();
        TelemetryActions::register();

        add_action('duplicator_build_completed', [self::class, 'onBuildCompleted']);
        add_action('duplicator_package_transfer_completed', [self::class, 'onAutoTuneCompleted']);
        add_action('duplicator_build_fail', [self::class, 'onBuildFail'], 10, 3);
        add_action('duplicator_after_scan_report', [self::class, 'addSiteSizes'], 10, 2);
        add_action('duplicator_after_storage_delete', [self::class, 'onStorageDeleted']);
        add_action('duplicator_storage_validity_checked', [self::class, 'onStorageValidityChecked'], 10, 3);
        add_action('duplicator_upgrade', [self::class, 'fillLastBackupDatesFromLog'], 10000, 4);
        add_action('duplicator_upgrade', [self::class, 'onVariantSwitch'], 10, 4);
    }

    /**
     * A switch to another variant changes the profile of the site: send the snapshot when the request ends
     *
     * @param string       $oldVariant Previous plugin variant, empty on a fresh install
     * @param false|string $oldVersion Previous version, false on a fresh install
     * @param string       $newVariant Current plugin variant
     * @param string       $newVersion Current version
     *
     * @return void
     */
    public static function onVariantSwitch($oldVariant, $oldVersion, $newVariant, $newVersion): void
    {
        if ($oldVariant === '' || $oldVariant === $newVariant) {
            return;
        }
        self::sendSnapshotAtShutdown();
    }

    /**
     * Keep the outcome of the last validity check of a storage, so the snapshot reports it without checking again.
     * Written only when the outcome changes.
     *
     * @param AbstractStorageEntity $storage Storage
     * @param bool                  $valid   Whether the check found it valid
     * @param string                $error   Why it is not valid, empty when it is; telemetry does not send it
     *
     * @return void
     */
    public static function onStorageValidityChecked(AbstractStorageEntity $storage, bool $valid, string $error): void
    {
        try {
            TelemetryEntity::getInstance()->setStorageValidity($storage->getId(), $valid);
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry storage validity not recorded.');
        }
    }

    /**
     * Forget what telemetry keeps of a deleted storage.
     *
     * @param int|string $storageId Storage id
     *
     * @return void
     */
    public static function onStorageDeleted($storageId): void
    {
        TelemetryEntity::getInstance()->removeStorage((int) $storageId);
    }

    /**
     * On a plugin update, give the dates of the last Backup the value the activity log shows, where none
     * was recorded yet: the creation time of the most recent Backup with a copy on each side. The log names
     * the storages of a completed Backup: one is recognized by its name among the configured storages, and
     * a name that is missing or shared by both sides is skipped.
     *
     * @param string       $oldVariant Previous plugin variant, empty on a fresh install
     * @param false|string $oldVersion Previous version, false on a fresh install
     * @param string       $newVariant Current plugin variant
     * @param string       $newVersion Current version
     *
     * @return void
     */
    public static function fillLastBackupDatesFromLog($oldVariant, $oldVersion, $newVariant, $newVersion): void
    {
        if ($oldVersion === false) {
            return;
        }
        try {
            $state = TelemetryEntity::getInstance();
            if ($state->getLastBackupLocalDate() > 0 && $state->getLastBackupOffsiteDate() > 0) {
                return;
            }

            $sides    = [];
            $storages = AbstractStorageEntity::getAll();
            foreach (is_array($storages) ? $storages : [] as $storage) {
                $name         = $storage->getName();
                $side         = $storage->isLocal() ? 'local' : 'remote';
                $sides[$name] = isset($sides[$name]) && $sides[$name] !== $side ? '' : $side;
            }

            $dates  = [
                'local'  => 0,
                'remote' => 0,
            ];
            $events = LogEventBackupCreate::getList([
                'type'             => LogEventBackupCreate::getType(),
                'per_page'         => self::LOG_EVENTS_LOOKUP_LIMIT,
                'check_capability' => false,
            ]);
            // The start event of a Backup is the parent of its other events and carries its creation time
            $created = [];
            foreach ($events as $event) {
                if ($event->getSubType() === LogEventBackupCreate::SUB_TYPE_START) {
                    $created[$event->getId()] = (int) strtotime($event->getCreatedAt() . ' UTC');
                }
            }
            foreach ($events as $event) {
                // Only the end event of a Backup lists the storages that hold a copy
                if ($event->getSubType() !== LogEventBackupCreate::SUB_TYPE_END || !isset($created[$event->getParentId()])) {
                    continue;
                }
                foreach ((array) ($event->getData()['storageNames'] ?? []) as $name) {
                    $side = $sides[(string) $name] ?? '';
                    if ($side !== '') {
                        $dates[$side] = max($dates[$side], $created[$event->getParentId()]);
                    }
                }
            }

            $state->fillLastBackupDates($dates['local'], $dates['remote']);
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry last Backup dates not read from the activity log');
        }
    }

    /**
     * Count archive creation independently of the following storage transfers.
     *
     * @param AbstractPackage $package Created backup
     *
     * @return void
     */
    public static function onBuildCompleted(AbstractPackage $package): void
    {
        if ($package->getExecutionType() !== AbstractPackage::EXECUTION_TYPE_AUTOTUNE && empty($package->getTelemetryOperation()['build'])) {
            self::addPackageBuild($package);
        }
    }

    /**
     * Preserve AutoTune's existing completion boundary.
     *
     * @param AbstractPackage $package Completed AutoTune attempt
     *
     * @return void
     */
    public static function onAutoTuneCompleted(AbstractPackage $package): void
    {
        if ($package->getExecutionType() === AbstractPackage::EXECUTION_TYPE_AUTOTUNE) {
            self::addPackageBuild($package);
        }
    }

    /**
     * Match telemetry schedules to the current eligibility state.
     *
     * @return void
     */
    public static function syncSchedule(): void
    {
        if (!TelemetryClient::isEnabled()) {
            self::unschedule();
            return;
        }

        $now        = time();
        $lastSentAt = TelemetryEntity::getInstance()->getLastSnapshotSentAt();
        $nextSendAt = $lastSentAt > 0 ? $lastSentAt + WEEK_IN_SECONDS : 0;
        if ($nextSendAt <= $now) {
            $nextSendAt = $now + HOUR_IN_SECONDS;
        }

        CronUtils::scheduleEvent($nextSendAt, CronUtils::INTERVAL_WEEKLY, self::SNAPSHOT_CRON_HOOK);
        CronUtils::scheduleEvent($now + HOUR_IN_SECONDS, CronUtils::INTERVAL_DAILY, self::NUDGES_CRON_HOOK);
        CronUtils::scheduleEvent($now + HOUR_IN_SECONDS, CronUtils::INTERVAL_DAILY, ActionTracker::CRON_HOOK);
    }

    /**
     * Send a due snapshot and synchronize schedules at a lifecycle boundary.
     *
     * @return void
     */
    public static function syncScheduleAndSendSnapshot(): void
    {
        $snapshotWasDue = TelemetrySnapshot::isDue();
        if ($snapshotWasDue) {
            TelemetrySnapshot::send();
            CronUtils::unscheduleEvent(self::SNAPSHOT_CRON_HOOK);
        }
        self::syncSchedule();
    }

    /**
     * Send the snapshot once when the request ends, however many times it is asked
     *
     * @return void
     */
    public static function sendSnapshotAtShutdown(): void
    {
        add_action('shutdown', [self::class, 'sendSnapshotNow']);
    }

    /**
     * Send the snapshot and restart the weekly one from it
     *
     * @return void
     */
    public static function sendSnapshotNow(): void
    {
        if (TelemetrySnapshot::send()) {
            CronUtils::unscheduleEvent(self::SNAPSHOT_CRON_HOOK);
        }
        self::syncSchedule();
    }

    /**
     * Remove all telemetry schedules while preserving telemetry state.
     *
     * @return void
     */
    public static function unschedule(): void
    {
        CronUtils::unscheduleEvent(self::SNAPSHOT_CRON_HOOK);
        CronUtils::unscheduleEvent(self::NUDGES_CRON_HOOK);
        CronUtils::unscheduleEvent(ActionTracker::CRON_HOOK);
    }

    /**
     * `duplicator_build_fail` listener: record the failed build unless it was cancelled.
     *
     * @param AbstractPackage $package        Failed Backup
     * @param int             $previousStatus Status the build was in when it failed
     * @param Throwable       $exception      Failure cause
     *
     * @return void
     */
    public static function onBuildFail(AbstractPackage $package, int $previousStatus, Throwable $exception): void
    {
        if ($previousStatus < AbstractPackage::STATUS_COPIEDPACKAGE) {
            self::addPackageBuild($package, $previousStatus);
        }
    }

    /**
     * Update lifetime build counters and notify addons of a completed build.
     * Every execution type counts, AutoTune attempts included.
     *
     * @param AbstractPackage $package        Backup
     * @param ?int            $previousStatus Status before the failure from `duplicator_build_fail`, null on completion
     *
     * @return void
     */
    public static function addPackageBuild(AbstractPackage $package, ?int $previousStatus = null): void
    {
        TelemetryEntity::getInstance()->addPackageBuild($package, $previousStatus);

        if (in_array($package->getStatus(), [AbstractPackage::STATUS_COPIEDPACKAGE, AbstractPackage::STATUS_COMPLETE], true)) {
            $action = BuildComponents::getActionFromComponents($package->components);
            do_action('duplicator_telemetry_package_build', $package, $action);
        }
    }

    /**
     * Add site size statistics
     *
     * @param AbstractPackage      $package Backup
     * @param array<string, mixed> $report  Scan report
     *
     * @return void
     */
    public static function addSiteSizes(AbstractPackage $package, $report): void
    {
        $minComponents = [
            BuildComponents::COMP_DB,
            BuildComponents::COMP_CORE,
            BuildComponents::COMP_PLUGINS,
            BuildComponents::COMP_THEMES,
            BuildComponents::COMP_UPLOADS,
            BuildComponents::COMP_OTHER,
        ];

        $componentes = array_intersect($minComponents, $package->components);
        if (array_diff($minComponents, $componentes) !== []) {
            return;
        }

        TelemetryEntity::getInstance()->setSiteSize(
            (int) $report['ARC']['USize'],
            (int) $report['ARC']['UFullCount'],
            (int) $report['DB']['SizeInBytes'],
            (int) $report['DB']['TableCount']
        );
    }

    /**
     * Is tracking allowed
     *
     * @return bool
     */
    public static function isTrackingAllowed(): bool
    {
        if (DUPLICATOR_USTATS_DISALLOW) { // @phpstan-ignore-line
            return false;
        }

        return DynamicGlobalEntity::getInstance()->getValBool(self::USAGE_TRACKING_KEY);
    }

    /**
     * Persist whether usage tracking is allowed.
     *
     * @param bool $allowed Whether usage tracking is allowed
     *
     * @return bool True on success, false when disallowed or persistence fails
     */
    public static function setTrackingAllowed(bool $allowed): bool
    {
        if (DUPLICATOR_USTATS_DISALLOW) { // @phpstan-ignore-line
            return false;
        }

        $dGlobal    = DynamicGlobalEntity::getInstance();
        $wasAllowed = $dGlobal->getValBool(self::USAGE_TRACKING_KEY);

        if ($wasAllowed && !$allowed) {
            // Sent before the flag flips: afterwards the telemetry gate would drop it
            TelemetryEvents::onUsageTrackingOptOut();
            ActionTracker::clear();
        }

        if (!$dGlobal->setValBool(self::USAGE_TRACKING_KEY, $allowed, true)) {
            return false;
        }

        if (!$wasAllowed && $allowed) {
            // The worker learns of the consent from the snapshot, so it is sent also when the weekly one is not due
            self::syncSchedule();
            self::sendSnapshotAtShutdown();
        } elseif ($wasAllowed && !$allowed) {
            self::syncScheduleAndSendSnapshot();
        }

        return true;
    }
}
