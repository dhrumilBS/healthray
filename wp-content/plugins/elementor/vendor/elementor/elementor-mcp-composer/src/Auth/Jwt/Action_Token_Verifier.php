<?php

namespace Elementor\MCP\Composer\Auth\Jwt;

use Elementor\MCP\Composer\Auth\Auth_Failure;
use Elementor\MCP\Composer\Auth\Site_Url_Matcher;
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Verifies a Connect action JWT: its shape, header, claims and signature.
 */
class Action_Token_Verifier {

	const TOKEN_TYPE = 'connect-action+jwt';

	const TOKEN_ALGORITHM = 'RS256';

	const TOKEN_PATTERN = '/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/';

	const SEGMENT_PATTERN = '/^[A-Za-z0-9_-]+$/';

	const MAX_TOKEN_LENGTH = 4096;

	const MAX_HEADER_LENGTH = 512;

	const MAX_KID_LENGTH = 128;

	const LEEWAY_SECONDS = 30;

	const MAX_TOKEN_TTL_SECONDS = 120;

	const USER_ID_PATTERN = '/^[A-Za-z0-9_-]{1,128}$/';

	const TOKEN_ID_PATTERN = '/^[A-Za-z0-9._:-]{8,128}$/';

	const CLIENT_ID_PATTERN = '/^[A-Za-z0-9._:-]{1,128}$/';

	const ALLOWED_TOOLS = [
		'mcp-adapter-discover-abilities',
		'mcp-adapter-get-ability-info',
		'mcp-adapter-execute-ability',
	];

	/**
	 * Issuer tokens must come from (no trailing slash).
	 *
	 * @var string
	 */
	private $expected_issuer;

	/**
	 * @var Jwks_Provider
	 */
	private $jwks;

	/**
	 * @param string        $expected_issuer JWT issuer, without trailing slash.
	 * @param Jwks_Provider $jwks            Source of the issuer's signing keys.
	 */
	public function __construct( string $expected_issuer, Jwks_Provider $jwks ) {
		$this->expected_issuer = $expected_issuer;
		$this->jwks            = $jwks;
	}

	/**
	 * Whether a bearer token is a three-segment JWT with the Connect action token `typ` header.
	 *
	 * @param string $token Raw bearer token string.
	 * @return bool
	 */
	public static function is_action_token( string $token ): bool {
		$segments = explode( '.', $token );
		if ( 3 !== count( $segments ) || '' === $segments[0] || '' === $segments[1] || '' === $segments[2] ) {
			return false;
		}

		if ( strlen( $segments[0] ) > self::MAX_HEADER_LENGTH || 1 !== preg_match( self::SEGMENT_PATTERN, $segments[0] ) ) {
			return false;
		}

		$header = Jwt_Codec::decode_json_segment( $segments[0] );

		return is_array( $header ) && ( $header['typ'] ?? '' ) === self::TOKEN_TYPE;
	}

	/**
	 * Verify the token and return the claims the caller needs.
	 *
	 * Claims are checked before the signature so a token that can never be
	 * accepted does not cost a JWKS request. Nothing is trusted until the
	 * signature over the same bytes verifies.
	 *
	 * @param string $token Raw JWT string.
	 * @param int    $now   Unix timestamp the token lifetime is checked against.
	 * @return array{sub: string, jti: string, client_id: string, site_url: string, tool: string}
	 * @throws Auth_Failure When the token is rejected.
	 */
	public function verify( string $token, int $now ): array {
		if ( strlen( $token ) > self::MAX_TOKEN_LENGTH || 1 !== preg_match( self::TOKEN_PATTERN, $token ) ) {
			throw new Auth_Failure( 'token_malformed' );
		}

		$segments  = explode( '.', $token );
		$header    = Jwt_Codec::decode_json_segment( $segments[0] );
		$payload   = Jwt_Codec::decode_json_segment( $segments[1] );
		$signature = Jwt_Codec::base64url_decode( $segments[2] );

		if ( ! is_array( $header ) || ! is_array( $payload ) || '' === $signature ) {
			throw new Auth_Failure( 'token_malformed' );
		}

		$kid    = $this->validate_header( $header );
		$claims = $this->validate_claims( $payload, $now );

		$this->verify_signature( $kid, $segments[0] . '.' . $segments[1], $signature );

		return $claims;
	}

	/**
	 * @param array<string, mixed> $header Decoded JWT header.
	 * @return string Key ID the token claims to be signed with.
	 * @throws Auth_Failure When the header is rejected.
	 */
	private function validate_header( array $header ): string {
		if ( ( $header['typ'] ?? '' ) !== self::TOKEN_TYPE ) {
			throw new Auth_Failure( 'token_type_invalid' );
		}

		if ( ( $header['alg'] ?? '' ) !== self::TOKEN_ALGORITHM ) {
			throw new Auth_Failure( 'token_algorithm_invalid' );
		}

		$kid = isset( $header['kid'] ) && is_string( $header['kid'] ) ? $header['kid'] : '';
		if ( '' === $kid || strlen( $kid ) > self::MAX_KID_LENGTH ) {
			throw new Auth_Failure( 'token_kid_invalid' );
		}

		return $kid;
	}

	/**
	 * @param array<string, mixed> $payload Decoded JWT payload.
	 * @param int                  $now     Unix timestamp the token lifetime is checked against.
	 * @return array{sub: string, jti: string, client_id: string, site_url: string, tool: string}
	 * @throws Auth_Failure When a claim is rejected.
	 */
	private function validate_claims( array $payload, int $now ): array {
		$issuer = isset( $payload['iss'] ) && is_string( $payload['iss'] ) ? rtrim( $payload['iss'], '/' ) : '';
		if ( '' === $issuer || $issuer !== $this->expected_issuer ) {
			throw new Auth_Failure( 'issuer_mismatch' );
		}

		$aud      = isset( $payload['aud'] ) && is_string( $payload['aud'] ) ? rtrim( $payload['aud'], '/' ) : '';
		$site_url = rtrim( (string) home_url(), '/' );
		if ( '' === $aud || ! Site_Url_Matcher::urls_match( $aud, $site_url ) ) {
			throw new Auth_Failure( 'audience_mismatch' );
		}

		$this->validate_lifetime( $payload, $now );

		$eid = isset( $payload['sub'] ) && is_scalar( $payload['sub'] ) ? (string) $payload['sub'] : '';
		if ( 1 !== preg_match( self::USER_ID_PATTERN, $eid ) ) {
			throw new Auth_Failure( 'subject_invalid' );
		}

		$jti = isset( $payload['jti'] ) && is_string( $payload['jti'] ) ? $payload['jti'] : '';
		if ( 1 !== preg_match( self::TOKEN_ID_PATTERN, $jti ) ) {
			throw new Auth_Failure( 'token_id_invalid' );
		}

		$tool = isset( $payload['tool'] ) && is_string( $payload['tool'] ) ? $payload['tool'] : '';
		if ( '' === $tool || ! in_array( $tool, self::ALLOWED_TOOLS, true ) ) {
			throw new Auth_Failure( 'tool_invalid' );
		}

		$client_id = isset( $payload['client_id'] ) && is_string( $payload['client_id'] ) ? $payload['client_id'] : '';
		if ( 1 !== preg_match( self::CLIENT_ID_PATTERN, $client_id ) ) {
			$client_id = '';
		}

		return [
			'sub'       => $eid,
			'jti'       => $jti,
			'client_id' => $client_id,
			'site_url'  => $site_url,
			'tool'      => $tool,
		];
	}

	/**
	 * @param array<string, mixed> $payload Decoded JWT payload.
	 * @param int                  $now     Unix timestamp the token lifetime is checked against.
	 * @return void
	 * @throws Auth_Failure When the token is not valid at $now, or lives too long.
	 */
	private function validate_lifetime( array $payload, int $now ): void {
		$iat = isset( $payload['iat'] ) && is_numeric( $payload['iat'] ) ? (int) $payload['iat'] : 0;
		if ( $iat <= 0 || $iat > $now + self::LEEWAY_SECONDS ) {
			throw new Auth_Failure( 'issued_at_invalid' );
		}

		$exp = isset( $payload['exp'] ) && is_numeric( $payload['exp'] ) ? (int) $payload['exp'] : 0;
		if ( $exp <= $iat || ( $exp - $iat ) > self::MAX_TOKEN_TTL_SECONDS ) {
			throw new Auth_Failure( 'lifetime_invalid' );
		}

		if ( $now > $exp + self::LEEWAY_SECONDS ) {
			throw new Auth_Failure( 'token_expired' );
		}
	}

	/**
	 * @param string $kid           JWK key ID.
	 * @param string $signing_input JWT signing input.
	 * @param string $signature     Raw signature bytes.
	 * @return void
	 * @throws Auth_Failure When the signature does not verify against an acceptable issuer key.
	 */
	private function verify_signature( string $kid, string $signing_input, string $signature ): void {
		$jwk = $this->jwks->find_key( $kid );
		if ( null === $jwk ) {
			throw new Auth_Failure( 'signing_key_unknown' );
		}

		$public_key = Jwk_Pem_Converter::to_pem( $jwk, self::TOKEN_ALGORITHM );
		if ( null === $public_key ) {
			throw new Auth_Failure( 'signing_key_rejected' );
		}

		if ( 1 !== openssl_verify( $signing_input, $signature, $public_key, OPENSSL_ALGO_SHA256 ) ) {
			throw new Auth_Failure( 'signature_invalid' );
		}
	}
}
