<?php
// Healthray child theme: BODY CLASSES
// Loaded by functions.php (section 6 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 6. BODY CLASSES
// =============================================================================

// Clean and add body classes
add_filter('body_class', function ($classes) {
	$remove = [
		'wp-custom-logo',
		'wp-theme-stratusx',
		'wp-child-theme-stratusx-child',
		'ehf-template-stratusx',
		'ehf-stylesheet-stratusx-child',
		'manage-default',
		'elementor-default',
	];
	$classes = array_values(array_diff($classes, $remove));

	$landing_pages = [
		'temp-patient-engagement-landing.php' => 'patient-engagement-landing',
		'temp-medical-iot-landing.php' => 'medical-iot-landing',
		'temp-inventory-landing.php' => 'inventory-landing',
		'temp-epr-landing.php' => 'epr-landing',
		'temp-medical-college-landing.php' => 'medical-college-landing',
		'temp-doctor-app-landing.php' => 'doctor-app-landing',
		'temp-patient-app-landing.php' => 'patient-app-landing',
		'temp-billing-software-landing.php' => 'billing-software-landing',
		'temp-billing-services-landing.php' => 'billing-services-landing',
		'temp-doctor-appointment-landing.php' => 'doctor-appointment-landing',
		'sitemap' => '',
		'temp-home-new.php' => '',
		'temp-emr-landing.php' => 'emr-landing',
		'temp-emr-software-ppc.php' => 'emr-landing',
		'temp-ehr-software.php' => 'ehr-landing',
		'temp-clinic-landing.php' => 'clinic-landing',
		'temp-lims-landing.php' => 'lims-landing',
		'temp-pharmacy-landing.php' => 'pharmacy-landing',
		'temp-hims-ppc.php' => 'hims-landing',
		'temp-hims-landing.php' => 'hims-landing',
		'temp-login-landing.php' => 'login-landing',
		'temp-ppc-partner-meta.php' => 'hr-partner-landing',
		'temp-ppc-pharma-google.php' => 'hr-pharmacy-landing',
		'temp-ppc-pharma-meta.php' => 'hr-pharmacy-landing',
		'temp-ppc-pharma-chatgpt.php' => 'hr-pharmacy-landing',
		'temp-become-a-partner.php' => 'hr-partner-landing',
		'temp-ipd-landing.php' => 'ipd-landing',
		'temp-opd-landing.php' => 'opd-landing',
		'temp-author-hub.php' => 'author-hub-page',
		'temp-abdm-landing.php' => 'abdm-landing',
		'temp-abha-landing.php' => 'abha-landing',
		'temp-dhis-landing.php' => 'dhis-landing',
		'temp-pmjay-landing.php' => 'pmjay-landing',
		'temp-our-story-landing.php' => 'our-story-landing',
		'temp-awards-landing.php' => 'awards-landing',
		'temp-why-healthray-landing.php' => 'why-healthray-landing',
		'temp-telehealth-landing.php' => 'telehealth-landing',
		'temp-patient-flow-landing.php' => 'patient-flow-landing',
		'temp-contact.php' => 'contact-page hr-contact-lp',

	];
	foreach ($landing_pages as $page_tpl => $class) {
		if ('sitemap' === $page_tpl ? is_page('sitemap') : is_page_template($page_tpl)) {
			$classes[] = 'landing-page';
			if (!empty($class)) {
				$classes[] = $class;
			}
			break;
		}
	}
	// Modules hub (by template)
	if (hr_is_modules_hub()) {
		$classes[] = 'landing-page';
		$classes[] = 'modules-landing';
	}
	// OPD, IPD and the Modules hub share css/modules-common.css, scoped to this class
	if (is_page_template(array('temp-ipd-landing.php', 'temp-opd-landing.php')) || hr_is_modules_hub()) {
		$classes[] = 'hx-page';
	}
	if (is_single()) {
		$classes[] = 'landing-page';
	}
	// Login portal (by template)
	if (hr_is_login_portal_page()) {
		$classes[] = 'landing-page';
	}
	// Free software pages (lab, pharmacy): shared class for css/free-software.css + a page class; no shared landing styles
	if (is_page_template('temp-free-pathology-landing.php')) {
		$classes[] = 'free-software-landing';
		$classes[] = 'free-pathology-landing';
	}
	if (is_page_template('temp-free-pharmacy-landing.php')) {
		$classes[] = 'free-software-landing';
		$classes[] = 'free-pharmacy-landing';
	}

	return array_unique($classes);
}, 999);

// Pharmacy pages: drop Elementor kit
add_filter('body_class', static function ($classes) {
	$is_pharmacy_page = is_page(array(
		'pharma-google',
		'pharma-meta',
		'pharma-chatgpt',
	));

	$is_pharmacy_template = is_page_template(array(
		'temp-ppc-pharma-google.php',
		'temp-ppc-pharma-meta.php',
		'temp-ppc-pharma-chatgpt.php',
	));

	if ($is_pharmacy_page || $is_pharmacy_template) {
		$classes = array_values(array_diff($classes, array('elementor-kit-394')));
	}

	return $classes;
}, PHP_INT_MAX);
