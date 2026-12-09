<?php

/**
 * Site header menu content: every label, link, picture and line of text in the header.
 *
 * Rendered by template-parts/site-header.php (see lib/header.php). Edit links and copy here.
 *
 * Links: 'url' starting with "/" is made absolute with home_url(); full addresses are used as they are.
 *        'needs' => 'slug' prints the link only once a published page with that path exists
 *        (pages not built yet stay out of the menu instead of linking to a 404).
 * Pictures: 'img' starting with "/" is under the live uploads folder (HR_HEADER_UPLOADS).
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

// Every "Book a Demo" button links here; js/script.js turns the click into the site lead popup.
if (! defined('HR_HEADER_DEMO_URL')) {
	define('HR_HEADER_DEMO_URL', home_url('/contact/')); // .hr-cta-btn opens the NEW LEAD FORM popup (js/script.js); /contact/ is the no-JS fallback
}

// Header pictures and the tour video are served from the live uploads folder (the local copy is incomplete).
if (! defined('HR_HEADER_UPLOADS')) {
	define('HR_HEADER_UPLOADS', 'https://healthray.com/wp-content/uploads');
}

/**
 * Top-level dropdowns, in display order.
 * Each: id, label, cols (2 or 3 columns of { lab, links }), and an aside: 'card' (picture card) or 'trust'.
 * @return array
 */
function hr_header_menu()
{
	$tour = array(
		'video' => '/2026/11/home-tour-web.mp4',
		'title' => 'Watch the 70-second tour',
		'small' => 'One patient from reception to discharge',
	);

	return array(
		array(
			'id'    => 'products',
			'label' => 'Products',
			'cols'  => array(
				array(
					'lab'   => 'Products',
					'links' => array(
						array('label' => 'Hospital Information Management System', 'url' => '/hospital-information-management-system/'),
						array('label' => 'Clinic Management Software', 'url' => '/clinic-management-software/'),
						array('label' => 'Laboratory Management Software', 'url' => '/laboratory-information-management-system/'),
						array('label' => 'Pharmacy Management Software', 'url' => '/best-pharmacy-management-software-india/'),
						array('label' => 'EMR Software', 'url' => '/emr-software/'),
						array('label' => 'EHR Software', 'url' => '/ehr-software/'),
					),
				),
				array(
					'lab'   => 'Popular modules',
					'links' => array(
						array('label' => 'OPD Management', 'url' => '/modules/opd-management/'),
						array('label' => 'IPD Management', 'url' => '/modules/ipd-management/'),
						array('label' => 'Hospital Billing', 'url' => '/modules/hospital-billing/'),
						array('label' => 'TPA & Insurance', 'url' => '/modules/tpa-insurance-claims/'),
						array('label' => 'All modules & apps →', 'url' => '/modules/', 'more' => true),
					),
				),
			),
			'tour'  => $tour,
			'card'  => array(
				'video' => $tour['video'],
				'img'   => '/2026/11/home-tour-poster.jpg',
				'style' => 'background-size:260%;background-position:0% 0%',
				'play'  => 'Play · 1:10',
				'title' => 'See Healthray in 70 seconds',
				'text'  => 'One patient from reception to discharge: OPD, lab, pharmacy, billing and reports.',
				'go'    => 'Watch the tour →',
			),
		),
		array(
			'id'    => 'solutions',
			'label' => 'Solutions',
			'cols'  => array(
				array(
					'lab'   => 'By hospital type',
					'links' => array(
						array('label' => 'Small Hospitals & Nursing Homes', 'url' => '/solutions/small-hospitals-nursing-homes/'),
						array('label' => 'Multispeciality Hospitals', 'url' => '/solutions/multispeciality-hospitals/'),
						array('label' => 'Hospital Chains & Groups', 'url' => '/solutions/hospital-chains/'),
						array('label' => 'Medical Colleges', 'url' => '/solutions/medical-college/'),
					),
				),
				array(
					'lab'   => 'By speciality',
					'links' => array(
						array('label' => 'General Physician', 'url' => '/emr-software-for-general-medicine/'),
						array('label' => 'Gynecologist', 'url' => '/emr-software-for-gynaecologists/'),
						array('label' => 'Pediatrician', 'url' => '/emr-software-for-pediatric/'),
						array('label' => 'Orthopedic', 'url' => '/emr-software-for-orthopedics/'),
						array('label' => 'Dermatologist', 'url' => '/emr-software-for-dermatologist/'),
						array('label' => (function_exists('hr_speciality_count') && hr_speciality_count() ? 'All ' . hr_speciality_count() . ' specialities →' : 'All specialities →'), 'url' => '/specialities/', 'more' => true, 'needs' => 'specialities'),
					),
				),
			),
			'card'  => array(
				'url'   => '/case-studies/jeevan-rekha-hospital/',
				'img'   => '/2025/12/Jeevanrekha-Hospital-case-study-1024x512.webp',
				'style' => 'background-size:cover;background-position:center 35%',
				'title' => 'Jeevan Rekha Hospital',
				'text'  => 'How this multispeciality hospital runs its lab on Healthray.',
				'go'    => 'Read the case study →',
			),
		),
		array(
			'id'    => 'resources',
			'label' => 'Resources',
			'cols'  => array(
				array(
					'lab'   => 'Learn',
					'links' => array(
						array('label' => 'Blog', 'url' => '/blog/'),
						array('label' => 'Case Studies', 'url' => '/case-studies/'),
						array('label' => 'Events & Webinars', 'url' => '/events/'),
					),
				),
				array(
					'lab'   => 'Help & downloads',
					'links' => array(
						array('label' => 'FAQs', 'url' => '/faqs/'),
						array('label' => 'Compare Healthray', 'url' => '/alternatives/'),
						array('label' => 'Brochure (PDF)', 'url' => '/pdf/Healthray.pdf'),
					),
				),
				array(
					'lab'   => 'Government schemes',
					'links' => array(
						array('label' => 'ABDM', 'url' => '/abdm/'),
						array('label' => 'ABHA Health ID', 'url' => '/abha/'),
						array('label' => 'PM-JAY', 'url' => '/pmjay/'),
						array('label' => 'DHIS', 'url' => '/dhis/'),
					),
				),
			),
			'card'  => array(
				'url'   => '/case-studies/universal-hospital/',
				'img'   => '/2025/10/Universal-Hospital-768x367.webp',
				'style' => 'background-size:cover;background-position:center 40%',
				'title' => 'Universal Hospital',
				'text'  => 'How Universal Hospital cut paper work by 90%.',
				'go'    => 'Read the story →',
			),
		),
		array(
			'id'    => 'why',
			'label' => 'Why Healthray',
			'cols'  => array(
				array(
					'lab'   => 'Build trust',
					'links' => array(
						array('label' => 'Why Healthray', 'url' => '/why-healthray/'),
						array('label' => 'Our Customers', 'url' => '/customers/'),
						array('label' => 'Reviews', 'url' => '/reviews/'),
						array('label' => 'Awards & Certifications', 'url' => '/awards/'),
						array('label' => 'Security', 'url' => '/security/'),
						array('label' => 'Integrations', 'url' => '/integrations/'),
					),
				),
				array(
					'lab'   => 'Working with us',
					'links' => array(
						array('label' => 'Implementation & Training', 'url' => '/implementation/'),
						array('label' => 'Data Migration', 'url' => '/data-migration/', 'needs' => 'data-migration'),
						array('label' => 'Support', 'url' => '/support/'),
						array('label' => 'About Healthray', 'url' => '/our-story/'),
						array('label' => 'Become a Partner', 'url' => '/become-a-partner/'),
						array('label' => 'Contact Us', 'url' => '/contact/'),
					),
				),
			),
			'trust' => array(
				'faces'  => array(
					'/2024/04/Dr.-Vimal-Dhaduk-150x150.webp',
					'/2025/10/Dr.-Bhaumik-Rathore-150x150.webp',
					'/2026/10/Dr.-Sanjeev-Desai-Lotus-Hospital-150x150.webp',
					'/2026/10/Dr.-Rajesh-B.-Dhirawani-150x150.webp',
					'/2025/10/Dr.-Monil-Parmar-150x150.webp',
				),
				'line'   => '2,500+ hospitals and clinics',
				'sub'    => 'across India run on Healthray',
				'badges' => array(
					array('img' => '/2026/07/NABH-ehr-certified-150x150.webp', 'alt' => 'NABH certified', 'label' => 'NABH'),
					array('img' => '/2026/12/ayushman-bharat-digital-mission-150x150.webp', 'alt' => 'ABDM compliant', 'label' => 'ABDM'),
					array('img' => '/2025/07/NHA.webp', 'alt' => 'NHA approved', 'label' => 'NHA'),
					array('img' => '/2026/03/iso-27001-healthray-150x150.webp', 'alt' => 'ISO 27001 data security', 'label' => 'ISO 27001'),
				),
				'rates'  => array(
					array('score' => '4.8', 'site' => 'Google'),
					array('score' => '4.8', 'site' => 'Capterra'),
					array('score' => '5.0', 'site' => 'G2'),
				),
			),
		),
	);
}

/**
 * Links on the right of the bar.
 * @return array
 */
function hr_header_right()
{
	return array(
		'login' => array('label' => 'Login', 'url' => '/login/'),
		'demo'  => array('label' => 'Book a Demo', 'url' => HR_HEADER_DEMO_URL),
	);
}
