<?php

if (! defined('ABSPATH')) {
	exit;
}

define('HR_VIRTUAL_URLS_HASH_OPTION', 'hr_virtual_urls_rules_hash');

function hr_virtual_url_map()
{
	return array(
		'ppc' => array(
			81834,
			81838,
			82169,
			82175,
			82183,
			82196,
			82198,
			82202,
			82251,
			82606,
			82618,
			82661,
			83186,
			83287,
			83289,
			83298,
			83331,
			83344,
			83376,
			83383,
			83392,
			83394,
			83398,
		),
	);
}

function hr_virtual_url_prefix_for($page_id)
{
	$page_id = (int) $page_id;
	foreach (hr_virtual_url_map() as $prefix => $ids) {
		if (in_array($page_id, array_map('intval', $ids), true)) {
			return $prefix;
		}
	}

	return '';
}

function hr_virtual_url_path_for($page_id)
{
	$prefix = hr_virtual_url_prefix_for($page_id);
	if ($prefix === '') {
		return '';
	}

	$post = get_post($page_id);
	if (! $post || $post->post_type !== 'page' || $post->post_status !== 'publish' || $post->post_name === '') {
		return '';
	}

	return $prefix . '/' . $post->post_name;
}

add_filter('query_vars', function ($vars) {
	$vars[] = 'hr_vprefix';
	$vars[] = 'hr_vslug';

	return $vars;
});

add_action('init', function () {
	foreach (array_keys(hr_virtual_url_map()) as $prefix) {
		add_rewrite_rule(
			'^' . preg_quote($prefix, '#') . '/([^/]+)/?$',
			'index.php?hr_vprefix=' . $prefix . '&hr_vslug=$matches[1]',
			'top'
		);
	}
});

add_action('wp_loaded', function () {
	$hash = md5((string) wp_json_encode(array_keys(hr_virtual_url_map())));
	if (get_option(HR_VIRTUAL_URLS_HASH_OPTION) === $hash) {
		return;
	}

	flush_rewrite_rules(false);
	update_option(HR_VIRTUAL_URLS_HASH_OPTION, $hash, false);
});

add_filter('request', function ($query_vars) {
	if (empty($query_vars['hr_vprefix']) || empty($query_vars['hr_vslug'])) {
		return $query_vars;
	}

	$prefix = (string) $query_vars['hr_vprefix'];
	$slug   = sanitize_title((string) $query_vars['hr_vslug']);
	$map    = hr_virtual_url_map();

	foreach ($map[$prefix] ?? array() as $page_id) {
		if (hr_virtual_url_path_for($page_id) === $prefix . '/' . $slug) {
			return array('page_id' => (int) $page_id);
		}
	}

	return array('error' => '404');
});

add_filter('request', function ($query_vars) {
	if (empty($query_vars['pagename']) || ! empty($query_vars['hr_vprefix']) || strpos($query_vars['pagename'], '/') !== false) {
		return $query_vars;
	}

	$slug        = sanitize_title((string) $query_vars['pagename']);
	$virtual_ids = array_map('intval', array_merge(array(), ...array_values(hr_virtual_url_map())));
	$is_virtual  = false;
	foreach ($virtual_ids as $page_id) {
		if (get_post_field('post_name', $page_id) === $slug) {
			$is_virtual = true;
			break;
		}
	}
	if (! $is_virtual) {
		return $query_vars;
	}

	$normal = get_posts(array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'name'           => $slug,
		'post_parent'    => 0,
		'post__not_in'   => $virtual_ids,
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	));
	if (! empty($normal)) {
		unset($query_vars['pagename']);
		$query_vars['page_id'] = (int) $normal[0];
	}

	return $query_vars;
}, 11);

add_filter('wp_unique_post_slug', function ($slug, $post_id, $post_status, $post_type, $post_parent, $original_slug) {
	if ($post_type !== 'page' || (int) $post_parent !== 0 || $slug === $original_slug) {
		return $slug;
	}

	$prefix = hr_virtual_url_prefix_for($post_id);
	if ($prefix === '') {
		return $slug;
	}

	$map = hr_virtual_url_map();
	foreach ($map[$prefix] as $other_id) {
		if ((int) $other_id !== (int) $post_id && get_post_field('post_name', $other_id) === $original_slug) {
			return $slug;
		}
	}

	return $original_slug;
}, 10, 6);

add_filter('page_link', function ($link, $page_id) {
	$path = hr_virtual_url_path_for($page_id);

	return $path !== '' ? home_url(user_trailingslashit($path)) : $link;
}, 10, 2);

add_action('template_redirect', function () {
	if (! is_page() || is_preview() || is_customize_preview()) {
		return;
	}

	$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper(sanitize_key(wp_unslash($_SERVER['REQUEST_METHOD']))) : 'GET';
	if (! in_array($method, array('GET', 'HEAD'), true)) {
		return;
	}

	$page_id = get_queried_object_id();
	$path    = hr_virtual_url_path_for($page_id);
	if ($path === '') {
		return;
	}

	global $wp;
	if (trim((string) $wp->request, '/') === $path) {

		$req_path = (string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '', PHP_URL_PATH);
		if (user_trailingslashit('x') !== 'x/' || substr($req_path, -1) === '/') {
			return;
		}
	}

	parse_str(isset($_SERVER['QUERY_STRING']) ? wp_unslash($_SERVER['QUERY_STRING']) : '', $args);
	unset($args['page_id'], $args['pagename'], $args['p']);

	$target = home_url(user_trailingslashit($path));
	if (! empty($args)) {
		$target .= '?' . http_build_query($args);
	}

	wp_safe_redirect($target, 301, 'Healthray virtual URL');
	exit;
}, 1);

add_filter('redirect_canonical', function ($redirect_url) {
	if (is_page() && hr_virtual_url_path_for(get_queried_object_id()) !== '') {
		return false;
	}

	return $redirect_url;
});