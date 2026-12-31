<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry;

use Duplicator\Core\Exceptions\DupliException;
use Duplicator\Core\Models\Api\AbstractApiEntity;
use Duplicator\Installer\Package\ArchiveDescriptor;
use Duplicator\Models\Storages\AbstractStorageEntity;
use Duplicator\Models\TemplateEntity;
use Duplicator\Package\DupPackage;
use Duplicator\Utils\UsageStatistics\Telemetry\Actions\ActionTracker;
use WP_Error;
use Duplicator\Installer\Utils\Telemetry\TelemetryProtocol;

/**
 * Declares the telemetry actions of storages, templates, Backups and settings, and counts the ones a requester asks for through a change of an entity
 */
class TelemetryActions
{
    /** @var string[] Fields of every storage action */
    const STORAGE_FIELDS = ['storage_type'];

    /** @var string[] Fields of every template action */
    const TEMPLATE_FIELDS = [
        'components',
        'encrypted',
        'file_filters',
        'db_filters',
        'prefill_basic',
        'prefill_cpanel',
    ];

    /**
     * Declare the actions and count the entity changes
     *
     * @return void
     */
    public static function register(): void
    {
        foreach (['create', 'update', 'copy', 'delete', 'connect', 'disconnect', 'test'] as $verb) {
            ActionTracker::define('storage.' . $verb, self::STORAGE_FIELDS);
        }
        foreach (['create', 'update', 'copy', 'delete'] as $verb) {
            ActionTracker::define('template.' . $verb, self::TEMPLATE_FIELDS);
        }
        ActionTracker::define('backup.delete', ['storage_type']);
        ActionTracker::define('backup.transfer', ['from_storage', 'to_storage']);
        ActionTracker::define('settings.update', ['section']);

        add_action('duplicator_entity_changed', [self::class, 'onEntityChanged'], 10, 2);
    }

    /**
     * Count the change of a storage or a template
     *
     * @param string            $action One of the AbstractLogEventEntityChange::ACTION_* values
     * @param AbstractApiEntity $entity Entity after the change
     *
     * @return void
     */
    public static function onEntityChanged(string $action, AbstractApiEntity $entity): void
    {
        $params = self::entityParams($entity);
        $key    = $entity::apiSlug() . '.' . $action;
        if ($params !== null && ActionTracker::isDefined($key)) {
            ActionTracker::count($key, $params, $entity);
        }
    }

    /**
     * Count one failed change of a storage or a template, the counterpart of the change counted on duplicator_entity_changed
     *
     * @param string            $action  One of the AbstractLogEventEntityChange::ACTION_* values
     * @param AbstractApiEntity $entity  Entity the change was for
     * @param string            $message What failed
     * @param int               $code    One of the DupliException::CODE_* values
     *
     * @return void
     */
    public static function failEntityChange(
        string $action,
        AbstractApiEntity $entity,
        string $message,
        int $code = DupliException::CODE_ERROR
    ): void {
        $params = self::entityParams($entity);
        if ($params !== null) {
            ActionTracker::fail($entity::apiSlug() . '.' . $action, new DupliException($message, $code), $params, $entity);
        }
    }

    /**
     * The function that computes the parameters of a storage or a template action
     *
     * @param AbstractApiEntity $entity Entity
     *
     * @return ?callable():array<string,mixed> Null for an entity whose actions are not counted here
     */
    private static function entityParams(AbstractApiEntity $entity): ?callable
    {
        if ($entity instanceof AbstractStorageEntity) {
            return fn(): array => self::storageParams($entity);
        }
        // Only the exact template type: a subclass reports its own actions
        if ($entity instanceof TemplateEntity && $entity::getType() === TemplateEntity::getType()) {
            return fn(): array => self::templateParams($entity);
        }
        return null;
    }

    /**
     * The failure of a request answered with an error: a refused request, one that is not valid or in conflict, is not an execution
     *
     * @param mixed $result Result of the request
     *
     * @return ?DupliException Null when it succeeded
     */
    public static function requestFailure($result): ?DupliException
    {
        if (!$result instanceof WP_Error) {
            return null;
        }
        $data   = $result->get_error_data();
        $status = is_array($data) ? (int) ($data['status'] ?? 500) : 500;
        // The error code, never the translated message, so the same failure has the same fingerprint in every language
        return new DupliException(
            (string) $result->get_error_code(),
            $status < 500 ? DupliException::CODE_INVALID_REQUEST : DupliException::CODE_ERROR
        );
    }

    /**
     * Run a request that answers with an error instead of throwing as an action
     *
     * @template T
     *
     * @param string                                             $action  Action key
     * @param array<string,mixed>|callable():array<string,mixed> $params  Parameters of the execution, or the function that computes them
     * @param callable():T                                       $request The request
     *
     * @return T
     */
    public static function trackRequest(string $action, $params, callable $request)
    {
        return ActionTracker::runChecked($action, $request, [self::class, 'requestFailure'], $params);
    }

    /**
     * The types of the storages that hold the Backups, each storage resolved once
     *
     * @param DupPackage[] $packages Backups
     *
     * @return string[]
     */
    public static function backupStorageTypes(array $packages): array
    {
        $types = [];
        foreach ($packages as $package) {
            foreach ($package->upload_infos as $info) {
                if ($info->hasCompleted(true) && !isset($types[$info->getStorageId()])) {
                    $types[$info->getStorageId()] = TelemetryEvents::storageTypeName($info);
                }
            }
        }
        return array_values(array_unique($types));
    }

    /**
     * @param AbstractStorageEntity $storage Storage
     *
     * @return array<string,mixed>
     */
    public static function storageParams(AbstractStorageEntity $storage): array
    {
        return ['storage_type' => TelemetryEvents::storageTypeName($storage)];
    }

    /**
     * The fields of a template computed here; whoever owns another one declares it on the duplicator_telemetry_action_fields
     * filter and gives it through the duplicator_telemetry_action_params filter
     *
     * @param TemplateEntity $template Template
     *
     * @return array<string,mixed>
     */
    public static function templateParams(TemplateEntity $template): array
    {
        return [
            'components'     => TelemetryProtocol::componentNames($template->components),
            'encrypted'      => (int) ((int) $template->installer_opts_secure_on === ArchiveDescriptor::SECURE_MODE_ARC_ENCRYPT),
            'file_filters'   => (int) $template->archive_filter_on,
            'db_filters'     => (int) $template->database_filter_on,
            'prefill_basic'  => (int) (
                $template->installer_opts_db_host !== '' ||
                $template->installer_opts_db_name !== '' ||
                $template->installer_opts_db_user !== ''
            ),
            'prefill_cpanel' => (int) $template->installer_opts_cpnl_enable,
        ];
    }
}
