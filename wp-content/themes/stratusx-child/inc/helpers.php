<?php
// Healthray child theme: HELPERS (PAGE CHECKS, ASSETS, CSS)
// Loaded by functions.php (section 3 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 3. HELPERS (PAGE CHECKS, ASSETS, CSS)
// =============================================================================

// Asset version from file mtime
function hr_asset_version($relative_path, $use_parent = false)
{
	$dir = $use_parent ? get_template_directory() : get_stylesheet_directory();
	$file = $dir . $relative_path;
	return file_exists($file) ? filemtime($file) : '1';
}

// Is new home page?
function hr_is_home_hms_page()
{
	return is_page_template('temp-home-hms.php');
}

// Read CSS file (object cached)
function hr_get_inline_css($path)
{
	if (!file_exists($path)) {
		return '';
	}

	$mtime = filemtime($path);
	$cache_key = 'hr_css_' . md5($path);
	$cached = wp_cache_get($cache_key, 'hr_theme');

	if (is_array($cached) && isset($cached['mtime'], $cached['css']) && $cached['mtime'] === $mtime) {
		return $cached['css'];
	}

	$css = file_get_contents($path);
	wp_cache_set($cache_key, array('mtime' => $mtime, 'css' => $css), 'hr_theme', HOUR_IN_SECONDS);

	return $css;
}

// Minify inline CSS
function hr_minify_css($css)
{
	$parts = preg_split('/("(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\')/s', (string) $css, -1, PREG_SPLIT_DELIM_CAPTURE);
	if (false === $parts) {
		return (string) $css; // Regex failed: serve unminified
	}
	$out = '';

	foreach ($parts as $i => $part) {
		if ($i % 2) {
			$out .= $part; // Quoted string, kept as is
			continue;
		}
		$part = preg_replace('#/\*.*?\*/#s', '', $part);
		$part = preg_replace('/\s+/', ' ', $part);
		$part = preg_replace('/\s*([{};,])\s*/', '$1', $part);
		$part = preg_replace('/:\s+/', ':', $part);
		$out .= $part;
	}

	return trim(str_replace(';}', '}', $out));
}

// Is Modules hub page?
function hr_is_modules_hub()
{
	if (!is_page()) {
		return false;
	}
	$template = (string) get_page_template_slug(get_queried_object_id());
	return '' !== $template && 'temp-modules-landing.php' === basename($template);
}

// Is Login Portal page? (login page and the PPC pages that share its layout)
function hr_is_login_portal_page()
{
	return is_page_template(array('temp-ppc-ng.php', 'temp-login-landing.php', 'temp-ppc-pharma-chatgpt.php', 'temp-ppc-pharma-meta.php', 'temp-ppc-pharma-google.php', 'temp-ppc-partner-meta.php', 'temp-ppc-hims-meta.php'));
}

// Is any PPC ads page (temp-ppc-*.php)? Noindex, nofollow, ads only.
function hr_is_ppc_page()
{
	return is_page() && 0 === strpos(basename((string) get_page_template_slug(get_queried_object_id())), 'temp-ppc-');
}

// PPC page key or empty
function hr_ppc_page_key()
{
	static $key = null;

	if (null !== $key) {
		return $key;
	}

	$found = '';
	if (is_page()) {
		$template = (string) get_page_template_slug(get_queried_object_id());
		// Pharmacy and partner pages load their own CSS, JS and popup (standalone via hr_is_login_portal_page())
		if ('temp-ppc-ke-meta.php' === $template) {
			// Kenya Meta page: key 'ke-meta' (body class, script handle, hrPpcKeMeta settings); CSS and JS are the shared ppc-shared files with Kenya and Nigeria
			$found = 'ke-meta';
		} elseif (preg_match('/^temp-ppc-([a-z0-9]+)(?:-[a-z0-9-]+)?\.php$/', $template, $m) && !in_array($m[1], array('pharma', 'partner'), true)) {
			$found = $m[1];
		}
	}

	if (did_action('wp')) {
		$key = $found;
	}

	return $found;
}

// Login Portal or PPC page
function hr_is_standalone_page()
{
	// Thank-you pages too: no site header or footer, so a visitor who sent a form has nowhere to wander off to.
	return hr_is_login_portal_page() || '' !== hr_ppc_page_key() || is_page_template('templates/thank-you.php');
}
