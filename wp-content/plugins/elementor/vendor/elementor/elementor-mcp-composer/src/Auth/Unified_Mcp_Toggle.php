<?php

namespace Elementor\MCP\Composer\Auth;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide Unified MCP (Connect action token) availability.
 */
class Unified_Mcp_Toggle {

	const OPTION_NAME = 'elementor_mcp_unified_enabled';

	private const MISSING_OPTION_VALUE = '__elementor_mcp_unified_missing__';

	/**
	 * Whether Unified MCP action-token auth is enabled for this request.
	 *
	 * Precedence: constant, site option, then the unified_enabled filter as final override.
	 *
	 * @return bool
	 */
	public static function is_enabled(): bool {
		$value = self::get_stored_enabled();

		if ( ! function_exists( 'apply_filters' ) ) {
			return $value;
		}

		return (bool) apply_filters( Mcp_Bearer_Authenticator::UNIFIED_ENABLED_FILTER, $value );
	}

	/**
	 * Stored enablement before the unified_enabled filter (constant or option).
	 *
	 * @return bool
	 */
	public static function get_stored_enabled(): bool {
		if ( defined( 'ELEMENTOR_MCP_UNIFIED_ENABLED' ) ) {
			return (bool) ELEMENTOR_MCP_UNIFIED_ENABLED;
		}

		$value = \get_option( self::OPTION_NAME, null );

		if ( null === $value ) {
			return false;
		}

		return (bool) $value;
	}

	/**
	 * Whether the toggle is locked by a constant or filter hook.
	 *
	 * @return bool
	 */
	public static function is_forced(): bool {
		return null !== self::get_forced_by();
	}

	/**
	 * @return 'constant'|'filter'|null
	 */
	public static function get_forced_by(): ?string {
		if ( defined( 'ELEMENTOR_MCP_UNIFIED_ENABLED' ) ) {
			return 'constant';
		}

		if ( function_exists( 'has_filter' ) && has_filter( Mcp_Bearer_Authenticator::UNIFIED_ENABLED_FILTER ) ) {
			return 'filter';
		}

		return null;
	}

	/**
	 * Persist Unified MCP enablement when not forced.
	 *
	 * @param bool $enabled Target state.
	 * @return bool
	 */
	public static function set_enabled( bool $enabled ): bool {
		if ( self::is_forced() ) {
			return false;
		}

		$current_value = \get_option( self::OPTION_NAME, self::MISSING_OPTION_VALUE );
		$updated       = self::MISSING_OPTION_VALUE === $current_value
			? \add_option( self::OPTION_NAME, $enabled, '', false )
			: \update_option( self::OPTION_NAME, $enabled );

		return $updated || self::get_stored_enabled() === $enabled;
	}

	/**
	 * Settings payload for diagnostics and host integrations.
	 *
	 * @return array{unified_enabled: bool, unified_forced: bool, unified_forced_by: string|null}
	 */
	public static function get_settings_data(): array {
		$forced_by = self::get_forced_by();

		return [
			'unified_enabled'     => self::is_enabled(),
			'unified_forced'      => null !== $forced_by,
			'unified_forced_by'   => $forced_by,
		];
	}
}
