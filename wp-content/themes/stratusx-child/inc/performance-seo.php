<?php
// Healthray child theme: PERFORMANCE & SEO
// Loaded by functions.php (section 5 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 5. PERFORMANCE & SEO
// =============================================================================

// Disable emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Misc core/plugin tweaks
add_filter('big_image_size_threshold', '__return_false');
add_filter('wp_lazy_loading_enabled', '__return_false');
add_filter('wpcf7_ajax_loader', '__return_false');

// Yoast sitemap settings
add_filter('wpseo_enable_xml_sitemap_transient_caching', '__return_true');

add_filter('wpseo_sitemap_entries_per_page', function ($entries) {
	return 5000;
});

// Drop hentry class
add_filter('post_class', function ($classes) {
	return is_admin() ? $classes : array_values(array_diff($classes, array('hentry')));
});

// Canonical for paginated listings
add_filter('wpseo_canonical', function ($canonical) {
	// Blog pagination: canonical /blog/
	if (is_home() && is_paged() && get_option('page_for_posts')) {
		return get_permalink((int) get_option('page_for_posts'));
	}
	// Category pagination: first page
	if (is_category() && is_paged()) {
		$term_link = get_term_link(get_queried_object());
		if (!is_wp_error($term_link)) {
			return $term_link;
		}
	}
	// Events pagination: canonical /events/
	if (is_post_type_archive('events') && is_paged()) {
		$events_link = get_post_type_archive_link('events');
		if ($events_link) {
			return $events_link;
		}
	}
	if (is_paged() && get_query_var('paged') > 1) {
		return get_pagenum_link(get_query_var('paged'));
	}
	return $canonical;
});

// Landing pages as og:website
add_filter('wpseo_opengraph_type', function ($type) {
	if (is_page_template(HR_LANDING_TEMPLATES) || is_page('sitemap') || is_page_template(array('temp-pharma-software.php', 'temp-ppc-hims-google.php')) || hr_is_login_portal_page() || hr_is_modules_hub()) {
		return 'website';
	}
	return $type;
});
