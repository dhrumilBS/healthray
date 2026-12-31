<?php

declare(strict_types=1);

namespace Duplicator\Models\ActivityLog;

use Duplicator\Core\CapMng;
use Duplicator\Core\Views\TplMng;
use Duplicator\Package\AbstractPackage;
use Duplicator\Utils\Logging\DupLog;
use Throwable;

/**
 * A user's request to cancel a Backup or its transfer; the Backup's own events tell how it ended
 */
class LogEventBackupCancel extends AbstractLogEvent
{
    const SUB_TYPE_BUILD    = 'build';
    const SUB_TYPE_TRANSFER = 'transfer';

    /**
     * Class constructor
     *
     * @param AbstractPackage $package Backup asked to stop
     */
    public function __construct(AbstractPackage $package)
    {
        $currentUser    = wp_get_current_user();
        $this->subType  = ($package->getStatus() === AbstractPackage::STATUS_STORAGE_PROCESSING ? self::SUB_TYPE_TRANSFER : self::SUB_TYPE_BUILD);
        $this->severity = self::SEVERITY_INFO;
        $this->data     = [
            'user_id'      => get_current_user_id(),
            'user_display' => $currentUser->display_name ?: $currentUser->user_login ?: 'system',
            'role'         => !empty($currentUser->roles) ? $currentUser->roles[0] : 'unknown',
            'screen'       => self::getCurrentScreenId(),
            'ip_address'   => self::getClientIP(),
            'package_id'   => $package->getId(),
            'package_name' => $package->getName(),
        ];
        if ($this->subType === self::SUB_TYPE_TRANSFER) {
            /* translators: %s: Backup name */
            $this->title = sprintf(__('Transfer cancel requested: %s', 'duplicator'), $package->getName());
        } else {
            /* translators: %s: Backup name */
            $this->title = sprintf(__('Backup cancel requested: %s', 'duplicator'), $package->getName());
        }
    }

    /**
     * Log a cancel request for a queued or running Backup; never throws, so the cancel is never reported as failed
     *
     * @param AbstractPackage $package Backup asked to stop
     *
     * @return void
     */
    public static function record(AbstractPackage $package): void
    {
        $status = $package->getStatus();
        if ($status < AbstractPackage::STATUS_PRE_PROCESS || $status >= AbstractPackage::STATUS_COMPLETE) {
            return;
        }
        try {
            (new self($package))->save();
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Activity log: cancel request of Backup ' . $package->getId() . ' not logged');
        }
    }

    /**
     * Return entity type identifier
     *
     * @return string
     */
    public static function getType(): string
    {
        return 'backup_cancel';
    }

    /**
     * Return entity type label
     *
     * @return string
     */
    public static function getTypeLabel(): string
    {
        return __('Backup Management', 'duplicator');
    }

    /**
     * Return required capability for this log event
     *
     * @return string
     */
    public static function getCapability(): string
    {
        return CapMng::CAP_BASIC;
    }

    /**
     * Return object type label
     *
     * @return string
     */
    public function getObjectTypeLabel(): string
    {
        return __('Backup Cancellation', 'duplicator');
    }

    /**
     * Return short description
     *
     * @return string
     */
    public function getShortDescription(): string
    {
        $name = $this->data['package_name'];
        $user = $this->data['user_display'];
        if ($this->subType === self::SUB_TYPE_TRANSFER) {
            /* translators: 1: Backup name, 2: user name */
            return sprintf(__('%2$s asked to stop the transfer of Backup "%1$s"', 'duplicator'), $name, $user);
        }
        /* translators: 1: Backup name, 2: user name */
        return sprintf(__('%2$s asked to cancel Backup "%1$s"', 'duplicator'), $name, $user);
    }

    /**
     * Display detailed information in html format
     *
     * @return void
     */
    public function detailHtml(): void
    {
        TplMng::getInstance()->render(
            'admin_pages/activity_log/parts/backup_cancel_detail',
            ['data' => $this->data]
        );
    }
}
