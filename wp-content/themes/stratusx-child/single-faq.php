<section class="sec-padded hero-section blog-hero">
	<div class="container">
		<div class="heading text-center">
			<h1> <?php the_title(); ?> FAQ </h1>
			<?php if (get_the_content()) {
				echo "<p>";
				the_content();
				echo "</p>";
			} ?>
		</div>
	</div>
</section>

<section class="sec-padded faq-section ">
	<div class="container">
		<?php
		$faq_json = get_field('faqs_object');
		$faqs = json_decode($faq_json, true);
		?>
		<div class="faq-intro text-center mb-5">
			<h2 class="section-title text-primary"> <?= get_field('faq_title'); ?> </h2>
			<p class="faq-description"> <?= get_field('faq_text'); ?> </p>
		</div>

		<?php hr_faq_list(array_map(function ($f) { return array('q' => $f['question'], 'html' => $f['answer']); }, is_array($faqs) ? $faqs : array()), 'hr-faq-post'); ?>
	</div>
</section>


<?php
$current_id = get_the_ID();
$terms = wp_get_post_terms($current_id, 'faq_category', ['fields' => 'ids']);

$related_query = new WP_Query([
	'post_type' => 'faq', // ← your CPT slug
	'posts_per_page' => 4,
	'post_status' => 'publish',
]);
?>


<?php if ($related_query->have_posts()): ?>
	<style>
		.sfaq-related { max-width: 860px; margin: 0 auto; padding: 40px 24px; }
		.bf-related-faq-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
		.bf-related-faq-header h2 { font-size: 22px; font-weight: 700; }
		.bf-related-faq-header a { font-size: 14px; color: #4f46e5; text-decoration: none; }
		.sfaq-masonry { display: grid; grid-template-columns: repeat(4, 1fr); column-gap: 16px; }
		.sfaq-masonry .sfaq { break-inside: avoid; background: #fff; border: 1px solid #e2e2ec; border-radius: var(--hr-radius-soft); margin-bottom: 16px; overflow: hidden; transition: .25s; }
		.sfaq-masonry .sfaq:hover { border-color: #c7d2fe; transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0, 0, 0, .08); }
		.sfaq-masonry .sfaq-head { padding: 18px; display: flex; align-items: center; gap: 10px; }
		.sfaq-masonry .sfaq-num { width: 28px; height: 28px; border-radius: var(--hr-radius-xs); background: #f2f2f7; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; }
		.sfaq-masonry .sfaq-head .sfaq-q { flex: 1; font-size: 15px; margin: 0; }
		.sfaq-masonry .sfaq-count { font-size: 11px; background: #f2f2f7; border: 1px solid #e2e2ec; padding: 2px 8px; border-radius: 100px; }
		.sfaq-masonry .sfaq-body { padding: 0 18px 18px; font-size: 14px; color: #4a4a65; line-height: 1.6; }
		.sfaq-masonry .sfaq-link { display: inline-block; font-size: 13px; color: #4f46e5; text-decoration: none; }
		@media screen and (max-width: 1200px) {
			.sfaq-masonry { grid-template-columns: repeat(2, 1fr); }		
		}

		@media screen and (max-width: 768px) {
			.sfaq-masonry { grid-template-columns: repeat(1, 1fr); }		
		}
	</style>
	<section class="sec-padded">
		<div class="container">
			<div class="bf-related-faq-header">
				<h2>Related FAQs</h2>
				<a href="/faqs/">View all FAQs</a>
			</div>

			<div class="sfaq-masonry">
					<?php while ($related_query->have_posts()):
						$related_query->the_post(); ?>
					<div class="sfaq">
						<div class="sfaq-head">
							<h3 class="sfaq-q"><?php the_title(); ?></h3>
						</div>
						<div class="sfaq-body"> <?= wp_trim_words(get_the_excerpt(), 20); ?> <a class="sfaq-link" href="<?php the_permalink(); ?>"> View Q&A </a> </div>
					</div>
					<?php endwhile; ?>
			</div>
		</div>
	</section>
		<?php wp_reset_postdata();
endif; ?>