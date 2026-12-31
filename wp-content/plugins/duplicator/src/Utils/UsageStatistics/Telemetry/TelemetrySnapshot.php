<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry;

use Duplicator\Core\UniqueId;
use Duplicator\Libs\Snap\SnapURL;
use Duplicator\Libs\Snap\SnapUtil;
use Duplicator\Libs\WpUtils\WpDbUtils;
use Duplicator\Utils\Logging\DupLog;
use Throwable;
use Duplicator\Installer\Utils\Telemetry\TelemetryProtocol;

/**
 * Builds the telemetry snapshot from core data and addon enrichment filters.
 */
class TelemetrySnapshot
{
    /**
     * Build the snapshot payload.
     *
     * @return array<string, mixed>
     */
    public static function collect(): array
    {
        $base = TelemetrySnapshotData::collect();

        // Identity envelope shared with the events POST.
        $base = array_merge($base, self::collectIdentity());

        $base['protocol_version'] = TelemetryProtocol::PROTOCOL_VERSION;

        $base = array_merge($base, self::collectEnvironment());

        $base['backup_failures_streak'] = self::getFailureStreak();

        /**
         * Add fields to the snapshot. Whoever owns a field adds it here, under a key
         * namespace of its own, following the naming and unit conventions of the
         * telemetry contract; a field nobody adds is not sent.
         *
         * @param array<string, mixed> $payload Snapshot payload
         */
        return apply_filters('duplicator_telemetry_snapshot', $base);
    }

    /**
     * Identification envelope shared by every payload sent to the worker
     * (snapshot and events). Single source of truth for license/site
     * identification — keeping it here prevents drift between the snapshot
     * and event POSTs.
     *
     * @return array<string, mixed>
     */
    public static function collectIdentity(): array
    {
        $identity = [
            'identifier' => UniqueId::getInstance()->getIdentifier(),
            'site_url'   => get_site_url(),
            // Local by its URL, or declared so through the WordPress environment type
            'is_local'   => SnapURL::isLocal(get_site_url()) || wp_get_environment_type() === 'local',
            'variant'    => strtolower(DUPLICATOR____TYPE),
        ];

        /**
         * Add variant-owned identity fields to the telemetry envelope.
         *
         * @param array<string, mixed> $identity Core site identity
         */
        return apply_filters('duplicator_telemetry_identity', $identity);
    }

    /**
     * Machine / environment block shared by both POST envelopes (snapshot and
     * events). Read live from the running server, sent once per POST.
     *
     * `server_memory` (MB) / `server_timeout` (s) are PHP's memory_limit /
     * max_execution_time — named apart from the backup-only max_build_time
     * (a plugin setting, not the PHP limit).
     *
     * @return array<string, mixed>
     */
    public static function collectEnvironment(): array
    {
        return [
            'php_version'    => TelemetryProtocol::phpVersion(),
            'wp_version'     => get_bloginfo('version'),
            'db_version'     => TelemetryProtocol::dbVersion(WpDbUtils::getDbEngine(), (string) WpDbUtils::getVersion()),
            'web_server'     => TelemetryProtocol::webServer(),
            'server_memory'  => TelemetryProtocol::iniMb('memory_limit'),
            'server_timeout' => (int) SnapUtil::phpIniGet('max_execution_time', 0, 'int'),
            'wp_cron_mode'   => self::resolveWpCronMode(),
        ];
    }

    /**
     * How WP-Cron is configured on this site. `disabled` (DISABLE_WP_CRON) means
     * WP's pseudo-cron never spawns — note this is NOT "cron is broken": the host
     * may run a real system cron hitting wp-cron.php. `alternate` (ALTERNATE_WP_CRON)
     * is the redirect-based fallback. `default` is the out-of-the-box spawn.
     *
     * @return string One of: default, disabled, alternate
     */
    private static function resolveWpCronMode(): string
    {
        if (defined('DISABLE_WP_CRON') && DISABLE_WP_CRON) {
            return 'disabled';
        }
        if (defined('ALTERNATE_WP_CRON') && ALTERNATE_WP_CRON) {
            return 'alternate';
        }
        return 'default';
    }

    /**
     * Send the snapshot to the worker. Returns true on success.
     *
     * @return bool
     */
    public static function send(): bool
    {
        try {
            if (!TelemetryClient::isEnabled()) {
                return false;
            }

            if (!TelemetryClient::post(TelemetryProtocol::ROUTE_SNAPSHOT, self::collect())) {
                return false;
            }

            TelemetryEntity::getInstance()->markSnapshotSent();
            return true;
        } catch (Throwable $e) {
            DupLog::traceException($e, 'Telemetry snapshot send failed.');
            return false;
        }
    }

    /**
     * Check whether no snapshot exists or the latest one is a week old.
     *
     * @return bool
     */
    public static function isDue(): bool
    {
        $lastSentAt = TelemetryEntity::getInstance()->getLastSnapshotSentAt();
        return $lastSentAt === 0 || $lastSentAt + WEEK_IN_SECONDS <= time();
    }

    /**
     * Cron handler for the steady-state weekly snapshot. Runs independently
     * from the Connect cron so we don't inherit Connect's randomized delay.
     *
     * @return void
     */
    public static function cronSend(): void
    {
        self::send();
    }

    /**
     * Read the current failure-streak counter.
     *
     * @return int
     */
    public static function getFailureStreak(): int
    {
        return TelemetryEntity::getInstance()->getFailureStreak();
    }

    /**
     * Increment the failure-streak counter. Called on `duplicator_build_fail`
     * by TelemetryEvents after cancellation outcomes have been excluded.
     *
     * @return void
     */
    public static function incrementFailureStreak(): void
    {
        TelemetryEntity::getInstance()->incrementFailureStreak();
    }

    /**
     * Reset the failure-streak counter to zero. Called on a successful
     * `duplicator_package_transfer_completed`.
     *
     * @return void
     */
    public static function resetFailureStreak(): void
    {
        TelemetryEntity::getInstance()->resetFailureStreak();
    }
}
