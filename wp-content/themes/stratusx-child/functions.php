<?php

// Healthray child theme functions
//
// This file only loads the theme's code. Each part lives in its own file:
//   lib/  features (custom post types, ACF fields, FAQ, header, redirects)
//   inc/  site-wide hooks, split by topic (order matters: same order as before)
//
//   inc/setup.php            THEME SETUP
//   inc/helpers.php          HELPERS (PAGE CHECKS, ASSETS, CSS)
//   inc/assets.php           ASSETS & FONTS
//   inc/performance-seo.php  PERFORMANCE & SEO
//   inc/body-classes.php     BODY CLASSES
//   inc/landing-pages.php    LANDING PAGES (CSS + SCHEMA)
//   inc/schema.php           SITE SCHEMA (FAQ, ORG, YOAST EXTRA)
//   inc/media.php            MEDIA
//   inc/blog-posts.php       BLOG POSTS
//   inc/templates-410.php    TEMPLATES (410)
//   inc/contact-form-7.php   CONTACT FORM 7 (PHONE, EMAIL, RECAPTCHA)
//   inc/ppc-pages.php        STANDALONE & PPC PAGES
//   inc/handl-utm.php        HANDL UTM (CACHE-SAFE MODE)
//   inc/tracking-redirects.php  TRACKING-PARAMETER REDIRECTS (404 ONLY)

// =============================================================================
// == 1. INCLUDES & CONSTANTS
// =============================================================================

// Theme libraries
// Widgets: the site shows no widget areas, so drop the parent theme's sidebars and widgets
add_action('widgets_init', function () {
	foreach (array('sidebar-primary', 'sidebar-blog-single', 'sidebar-social-icon', 'sidebar-footer-1', 'sidebar-footer-2', 'sidebar-footer-3', 'sidebar-footer-4', 'sidebar-footer-5') as $hr_sidebar) {
		unregister_sidebar($hr_sidebar);
	}
	foreach (array('WP_Widget_Themo_Social_Icons', 'WP_Widget_Themo_Payments_Accepted', 'WP_Widget_Themo_Contact_Info', 'WP_Widget_Themo_Logo') as $hr_widget) {
		unregister_widget($hr_widget);
	}
}, 20);
require_once get_stylesheet_directory() . '/lib/compliance-badges.php';
require_once get_stylesheet_directory() . '/lib/faq.php';
require_once get_stylesheet_directory() . '/lib/customField.php';
require_once get_stylesheet_directory() . '/lib/cpt.php';
require_once get_stylesheet_directory() . '/lib/fn-admin.php';
require_once get_stylesheet_directory() . '/lib/alternatives-helpers.php';
require_once get_stylesheet_directory() . '/lib/acf-alternatives.php';
require_once get_stylesheet_directory() . '/lib/acf-reviewer.php';
require_once get_stylesheet_directory() . '/lib/case-studies-helpers.php';
require_once get_stylesheet_directory() . '/lib/acf-case-studies.php';
require_once get_stylesheet_directory() . '/lib/events-helpers.php';
require_once get_stylesheet_directory() . '/lib/events-schema.php';
require_once get_stylesheet_directory() . '/lib/whitepaper-helpers.php';
require_once get_stylesheet_directory() . '/lib/blog-rewrites.php';
require_once get_stylesheet_directory() . '/lib/blog-redirects.php';
require_once get_stylesheet_directory() . '/lib/hide-default-category.php';
require_once get_stylesheet_directory() . '/lib/virtual-urls.php';
require_once get_stylesheet_directory() . '/lib/header.php';
require_once get_stylesheet_directory() . '/lib/speciality-helpers.php';
require_once get_stylesheet_directory() . '/lib/specialities.php';
require_once get_stylesheet_directory() . '/lib/acf-speciality.php';

// Landing page templates (checked by template file, not page ID: IDs differ between local, live and network sites)
if (!defined('HR_LANDING_TEMPLATES')) {
	define('HR_LANDING_TEMPLATES', array(
		'temp-contact.php',
		'temp-pmjay-landing.php',
		'temp-abha-landing.php',
		'temp-dhis-landing.php',
		'temp-abdm-landing.php',
		'temp-billing-software-landing.php',
		'temp-patient-engagement-landing.php',
		'temp-billing-services-landing.php',
		'temp-medical-iot-landing.php',
		'temp-doctor-app-landing.php',
		'temp-patient-app-landing.php',
		'temp-why-healthray-landing.php',
		'temp-telehealth-landing.php',
		'temp-patient-flow-landing.php',
		'temp-our-story-landing.php',
		'temp-inventory-landing.php',
		'temp-epr-landing.php',
		'temp-medical-college-landing.php',
		'temp-awards-landing.php',
		'temp-doctor-appointment-landing.php',
		'temp-home-new.php',
		'temp-emr-landing.php',
		'temp-ehr-software.php',
		'temp-clinic-landing.php',
		'temp-lims-landing.php',
		'temp-pharmacy-landing.php',
		'temp-hims-landing.php',
		'temp-login-landing.php',
		'temp-ipd-landing.php',
		'temp-opd-landing.php',
		'temp-author-hub.php',
		'temp-modules-landing.php',
	));
}


// =============================================================================
// == 2-14. SITE CODE (inc/)
// =============================================================================

foreach (
	array(
		'inc/setup.php',
		'inc/helpers.php',
		'inc/assets.php',
		'inc/performance-seo.php',
		'inc/body-classes.php',
		'inc/landing-pages.php',
		'inc/schema.php',
		'inc/media.php',
		'inc/blog-posts.php',
		'inc/templates-410.php',
		'inc/contact-form-7.php',
		'inc/ppc-pages.php',
		'inc/handl-utm.php',
		'inc/tracking-redirects.php',
	) as $hr_inc
) {
	require_once get_stylesheet_directory() . '/' . $hr_inc;
}
