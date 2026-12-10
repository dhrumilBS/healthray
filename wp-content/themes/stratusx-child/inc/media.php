<?php
// Healthray child theme: MEDIA
// Loaded by functions.php (section 9 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 9. MEDIA
// =============================================================================

// Eager-load first images
add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment, $size) {
	static $count = 0;
	$count++;
	if ($count < 4) {
		$attr['loading'] = 'eager';
		$attr['fetchpriority'] = 'high';
	}
	return $attr;
}, 10, 3);

// Alt/title from filename
add_action('add_attachment', function ($post_ID) {
	if (wp_attachment_is_image($post_ID)) {
		$my_image_title = get_post($post_ID)->post_title;
		$my_image_title = preg_replace('%\s*[_\s]+\s*%', ' ', $my_image_title);
		$my_image_title = ucwords($my_image_title);

		update_post_meta($post_ID, '_wp_attachment_image_alt', $my_image_title);
		wp_update_post(array(
			'ID' => $post_ID,
			'post_title' => $my_image_title,
		));
	}
});
