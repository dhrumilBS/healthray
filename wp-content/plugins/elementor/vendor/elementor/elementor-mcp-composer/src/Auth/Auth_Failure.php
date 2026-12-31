<?php

namespace Elementor\MCP\Composer\Auth;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Thrown when an MCP action token is rejected.
 *
 * The message is a machine-readable reason code. It reaches the audit hook
 * only; the HTTP response stays generic.
 */
class Auth_Failure extends \RuntimeException {

	const INTERNAL_ERROR = 'internal_error';

	const REASONS = [
		'token_malformed',
		'token_type_invalid',
		'token_algorithm_invalid',
		'token_kid_invalid',
		'issuer_mismatch',
		'audience_mismatch',
		'issued_at_invalid',
		'lifetime_invalid',
		'token_expired',
		'subject_invalid',
		'token_id_invalid',
		'tool_invalid',
		'tool_mismatch',
		'token_replayed',
		'signing_key_unknown',
		'signing_key_rejected',
		'signature_invalid',
		'user_not_found',
		'user_ambiguous',
		'route_not_allowed',
		'unified_mcp_disabled',
	];

	/**
	 * @param \Throwable $exception Caught failure.
	 * @return string One of REASONS, or INTERNAL_ERROR for anything unexpected.
	 */
	public static function reason_of( \Throwable $exception ): string {
		$reason = $exception->getMessage();

		return $exception instanceof self && in_array( $reason, self::REASONS, true )
			? $reason
			: self::INTERNAL_ERROR;
	}
}
