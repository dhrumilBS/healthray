<?php
// Healthray child theme: LANDING PAGES (CSS + SCHEMA)
// Loaded by functions.php (section 7 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 7. LANDING PAGES (CSS + SCHEMA)
// =============================================================================

// Landing CSS and schema
add_action('wp_head', function () {
	// TPA page: preload the hero background (LCP element), see temp-tpa-insurance.php
	if (is_page_template('temp-tpa-insurance.php')) {
		$tpa_up = trailingslashit(wp_upload_dir()['baseurl']) . '2026/11/';   // hero images are in the Media Library
		echo '<link rel="preload" as="image" href="' . esc_url($tpa_up . 'bg-rainbow.webp') . '" imagesrcset="' . esc_url($tpa_up . 'bg-rainbow-900.webp') . ' 900w, ' . esc_url($tpa_up . 'bg-rainbow.webp') . ' 1600w" imagesizes="100vw" fetchpriority="high">' . "\n";
	}
	// Medical college page (/solutions/medical-college/): hero preload + product and video schema, see temp-medical-college.php
	if (is_page_template('temp-medical-college.php')) {
		$mc_up = trailingslashit(wp_upload_dir()['baseurl']) . '2026/11/';
		$page_url = get_permalink(82836);
		echo '<link rel="preload" as="image" href="' . esc_url($mc_up . 'hero-bg.webp') . '" fetchpriority="high">' . "\n";
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Medical College Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Medical College Hospital Software',
					'description' => 'Medical college software for teaching hospitals: ABHA for every patient, NMC numbers ready for assessors, every department in one place.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo available',
					),
				),
				array(
					'@type' => 'VideoObject',
					'@id' => $page_url . '#video',
					'name' => 'A day at a teaching hospital on Healthray',
					'description' => 'ABHA registration, a busy OPD, the wards and the numbers the dean asks for, in Healthray medical college software. Sample patients.',
					'thumbnailUrl' => $mc_up . 'mc-tour-poster.webp',
					'contentUrl' => $mc_up . 'mc-tour.mp4',
					'uploadDate' => '2026-11-27',
					'duration' => 'PT0M41S',
					'publisher' => array('@id' => home_url('/') . '#organization'),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Shared landing CSS (not speciality). The Contact page has its own small CSS (css/contact.css), like Support.
	if (is_page_template(array('temp-emr-landing.php', 'temp-home-new.php', 'temp-ehr-software.php', 'temp-clinic-landing.php', 'temp-lims-landing.php', 'temp-pharmacy-landing.php')) || is_page('sitemap') || is_page_template(array('temp-hims-landing.php', 'temp-login-landing.php', 'temp-emr-software-ppc.php', 'temp-hims-ppc.php', 'temp-abdm-landing.php', 'temp-abha-landing.php', 'temp-dhis-landing.php', 'temp-pmjay-landing.php', 'temp-our-story-landing.php', 'temp-awards-landing.php', 'temp-why-healthray-landing.php', 'temp-telehealth-landing.php', 'temp-patient-flow-landing.php', 'temp-patient-engagement-landing.php', 'temp-medical-iot-landing.php', 'temp-inventory-landing.php', 'temp-epr-landing.php', 'temp-medical-college-landing.php', 'temp-doctor-app-landing.php', 'temp-patient-app-landing.php', 'temp-billing-software-landing.php', 'temp-billing-services-landing.php', 'temp-doctor-appointment-landing.php'))) {
		$common_css_path = get_stylesheet_directory() . '/css/common-landing.css';
		if (file_exists($common_css_path)) {
			echo '<style id="common-landing-css-inline">' . file_get_contents($common_css_path) . '</style>' . "\n";
		}
	}

	// Thank-you pages (templates/thank-you.php): their own CSS, scoped to .hr-ty
	if (is_page_template('templates/thank-you.php')) {
		$ty_css_path = get_stylesheet_directory() . '/css/thank-you.css';
		if (file_exists($ty_css_path)) {
			echo '<style id="thank-you-css-inline">' . file_get_contents($ty_css_path) . '</style>' . "\n";
		}
	}

	// Contact page (temp-contact.php): its own CSS, scoped to .hr-contact
	if (is_page_template('temp-contact.php')) {
		$contact_css_path = get_stylesheet_directory() . '/css/contact.css';
		if (file_exists($contact_css_path)) {
			echo '<style id="contact-css-inline">' . file_get_contents($contact_css_path) . '</style>' . "
";
		}
	}

	if (is_page_template('temp-login-landing.php')) {
		$page_url = get_permalink(81468);
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'ItemList',
					'@id' => $page_url . '#login-portals',
					'name' => 'Healthray Login Portals',
					'itemListElement' => array(
						array(
							'@type' => 'ListItem',
							'position' => 1,
							'item' => array(
								'@type' => 'WebPage',
								'name' => 'Healthray Hospital / HMS Login',
								'url' => 'https://ray.healthray.com/',
							),
						),
						array(
							'@type' => 'ListItem',
							'position' => 2,
							'item' => array(
								'@type' => 'WebPage',
								'name' => 'Healthray Pharmacy Login',
								'url' => 'https://pharmacy.healthray.com/',
							),
						),
						array(
							'@type' => 'ListItem',
							'position' => 3,
							'item' => array(
								'@type' => 'WebPage',
								'name' => 'Healthray Laboratory Login',
								'url' => 'https://lab.healthray.com/',
							),
						),
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Home / HMS page
	if (is_page_template('temp-home-new.php') || hr_is_home_hms_page()) {
		$hr_css_path = get_stylesheet_directory() . '/css/home-landing.css';
		if (is_page_template('temp-home-new.php') && file_exists($hr_css_path)) {
			echo '<style id="home-landing-css-inline">' . file_get_contents($hr_css_path) . '</style>' . "\n";
		}
		$page_url = 'https://healthray.com/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				// SoftwareApplication
				array(
					'@type' => 'SoftwareApplication',
					'@id' => home_url() . '#software',
					'name' => 'Healthray Hospital Management System',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Hospital Management Software',
					'description' => 'AI-powered, ABDM-compliant hospital management system for Indian hospitals, clinics, labs and pharmacies. Covers OPD/IPD, EMR/EHR, pharmacy, laboratory, billing, TPA claims and HR.',
					'url' => home_url(),
					'publisher' => array('@id' => home_url() . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo available on request',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				)
			)
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// EMR pages
	// EMR CSS (all EMR layouts)
	if (is_page_template(array('temp-emr-landing.php', 'temp-login-landing.php', 'temp-emr-software-ppc.php'))) {
		$emr_css_path = get_stylesheet_directory() . '/css/emr-software.css';
		if (file_exists($emr_css_path)) {
			echo '<style id="emr-software-css-inline">' . file_get_contents($emr_css_path) . '</style>' . "\n";
		}
	}

	// EMR schema (main page only)
	if (is_page_template('temp-emr-landing.php')) {
		$page_url = 'https://healthray.com/emr-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				// SoftwareApplication
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray EMR Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Electronic Medical Records Software',
					'description' => 'Cloud-based EMR software for Indian hospitals and clinics. Digital patient records, speciality templates, e-prescriptions with drug-interaction checks, lab and pharmacy integration, ICD-10/11 billing and teleconsultation. ABDM compliant and HIPAA-aligned.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
				// VideoObject
				array(
					'@type' => 'VideoObject',
					'@id' => $page_url . '#video',
					'name' => "An Operations Leader's Perspective - Healthray Inside Universal Hospital, Surat",
					'description' => 'Divyesh Gandhi, Head of Operations at Universal Hospital, Surat, shares his first-hand experience using Healthray across departments daily - how teams adapted quickly and how operational visibility improved from day one.',
					'thumbnailUrl' => 'https://i.ytimg.com/vi/VRHZ9ejnBWk/oardefault.jpg',
					'duration' => 'PT1M18S',
					'uploadDate' => '2026-02-03T10:30:00+05:30',
					'embedUrl' => 'https://www.youtube-nocookie.com/embed/VRHZ9ejnBWk',
					'contentUrl' => 'https://www.youtube.com/watch?v=VRHZ9ejnBWk',
					'publisher' => array('@id' => home_url('/') . '#organization'),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// EHR page
	if (is_page_template('temp-ehr-software.php')) {
		$ehr_css_path = get_stylesheet_directory() . '/css/ehr-software.css';
		if (file_exists($ehr_css_path)) {
			echo '<style id="ehr-software-css-inline">' . file_get_contents($ehr_css_path) . '</style>' . "\n";
		}

		$page_url = 'https://healthray.com/ehr-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				// SoftwareApplication
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray EHR Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Electronic Health Records Software',
					'description' => 'Cloud-based electronic health records (EHR) software for Indian hospitals and hospital networks. NABH-certified healthcare software with one longitudinal patient record shared across departments and branches, ABDM/ABHA linking, HL7/FHIR interoperability, referral management and a patient portal.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Clinic page
	if (is_page_template('temp-clinic-landing.php')) {
		$clinic_css_path = get_stylesheet_directory() . '/css/clinic-landing.css';
		if (file_exists($clinic_css_path)) {
			echo '<style id="clinic-software-css-inline">' . file_get_contents($clinic_css_path) . '</style>' . "\n";
		}

		$page_url = 'https://healthray.com/clinic-management-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				// SoftwareApplication
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Clinic management software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Clinic management software',
					'description' => 'NABH-certified, ABDM-compliant clinic management software (also known as practice management software) for Indian doctors, clinics, polyclinics and urgent care centers. Appointments, EMR/EHR, billing, pharmacy, laboratory, patient portal and teleconsultation on one platform.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// LIMS page
	if (is_page_template('temp-lims-landing.php')) {
		$lims_css_path = get_stylesheet_directory() . '/css/lims-software.css';
		if (file_exists($lims_css_path)) {
			echo '<style id="lims-software-css-inline">' . file_get_contents($lims_css_path) . '</style>' . "\n";
		}
		$page_url = 'https://healthray.com/laboratory-information-management-system/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => 'https://healthray.com/laboratory-information-management-system/#software',
					'name' => 'Healthray LIMS Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Laboratory Information Management System (LIMS)',
					'description' => 'NABH-certified LIMS software (laboratory information management system, also known as pathology lab software) for Indian clinical, diagnostic, blood bank, research and public health laboratories. Sample and order management, analyzer interfacing, QC/QA, radiology (RIS), billing, inventory and patient portal on one platform, built to support NABL (ISO 15189) accreditation workflows.',
					'url' => 'https://healthray.com/laboratory-information-management-system/',
					'publisher' => array('@id' => 'https://healthray.com/#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Pharmacy page
	if (is_page_template('temp-pharmacy-landing.php')) {
		$pharmacy_css_path = get_stylesheet_directory() . '/css/pharmacy-software.css';
		if (file_exists($pharmacy_css_path)) {
			echo '<style id="pharmacy-software-css-inline">' . file_get_contents($pharmacy_css_path) . '</style>' . "\n";
		}

		$page_url = 'https://healthray.com/pharmacy-management-system/';

		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Pharmacy Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Pharmacy Management Software',
					'description' => 'NABH-certified, ABDM-compliant pharmacy software (pharmacy management system, also known as medical store software) for Indian retail pharmacies, medical stores, hospital pharmacies and multi-store chains. GST billing and POS, inventory with FEFO expiry alerts, Schedule H/H1/X registers, e-prescriptions, delivery management, patient engagement and accounting on one platform.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// HIMS pages
	// HIMS CSS (all HIMS layouts)
	if (is_page_template(array('temp-hims-landing.php', 'temp-hims-ppc.php'))) {
		$hims_css_path = get_stylesheet_directory() . '/css/hims-landing.css';
		if (file_exists($hims_css_path)) {
			echo '<style id="hims-software-css-inline">' . file_get_contents($hims_css_path) . '</style>' . "\n";
		}
	}

	// HIMS schema (main page only)
	if (is_page_template('temp-hims-landing.php')) {
		$page_url = 'https://healthray.com/hospital-information-management-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray HIMS Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Hospital Information Management System',
					'description' => 'NABH-certified, ABDM-compliant hospital information management system (HIMS) for Indian hospitals — registration with ABHA, OPD/IPD, OT scheduling, TPA billing, stores, HR and multi-facility MIS on one platform.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// IPD page
	if (is_page_template('temp-ipd-landing.php')) {
		hr_print_module_css('ipd-software.css', 'ipd-software-css-inline');

		$page_url = get_permalink(82361);
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray IPD Management Software',
					'operatingSystem' => 'Web browser',
					'applicationCategory' => 'BusinessApplication',
					'description' => 'IPD management software for hospitals and nursing homes in India: bed board and admission, nurse\'s and doctor\'s notes, orders from the ward, IPD billing with deposits, TPA and cashless billing, discharge summary and reports.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// OPD page
	if (is_page_template('temp-opd-landing.php')) {
		hr_print_module_css('opd-software.css', 'opd-software-css-inline');

		$page_url = get_permalink(82363);
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray OPD Management Software',
					'operatingSystem' => 'Web browser',
					'applicationCategory' => 'BusinessApplication',
					'description' => 'OPD management software for clinics and hospitals in India: registration and token, waiting-area TV, online appointments, the doctor\'s prescription screen, OPD billing and day-end reports.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Why Healthray page
	if (is_page_template('temp-why-healthray-landing.php')) {
		$why_css_path = get_stylesheet_directory() . '/css/why-healthray.css';
		if (file_exists($why_css_path)) {
			echo '<style id="why-healthray-css-inline">' . file_get_contents($why_css_path) . '</style>' . "\n";
		}
	}

	// ABDM page
	if (is_page_template('temp-abdm-landing.php')) {
		$abdm_css_path = get_stylesheet_directory() . '/css/abdm-software.css';
		if (file_exists($abdm_css_path)) {
			echo '<style id="abdm-software-css-inline">' . file_get_contents($abdm_css_path) . '</style>' . "\n";
		}
	}

	// ABHA page
	if (is_page_template('temp-abha-landing.php')) {
		$abha_css_path = get_stylesheet_directory() . '/css/abha-software.css';
		if (file_exists($abha_css_path)) {
			echo '<style id="abha-software-css-inline">' . file_get_contents($abha_css_path) . '</style>' . "\n";
		}
	}

	// DHIS page
	if (is_page_template('temp-dhis-landing.php')) {
		$dhis_css_path = get_stylesheet_directory() . '/css/dhis-software.css';
		if (file_exists($dhis_css_path)) {
			echo '<style id="dhis-software-css-inline">' . file_get_contents($dhis_css_path) . '</style>' . "\n";
		}
	}

	// PM-JAY page
	if (is_page_template('temp-pmjay-landing.php')) {
		$pmjay_css_path = get_stylesheet_directory() . '/css/pmjay-software.css';
		if (file_exists($pmjay_css_path)) {
			echo '<style id="pmjay-software-css-inline">' . file_get_contents($pmjay_css_path) . '</style>' . "\n";
		}
	}

	// Our Story page
	if (is_page_template('temp-our-story-landing.php')) {
		$our_story_css_path = get_stylesheet_directory() . '/css/our-story-software.css';
		if (file_exists($our_story_css_path)) {
			echo '<style id="our-story-software-css-inline">' . file_get_contents($our_story_css_path) . '</style>' . "\n";
		}
	}

	// Hospital billing: shared module CSS (FAQ component); its own css/hospital-billing.css is enqueued
	if (is_page_template('temp-hospital-billing.php')) {
		hr_print_module_css();
	}

	// Patient Engagement page (product schema; CSS via common-landing)
	if (is_page_template('temp-patient-engagement-landing.php')) {
		$page_url = 'https://healthray.com/patient-engagement-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Patient Engagement Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Patient Engagement Software',
					'description' => 'Patient engagement software for Indian hospitals and clinics: a patient portal and mobile app for online appointments, reminders, teleconsultation, secure messaging, digital invoices and payments, and access to prescriptions, lab reports and bills, all linked to the same record staff use. ABDM compliant and ISO 27001 secure.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Inventory Management page (product schema; CSS via common-landing)
	if (is_page_template('temp-inventory-landing.php')) {
		$page_url = 'https://healthray.com/inventory-management-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Inventory Management Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Hospital Inventory Management Software',
					'description' => 'Hospital inventory management software for Indian hospitals, clinics and pharmacies: real-time stock tracking across pharmacy, wards and stores, demand forecasting, low-stock and expiry alerts, GST billing, purchase and order management and visual reports, on the same platform as the pharmacy and hospital management system.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Electronic Patient Records page (product schema; CSS via common-landing)
	if (is_page_template('temp-epr-landing.php')) {
		$page_url = 'https://healthray.com/electronic-patient-records/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Electronic Patient Records Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Electronic Patient Records Software',
					'description' => 'Cloud-ready electronic patient records (EPR) software for Indian hospitals and clinics: one digital record per patient with history, diagnoses, prescriptions, lab and radiology results, billing and discharge, interoperable over HL7/FHIR and ABDM, ISO 27001 secure with a full audit trail.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Medical College page (product schema; CSS via common-landing)
	if (is_page_template('temp-medical-college-landing.php')) {
		$page_url = 'https://healthray.com/medical-college-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Medical College Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Medical College Management Software',
					'description' => 'Medical college management software for Indian medical colleges: admissions and fees, student records and attendance, timetables and academics with e-books, hostel, faculty and counselling management, integrated with the teaching hospital that runs on Healthray. ISO 27001 secure.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Doctor Mobile App page (product schema; CSS via common-landing)
	if (is_page_template('temp-doctor-app-landing.php')) {
		$page_url = 'https://healthray.com/doctor-mobile-app/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Doctor App',
					'operatingSystem' => 'Android, iOS',
					'applicationCategory' => 'HealthApplication',
					'applicationSubCategory' => 'Doctor Mobile App',
					'description' => 'Healthray doctor mobile app for Indian doctors: patient records (EMR), e-prescriptions, appointments and the OPD queue, lab and radiology reports, teleconsultation and collections, in sync with the Healthray web app. ABDM compliant and ISO 27001 secure.',
					'url' => $page_url,
					'downloadUrl' => 'https://play.google.com/store/apps/details?id=com.healthray.doctor',
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free to download; free demo available',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Patient Mobile App page (product schema; CSS via common-landing)
	if (is_page_template('temp-patient-app-landing.php')) {
		$page_url = 'https://healthray.com/patient-mobile-app/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Patient App',
					'operatingSystem' => 'Android, iOS',
					'applicationCategory' => 'HealthApplication',
					'applicationSubCategory' => 'Patient Mobile App',
					'description' => 'Healthray patient mobile app: book appointments, get appointment and medicine reminders, view prescriptions, lab reports and bills, pay online, link an ABHA number and consult by video, audio or chat. ABDM compliant and ISO 27001 secure.',
					'url' => $page_url,
					'downloadUrl' => 'https://play.google.com/store/apps/details?id=com.healthray.patient',
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free to download; free demo available',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Medical Billing Software page (product schema; CSS via common-landing)
	if (is_page_template('temp-billing-software-landing.php')) {
		$page_url = 'https://healthray.com/medical-billing-software/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Medical Billing Software',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Medical Billing Software',
					'description' => 'Medical billing software for Indian hospitals and clinics: OPD, IPD, cashless TPA and package bills in one system, with lab, pharmacy and room charges added automatically, a revenue leakage report, rate lists per payer and ward, GST and tax reports, automatic doctor share, and collection and discount reports. ABDM compliant and ISO 27001 secure.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Free software pages: pathology lab (32906) and pharmacy (45963) share one stylesheet
	if (is_page_template(array('temp-free-pathology-landing.php', 'temp-free-pharmacy-landing.php'))) {
		$fpl_css_path = get_stylesheet_directory() . '/css/free-software.css';
		if (file_exists($fpl_css_path)) {
			echo '<style id="free-software-css-inline">' . file_get_contents($fpl_css_path) . '</style>' . "\n";
		}
	}

	// Doctor Appointment System page (page CSS + product schema)
	if (is_page_template('temp-doctor-appointment-landing.php')) {
		$appt_css_path = get_stylesheet_directory() . '/css/doctor-appointment.css';
		if (file_exists($appt_css_path)) {
			echo '<style id="doctor-appointment-css-inline">' . file_get_contents($appt_css_path) . '</style>' . "\n";
		}
		$page_url = 'https://healthray.com/doctor-appointment-system/';
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'SoftwareApplication',
					'@id' => $page_url . '#software',
					'name' => 'Healthray Doctor Appointment System',
					'operatingSystem' => 'Web, Android, iOS',
					'applicationCategory' => 'BusinessApplication',
					'applicationSubCategory' => 'Appointment Scheduling Software',
					'description' => 'Doctor appointment system for Indian hospitals and clinics: 24/7 online booking across every doctor, department and branch on one live calendar, a front-desk workflow hub with a live patient queue, multi-resource booking for rooms, OTs and equipment, automated WhatsApp, SMS and email reminders that cut no-shows, calendar sync with Google, Outlook and iCal, and role-based logins for doctors, staff and patients. Connected to patient records and billing, ABDM compliant and ISO 27001 secure.',
					'url' => $page_url,
					'publisher' => array('@id' => home_url('/') . '#organization'),
					'offers' => array(
						'@type' => 'Offer',
						'price' => '0',
						'priceCurrency' => 'INR',
						'description' => 'Free demo and free trial available',
					),
					'aggregateRating' => array(
						'@type' => 'AggregateRating',
						'ratingValue' => '4.8',
						'bestRating' => '5',
						'ratingCount' => '180',
					),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}

	// Modules hub CSS and ItemList
	if (hr_is_modules_hub()) {
		hr_print_module_css('modules-hub.css', 'modules-hub-css-inline');

		$page_url = get_permalink();
		$items = array();
		foreach (healthray_module_cards(get_queried_object_id()) as $n => $card) {
			$items[] = array('@type' => 'ListItem', 'position' => $n + 1, 'name' => $card['title'], 'url' => $card['url']);
		}
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph' => array(
				array(
					'@type' => 'CollectionPage',
					'@id' => $page_url . '#modules',
					'url' => $page_url,
					'name' => 'Healthray Modules for Hospitals and Clinics',
					'about' => array('@id' => home_url('/') . '#organization'),
					'mainEntity' => array('@type' => 'ItemList', 'itemListElement' => $items),
				),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
	}
}, 50);

// IPD FAQs
function healthray_ipd_faq_items()
{
	return array(
		array('q' => 'What is IPD management software?', 'a' => 'IPD means in-patient department: the patients who are admitted and stay in your hospital. IPD management software is one software that reception, nurses, doctors and the billing counter all use for each admitted patient. It keeps the bed, the daily notes, the charges, the deposit and the discharge papers in one place.',),
		array('q' => 'What is the difference between OPD and IPD software?', 'a' => 'OPD software is for patients who see the doctor and go home the same day: token, prescription and one bill. IPD software is for patients who are admitted: bed, nursing care, a bill that runs for many days, deposits, TPA and discharge. In Healthray both are parts of the same software, so an OPD patient is admitted without typing the details again.', 'more' => 'See the <a href="' . esc_url(get_permalink(82363)) . '">OPD software</a>.',),
		array('q' => 'What is the price?', 'a' => 'There is no one fixed price. It depends on how many beds you have, which departments you want and whether you want it on the internet (cloud) or on your own server. A 40-bed hospital pays less than a 300-bed hospital. Within 24 hours of the demo you get the price for your hospital in writing. Moving your old data and training your staff are included.',),
		array('q' => 'How long does it take to start?', 'a' => 'Even a 200-bed hospital usually starts in one to three weeks. Rainbow Hospital in Vapi, with 100 beds, started in 14 working days.',),
		array('q' => 'Will billing stop on the day we change over?', 'a' => 'No. You change one department at a time: OPD and registration first, then IPD billing, pharmacy and lab. If something goes wrong, it stays small and gets fixed before the next department starts.',),
		array('q' => 'Our nurses are not good with computers. Can they use it?', 'a' => 'Yes. Each team learns only its own screens, at your hospital. A nurse\'s work is mostly ticking: tick the dose that was given, fill the BP and sugar chart, copy the last reading when nothing has changed.',),
		array('q' => 'Does it handle TPA, cashless and Ayushman (PMJAY) patients?', 'a' => 'Yes. The TPA, insurance company and policy number are noted at admission. All cashless patients come in one list with claim number and bill status, and the bill prints in the cashless format. Ayushman (PMJAY) patients are billed in the same software.',),
		array('q' => 'Can we make package bills?', 'a' => 'Yes. Make your packages once, then give a package to the patient at admission or later. The package prints on the bill, and a report shows all package patients.',),
		array('q' => 'Who can give a discount or change a bill?', 'a' => 'Each staff member has their own login and sees only their own screens. Every discount comes in one report, and another report shows the billing work done by each staff member.',),
		array('q' => 'What if the internet stops?', 'a' => 'Connect a mobile hotspot and keep working. Your data stays safe. A hospital can also run Healthray on its own server inside the hospital.',),
		array('q' => 'Is our data safe? If we stop, do we get it back?', 'a' => 'Healthray is ISO 27001 certified for data security. Each staff member has their own login. Your hospital owns its data, and you can take your records out at any time.',),
		array('q' => 'Do we need to buy anything? Does it work with our lab and pharmacy?', 'a' => 'Nothing special. It runs on the computers you already have, in the internet browser. Healthray also has lab, pharmacy, OT and OPD parts, and they all join the same patient record.', 'more' => 'Together they make the full <a href="https://healthray.com/hospital-information-management-system/">hospital software</a>.',),
		array('q' => 'Is help available at night?', 'a' => 'Yes. Help is there 24 hours, all 7 days, on call, chat and screen share, in English, Hindi or Gujarati.',),
	);
}

// OPD FAQs
function healthray_opd_faq_items()
{
	return array(
		array('q' => 'What is the price of Healthray OPD software?', 'a' => 'It depends on how many doctors, counters and branches you have, and whether you also want lab, pharmacy or IPD. After the demo we send you the price in writing. Moving your old data and training your staff are free. WhatsApp and SMS messages are paid separately, bought in advance, for example 5,000 SMS for ₹1,500.',),
		array('q' => 'How long does it take to start?', 'a' => 'A clinic starts in a few days. Even a 200-bed hospital usually starts in one to three weeks. OPD and registration go live first, so the counter never stops.',),
		array('q' => 'My receptionist is not good with computers. Can they use it?', 'a' => 'Yes. If they can use WhatsApp, they can learn Healthray. Training is free, and each person learns only their own work: reception learns registration, token and appointments, the doctor learns the prescription screen, the billing person learns bills.',),
		array('q' => 'Will my doctors have to type?', 'a' => 'Very little. The doctor picks from their own templates, repeats the last prescription in one click and searches medicines by name. AI Scribe can write the notes from the consultation, and the doctor checks and saves. A consultation takes no longer than writing on paper.',),
		array('q' => 'Can you move our data from our current software?', 'a' => 'Yes, free. Tell us what you use today, a register, Excel or another software. Our team moves your patient data and trains your staff, so you can stop the old software.',),
		array('q' => 'What if the internet stops?', 'a' => 'Connect a mobile hotspot and keep working. Your data stays safe on the cloud. A hospital can also run Healthray on its own server inside the hospital.',),
		array('q' => 'Is our patients\' data safe? Who can see it?', 'a' => 'Healthray is ISO 27001 certified for data security, NABH certified, ABDM compliant and NHA approved. Each staff member has their own login and sees only their own screens. Every change in a patient\'s file is saved with the staff name and time.',),
		array('q' => 'If we stop using Healthray, do we get our data back?', 'a' => 'Yes. Your patient data is yours. Ask us and we give it to you.',),
		array('q' => 'What support do we get after we start?', 'a' => 'Call, chat and screen share, 24×7, in English, Hindi or Gujarati, from a team that knows OPD work. Doctors on our Reviews page say support picks up during OPD hours.',),
		array('q' => 'What do we need to buy? Does it work on mobile?', 'a' => 'Nothing special. It runs in the browser on any computer, tablet or mobile. For the waiting-area TV, any TV with internet. No server needed, unless a hospital wants one.',),
		array('q' => 'Can patients book an OPD appointment online?', 'a' => 'Yes. From your link on Google, Instagram, WhatsApp or your website. They get a reminder before the visit. Online bookings and walk-in patients come on the same list at reception.',),
		array('q' => 'Can the prescription be printed in Hindi or Gujarati?', 'a' => 'Yes. Medicine instructions print in Hindi, Gujarati, Marathi, Tamil, Telugu, Kannada, Malayalam, Bengali, Punjabi and Odia, and go to the patient\'s WhatsApp.',),
		array('q' => 'Does it make ABHA IDs?', 'a' => 'Yes. ABHA IDs are made or checked at registration, as part of the normal OPD work.',),
		array('q' => 'Does it connect to lab, pharmacy and IPD?', 'a' => 'Yes. The OPD is one part of Healthray\'s hospital software. A clinic can use the OPD part alone. A hospital adds IPD, lab, pharmacy and TPA in the same software when it needs them.', 'html' => 'Yes. The OPD is one part of Healthray\'s <a href="https://healthray.com/hospital-information-management-system/">hospital software</a>. A clinic can use the OPD part alone. A hospital adds IPD, lab, pharmacy and TPA in the same software when it needs them.',),
		array('q' => 'We have more than one branch. Will it work?', 'a' => 'Yes. All branches run in one software. Each doctor has their own login and templates, and the owner sees every branch\'s patients and collection in one report.',),
		array('q' => 'What happens in the demo?', 'a' => 'A short video call. We register a patient, give a token, show the waiting TV, write a prescription and make a bill, set up the way your OPD runs. No charge, no need to decide on the call.',),
	);
}

// Module pages (OPD 82363, IPD 82361, Modules hub, Hospital billing 82741): css/modules-common.css is printed once,
// then the page's own CSS file. Both inline in <head>, as before.
function hr_print_module_css($file = '', $id = '')
{
	static $common_done = false;
	$dir = get_stylesheet_directory() . '/css/';
	if (!$common_done && file_exists($dir . 'modules-common.css')) {
		echo '<style id="modules-common-css-inline">' . file_get_contents($dir . 'modules-common.css') . '</style>' . "\n";
		$common_done = true;
	}
	if ('' !== $file && file_exists($dir . $file)) {
		echo '<style id="' . esc_attr($id) . '">' . file_get_contents($dir . $file) . '</style>' . "\n";
	}
}

// Modules registry
function healthray_modules_registry()
{
	$up = 'https://healthray.com/wp-content/uploads/2026/11/';
	return array(
		array(
			'id' => 82363,
			'key' => 'opd',
			'eyebrow' => 'For your OPD patients',
			'title' => 'OPD Management Software',
			'summary' => 'Token, appointments, the doctor\'s prescription, billing and reports in one software. Less crowd at reception, old records in one click, and the day\'s collection on your WhatsApp at night.',
			'points' => array(
				'Patients get a token and see their turn on the TV',
				'Old reports and today\'s prescription on one screen',
				'Patients book online and get reminders on WhatsApp',
			),
			'image' => $up . 'token-tv.webp',
			'cutout' => true,
			'cta' => 'See OPD management software',
		),
		array(
			'id' => 82361,
			'key' => 'ipd',
			'eyebrow' => 'For your admitted patients (IPD)',
			'title' => 'IPD Management Software',
			'summary' => 'IPD means your admitted patients. This one software handles all their work, from giving the bed to the final bill: beds, nurse\'s notes, daily charges, deposits, TPA and discharge.',
			'points' => array(
				'See every free bed without calling the ward',
				'The bill is made every day, not on the last day',
				'Send the patient home without a long wait',
			),
			'image' => $up . 'beds-wash.webp',
			'cutout' => false,
			'cta' => 'See IPD management software',
		),
		array(
			'id' => 82741,
			'key' => 'billing',
			'eyebrow' => 'For your billing counter',
			'title' => 'Hospital Billing Software',
			'summary' => 'Make every bill of your hospital in one software: OPD bill, IPD bill and cashless TPA bill. Lab, pharmacy and room charges are added to the bill by themselves.',
			'points' => array(
				'Room rent is added every night at the ward\'s rate',
				'One report shows what was given but not billed',
				'The right rate for cash, TPA and company patients',
			),
			'image' => $up . 'bc-ipd.webp',
			'cutout' => false,
			'cta' => 'See hospital billing software',
		),
		array(
			'id' => 82798,
			'key' => 'tpa',
			'eyebrow' => 'For your TPA and insurance desk',
			'title' => 'TPA & Insurance Management Software',
			'summary' => 'Every cashless patient in one list: the TPA, the insurance company, the claim number and whether it is paid or still due. Each cashless bill is made at that TPA\'s own rate list.',
			'points' => array(
				'Every cashless patient in one list, paid or due',
				'Each TPA\'s bill made at its own rate list',
				'See what is pending and follow up before it ages',
			),
			'image' => $up . 's4-list.webp',
			'cutout' => false,
			'cta' => 'See TPA & insurance software',
		),
	);
}

// Modules hub cards
function healthray_module_cards($hub_id = 0)
{
	static $cache = array();
	$hub_id = (int) $hub_id;
	if (isset($cache[$hub_id])) {
		return $cache[$hub_id];
	}

	$cards = array();
	$seen = array($hub_id => true);

	foreach (healthray_modules_registry() as $module) {
		if ('publish' !== get_post_status($module['id'])) {
			continue;
		}
		$module['url'] = get_permalink($module['id']);
		$cards[] = $module;
		$seen[$module['id']] = true;
	}

	if ($hub_id) {
		$children = get_pages(array(
			'parent' => $hub_id,
			'post_status' => 'publish',
			'sort_column' => 'menu_order,post_title',
		));
		foreach ((array) $children as $child) {
			if (isset($seen[$child->ID])) {
				continue;
			}
			$summary = has_excerpt($child->ID) ? get_the_excerpt($child->ID) : (string) get_post_meta($child->ID, '_yoast_wpseo_metadesc', true);
			$title = get_the_title($child->ID);
			$cards[] = array(
				'id' => $child->ID,
				'key' => $child->post_name,
				'eyebrow' => '',
				'title' => $title,
				'summary' => wp_strip_all_tags($summary),
				'points' => array(),
				'image' => (string) get_the_post_thumbnail_url($child->ID, 'large'),
				'cutout' => false,
				'cta' => 'See ' . $title,
				'url' => get_permalink($child->ID),
			);
			$seen[$child->ID] = true;
		}
	}

	return $cache[$hub_id] = $cards;
}

// Modules FAQs
function healthray_modules_faq_items()
{
	return array(
		array('q' => 'What is a Healthray module?', 'a' => 'A module is one part of Healthray\'s hospital software, made for one kind of work, like the OPD, the wards (IPD) or the billing counter. All modules work on the same patient file, so a patient\'s visits, reports and bills stay together.',),
		array('q' => 'Can we start with just one module?', 'a' => 'Yes. A clinic can use the OPD part alone. A hospital adds IPD, lab, pharmacy and TPA in the same software when it needs them.',),
		array('q' => 'What is the price?', 'a' => 'There is no one fixed price. It depends on which modules you want, how many doctors or beds you have, and whether you want it on the internet (cloud) or on your own server. After the demo we send you the price in writing. Moving your old data and training your staff are included.',),
		array('q' => 'How long does it take to start?', 'a' => 'A clinic starts in a few days. Even a 200-bed hospital usually starts in one to three weeks. OPD and registration go live first, so the counter never stops.',),
	);
}

// Hospital billing FAQs - one list for the page accordion (temp-hospital-billing.php) and the FAQPage schema
function healthray_billing_faq_items()
{
	return array(
		array('q' => 'Does it work for TPA, cashless and Ayushman (PM-JAY) patients?', 'a' => 'Yes. The insurance company and policy number are noted at admission. All cashless patients come in one list with their claim status. Ayushman patients are billed in the same software. Healthray is integrated with NHCX, the government\'s online claims system, so claims are sent from the bill.',),
		array('q' => 'Does it make GST bills?', 'a' => 'Yes. You can add GST to the services that need it. The bill shows GST on each line, and the Item Wise Tax report gives the month\'s total for your accountant.',),
		array('q' => 'How much does hospital billing software cost in India?', 'a' => 'There is no fixed price. It depends on your number of beds, the departments you use, and whether you use it online or on your own computer (server). After the free demo, you get your price in writing within 24 hours.',),
		array('q' => 'Does it connect with Tally?', 'a' => 'Yes. Healthray connects with Tally. In the demo, ask us to show how your bills go into Tally.',),
		array('q' => 'Who can change or cancel a bill?', 'a' => 'Only the staff you allow. Each person has their own login with OTP and sees only the screens for their job. Every change is saved with the person\'s name and the time, and the Bill/Receipt Log report shows it.',),
		array('q' => 'Can bills print in our hospital\'s format?', 'a' => 'Yes. The IPD bill has 13 print formats, such as the cashless bill, summary bill, package detail and date-wise bill. The bill can also be sent on WhatsApp or email.',),
		array('q' => 'Is there a free download of hospital billing software?', 'a' => 'You do not need to download anything. Healthray opens in Chrome or any internet browser on the computers you already have. The demo is free.',),
		array('q' => 'If we stop using Healthray, do we get our data?', 'a' => 'Yes. We give you all your data within 30 days. We give this promise in writing, as per India\'s data law (DPDP Act, 2023). Your data is kept in India, or on your own computer inside the hospital.',),
	);
}

// Support FAQs - FAQPage schema for temp-support.php (same questions as the page accordion)
function healthray_support_faq_items()
{
	return array(
		array('q' => 'How will I know about a new update?', 'a' => 'We tell you by message or with a direct call.'),
		array('q' => 'Will you call us after the software starts?', 'a' => 'Yes. After the software is set up, our team calls you to ask if everything is working well.'),
		array('q' => 'Where can my staff find the help guide?', 'a' => 'Inside your Healthray software, on the home screen.'),
		array('q' => "How do you keep our patients' data safe?", 'a' => 'Read how on our Security page: https://healthray.com/security/'),
		array('q' => 'How do you set up the software at our hospital?', 'a' => 'See each step on our page about setting up Healthray: https://healthray.com/implementation/'),
	);
}

// Customers FAQs - FAQPage schema for page 83103 /customers/ (temp-customers.php, same questions as the page accordion)
function healthray_customers_faq_items()
{
	return array(
		array('q' => 'Do customers still get help after they pay?', 'a' => 'Yes. Customers can call, WhatsApp, chat or email our help team, day or night. Help, training and new options in the software have no extra charge.'),
		array('q' => 'Was it hard for the staff in the first weeks?', 'a' => 'For some staff, yes. Dr. Gunjan Desai of Lilavati Clinic & Wellness says some of the staff needed training two times, and our team stayed with them until they learned it.'),
		array('q' => 'What did these customers use before Healthray?', 'a' => 'Some used paper. Some used other software. Shraddha Aarogya Mandir Hospital and Rainbow Super Speciality Hospital kept patient files on paper. At Universal Hospital and Vibrant Multi-Speciality Hospital, each department had its own software. Budha Baba Multispeciality Hospital used paper files and different software together.'),
		array('q' => 'Were their old patient records added to Healthray?', 'a' => 'Yes. At Lilavati Clinic & Wellness, 10,400 old patient records were added to Healthray. At Vibrant Multi-Speciality Hospital and Budha Baba Multispeciality Hospital, the old records were added in 1 day.'),
		array('q' => 'How can I check that these customers are real?', 'a' => "Each customer story on our website has that customer's own website address. You can open it and check the hospital yourself."),
	);
}

// Implementation FAQs - FAQPage schema for temp-implementation.php (same questions as the page accordion)
function healthray_implementation_faq_items()
{
	return array(
		array('q' => 'What if there is no internet?', 'a' => 'Use the internet from your mobile phone and keep working. Nothing you type is lost.'),
		array('q' => 'How many days will it take to start?', 'a' => 'It depends on the size of your hospital, what you need, and how many old records you have.'),
		array('q' => 'Can a clinic or a lab start in one day?', 'a' => 'Yes, in one day.'),
		array('q' => 'Do we pay for updates?', 'a' => 'No, updates are free.'),
		array('q' => 'If we stop using Healthray, do we get our records back?', 'a' => 'Yes. We give you your records.'),
		array('q' => 'Will it work with our lab machines?', 'a' => 'See the full list: https://healthray.com/integrations/'),
		array('q' => "Are our patients' records safe?", 'a' => 'See how we keep them safe: https://healthray.com/security/'),
	);
}

// Security FAQs - one list for the page accordion (temp-security.php) and the FAQPage schema
function healthray_security_faq_items()
{
	return array(
		array('q' => 'Online or on our own server: which one is safer?', 'a' => 'Both can be safe. What matters is backups, updates and who can log in. Online, our team does this work. On your own server, your IT person does it.',),
		array('q' => 'Can doctors use Healthray on their phone or at home?', 'a' => 'Yes, on the Healthray app or on any computer, always with their own login.',),
		array('q' => 'Do WhatsApp and SMS messages share patient details?', 'a' => 'Only what you choose to send, like a bill or a report, and only to that patient\'s own number.',),
		array('q' => 'What happens to our data if Healthray closes one day?', 'a' => 'Your data stays yours. We would give all of it back to you, the same way we do when a hospital leaves us.',),
		array('q' => 'Has Healthray ever had a data leak?', 'a' => 'No. Healthray has never had a data leak.',),
		array('q' => 'Does Healthray follow HIPAA?', 'a' => 'HIPAA is an American law, for hospitals in America. In India the law is the DPDP Act, and we follow it.',),
		array('q' => 'Who do I tell if I see a security problem?', 'a' => 'Call or WhatsApp our support team, day and night, or email support@healthray.com.',),
	);
}

// ABDM FAQs - one list for the page accordion (temp-abdm-landing.php) and the FAQPage schema
function healthray_abdm_faq_items()
{
	// 'lead' is printed in bold at the start of the answer on the page; 'a' is the full answer (also used for the FAQPage schema).
	return array(
		array('q' => 'What if a patient says no to ABHA?', 'lead' => "It is the patient's choice.", 'a' => "It is the patient's choice. The government says no patient can be forced to join ABDM. In Healthray you register and treat the patient as before, without an ABHA number.",),
		array('q' => "Who can see my patients' records?", 'lead' => 'Only a doctor or hospital that the patient allows.', 'a' => 'Only a doctor or hospital that the patient allows. The patient gives the permission, and can choose which records to share.',),
		array('q' => 'Where are the records kept? Does the government get a copy?', 'lead' => "They stay in your hospital's software.", 'a' => "They stay in your hospital's software. The government says that ABDM does not keep any medical records, and cannot see them.",),
		array('q' => "What if the patient's phone is not linked to Aadhaar?", 'a' => 'Healthray has three ways to find or create the ABHA number: with Aadhaar, with the mobile number, or with the ABHA number itself. If none works at the desk, you register the patient without it.',),
		array('q' => 'What is ABDM, and when did it start?', 'a' => "ABDM is the Ayushman Bharat Digital Mission. It is the Government of India's programme that lets a patient's health records go from one hospital to another, with the patient's permission. It started on 27 September 2021.",),
	);
}

// ABHA FAQs - one list for the page accordion (temp-abha-landing.php) and the FAQPage schema
function healthray_abha_faq_items()
{
	return array(
		array('q' => 'What is the Ayushman Bharat Health Account (ABHA)?', 'a' => 'ABHA is a free health ID from the Government of India, part of the Ayushman Bharat Digital Mission (ABDM). It has a 14-digit ABHA number and an ABHA address such as name@abdm, and it links the records that hospitals, clinics and labs create for you, so you can see them and share them with consent.',),
		array('q' => 'How do I create an ABHA card online?', 'a' => 'Enter your Aadhaar number in the form on this page, verify the OTP sent to your Aadhaar-linked mobile, confirm the mobile number for ABHA messages, choose your ABHA address and download the card. You can also create it on abha.abdm.gov.in or in the ABHA app.',),
		array('q' => 'Which documents are needed for ABHA registration?', 'a' => "Your Aadhaar number and the mobile phone linked to it, for the OTP. If you don't have Aadhaar, the official portal also accepts a driving licence. You don't need a PAN card, bank account, income certificate or caste certificate.",),
		array('q' => 'Is the ABHA card free?', 'a' => 'Yes. Creating an ABHA costs nothing, whether you create it on this page, on the government portal or in the ABHA app.',),
		array('q' => 'What is the difference between an ABHA number and an ABHA address?', 'a' => 'The ABHA number is a 14-digit number that identifies you and is printed on your ABHA card. The ABHA address is a username you choose, such as name@abdm, that you use to sign in to health apps and share records.',),
		array('q' => 'Is the ABHA card the same as the Ayushman card?', 'a' => 'No. ABHA is a health ID that links your records, and any resident of India can create one. The Ayushman card is for PM-JAY, the government health cover of up to ₹5 lakh per family per year, which only eligible families and citizens aged 70 or above get. An ABHA alone does not give you PM-JAY cover.',),
		array('q' => 'Is my health data safe with ABHA?', 'a' => 'ABDM does not keep your records in one central database. They stay with the hospitals and labs that created them, and they reach another provider only when you approve the request. You choose which records to share and for how long, and you can withdraw consent at any time.',),
		array('q' => 'Is ABHA mandatory?', 'a' => 'No. ABHA is voluntary. You can deactivate or delete your ABHA later if you no longer want it.',),
		array('q' => 'I already have an ABHA. How do I find it?', 'a' => 'Choose Mobile Number in the form on this page and verify the OTP: the ABHA addresses linked to your mobile number are listed. You can also sign in on abha.abdm.gov.in to download your card again.',),
		array('q' => 'Can a hospital create an ABHA for its patients?', 'a' => "Yes. Hospitals and clinics connected to ABDM can create or verify a patient's ABHA at registration. Healthray does this inside its OPD and IPD software, so the front desk does not need a separate portal.",),
	);
}

// DHIS FAQs - one list for the page accordion (temp-dhis-landing.php) and the FAQPage schema.
// Rates: NHA DHIS Corrigendum 7 (9 April 2026), April-September 2026.
function healthray_dhis_faq_items()
{
	return array(
		array('q' => 'What is the Digital Health Incentive Scheme (DHIS)?', 'a' => "DHIS is a National Health Authority scheme under the Ayushman Bharat Digital Mission. Since 1 January 2023 it has paid health facilities and digital solution companies a fixed amount for each eligible digital health transaction, such as a record linked to a patient's ABHA, above a threshold of 100 a month.",),
		array('q' => 'Who is eligible for DHIS?', 'a' => 'Public and private health facilities registered on the Health Facility Registry, including hospitals, clinics, nursing homes, labs, diagnostic centres and pharmacies, of any size. Digital solution companies can also claim for transactions done in their software, if at least 10 of their facilities link records in a month.',),
		array('q' => 'How much incentive does a hospital get under DHIS?', 'a' => "For April to September 2026, NHA's Corrigendum 7 pays a health facility ₹10 for each discharge summary or diagnostic report and ₹5 for each other record, such as a prescription, linked to a KYC-verified ABHA, above the first 100 eligible transactions in the month. Digital solution companies get half these amounts.",),
		array('q' => 'What is the minimum number of transactions for DHIS?', 'a' => '100 eligible transactions a month. At 100 or fewer, neither the facility nor its software company is paid. Above that, the value of the first 100 is deducted from the total, starting with the lowest-paying records.',),
		array('q' => 'What counts as an eligible DHIS transaction?', 'a' => 'Mainly a health record linked to a KYC-verified ABHA address, counted at most once a day and five times a month for the same ABHA. Records shared after a consent request, and PM-JAY claims filed through NHCX, have their own rates. Scan & Share and health-locker transactions earn no record-linking incentive.',),
		array('q' => 'How do I register my hospital for DHIS?', 'a' => "Register the facility on the Health Facility Registry, then register for DHIS from the facility's HFR account with the bank account details for payment. Use software that links records to patients' ABHA, such as Healthray, and submit a claim each month.",),
		array('q' => 'Do software companies get DHIS incentives?', 'a' => 'Yes. For facilities using its software, a digital solution company earns ₹5 per discharge summary or diagnostic report and ₹2.50 per other record above the threshold, and ₹10 for each PM-JAY claim raised through NHCX in its software.',),
		array('q' => 'Has DHIS been extended?', 'a' => 'Yes. NHA has extended and revised the scheme several times since it started in January 2023. The latest published revision, Corrigendum 7 of 9 April 2026, covers transactions from April to September 2026. Check abdm.gov.in/dhis for the rules for later months.',),
		array('q' => 'How does Healthray help hospitals earn DHIS incentives?', 'a' => "Healthray is NHA approved and ABDM compliant. It creates and verifies ABHA at registration and links prescriptions, lab reports and discharge summaries to the patient's ABHA inside the normal OPD and IPD workflow. Those are the records DHIS pays for.",),
	);
}

// PM-JAY FAQs - one list for the page accordion (temp-pmjay-landing.php) and the FAQPage schema
function healthray_pmjay_faq_items()
{
	return array(
		array('q' => 'What is PMJAY?', 'a' => "PMJAY, or Ayushman Bharat Pradhan Mantri Jan Arogya Yojana, is the Government of India's health assurance scheme. It gives eligible families cashless hospital treatment of up to ₹5 lakh per family per year at government and empanelled private hospitals. It was launched on 23 September 2018 and is run by the National Health Authority.",),
		array('q' => 'Who is eligible for PMJAY?', 'a' => 'Families identified through the rural deprivation and urban occupation criteria of SECC 2011, families active under the earlier RSBY scheme and families added by their state. Every citizen aged 70 or above is also eligible, whatever their income.',),
		array('q' => 'How can I check if my name is in the PMJAY list?', 'a' => "Check on beneficiary.nha.gov.in or in the Ayushman app, ask at an empanelled hospital's Ayushman Bharat help desk, or call the PM-JAY helpline on 14555.",),
		array('q' => 'How do I get an Ayushman card?', 'a' => 'Once your eligibility is confirmed, complete eKYC with your Aadhaar on beneficiary.nha.gov.in or in the Ayushman app and download the card. Arogya Mitras at empanelled hospitals and Common Service Centres can also make it for you.',),
		array('q' => 'How much cover does PMJAY give?', 'a' => 'Up to ₹5 lakh per family per year, for secondary and tertiary hospital care. Any member of the family can use it, and there is no limit on family size or age.',),
		array('q' => 'Are pre-existing diseases covered under PMJAY?', 'a' => 'Yes. Pre-existing illnesses are covered from the first day.',),
		array('q' => 'Are senior citizens aged 70 and above covered under PMJAY?', 'a' => 'Yes. Since October 2024, every citizen aged 70 or above can get cover of up to ₹5 lakh a year through the Ayushman Vay Vandana card, whatever their income. Those whose families are already covered get a separate top-up of up to ₹5 lakh a year for themselves.',),
		array('q' => 'Can I use PMJAY in another state or at a private hospital?', 'a' => 'Yes. Covered treatment is cashless at any empanelled hospital in India, government or private, including hospitals in other states.',),
		array('q' => 'Is the Ayushman card the same as the ABHA card?', 'a' => 'No. The Ayushman card shows that you are covered under PM-JAY. The ABHA card is a free health ID that any resident can create to link their medical records. An ABHA does not give you PM-JAY cover.',),
		array('q' => 'How do hospitals send PM-JAY claims through NHCX?', 'a' => 'NHCX (National Health Claims Exchange) is the ABDM system for sending health claims online. Hospitals send PM-JAY claims through NHCX from their hospital software. Healthray is integrated with NHCX, so an empanelled hospital sends the claim from the patient\'s bill.',),
	);
}

// Awards & Certifications FAQs - page accordion (temp-awards-landing.php) and FAQPage schema
function healthray_awards_faq_items()
{
	return array(
		array('q' => 'Is Healthray ABDM compliant?', 'a' => "Yes. Healthray is NHA approved and ABDM compliant. ABHA creation and verification, and linking records to the patient's ABHA, happen inside the normal OPD and IPD workflow, with no separate portal.",),
		array('q' => 'Is Healthray NABH certified?', 'a' => 'Yes. Healthray is NABH-certified healthcare software, listed on the official portal of the National Accreditation Board for Hospitals & Healthcare Providers. For hospitals pursuing or maintaining NABH accreditation, it generates the documentation assessors look for as part of daily work.',),
		array('q' => 'What security certifications does Healthray hold?', 'a' => 'Healthray is ISO 27001 certified for information security, follows India’s DPDP Act and is HIPAA-aligned. Its application is security-audited by a CERT-In empanelled auditor, and it enforces role-based access control, encryption in transit and at rest, and complete audit logs.',),
		array('q' => 'Which health data standards does Healthray support?', 'a' => 'Healthray uses HL7 and FHIR for interoperability and SNOMED CT and ICD-10/11 for clinical terminology and coding, so records can be exchanged with laboratories, insurers and other ABDM-connected providers.',),
		array('q' => 'Is Healthray approved by the National Health Authority?', 'a' => 'Yes. Healthray is NHA approved under the Ayushman Bharat Digital Mission, so hospitals can create ABHA numbers and link health records through the ABDM ecosystem.',),
		array('q' => 'How is Healthray rated by its users?', 'a' => 'Healthray is rated 4.8 out of 5 on Capterra and SoftwareSuggest and is used by 2,500+ hospitals, clinics, laboratories and pharmacies across India.',),
	);
}

// Contact FAQs - page accordion (temp-contact.php) and FAQPage schema (approved 10 Dec 2026).
function healthray_contact_faq_items()
{
	return array(
		array('q' => 'Why is the price not on the website?', 'a' => 'The price depends on two things: what you use, like OPD, IPD, billing, lab or pharmacy, and how many beds or doctors you have. A one-doctor clinic and a 300-bed hospital need very different software, so one price on the website would be wrong for most people.',),
		array('q' => 'Is Healthray only for big hospitals?', 'a' => 'No. One-doctor clinics, labs, scan centres, pharmacies and big hospitals all use it. A small clinic can start with only OPD and billing, and add more later.',),
		array('q' => 'We use other software now. Can you bring our old records into Healthray?', 'a' => 'Yes. Our team adds your patient list, bills and reports from your old software into Healthray, so you do not lose your old records.',),
		array('q' => 'Who will install it and give training to my staff?', 'a' => 'Our team installs it and gives training to your doctors, front desk, nurses and billing staff. Training can be at your hospital or on a video call.',),
		array('q' => 'Does it need internet? Can doctors use it on a phone?', 'a' => 'It works online, so you need internet. Doctors can also use it on a phone or tablet.',),
		array('q' => 'Can the demo be in Hindi or Gujarati?', 'a' => 'Yes. When we call, tell us which language your team understands best.',),
	);
}

// Why Healthray FAQs - page accordion (temp-why-healthray-landing.php) and FAQPage schema
function healthray_why_faq_items()
{
	return array(
		array('q' => 'How many days does it take to start using Healthray?', 'a' => 'Hospitals of 100 to 300+ beds started in 11 to 18 working days. Clinics and labs can start in one day.',),
		array('q' => 'What do we need to use Healthray?', 'a' => 'A computer or laptop with internet, and a browser like Google Chrome.',),
		array('q' => 'Can we keep Healthray on our own server at the hospital?', 'a' => 'Yes. Healthray can run on the cloud (internet) or on a server at your hospital. Your own server costs a lot more.',),
		array('q' => 'Do you work with hospitals outside Gujarat?', 'a' => 'Yes. Healthray is used across India, for example by hospitals in Madhya Pradesh and Puducherry.',),
		array('q' => 'How old is the Healthray company?', 'a' => 'Since 2019. Healthray started in Surat, Gujarat.',),
		array('q' => 'Can we talk to a hospital that uses Healthray?', 'a' => 'Yes. Ask us, and we connect you with a hospital named on this page.',),
		array('q' => 'Do we have to sign for a fixed number of years?', 'a' => 'No. There is no fixed time you must stay with Healthray.',),
	);
}

// Telehealth FAQs - page accordion (temp-telehealth-landing.php) and FAQPage schema
function healthray_telehealth_faq_items()
{
	return array(
		array('q' => 'What are telehealth services?', 'a' => 'Telehealth, also called telemedicine, is the delivery of healthcare remotely using technology: a doctor consults a patient by video, audio or chat instead of in person. On Healthray, teleconsultation runs on the same system as your OPD and IPD.',),
		array('q' => 'Is teleconsultation legal in India?', 'a' => "Yes. India's Telemedicine Practice Guidelines, approved in 2020, let a registered medical practitioner consult patients remotely by video, audio or text and issue an e-prescription, within the conditions the guidelines set.",),
		array('q' => 'How does a patient join a teleconsultation?', 'a' => 'The patient books a slot, then joins from the patient portal or a link and connects with the doctor by video, audio or chat at the scheduled time.',),
		array('q' => 'Can a doctor prescribe during a teleconsultation?', 'a' => "Yes. The doctor writes an e-prescription during the consultation, following the Telemedicine Practice Guidelines, and it is saved to the patient's record like any other visit.",),
		array('q' => 'Is patient data secure during a telehealth visit?', 'a' => "Consultations and records are encrypted and access-controlled, data handling follows India's DPDP Act, and records link to the patient's ABHA and are shared only with the patient's consent.",),
		array('q' => 'Does telehealth work with the rest of Healthray?', 'a' => 'Yes. A teleconsultation uses the same patient record, e-prescriptions, billing and reports as an in-person visit, so nothing is entered twice.',),
		array('q' => 'What does a clinic or hospital need to start?', 'a' => 'An internet connection and the Healthray platform. Our team sets up teleconsultation inside your existing workflow and trains your staff.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo and we will show teleconsultation on your own workflow. No credit card is required.',),
	);
}

// Patient Flow FAQs - page accordion (temp-patient-flow-landing.php) and FAQPage schema
function healthray_patient_flow_faq_items()
{
	return array(
		array('q' => 'What is patient flow management?', 'a' => 'Patient flow management is how a hospital moves patients through each stage of a visit - booking, registration, queueing, consultation, treatment, billing and follow-up - with as little waiting and as few bottlenecks as possible. Healthray coordinates every stage on one system.',),
		array('q' => 'How does Healthray reduce patient waiting time?', 'a' => 'Online booking and reminders cut no-shows, token and queue management with a waiting-area display keeps the OPD moving, and real-time dashboards show where patients are waiting so staff can act.',),
		array('q' => 'Does it cover the whole journey, before, during and after the visit?', 'a' => 'Yes. Pre-visit (booking, reminders, insurance check), the visit (registration, queue, consultation, prescriptions, beds) and post-visit (follow-up, claims, feedback and monitoring) all run on the same platform.',),
		array('q' => 'Does it send appointment reminders?', 'a' => 'Yes. Patients get reminders before their appointment, and a new slot automatically if a doctor is unavailable, which reduces missed and wasted appointments.',),
		array('q' => 'Can patients pay and claim insurance digitally?', 'a' => 'Yes. Healthray supports digital payments and TPA and insurance claims, including PM-JAY and government scheme workflows, so billing and reimbursement are faster.',),
		array('q' => 'Does it manage beds and wards?', 'a' => 'Yes. Bed and ward management shows availability and assignments in real time, so admitted patients are placed faster.',),
		array('q' => 'Does it include teleconsultation?', 'a' => 'Yes. Teleconsultation is part of the platform and uses the same patient record as an in-person visit.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo on your own workflow, with no credit card required.',),
	);
}

// Patient Engagement FAQs - page accordion (temp-patient-engagement-landing.php) and FAQPage schema
function healthray_patient_engagement_faq_items()
{
	return array(
		array('q' => 'What is patient engagement software?', 'a' => 'Patient engagement software gives patients a portal and mobile app to take part in their own care: book appointments, get reminders, consult a doctor online, pay bills and read their prescriptions, lab reports and records. It runs on the same record your staff use.',),
		array('q' => 'What can patients do with Healthray\'s patient engagement software?', 'a' => 'Book and reschedule appointments, get appointment and medicine reminders, consult doctors by video, audio or chat, message the care team, pay bills online, and view their prescriptions, lab reports and past visits.',),
		array('q' => 'Is patient data secure?', 'a' => 'Yes. Healthray is ISO 27001 certified for information security and ABDM compliant. Each user has their own login, and every change to a record is saved with the user and the time.',),
		array('q' => 'Can patients book appointments online?', 'a' => 'Yes. Patients book and reschedule from your website, Google or WhatsApp. If a doctor cancels, the next free slot is offered and the patient is notified at once.',),
		array('q' => 'Does it support teleconsultation?', 'a' => 'Yes. Patients consult doctors by video, audio or chat, linked to the same patient record as an in-person visit, so nothing is entered twice.',),
		array('q' => 'Can patients see their prescriptions, reports and bills?', 'a' => 'Yes. Prescriptions, lab reports, past visits and invoices sit in one place on the patient\'s phone, so they can follow their own health and their medical spend.',),
		array('q' => 'Which languages does it support?', 'a' => 'Support is available in English, Hindi and Gujarati, and prescriptions can be printed in several Indian languages for the patient.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo on your own workflow, with no credit card required. Data migration and staff training are included.',),
	);
}

// Medical IoT FAQs - page accordion (temp-medical-iot-landing.php) and FAQPage schema
function healthray_medical_iot_faq_items()
{
	return array(
		array('q' => 'What is medical IoT (IoMT)?', 'a' => 'The Internet of Medical Things is the idea of connecting the devices and systems a hospital uses so their data flows into one place, instead of sitting in separate machines and registers, ready for monitoring, analytics and quicker decisions.',),
		array('q' => 'What does Healthray\'s medical IoT solution do?', 'a' => 'It holds the single patient record, exchanges data over open standards like HL7 and FHIR, supports remote monitoring through the patient app, and turns the data into charts and alerts on one dashboard.',),
		array('q' => 'How does connected data help patient care?', 'a' => 'When readings and records come together in one place, staff can spot problems earlier and make quicker, better-informed decisions, with less manual data entry.',),
		array('q' => 'Does it support remote patient monitoring?', 'a' => 'Yes. Patients share readings and consult from home through the patient app and teleconsultation, so your team can keep an eye on them between visits.',),
		array('q' => 'Can it work with our existing systems and devices?', 'a' => 'Healthray exchanges data over the HL7 and FHIR standards rather than locking it in. Which specific systems and devices can be connected is scoped during the demo.',),
		array('q' => 'Is the data secure?', 'a' => 'Yes. Healthray is ISO 27001 certified and ABDM compliant, with a separate login for every user, so connected data stays private and traceable.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo on your own workflow, with no credit card required.',),
	);
}

// Inventory FAQs - page accordion (temp-inventory-landing.php) and FAQPage schema
function healthray_inventory_faq_items()
{
	return array(
		array('q' => 'What is hospital inventory management software?', 'a' => 'It keeps track of everything a hospital buys and uses - medicines, consumables and equipment - across the pharmacy, wards and central store, recording what came in, what went out and what is left, all in one system.',),
		array('q' => 'What does Healthray\'s inventory software track?', 'a' => 'Medicines, consumables and assets across the pharmacy, wards and stores, with quantities, locations, batches and expiry dates, plus purchase and supplier history.',),
		array('q' => 'Does it handle GST billing?', 'a' => 'Yes. You can raise GST-ready invoices and purchase records, add a digital signature and export to PDF from the same screen.',),
		array('q' => 'Does it alert on low stock and expiry?', 'a' => 'Yes. Automatic alerts warn you before an item runs out or reaches its expiry date, so you reorder in time and throw away less.',),
		array('q' => 'Does it forecast demand?', 'a' => 'Yes. Healthray predicts how much of each item you will need from past usage, so you order the right quantity instead of overstocking or running out.',),
		array('q' => 'Is it cloud-based and secure?', 'a' => 'Yes. It runs in the browser on the cloud and is ISO 27001 certified for information security, with a separate login for every user.',),
		array('q' => 'Does it connect with the pharmacy and the hospital system?', 'a' => 'Yes. Inventory shares the same platform as the pharmacy and the hospital management system, so a medicine dispensed to a patient updates stock at once.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo on your own item list, with no credit card required. Data migration and staff training are included.',),
	);
}

// Electronic Patient Records FAQs - page accordion (temp-epr-landing.php) and FAQPage schema
function healthray_epr_faq_items()
{
	return array(
		array('q' => 'What is electronic patient records software?', 'a' => 'It creates and manages the digital version of a patient\'s chart - their details, history, diagnoses, prescriptions, lab and radiology results, bills and discharge papers - in one place, and controls who can see it.',),
		array('q' => 'How is EPR different from EMR and EHR?', 'a' => 'The electronic patient record is the digital chart itself. The EMR manages those records within one hospital or clinic, and the EHR shares them across a network. On Healthray all three use the same record.',),
		array('q' => 'What is in an electronic patient record?', 'a' => 'Demographics, visit history, diagnoses, prescriptions, lab and radiology results, bills and discharge papers, all filed under one patient and visible to the right staff.',),
		array('q' => 'Is the data secure?', 'a' => 'Yes. Healthray is ISO 27001 certified and ABDM compliant, with a login per user and a full audit trail, so records cannot be lost or read by the wrong person.',),
		array('q' => 'Can records be shared between departments and hospitals?', 'a' => 'Yes. Records are exchanged across departments and hospitals over the HL7 and FHIR standards and ABDM, so care is not held up by missing history.',),
		array('q' => 'Does it work for both hospitals and clinics?', 'a' => 'Yes. The same electronic patient records software suits a single clinic and a multi-department hospital, and grows with you.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo on your own workflow, with no credit card required. Data migration and staff training are included.',),
	);
}

// Medical College FAQs - page accordion (temp-medical-college-landing.php) and FAQPage schema
function healthray_medical_college_faq_items()
{
	return array(
		array('q' => 'What is medical college software?', 'a' => 'It runs the administration of a medical college - admissions and fees, student records and attendance, timetables and academics, hostel, faculty and counselling - in one system instead of scattered registers and spreadsheets.',),
		array('q' => 'What does Healthray\'s medical college software manage?', 'a' => 'Admissions and fees, student records and attendance, timetables, e-books and academics, hostel occupancy and finances, faculty duties and workload, and counselling, with an analytics dashboard over all of it.',),
		array('q' => 'How does it integrate with the teaching hospital?', 'a' => 'The same platform that manages students also runs the teaching hospital, so students train on real cases, faculty track clinical rotations, and academic and clinical records stay in one place.',),
		array('q' => 'Does it handle admissions and online fees?', 'a' => 'Yes. You can build admission forms and fee receipts, accept fees online and send reminders for what is due.',),
		array('q' => 'Does it manage hostel and faculty?', 'a' => 'Yes. It tracks occupied and vacant rooms, room item lists, documents and hostel finances, and keeps a record and ledger for every professor and trainer with their duties and workload.',),
		array('q' => 'Does it track attendance and clinical rotations?', 'a' => 'Yes. It records student and faculty attendance, builds timetables with AI help, and tracks each student\'s clinical rotation in the teaching hospital.',),
		array('q' => 'Is college data secure?', 'a' => 'Yes. Healthray is ISO 27001 certified for information security, and each user has their own login, so college and student data stays protected.',),
		array('q' => 'Is there a free demo?', 'a' => 'Yes. Book a free 30-minute demo on your own setup, with no credit card required. Data migration and staff training are included.',),
	);
}

// Medical college solution page FAQs (/solutions/medical-college/, temp-medical-college.php): page accordion and FAQPage schema
function healthray_mc_solution_faq_items()
{
	return array(
		array('q' => 'Our hospital software does not work with ABDM. What should we do?', 'a' => 'NMC asks you to check with your software company first. If the company has a version that works with ABDM, it should switch it on and give you a Bridge ID (the code that links the software to your hospital\'s HFR ID). If it does not, NMC asks you to move to software from the ABDM partner list on abdm.gov.in. Healthray is on that list, and we link it to your HFR ID for you.',),
		array('q' => 'Does Healthray also run the college office?', 'a' => 'Yes. Admissions and fees, attendance and timetables, hostel, faculty and counselling work in the same software as your hospital, so college records and patient records are in one place.',),
		array('q' => 'Can our lab machines and X-ray and CT system (PACS) connect?', 'a' => 'Yes. Your lab machines and your X-ray and CT image system (PACS) connect to Healthray, so results reach the patient\'s file without typing.',),
		array('q' => 'Are Ayushman (PM-JAY) and TPA patients billed in the same software?', 'a' => 'Yes. Ayushman, TPA and insurance patients are billed in the same software. Claims go through NHCX, the government\'s online claims system, and each scheme or TPA has its own rate list.',),
		array('q' => 'Does it connect with Tally?', 'a' => 'Yes. Bills go into Tally, so your accounts team does not type them again.',),
		array('q' => 'Do we get our data back if we leave?', 'a' => 'Yes. Your college owns its data and can download all of it any time. If you leave, all your data is given back within 30 days. This is written in the data agreement we sign.',),
		array('q' => 'What is medical college software?', 'a' => 'It is software that runs the teaching hospital of a medical college: registration with ABHA, OPD, wards, lab, pharmacy and billing, and the numbers NMC checks. Some, like Healthray, also run the college office, such as admissions and fees.',),
	);
}

// Doctor App FAQs - page accordion (temp-doctor-app-landing.php) and FAQPage schema
function healthray_doctor_app_faq_items()
{
	return array(
		array('q' => 'What is the Healthray doctor mobile app?', 'a' => 'The Healthray doctor mobile app is the doctor\'s view of Healthray on a phone. It carries patient records, e-prescriptions, appointments, the OPD queue, lab and radiology reports, teleconsultation and your collections and doctor share into one app.',),
		array('q' => 'Is the Healthray doctor mobile app free to download?', 'a' => 'Yes. The app is free to download on Android and iOS, and you sign in with your Healthray account. Book a free demo and our team will set you up.',),
		array('q' => 'Which devices does the doctor mobile app support?', 'a' => 'The app works on Android phones from Google Play and on iPhones from the App Store, and it stays in sync with the web version you use at the hospital.',),
		array('q' => 'Can I write e-prescriptions from the doctor mobile app?', 'a' => 'Yes. You can write and share e-prescriptions from your phone, and each one saves to the same patient record your front desk and pharmacy use.',),
		array('q' => 'Is patient data on the doctor mobile app secure?', 'a' => 'Yes. Healthray is ISO 27001 certified, follows India’s DPDP Act and is HIPAA-aligned, and it is ABDM compliant and NHA approved, so patient data is protected to recognised standards.',),
		array('q' => 'Does the doctor mobile app work with my existing Healthray system?', 'a' => 'Yes. The app shows the same records as your Healthray EMR and EHR, so what you see on your phone is what your team sees at the hospital. Data migration and staff training are included.',),
		array('q' => 'How long does it take to get started with the doctor mobile app?', 'a' => 'Most hospitals start in 1 to 3 weeks. Data migration and staff training are included, and support is available 24x7 in English, Hindi and Gujarati.',),
	);
}

// Patient App FAQs - page accordion (temp-patient-app-landing.php) and FAQPage schema
function healthray_patient_app_faq_items()
{
	return array(
		array('q' => 'What is the Healthray patient mobile app?', 'a' => 'It is a free app for patients on Android and iOS. From their phone, patients can book appointments, get reminders, view their prescriptions, lab reports and bills, pay online, link their ABHA number and consult a doctor by video, audio or chat.',),
		array('q' => 'Is the patient mobile app free to download?', 'a' => 'Yes. The app is free for patients on Google Play and the App Store. Your hospital runs it as part of Healthray, and data migration and staff training are included.',),
		array('q' => 'Can patients link their ABHA number in the app?', 'a' => 'Yes. Patients can link their ABHA number and keep their health records in one place across providers. Healthray is ABDM compliant and NHA approved.',),
		array('q' => 'Can patients book appointments and get reminders?', 'a' => 'Yes. Patients book and reschedule appointments from the app and get a reminder before each visit, plus medicine reminders that help them stay on their treatment.',),
		array('q' => 'Can patients see their prescriptions and lab reports?', 'a' => 'Yes. Prescriptions, lab reports, past visits and bills sit in one place on the patient\'s phone, ready to read or share whenever they need them.',),
		array('q' => 'Can patients pay bills and consult a doctor online?', 'a' => 'Yes. Bills are raised digitally and paid online in a click, and patients can consult doctors by video, audio or chat, all linked to the same record.',),
		array('q' => 'Is patient data in the app secure?', 'a' => 'Yes. Healthray is ISO 27001 certified, HIPAA-aligned, ABDM compliant and NABH certified, and you get 24x7 support in English, Hindi and Gujarati.',),
	);
}

// Medical Billing Software FAQs - page accordion (temp-billing-software-landing.php) and FAQPage schema
function healthray_billing_software_faq_items()
{
	return array(
		array('q' => 'What is medical billing software?', 'a' => 'Medical billing software is the system a hospital or clinic uses to make its bills - OPD, IPD, cashless TPA and package bills - with GST applied only where it is due. In India it means the same as hospital billing software, not US-style insurance-claim submission.',),
		array('q' => 'Is medical billing software the same as hospital billing software?', 'a' => 'Yes. In India both terms mean the software that prepares a hospital\'s own bills - OPD, IPD, cashless TPA and Ayushman bills with GST. Healthray runs all of them in one system linked to the patient record.',),
		array('q' => 'How does Healthray stop missed charges?', 'a' => 'Lab, pharmacy and room charges are added to the bill automatically, and a Revenue Leakage report lists medicines and tests that were given but not billed, so your staff can recover them before the patient is discharged.',),
		array('q' => 'Can it keep different rates for TPAs, companies and wards?', 'a' => 'Yes. You can keep separate rate lists per payer - cash, each TPA and each company - and per ward such as General, Private and ICU, and import them from Excel, so the right rate is applied on every bill.',),
		array('q' => 'Is Healthray integrated with NHCX?', 'a' => 'Yes. NHCX (National Health Claims Exchange) is the government\'s online system, under ABDM, for sending health claims to insurance companies, TPAs and PM-JAY. Healthray is integrated with NHCX, so cashless TPA, insurance and Ayushman claims are sent from the patient\'s bill.',),
		array('q' => 'Does it handle GST and doctor shares?', 'a' => 'Yes. GST is applied only on the services that need it and comes with tax reports, and each doctor\'s share is calculated automatically from the services billed.',),
		array('q' => 'What billing reports do I get?', 'a' => 'You get a collection report by mode - cash, UPI and card - a discount report that records the reason and the staff name, and the Revenue Leakage report, so you can see every amount collected and every charge missed.',),
		array('q' => 'How long does it take to start, and what support is included?', 'a' => 'Most hospitals start in 1 to 3 weeks, with data migration and staff training included. You get 24x7 support in English, Hindi and Gujarati.',),
	);
}

// Medical Billing Services FAQs - page accordion (temp-billing-services-landing.php) and FAQPage schema
function healthray_billing_services_faq_items()
{
	return array(
		array('q' => 'What does "medical billing services" mean with Healthray?', 'a' => 'It means your own billing team does the work inside Healthray\'s software, not an outside agency. Your team raises OPD and IPD bills, files cashless TPA and Ayushman claims, applies rate lists and GST, and tracks collections, all on the same record your clinical and front-desk staff use.',),
		array('q' => 'Does Healthray do our billing for us?', 'a' => 'No. Healthray is software your own team runs. It builds bills from the patient record, files claims and produces reports, but your staff stays in control of every charge, discount and payment.',),
		array('q' => 'What billing can our team handle in Healthray?', 'a' => 'Your team can raise OPD, IPD, cashless TPA and Ayushman bills, apply rate lists and GST, record payments, manage discounts and refunds, and run collection, discount and revenue-leakage reports.',),
		array('q' => 'How does Healthray help improve collections?', 'a' => 'Charges from every department are added to the bill as care happens, so fewer are missed. Claims are tracked to payment and the revenue-leakage report flags money that slipped through, so your finance team can act on it.',),
		array('q' => 'Can we file insurance and government scheme claims?', 'a' => 'Yes. Your team can file cashless TPA, insurance and Ayushman Bharat claims from the bill and track each one to payment. Healthray is integrated with NHCX, the government\'s online claims system, and is ABDM compliant and NHA approved.',),
		array('q' => 'Is our financial data secure and compliant?', 'a' => 'Yes. Healthray is ISO 27001 certified, HIPAA-aligned and NABH certified, and it uses the HL7 and FHIR standards. Bills follow the required format with GST applied correctly.',),
		array('q' => 'How long does it take to start, and what support do we get?', 'a' => 'Most hospitals start in 1 to 3 weeks, with data migration and staff training included. You get 24x7 support in English, Hindi and Gujarati, plus a free demo before you decide.',),
	);
}

// Doctor Appointment System FAQs
function healthray_doctor_appointment_faq_items()
{
	return array(
		array('q' => 'What is a doctor appointment system?', 'a' => 'It is software that lets patients book online or at your reception and keeps every doctor\'s schedule in one place. The system confirms each booking, sends appointment reminders automatically, and updates your billing and patient records without re-entry.',),
		array('q' => 'Can patients book without logging in?', 'a' => 'Yes. The online booking system allows guest bookings with instant confirmation, and patients can create a profile later if they want to.',),
		array('q' => 'How do automated reminders work?', 'a' => 'The system sends preset reminders over WhatsApp, SMS and email before each appointment. Patients can confirm, reschedule or cancel straight from the message, and every action updates your calendar in real time.',),
		array('q' => 'Does it support multiple branches?', 'a' => 'Yes. Healthray manages multiple locations, doctors and departments under a single account, with one shared view of your data across every branch.',),
		array('q' => 'Is my data secure?', 'a' => 'Yes. The scheduling software uses encryption, role-based access and secure cloud backups, and is ISO 27001 certified and ABDM compliant for strong healthcare data protection.',),
		array('q' => 'How long does setup take?', 'a' => 'Most clinics are up and running in under a week, with guided onboarding, data migration and staff training included.',),
	);
}

// Free Pathology Lab Software FAQs - page accordion (temp-free-pathology-landing.php) and FAQPage schema.
// Answers are HTML (<p>/<ul>). Copy edited 11 Dec 2026: free plan answer added, grammar and facts fixed.
function healthray_free_pathology_faq_items()
{
	return array(
		array('q' => 'Is Healthray’s pathology lab software really free?', 'a' => '<p>Yes, you can start for free. Healthray offers a free demo and a free trial, so you can use the pathology lab software in your own lab before you pay. Small pathology labs can also use our free plan; ask us during the demo if your lab fits. For larger labs, the price depends on your lab size, branches and modules, and we share it after the demo.</p>'),
		array('q' => 'Which is the most reliable pathology lab software?', 'a' => '<p>Healthray is a reliable choice for pathology labs of every size. It covers sample tracking, lab inventory management and electronic billing, and it integrates with other systems such as human resource management systems and electronic health records (EHR). You can start with a free demo and a free trial of Healthray’s lab report software.</p>'),
		array('q' => 'How does pathology lab software enhance patient satisfaction?', 'a' => '<p>Pathology lab software speeds up lab work, shortens report turnaround time and keeps each patient’s information in one place. A pathology lab management system automates tasks across every lab department, which reduces errors and improves diagnostic accuracy. Patients get faster, more reliable results.</p>'),
		array('q' => 'What are the key advantages of pathology lab software?', 'a' => '<p>Pathology lab software removes manual tasks and raises lab efficiency. It streamlines work in every lab department, from patient handling to accounts and administration. A pathology laboratory management system also keeps all lab records in a structured, compliant format.</p>'),
		array('q' => 'Is there reliable online pathology lab software for big laboratories?', 'a' => '<p>Yes. Big laboratories need software that can collect, sort and report on large amounts of data, so check scalability, data security and compliance with lab regulations when you choose. Healthray’s online pathology lab software is built for this. Large labs can start with a free demo and a free trial, then get a price based on their size, branches and modules. The free plan is meant for small pathology labs.</p>'),
		array('q' => 'Does pathology lab software provide mobile accessibility?', 'a' => '<p>Yes. Healthray’s pathology lab software is cloud-based, so you can use it from any device, including your phone. Mobile access helps you:</p><ul><li>Check patient reports from anywhere.</li><li>Oversee the work of lab staff.</li><li>Track inventory at any time.</li><li>Improve coordination among staff members.</li><li>Share lab information easily.</li></ul>'),
		array('q' => 'How does pathology reporting software expand lab services?', 'a' => '<p>Pathology reporting software helps your lab work with licensed healthcare providers and hospitals. It receives test orders and can refer patients to a particular physician, which brings in more revenue and expands your lab services. Automated workflows also improve turnaround time and free up staff time for more productive work.</p>'),
		array('q' => 'Can pathology lab software consolidate patient data?', 'a' => '<p>Yes. Through electronic health record (EHR) integration, pathology lab software brings each patient’s medical information and details together in one place. Patient data stays centralized, and test reports are easy to share with other doctors.</p>'),
		array('q' => 'What are the advantages of sample tracking?', 'a' => '<p>Tracking samples by hand is slow and error-prone. Pathology reporting software makes it simple: the path lab software follows each sample through the lab, makes errors easy to spot and keeps a systematic record. This raises overall lab efficiency and builds patients’ trust in your lab.</p>'),
		array('q' => 'Does pathology software improve workflow management?', 'a' => '<p>Yes. Pathology software automates the whole lab process, from sample management to test reports. It follows lab guidelines, supports good lab practice and lets you set lab tasks by priority.</p>'),
		array('q' => 'How does pathology software support continuous monitoring?', 'a' => '<p>Pathology software keeps your lab under constant watch. It brings patient data and lab information into one place, sends alerts and regular notifications about lab activity, gives timely reminders and keeps information up to date. This helps doctors make treatment decisions faster.</p>'),
	);
}

// Free Pharmacy Software FAQs - page accordion (temp-free-pharmacy-landing.php) and FAQPage schema.
// Answers are HTML (<p>). Copy edited 11 Dec 2026 from the Elementor toggle; plan facts match temp-pharma-software.php.
function healthray_free_pharmacy_faq_items()
{
	return array(
		array('q' => 'Is Healthray’s pharmacy software really free?', 'a' => '<p>Yes. The free plan includes 10 bills a month and 1 user, with no time limit. No card is needed and there is no auto payment. If you need more, the Basic plan is ₹4,999 a year + 18% GST (₹5,899) and the Advance plan is ₹9,999 a year + 18% GST (₹11,799). We move your old data for free.</p>'),
		array('q' => 'Which is the best software for a pharmacy business?', 'a' => '<p>Healthray is a strong choice for pharmacy businesses. It gives you graphical reports, all your data in one place, smooth daily operations, control over large stocks, expiry tracking and digital invoices. Together, these make your pharmacy more efficient.</p>'),
		array('q' => 'What are the main advantages of free pharmacy software?', 'a' => '<p>Free pharmacy software lets you start without any upfront cost. With Healthray you get a free plan, free training and low-cost paid plans when you grow, so any pharmacy can afford it. It also helps you track staff work and lower pharmacy expenses.</p>'),
		array('q' => 'Which is the best free pharmacy software?', 'a' => '<p>We recommend Healthray pharmacy management software. It raises efficiency and productivity, lowers expenses and helps your team work smoothly with physicians, pharmacy staff and third parties. You can start on the free plan and upgrade only if you need to.</p>'),
		array('q' => 'Does free pharmacy management software help improve patient safety?', 'a' => '<p>Yes. It keeps each patient’s past prescriptions and billing records together, protected under strict rules and in line with pharmacy standards. It also keeps exact stock figures and tracks them continuously, which helps avoid dispensing errors.</p>'),
		array('q' => 'What are the key features of a pharmacy management system?', 'a' => '<p>Key features include prescription management, data security, clear reports, electronic payments and customer relationship management (CRM). It also creates personalized invoices, stores customers’ prescriptions and gives you an analytics dashboard for better decisions.</p>'),
		array('q' => 'What are the main reasons to choose free pharmacy software?', 'a' => '<p>Pharmacies choose it to improve data quality, meet regulations, automate routine work, reduce medication fraud, work more efficiently and use custom templates. It also scales: you can add or remove features as your needs change.</p>'),
		array('q' => 'What are the main benefits of pharmacy software?', 'a' => '<p>Pharmacy software controls your inventory in a few clicks, keeps customer data accurate, handles orders from receipt to bill and helps you follow pharmacy guidelines. Other benefits include payroll management, better patient safety and higher profits.</p>'),
		array('q' => 'How can a pharmacy reduce its costs?', 'a' => '<p>Poor management raises costs for both the pharmacy and its customers. Pharmacy management software cuts costs by digitizing daily operations, raising staff output and reducing losses from expired or excess stock, which helps improve revenue.</p>'),
		array('q' => 'Does pharmacy management software support inventory analysis?', 'a' => '<p>Yes. It tracks inventory data and analyzes it accurately, so you can manage large stocks, save costs, keep customers satisfied and improve your revenue cycle.</p>'),
		array('q' => 'What are the main functions of a pharmacy management system?', 'a' => '<p>The main functions are inventory control, billing, customer relationship management, digital invoices and calendar management. Together they reduce clerical errors, improve the customer experience and help grow revenue.</p>'),
	);
}

// IPD/OPD/Modules/Hospital billing/ABDM/ABHA/DHIS/PM-JAY/Awards/Why Healthray/Telehealth/Patient Flow/Patient Engagement/Medical IoT/Inventory/EPR/Medical College/Doctor App/Patient App/Billing Software/Billing Services/Doctor Appointment FAQ schema
add_filter('hr_head_faqs', function ($faqs) {
	if (is_page_template('temp-free-pathology-landing.php')) {
		return healthray_free_pathology_faq_items();
	}
	if (is_page_template('temp-free-pharmacy-landing.php')) {
		return healthray_free_pharmacy_faq_items();
	}
	if (is_page_template('temp-abdm-landing.php')) {
		return healthray_abdm_faq_items();
	}
	if (is_page_template('temp-abha-landing.php')) {
		return healthray_abha_faq_items();
	}
	if (is_page_template('temp-dhis-landing.php')) {
		return healthray_dhis_faq_items();
	}
	if (is_page_template('temp-pmjay-landing.php')) {
		return healthray_pmjay_faq_items();
	}
	if (is_page_template('temp-awards-landing.php')) {
		return healthray_awards_faq_items();
	}
	if (is_page_template('temp-why-healthray-landing.php')) {
		return healthray_why_faq_items();
	}
	if (is_page_template('temp-contact.php')) {
		return healthray_contact_faq_items();
	}
	if (is_page_template('temp-telehealth-landing.php')) {
		return healthray_telehealth_faq_items();
	}
	if (is_page_template('temp-patient-flow-landing.php')) {
		return healthray_patient_flow_faq_items();
	}
	if (is_page_template('temp-patient-engagement-landing.php')) {
		return healthray_patient_engagement_faq_items();
	}
	if (is_page_template('temp-medical-iot-landing.php')) {
		return healthray_medical_iot_faq_items();
	}
	if (is_page_template('temp-inventory-landing.php')) {
		return healthray_inventory_faq_items();
	}
	if (is_page_template('temp-epr-landing.php')) {
		return healthray_epr_faq_items();
	}
	if (is_page_template('temp-medical-college-landing.php')) {
		return healthray_medical_college_faq_items();
	}
	if (is_page_template('temp-medical-college.php')) {
		return healthray_mc_solution_faq_items();
	}
	if (is_page_template('temp-doctor-app-landing.php')) {
		return healthray_doctor_app_faq_items();
	}
	if (is_page_template('temp-patient-app-landing.php')) {
		return healthray_patient_app_faq_items();
	}
	if (is_page_template('temp-billing-software-landing.php')) {
		return healthray_billing_software_faq_items();
	}
	if (is_page_template('temp-billing-services-landing.php')) {
		return healthray_billing_services_faq_items();
	}
	if (is_page_template('temp-doctor-appointment-landing.php')) {
		return healthray_doctor_appointment_faq_items();
	}
	if (is_page_template('temp-ipd-landing.php')) {
		return healthray_ipd_faq_items();
	}
	if (is_page_template('temp-opd-landing.php')) {
		return healthray_opd_faq_items();
	}
	if (hr_is_modules_hub()) {
		return healthray_modules_faq_items();
	}
	if (is_page_template('temp-hospital-billing.php')) {
		return healthray_billing_faq_items();
	}
	if (is_page_template('temp-security.php')) {
		return healthray_security_faq_items();
	}
	if (is_page_template('temp-implementation.php')) {
		return healthray_implementation_faq_items();
	}
	if (is_page_template('temp-support.php')) {
		return healthray_support_faq_items();
	}
	if (is_page_template('temp-customers.php')) { // /customers/ (temp-customers.php)
		return healthray_customers_faq_items();
	}
	return $faqs;
});
