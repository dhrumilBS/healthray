<?php
// Healthray child theme: STANDALONE & PPC PAGES
// Loaded by functions.php (section 13 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 13. STANDALONE & PPC PAGES
// =============================================================================

// Standalone base template
add_filter('roots_wrap_base', function ($templates) {
	if (hr_is_standalone_page()) {
		array_unshift($templates, 'templates/base-standalone.php');
	}

	return $templates;
});

// Login Portal: drop header assets
add_action('wp_enqueue_scripts', function () {
	if (!hr_is_login_portal_page()) {
		return;
	}

	foreach (array('hr-header', 'widget-image') as $handle) {
		wp_dequeue_style($handle);
	}

	wp_dequeue_script('hr-header');
}, 111);

// PPC inline CSS
function hr_ppc_inline_css($key)
{
	$dir = get_stylesheet_directory() . '/css/';
	// KE, KE Meta and NG share one CSS file (it includes the popup base)
	$files = in_array($key, array('ke', 'ng', 'ke-meta'), true)
		? array($dir . 'ppc-shared.css')
		: array($dir . 'ppc-' . $key . '.css', $dir . 'ppc-popup.css');
	$stamp = '';

	foreach ($files as $file) {
		$stamp .= file_exists($file) ? $file . filemtime($file) : '';
	}

	$cache_key = 'hr_ppc_css_' . md5($stamp);
	$css = wp_cache_get($cache_key, 'hr_theme');

	if (false === $css) {
		$css = '';
		foreach ($files as $file) {
			$css .= hr_get_inline_css($file);
		}
		$css = hr_minify_css($css);
		wp_cache_set($cache_key, $css, 'hr_theme', DAY_IN_SECONDS);
	}

	return $css;
}

// PPC body class
// Common PPC header / footer CSS (templates/ppc/header.php, footer.php): printed once, where the header is
function hr_ppc_common_css()
{
	static $done = false;
	if ($done) {
		return;
	}
	$done = true;
	$file = get_stylesheet_directory() . '/css/ppc-common.css';
	$css = file_exists($file) ? hr_minify_css(hr_get_inline_css($file)) : '';
	if ('' !== $css) {
		echo '<style id="ppc-common-css">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

add_filter('body_class', function ($classes) {
	$key = hr_ppc_page_key();
	if ('' !== $key) {
		$classes[] = 'ppc-' . $key;
	}

	return $classes;
}, 1000);

// Print PPC inline CSS
add_action('wp_head', function () {
	$key = hr_ppc_page_key();
	if ('' === $key) {
		return;
	}

	$css = hr_ppc_inline_css($key);
	if ('' !== $css) {
		echo '<style id="ppc-' . esc_attr($key) . '-css">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	wp_print_inline_script_tag(
		'document.addEventListener("error",function(e){var i=e.target,s,f;if(i.tagName!=="IMG"||!i.closest(".top,main"))return;'
			. 's=i.getAttribute("data-fallback-src");if(s){i.removeAttribute("data-fallback-src");i.src=s;return;}'
			. 'f=i.getAttribute("data-fallback");if(f){i.parentNode.textContent=f;return;}i.parentNode.classList.add("noimg");},true);',
		array('id' => 'ppc-img-fallback')
	);
}, 50);

/*
 * PPC pages (temp-ppc-*.php): every <img> (and single-URL <picture> <source>) without width/height gets the
 * file's real size, read from the file on this server, so the browser keeps the space before the image
 * loads and the page stops jumping (CLS). External images (YouTube poster) are left as they are.
 * Sizes are cached in the hr_ppc_img_dims option, keyed by path + file time.
 */
function hr_is_ppc_template_page()
{
	return is_page() && 0 === strpos((string) get_page_template_slug(get_queried_object_id()), 'temp-ppc-');
}

function hr_local_img_dims($url, &$cache, &$dirty)
{
	$home = wp_parse_url(home_url());
	$u = wp_parse_url(html_entity_decode($url));
	if (empty($u['path']) || (!empty($u['host']) && strcasecmp($u['host'], $home['host']) !== 0)) {
		return null;
	}
	$path = ABSPATH . ltrim(rawurldecode($u['path']), '/');
	if (0 !== strpos($u['path'], '/wp-content/') || !is_file($path)) {
		return null;
	}
	$key = $u['path'] . '|' . filemtime($path);
	if (isset($cache[$key])) {
		return $cache[$key];
	}
	$dims = null;
	if (preg_match('/\.svg$/i', $path)) {
		$svg = (string) file_get_contents($path, false, null, 0, 4096);
		if (preg_match('/viewBox="\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $svg, $m)) {
			$dims = array((int) round($m[1]), (int) round($m[2]));
		}
	} else {
		$info = @getimagesize($path);
		if ($info) {
			$dims = array((int) $info[0], (int) $info[1]);
		}
	}
	if ($dims && $dims[0] > 0 && $dims[1] > 0) {
		$cache[$key] = $dims;
		$dirty = true;
		return $dims;
	}
	return null;
}

function hr_ppc_add_img_dims($html)
{
	$cache = get_option('hr_ppc_img_dims', array());
	if (!is_array($cache) || count($cache) > 2000) {
		$cache = array();
	}
	$dirty = false;
	// Leave <script> blocks alone: <img> inside JS strings must not be touched.
	$parts = preg_split('#(<script\b.*?</script>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
	foreach ($parts as $i => $part) {
		if ($i % 2) {
			continue;
		}
		$parts[$i] = preg_replace_callback('#<(img|source)\b[^>]*>#i', function ($m) use (&$cache, &$dirty) {
			$tag = $m[0];
			if (preg_match('/\swidth\s*=/i', $tag) || preg_match('/\sheight\s*=/i', $tag)) {
				return $tag;
			}
			$attr = 'img' === strtolower($m[1]) ? 'src' : 'srcset';
			if (!preg_match('/\s' . $attr . '\s*=\s*"([^"\s,]+)"/i', $tag, $s)) {
				return $tag;
			}
			$d = hr_local_img_dims($s[1], $cache, $dirty);
			if (!$d) {
				return $tag;
			}
			return preg_replace('#^<' . $m[1] . '\b#i', '<' . $m[1] . ' width="' . $d[0] . '" height="' . $d[1] . '"', $tag, 1);
		}, $part);
	}
	if ($dirty) {
		update_option('hr_ppc_img_dims', $cache, false);
	}
	return implode('', $parts);
}

add_action('template_redirect', function () {
	if (!is_admin() && hr_is_ppc_template_page()) {
		ob_start('hr_ppc_add_img_dims');
	}
}, 99);

// With width/height on the tag, an image whose CSS sets only its width keeps its shape. :where() has no
// weight, so every height the page CSS sets still wins.
add_action('wp_head', function () {
	if (hr_is_ppc_template_page()) {
		echo '<style id="hr-img-ratio">:where(img[width][height]){height:auto}</style>' . "\n";
	}
}, 2);

// PPC lead popup
add_action('wp_footer', function () {
	// Lab, clinic and diagnostic pages have their own popup (js/ppc-lab.js, js/ppc-clinic.js, js/ppc-diagnostic.js);
	// the Nepal partner page has no popup, its buttons go to the form at the top
	if ('' !== hr_ppc_page_key() && !in_array(hr_ppc_page_key(), array('lab', 'clinic', 'diagnostic', 'np'), true)) {
		get_template_part('templates/lead-popup', null, (array) apply_filters('hr_ppc_popup_args', array()));
	}
}, 5);

// PPC: dequeue unused assets (every temp-ppc-* page, pharmacy and partner included)
add_action('wp_enqueue_scripts', function () {
	if (!hr_is_ppc_page()) {
		return;
	}
	$key = hr_ppc_page_key();

	$dead_styles = array(
		'bootstrap',
		'common-theme',
		'roots_app',
		'main_style',
		'custom',
		'owl.carousal',
		'hr-header',
		'widget-image',
		'abha-card',
		'my-elements',
		'sf-font',
		'sf-footer',
		'elementor-frontend',
		'base-desktop',
		'base-mobile',
	);
	if (!is_admin_bar_showing()) {
		$dead_styles[] = 'dashicons'; // Only the admin bar uses it
	}
	foreach ($dead_styles as $handle) {
		wp_dequeue_style($handle);
	}

	$dead_scripts = array(
		'bootstrap',
		'owl.carousal',
		'my-element',
		'toggle-tabs',
		'abha-card',
		'hr-header',
		'hoverIntent',
		'elementor-frontend',
		'elementor-frontend-modules',
		'elementor-webpack-runtime', // Not an Elementor page
		'themo-js-foot', // Needs Bootstrap's tooltip
		'roots_main',    // Parent theme Elementor hook only
		'jquery',        // Only for HFE scroll-to-top
	);
	foreach ($dead_scripts as $handle) {
		wp_dequeue_script($handle);
	}

	$child = wp_scripts()->query('child-script', 'registered');
	if ($child) {
		$child->deps = array_values(array_diff($child->deps, array('jquery')));
	}

	// Page JS (pages with a PPC key; pharmacy and partner enqueue their own). Keep handle for inline settings
	$js = in_array($key, array('ke', 'ng', 'ke-meta'), true) ? '/js/ppc-shared.js' : '/js/ppc-' . $key . '.js';
	if ('' !== $key && file_exists(get_stylesheet_directory() . $js)) {
		wp_enqueue_script('ppc-' . $key, get_stylesheet_directory_uri() . $js, array(), hr_asset_version($js), array('in_footer' => true, 'strategy' => 'defer'));
	}
}, 1000);

// PPC: scripts to footer
add_action('wp_enqueue_scripts', function () {
	if (!hr_is_ppc_page()) {
		return;
	}
	$scripts = wp_scripts();

	$jquery = $scripts->query('jquery', 'registered');
	if ($jquery) {
		$jquery->deps = array_values(array_diff($jquery->deps, array('jquery-migrate')));
	}
	foreach (array('jquery', 'jquery-core', 'js.cookie', 'handl-utm-grabber') as $handle) {
		if ($scripts->query($handle, 'registered')) {
			$scripts->add_data($handle, 'group', 1); // 1 = footer
		}
	}

	if (wp_style_is('contact-form-7', 'enqueued')) {
		wp_dequeue_style('contact-form-7');
	}
}, 1001);

// PPC: inline CF7 CSS
add_action('wp_head', function () {
	if (!hr_is_ppc_page() || !defined('WPCF7_PLUGIN_DIR')) {
		return;
	}
	$css = hr_get_inline_css(WPCF7_PLUGIN_DIR . '/includes/css/styles.css');
	if ('' !== $css) {
		echo '<style id="contact-form-7-inline-css">' . hr_minify_css($css) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 51);

// Pharmacy and partner pages: their own CSS (printed last in <head>) and JS (deferred). Their templates add the JS settings.
function hr_ppc_own_assets()
{
	if (is_page_template(array('temp-ppc-pharma-google.php', 'temp-ppc-pharma-meta.php', 'temp-ppc-pharma-chatgpt.php'))) {
		return array('css' => '/css/pharma-ppc.css', 'js' => '/js/pharma-ppc.js', 'handle' => 'hr-pharma-ppc');
	}
	if (is_page_template('temp-ppc-partner-meta.php')) {
		return array('css' => '/css/ppc-partner.css', 'js' => '/js/ppc-partner.js', 'handle' => 'hr-partner-ppc');
	}
	return array();
}

add_action('wp_enqueue_scripts', function () {
	$assets = hr_ppc_own_assets();
	if ($assets && file_exists(get_stylesheet_directory() . $assets['js'])) {
		wp_enqueue_script($assets['handle'], get_stylesheet_directory_uri() . $assets['js'], array(), hr_asset_version($assets['js']), array('in_footer' => true, 'strategy' => 'defer'));
	}
}, 1000);

add_action('wp_head', function () {
	$assets = hr_ppc_own_assets();
	$css = $assets ? hr_get_inline_css(get_stylesheet_directory() . $assets['css']) : '';
	if ('' !== $css) {
		echo '<style id="' . esc_attr($assets['handle']) . '-css">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- theme file
	}
}, 9999);
 
// PPC: the small shared stylesheets are printed inline instead of <link> (no render-blocking request each),
// in the same place and order, so the cascade does not change. Their only url() values are data: URIs.
add_filter('style_loader_tag', function ($tag, $handle) {
	$inline = array(
		'hr-popup'       => '/css/popup.css',
		'hr-brand'       => '/css/brand.css',
		'hr-buttons'     => '/css/buttons.css',
		'hr-forms'       => '/css/forms.css',
		'hr-font-family' => '/css/font-family.css',
		'hr-faq'         => '/css/faq.css',
	);
	if (!isset($inline[$handle]) || !hr_is_ppc_page()) {
		return $tag;
	}
	$css = hr_get_inline_css(get_stylesheet_directory() . $inline[$handle]);
	if ('' === $css) {
		return $tag;
	}
	return '<style id="' . esc_attr($handle) . '-css">' . hr_minify_css($css) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- theme file
}, 10, 2);

// South Africa ads pages (temp-ppc-za-*.php): the shared PPC Form asks for the kind of hospital and uses South African words.
function hr_ppc_za_form($submit)
{
	add_filter('wpcf7_form_elements', function ($html) use ($submit) {
		if (false === strpos($html, 'hr-bed-options')) {
			return $html;
		}
		$kinds = array('Day hospital', 'Acute hospital', 'Psychiatric hospital', 'Sub-acute or rehab', 'Eye hospital');
		$buttons = '';
		foreach ($kinds as $i => $kind) {
			$buttons .= '<button type="button" class="hr-bed-option' . (4 === $i ? ' hr-bed-full' : '') . '" data-bed="' . esc_attr($kind) . '"><span>' . esc_html($kind) . '</span></button>';
		}
		$html = preg_replace('~<div class="hr-bed-options">.*?</div>~s', '<div class="hr-bed-options">' . $buttons . '</div>', $html, 1);
		return strtr($html, array(
			'How many beds does your hospital have?' => 'What kind of hospital is it?',
			'>Full name *<'                          => '>Your name<',
			'>Mobile number *<'                      => '>Cell number <small>(WhatsApp if you have it)</small><',
			'>Work email *<'                         => '>Email<',
			'>City *<'                               => '>Town or city<',
			'placeholder="Doctor/Hospital Name"'     => '',
			'placeholder="Your City"'                => '',
			'placeholder="you@hospital.com"'         => 'placeholder="you@hospital.co.za"',
			'value="Request my demo"'                => 'value="' . esc_attr($submit) . '"',
		));
	});
}
