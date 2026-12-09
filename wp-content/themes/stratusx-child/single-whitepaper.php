<?php
/**
 * Single whitepaper, in the same style as the Whitepaper Library and the Events pages.
 *
 *   1. Hero: breadcrumb, title, summary, PDF facts, download + demo buttons, cover image
 *   2. Why it matters: the why_choose cards
 *   3. Download: the gated "Whitepaper Form" (CF7 61816). It is rendered inside the loop so CF7
 *      submits this whitepaper as the container post; hr_whitepaper_feedback_response() then
 *      returns its PDF and js/script.js starts the download.
 *   4. How Healthray fits: the text_image rows
 *   5. Trust: Elementor templates 25539 (customer logos, stats) and 62278 (badges, data security)
 *   6. The demo CTA band
 * Styles: css/whitepaper.css (.wpaper-single). Data: lib/whitepaper-helpers.php.
 *
 * @package stratusx-child
 */

$wp_id       = get_the_ID();
$wp_item     = hr_whitepaper_data( $wp_id );
$wp_pdf      = $wp_item ? $wp_item['pdf'] : array();
$archive_url = get_post_type_archive_link( 'whitepaper' );
$contact_url = hr_whitepapers_contact_url();
$wp_meta     = function ( $key ) use ( $wp_id ) {
	return trim( (string) get_post_meta( $wp_id, $key, true ) );
};

$hero_title = $wp_meta( 'hero_title' ) ?: get_the_title();
$hero_btn   = $wp_meta( 'hero_btn_text' ) ?: 'Download Free Whitepaper';
$why_rows   = hr_whitepaper_rows( $wp_id, 'why_choose' );
$fit_rows   = hr_whitepaper_rows( $wp_id, 'text_image' );
?>
<main class="wpaper-page wpaper-single">
	<header class="wpaper-shero">
		<div class="container">
			<div class="wpaper-shero__grid<?= has_post_thumbnail() ? '' : ' wpaper-shero__grid--solo'; ?>">
				<div class="wpaper-shero__copy">
					<nav class="wpaper-crumbs" aria-label="Breadcrumb">
						<ol>
							<li><a href="<?= esc_url( $archive_url ); ?>">Whitepapers</a></li>
							<li><span aria-current="page"><?= esc_html( get_the_title() ); ?></span></li>
						</ol>
					</nav>
					<span class="wpaper-eyebrow"><?= hr_whitepaper_icon( 'file-text', 15 ); ?> Free whitepaper</span>
					<h1 class="wpaper-shero__title"><?= wp_kses_post( $hero_title ); ?></h1>
					<div class="wpaper-shero__lead"><?= wp_kses_post( wpautop( get_post_field( 'post_content', $wp_id ) ) ); ?></div>

					<ul class="wpaper-facts">
						<?php if ( $wp_pdf ) : ?>
							<li><?= hr_whitepaper_icon( 'file-text', 16 ); ?> PDF<?= $wp_pdf['size_label'] ? ' &middot; ' . esc_html( $wp_pdf['size_label'] ) : ''; ?></li>
						<?php endif; ?>
						<li><?= hr_whitepaper_icon( 'calendar', 16 ); ?> <?= esc_html( get_the_date( 'F Y' ) ); ?></li>
						<li><?= hr_whitepaper_icon( 'unlock', 16 ); ?> Free download</li>
					</ul>

					<div class="wpaper-shero__actions">
						<a class="wpaper-btn wpaper-btn--primary" href="#downloadForm"><?= hr_whitepaper_icon( 'download', 16 ); ?> <?= esc_html( $hero_btn ); ?></a>
						<a class="wpaper-btn wpaper-btn--ghost hr-cta-btn" data-hr-popup="hrDemoPopup" href="<?= esc_url( $contact_url ); ?>">Book a free demo</a>
					</div>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="wpaper-shero__cover">
						<?= get_the_post_thumbnail( $wp_id, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<?php if ( $why_rows ) : ?>
		<section class="wpaper-section wpaper-why" aria-labelledby="wpaper-why-title">
			<div class="container">
				<div class="wpaper-section-head wpaper-section-head--center">
					<div class="wpaper-section-head__text">
						<span class="wpaper-label">Why it matters</span>
						<h2 class="wpaper-section-title" id="wpaper-why-title"><?= wp_kses_post( $wp_meta( 'why_choose_title' ) ?: 'What you will learn' ); ?></h2>
						<?php if ( $wp_meta( 'why_choose_text' ) ) : ?>
							<p class="wpaper-section-lead"><?= wp_kses_post( $wp_meta( 'why_choose_text' ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<ul class="wpaper-why__grid">
					<?php foreach ( $why_rows as $row ) : ?>
						<li class="wpaper-why__card">
							<?php if ( $row['icon'] ) : ?><span class="wpaper-why__icon" aria-hidden="true"><?= $row['icon']; // Raw SVG from the editor. ?></span><?php endif; ?>
							<h3><?= esc_html( $row['title'] ); ?></h3>
							<p><?= wp_kses_post( $row['text'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<section class="wpaper-section wpaper-get" id="downloadForm" aria-labelledby="wpaper-get-title">
		<div class="container">
			<div class="wpaper-get__grid">
				<div class="wpaper-get__copy">
					<span class="wpaper-label">Free download</span>
					<h2 class="wpaper-section-title" id="wpaper-get-title">Get your free copy</h2>
					<p class="wpaper-section-lead">Fill in the form and the PDF of &ldquo;<?= esc_html( get_the_title() ); ?>&rdquo; downloads straight away.</p>
					<ul class="wpaper-get__points">
						<li><?= hr_whitepaper_icon( 'check', 16 ); ?> No cost, no payment details</li>
						<li><?= hr_whitepaper_icon( 'check', 16 ); ?> Instant PDF download<?= $wp_pdf && $wp_pdf['size_label'] ? ' (' . esc_html( $wp_pdf['size_label'] ) . ')' : ''; ?></li>
						<li><?= hr_whitepaper_icon( 'check', 16 ); ?> Written by the Healthray team</li>
					</ul>
				</div>
				<div class="wpaper-get__card">
					<div class="whitepaper-form-wrapper form-wrapper" data-form-id="<?= (int) hr_whitepaper_form_id(); ?>" data-post-id="<?= (int) $wp_id; ?>" data-nonce="<?= esc_attr( wp_create_nonce( 'whitepaper_pdf_nonce' ) ); ?>">
						<?php
						while ( have_posts() ) {
							the_post();
							echo do_shortcode( '[contact-form-7 id="e99fa6d" title="Whitepaper Form"]' );
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $fit_rows || $wp_meta( 'text_image_title' ) ) : ?>
		<section class="wpaper-section wpaper-fit" aria-labelledby="wpaper-fit-title">
			<div class="container">
				<div class="wpaper-fit__grid">
					<div class="wpaper-fit__head">
						<span class="wpaper-label">How Healthray helps</span>
						<h2 class="wpaper-section-title" id="wpaper-fit-title"><?= wp_kses_post( $wp_meta( 'text_image_title' ) ); ?></h2>
						<?php if ( $wp_meta( 'text_image_text' ) ) : ?>
							<p class="wpaper-section-lead"><?= wp_kses_post( $wp_meta( 'text_image_text' ) ); ?></p>
						<?php endif; ?>
						<?php if ( $wp_meta( 'text_image_note' ) ) : ?>
							<p class="wpaper-fit__note"><?= hr_whitepaper_icon( 'check', 16 ); ?> <?= wp_kses_post( $wp_meta( 'text_image_note' ) ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( $fit_rows ) : ?>
						<ul class="wpaper-fit__list">
							<?php foreach ( $fit_rows as $row ) : ?>
								<li>
									<?php if ( $row['icon'] ) : ?><span class="wpaper-fit__icon" aria-hidden="true"><?= $row['icon']; ?></span><?php endif; ?>
									<div>
										<h3><?= esc_html( $row['title'] ); ?></h3>
										<p><?= wp_kses_post( $row['text'] ); ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<div class="wpaper-trust">
		<?= do_shortcode( '[elementor-template id="25539"]' ); ?>
		<?= do_shortcode( '[elementor-template id="62278"]' ); ?>
	</div>

	<section class="wpaper-section wpaper-section--cta" aria-labelledby="wpaper-cta-title">
		<div class="container">
			<div class="wpaper-cta">
				<div class="wpaper-cta__content">
					<span class="wpaper-eyebrow wpaper-eyebrow--on-dark">From insight to action</span>
					<h2 class="wpaper-cta__title" id="wpaper-cta-title">Put these insights to work in your hospital</h2>
					<p class="wpaper-cta__text">Book a free, personalised walkthrough of Healthray&rsquo;s AI-powered, ABDM-compliant hospital management system for hospitals, clinics, labs and pharmacies.</p>
					<ul class="wpaper-cta__points">
						<li>ABDM Compliant</li>
						<li>Fast Go-Live</li>
						<li>Dedicated Support</li>
					</ul>
				</div>
				<div class="wpaper-cta__actions">
					<a class="wpaper-btn wpaper-btn--light hr-cta-btn" data-hr-popup="hrDemoPopup" href="<?= esc_url( $contact_url ); ?>">Book a Free Demo <?= hr_whitepaper_icon( 'arrow-right', 16 ); ?></a>
					<a class="wpaper-btn wpaper-btn--outline-light" href="<?= esc_url( $contact_url ); ?>">Contact Our Team</a>
				</div>
			</div>
		</div>
	</section>
</main>
