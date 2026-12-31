<?php

namespace Elementor\MCP\Composer\Auth;

use Elementor\MCP\Composer\Auth\Jwt\Jwt_Codec;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Maps an Elementor user ID to the WordPress user who connected that account on this site.
 */
class Connect_User_Mapper {

	const COMMON_DATA_OPTION = 'elementor_connect_common_data';

	/**
	 * @param string $eid      Elementor user subject from the action token.
	 * @param string $site_url Normalized site home URL.
	 * @return int WordPress user ID.
	 * @throws Auth_Failure When no user, or more than one, matches.
	 */
	public function map( string $eid, string $site_url ): int {
		// Elementor stores Connect data with update_user_option(), so only the blog-prefixed key is authoritative.
		$meta_key      = $this->get_blog_prefix() . self::COMMON_DATA_OPTION;
		$matched_users = [];

		foreach ( $this->collect_candidates( $meta_key ) as $wp_user_id ) {
			if ( $wp_user_id > 0 && $this->is_connected_as( $wp_user_id, $meta_key, $eid, $site_url ) ) {
				$matched_users[] = $wp_user_id;
			}
		}

		$matched_users = array_values( array_unique( $matched_users ) );
		if ( [] === $matched_users ) {
			throw new Auth_Failure( 'user_not_found' );
		}

		if ( 1 !== count( $matched_users ) ) {
			throw new Auth_Failure( 'user_ambiguous' );
		}

		return (int) $matched_users[0];
	}

	/**
	 * Whether the user's stored Connect access token belongs to this Elementor user and this site.
	 *
	 * @param int    $wp_user_id WordPress user ID.
	 * @param string $meta_key   Blog-prefixed connect meta key.
	 * @param string $eid        Elementor user subject from the action token.
	 * @param string $site_url   Normalized site home URL.
	 * @return bool
	 */
	private function is_connected_as( int $wp_user_id, string $meta_key, string $eid, string $site_url ): bool {
		$common_data = get_user_meta( $wp_user_id, $meta_key, true );
		if ( ! is_array( $common_data ) ) {
			return false;
		}

		$access_token = isset( $common_data['access_token'] ) && is_string( $common_data['access_token'] )
			? $common_data['access_token']
			: '';
		if ( '' === $access_token ) {
			return false;
		}

		$connect_payload = $this->decode_access_token_payload( $access_token );
		if ( ! is_array( $connect_payload ) ) {
			return false;
		}

		if ( (string) ( $connect_payload['sub'] ?? '' ) !== $eid ) {
			return false;
		}

		// The URL this site was connected under. Unlike home_url(), it cannot follow the request's Host header.
		$connected_url = isset( $connect_payload['aud'] ) && is_string( $connect_payload['aud'] ) ? $connect_payload['aud'] : '';

		return '' !== $connected_url && Site_Url_Matcher::urls_match( $connected_url, $site_url );
	}

	/**
	 * @return string
	 */
	private function get_blog_prefix(): string {
		if ( isset( $GLOBALS['wpdb'] ) && is_object( $GLOBALS['wpdb'] ) && method_exists( $GLOBALS['wpdb'], 'get_blog_prefix' ) ) {
			return (string) $GLOBALS['wpdb']->get_blog_prefix();
		}

		return 'wp_';
	}

	/**
	 * @param string $meta_key Blog-prefixed connect meta key.
	 * @return int[]
	 */
	private function collect_candidates( string $meta_key ): array {
		$ids = get_users(
			[
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Only users who connected an Elementor account carry this key.
				'meta_key' => $meta_key,
				'fields'   => 'ID',
			]
		);

		if ( ! is_array( $ids ) ) {
			return [];
		}

		return array_map( 'intval', $ids );
	}

	/**
	 * @param string $access_token Stored Connect access token JWT.
	 * @return array<string, mixed>|null
	 */
	private function decode_access_token_payload( string $access_token ): ?array {
		$parts = explode( '.', $access_token );
		if ( count( $parts ) < 2 ) {
			return null;
		}

		return Jwt_Codec::decode_json_segment( $parts[1] );
	}
}
