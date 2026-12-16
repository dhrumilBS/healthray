<?php
// Healthray child theme: BLOG POSTS
// Loaded by functions.php (section 10 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 10. BLOG POSTS
// =============================================================================

// VideoObject for YouTube posts
add_action('wp_head', function () {
	if (!is_single()) {
		return;
	}

	global $post;
	if (!$post) {
		return;
	}

	preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_\-]+)/', $post->post_content, $matches);
	$video_id = $matches[1] ?? null;

	if (!$video_id) {
		return;
	}

	$video_url = "https://www.youtube.com/watch?v={$video_id}";
	$embed_url = "https://www.youtube.com/embed/{$video_id}";
	$thumbnail = "https://i.ytimg.com/vi/{$video_id}/hqdefault.jpg";

	$video_desc = get_post_meta($post->ID, 'video_description', true);
	if (!$video_desc) {
		$video_desc = wp_trim_words(wp_strip_all_tags($post->post_content), 30);
	}

	$schema = [
		"@context" => "https://schema.org",
		"@type" => "VideoObject",
		"name" => get_the_title($post->ID),
		"description" => $video_desc,
		"thumbnailUrl" => [$thumbnail],
		"uploadDate" => get_the_date('c', $post->ID),
		"contentUrl" => $video_url,
		"embedUrl" => $embed_url,
		"mainEntityOfPage" => get_permalink($post->ID),
		"publisher" => [
			"@type" => "Organization",
			"name" => "Healthray",
			"logo" => [
				"@type" => "ImageObject",
				"url" => "https://healthray.com/wp-content/uploads/2024/02/Healthray-Logo.svg",
			],
		],
	];

	echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
});

// /blog/ai-in-healthcare-statistics/ only (SEO request, 28 Nov 2026; updated 11 Dec 2026): Dataset schema printed as given,
// the older Dataset from the post's _hr_schema_extra field removed from Yoast's graph (one Dataset only),
// and the CSV download box placed before the "Top 10 AI in Healthcare Statistics in India (2026)" heading.
function hr_is_ai_stats_post()
{
	return is_single('ai-in-healthcare-statistics');
}

add_action('wp_head', function () {
	if (!hr_is_ai_stats_post()) {
		return;
	}
	$dataset = <<<'JSON'
{
  "@context": "https://schema.org/",
  "@type": "Dataset",
  "@id": "https://healthray.com/blog/ai-in-healthcare-statistics/#dataset",
  "name": "India AI in Healthcare Statistics 2026",
  "alternateName": [
    "AI in Indian Healthcare Statistics 2026",
    "India Healthcare AI Adoption and Market Data 2026"
  ],
  "description": "India AI in healthcare statistics (2026): 86 source-attributed data points in 11 categories: market size and CAGR estimates by research firm (IMARC Group, Grand View Research, TechSci Research), clinician AI adoption (Elsevier, Philips Future Health Index 2026), hospital AI investment and pilot-to-production rates (EY-CII, CII-PwC), EMR adoption, patient views on generative AI, Ayushman Bharat Digital Mission (ABDM) figures, government AI programmes for TB and diabetic retinopathy screening, measured outcomes in tele-ICU and maternal care, AI healthcare startup funding (Tracxn), and adoption challenges. Columns: id, category, metric, value, unit, qualifier, period, geography, source, source_date, source_url and notes. Every row links to its source. Seventy-six rows are third-party figures that remain attributed to their publishers. Ten rows are original Healthray Research figures from hospitals and clinics on the Healthray platform (OPD workload, wait time, EMR adoption, ABDM integration, AI-assisted prescription time); they describe Healthray users, not all of India. Market estimates from different firms use different definitions and must not be combined. Forecast rows (2030-2034) are marked 'forecast' in the metric name. The CC BY 4.0 licence covers Healthray's compilation and Healthray Research figures; third-party figures remain subject to their publishers' terms.",
  "url": "https://healthray.com/blog/ai-in-healthcare-statistics/",
  "subjectOf": { "@id": "https://healthray.com/blog/ai-in-healthcare-statistics/#article" },
  "creator": {
    "@type": "Organization",
    "@id": "https://healthray.com/#organization",
    "name": "Healthray Technologies",
    "url": "https://healthray.com/"
  },
  "publisher": {
    "@type": "Organization",
    "@id": "https://healthray.com/#organization",
    "name": "Healthray Technologies",
    "url": "https://healthray.com/"
  },
  "datePublished": "2026-11-19",
  "dateModified": "2026-11-28",
  "version": "1.1",
  "inLanguage": "en",
  "isAccessibleForFree": true,
  "license": "https://creativecommons.org/licenses/by/4.0/",
  "creditText": "Healthray Technologies (2026). India AI in Healthcare Statistics 2026. https://healthray.com/blog/ai-in-healthcare-statistics/",
  "measurementTechnique": [
    "Secondary compilation of government publications, parliamentary replies, market research reports and published surveys, with one source URL per data point",
    "Original analysis of aggregated operational data from hospitals and clinics using the Healthray platform (Healthray Research)"
  ],
  "temporalCoverage": "2014/2034",
  "spatialCoverage": {
    "@type": "Place",
    "name": "India",
    "geo": { "@type": "GeoShape", "box": "6.4627 68.1097 35.6745 97.3953" }
  },
  "variableMeasured": [
    { "@type": "PropertyValue", "name": "Market size", "description": "India AI in healthcare, generative AI in healthcare and AI in medical diagnostics market size and CAGR, by research firm and year", "unitText": "USD million; percent" },
    { "@type": "PropertyValue", "name": "Workforce and disease burden", "description": "Registered doctors, nurses and AYUSH practitioners, doctor-population ratio, medical colleges and seats, cancer cases, OPD patients per doctor and patient wait time", "unitText": "count; ratio; patients per day; minutes" },
    { "@type": "PropertyValue", "name": "Clinician adoption", "description": "Share of clinicians using AI for work and healthcare professionals' views on AI", "unitText": "percent" },
    { "@type": "PropertyValue", "name": "Hospital investment and AI use", "description": "Provider AI priorities, IT innovation budgets, AI pilot and production rates and barriers", "unitText": "percent" },
    { "@type": "PropertyValue", "name": "EMR adoption", "description": "Share of hospitals and clinics with fully electronic medical records, by facility type", "unitText": "percent" },
    { "@type": "PropertyValue", "name": "Patient views", "description": "Share of patients who found generative AI useful during doctor visits", "unitText": "percent" },
    { "@type": "PropertyValue", "name": "ABDM", "description": "ABHA IDs, linked health records, registered facilities and professionals, and ABDM integration among Healthray users", "unitText": "count; percent" },
    { "@type": "PropertyValue", "name": "Government AI programmes", "description": "Reach and outcomes of public-sector AI for TB screening, diabetic retinopathy, telemedicine decision support and disease surveillance", "unitText": "count; percent" },
    { "@type": "PropertyValue", "name": "AI use cases", "description": "Measured reach and impact of AI in breast screening, tele-ICU, maternal and newborn monitoring and prescription time", "unitText": "count; percent; minutes" },
    { "@type": "PropertyValue", "name": "Startups and funding", "description": "Number of native AI in healthcare companies in India and funding raised by year", "unitText": "count; USD million" },
    { "@type": "PropertyValue", "name": "Challenges", "description": "AI training gaps, AI output correction, human oversight and data integration barriers", "unitText": "percent" }
  ],
  "isBasedOn": [
    "https://www.imarcgroup.com/india-artificial-intelligence-in-healthcare-market",
    "https://www.grandviewresearch.com/horizon/outlook/ai-in-healthcare-market/india",
    "https://www.grandviewresearch.com/horizon/outlook/generative-ai-in-healthcare-market/india",
    "https://www.techsciresearch.com/report/india-ai-in-medical-diagnostics-market/27709.html",
    "https://assets.ctfassets.net/o78em1y1w4i4/T7F5sDDiUC8KJzLQXfJoy/004be7f43562d318115a294cf626be7f/ClinicianOfTheFuture_2025.pdf",
    "https://www.ey.com/en_in/newsroom/2025/09/indian-hospitals-to-hike-it-innovation",
    "https://www.philips.co.in/about/news-and-insights/press-release/71-of-healthcare-professionals-in-india-say-ai-has-increased-their-capacity-to-see-more-patients-philips-future-health-index-2026-india-report",
    "https://www.business-standard.com/health/hospitals-to-step-up-ai-spending-despite-deployment-hurdles-cii-pwc-126090801242_1.html",
    "https://www.pib.gov.in/PressReleasePage.aspx?PRID=2288843&lang=1&reg=48",
    "https://www.pib.gov.in/PressReleasePage.aspx?PRID=2197614&lang=2&reg=48",
    "https://www.pib.gov.in/PressReleasePage.aspx?PRID=2296130&lang=2&reg=48",
    "https://sansad.in/getFile/lsapps/loksabhaquestions/annex/188/AU931_DhFQWt.pdf",
    "https://www.pib.gov.in/PressReleaseIframePage.aspx?PRID=2313393&lang=2&reg=48",
    "https://www.pib.gov.in/PressNoteDetails.aspx?ModuleId=3&NoteId=157923&lang=3&reg=3",
    "https://www.pib.gov.in/PressReleasePage.aspx?PRID=2227410&lang=1&reg=3",
    "https://www.pib.gov.in/PressReleasePage.aspx?PRID=2199422&lang=2&reg=3",
    "https://www.pib.gov.in/PressReleasePage.aspx?PRID=2113683&lang=2&reg=3",
    "https://www.pib.gov.in/PressReleaseIframePage.aspx?PRID=2291777&lang=2&reg=48",
    "https://www.wadhwaniai.org/impact/healthcare/madhunetrai/",
    "https://india.un.org/sites/default/files/2026-03/AI_Health_Compendium_2026_5604af298c.pdf",
    "https://frontiertech.niti.gov.in/story/niramais-ai-is-redefining-breast-cancer-screening",
    "https://frontiertech.niti.gov.in/story/using-tech-to-support-labor-and-birthing-rooms-the-ai-powered-devices-that-screened-1-million-pregnancies-across-india",
    "https://frontiertech.niti.gov.in/story/wearable-cloud-connected-monitoring-system-saves-20000-high-risk-newborn-lives",
    "https://tracxn.com/d/explore/native-ai-in-healthcare-startups-in-india/__KIHHuaBJBYBU6ve5YGXs1pco5pOrgob_2DWmjE7RKsw"
  ],
  "distribution": [
    {
      "@type": "DataDownload",
      "name": "India AI in Healthcare Statistics 2026 (CSV, 86 rows)",
      "encodingFormat": "text/csv",
      "contentUrl": "https://healthray.com/wp-content/uploads/2026/11/ai-in-healthcare-statistics-india-2026.csv",
      "contentSize": "23 KB",
      "dateModified": "2026-11-28"
    }
  ],
  "image": "https://healthray.com/wp-content/uploads/2026/11/featured-ai-in-healthcare-statistics-2026-india-market-size-adoption-impact.webp",
  "keywords": [
    "AI in healthcare statistics India",
    "India AI in healthcare market size",
    "AI adoption in Indian hospitals",
    "clinician AI adoption India",
    "EMR adoption India",
    "ABDM statistics",
    "AI TB screening India",
    "AI healthcare startups India",
    "healthcare AI dataset India"
  ]
}
JSON;
	echo '<script type="application/ld+json">' . "\n" . $dataset . "\n" . '</script>' . "\n";
}, 60);

add_filter('wpseo_schema_graph', function ($graph) {
	if (!hr_is_ai_stats_post() || !is_array($graph)) {
		return $graph;
	}
	return array_values(array_filter($graph, static function ($piece) {
		return !(is_array($piece) && in_array('Dataset', (array) ($piece['@type'] ?? array()), true));
	}));
}, 30);

add_filter('the_content', function ($content) {
	if (!hr_is_ai_stats_post() || !in_the_loop() || false !== strpos($content, 'hr-data-download')) {
		return $content;
	}
	$box = <<<'HTML'
<p class="hr-data-download" style="margin:24px 0;padding:16px 20px;border:1px solid #d9e2ec;border-radius:8px;">
  <strong>Download the data:</strong>
  <a href="https://healthray.com/wp-content/uploads/2026/11/ai-in-healthcare-statistics-india-2026.csv" download>All 86 AI in healthcare statistics for India (CSV)</a><br>
  Free to use. Please credit Healthray with a link to this page.
  <a href="https://creativecommons.org/licenses/by/4.0/" rel="license noopener" target="_blank">License: CC BY 4.0</a>
</p>
HTML;
	$out = preg_replace('~(<h[2-4][^>]*>(?:(?!</h[2-4]>).)*?Top 10 AI in Healthcare Statistics in India \(2026\))~is', $box . "\n" . '$1', $content, 1);
	return null === $out ? $content : $out;
}, 20);

// Reading progress bar
add_action('wp_body_open', function () {
	if (is_single()) {
		echo '<div id="hr-progress-bar" role="progressbar" aria-label="Reading progress" aria-valuemin="0" aria-valuemax="100"></div>';
	}
});

// Numbered pagination
function pagination_bar()
{
	global $wp_query;

	$total_pages = (int) $wp_query->max_num_pages;
	if ($total_pages <= 1) {
		return;
	}

	$current_page = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));
	$range = 2;

	echo '<nav class="post-nav" aria-label="Pagination">';
	echo '<ul class="pagination">';

	if ($current_page > 1) {
		echo '<li><a class="prev page-numbers" href="' . esc_url(get_pagenum_link($current_page - 1)) . '">&laquo;</a></li>';
	}

	for ($i = 1; $i <= $total_pages; $i++) {
		if ($i == 1 || $i == $total_pages || ($i >= $current_page - $range && $i <= $current_page + $range)) {
			if ($i == $current_page) {
				echo '<li><span class="page-numbers current">' . $i . '</span></li>';
			} else {
				echo '<li><a class="page-numbers" href="' . esc_url(get_pagenum_link($i)) . '">' . $i . '</a></li>';
			}
		} elseif ($i == $current_page - $range - 1 || $i == $current_page + $range + 1) {
			echo '<li><span class="page-numbers">…</span></li>'; // Ellipsis
		}
	}

	if ($current_page < $total_pages) {
		echo '<li><a class="next page-numbers" href="' . esc_url(get_pagenum_link($current_page + 1)) . '">&raquo;</a></li>';
	}

	echo '</ul>';
	echo '</nav>';
}

// Reading time label
function reading_time()
{
	global $post;
	$readingtime = ceil(str_word_count(wp_strip_all_tags(get_post_field('post_content', $post->ID))) / 200);
	return $readingtime . ($readingtime == 1 ? ' minute' : ' minutes');
}
