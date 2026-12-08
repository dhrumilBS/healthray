<?php

/**
 * Site header and mega menu, coded in the theme (replaces Elementor header template 567 + Max Mega Menu).
 *
 * How it is printed: the parent theme's base.php shows an Elementor header when one applies to the page,
 * and otherwise loads templates/header-top-navbar.php. The filter below stops Elementor using template 567
 * (its "Entire Site" header) on the main site, so every normal page falls through to the child theme's
 * templates/header-top-navbar.php, which prints template-parts/site-header.php.
 * Page-specific Elementor headers (template 30745 on /facebook-campaign/) and the country subsites'
 * headers are left alone. PPC and Login pages use templates/base-standalone.php and print no header.
 *
 *   Content  lib/header-menu.php       Markup  template-parts/site-header.php
 *   Styles   css/header.css            Script  js/header.js
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

require_once __DIR__ . '/header-menu.php';

// Elementor header template that this code replaces (main site, condition "Entire Site").
if (! defined('HR_HEADER_ELEMENTOR_TEMPLATE')) {
	define('HR_HEADER_ELEMENTOR_TEMPLATE', 567);
}

/**
 * Is the coded header used on this site? The main site only; country subsites keep their own headers.
 * @return bool
 */
function hr_site_header_enabled()
{
	return (bool) apply_filters('hr_site_header_enabled', is_main_site());
}

/**
 * Elementor Pro: drop template 567 from the header location on the main site.
 * Returning ID 0 leaves Elementor with no document for it, so it prints nothing and base.php falls back
 * to templates/header-top-navbar.php. Read-only: the template and its display conditions stay as they are.
 */
add_filter('elementor/theme/get_location_templates/template_id', function ($template_id, $location) {
	if ('header' === $location && HR_HEADER_ELEMENTOR_TEMPLATE === (int) $template_id && hr_site_header_enabled()) {
		return 0;
	}
	// Subsites: every Elementor header gives way to the common subsite header.
	if ('header' === $location && hr_subsite_header_enabled()) {
		return 0;
	}

	return $template_id;
}, 10, 2);

/**
 * Is the common subsite header (logo, Contact, Book A Demo) used here? Every country subsite.
 * @return bool
 */
function hr_subsite_header_enabled()
{
	return (bool) apply_filters('hr_subsite_header_enabled', is_multisite() && ! is_main_site());
}

/**
 * Contact link for a subsite: its own published /contact/ page, else the main site's contact page.
 * @return array { url: string, current: bool }
 */
function hr_subsite_contact_url()
{
	$page = get_page_by_path('contact');
	if ($page && 'publish' === $page->post_status) {
		return array('url' => get_permalink($page), 'current' => is_page($page->ID));
	}

	return array('url' => network_home_url('/contact/'), 'current' => false);
}

/**
 * Default lead popup on the main site: the header's "Book a Demo" button (and every other .hr-cta-btn) opens the
 * popup with the NEW LEAD FORM, the same form and words as the Support, Customers and Specialities pages.
 * Priority 1, so a page that sets its own popup with add_filter('hr_ppc_popup_args', ...) (priority 10) still wins.
 * Country subsites keep their own form (ACF option popupFormShortcode).
 */
add_filter('hr_ppc_popup_args', function ($args) {
	if (! empty($args) || ! is_main_site()) {
		return $args;
	}

	return array(
		'form'  => '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]',
		'title' => 'Book a free demo',
		'text'  => 'In a 30-minute video call, we show you the software for your hospital, clinic, lab or pharmacy. The demo is free.',
	);
}, 1);

add_action('wp_enqueue_scripts', function () {
	if (! function_exists('hr_asset_version')) {
		return;
	}
	wp_enqueue_style('hr-header', get_stylesheet_directory_uri() . '/css/header.css', array('main_style'), hr_asset_version('/css/header.css'));
	wp_enqueue_script('hr-header', get_stylesheet_directory_uri() . '/js/header.js', array(), hr_asset_version('/js/header.js'), true);
	// Lead popup (#myPopup): one size and look on every page, PPC pages included (they do not dequeue this handle).
	wp_enqueue_style('hr-popup', get_stylesheet_directory_uri() . '/css/popup.css', array(), hr_asset_version('/css/popup.css'));
}, 20);

/**
 * Max Mega Menu (+ Pro) still load their CSS, icon fonts and scripts while the plugins are active,
 * although nothing renders their menu any more. Drop them on the main site.
 */
add_action('wp_enqueue_scripts', function () {
	if (! hr_site_header_enabled()) {
		return;
	}
	foreach (array('megamenu', 'megamenu-genericons', 'megamenu-fontawesome5', 'megamenu-fontawesome', 'megamenu-fontawesome4', 'megamenu-google-fonts') as $handle) {
		wp_dequeue_style($handle);
	}
	foreach (array('megamenu', 'megamenu-pro') as $handle) {
		wp_dequeue_script($handle);
	}
	// Max Mega Menu enqueued Dashicons for its arrows and close button; the admin bar still needs it.
	if (! is_admin_bar_showing()) {
		wp_dequeue_style('dashicons');
	}
}, 1001);

/**
 * Absolute URL for a menu address: "/path" goes through home_url(), full addresses stay as they are.
 * @param string $url Address from lib/header-menu.php.
 * @return string
 */
function hr_header_url($url)
{
	$url = (string) $url;

	return ('' !== $url && '/' === $url[0]) ? home_url($url) : $url;
}

/**
 * Picture or video under the live uploads folder.
 * @param string $path Path such as "/2026/11/home-tour-poster.jpg".
 * @return string
 */
function hr_header_upload($path)
{
	return HR_HEADER_UPLOADS . '/' . ltrim((string) $path, '/');
}

/**
 * Should a link print? Links with 'needs' wait until a published page with that path exists.
 * @param array $link Link from lib/header-menu.php.
 * @return bool
 */
function hr_header_link_shown($link)
{
	if (empty($link['needs'])) {
		return true;
	}
	$page = get_page_by_path($link['needs']);

	return $page && 'publish' === $page->post_status;
}

/**
 * Site logo (Customizer > Site Identity), printed as the old Elementor "Site Logo" widget printed it.
 * @return string
 */
function hr_header_logo_img($main_site = false)
{
	// $main_site: use the main site's logo (subsite header), so every country site shows the same one.
	$switched = $main_site && is_multisite() && ! is_main_site() && switch_to_blog(get_main_site_id());
	$id       = (int) get_theme_mod('custom_logo');
	$src      = $id ? wp_get_attachment_image_src($id, 'full') : false;
	$alt      = $id ? trim(wp_strip_all_tags((string) get_post_meta($id, '_wp_attachment_image_alt', true))) : '';
	if ($switched) {
		restore_current_blog();
	}
	if (! $src) {
		return '<img width="150" height="83" src="' . esc_url(content_url('/uploads/2024/02/Healthray-Logo.svg')) . '" alt="Healthray Logo" loading="eager">';
	}

	return sprintf(
		'<img width="%1$d" height="%2$d" src="%3$s" class="attachment-full size-full wp-image-%4$d" alt="%5$s" loading="eager">',
		(int) $src[1],
		(int) $src[2],
		esc_url($src[0]),
		$id,
		esc_attr('' !== $alt ? $alt : get_bloginfo('name'))
	);
}
