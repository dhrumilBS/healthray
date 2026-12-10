<?php
// Healthray child theme: HANDL UTM (CACHE-SAFE MODE)
// Loaded by functions.php (section 14 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 14. HANDL UTM (CACHE-SAFE MODE)
// =============================================================================

// Turn off server-side capture
add_action('init', function () {
	if (!function_exists('CaptureUTMs') || !function_exists('generateUTMFields') || !function_exists('HandlCreateShortcode')) {
		return; // HandL not active
	}
	remove_action('init', 'CaptureUTMs'); // Runs before HandL (priority 10)
	foreach (generateUTMFields() as $field) {
		HandlCreateShortcode($field, ''); // Render empty; browser fills fields
	}
}, 1);

// Hide UTM cookies while rendering
add_action('template_redirect', function () {
	if (is_admin() || !function_exists('generateUTMFields')) {
		return;
	}
	foreach (generateUTMFields() as $field) {
		unset($_COOKIE[$field], $_COOKIE['first_' . $field]);
	}
}, 0);
