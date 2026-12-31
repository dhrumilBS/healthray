<?php

namespace Elementor\MCP\Composer\Auth\Jwt;

use Elementor\MCP\Composer\Auth\Site_Url_Matcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supplies the issuer's signing keys, fetching and caching the JWKS.
 */
class Jwks_Provider {

	const CACHE_KEY = 'elementor_mcp_jwks';

	/**
	 * How long fetched keys are used without asking the issuer again.
	 */
	const CACHE_TTL_SECONDS = 900;

	/**
	 * How long fetched keys are kept. Past the fresh window they are used only
	 * when a refresh cannot run (issuer down, or another request is refreshing).
	 */
	const STALE_TTL_SECONDS = 3600;

	const FAILURE_KEY = 'elementor_mcp_jwks_fetch_failed';

	const FAILURE_TTL_SECONDS = 60;

	const REFRESH_LOCK_KEY = 'elementor_mcp_jwks_refresh_lock';

	const REFRESH_LOCK_TTL_SECONDS = 10;

	const FETCH_TIMEOUT_SECONDS = 3;

	const MAX_RESPONSE_BYTES = 65536;

	const MAX_KEYS = 16;

	/**
	 * JWT issuer the keys belong to (no trailing slash).
	 *
	 * @var string
	 */
	private $issuer;

	/**
	 * @param string $issuer JWT issuer, without trailing slash.
	 */
	public function __construct( string $issuer ) {
		$this->issuer = rtrim( $issuer, '/' );
	}

	/**
	 * @param string $issuer JWT issuer.
	 * @return string
	 */
	public static function cache_key_for( string $issuer ): string {
		return self::CACHE_KEY . '_' . md5( rtrim( $issuer, '/' ) );
	}

	/**
	 * @param string $issuer JWT issuer.
	 * @return string
	 */
	public static function failure_key_for( string $issuer ): string {
		return self::FAILURE_KEY . '_' . md5( rtrim( $issuer, '/' ) );
	}

	/**
	 * @param string $issuer JWT issuer.
	 * @return string
	 */
	public static function refresh_lock_key_for( string $issuer ): string {
		return self::REFRESH_LOCK_KEY . '_' . md5( rtrim( $issuer, '/' ) );
	}

	/**
	 * Find the issuer key with the given ID.
	 *
	 * @param string $kid Key ID from the token header.
	 * @return array<string, mixed>|null The JWK, or null when the issuer has no such key.
	 */
	public function find_key( string $kid ): ?array {
		$jwk = $this->find_jwk_by_kid( $this->get_jwks( false ), $kid );

		// An unknown key ID can mean the issuer rotated keys. Ask again, at most once per lock window.
		if ( null === $jwk ) {
			$jwk = $this->find_jwk_by_kid( $this->get_jwks( true ), $kid );
		}

		return $jwk;
	}

	/**
	 * Issuer signing keys, from cache when possible.
	 *
	 * Makes at most one remote request per call, and none while a recent
	 * failure is remembered, so unauthenticated requests cannot hold PHP workers
	 * on an unreachable issuer.
	 *
	 * @param bool $force_refresh Ask the issuer even when the cached keys are still fresh.
	 * @return array<int, array<string, mixed>>
	 */
	private function get_jwks( bool $force_refresh ): array {
		$cache_key   = self::cache_key_for( $this->issuer );
		$cached      = get_transient( $cache_key );
		$cached_keys = null;
		$is_fresh    = false;

		if ( is_array( $cached ) && isset( $cached['keys'] ) && is_array( $cached['keys'] ) ) {
			$cached_keys = $cached['keys'];
			$fetched_at  = isset( $cached['fetched_at'] ) ? (int) $cached['fetched_at'] : 0;
			$is_fresh    = ( time() - $fetched_at ) < self::CACHE_TTL_SECONDS;
		}

		if ( null !== $cached_keys && $is_fresh && ! $force_refresh ) {
			return $cached_keys;
		}

		if ( ! $this->may_fetch( null !== $cached_keys ) ) {
			return $cached_keys ?? [];
		}

		set_transient( self::refresh_lock_key_for( $this->issuer ), 1, self::REFRESH_LOCK_TTL_SECONDS );

		$keys = $this->fetch_from_remote();
		if ( null === $keys ) {
			set_transient( self::failure_key_for( $this->issuer ), 1, self::FAILURE_TTL_SECONDS );

			return $cached_keys ?? [];
		}

		set_transient(
			$cache_key,
			[
				'keys'       => $keys,
				'fetched_at' => time(),
			],
			self::STALE_TTL_SECONDS
		);

		return $keys;
	}

	/**
	 * @param bool $has_cached_keys Whether there are cached keys to fall back on.
	 * @return bool
	 */
	private function may_fetch( bool $has_cached_keys ): bool {
		if ( get_transient( self::failure_key_for( $this->issuer ) ) ) {
			return false;
		}

		return ! ( $has_cached_keys && get_transient( self::refresh_lock_key_for( $this->issuer ) ) );
	}

	/**
	 * @return array<int, array<string, mixed>>|null Keys, or null when the issuer gave no usable key set.
	 */
	private function fetch_from_remote(): ?array {
		if ( ! $this->is_issuer_url_allowed() || ! function_exists( 'wp_remote_get' ) ) {
			return null;
		}

		$response = wp_remote_get(
			$this->issuer . '/.well-known/jwks.json',
			[
				'timeout'             => self::FETCH_TIMEOUT_SECONDS,
				'sslverify'           => true,
				'redirection'         => 0,
				'limit_response_size' => self::MAX_RESPONSE_BYTES,
			]
		);

		if ( is_wp_error( $response ) ) {
			return null;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( $code < 200 || $code >= 300 ) {
			return null;
		}

		$decoded = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $decoded ) || ! isset( $decoded['keys'] ) || ! is_array( $decoded['keys'] ) ) {
			return null;
		}

		$keys = array_values( array_filter( $decoded['keys'], 'is_array' ) );
		if ( [] === $keys || count( $keys ) > self::MAX_KEYS ) {
			return null;
		}

		return $keys;
	}

	/**
	 * Signing keys must travel over TLS. Plain http is accepted only where it cannot leave the machine or a local stack.
	 *
	 * @return bool
	 */
	private function is_issuer_url_allowed(): bool {
		$scheme = strtolower( (string) wp_parse_url( $this->issuer, PHP_URL_SCHEME ) );
		$host   = strtolower( (string) wp_parse_url( $this->issuer, PHP_URL_HOST ) );

		if ( '' === $host ) {
			return false;
		}

		if ( 'https' === $scheme ) {
			return true;
		}

		return 'http' === $scheme && ( Site_Url_Matcher::is_loopback_host( $host ) || Site_Url_Matcher::is_local_environment() );
	}

	/**
	 * @param array<int, array<string, mixed>> $jwks JWK set keys.
	 * @param string                           $kid  Key ID.
	 * @return array<string, mixed>|null
	 */
	private function find_jwk_by_kid( array $jwks, string $kid ): ?array {
		foreach ( $jwks as $jwk ) {
			if ( ! is_array( $jwk ) ) {
				continue;
			}
			if ( isset( $jwk['kid'] ) && is_string( $jwk['kid'] ) && $jwk['kid'] === $kid ) {
				return $jwk;
			}
		}

		return null;
	}
}
