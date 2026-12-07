<?php

/**
 * Header slot of the parent theme's base.php.
 *
 * base.php loads this file when Elementor prints no header for the page. On the main site that is
 * every normal page (lib/header.php retires Elementor header template 567), so the coded header is
 * printed here. Elsewhere (country subsites) the parent theme's own navbar is kept as before.
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

if (function_exists('hr_site_header_enabled') && hr_site_header_enabled()) {
	get_template_part('template-parts/site-header');
	return;
}

if (function_exists('hr_subsite_header_enabled') && hr_subsite_header_enabled()) {
	get_template_part('template-parts/site-header-subsite');
	return;
}

require get_template_directory() . '/templates/header-top-navbar.php';
