<?php

namespace Elementor\MCP\Composer\Auth\Jwt;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turns an RSA JWK into a PEM public key OpenSSL can verify with.
 */
class Jwk_Pem_Converter {

	/**
	 * 2048-bit RSA modulus.
	 */
	const MIN_RSA_MODULUS_BYTES = 256;

	/**
	 * DER AlgorithmIdentifier for rsaEncryption, with NULL parameters.
	 */
	const RSA_ALGORITHM_IDENTIFIER_HEX = '300d06092a864886f70d0101010500';

	/**
	 * @param array<string, mixed> $jwk       RSA JWK.
	 * @param string               $algorithm The only `alg` the key may declare.
	 * @return string|null PEM public key, or null when the key is not an acceptable signing key.
	 */
	public static function to_pem( array $jwk, string $algorithm ): ?string {
		if ( ( $jwk['kty'] ?? '' ) !== 'RSA' ) {
			return null;
		}

		if ( isset( $jwk['use'] ) && 'sig' !== $jwk['use'] ) {
			return null;
		}

		if ( isset( $jwk['alg'] ) && $algorithm !== $jwk['alg'] ) {
			return null;
		}

		$modulus  = isset( $jwk['n'] ) && is_string( $jwk['n'] ) ? ltrim( Jwt_Codec::base64url_decode( $jwk['n'] ), "\x00" ) : '';
		$exponent = isset( $jwk['e'] ) && is_string( $jwk['e'] ) ? Jwt_Codec::base64url_decode( $jwk['e'] ) : '';
		if ( strlen( $modulus ) < self::MIN_RSA_MODULUS_BYTES || '' === $exponent ) {
			return null;
		}

		$rsa_public_key = self::der_sequence(
			self::der_integer( $modulus ),
			self::der_integer( $exponent )
		);

		$subject_public_key_info = self::der_sequence(
			hex2bin( self::RSA_ALGORITHM_IDENTIFIER_HEX ),
			"\x03" . self::der_length( strlen( $rsa_public_key ) + 1 ) . "\x00" . $rsa_public_key
		);

		$pem  = "-----BEGIN PUBLIC KEY-----\n";
		$pem .= chunk_split( base64_encode( $subject_public_key_info ), 64, "\n" );
		$pem .= "-----END PUBLIC KEY-----\n";

		return $pem;
	}

	/**
	 * @param string $value DER integer bytes.
	 * @return string
	 */
	private static function der_integer( string $value ): string {
		if ( isset( $value[0] ) && ( ord( $value[0] ) & 0x80 ) ) {
			$value = "\x00" . $value;
		}

		return "\x02" . self::der_length( strlen( $value ) ) . $value;
	}

	/**
	 * @param string ...$elements DER elements.
	 * @return string
	 */
	private static function der_sequence( string ...$elements ): string {
		$content = implode( '', $elements );

		return "\x30" . self::der_length( strlen( $content ) ) . $content;
	}

	/**
	 * @param int $length Content length.
	 * @return string
	 */
	private static function der_length( int $length ): string {
		if ( $length < 0x80 ) {
			return chr( $length );
		}

		$bytes = '';
		while ( $length > 0 ) {
			$bytes    = chr( $length & 0xff ) . $bytes;
			$length >>= 8;
		}

		return chr( 0x80 | strlen( $bytes ) ) . $bytes;
	}
}
