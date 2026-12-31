<?php

declare(strict_types=1);

namespace Duplicator\Models\ActivityLog;

use Duplicator\Core\Models\Api\AbstractApiEntity;
use Duplicator\Core\Views\TplMng;
use Duplicator\Utils\Logging\DupLog;
use Throwable;

/**
 * A change a user made to an entity of the entity API, one subclass per entity for the capability of its type
 */
abstract class AbstractLogEventEntityChange extends AbstractLogEvent
{
    const ACTION_CREATE     = 'create';
    const ACTION_UPDATE     = 'update';
    const ACTION_COPY       = 'copy';
    const ACTION_DELETE     = 'delete';
    const ACTION_CONNECT    = 'connect';
    const ACTION_DISCONNECT = 'disconnect';

    /**
     * Entity class the subclass logs the changes of
     *
     * @return class-string<AbstractApiEntity>
     */
    abstract protected static function entityClass(): string;

    /**
     * Class constructor
     *
     * @param string              $action     One of the ACTION_* values
     * @param array<string,mixed> $before     Entity values before the change, empty for none
     * @param array<string,mixed> $after      Entity values after the change, empty for a delete
     * @param string              $sourceName Name of the copied entity, empty when not a copy
     */
    public function __construct(string $action, array $before, array $after, string $sourceName = '')
    {
        $current     = ($after !== [] ? $after : $before);
        $currentUser = wp_get_current_user();

        $this->subType  = $action;
        $this->severity = ($action === self::ACTION_DELETE ? self::SEVERITY_WARNING : self::SEVERITY_INFO);
        $this->data     = [
            'user_id'      => get_current_user_id(),
            'user_display' => $currentUser->display_name ?: $currentUser->user_login ?: 'system',
            'role'         => !empty($currentUser->roles) ? $currentUser->roles[0] : 'unknown',
            'screen'       => self::getCurrentScreenId(),
            'ip_address'   => self::getClientIP(),
            'entity_id'    => (int) ($current['id'] ?? 0),
            'entity_name'  => (string) ($current['name'] ?? ''),
            'entity_type'  => (string) ($current['type'] ?? ''),
            'source_name'  => $sourceName,
            'changes'      => ($action === self::ACTION_UPDATE ? self::getChanges($before, $after) : []),
        ];
        $this->title    = sprintf(
            self::getActionTitleFormat($action),
            static::entityClass()::apiLabels()['singular'],
            $this->data['entity_name']
        );
    }

    /**
     * The entity values a later record() compares with, empty for an entity not saved yet or not exposed
     *
     * @param AbstractApiEntity $entity Entity about to change
     *
     * @return array<string,mixed>
     */
    public static function snapshot(AbstractApiEntity $entity): array
    {
        try {
            if ($entity->getId() <= 0 || self::getClassForEntity($entity) === null) {
                return [];
            }
            return $entity->toApi();
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Activity log: entity snapshot failed');
            return [];
        }
    }

    /**
     * Log a change a user made; never throws, so the change it logs is never reported as failed
     *
     * @param string              $action     One of the ACTION_* values
     * @param AbstractApiEntity   $entity     Entity after the change
     * @param array<string,mixed> $before     snapshot() taken before the change, needed by update and delete
     * @param string              $sourceName Name of the copied entity, for a copy
     *
     * @return void
     */
    public static function record(string $action, AbstractApiEntity $entity, array $before = [], string $sourceName = ''): void
    {
        try {
            /**
             * A requester changed an entity. Not fired for entities saved by an import or an upgrade.
             *
             * @param string              $action One of the ACTION_* values
             * @param AbstractApiEntity   $entity Entity after the change
             * @param array<string,mixed> $before snapshot() taken before the change, empty for a create or a copy
             */
            do_action('duplicator_entity_changed', $action, $entity, $before);
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Entity change listener failed on ' . $action);
        }

        try {
            $class = self::getClassForEntity($entity);
            if ($class === null || !$class::logsAction($action)) {
                return;
            }
            $after = ($action === self::ACTION_DELETE ? [] : $entity->toApi());
            $event = new $class($action, $before, $after, $sourceName);
            $event->save();
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Activity log: entity change ' . $action . ' not logged');
        }
    }

    /**
     * Log an admin form save: a create or a copy for an entity new before it, an update otherwise
     *
     * @param AbstractApiEntity   $entity     Saved entity
     * @param array<string,mixed> $before     snapshot() taken before the change
     * @param string              $sourceName Name of the copied entity, for a copy
     *
     * @return void
     */
    public static function recordSave(AbstractApiEntity $entity, array $before, string $sourceName = ''): void
    {
        if ($before !== []) {
            self::record(self::ACTION_UPDATE, $entity, $before);
        } elseif ($sourceName !== '') {
            self::record(self::ACTION_COPY, $entity, [], $sourceName);
        } else {
            self::record(self::ACTION_CREATE, $entity);
        }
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
        return true;
    }

    /**
     * Read-only fields an update also lists when their value changed, such as a value derived from settings
     * that are not API fields
     *
     * @return string[]
     */
    protected static function listedReadOnlyFields(): array
    {
        return [];
    }

    /**
     * The registered subclass that logs the entity, null when no registered subclass logs it or the entity is not exposed
     *
     * @param AbstractApiEntity $entity Entity
     *
     * @return ?class-string<AbstractLogEventEntityChange>
     */
    private static function getClassForEntity(AbstractApiEntity $entity): ?string
    {
        foreach (LogUtils::getRegisteredLogTypes() as $type) {
            $class = LogUtils::getClassByType($type);
            if (!is_subclass_of($class, self::class)) {
                continue;
            }
            $entityClass = $class::entityClass();
            if ($entityClass::apiSlug() === $entity::apiSlug() && $entityClass::apiExposes($entity)) {
                return $class;
            }
        }
        return null;
    }

    /**
     * The writable fields, and the listed read-only ones, whose value changed
     *
     * @param array<string,mixed> $before Values before
     * @param array<string,mixed> $after  Values after
     *
     * @return array<string,array{0:mixed,1:mixed}> Field name => [old, new]
     */
    private static function getChanges(array $before, array $after): array
    {
        $changes = [];
        $listed  = static::listedReadOnlyFields();
        foreach (static::entityClass()::apiFields() as $field) {
            $name = $field->getName();
            if (!$field->isReadable() || (!$field->isWritable() && !in_array($name, $listed, true))) {
                continue;
            }
            $old = $before[$name] ?? null;
            if ($old !== $after[$name]) {
                $changes[$name] = [
                    $old,
                    $after[$name],
                ];
            }
        }
        return $changes;
    }

    /**
     * Title format of the action: 1 is the entity label, 2 the entity name
     *
     * @param string $action One of the ACTION_* values
     *
     * @return string
     */
    private static function getActionTitleFormat(string $action): string
    {
        switch ($action) {
            case self::ACTION_CREATE:
                /* translators: 1: entity label such as Template, 2: entity name */
                return __('%1$s created: %2$s', 'duplicator');
            case self::ACTION_COPY:
                /* translators: 1: entity label such as Template, 2: entity name */
                return __('%1$s copied: %2$s', 'duplicator');
            case self::ACTION_DELETE:
                /* translators: 1: entity label such as Template, 2: entity name */
                return __('%1$s deleted: %2$s', 'duplicator');
            case self::ACTION_CONNECT:
                /* translators: 1: entity label such as Storage, 2: entity name */
                return __('%1$s connected: %2$s', 'duplicator');
            case self::ACTION_DISCONNECT:
                /* translators: 1: entity label such as Storage, 2: entity name */
                return __('%1$s disconnected: %2$s', 'duplicator');
            default:
                /* translators: 1: entity label such as Template, 2: entity name */
                return __('%1$s updated: %2$s', 'duplicator');
        }
    }

    /**
     * Return required capability for this log event
     *
     * @return string
     */
    public static function getCapability(): string
    {
        return static::entityClass()::apiCapability();
    }

    /**
     * Return short description
     *
     * @return string
     */
    public function getShortDescription(): string
    {
        $user = (string) $this->data['user_display'];
        switch ($this->subType) {
            case self::ACTION_UPDATE:
                if ($this->data['changes'] === []) {
                    /* translators: %s: user name */
                    return sprintf(__('Saved by %s, no listed field changed', 'duplicator'), $user);
                }
                return sprintf(
                    /* translators: 1: user name, 2: comma separated field names */
                    __('Changed by %1$s: %2$s', 'duplicator'),
                    $user,
                    implode(', ', array_keys($this->data['changes']))
                );
            case self::ACTION_COPY:
                /* translators: 1: name of the copied entity, 2: user name */
                return sprintf(__('Copy of %1$s, by %2$s', 'duplicator'), $this->data['source_name'], $user);
            default:
                if ($this->data['entity_type'] !== '') {
                    /* translators: 1: entity type such as Local or Dropbox, 2: user name */
                    return sprintf(__('%1$s, by %2$s', 'duplicator'), $this->data['entity_type'], $user);
                }
                /* translators: %s: user name */
                return sprintf(__('By %s', 'duplicator'), $user);
        }
    }

    /**
     * Display detailed information in html format
     *
     * @return void
     */
    public function detailHtml(): void
    {
        TplMng::getInstance()->render(
            'admin_pages/activity_log/parts/entity_change_detail',
            [
                'entityLabel' => static::entityClass()::apiLabels()['singular'],
                'data'        => $this->data,
            ]
        );
    }
}
