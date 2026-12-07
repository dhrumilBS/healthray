<?php

/**
 * Speciality pages list: every published page on the Speciality Landing template (temp-speciality-landing.php).
 *
 * Used by the /specialities/ page (temp-specialities.php) and the header link "All N specialities →"
 * (lib/header-menu.php). A new speciality page shows up on its own once it is published on that template;
 * add it to hr_speciality_details() to give it a group, an icon and a one-line description.
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Group, icon (assets/speciIcon/) and card text per page ID. Keep each text about 100 characters (2-3 lines) so the cards match.
 * @return array
 */
function hr_speciality_details()
{
	return array(
		62881 => array('specialists', 'Orthopedics', 'Fracture and joint notes, X-ray reports, physiotherapy plans and follow-ups for bone and joint patients.'),
		63384 => array('specialists', 'Gastroenterologists', 'Endoscopy notes, liver and gut test results, diet advice and follow-ups for every digestive patient.'),
		63638 => array('specialists', 'Nephrologists', 'Kidney test trends, dialysis sessions and medicine doses for each patient, kept in one simple record.'),
		63967 => array('specialists', 'Pulmonologists', 'Spirometry results, chest X-ray notes, inhaler plans and follow-ups for asthma, COPD and TB patients.'),
		64466 => array('specialists', 'Diabetologist', 'Sugar readings, HbA1c trends, insulin doses and diet advice for every diabetes patient on one screen.'),
		64613 => array('specialists', 'Cardiologist', 'ECG and echo notes, BP and lipid trends, heart medicines and follow-ups for every cardiac patient.'),
		62801 => array('specialists', 'Rheumatologist', 'Joint scores, blood test trends and long-term medicine plans for arthritis and autoimmune patients.'),
		63640 => array('specialists', 'Urologist', 'Ultrasound and urine test notes, procedure records and follow-ups for kidney, bladder and prostate care.'),
		63785 => array('specialists', 'Oncologist', 'Cancer stage, chemo cycles, test reports and follow-ups for every patient, from diagnosis to recovery.'),
		63952 => array('specialists', 'Ophthalmologist', 'Vision charts, eye pressure, glasses prescriptions and surgery notes for every eye patient in one record.'),
		64395 => array('specialists', 'Hematologist', 'Blood counts, transfusion records and medicine plans for anaemia, thalassaemia and other blood disorders.'),
		64565 => array('specialists', 'General Surgeon', 'Surgery bookings, OT notes, discharge summaries and wound follow-ups, from the first visit to recovery.'),
		65089 => array('specialists', 'Nutritionist', 'Weight, BMI and diet charts with meal plans and progress notes for every client, ready to print or share.'),
		64722 => array('specialists', 'Neuropsychiatrists', 'Mental health notes, therapy sessions, medicine plans and neurology findings, kept private in one place.'),
		64860 => array('specialists', 'ENT Surgeon', 'Ear, nose and throat exam notes, hearing test results, procedures and follow-ups in one patient record.'),
		64879 => array('specialists', 'Endocrinologist', 'Thyroid, sugar and hormone test trends with medicine doses and follow-ups for every endocrine patient.'),
		64957 => array('specialists', 'Neurologist', 'Brain, spine and nerve exam notes, scan reports and medicine plans for stroke, epilepsy and headache care.'),
		64008 => array('specialists', 'Dermatologist', 'Skin photos, condition notes, procedure records and prescriptions to track each patient’s skin over time.'),
		65404 => array('specialists', 'Osteopathy', 'Body assessments, treatment sessions and progress notes, so every follow-up starts where the last one ended.'),
		63096 => array('specialists', 'Gynaecologists', 'Pregnancy visits, scan reports, IVF cycles and delivery notes for every woman, from first visit to after birth.'),
		65552 => array('specialists', 'Family Medicine', 'One record for the whole family: visits, vaccines, long-term illnesses and prescriptions for every age.'),
		62935 => array('primary', 'Consultant Physicians', 'Quick OPD notes, test orders and prescriptions, with each patient’s full history open in front of you.'),
		64731 => array('primary', 'General Medicine', 'Fever, BP, sugar and other daily OPD cases noted fast, with ready templates and printed prescriptions.'),
		65816 => array('primary', 'Internal Medicine', 'Long-term illnesses, test trends and medicine changes for each adult patient, visit after visit.'),
		65974 => array('primary', 'Pediatric', 'Growth charts, vaccination schedules and weight-based medicine doses for every child, visit after visit.'),
		63400 => array('primary', 'Dental Care', 'Tooth charts, treatment plans, procedure notes and billing for every dental patient, chair by chair.'),
		65224 => array('allied', 'Ayurveda', 'Prakriti assessment, panchakarma plans and herbal prescriptions recorded the Ayurveda way, visit by visit.'),
		65300 => array('allied', 'Homeopathy', 'Case taking, remedies, potency and follow-up notes for every homeopathy patient in one simple record.'),
	);
}

/**
 * Group headings, in display order.
 * @return array
 */
function hr_speciality_groups()
{
	return array(
		'specialists' => 'Specialists',
		'primary'     => 'Primary care',
		'allied'      => 'Ayurveda & Homeopathy',
		'other'       => 'More specialities',
	);
}

/**
 * IDs of the published pages on the Speciality Landing template (one light query, cached for the request).
 * @return int[]
 */
function hr_speciality_ids()
{
	static $ids = null;
	if (null === $ids) {
		$ids = array_map('intval', get_posts(array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'temp-speciality-landing.php',
		)));
	}

	return $ids;
}

/**
 * Published speciality pages, sorted by name.
 * @return array[] { id, name, text, url, icon, group }
 */
function hr_speciality_pages()
{
	static $pages = null;
	if (null !== $pages) {
		return $pages;
	}
	if (! hr_speciality_ids()) {
		return $pages = array();
	}
	$posts = get_posts(array(
		'post_type'              => 'page',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		'post__in'               => hr_speciality_ids(),
		'orderby'                => 'post__in',
	));
	$details = hr_speciality_details();
	$icons   = get_stylesheet_directory_uri() . '/assets/speciIcon/';
	$pages   = array();
	foreach ($posts as $post) {
		$id   = $post->ID;
		$name = trim(preg_replace('/^best\s+emr\s+software\s+for\s+/i', '', wp_strip_all_tags(get_the_title($post))));
		$d    = isset($details[$id]) ? $details[$id] : null;
		$text = $d ? $d[2] : wp_trim_words(wp_strip_all_tags((string) (function_exists('get_field') ? get_field('sp_hero_intro', $id) : '')), 12);
		$icon = ($d && file_exists(get_stylesheet_directory() . '/assets/speciIcon/' . $d[1] . '.svg')) ? $d[1] : 'doctor';
		$pages[] = array(
			'id'    => (int) $id,
			'name'  => '' !== $name ? $name : get_the_title($id),
			'text'  => $text,
			'url'   => get_permalink($post),
			'icon'  => $icons . rawurlencode($icon) . '.svg',
			'group' => $d ? $d[0] : 'other',
		);
	}
	usort($pages, function ($a, $b) {
		return strcasecmp($a['name'], $b['name']);
	});

	return $pages;
}

/**
 * Number of published speciality pages (header link "All N specialities →").
 * @return int
 */
function hr_speciality_count()
{
	return count(hr_speciality_ids());
}
