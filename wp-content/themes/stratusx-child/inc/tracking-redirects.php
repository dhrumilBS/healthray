<?php
// Healthray child theme: TRACKING-PARAMETER REDIRECTS
// Loaded by functions.php

defined('ABSPATH') || exit;

// Yoast Premium redirects do not match a URL that has a query string, so an old URL with
// tracking parameters (?utm_source=...&origin_referer=...) answers 404 instead of 301/410.
// On a 404 only: drop the tracking parameters and 301 to the clean URL, where the Yoast
// redirect (or the real page) then applies. Pages that exist are never touched.
// Priority 2: after the theme's own redirects (priority 1), which keep tracking parameters.
add_action('template_redirect', function () {
	if (! is_404() || empty($_GET)) {
		return;
	}
	$kept = array();
	foreach ($_GET as $key => $value) {
		$k = strtolower((string) $key);
		if (strpos($k, 'utm_') === 0 || in_array($k, array('referer', 'origin_referer', 'gclid', 'gbraid', 'wbraid', 'gad_source', 'fbclid', 'msclkid', '_gl', 'srsltid'), true)) {
			continue;
		}
		$kept[$key] = $value;
	}
	if (count($kept) === count($_GET)) {
		return;
	}
	$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
	if ($path === '') {
		return;
	}
	$url = set_url_scheme('http://' . parse_url(home_url(), PHP_URL_HOST) . $path);
	if ($kept) {
		$url .= '?' . http_build_query($kept);
	}
	wp_safe_redirect($url, 301, 'Healthray');
	exit;
}, 2);
