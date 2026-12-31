<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry;

use Duplicator\Core\Models\AbstractEntity;
use Duplicator\Core\Models\TraitGenericModelSingleton;
use Duplicator\Installer\Models\MigrateData;
use Duplicator\Package\AbstractPackage;
use Duplicator\Package\Create\BuildComponents;

/**
 * Everything telemetry keeps between requests, with the rules to change it: the long-lived state
 * of the site, the action rows of the current period and the extra data of the addons.
 */
final class TelemetryEntity extends AbstractEntity
{
    use TraitGenericModelSingleton;

    const ERRORS_PER_FAILURE_PER_DAY = 5;
    const ERRORS_PER_ACTION_PER_DAY  = 20;
    const MAX_COUNT_ROWS             = 500;
    const MAX_ERROR_ROWS             = 100;

    /** @var string[] State values kept as integers */
    private const INT_STATE = [
        'buildCount',
        'autoTuneBuildCount',
        'buildLastDate',
        'firstBackupDate',
        'buildFailedCount',
        'buildFailedLastDate',
        'lastBackupLocalDate',
        'lastBackupOffsiteDate',
        'packagesBuildCompFullCount',
        'packagesBuildCompDbOnlyCount',
        'usedRecoveryCount',
        'firstSnapshotSentAt',
        'failureStreak',
        'installEventSentAt',
    ];

    protected int $buildCount                   = 0;
    protected int $buildLastDate                = 0;
    protected int $buildFailedCount             = 0;
    protected int $buildFailedLastDate          = 0;
    protected int $lastBackupLocalDate          = 0;
    protected int $lastBackupOffsiteDate        = 0;
    protected int $packagesBuildCompFullCount   = 0;
    protected int $packagesBuildCompDbOnlyCount = 0;
    protected int $usedRecoveryCount            = 0;
    protected ?float $siteSizeMB                = null;
    protected ?int $siteNumFiles                = null;
    protected ?float $siteDbSizeMB              = null;
    protected ?int $siteDbNumTables             = null;

    /** @var int AutoTune attempts among the successful builds counted since this counter exists: they are not Backups */
    protected int $autoTuneBuildCount = 0;

    /** @var int Time of the first Backup of the site, 0 when none was created yet or the site already had builds when it was introduced */
    protected int $firstBackupDate = 0;

    /** @var int Timestamp of the latest successful snapshot dispatch; the name is kept for the stored data */
    protected int $firstSnapshotSentAt = 0;
    protected int $failureStreak       = 0;
    protected int $installEventSentAt  = 0;

    /** @var array<int,int> Time of the last successful copy of a Backup to each storage, by storage id */
    protected array $storageLastSuccess = [];

    /** @var int[] Ids of the storages the last validity check found not valid */
    protected array $invalidStorages = [];

    /** @var int Start of the period the action rows cover, 0 until the first row */
    protected int $actionPeriodStart = 0;

    /** @var array<string,array<string,int>> Executions of each action row key, by outcome */
    protected array $actionCounts = [];

    /** @var array<string,array<string,scalar>> Action error rows, by the key of their error */
    protected array $actionErrors = [];

    /** @var string Day the error caps refer to, as Ymd */
    protected string $actionCapsDay = '';

    /** @var array<string,int> Error rows kept on that day for each failure and for each action */
    protected array $actionCapsSeen = [];

    /** @var array<string,mixed> Data the addons keep for telemetry, by key: scalars and arrays only */
    protected array $extraData = [];

    /**
     * Class constructor.
     */
    protected function __construct()
    {
    }

    /**
     * @return array<string,mixed>
     */
    public function __serialize(): array
    {
        $data = [];
        foreach (array_merge(self::INT_STATE, ['siteSizeMB', 'siteNumFiles', 'siteDbSizeMB', 'siteDbNumTables']) as $name) {
            $data[$name] = $this->$name;
        }
        $data['storageLastSuccess'] = $this->storageLastSuccess;
        $data['invalidStorages']    = $this->invalidStorages;
        $data['actionPeriodStart']  = $this->actionPeriodStart;
        $data['actionCounts']       = $this->actionCounts;
        $data['actionErrors']       = $this->actionErrors;
        $data['actionCapsDay']      = $this->actionCapsDay;
        $data['actionCapsSeen']     = $this->actionCapsSeen;
        $data['extraData']          = $this->extraData;

        return $data;
    }

    /**
     * @param array<string,mixed> $data Serialized data
     *
     * @return void
     */
    public function __unserialize(array $data): void
    {
        $this->applyState($data);
        $this->storageLastSuccess = isset($data['storageLastSuccess']) && is_array($data['storageLastSuccess'])
            ? array_map('intval', $data['storageLastSuccess'])
            : [];
        $this->invalidStorages    = isset($data['invalidStorages']) && is_array($data['invalidStorages'])
            ? array_values(array_map('intval', $data['invalidStorages']))
            : [];
        $this->actionPeriodStart  = isset($data['actionPeriodStart']) ? (int) $data['actionPeriodStart'] : 0;
        $this->actionCounts       = isset($data['actionCounts']) && is_array($data['actionCounts']) ? $data['actionCounts'] : [];
        $this->actionErrors       = isset($data['actionErrors']) && is_array($data['actionErrors']) ? $data['actionErrors'] : [];
        $this->actionCapsDay      = isset($data['actionCapsDay']) ? (string) $data['actionCapsDay'] : '';
        $this->actionCapsSeen     = isset($data['actionCapsSeen']) && is_array($data['actionCapsSeen']) ? $data['actionCapsSeen'] : [];
        $this->extraData          = isset($data['extraData']) && is_array($data['extraData']) ? $data['extraData'] : [];
    }

    /**
     * @return string Entity type identifier
     */
    public static function getType(): string
    {
        return 'Telemetry_Entity';
    }

    /**
     * Record a completed or failed backup build. Cancellations are neither.
     *
     * @param AbstractPackage $package        Backup package
     * @param ?int            $previousStatus Status before the failure, as carried by
     *                                        `duplicator_build_fail`; null when the current status is final
     *
     * @return void
     */
    public function addPackageBuild(AbstractPackage $package, ?int $previousStatus = null): void
    {
        if (AbstractPackage::isCancellationStatus($previousStatus ?? $package->getStatus())) {
            return;
        }

        if (in_array($package->getStatus(), [AbstractPackage::STATUS_COPIEDPACKAGE, AbstractPackage::STATUS_COMPLETE], true)) {
            if ($package->getExecutionType() === AbstractPackage::EXECUTION_TYPE_AUTOTUNE) {
                $this->autoTuneBuildCount++;
            } elseif ($this->firstBackupDate === 0 && $this->buildCount === $this->autoTuneBuildCount) {
                // The first build that is a Backup: every build counted so far was an AutoTune attempt
                $this->firstBackupDate = time();
            }
            $this->buildCount++;
            $this->buildLastDate = time();

            switch (BuildComponents::getActionFromComponents($package->components)) {
                case BuildComponents::COMP_ACTION_ALL:
                    $this->packagesBuildCompFullCount++;
                    break;
                case BuildComponents::COMP_ACTION_DB:
                    $this->packagesBuildCompDbOnlyCount++;
                    break;
            }
        } else {
            $this->buildFailedCount++;
            $this->buildFailedLastDate = time();
        }

        $this->save();
    }

    /**
     * Record the copies of a Backup an operation just left: each storage gets the time of its copy, and
     * the side of each copy, the site server or a remote storage, the creation time of the Backup unless
     * it already protects a more recent state of the site.
     *
     * @param int[] $localStorageIds  Storages on the site server that got a copy
     * @param int[] $remoteStorageIds Remote storages that got a copy
     * @param int   $backupCreated    Creation time of the Backup
     *
     * @return bool True when the state is unchanged or saved
     */
    public function addBackupCopies(array $localStorageIds, array $remoteStorageIds, int $backupCreated): bool
    {
        if ($localStorageIds === [] && $remoteStorageIds === []) {
            return true;
        }

        $now = time();
        if ($localStorageIds !== []) {
            $this->lastBackupLocalDate = max($this->lastBackupLocalDate, $backupCreated);
        }
        if ($remoteStorageIds !== []) {
            $this->lastBackupOffsiteDate = max($this->lastBackupOffsiteDate, $backupCreated);
        }
        foreach (array_merge($localStorageIds, $remoteStorageIds) as $storageId) {
            $this->storageLastSuccess[(int) $storageId] = $now;
        }

        return $this->save();
    }

    /**
     * Give the dates of the last Backup a value found elsewhere, such as the activity log, only where none was recorded yet.
     *
     * @param int $local   Creation time of the most recent Backup with a copy on the site server, 0 when unknown
     * @param int $offsite Creation time of the most recent Backup with a copy on a remote storage, 0 when unknown
     *
     * @return bool True when the state is unchanged or saved
     */
    public function fillLastBackupDates(int $local, int $offsite): bool
    {
        $changed = false;
        if ($this->lastBackupLocalDate === 0 && $local > 0) {
            $this->lastBackupLocalDate = $local;
            $changed                   = true;
        }
        if ($this->lastBackupOffsiteDate === 0 && $offsite > 0) {
            $this->lastBackupOffsiteDate = $offsite;
            $changed                     = true;
        }

        return $changed ? $this->save() : true;
    }

    /**
     * Record the outcome of the last validity check of a storage.
     *
     * @param int  $storageId Storage id
     * @param bool $valid     Whether the check found the storage valid
     *
     * @return bool True when the state is unchanged or saved
     */
    public function setStorageValidity(int $storageId, bool $valid): bool
    {
        if ($storageId <= 0 || $this->isStorageValid($storageId) === $valid) {
            return true;
        }
        if ($valid) {
            $this->invalidStorages = array_values(array_diff($this->invalidStorages, [$storageId]));
        } else {
            $this->invalidStorages[] = $storageId;
        }

        return $this->save();
    }

    /**
     * Forget a storage that was deleted: its last success and the outcome of its last validity check.
     *
     * @param int $storageId Storage id
     *
     * @return bool True when the state is unchanged or saved
     */
    public function removeStorage(int $storageId): bool
    {
        if (!isset($this->storageLastSuccess[$storageId]) && $this->isStorageValid($storageId)) {
            return true;
        }
        unset($this->storageLastSuccess[$storageId]);
        $this->invalidStorages = array_values(array_diff($this->invalidStorages, [$storageId]));

        return $this->save();
    }

    /**
     * Record site sizing from a complete site scan.
     *
     * @param int $size      Site size in bytes
     * @param int $numFiles  Site file count
     * @param int $dbSize    Database size in bytes
     * @param int $numTables Database table count
     *
     * @return void
     */
    public function setSiteSize(int $size, int $numFiles, int $dbSize, int $numTables): void
    {
        $this->siteSizeMB      = round($size / 1024 / 1024, 2);
        $this->siteNumFiles    = $numFiles;
        $this->siteDbSizeMB    = round($dbSize / 1024 / 1024, 2);
        $this->siteDbNumTables = $numTables;
        $this->save();
    }

    /**
     * Record a recovery install.
     *
     * @param MigrateData $data Migration data
     *
     * @return bool True when the state is unchanged or saved
     */
    public function updateFromMigrateData(MigrateData $data): bool
    {
        if (!$data->recoveryMode) {
            return true;
        }

        $this->usedRecoveryCount++;
        return $this->save();
    }

    /** @return int */
    public function getBuildCount(): int
    {
        return $this->buildCount;
    }

    /** @return int */
    public function getBuildLastDate(): int
    {
        return $this->buildLastDate;
    }

    /** @return int */
    public function getFirstBackupDate(): int
    {
        return $this->firstBackupDate;
    }

    /** @return int */
    public function getBuildFailedCount(): int
    {
        return $this->buildFailedCount;
    }

    /** @return int */
    public function getBuildFailedLastDate(): int
    {
        return $this->buildFailedLastDate;
    }

    /** @return int Creation time of the most recent Backup with a copy on the site server, 0 when none */
    public function getLastBackupLocalDate(): int
    {
        return $this->lastBackupLocalDate;
    }

    /** @return int Creation time of the most recent Backup with a copy on a remote storage, 0 when none */
    public function getLastBackupOffsiteDate(): int
    {
        return $this->lastBackupOffsiteDate;
    }

    /**
     * @param int $storageId Storage id
     *
     * @return int Time of the last successful copy of a Backup to the storage, 0 when none
     */
    public function getStorageLastSuccess(int $storageId): int
    {
        return $this->storageLastSuccess[$storageId] ?? 0;
    }

    /**
     * @param int $storageId Storage id
     *
     * @return bool Whether the last validity check found the storage valid; true when it was never checked
     */
    public function isStorageValid(int $storageId): bool
    {
        return !in_array($storageId, $this->invalidStorages, true);
    }

    /** @return int */
    public function getPackagesBuildCompFullCount(): int
    {
        return $this->packagesBuildCompFullCount;
    }

    /** @return int */
    public function getPackagesBuildCompDbOnlyCount(): int
    {
        return $this->packagesBuildCompDbOnlyCount;
    }

    /** @return int */
    public function getUsedRecoveryCount(): int
    {
        return $this->usedRecoveryCount;
    }

    /** @return ?float */
    public function getSiteSizeMB(): ?float
    {
        return $this->siteSizeMB;
    }

    /** @return ?int */
    public function getSiteNumFiles(): ?int
    {
        return $this->siteNumFiles;
    }

    /** @return ?float */
    public function getSiteDbSizeMB(): ?float
    {
        return $this->siteDbSizeMB;
    }

    /** @return ?int */
    public function getSiteDbNumTables(): ?int
    {
        return $this->siteDbNumTables;
    }

    /** @return int */
    public function getLastSnapshotSentAt(): int
    {
        return $this->firstSnapshotSentAt;
    }

    /** @return bool */
    public function markSnapshotSent(): bool
    {
        $this->firstSnapshotSentAt = time();
        return $this->save();
    }

    /** @return int */
    public function getFailureStreak(): int
    {
        return $this->failureStreak;
    }

    /** @return bool */
    public function incrementFailureStreak(): bool
    {
        $this->failureStreak++;
        return $this->save();
    }

    /** @return bool */
    public function resetFailureStreak(): bool
    {
        $this->failureStreak = 0;
        return $this->save();
    }

    /** @return int */
    public function getInstallEventSentAt(): int
    {
        return $this->installEventSentAt;
    }

    /**
     * @param int $timestamp Event timestamp
     *
     * @return bool
     */
    public function setInstallEventSentAt(int $timestamp): bool
    {
        $this->installEventSentAt = max(0, $timestamp);
        return $this->save();
    }

    /**
     * Add the action rows a request collected. A new count row or error row is kept only while the
     * period is within its row limits, and an error row only within the daily limits of its failure and of its action.
     * An error that repeats one already stored adds no row: it is counted on that row, which takes its time.
     *
     * @param array<string,array<string,int>>                                  $counts Executions to add to each row key, by outcome
     * @param array<int,array{key:string,cap:string,row:array<string,scalar>}> $errors Error rows with the key of their error and of their failure
     *
     * @return bool
     */
    public function addActionRows(array $counts, array $errors): bool
    {
        if ($this->actionPeriodStart === 0) {
            $this->actionPeriodStart = time();
        }
        foreach ($counts as $key => $count) {
            if (!isset($this->actionCounts[$key]) && count($this->actionCounts) >= self::MAX_COUNT_ROWS) {
                continue;
            }
            foreach ($count as $outcome => $executions) {
                $this->actionCounts[$key][$outcome] = ($this->actionCounts[$key][$outcome] ?? 0) + max(0, (int) $executions);
            }
        }

        $day = gmdate('Ymd');
        if ($this->actionCapsDay !== $day) {
            $this->actionCapsDay  = $day;
            $this->actionCapsSeen = [];
        }
        foreach ($errors as $error) {
            $key = $error['key'];
            if (isset($this->actionErrors[$key])) {
                $this->actionErrors[$key]['occurrences']++;
                $this->actionErrors[$key]['occurred_at'] = $error['row']['occurred_at'];
                continue;
            }
            $action     = (string) $error['row']['action'];
            $seen       = $this->actionCapsSeen[$error['cap']] ?? 0;
            $seenAction = $this->actionCapsSeen[$action] ?? 0;
            if (
                $seen >= self::ERRORS_PER_FAILURE_PER_DAY ||
                $seenAction >= self::ERRORS_PER_ACTION_PER_DAY ||
                count($this->actionErrors) >= self::MAX_ERROR_ROWS
            ) {
                continue;
            }
            $this->actionCapsSeen[$error['cap']] = $seen + 1;
            $this->actionCapsSeen[$action]       = $seenAction + 1;
            $this->actionErrors[$key]            = $error['row'];
        }

        return $this->save();
    }

    /**
     * @return int Start of the period the action rows cover
     */
    public function getActionPeriodStart(): int
    {
        return $this->actionPeriodStart > 0 ? $this->actionPeriodStart : time();
    }

    /**
     * @return array<string,array<string,int>> Executions of each action row key, by outcome
     */
    public function getActionCounts(): array
    {
        return $this->actionCounts;
    }

    /**
     * @return array<string,array<string,scalar>> Action error rows, by the key of their error
     */
    public function getActionErrors(): array
    {
        return $this->actionErrors;
    }

    /**
     * Start a new action period: drop the rows that were sent, keeping the ones written since they were
     * read and the daily error caps.
     *
     * @param array<string,array<string,int>>    $sentCounts Executions sent, by row key and outcome
     * @param array<string,array<string,scalar>> $sentErrors Error rows sent, by the key of their error
     *
     * @return bool
     */
    public function startNewActionPeriod(array $sentCounts, array $sentErrors): bool
    {
        foreach ($sentCounts as $key => $count) {
            foreach ($count as $outcome => $executions) {
                $left = ($this->actionCounts[$key][$outcome] ?? 0) - (int) $executions;
                if ($left > 0) {
                    $this->actionCounts[$key][$outcome] = $left;
                } else {
                    unset($this->actionCounts[$key][$outcome]);
                }
            }
            if (isset($this->actionCounts[$key]) && $this->actionCounts[$key] === []) {
                unset($this->actionCounts[$key]);
            }
        }
        $this->actionErrors      = array_diff_key($this->actionErrors, $sentErrors);
        $this->actionPeriodStart = time();

        return $this->save();
    }

    /**
     * Drop the action rows and their caps.
     *
     * @return bool
     */
    public function clearActions(): bool
    {
        $this->actionPeriodStart = 0;
        $this->actionCounts      = [];
        $this->actionErrors      = [];
        $this->actionCapsDay     = '';
        $this->actionCapsSeen    = [];

        return $this->save();
    }

    /**
     * Get addon extra data value
     *
     * @param string $key     data key
     * @param mixed  $default default value if key not set
     *
     * @return mixed
     */
    public function getExtraData(string $key, $default = null)
    {
        return $this->extraData[$key] ?? $default;
    }

    /**
     * Set addon extra data value
     *
     * @param string                   $key   data key
     * @param scalar|array<mixed>|null $value value to set
     *
     * @return bool True when the state is saved
     */
    public function setExtraData(string $key, $value): bool
    {
        $this->extraData[$key] = $value;
        return $this->save();
    }

    /**
     * Remove addon extra data value
     *
     * @param string $key data key
     *
     * @return bool True when the state is unchanged or saved
     */
    public function deleteExtraData(string $key): bool
    {
        if (!array_key_exists($key, $this->extraData)) {
            return true;
        }
        unset($this->extraData[$key]);
        return $this->save();
    }

    /**
     * Set the state values present in the data, each with its type.
     *
     * @param array<string,mixed> $data State values by name
     *
     * @return void
     */
    private function applyState(array $data): void
    {
        foreach (self::INT_STATE as $name) {
            if (isset($data[$name]) && is_numeric($data[$name])) {
                $this->$name = max(0, (int) $data[$name]);
            }
        }
        foreach (['siteSizeMB', 'siteDbSizeMB'] as $name) {
            if (isset($data[$name]) && is_numeric($data[$name])) {
                $this->$name = (float) $data[$name];
            }
        }
        foreach (['siteNumFiles', 'siteDbNumTables'] as $name) {
            if (isset($data[$name]) && is_numeric($data[$name])) {
                $this->$name = (int) $data[$name];
            }
        }
    }
}
