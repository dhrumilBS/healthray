<?php
namespace Manage\Classes;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class System_User {

	const STATUS_USER_NOT_EXISTS = 'user_not_exists';

	const STATUS_USER_NO_PERMISSIONS = 'user_no_permissions';

	const STATUS_OK = 'ok';

	const LEGACY_LOGIN = 'manage-system-user';

	/**
	 * Set to 'yes' once the legacy login check has been completed.
	 *
	 * @todo Remove this option, maybe_migrate_legacy_login() and its call in
	 *       Route::token_authentication() once all sites have been migrated.
	 */
	const LOGIN_MIGRATED_OPTION = 'manage_system_user_login_migrated';

	private static function generate_system_username(): string {
		return self::LEGACY_LOGIN . '-' . substr( wp_hash( wp_generate_uuid4() ), 0, 8 );
	}

	/**
	 * Renames a system user that still has the legacy static login to a hashed one.
	 * The user ID, role and meta are preserved.
	 *
	 * @return true|\WP_Error
	 */
	private static function migrate_legacy_login( \WP_User $user ) {
		if ( self::LEGACY_LOGIN !== $user->user_login ) {
			return true;
		}

		global $wpdb;

		$updated = $wpdb->update(
			$wpdb->users,
			[ 'user_login' => self::generate_system_username() ],
			[ 'ID' => $user->ID ]
		);

		if ( false === $updated ) {
			return new \WP_Error( 'system_user_migration_failed', esc_html__( 'Failed to update the system user login.', 'manage' ) );
		}

		clean_user_cache( $user->ID );

		return true;
	}

	/**
	 * Migrates a legacy system user login once per site. A site that has no
	 * system user needs no migration, as new users are created with a hashed login.
	 */
	public static function maybe_migrate_legacy_login(): void {
		if ( 'yes' === get_option( self::LOGIN_MIGRATED_OPTION ) ) {
			return;
		}

		$system_user = self::get_system_user();

		if ( $system_user ) {
			$result = self::migrate_legacy_login( $system_user );

			if ( is_wp_error( $result ) ) {
				Logger::error( 'Failed to migrate system user login: ' . esc_html( $result->get_error_message() ) );
				return;
			}
		}

		update_option( self::LOGIN_MIGRATED_OPTION, 'yes', false );
	}

	public static function get_system_user(): ?\WP_User {
		$users = get_users( [
			'meta_key' => '_manage_system_user',
			'meta_value' => 'yes',
		] );

		if ( empty( $users ) || ! is_array( $users ) ) {
			return null;
		}

		return $users[0];
	}

	public static function get_user_status( $system_user = null ): string {
		if ( ! $system_user ) {
			$system_user = self::get_system_user();
		}

		if ( ! $system_user ) {
			return self::STATUS_USER_NOT_EXISTS;
		}

		if ( ! user_can( $system_user, 'manage_options' ) ) {
			return self::STATUS_USER_NO_PERMISSIONS;
		}

		return self::STATUS_OK;
	}

	private static function create_system_user() {
		$password = wp_generate_password( 64, true, true );

		$user_id = wp_insert_user( [
			'user_login' => self::generate_system_username(),
			'user_pass' => $password,
			'role' => 'administrator',
		] );

		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}

		$user_metas = [
			'_manage_system_user' => 'yes',
			'_manage_system_user_created_at' => current_time( 'mysql' ),
		];

		foreach ( $user_metas as $meta_key => $meta_value ) {
			update_user_meta( $user_id, $meta_key, $meta_value );
		}

		return get_user_by( 'id', $user_id );
	}

	private static function fix_system_user_permissions() {
		$system_user = self::get_system_user();

		if ( ! $system_user ) {
			return new \WP_Error( 'user_not_exists', esc_html__( 'System user does not exist.', 'manage' ) );
		}

		if ( ! user_can( $system_user, 'manage_options' ) ) {
			$system_user->set_role( 'administrator' );
			return true;
		}

		return new \WP_Error( 'user_already_has_permissions', esc_html__( 'System user already has administrator permissions.', 'manage' ) );
	}

	public static function autofix_system_user() {
		$system_user = static::get_system_user();

		if ( $system_user ) {
			$migrated = static::migrate_legacy_login( $system_user );

			if ( is_wp_error( $migrated ) ) {
				return $migrated;
			}

			$system_user = static::get_system_user();
		}

		$user_status = static::get_user_status( $system_user );

		if ( static::STATUS_OK === $user_status ) {
			return true;
		}

		if ( static::STATUS_USER_NOT_EXISTS === $user_status ) {
			$system_user = static::create_system_user();

			if ( is_wp_error( $system_user ) ) {
				return $system_user;
			}

			return true;
		}

		if ( static::STATUS_USER_NO_PERMISSIONS === $user_status ) {
			$is_updated = static::fix_system_user_permissions();

			if ( is_wp_error( $is_updated ) ) {
				return $is_updated;
			}
		}

		return true;
	}
}
