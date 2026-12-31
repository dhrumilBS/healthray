<?php

declare(strict_types=1);

namespace Duplicator\Models\ActivityLog;

use Duplicator\Models\Storages\AbstractStorageEntity;

/**
 * A change a user made to a storage; deletions keep their own event, LogEventStorageDelete
 */
class LogEventStorageChange extends AbstractLogEventEntityChange
{
    /**
     * Entity class the subclass logs the changes of
     *
     * @return class-string<AbstractStorageEntity>
     */
    protected static function entityClass(): string
    {
        return AbstractStorageEntity::class;
    }

    /**
     * Whether the subclass logs the action, false for one another event already logs
     *
     * @param string $action One of the ACTION_* values
     *
     * @return bool
     */
    protected static function logsAction(string $action): bool
    {
        return $action !== self::ACTION_DELETE;
    }

    /**
     * The storage location comes from its connection settings, which are not API fields
     *
     * @return string[]
     */
    protected static function listedReadOnlyFields(): array
    {
        return ['location'];
    }

    /**
     * Return entity type identifier
     *
     * @return string
     */
    public static function getType(): string
    {
        return 'storage_change';
    }

    /**
     * Return entity type label
     *
     * @return string
     */
    public static function getTypeLabel(): string
    {
        return __('Storage Changes', 'duplicator');
    }
}
