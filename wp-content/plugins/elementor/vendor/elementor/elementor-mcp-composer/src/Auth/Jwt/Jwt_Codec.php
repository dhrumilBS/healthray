<?php

namespace Elementor\MCP\Composer\Auth\Jwt;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decodes the base64url parts of a JWT or JWK. Verifies nothing.
 */
class Jwt_Codec {

	/**
	 * @param string $value Base64url string.
	 * @return string Decoded bytes; empty when the input is not valid base64url.
	 */
	public static function base64url_decode( string $value ): string {
		$remainder = strlen( $value ) % 4;
		if ( $remainder > 0 ) {
			$value .= str_repeat( '=', 4 - $remainder );
		}

		$decoded = base64_decode( strtr( $value, '-_', '+/' ), true );

		return false === $decoded ? '' : $decoded;
	}

	/**
	 * @param string $segment Base64url-encoded JSON segment.
	 * @return array<string, mixed>|null
	 */
	public static function decode_json_segment( string $segment ): ?array {
		$json = self::base64url_decode( $segment );
		if ( '' === $json ) {
			return null;
		}

		$decoded = json_decode( $json, true );

		return is_array( $decoded ) ? $decoded : null;
	}
}
