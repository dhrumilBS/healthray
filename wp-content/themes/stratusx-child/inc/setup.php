<?php
// Healthray child theme: THEME SETUP
// Loaded by functions.php (section 2 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 2. THEME SETUP
// =============================================================================

// Admin bar and footer menu
add_action('after_setup_theme', function () {
	if (!current_user_can('administrator') && !is_admin()) {
		show_admin_bar(false);
	}

	register_nav_menus(['footer_navigation' => esc_html__('Footer Navigation', 'stratus')]);
});

// Load shortcodes folder
add_action('init', function () {
	$shortcode_dir = get_stylesheet_directory() . '/shortcodes/';

	if (is_dir($shortcode_dir)) {
		foreach (glob($shortcode_dir . '*.php') as $file) {
			require_once $file;
		}
	}
});

// Exclude post types from search
add_action('init', function () {
	global $wp_post_types;
	if (isset($wp_post_types['page'])) {
		$wp_post_types['page']->exclude_from_search = true;
	}
	if (isset($wp_post_types['wpcf7r_action'])) {
		$wp_post_types['wpcf7r_action']->exclude_from_search = true;
	}
});
