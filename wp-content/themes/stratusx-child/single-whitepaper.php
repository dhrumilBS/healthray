<?php
/**
 * Single whitepaper.
 *
 * Rebuilt on the .wpaper-page design system shared with archive-whitepaper.php
 * and template-parts/whitepaper-card.php (css/whitepaper.css), so the library
 * and each whitepaper read as one set. The shared card partial powers the
 * "More whitepapers" grid, and the hero/sections/CTA reuse the same eyebrow,
 * buttons, section heads and navy CTA band as the archive.
 *
 * Content is read from the "WhitePaper Meta" ACF fields exactly as before,
 * through lib/whitepaper-helpers.php:
 *   hero_title, post content / hero_text, hero_btn_text, why_choose*,
 *   text_image*, text_image_note, whitepaper_pdf and the featured image.
 *
 * The gated download is unchanged. The Contact Form 7 form (hash e99fa6d,
 * numeric 61816) is rendered inside the loop so CF7 submits this whitepaper as
 * the container post; hr_whitepaper_feedback_response() returns the PDF with
 * the submit response and js/script.js (WHITEPAPER_FORM_ID + the
 * .whitepaper-form-wrapper data-* attributes) opens it. Those hooks are kept
 * verbatim; only the surrounding layout changed.
 *
 * @package stratusx-child
 */

while ( have_posts() ) :
	the_post();

	$wp_id       = get_the_ID();
	$data        = hr_whitepaper_data( $wp_id );
	$pdf         = isset( $data['pdf'] ) ? $data['pdf'] : array();
	$cover_id    = isset( $data['image_id'] ) ? (int) $data['image_id'] : 0;
	$topic       = isset( $data['topic'] ) ? $data['topic'] : '';
	$title_text  = isset( $data['title_text'] ) ? $data['title_text'] : get_the_title();

	$hero_title  = get_field( 'hero_title' );
	$hero_title  = ( '' !== trim( (string) wp_strip_all_tags( $hero_title ) ) ) ? $hero_title : get_the_title();
	$hero_btn    = get_field( 'hero_btn_text' );
	$hero_btn    = $hero_btn ? $hero_btn : 'Get the Free Whitepaper';

	$hero_lead   = get_the_content();
	if ( '' === trim( wp_strip_all_tags( $hero_lead ) ) ) {
		$hero_lead = (string) get_field( 'hero_text' );
	}
	// render blocks (strips the wp: delimiter comments) before paragraphing.
	$hero_lead   = wpautop( do_blocks( $hero_lead ) );

	$why_title   = get_field( 'why_choose_title' );
	$why_text    = get_field( 'why_choose_text' );
	$why_rows    = hr_whitepaper_rows( $wp_id, 'why_choose' );

	$ti_title    = get_field( 'text_image_title' );
	$ti_text     = get_field( 'text_image_text' );
	$ti_note     = get_field( 'text_image_note' );
	$ti_rows     = hr_whitepaper_rows( $wp_id, 'text_image' );

	$archive_url = get_post_type_archive_link( 'whitepaper' );
	$contact_url = hr_whitepapers_contact_url();
	?>
<main class="wpaper-page wpaper-single">

	<section class="wpaper-single-hero" aria-labelledby="wpaper-single-title">
		<div class="container">
			<nav class="wpaper-crumbs" aria-label="Breadcrumb">
				<ol>
					<li><a href="<?= esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?= esc_url( $archive_url ); ?>">Whitepapers</a></li>
					<li><span aria-current="page"><?= esc_html( $title_text ); ?></span></li>
				</ol>
			</nav>

			<div class="wpaper-single-hero__grid">
				<div class="wpaper-single-hero__copy">
					<span class="wpaper-eyebrow"><?= hr_whitepaper_icon( 'file-text', 15 ); ?> <?= $topic ? esc_html( $topic ) : 'Whitepaper'; ?></span>
					<h1 class="wpaper-single-hero__title" id="wpaper-single-title"><?= wp_kses_post( $hero_title ); ?></h1>

					<?php if ( '' !== trim( wp_strip_all_tags( (string) $hero_lead ) ) ) : ?>
						<div class="wpaper-single-hero__lead"><?= wp_kses_post( $hero_lead ); ?></div>
					<?php endif; ?>

					<ul class="wpaper-single-hero__meta" aria-label="Whitepaper details">
						<li><?= hr_whitepaper_icon( 'calendar', 16 ); ?> <time datetime="<?= esc_attr( $data['date_iso'] ); ?>"><?= esc_html( $data['date_label'] ); ?></time></li>
						<?php if ( $pdf ) : ?>
							<li><?= hr_whitepaper_icon( 'file-text', 16 ); ?> PDF<?php if ( ! empty( $pdf['size_label'] ) ) : ?> <span aria-hidden="true">&middot;</span> <?= esc_html( $pdf['size_label'] ); ?><?php endif; ?></li>
						<?php endif; ?>
						<li><?= hr_whitepaper_icon( 'download', 16 ); ?> Instant download</li>
					</ul>

					<div class="wpaper-single-hero__actions">
						<a class="wpaper-btn wpaper-btn--primary" href="#downloadForm"><?= esc_html( $hero_btn ); ?> <?= hr_whitepaper_icon( 'arrow-down', 16 ); ?></a>
						<a class="wpaper-btn wpaper-btn--ghost" href="<?= esc_url( $archive_url ); ?>">Browse the library</a>
					</div>
				</div>

				<div class="wpaper-single-hero__visual">
					<div class="wpaper-single-hero__cover">
						<?php if ( $cover_id ) : ?>
							<?= wp_get_attachment_image(
								$cover_id,
								'medium_large',
								false,
								array(
									'class'    => 'wpaper-single-hero__img',
									'alt'      => esc_attr( $title_text ),
									'loading'  => 'eager',
									'decoding' => 'async',
									'sizes'    => '(max-width: 991px) 80vw, 440px',
								)
							); ?>
						<?php else : ?>
							<span class="wpaper-single-hero__placeholder"><?= hr_whitepaper_icon( 'file-text', 64 ); ?></span>
						<?php endif; ?>

						<?php if ( $pdf ) : ?>
							<span class="wpaper-single-hero__badge"><?= hr_whitepaper_icon( 'file-text', 14 ); ?> PDF<?php if ( ! empty( $pdf['size_label'] ) ) : ?> <span aria-hidden="true">&middot;</span> <?= esc_html( $pdf['size_label'] ); ?><?php endif; ?></span>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $why_rows || $why_title || $why_text ) : ?>
		<section class="wpaper-section wpaper-highlights" aria-labelledby="wpaper-why-title">
			<div class="container">
				<div class="wpaper-section-head wpaper-section-head--center">
					<div class="wpaper-section-head__text">
						<span class="wpaper-eyebrow"><?= hr_whitepaper_icon( 'layers', 15 ); ?> Inside this whitepaper</span>
						<?php if ( $why_title ) : ?><h2 class="wpaper-section-title" id="wpaper-why-title"><?= esc_html( $why_title ); ?></h2><?php endif; ?>
						<?php if ( $why_text ) : ?><p class="wpaper-section-lead"><?= esc_html( $why_text ); ?></p><?php endif; ?>
					</div>
				</div>

				<?php if ( $why_rows ) : ?>
					<ul class="wpaper-feature-grid">
						<?php foreach ( $why_rows as $row ) : ?>
							<li class="wpaper-feature">
								<?php $svg = hr_whitepaper_svg( $row['icon'] ); ?>
								<?php if ( $svg ) : ?><span class="wpaper-feature__icon"><?= $svg; ?></span><?php endif; ?>
								<?php if ( $row['title'] ) : ?><h3 class="wpaper-feature__title"><?= esc_html( $row['title'] ); ?></h3><?php endif; ?>
								<?php if ( $row['text'] ) : ?><p class="wpaper-feature__text"><?= esc_html( $row['text'] ); ?></p><?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="wpaper-section wpaper-download" id="downloadForm" aria-labelledby="wpaper-download-title">
		<div class="container">
			<div class="wpaper-form">
				<div class="wpaper-form__aside">
					<span class="wpaper-eyebrow"><?= hr_whitepaper_icon( 'unlock', 15 ); ?> Free download</span>
					<h2 class="wpaper-form__title" id="wpaper-download-title">Get your free copy</h2>
					<p class="wpaper-form__text">Fill in the form and we&rsquo;ll open <strong><?= esc_html( $title_text ); ?></strong> for you straight away &mdash; no waiting on email.</p>

					<ul class="wpaper-form__points">
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>Instant PDF &mdash; opens in your browser</span></li>
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>Written by the Healthray research team</span></li>
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>No spam &mdash; we only send what you ask for</span></li>
					</ul>

					<?php if ( $pdf && ! empty( $pdf['size_label'] ) ) : ?>
						<p class="wpaper-form__filemeta"><?= hr_whitepaper_icon( 'file-text', 15 ); ?> <span>PDF <span aria-hidden="true">&middot;</span> <?= esc_html( $pdf['size_label'] ); ?></span></p>
					<?php endif; ?>
				</div>

				<div class="wpaper-form__card">
					<?php
					// Rendered inside the loop so Contact Form 7 submits this whitepaper as the
					// form's container post, which hr_whitepaper_feedback_response() uses to
					// return the right PDF. The data-* attributes and classes are the contract
					// js/script.js relies on - do not rename them.
					?>
					<div class="whitepaper-form-wrapper form-wrapper wpaper-form__cf7" data-form-id="61816" data-post-id="<?= esc_attr( $wp_id ); ?>" data-nonce="<?= esc_attr( wp_create_nonce( 'whitepaper_pdf_nonce' ) ); ?>">
						<?= do_shortcode( '[contact-form-7 id="e99fa6d" title="Whitepaper Form"]' ); ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $ti_rows || $ti_title || $ti_text ) : ?>
		<section class="wpaper-section wpaper-why" aria-labelledby="wpaper-ti-title">
			<div class="container">
				<div class="wpaper-why__grid">
					<div class="wpaper-why__copy">
						<?php if ( $ti_title ) : ?><h2 class="wpaper-section-title" id="wpaper-ti-title"><?= esc_html( $ti_title ); ?></h2><?php endif; ?>
						<?php if ( $ti_text ) : ?><p class="wpaper-why__lead"><?= esc_html( $ti_text ); ?></p><?php endif; ?>

						<?php if ( $ti_rows ) : ?>
							<ul class="wpaper-why__list">
								<?php foreach ( $ti_rows as $row ) : ?>
									<li class="wpaper-why__item">
										<?php $svg = hr_whitepaper_svg( $row['icon'] ); ?>
										<?php if ( $svg ) : ?><span class="wpaper-why__icon"><?= $svg; ?></span><?php endif; ?>
										<div class="wpaper-why__item-body">
											<?php if ( $row['title'] ) : ?><h3 class="wpaper-why__item-title"><?= esc_html( $row['title'] ); ?></h3><?php endif; ?>
											<?php if ( $row['text'] ) : ?><p class="wpaper-why__item-text"><?= esc_html( $row['text'] ); ?></p><?php endif; ?>
										</div>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( $ti_note ) : ?>
							<p class="wpaper-why__note"><?= hr_whitepaper_icon( 'check-circle', 20 ); ?> <span><?= esc_html( $ti_note ); ?></span></p>
						<?php endif; ?>
					</div>

					<div class="wpaper-why__visual">
						<div class="wpaper-why__card">
							<?php if ( $cover_id ) : ?>
								<?= wp_get_attachment_image(
									$cover_id,
									'medium_large',
									false,
									array(
										'class'    => 'wpaper-why__img',
										'alt'      => '',
										'loading'  => 'lazy',
										'decoding' => 'async',
										'sizes'    => '(max-width: 991px) 90vw, 420px',
									)
								); ?>
							<?php else : ?>
								<span class="wpaper-why__placeholder"><?= hr_whitepaper_icon( 'file-text', 56 ); ?></span>
							<?php endif; ?>
							<a class="wpaper-btn wpaper-btn--primary wpaper-btn--block wpaper-why__download" href="#downloadForm"><?= hr_whitepaper_icon( 'download', 16 ); ?> <?= esc_html( $hero_btn ); ?></a>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// Awards / recognition and the "How we protect your data" security & compliance
	// section are shared brand blocks (Elementor templates) shown on every whitepaper,
	// so the trust signals stay identical across the site and are maintained in one place.
	?>
	<div class="wpaper-embed wpaper-embed--awards"><?php echo do_shortcode( '[elementor-template id="62278"]' ); ?></div>
	<!-- Security & compliance: native rebuild of the former "How we protect your data" block.
	     Content only (the page's final CTA is the single call to action); no Elementor, no shortcodes. -->
	<section class="wpaper-section wpaper-security" aria-labelledby="wpaper-security-title">
		<div class="container">
			<div class="wpaper-security__grid">
				<div class="wpaper-security__intro">
					<span class="wpaper-eyebrow"><?= hr_whitepaper_icon( 'lock', 15 ); ?> Security &amp; compliance</span>
					<h2 class="wpaper-section-title" id="wpaper-security-title">How we protect your data</h2>
					<p class="wpaper-security__lead">Patient data security is built into every layer of Healthray. We follow India&rsquo;s Digital Personal Data Protection (DPDP) Act, 2023 and ABDM&rsquo;s data-sharing rules, and align with international frameworks such as HIPAA and GDPR &mdash; so your teams can share records safely across departments and locations.</p>
					<ul class="wpaper-security__points">
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>Encrypted in transit and at rest</span></li>
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>Secure cloud storage with regular backups</span></li>
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>Multi-factor authentication on every login</span></li>
						<li><?= hr_whitepaper_icon( 'check-circle', 18 ); ?> <span>Role-based access &mdash; never shared without consent</span></li>
					</ul>
				</div>
				<div class="wpaper-security__standards">
					<h3 class="wpaper-security__sub">Standards &amp; frameworks</h3>
					<ul class="wpaper-compliance-grid">
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>DPDP Act 2023</b><small>India&rsquo;s data-protection law</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>ABDM</b><small>National health-data rules</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>HIPAA</b><small>Healthcare data privacy</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>GDPR</b><small>EU data protection</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>SOC 2</b><small>AICPA security controls</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>ISO/IEC 27001</b><small>Information security</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'shield-check', 20 ); ?></span><span class="wpaper-compliance__text"><b>ISO 22301</b><small>Business continuity</small></span></li>
						<li class="wpaper-compliance"><span class="wpaper-compliance__icon"><?= hr_whitepaper_icon( 'server', 20 ); ?></span><span class="wpaper-compliance__text"><b>ISO/IEC 20000-1</b><small>IT service management</small></span></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="wpaper-section wpaper-section--cta" aria-labelledby="wpaper-cta-title">
		<div class="container">
			<div class="wpaper-cta">
				<div class="wpaper-cta__content">
					<span class="wpaper-eyebrow wpaper-eyebrow--on-dark">From insight to action</span>
					<h2 class="wpaper-cta__title" id="wpaper-cta-title">See Healthray working in your hospital</h2>
					<p class="wpaper-cta__text">Book a free, personalised walkthrough of Healthray&rsquo;s AI-powered, ABDM-compliant hospital management system for hospitals, clinics, labs and pharmacies.</p>
					<ul class="wpaper-cta__points">
						<li>ABDM Compliant</li>
						<li>Fast Go-Live</li>
						<li>Dedicated Support</li>
					</ul>
				</div>
				<div class="wpaper-cta__actions">
					<a class="wpaper-btn wpaper-btn--light hr-cta-btn" href="<?= esc_url( $contact_url ); ?>">Book a Free Demo <?= hr_whitepaper_icon( 'arrow-right', 16 ); ?></a>
					<a class="wpaper-btn wpaper-btn--outline-light" href="<?= esc_url( $archive_url ); ?>">Explore Whitepapers</a>
				</div>
			</div>
		</div>
	</section>

</main>
<?php endwhile; ?>
