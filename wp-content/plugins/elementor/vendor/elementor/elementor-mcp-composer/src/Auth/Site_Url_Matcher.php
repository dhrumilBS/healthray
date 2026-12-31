<?php

namespace Elementor\MCP\Composer\Auth;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Compares site URLs, and decides where the rules relax for local development.
 */
class Site_Url_Matcher {

	const LOCAL_ENVIRONMENT_TYPES = [ 'local', 'development' ];

	/**
	 * @param string $first_url  First URL to compare.
	 * @param string $second_url Second URL to compare.
	 * @return bool
	 */
	public static function urls_match( string $first_url, string $second_url ): bool {
		$first_normalized  = rtrim( $first_url, '/' );
		$second_normalized = rtrim( $second_url, '/' );

		if ( $first_normalized === $second_normalized ) {
			return true;
		}

		// Local stacks often register https and serve http. Never relaxed on a production site.
		if ( ! self::is_local_environment() ) {
			return false;
		}

		$first_host  = strtolower( (string) wp_parse_url( $first_normalized, PHP_URL_HOST ) );
		$second_host = strtolower( (string) wp_parse_url( $second_normalized, PHP_URL_HOST ) );

		if ( $first_host === $second_host && self::is_local_host( $first_host ) ) {
			$first_without_scheme  = preg_replace( '#^https?://#i', '', $first_normalized );
			$second_without_scheme = preg_replace( '#^https?://#i', '', $second_normalized );

			return null !== $first_without_scheme && $first_without_scheme === $second_without_scheme;
		}

		return false;
	}

	/**
	 * @return bool
	 */
	public static function is_local_environment(): bool {
		return function_exists( 'wp_get_environment_type' )
			&& in_array( wp_get_environment_type(), self::LOCAL_ENVIRONMENT_TYPES, true );
	}

	/**
	 * @param string $host Lowercase hostname.
	 * @return bool
	 */
	public static function is_loopback_host( string $host ): bool {
		return in_array( $host, [ 'localhost', '127.0.0.1', '[::1]' ], true );
	}

	/**
	 * @param string $host Lowercase hostname.
	 * @return bool
	 */
	private static function is_local_host( string $host ): bool {
		if ( self::is_loopback_host( $host ) ) {
			return true;
		}

		$suffix = '.local';
		$length = strlen( $suffix );

		return strlen( $host ) > $length && substr( $host, -$length ) === $suffix;
	}
}
