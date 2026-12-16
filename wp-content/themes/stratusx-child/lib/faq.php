<?php

/**
 * Shared FAQ list: the same design and behaviour on every page (the /customers/ page's FAQ).
 *
 * Styles: css/faq.css (loaded on every page, handle hr-faq). Behaviour: js/script.js initFaqLists()
 * (first answer open, one open at a time). Each page keeps its own FAQ section and heading; only the
 * list of questions uses this component. FAQPage schema keeps coming from the page's healthray_*_faq_items().
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

add_action('wp_enqueue_scripts', function () {
	$ver = function_exists('hr_asset_version') ? hr_asset_version('/css/faq.css') : null;
	wp_enqueue_style('hr-faq', get_stylesheet_directory_uri() . '/css/faq.css', array(), $ver);
}, 1000);

/**
 * Print a FAQ list.
 *
 * @param array  $items Each: array('q' => question, 'a' => answer text) with optional
 *                      'html' (answer as HTML, replaces 'a') or 'more' (HTML added after the answer),
 *                      and 'attrs' (extra <details> attributes, e.g. array('class' => 'more', 'data-until' => '2027-01-04')).
 * @param string $name  Shared <details name> (native one-open-at-a-time). Unique per list on a page.
 * @param string $class Extra classes on the list, e.g. 'is-dark' on a dark section.
 */
function hr_faq_list($items, $name = 'hr-faq', $class = '')
{
	if (empty($items) || ! is_array($items)) {
		return;
	}
	echo '<div class="hr-fq-list' . ('' !== $class ? ' ' . esc_attr($class) : '') . '">';
	foreach (array_values($items) as $i => $item) {
		$q = isset($item['q']) ? $item['q'] : (isset($item['question']) ? $item['question'] : '');
		if ('' === $q) {
			continue;
		}
		if (! empty($item['html'])) {
			$answer = wpautop(wp_kses_post($item['html']));
		} else {
			$a      = isset($item['a']) ? $item['a'] : (isset($item['answer']) ? $item['answer'] : '');
			$answer = '<p>' . esc_html($a) . (! empty($item['more']) ? ' ' . wp_kses_post($item['more']) : '') . '</p>';
		}
		$attrs = '';
		if (! empty($item['attrs']) && is_array($item['attrs'])) {
			foreach ($item['attrs'] as $attr => $value) {
				$attrs .= ' ' . esc_attr($attr) . '="' . esc_attr($value) . '"';
			}
		}
		printf(
			'<details name="%1$s"%2$s><summary>%3$s</summary><div class="hr-fq-a">%4$s</div></details>',
			esc_attr($name),
			(0 === $i ? ' open' : '') . $attrs,
			esc_html($q),
			$answer // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above
		);
	}
	echo '</div>';
}
