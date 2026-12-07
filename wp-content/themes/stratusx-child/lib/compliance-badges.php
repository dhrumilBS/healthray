<?php

/**
 * Extra badges for the "Every Compliance Standard" grids (.comp-grid) on the landing pages.
 *
 * Each landing page keeps its own badges (NABH, HIPAA, ABDM, ABHA, NHA, ISO 27001, HL7, FHIR) with page-specific alt
 * text. New certifications go here once: every grid calls hr_compliance_extra_badges() after its last badge, so a
 * badge added to this list shows on all those pages. Styles: css/common-landing.css (.comp-grid, .comp-item).
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Badges added after a page's own ones, in display order.
 * @return array[] { img: string, alt: string, label: string }
 */
function hr_compliance_extra_badge_list()
{
	return array(
		array(
			'img'   => 'https://healthray.com/wp-content/uploads/2026/12/ayushman-bharat-digital-mission-150x150.webp',
			'alt'   => 'NHCX integrated hospital software - Ayushman Bharat Digital Mission badge for Healthray (M1, M2, M3, NHCX)',
			'label' => 'NHCX Integrated',
		),
	);
}

/**
 * Print the extra badges in the same markup as the hand-written ones.
 */
function hr_compliance_extra_badges()
{
	foreach (hr_compliance_extra_badge_list() as $badge) {
		printf(
			'<div class="comp-item reveal"><img src="%s" alt="%s" loading="lazy" decoding="async" width="56" height="56"><span>%s</span></div>' . "\n",
			esc_url($badge['img']),
			esc_attr($badge['alt']),
			esc_html($badge['label'])
		);
	}
}
