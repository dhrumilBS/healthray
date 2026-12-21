<?php
/**
 * Single FAQ (/faqs/<slug>/): hero, numbered question cards in two columns, CTA, related FAQs.
 * Styles: css/single-faq.css (enqueued in inc/assets.php on is_singular('faq')).
 *
 * @package stratusx-child
 */

$faqs      = json_decode((string) get_field('faqs_object'), true);
$faq_items = array();
foreach (is_array($faqs) ? $faqs : array() as $f) {
	if (! empty($f['question'])) {
		$faq_items[] = array('q' => $f['question'], 'a' => isset($f['answer']) ? $f['answer'] : '');
	}
}
$faq_total = count($faq_items);
?>
<section class="sfq-hero">
	<div class="container">
		<span class="sfq-eyebrow">FAQ<?php if ($faq_total) { ?> &middot; <?php echo (int) $faq_total; ?> questions<?php } ?></span>
		<h1><?php the_title(); ?> <span>FAQ</span></h1>
		<?php if (get_the_content()) { ?>
			<div class="sfq-lead"><?php the_content(); ?></div>
		<?php } ?>
	</div>
</section>

<section class="sfq-main">
	<div class="container">
		<?php if (get_field('faq_title') || get_field('faq_text')) { ?>
			<div class="sfq-intro">
				<?php if (get_field('faq_title')) { ?><h2><?php echo wp_kses_post(get_field('faq_title')); ?></h2><?php } ?>
				<?php if (get_field('faq_text')) { ?><p><?php echo wp_kses_post(get_field('faq_text')); ?></p><?php } ?>
			</div>
		<?php } ?>

		<?php if ($faq_total) {
			// Two balanced columns; one shared <details name> keeps one answer open on the page.
			$cols = array_chunk($faq_items, (int) ceil($faq_total / 2), true);
			echo '<div class="sfq-grid">';
			foreach ($cols as $col) {
				echo '<div class="sfq-col">';
				foreach ($col as $i => $item) {
					printf(
						'<details class="sfq-item" name="sfq"%1$s><summary><span class="sfq-num">%2$02d</span><span class="sfq-q">%3$s</span><span class="sfq-icon" aria-hidden="true"></span></summary><div class="sfq-a">%4$s</div></details>',
						0 === $i ? ' open' : '',
						$i + 1,
						esc_html($item['q']),
						wpautop(wp_kses_post($item['a'])) // phpcs:ignore WordPress.Security.EscapeOutput -- kses above
					);
				}
				echo '</div>';
			}
			echo '</div>';
		} ?>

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

<?php
$related_query = new WP_Query(array(
	'post_type'      => 'faq',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => array(get_the_ID()),
	'no_found_rows'  => true,
));
if ($related_query->have_posts()) : ?>
	<section class="sfq-related">
		<div class="container">
			<div class="sfq-related-head">
				<h2>Related FAQs</h2>
				<a href="/faqs/">View all FAQs <span aria-hidden="true">&rarr;</span></a>
			</div>
			<div class="sfq-related-grid">
				<?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
					<a class="sfq-card" href="<?php the_permalink(); ?>">
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p>
						<span class="sfq-card-link">View Q&amp;A <span aria-hidden="true">&rarr;</span></span>
					</a>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
<?php wp_reset_postdata();
endif;
