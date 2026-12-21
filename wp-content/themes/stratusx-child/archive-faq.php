<?php
/**
 * FAQ index (/faqs/): one card per FAQ topic, same design as the single FAQ pages.
 * Styles: css/single-faq.css (enqueued in inc/assets.php for the FAQ archive and single FAQs).
 *
 * @package stratusx-child
 */

$faq_query = new WP_Query(array(
	'post_type'      => 'faq',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
	'no_found_rows'  => true,
));

$topics = array();
$total  = 0;
while ($faq_query->have_posts()) {
	$faq_query->the_post();
	$items = json_decode((string) get_post_meta(get_the_ID(), 'faqs_object', true), true);
	$count = is_array($items) ? count($items) : 0;
	$total += $count;
	$topics[] = array(
		'title' => get_the_title(),
		'link'  => get_permalink(),
		'desc'  => wp_trim_words(get_the_excerpt(), 26),
		'count' => $count,
	);
}
wp_reset_postdata();
?>
<section class="sfq-hero">
	<div class="container">
		<span class="sfq-eyebrow">Help Center<?php if ($total) { ?> &middot; <?php echo (int) $total; ?> answers<?php } ?></span>
		<h1>Frequently Asked <span>Questions</span></h1>
		<div class="sfq-lead"><p>Straight answers about Healthray software for hospitals, clinics, labs and pharmacies: features, setup, support, pricing and data safety. Pick a topic below.</p></div>
	</div>
</section>

<section class="sfq-main">
	<div class="container">
		<?php if ($topics) { ?>
			<div class="sfq-topics">
				<?php foreach ($topics as $t) { ?>
					<a class="sfq-card" href="<?php echo esc_url($t['link']); ?>">
						<?php if ($t['count']) { ?><span class="sfq-card-count"><?php echo (int) $t['count']; ?> questions</span><?php } ?>
						<h2><?php echo esc_html($t['title']); ?></h2>
						<p><?php echo esc_html($t['desc']); ?></p>
						<span class="sfq-card-link">View answers <span aria-hidden="true">&rarr;</span></span>
					</a>
				<?php } ?>
			</div>
		<?php } ?>

		<div class="sfq-cta">
			<div>
				<h3>Still have questions?</h3>
				<p>Talk to the Healthray team for a walkthrough matched to your hospital, clinic or lab.</p>
			</div>
			<div class="sfq-cta-actions">
				<a class="sfq-btn" href="<?php echo esc_url(defined('HR_HEADER_DEMO_URL') ? HR_HEADER_DEMO_URL : '#demo'); ?>">Book a Demo</a>
				<a class="sfq-btn is-ghost" href="tel:+919714874435">+91-971-487-4435</a>
			</div>
		</div>
	</div>
</section>
