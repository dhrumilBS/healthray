<?php
/**
 * 410 Gone: the page was removed on purpose (list in gone-urls-list.php). Loaded by
 * load_custom_410_template() in functions.php. Design and links: templates/error-page.php (shared with 404.php).
 */
status_header(410);
nocache_headers();

// Title "Page removed" and noindex in <head>: hr_410_title() and the wp_head hook in functions.php.
get_template_part('templates/error-page', null, array(
	'code'    => '410',
	'eyebrow' => 'Page removed',
	'title'   => 'This page has been removed',
	'text'    => 'We took this page down for good, so it will not come back. Go back to the home page, or book a free demo with our team.',
));
