<?php

declare(strict_types=1);

namespace Duplicator\Models\ActivityLog;

use Duplicator\Core\CapMng;
use Duplicator\Core\Exceptions\DupliException;
use Duplicator\Core\Views\TplMng;
use Duplicator\Models\Storages\AbstractStorageEntity;
use Duplicator\Models\Storages\Local\DefaultLocalStorage;
use Duplicator\Package\Storage\UploadInfo;
use Duplicator\Utils\Logging\DupLog;
use Throwable;

/**
 * A storage a Backup could not use, and the same storage working again; logged only when that state changes
 */
class LogEventStorageStatus extends AbstractLogEvent
{
    const SUB_TYPE_FAILING = 'failing';
    const SUB_TYPE_WORKING = 'working';

    /** @var string Option holding the ids of the storages currently failing */
    const OPTION_FAILING_STORAGES = 'dupli_opt_failing_storages';

    /**
     * Class constructor
     *
     * @param string                $subType One of the SUB_TYPE_* values
     * @param AbstractStorageEntity $storage Storage
     * @param string                $reason  Why the storage is failing, empty when working
     */
    public function __construct(string $subType, AbstractStorageEntity $storage, string $reason = '')
    {
        $this->subType  = $subType;
        $this->severity = ($subType === self::SUB_TYPE_FAILING ? self::SEVERITY_WARNING : self::SEVERITY_INFO);
        $this->data     = [
            'storage_id'   => $storage->getId(),
            'storage_name' => $storage->getName(),
            'storage_type' => $storage->getStypeName(),
            'reason'       => $reason,
        ];
        if ($subType === self::SUB_TYPE_FAILING) {
            /* translators: %s: storage name */
            $this->title = sprintf(__('Storage %s is failing', 'duplicator'), $storage->getName());
        } else {
            /* translators: %s: storage name */
            $this->title = sprintf(__('Storage %s works again', 'duplicator'), $storage->getName());
        }
    }

    /**
     * Register the hooks that report a storage failing or working
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('duplicator_transfer_failed', [self::class, 'onTransferFailed'], 10, 2);
        add_action('duplicator_upload_complete', [self::class, 'onUploadComplete']);
        add_action('duplicator_after_storage_delete', [self::class, 'onStorageDeleted']);
    }

    /**
     * Log the storage as failing, unless it already is
     *
     * @param AbstractStorageEntity $storage Storage
     * @param string                $reason  Why it failed, may contain HTML
     *
     * @return void
     */
    public static function recordFailing(AbstractStorageEntity $storage, string $reason): void
    {
        $reason = rtrim(wp_strip_all_tags($reason), '.');
        if ($reason === '') {
            $reason = __('The storage type is not available on this site', 'duplicator');
        }
        self::recordState($storage, true, $reason);
    }

    /**
     * Upload failure hook
     *
     * @param UploadInfo $uploadInfo Upload info
     * @param Throwable  $failure    Terminal failure cause
     *
     * @return void
     */
    public static function onTransferFailed(UploadInfo $uploadInfo, Throwable $failure): void
    {
        if ($uploadInfo->isDownloadFromRemote()) {
            return;
        }
        // The provider's own message; the failure itself mostly carries the generic retry limit text
        $reason = $uploadInfo->status_message_details;
        if ($reason === '') {
            $reason = DupliException::fromThrowable($failure)->getUserMessage();
        }
        self::recordFailing($uploadInfo->getStorage(), $reason);
    }

    /**
     * Upload success hook
     *
     * @param UploadInfo $uploadInfo Upload info
     *
     * @return void
     */
    public static function onUploadComplete(UploadInfo $uploadInfo): void
    {
        if ($uploadInfo->isDownloadFromRemote()) {
            return;
        }
        self::recordState($uploadInfo->getStorage(), false);
    }

    /**
     * Forget a deleted storage
     *
     * @param int|string $storageId Storage id
     *
     * @return void
     */
    public static function onStorageDeleted($storageId): void
    {
        $storageId = (int) $storageId;
        $failing   = self::getFailingIds();
        if (in_array($storageId, $failing, true)) {
            self::saveFailingIds(array_diff($failing, [$storageId]));
        }
    }

    /**
     * Log a change of the storage state; never throws, so the Backup it runs in is never affected
     *
     * @param AbstractStorageEntity $storage Storage
     * @param bool                  $failing Whether the storage is failing
     * @param string                $reason  Why it is failing
     *
     * @return void
     */
    private static function recordState(AbstractStorageEntity $storage, bool $failing, string $reason = ''): void
    {
        try {
            // The default storage failing fails the Backup itself, and hidden storages are not shown to users
            if ($storage instanceof DefaultLocalStorage || $storage::isHidden()) {
                return;
            }
            $ids = self::getFailingIds();
            if (in_array($storage->getId(), $ids, true) === $failing) {
                return;
            }
            self::saveFailingIds($failing ? array_merge($ids, [$storage->getId()]) : array_diff($ids, [$storage->getId()]));
            (new self($failing ? self::SUB_TYPE_FAILING : self::SUB_TYPE_WORKING, $storage, $reason))->save();
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Activity log: storage status not logged');
        }
    }

    /**
     * @return int[]
     */
    private static function getFailingIds(): array
    {
        // Storages are network-wide, so their state lives on the main site
        $switched = is_multisite() && !is_main_site() && switch_to_blog(get_main_site_id());
        try {
            return array_map('intval', (array) get_option(self::OPTION_FAILING_STORAGES, []));
        } finally {
            if ($switched) {
                restore_current_blog();
            }
        }
    }

    /**
     * @param int[] $ids Storage ids
     *
     * @return void
     */
    private static function saveFailingIds(array $ids): void
    {
        $switched = is_multisite() && !is_main_site() && switch_to_blog(get_main_site_id());
        try {
            if ($ids === []) {
                delete_option(self::OPTION_FAILING_STORAGES);
            } else {
                update_option(self::OPTION_FAILING_STORAGES, array_values($ids), false);
            }
        } finally {
            if ($switched) {
                restore_current_blog();
            }
        }
    }

    /**
     * Detected during a Backup, not performed through the channel of the request that runs it
     *
     * @return bool
     */
    protected static function recordsVia(): bool
    {
        return false;
    }

    /**
     * Return entity type identifier
     *
     * @return string
     */
    public static function getType(): string
    {
        return 'storage_status';
    }

    /**
     * Return entity type label
     *
     * @return string
     */
    public static function getTypeLabel(): string
    {
        return __('Storage Status', 'duplicator');
    }

    /**
     * Return required capability for this log event
     *
     * @return string
     */
    public static function getCapability(): string
    {
        return CapMng::CAP_STORAGE;
    }

    /**
     * Return short description
     *
     * @return string
     */
    public function getShortDescription(): string
    {
        if ($this->subType === self::SUB_TYPE_FAILING) {
            return (string) $this->data['reason'];
        }
        return __('A Backup was uploaded to the storage', 'duplicator');
    }

    /**
     * Display detailed information in html format
     *
     * @return void
     */
    public function detailHtml(): void
    {
        TplMng::getInstance()->render(
            'admin_pages/activity_log/parts/storage_status_detail',
            [
                'failing' => ($this->subType === self::SUB_TYPE_FAILING),
                'data'    => $this->data,
            ]
        );
    }
}
