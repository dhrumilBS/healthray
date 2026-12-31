<?php

namespace Elementor\MCP\Composer\Auth;

use Elementor\MCP\Composer\Auth\Jwt\Action_Token_Verifier;
use Elementor\MCP\Composer\Auth\Jwt\Jwks_Provider;
use Elementor\MCP\Composer\Mcp\Server_Bootstrap;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Connect action JWT authentication for the adapter default MCP REST route.
 */
class Mcp_Bearer_Authenticator {

	/**
	 * @var self|null
	 */
	private static $instance = null;

	const HOOK_PRIORITY = 20;

	const ROUTE_GUARD_PRIORITY = 0;

	const CONSUMED_JTI_TTL_SECONDS = 150;

	const UNIFIED_ENABLED_FILTER = 'elementor/mcp/auth/unified_enabled';

	/**
	 * @var Action_Token_Verifier
	 */
	private $token_verifier;

	/**
	 * @var Connect_User_Mapper
	 */
	private $user_mapper;

	/**
	 * @var Mcp_Route_Matcher
	 */
	private $route_matcher;

	/** @var \WP_Error|null */
	private $auth_error = null;

	/** @var int|null */
	private $authenticated_user_id = null;

	/** @var array{sub: string, jti: string, client_id: string, site_url: string, tool: string}|null */
	private $authenticated_claims = null;

	/** @var bool */
	private $route_revoked = false;

	/**
	 * @param string|null $expected_issuer Override issuer; null resolves from the package constant.
	 */
	public static function instance( ?string $expected_issuer = null ): self {
		if ( null === self::$instance ) {
			self::$instance = new self( $expected_issuer );
		}

		return self::$instance;
	}

	/**
	 * @param string|null $expected_issuer Override issuer; null resolves from the package constant.
	 */
	protected function __construct( ?string $expected_issuer = null ) {
		$expected_issuer = rtrim( $expected_issuer ?? ELEMENTOR_MCP_ACTION_TOKEN_ISSUER, '/' );

		$this->token_verifier = new Action_Token_Verifier( $expected_issuer, new Jwks_Provider( $expected_issuer ) );
		$this->user_mapper    = new Connect_User_Mapper();
		$this->route_matcher  = new Mcp_Route_Matcher();
		$this->register_hooks();
	}

	/**
	 * @return void
	 */
	private function register_hooks(): void {
		add_filter( 'determine_current_user', [ $this, 'authenticate' ], self::HOOK_PRIORITY );
		add_filter( 'rest_authentication_errors', [ $this, 'rest_authentication_errors' ] );
		add_action( 'parse_request', [ $this, 'enforce_route_confinement' ], self::ROUTE_GUARD_PRIORITY );
		add_filter( 'rest_pre_dispatch', [ $this, 'enforce_tool_and_replay_guard' ], 10, 3 );
	}

	/**
	 * Authenticate MCP bearer tokens on the current request.
	 *
	 * @param int|false $user Current user ID or false.
	 * @return int|false
	 */
	public function authenticate( $user ) {
		if ( $user ) {
			return $user;
		}

		if ( $this->route_revoked || ! $this->is_mcp_request() ) {
			return $user;
		}

		$token = $this->extract_bearer_token();
		if ( null === $token || ! Action_Token_Verifier::is_action_token( $token ) ) {
			return $user;
		}

		if ( ! Unified_Mcp_Toggle::is_enabled() ) {
			$this->reject( 'unified_mcp_disabled' );

			return false;
		}

		try {
			$claims  = $this->token_verifier->verify( $token, $this->now() );
			$user_id = $this->user_mapper->map( $claims['sub'], $claims['site_url'] );
		} catch ( \Throwable $exception ) {
			$this->reject( Auth_Failure::reason_of( $exception ) );

			return false;
		}

		$this->authenticated_user_id = $user_id;
		$this->authenticated_claims  = $claims;

		/** @param int $user_id @param array<string, string> $context */
		do_action(
			'elementor/mcp/auth/succeeded',
			$user_id,
			[
				'sub'       => $claims['sub'],
				'jti'       => $claims['jti'],
				'client_id' => $claims['client_id'],
				'tool'      => $claims['tool'],
			]
		);

		return $user_id;
	}

	/**
	 * Surface authentication failures to the REST API layer.
	 *
	 * @param mixed $result Existing authentication result.
	 * @return mixed
	 */
	public function rest_authentication_errors( $result ) {
		if ( null !== $this->auth_error ) {
			return $this->auth_error;
		}

		return $result;
	}

	/**
	 * Re-check route confinement after WordPress resolves `rest_route`.
	 *
	 * @return void
	 */
	public function enforce_route_confinement(): void {
		if ( null === $this->authenticated_user_id ) {
			return;
		}

		if (
			$this->is_default_server_enabled()
			&& ! $this->route_matcher->is_non_rest_entry_point()
			&& $this->route_matcher->resolved_route_is_mcp()
		) {
			if ( ! Unified_Mcp_Toggle::is_enabled() ) {
				$this->revoke( 'unified_mcp_disabled' );
			}

			return;
		}

		$this->revoke( 'route_not_allowed' );
	}

	private function revoke( string $reason ): void {
		$this->route_revoked = true;
		$this->withdraw_login();
		$this->reject( $reason );
	}

	/**
	 * Enforce action token tool binding and single-call JTI replay protection on `tools/call`.
	 *
	 * @param mixed            $result  Existing dispatch result.
	 * @param \WP_REST_Server  $server  REST server instance.
	 * @param \WP_REST_Request $request REST request instance.
	 * @return mixed
	 */
	public function enforce_tool_and_replay_guard( $result, $server, $request ) {
		if ( null !== $result || null === $this->authenticated_user_id || ! is_array( $this->authenticated_claims ) ) {
			return $result;
		}

		if ( ! $request instanceof \WP_REST_Request ) {
			return $result;
		}

		$body = json_decode( (string) $request->get_body(), true );
		if ( ! is_array( $body ) || ( $body['method'] ?? '' ) !== 'tools/call' ) {
			return $result;
		}

		$requested_tool = isset( $body['params']['name'] ) && is_string( $body['params']['name'] ) ? $body['params']['name'] : '';
		if ( '' === $requested_tool || $requested_tool !== $this->authenticated_claims['tool'] ) {
			$this->withdraw_login();
			$this->reject( 'tool_mismatch' );

			return $this->auth_error;
		}

		$replay_key = self::jti_transient_key( $this->authenticated_claims['jti'] );
		if ( false !== get_transient( $replay_key ) ) {
			$this->withdraw_login();
			$this->reject( 'token_replayed' );

			return $this->auth_error;
		}

		set_transient( $replay_key, 1, self::CONSUMED_JTI_TTL_SECONDS );

		return $result;
	}

	/**
	 * Build the transient key used to track a consumed JTI.
	 *
	 * @param string $jti Token ID claim.
	 * @return string
	 */
	public static function jti_transient_key( string $jti ): string {
		return 'elementor_mcp_jti_' . substr( hash( 'sha256', $jti ), 0, 32 );
	}

	/**
	 * Take back the login this instance granted.
	 *
	 * @return void
	 */
	private function withdraw_login(): void {
		$this->authenticated_user_id = null;
		$this->authenticated_claims  = null;

		if ( function_exists( 'wp_set_current_user' ) ) {
			wp_set_current_user( 0 );
		}
	}

	/**
	 * Whether the current HTTP request targets the MCP REST route.
	 *
	 * @return bool
	 */
	public function is_mcp_request(): bool {
		if ( ! $this->is_default_server_enabled() || $this->route_matcher->is_non_rest_entry_point() ) {
			return false;
		}

		if ( function_exists( 'did_action' ) && did_action( 'parse_request' ) ) {
			return $this->route_matcher->resolved_route_is_mcp();
		}

		return $this->is_front_controller_request() && $this->route_matcher->request_url_is_mcp();
	}

	/**
	 * Whether the adapter default server is enabled.
	 *
	 * @return bool
	 */
	protected function is_default_server_enabled(): bool {
		return Server_Bootstrap::is_default_server_enabled();
	}

	/**
	 * @return bool
	 */
	protected function is_front_controller_request(): bool {
		return defined( 'WP_USE_THEMES' );
	}

	/**
	 * Verify a Connect action JWT and map its subject to a WordPress user ID.
	 *
	 * @param string $token Raw JWT string.
	 * @return int
	 * @throws \RuntimeException When the token or the user mapping is rejected.
	 */
	public function verify_and_map( string $token ): int {
		$claims = $this->token_verifier->verify( $token, $this->now() );

		return $this->user_mapper->map( $claims['sub'], $claims['site_url'] );
	}

	/**
	 * Clock the token lifetime is checked against.
	 *
	 * @return int Unix timestamp.
	 */
	protected function now(): int {
		return time();
	}

	/**
	 * @return string|null Bearer token without prefix.
	 */
	private function extract_bearer_token(): ?string {
		$header = '';
		if ( isset( $_SERVER['HTTP_AUTHORIZATION'] ) ) {
			$header = sanitize_text_field( wp_unslash( (string) $_SERVER['HTTP_AUTHORIZATION'] ) );
		} elseif ( isset( $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ) ) {
			$header = sanitize_text_field( wp_unslash( (string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ) );
		}

		if ( '' === $header ) {
			return null;
		}

		if ( 0 !== stripos( $header, 'Bearer ' ) ) {
			return null;
		}

		$token = trim( substr( $header, 7 ) );

		return '' === $token ? null : $token;
	}

	/**
	 * Record a failure for the REST layer and the audit hook.
	 *
	 * @param string $reason One of Auth_Failure::REASONS, or Auth_Failure::INTERNAL_ERROR.
	 * @return void
	 */
	private function reject( string $reason ): void {
		if ( 'route_not_allowed' === $reason ) {
			$this->auth_error = new \WP_Error(
				'mcp_auth_route_forbidden',
				'MCP action tokens are only valid on the MCP endpoint',
				[ 'status' => 403 ]
			);
		} else {
			$this->auth_error = new \WP_Error(
				'mcp_auth_failed',
				'MCP action token verification failed',
				[ 'status' => 401 ]
			);
		}

		/** @param string $reason */
		do_action( 'elementor/mcp/auth/failed', $reason );
	}
}
