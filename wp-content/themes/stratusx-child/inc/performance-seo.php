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

// og:type "website" for landing, product, module, solution, speciality, alternative and PPC pages and their hubs.
// Everything else keeps Yoast's type (blog posts and legal pages: article; archives and the front page: website).
add_filter('wpseo_opengraph_type', function ($type) {
	$website_templates = array(
		'temp-pharma-software.php',                // /best-pharmacy-management-software-india/
		'temp-solutions-hub.php',                  // /solutions/
		'temp-small-hospitals-nursing-homes.php',  // /solutions/small-hospitals-nursing-homes/
		'temp-multispeciality-hospitals.php',      // /solutions/multispeciality-hospitals/
		'temp-hospital-chains.php',                // /solutions/hospital-chains/
		'temp-medical-college.php',                // /solutions/medical-college/
		'temp-hospital-billing.php',               // /modules/hospital-billing/
		'temp-tpa-insurance.php',                  // /modules/tpa-insurance-claims/
		'temp-pricing.php',                        // /pricing/
		'temp-customers.php',                      // /customers/
		'temp-implementation.php',                 // /implementation/
		'temp-integrations.php',                   // /integrations/
		'temp-security.php',                       // /security/
		'temp-support.php',                        // /support/
		'temp-become-a-partner.php',               // /become-a-partner/
		'temp-dpa.php',                            // /dpa/
		'temp-free-pathology-landing.php',         // /free-pathology-lab-software/
		'temp-free-pharmacy-landing.php',          // /free-pharmacy-software/
		'temp-emr-software-ppc.php',               // /emr-software-ppc/
		'temp-hims-ppc.php',                       // /hospital-information-management-system-ppc/
		'temp-cta.php',                            // /cta-template-library/
		'temp-specialities.php',                   // /specialities/ hub
		'temp-speciality-landing.php',             // every /emr-software-for-{speciality}/ page
		'templates/alternative.php',               // /{product}-alternative/ pages built on the template
	); // landing pages, the /modules/ hub, IPD and OPD are in HR_LANDING_TEMPLATES (functions.php)

	// Pages matched by slug: hubs and Elementor-built comparison pages (best-..., ...-alternative)
	$slug = is_page() ? (string) get_post_field('post_name', get_queried_object_id()) : '';
	$by_slug = in_array($slug, array('sitemap', 'reviews'), true)
		|| 0 === strpos($slug, 'best-')
		|| '-alternative' === substr($slug, -12);

	if (is_page_template(HR_LANDING_TEMPLATES) || is_page_template($website_templates) || hr_is_ppc_page() || hr_is_login_portal_page() || hr_is_modules_hub() || is_home() || $by_slug) {
		return 'website';
	}
	return $type;
});
