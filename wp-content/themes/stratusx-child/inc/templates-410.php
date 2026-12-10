<?php
// Healthray child theme: TEMPLATES (410)
// Loaded by functions.php (section 11 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 11. TEMPLATES (410)
// =============================================================================

// Use 410.php for 410
function load_custom_410_template($template)
{
	if (http_response_code() === 410) {
		$new_template = locate_template(array('410.php'));
		if (!empty($new_template)) {
			return $new_template;
		}
	}
	return $template;
}

add_filter('template_include', 'load_custom_410_template');

// A whitepaper moved to the trash answers 410 Gone (not 404), so search engines drop it for good.
// Runs before template_include, which then loads 410.php.
add_action('template_redirect', function () {
	if (! is_404()) {
		return;
	}
	$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
	if (! preg_match('#^whitepaper/([^/]+)$#', $path, $m)) {
		return;
	}
	$gone = get_posts(array('post_type' => 'whitepaper', 'post_status' => 'trash', 'meta_key' => '_wp_desired_post_slug', 'meta_value' => sanitize_title($m[1]), 'fields' => 'ids', 'numberposts' => 1));
	if ($gone) {
		status_header(410);
		nocache_headers();
	}
}, 1);

// 410 page: its own tab title (Yoast would show the 404 one) and noindex in <head>.
function hr_410_title($title)
{
	return http_response_code() === 410 ? 'Page removed - Healthray' : $title;
}
add_filter('pre_get_document_title', 'hr_410_title', 99);
add_filter('wpseo_title', 'hr_410_title', 99);
add_filter('wpseo_opengraph_title', 'hr_410_title', 99);
add_action('wp_head', function () {
	if (http_response_code() === 410) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
}, 1);
