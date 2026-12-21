<?php
namespace Manage\Modules\Api\Components;

use Manage\Modules\Api\Classes\Route;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Content extends Route {

	// Public post types only: never offer to restore an internal WP entity
	// (e.g. nav_menu_item, revision) a site owner didn't create as content.
	private function get_restorable_post_types(): array {
		return get_post_types( [ 'public' => true ], 'names' );
	}

	public function register_routes() {
		register_rest_route( static::NAMESPACE, '/content/trashed-post', [
			'methods'  => 'GET',
			'permission_callback' => [ $this, 'token_authentication' ],
			'callback' => [ $this, 'find_trashed_post' ],
			'args' => [
				'url' => [
					'required' => true,
					'type' => 'string',
					'description' => 'Absolute URL of the broken link whose target may be a trashed post.',
					'sanitize_callback' => 'esc_url_raw',
				],
			],
		] );

		register_rest_route( static::NAMESPACE, '/content/restore-post', [
			'methods'  => 'POST',
			'permission_callback' => [ $this, 'token_authentication' ],
			'callback' => [ $this, 'restore_post' ],
			'args' => [
				'id' => [
					'required' => true,
					'type' => 'integer',
					'description' => 'Post ID to restore out of Trash.',
					'sanitize_callback' => 'absint',
				],
			],
		] );
	}

	public function find_trashed_post( $request ) {
		$url = $request->get_param( 'url' );

		if ( empty( $url ) ) {
			return new \WP_Error( 'missing_url', 'url parameter is required.', [ 'status' => \WP_Http::BAD_REQUEST ] );
		}

		$live_post_id = url_to_postid( $url );

		if ( $live_post_id ) {
			$live_post = get_post( $live_post_id );

			// url_to_postid() never resolves a trashed post, so a resolved post is live.
			if ( $live_post ) {
				$live_permalink = get_permalink( $live_post );
				$requested_path = $this->relative_path_from_url( $url );
				$live_path = is_string( $live_permalink ) ? $this->relative_path_from_url( $live_permalink ) : '';

				if ( '' !== $requested_path && $requested_path === $live_path ) {
					return rest_ensure_response( [
						'status' => 'success',
						'found' => false,
					] );
				}
			}
		}

		$slug = $this->slug_from_url( $url );

		if ( empty( $slug ) ) {
			return rest_ensure_response( [
				'status' => 'success',
				'found' => false,
			] );
		}

		$post = $this->find_trashed_post_by_url( $url, $slug );

		if ( ! $post ) {
			return rest_ensure_response( [
				'status' => 'success',
				'found' => false,
			] );
		}

		return rest_ensure_response( [
			'status' => 'success',
			'found' => true,
			'id' => $post->ID,
			'title' => $this->trashed_post_response_title( $post ),
			'post_type' => $post->post_type,
		] );
	}

	private function trashed_post_response_title( \WP_Post $post ): string {
		$previous_status = get_post_meta( $post->ID, '_wp_trash_meta_status', true );

		if ( 'private' === $previous_status ) {
			return '';
		}

		if ( '' !== (string) $post->post_password ) {
			return '';
		}

		return get_the_title( $post );
	}

	public function restore_post( $request ) {
		$id = (int) $request->get_param( 'id' );

		$post = get_post( $id );

		if ( ! $post || ! in_array( $post->post_type, $this->get_restorable_post_types(), true ) ) {
			return new \WP_Error( 'post_not_found', 'Post not found.', [ 'status' => \WP_Http::NOT_FOUND ] );
		}

		if ( ! current_user_can( 'delete_post', $id ) ) {
			return new \WP_Error( 'rest_forbidden', 'Sorry, you are not allowed to restore this post.', [ 'status' => \WP_Http::FORBIDDEN ] );
		}

		if ( 'trash' !== $post->post_status ) {
			return new \WP_Error( 'post_not_trashed', 'Post is not currently in Trash.', [ 'status' => \WP_Http::CONFLICT ] );
		}

		// WP 5.6+ restores to draft by default. Put the post back in the status it had
		// before it was trashed, otherwise the broken link target stays unpublished.
		$restore_previous_status = static function ( $new_status, $post_id, $previous_status ) use ( $id ) {
			return ( $id === (int) $post_id && ! empty( $previous_status ) ) ? $previous_status : $new_status;
		};

		add_filter( 'wp_untrash_post_status', $restore_previous_status, 10, 3 );
		$restored = wp_untrash_post( $id );
		remove_filter( 'wp_untrash_post_status', $restore_previous_status, 10 );

		if ( ! $restored ) {
			return new \WP_Error( 'restore_failed', 'Failed to restore post out of Trash.', [ 'status' => \WP_Http::INTERNAL_SERVER_ERROR ] );
		}

		$restored_post = get_post( $id );

		return rest_ensure_response( [
			'status' => 'success',
			'message' => 'Post restored successfully.',
			'id' => $restored_post->ID,
			'new_status' => $restored_post->post_status,
			'link' => get_permalink( $restored_post ),
		] );
	}

	// url_to_postid() only resolves posts that are currently publicly routable,
	// so a trashed post (status = trash) never matches it. We instead parse the
	// last path segment as the post slug and look up trashed candidates, then
	// require an exact permalink-path match (parent chain for hierarchical types).
	private function slug_from_url( string $url ): string {
		$path = wp_parse_url( $url, PHP_URL_PATH );

		if ( empty( $path ) ) {
			return '';
		}

		$path = untrailingslashit( $path );
		$segments = explode( '/', $path );
		$slug = end( $segments );

		return sanitize_title( rawurldecode( $slug ) );
	}

	private function relative_path_from_url( string $url ): string {
		$path = wp_parse_url( $url, PHP_URL_PATH );

		if ( empty( $path ) ) {
			return '';
		}

		$home_path = wp_parse_url( home_url(), PHP_URL_PATH );

		if ( ! empty( $home_path ) && '/' !== $home_path ) {
			$home_path = untrailingslashit( $home_path );
			$path_normalized = untrailingslashit( $path );
			$home_path_length = strlen( $home_path );

			if (
				$path_normalized === $home_path
				|| (
					strlen( $path_normalized ) > $home_path_length
					&& 0 === strpos( $path_normalized, $home_path )
					&& '/' === $path_normalized[ $home_path_length ]
				)
			) {
				$path = substr( $path_normalized, $home_path_length );
			}
		}

		$segments = array_filter(
			explode( '/', trim( rawurldecode( (string) $path ), '/' ) ),
			static function ( $segment ) {
				return '' !== $segment;
			}
		);

		if ( empty( $segments ) ) {
			return '';
		}

		return implode( '/', array_map( 'sanitize_title', $segments ) );
	}

	private function slug_before_trash( string $post_name ): string {
		if ( preg_match( '/^(.+?)__trashed(?:-\d+)?$/', $post_name, $matches ) ) {
			return $matches[1];
		}

		return $post_name;
	}

	private function pre_trash_slug( \WP_Post $post ): string {
		$desired = get_post_meta( $post->ID, '_wp_desired_post_slug', true );

		if ( is_string( $desired ) && '' !== $desired ) {
			return $desired;
		}

		return $this->slug_before_trash( $post->post_name );
	}

	// True when the post's ancestor chain cannot be cleanly resolved - a parent cycle,
	// a missing ancestor, or a chain deeper than the guard - so the simulated permalink
	// below should not be trusted. The chain order itself is not needed; get_permalink()
	// rebuilds it from the database.
	private function has_unresolvable_parent_chain( \WP_Post $post ): bool {
		$parent_id = (int) $post->post_parent;
		$visited = [ (int) $post->ID => true ];
		$depth = 0;

		while ( $parent_id > 0 && $depth < 50 ) {
			if ( isset( $visited[ $parent_id ] ) ) {
				return true;
			}

			$parent = get_post( $parent_id );

			if ( ! $parent instanceof \WP_Post ) {
				return true;
			}

			$visited[ $parent_id ] = true;
			$parent_id = (int) $parent->post_parent;
			++$depth;
		}

		return $parent_id > 0;
	}

	private function permalink_path_for_trashed_post( \WP_Post $post ): string {
		// Bail on a cyclic, missing, or too-deep ancestor chain so get_permalink()
		// never walks a broken parent chain.
		if ( $this->has_unresolvable_parent_chain( $post ) ) {
			return '';
		}

		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			// Plain permalinks use query args when live; broken links may still carry a slug path.
			return $this->pre_trash_slug( $post );
		}

		// Simulate the permalink this post would have if it were published again:
		// clone it, flip to publish, and restore the pre-trash slug. get_permalink()
		// then builds the whole path itself - hierarchical ancestors, CPT rewrite-slug
		// prefixes, and date fronts included - so we do not reimplement WordPress's
		// permalink rules. An ancestor still in Trash keeps its "__trashed" slug here,
		// so a child under a trashed parent will not match its old URL: that is correct,
		// restoring the child alone cannot make that URL resolve while the parent stays trashed.
		$preview_post = clone $post;
		$preview_post->post_status = 'publish';
		$preview_post->post_name = $this->pre_trash_slug( $post );

		$permalink = get_permalink( $preview_post );

		if ( ! is_string( $permalink ) || '' === $permalink ) {
			return '';
		}

		return $this->relative_path_from_url( $permalink );
	}

	private function find_trashed_post_by_url( string $url, string $slug ) {
		$requested_path = $this->relative_path_from_url( $url );

		if ( '' === $requested_path ) {
			return null;
		}

		$post_types = $this->get_restorable_post_types();

		// wp_trash_post() renames post_name to "{slug}__trashed" (and, on a
		// second collision, "{slug}__trashed-2", etc.) and stores the original
		// slug in _wp_desired_post_slug. Query by meta for normal trash flows;
		// query by post name as a fallback (e.g. posts trashed before WP 4.5 or
		// via direct DB edits that never set the meta).
		$query_args = [
			'post_status' => 'trash',
			'post_type' => $post_types,
			'posts_per_page' => -1,
			'no_found_rows' => true,
		];

		$by_name = get_posts( array_merge( $query_args, [ 'name' => $slug ] ) );
		$by_meta = get_posts(
			array_merge(
				$query_args,
				[
					'meta_key' => '_wp_desired_post_slug',
					'meta_value' => $slug,
				]
			)
		);

		// Both queries already return full WP_Post objects; dedupe by ID and use them
		// directly rather than reducing to IDs and re-fetching each post.
		$candidates = [];

		foreach ( array_merge( $by_name, $by_meta ) as $candidate ) {
			$candidates[ $candidate->ID ] = $candidate;
		}

		if ( empty( $candidates ) ) {
			return null;
		}

		$matches = [];

		foreach ( $candidates as $post ) {
			$candidate_path = $this->permalink_path_for_trashed_post( $post );

			if ( '' === $candidate_path ) {
				continue;
			}

			if ( $requested_path === $candidate_path ) {
				$matches[] = $post;
			}
		}

		if ( 1 !== count( $matches ) ) {
			return null;
		}

		return $matches[0];
	}
}
