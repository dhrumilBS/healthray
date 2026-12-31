<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry;

use Duplicator\Core\Exceptions\DupliException;
use Duplicator\Package\AbstractPackage;
use Duplicator\Utils\Logging\DupLog;
use Throwable;

/**
 * Collects one build or manual-transfer operation across worker requests.
 */
final class TelemetryOperations
{
    /** @return void */
    public static function init(): void
    {
        add_action('duplicator_manual_transfer_start', [self::class, 'startTransfer'], 10, 2);
        add_action('duplicator_package_after_set_status', [self::class, 'onStatus'], 100, 2);
    }

    /**
     * @param AbstractPackage $package Package being transferred
     * @param int             $offset  First upload info belonging to this operation
     *
     * @return void
     */
    public static function startTransfer(AbstractPackage $package, int $offset): void
    {
        $operation = self::newOperation('storage_transfer');
        foreach (array_slice($package->upload_infos, $offset) as $info) {
            $info->setTelemetryOperationId($operation['id']);
        }
        $package->setTelemetryOperation($operation);
    }

    /**
     * @param string $type Operation type
     *
     * @return array<string,mixed>
     */
    private static function newOperation(string $type): array
    {
        return [
            'id'     => wp_generate_uuid4(),
            'type'   => $type,
            'build'  => [],
            'closed' => false,
        ];
    }

    /**
     * Freeze the build descriptor before transfers can remove local files.
     *
     * @param AbstractPackage     $package Built package
     * @param array<string,mixed> $event   Normalized build result
     *
     * @return void
     */
    public static function captureBuild(AbstractPackage $package, array $event): void
    {
        $operation = $package->getTelemetryOperation();
        if (!empty($operation['closed']) || !empty($operation['build']) || ($operation['type'] ?? '') === 'storage_transfer') {
            return;
        }
        $operation          = $operation ?: self::newOperation('backup_build');
        $operation['build'] = $event;
        foreach ($package->upload_infos as $info) {
            $info->setTelemetryOperationId($operation['id']);
        }
        $package->setTelemetryOperation($operation);
        $package->update(false);
    }

    /**
     * Finish cancellation and normal terminal paths; exceptions finish with their cause.
     *
     * @param AbstractPackage $package Package whose status changed
     * @param int             $status  New status
     *
     * @return void
     */
    public static function onStatus(AbstractPackage $package, int $status): void
    {
        if ($package->getExecutionType() === AbstractPackage::EXECUTION_TYPE_AUTOTUNE) {
            return;
        }
        try {
            if (AbstractPackage::isCancellationStatus($status)) {
                if ($package->getTelemetryOperation() === []) {
                    self::captureBuild($package, TelemetryEvents::buildBackupFailEvent($package, $status, new DupliException()));
                }
                self::finish($package);
            } elseif (in_array($status, [AbstractPackage::STATUS_COMPLETE, AbstractPackage::STATUS_STORAGE_FAILED], true)) {
                self::finish($package);
            }
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry operation finalization failed.');
        }
    }

    /**
     * Persist closure before dispatch, preserving at-most-once transport semantics, and record and announce the copies the operation left.
     *
     * @param AbstractPackage $package Package whose operation ended
     * @param ?Throwable      $failure Failure that interrupted the active transfer
     *
     * @return void
     */
    public static function finish(AbstractPackage $package, ?Throwable $failure = null): void
    {
        $operation = $package->getTelemetryOperation();
        if ($operation === [] || !empty($operation['closed'])) {
            return;
        }

        $events = [];
        $index  = 0;
        // 0 when the date of the Backup is not known: strtotime() reads an empty date as now and fails on one it cannot read
        $created = $package->getCreated() === '' ? 0 : max(0, (int) strtotime($package->getCreated() . ' UTC'));
        $copies  = [
            'local'  => [],
            'remote' => [],
        ];
        foreach ($package->upload_infos as $info) {
            if ($info->getTelemetryOperationId() !== $operation['id']) {
                continue;
            }
            if ($info->isDefaultStorage()) {
                if (
                    ($operation['build']['event_sub_type'] ?? '') !== 'complete' ||
                    !is_file($package->Archive->getSafeFilePath()) ||
                    !is_file($package->Installer->getSafeFilePath())
                ) {
                    continue;
                }
                $events[]          = TelemetryEvents::buildLocalStorageEvent($info, ++$index, $created);
                $copies['local'][] = $info->getStorageId();
                continue;
            }
            if (!$info->hasStarted()) {
                continue;
            }
            $events[] = TelemetryEvents::buildStorageTransferEvent($info, ++$index, $created, $failure);
            if (
                $info->hasCompleted(true) &&
                !$info->isDownloadFromRemote() &&
                ($info->isLocal() || $info->isRemote()) &&
                !$info->getStorage()->isHidden()
            ) {
                // A storage that no longer exists or is hidden is on neither side
                $copies[$info->isLocal() ? 'local' : 'remote'][] = $info->getStorageId();
            }
        }
        if (!empty($operation['build'])) {
            $build                              = TelemetryEvents::finalizeBackupEvent($operation['build'], $package);
            $build['fields']['storage_records'] = count($events);
            $build['fields']['transfer_summary'] = TelemetryEvents::transferSummary($events);
            array_unshift($events, $build);
        }

        $operation['closed'] = true;
        $package->setTelemetryOperation($operation);
        if (!$package->update(false)) {
            return;
        }
        try {
            TelemetryEntity::getInstance()->addBackupCopies($copies['local'], $copies['remote'], $created);
            /**
             * An operation on a Backup, a build or a transfer requested later, ended.
             *
             * @param AbstractPackage $package          The Backup
             * @param int[]           $localStorageIds  Storages on the site server that got a copy in this operation
             * @param int[]           $remoteStorageIds Remote storages that got a copy in this operation
             */
            do_action('duplicator_telemetry_backup_copies', $package, $copies['local'], $copies['remote']);
        } catch (Throwable $e) {
            // The closure is already persisted: a failure here must not cancel the dispatch
            DupLog::traceException($e, 'Telemetry Backup copies not recorded.');
        }
        foreach (array_chunk($events, TelemetryEvents::EVENT_CAP) as $part => $chunk) {
            TelemetryEvents::sendBatch($chunk, $operation['type'], $operation['id'], $part);
        }
    }
}
