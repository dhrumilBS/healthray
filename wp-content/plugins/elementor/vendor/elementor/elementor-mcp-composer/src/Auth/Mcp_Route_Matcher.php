<?php

namespace Elementor\MCP\Composer\Auth;

use Elementor\MCP\Composer\Mcp\Server_Bootstrap;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decides whether a request targets the one REST route action tokens are valid on.
 */
class Mcp_Route_Matcher {

	/**
	 * @param string $route REST route, with leading slash.
	 * @return bool
	 */
	public function is_mcp_route( string $route ): bool {
		return self::get_mcp_rest_route() === rtrim( $route, '/' );
	}

	/**
	 * Whether the route WordPress resolved for this request is the MCP route.
	 *
	 * Only meaningful once `parse_request` ran.
	 *
	 * @return bool
	 */
	public function resolved_route_is_mcp(): bool {
		return $this->is_mcp_route( $this->read_resolved_rest_route() );
	}

	/**
	 * Decide from the raw request, before WordPress resolved the route.
	 *
	 * Values are compared verbatim against a constant, never sanitized first:
	 * sanitizing could turn a route WordPress will not dispatch into one that matches.
	 *
	 * @return bool
	 */
	public function request_url_is_mcp(): bool {
		$has_route_param = false;

		// WordPress lets `rest_route` from POST or GET override the permalink path, so when it is present it decides.
		foreach ( [ $_GET, $_POST ] as $source ) {
			if ( ! isset( $source['rest_route'] ) ) {
				continue;
			}

			$has_route_param = true;
			$route           = $source['rest_route'];

			if ( ! is_string( $route ) || ! $this->is_mcp_route( wp_unslash( $route ) ) ) {
				return false;
			}
		}

		if ( $has_route_param ) {
			return true;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Compared verbatim against a constant.
		$request_uri = isset( $_SERVER['REQUEST_URI'] ) && is_string( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
		$path        = explode( '?', $request_uri, 2 )[0];

		// Exact match only: a prefix match would accept dot segments that reach other scripts.
		foreach ( $this->get_mcp_rest_paths() as $mcp_path ) {
			if ( $path === $mcp_path || $path === $mcp_path . '/' ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether this request entered WordPress through something other than the front controller.
	 *
	 * @return bool
	 */
	public function is_non_rest_entry_point(): bool {
		if ( defined( 'WP_ADMIN' ) && WP_ADMIN ) {
			return true;
		}

		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
			return true;
		}

		if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
			return true;
		}

		return function_exists( 'wp_doing_cron' ) && wp_doing_cron();
	}

	/**
	 * REST route WordPress resolved for this request; empty when it is not a REST request.
	 *
	 * @return string
	 */
	private function read_resolved_rest_route(): string {
		$wp = $GLOBALS['wp'] ?? null;

		if ( ! is_object( $wp ) || ! isset( $wp->query_vars['rest_route'] ) || ! is_string( $wp->query_vars['rest_route'] ) ) {
			return '';
		}

		return $wp->query_vars['rest_route'];
	}

	/**
	 * The only REST route action tokens are valid on.
	 *
	 * @return string
	 */
	private static function get_mcp_rest_route(): string {
		return '/' . Server_Bootstrap::DEFAULT_SERVER_REST_ROUTE;
	}

	/**
	 * Exact request paths that reach the MCP route with pretty permalinks.
	 *
	 * @return string[]
	 */
	private function get_mcp_rest_paths(): array {
		$rest_prefix       = function_exists( 'rest_get_url_prefix' ) ? trim( (string) rest_get_url_prefix(), '/' ) : 'wp-json';
		$subdir_candidates = [ '' ];

		$home_path = wp_parse_url( (string) home_url(), PHP_URL_PATH );
		if ( is_string( $home_path ) ) {
			$subdir_candidates[] = rtrim( $home_path, '/' );
		}

		if ( isset( $_SERVER['SCRIPT_NAME'] ) && is_string( $_SERVER['SCRIPT_NAME'] ) ) {
			$script_directory = dirname( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) );
			if ( '.' !== $script_directory ) {
				$subdir_candidates[] = rtrim( $script_directory, '/' );
			}
		}

		$paths = [];
		foreach ( array_unique( $subdir_candidates ) as $subdir ) {
			$paths[] = $subdir . '/' . $rest_prefix . self::get_mcp_rest_route();
		}

		return array_values( array_unique( $paths ) );
	}
}
