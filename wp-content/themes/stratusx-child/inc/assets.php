<?php
// Healthray child theme: ASSETS & FONTS
// Loaded by functions.php (section 4 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 4. ASSETS & FONTS
// =============================================================================

// Main theme styles and scripts
add_action('wp_enqueue_scripts', function () {
	wp_dequeue_style('themo-icons');
	wp_deregister_style('themo-icons');
	wp_dequeue_style('thhf-style');
	wp_deregister_style('thhf-style');
	wp_deregister_style('classic-theme-styles');
	wp_deregister_style('global-styles');
	wp_dequeue_style('e-theme-ui-light');
	wp_deregister_style('e-theme-ui-light');
	wp_dequeue_style('wp-block-library');
	wp_deregister_style('wp-block-library');
	wp_dequeue_style('font-awesome-5-all');
	wp_dequeue_style('font-awesome-4-shim');
	wp_dequeue_style('font-awesome');
	wp_dequeue_style('hfe-social-share-icons-brands');
	wp_dequeue_style('hfe-social-share-icons-fontawesome');
	wp_dequeue_style('hfe-nav-menu-icons');
	wp_dequeue_style('hfe-widget-blockquote');
	wp_dequeue_script('font-awesome-4-shim');

	$defer_scripts = ['owl.carousal'];
	foreach ($defer_scripts as $handle) {
		wp_script_add_data($handle, 'strategy', 'defer');
	}
	// Bootstrap
	wp_enqueue_style('bootstrap', get_stylesheet_directory_uri() . '/css/bootstrap.min.css', array(), hr_asset_version('/css/bootstrap.min.css'));
	wp_enqueue_script('bootstrap', get_stylesheet_directory_uri() . '/js/bootstrap.min.js', array(), hr_asset_version('/js/bootstrap.min.js'), true);
	// Base theme styles
	wp_enqueue_style('common-theme', get_stylesheet_directory_uri() . '/css/common.css', array(), hr_asset_version('/css/common.css'));
	wp_enqueue_style('roots_app', get_template_directory_uri() . '/assets/css/app.css', array(), hr_asset_version('/assets/css/app.css', true));

	wp_enqueue_style('main_style', get_stylesheet_uri(), array(), hr_asset_version('/style.css'), 'all');
	// Carousel
	wp_enqueue_style('owl.carousal', get_stylesheet_directory_uri() . '/css/owl.carousel.min.css', array(), hr_asset_version('/css/owl.carousel.min.css'));
	wp_enqueue_script('owl.carousal', get_stylesheet_directory_uri() . '/js/owl.carousel.min.js', array('jquery'), hr_asset_version('/js/owl.carousel.min.js'), true);

	if (is_single()) {
		wp_enqueue_style('single-post', get_stylesheet_directory_uri() . '/css/single.css', array(), hr_asset_version('/css/single.css'));
		wp_enqueue_style('custom', get_stylesheet_directory_uri() . '/css/custom.css', array(), hr_asset_version('/css/custom.css'));
	}
	if (is_singular('faq') || is_post_type_archive('faq')) {
		wp_enqueue_style('hr-single-faq', get_stylesheet_directory_uri() . '/css/single-faq.css', array('main_style'), hr_asset_version('/css/single-faq.css'));
	}
	if (is_author()) {
		wp_enqueue_style('author', get_stylesheet_directory_uri() . '/css/author.css', array(), hr_asset_version('/css/author.css'));
	}
	// Blog archive styles
	if (in_array('archive', get_body_class(), true) || is_page(array('blog', 'sitemap', 'reviews', 'faqs')) || is_search() || is_home()) {
		wp_enqueue_style('custom', get_stylesheet_directory_uri() . '/css/custom.css', array(), hr_asset_version('/css/custom.css'));
	}

	if (is_page_template('temp-pricing.php')) {
		wp_enqueue_style('pricing', get_stylesheet_directory_uri() . '/css/pricing.css', array(), hr_asset_version('/css/pricing.css'));
	}

	// Free software pages (pathology lab, pharmacy): testimonial slider
	if (is_page_template(array('temp-free-pathology-landing.php', 'temp-free-pharmacy-landing.php'))) {
		wp_enqueue_script('hr-free-software', get_stylesheet_directory_uri() . '/js/free-software.js', array(), hr_asset_version('/js/free-software.js'), true);
	}
	// ABDM page (27377): page script (temp-abdm-landing.php)
	if (is_page_template('temp-abdm-landing.php')) {
		wp_enqueue_script('hr-abdm', get_stylesheet_directory_uri() . '/js/abdm.js', array(), hr_asset_version('/js/abdm.js'), true);
	}
	// Why Healthray page (30243): logo strip, video tour, GTM events (temp-why-healthray-landing.php)
	if (is_page_template('temp-why-healthray-landing.php')) {
		wp_enqueue_script('hr-why', get_stylesheet_directory_uri() . '/js/why-healthray.js', array(), hr_asset_version('/js/why-healthray.js'), true);
	}
	if (is_page_template('temp-contact.php')) {
		wp_enqueue_script('hr-contact', get_stylesheet_directory_uri() . '/js/contact.js', array(), hr_asset_version('/js/contact.js'), true);
	}

	if (is_page_template('temp-pharmacy-landing.php')) {
		wp_enqueue_script('pharmacy-software', get_stylesheet_directory_uri() . '/js/pharmacy-software.js', array(), hr_asset_version('/js/pharmacy-software.js'), true);
	}

	// Module pages (OPD, IPD, Modules hub, Hospital billing): one shared script (FAQ, GTM events, demo popup, reviews, video)
	if (is_page_template(array('temp-ipd-landing.php', 'temp-opd-landing.php', 'temp-modules-landing.php')) || hr_is_modules_hub() || is_page_template(array('temp-hospital-billing.php', 'temp-billing-software-landing.php'))) {
		wp_enqueue_script('modules-common', get_stylesheet_directory_uri() . '/js/modules-common.js', array(), hr_asset_version('/js/modules-common.js'), true);
	}
	// OPD only: the speciality picker above the hero form
	if (is_page_template('temp-opd-landing.php')) {
		wp_enqueue_script('opd-software', get_stylesheet_directory_uri() . '/js/opd-software.js', array('modules-common'), hr_asset_version('/js/opd-software.js'), true);
	}
	// Hospital billing (/modules/hospital-billing/) and Medical billing software (/medical-billing-software/, same content): css/hospital-billing.css + js/hospital-billing.js
	if (is_page_template(array('temp-hospital-billing.php', 'temp-billing-software-landing.php'))) {
		wp_enqueue_style('hr-billing', get_stylesheet_directory_uri() . '/css/hospital-billing.css', array('main_style'), hr_asset_version('/css/hospital-billing.css'));
		wp_add_inline_style('hr-billing', '.hr-billing{--hr-sticky:127px}@media (max-width:1024px){.hr-billing{--hr-sticky:104px}}');
		wp_enqueue_script('hr-billing', get_stylesheet_directory_uri() . '/js/hospital-billing.js', array(), hr_asset_version('/js/hospital-billing.js'), true);
	}
	// TPA & insurance management software (/modules/tpa-insurance-claims/): css/tpa.css + js/tpa.js, see temp-tpa-insurance.php
	if (is_page_template('temp-tpa-insurance.php')) {
		wp_enqueue_style('hr-tpa', get_stylesheet_directory_uri() . '/css/tpa.css', array('main_style'), hr_asset_version('/css/tpa.css'));
		wp_add_inline_style('hr-tpa', '.hr-tpa{--hr-sticky:127px}@media (max-width:1024px){.hr-tpa{--hr-sticky:104px}}');
		wp_enqueue_script('hr-tpa', get_stylesheet_directory_uri() . '/js/tpa.js', array(), hr_asset_version('/js/tpa.js'), true);
	}
	// Medical college software (/solutions/medical-college/): css/medical-college.css + js/medical-college.js, see temp-medical-college.php
	if (is_page_template('temp-medical-college.php')) {
		wp_enqueue_style('hr-mc', get_stylesheet_directory_uri() . '/css/medical-college.css', array('main_style'), hr_asset_version('/css/medical-college.css'));
		wp_add_inline_style('hr-mc', '.hr-mc{--hr-sticky:127px}@media (max-width:1024px){.hr-mc{--hr-sticky:104px}}');
		wp_enqueue_script('hr-mc', get_stylesheet_directory_uri() . '/js/medical-college.js', array(), hr_asset_version('/js/medical-college.js'), true);
	}
	if (hr_is_home_hms_page()) {
		wp_enqueue_script('home-hms', get_stylesheet_directory_uri() . '/js/home-hms.js', array(), hr_asset_version('/js/home-hms.js'), true);
		wp_enqueue_style('home-hms', get_stylesheet_directory_uri() . '/css/home-hms.css', array(), hr_asset_version('/css/home-hms.css'));
	}

	wp_enqueue_script('child-script', get_stylesheet_directory_uri() . '/js/script.js', ['jquery'], hr_asset_version('/js/script.js'), true);
	wp_localize_script('child-script', 'siteData', [
		'ajaxUrl' => admin_url('admin-ajax.php'),
		'pageId' => get_the_ID(),
		'pageTitle' => get_the_title(get_queried_object_id()),
		'isLoggedIn' => is_user_logged_in(),
		// No auto-open popup on these (PPC pages and Contact already show the form)
		'pageIds' => array_merge([28110, 60060, 60090], ( hr_ppc_page_key() !== '' || is_page_template('temp-contact.php') ) ? [get_the_ID()] : []),
		'homeUrl' => home_url(),
	]);
});

// Dequeue unused landing assets
function remove_from_homepage()
{

	// Remove on all pages
	$styles = array(
		'aloha-hfe-widgets-style',
		'hfe-widgets-style',
		'thmv-global',
		'filebird-block-filebird-gallery-style-inline',
		'nbcpf-intlTelInput-style',
		'nbcpf-countryFlag-style',
		'wpcf7-redirect-script-frontend',
		'hfe-style',
		'intl-tel-input-css',
		'font-awesome',
		"hfe-icons-list",
		"hfe-social-icons",
		"hfe-social-share-icons-brands",
		"hfe-social-share-icons-fontawesome",
		"hfe-nav-menu-icons",
		"hfe-widget-blockquote"
	);

	$scripts = array(
		'bodhi-dompurify-library',
		'bodhi_svg_inline',
		'nbcpf-intlTelInput-script',
		'nbcpf-countryFlag-script',
		'tc_csca-country-auto-script',
		'intl-tel-input-js',
	);

	// Remove only on landing pages
	if (is_page_template(array('temp-home-new.php', 'temp-emr-landing.php', 'temp-ehr-software.php', 'temp-clinic-landing.php', 'temp-lims-landing.php', 'temp-pharmacy-landing.php')) || is_page('sitemap') || is_page_template(array('temp-hims-landing.php', 'temp-ppc-hims-google.php', 'temp-contact.php', 'temp-abdm-landing.php', 'temp-abha-landing.php', 'temp-dhis-landing.php', 'temp-pmjay-landing.php', 'temp-our-story-landing.php', 'temp-awards-landing.php', 'temp-why-healthray-landing.php', 'temp-telehealth-landing.php', 'temp-patient-flow-landing.php')) || is_single() || is_page_template(array('templates/thank-you.php', 'temp-ipd-landing.php', 'temp-opd-landing.php')) || hr_is_modules_hub() || hr_is_login_portal_page() || is_page_template('temp-author-hub.php') || hr_is_home_hms_page() || is_page_template(array('temp-patient-engagement-landing.php', 'temp-medical-iot-landing.php', 'temp-inventory-landing.php', 'temp-epr-landing.php', 'temp-medical-college-landing.php', 'temp-doctor-app-landing.php', 'temp-patient-app-landing.php', 'temp-billing-services-landing.php', 'temp-doctor-appointment-landing.php', 'temp-free-pathology-landing.php', 'temp-free-pharmacy-landing.php'))) {
		$styles = array_merge($styles, array('abha-card', 'common-theme', 'owl.carousal', 'my-elements'));
		$scripts = array_merge($scripts, array('abha-card', 'common-theme', 'owl.carousal', 'toggle-tabs', 'my-element'));
	}

	// ABHA page: keep the ABHA Card plugin's CSS/JS (handle abha-card) for its [adharAuthForm] form
	if (is_page_template('temp-abha-landing.php')) {
		$styles = array_diff($styles, array('abha-card'));
		$scripts = array_diff($scripts, array('abha-card'));
	}

	foreach ($styles as $handle) {
		wp_dequeue_style($handle);
		wp_deregister_style($handle);
	}

	foreach ($scripts as $handle) {
		wp_dequeue_script($handle);
		wp_deregister_script($handle);
	}

	$never_defer = array('jquery', 'jquery-core', 'jquery-migrate');
	foreach (wp_scripts()->queue as $handle) {
		if (in_array($handle, $never_defer, true)) {
			continue;
		}
		wp_scripts()->add_data($handle, 'strategy', 'defer');
	}
}

add_action('wp_enqueue_scripts', 'remove_from_homepage', 100);

// Site-wide brand palette and Mulish font
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('hr-brand', get_stylesheet_directory_uri() . '/css/brand.css', array(), hr_asset_version('/css/brand.css'));
	wp_enqueue_style('hr-buttons', get_stylesheet_directory_uri() . '/css/buttons.css', array('hr-brand'), hr_asset_version('/css/buttons.css'));
	wp_enqueue_style('hr-forms', get_stylesheet_directory_uri() . '/css/forms.css', array('hr-brand'), hr_asset_version('/css/forms.css'));
	wp_enqueue_style('hr-mulish', 'https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap', array(), null);
	wp_enqueue_style('hr-font-family', get_stylesheet_directory_uri() . '/css/font-family.css', array('hr-mulish'), hr_asset_version('/css/font-family.css'));
}, 999);

// Preconnect Google Fonts
add_filter('wp_resource_hints', function ($hints, $relation) {
	if ('preconnect' === $relation) {
		$hints[] = array('href' => 'https://fonts.googleapis.com');
		$hints[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous');
	}
	return $hints;
}, 10, 2);

// No Elementor Google Fonts
add_filter('elementor/frontend/print_google_fonts', '__return_false');

// Elementor's frontend script without Elementor content: drop it.
// On pages built in code, the header/footer plugin still makes Elementor queue frontend.min.js, but Elementor only
// prints its config (elementorFrontendConfig) when it rendered content on the page, so the script throws an error.
// Runs after Elementor's own wp_footer (10) and before footer scripts print (20); Elementor pages are left alone.
add_action('wp_footer', function () {
	if (!class_exists('\\Elementor\\Plugin') || !wp_script_is('elementor-frontend', 'enqueued')) {
		return;
	}
	$frontend = \Elementor\Plugin::$instance->frontend;
	if (!$frontend || $frontend->has_elementor_in_page()) {
		return;
	}
	$scripts = wp_scripts();
	foreach ($scripts->queue as $handle) {
		$script = $scripts->query($handle, 'registered');
		if ($script && in_array('elementor-frontend', (array) $script->deps, true)) {
			return; // another script needs it
		}
	}
	wp_dequeue_script('elementor-frontend');
}, 15);
