<?php
/**
 * 404 Not Found. Design and links: templates/error-page.php (shared with 410.php).
 */
get_template_part('templates/error-page', null, array(
	'code'    => '404',
	'eyebrow' => 'Page not found',
	'title'   => 'We couldn\'t find that page',
	'text'    => 'The link may be old, or the page may have moved. Go back to the home page, or book a free demo with our team.',
));
