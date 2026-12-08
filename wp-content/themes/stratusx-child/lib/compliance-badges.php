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

// Official ABDM listing for Healthray on abdm.gov.in ("Integrated: M1, M2, M3, NHCX"). The ABDM and NHCX badges link here.
if (! defined('HR_ABDM_CERT_URL')) {
	define('HR_ABDM_CERT_URL', 'https://abdm.gov.in/strapicms/uploads/Healthray_Technologies_Pvt_Ltd_5522fc4084.pdf');
}
// ABDM's partners page, where Healthray is listed under HMIS (integration completed 04/12/2026).
if (! defined('HR_ABDM_PARTNERS_URL')) {
	define('HR_ABDM_PARTNERS_URL', 'https://abdm.gov.in/our-partners');
}

/**
 * Badges added after a page's own ones, in display order.
 * @return array[] { img: string, alt: string, label: string, url?: string (proof link, opens in a new tab) }
 */
function hr_compliance_extra_badge_list()
{
	// NHCX has no badge of its own: the ABDM badge (Ayushman Bharat Digital Mission image, linked to the
	// certificate HR_ABDM_CERT_URL) already covers M1, M2, M3 and NHCX.
	return array();
}

/**
 * Print the extra badges in the same markup as the hand-written ones.
 */
function hr_compliance_extra_badges()
{
	foreach (hr_compliance_extra_badge_list() as $badge) {
		if (! empty($badge['url'])) {
			printf(
				'<a class="comp-item comp-link reveal" href="%s" target="_blank" rel="noopener" title="%s"><img src="%s" alt="%s" loading="lazy" decoding="async" width="56" height="56"><span>%s</span></a>' . "
",
				esc_url($badge['url']),
				esc_attr('Official ABDM listing for Healthray (opens a PDF on abdm.gov.in)'),
				esc_url($badge['img']),
				esc_attr($badge['alt']),
				esc_html($badge['label'])
			);
			continue;
		}
		printf(
			'<div class="comp-item reveal"><img src="%s" alt="%s" loading="lazy" decoding="async" width="56" height="56"><span>%s</span></div>' . "
",
			esc_url($badge['img']),
			esc_attr($badge['alt']),
			esc_html($badge['label'])
		);
	}
}
