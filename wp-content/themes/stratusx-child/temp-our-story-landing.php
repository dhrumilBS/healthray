<?php
/**
 * Template Name: Our Story Landing
 * Template Post Type: page
 *
 * Page:       /our-story/ (page 31213). Body class: landing-page our-story-landing (inc/body-classes.php).
 * CSS:        css/common-landing.css + css/our-story-software.css (inlined by inc/landing-pages.php).
 * JS:         none: reveal-on-scroll and the form handlers live in script.js.
 * Layout:     hero with form, numbers ([hr_stats]), founder letter, journey (timeline below, in code: no ACF),
 *             vision / mission / values, standards, who we serve (links), testimonials, final form.
 *             Short and few boxes: the old "problem" and "values" card grids are now plain lists.
 * Journey:    edit $hr_journey below. The last item is drawn as "now". The old [journey_timeline] shortcode
 *             (ACF fields journey_milestones) is no longer used.
 * Founder:    Ketan's Gravatar from his user account (get_avatar_url(), as author.php does), so the photo
 *             matches /author/ketan-mangukiya/. Avatars are off in Settings > Discussion, so get_avatar()
 *             returns nothing; get_avatar_url() still works.
 */

defined( 'ABSPATH' ) || exit;

$hr_media        = 'https://healthray.com/wp-content/uploads';
$hr_form         = '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]';
$hr_founder      = get_user_by( 'slug', 'ketan-mangukiya' );
$hr_founder_img  = $hr_founder ? get_avatar_url( $hr_founder->ID, array( 'size' => 400 ) ) : '';
$hr_founder_img2 = $hr_founder ? get_avatar_url( $hr_founder->ID, array( 'size' => 640 ) ) : '';
$hr_check        = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
$hr_icon         = static function ( $paths ) {
	return '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
};

// Our journey, oldest first. Facts as the company gave them (was ACF on this page); edit here.
$hr_journey = array(
	array( '2019', 'The beginning', 'Healthray Technologies started in Surat, Gujarat. We built the first version with hospital administrators and clinical staff, from real conversations, not boardroom ideas.' ),
	array( '2020', 'First hospitals go live', 'During the pandemic, the first hospitals went live on Healthray. The crisis showed how much hospitals need software they can rely on.' ),
	array( '2021', 'ABDM compliant and NHA approved', 'Healthray became one of the first hospital management software platforms in India to be fully ABDM compliant and NHA approved, opening the door to large health networks and government hospitals.' ),
	array( '2022', 'AI features launched', 'Predictive analytics, automated billing audit and smart appointment scheduling turned Healthray from a record-keeping tool into a partner that helps your team work.' ),
	array( '2023', 'First hospital in the USA', 'We signed our first hospital partner in the USA and built HIPAA-compliant workflows, showing that software made in India can serve hospitals anywhere.' ),
	array( '2024', 'Recognition and new modules', 'Listed among top hospital management software on Capterra, G2 and SoftwareSuggest, and featured in Forbes, Entrepreneur and Inc. We added modules for diagnostic centres, pharmacy chains and multi-location networks.' ),
	array( '2025', 'AI-first', 'Voice-to-text clinical notes, AI support for diagnosis and predictive analytics came to the platform, and new hospital partners joined every month.' ),
	array( '2026', 'New countries', 'Healthray is going beyond India and the USA, with more specialities, more integrations and more intelligence for the hospitals that trust us. The story is not finished.' ),
);
?>

<main>

<!-- ============ BREADCRUMBS ============ -->
<nav class="crumbs" aria-label="Breadcrumb">
	<div class="wrap">
		<ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
			<li><span aria-current="page">Our Story</span></li>
		</ol>
	</div>
</nav>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title" style="padding-top:42px">
	<div class="wrap hero-grid">
		<div>
			<p class="eyebrow">About Healthray</p>
			<h1 id="hero-title">Built for hospitals that refuse to
				<span class="pulse-word">stand still
					<svg viewBox="0 0 300 26" aria-hidden="true" preserveAspectRatio="none">
						<path class="ecg-path" d="M0 13 H70 l8-9 10 18 8-16 6 7 H140 l7-11 9 20 7-13 5 4 H300"/>
					</svg>
				</span>
			</h1>
			<p class="hero-sub">Healthray makes AI-powered hospital management software, so doctors and nurses spend less time on paperwork and more time with patients.</p>
			<ul class="hero-points">
				<li><?php echo $hr_check; // phpcs:ignore -- static SVG ?> Founded in 2019 in Surat, India</li>
				<li><?php echo $hr_check; // phpcs:ignore -- static SVG ?> Hospitals in India and the USA</li>
				<li><?php echo $hr_check; // phpcs:ignore -- static SVG ?> ABDM certified (M1, M2, M3, NHCX) · NHA approved</li>
			</ul>
			<p class="hero-proof"><strong>2,500+ hospitals and clinics</strong> <span class="dot"></span> Rated <strong>4.8/5</strong> on Capterra &amp; SoftwareSuggest</p>
		</div>

		<div class="lead-card" id="demo-form">
			<h2>Book a free demo</h2>
			<p>See how Healthray runs a hospital, from registration to billing, on a free video call.</p>
			<?php echo do_shortcode( $hr_form ); ?>
		</div>
	</div>
</section>

<!-- ============ NUMBERS ============ -->
<?php echo do_shortcode( '[hr_stats aria_label="Healthray in numbers"]' ); ?>

<!-- ============ FOUNDER LETTER (also tells the problem we saw) ============ -->
<section class="define" aria-labelledby="founder-title">
	<div class="wrap">
		<div class="section-head">
			<p class="eyebrow">A letter from our founder</p>
			<h2 id="founder-title">Why we started Healthray</h2>
		</div>
		<div class="founder-grid">
			<div class="founder-card reveal">
				<?php if ( $hr_founder_img ) : ?>
					<img src="<?php echo esc_url( $hr_founder_img ); ?>" srcset="<?php echo esc_url( $hr_founder_img ); ?> 400w, <?php echo esc_url( $hr_founder_img2 ); ?> 640w" sizes="(max-width: 980px) 376px, 296px" alt="Ketan Mangukiya, founder and CEO of Healthray" width="400" height="400" loading="lazy" decoding="async">
				<?php endif; ?>
				<h3>Ketan Mangukiya</h3>
				<p class="role">Founder &amp; CEO, Healthray Technologies</p>
				<p class="place">Surat, India</p>
				<div class="founder-links">
					<a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/author/ketan-mangukiya/' ) ); ?>">Read Ketan's blog</a>
					<a class="btn btn-ghost" href="https://www.linkedin.com/in/ketan-mangukiya/" target="_blank" rel="noopener">Connect on LinkedIn</a>
				</div>
			</div>
			<div class="letter">
				<p>I remember the moment clearly. A doctor I knew, gifted and caring, told me he spent more time on paperwork than with his patients. He was not complaining. He had accepted it as normal, and that was the most troubling part.</p>
				<p>Everywhere we looked, we saw the same thing: records lost on paper, patients waiting for the doctor, the lab and the bill, departments that could not talk to each other, and money lost to billing mistakes. The hospitals were not failing because of their people. They were failing because of their tools.</p>
				<blockquote class="founder-quote">
					<p>"Good people doing important work should not be held back by bad systems. I knew the right hospital software could close that gap, and I knew we could build it."</p>
					<cite>Ketan Mangukiya, Founder &amp; CEO, Healthray</cite>
				</blockquote>
				<p>In 2019, after building Bigscal Technologies into a strong software company, I started Healthray in Surat. From day one we built for real hospitals: the ones that cannot wait for expensive enterprise software, and growing providers who need a partner, not a vendor.</p>
				<p>Today Healthray runs in hospitals in India and the USA. What I am most proud of is simple: somewhere tonight, a doctor is spending more time with a patient because Healthray is handling the rest. That is why we keep building.</p>
			</div>
		</div>
	</div>
</section>

<!-- ============ JOURNEY (in code, no ACF) ============ -->
<section aria-labelledby="journey-title">
	<div class="wrap">
		<div class="section-head center">
			<p class="eyebrow">Our journey</p>
			<h2 id="journey-title">From one office in Surat to hospitals in India and the USA</h2>
		</div>
		<ol class="os-tl">
			<?php foreach ( $hr_journey as $hr_i => $hr_m ) : ?>
				<li class="reveal<?php echo ( count( $hr_journey ) - 1 === $hr_i ) ? ' now' : ''; ?>">
					<span class="os-yr"><?php echo esc_html( $hr_m[0] ); ?></span>
					<h3><?php echo esc_html( $hr_m[1] ); ?></h3>
					<p><?php echo esc_html( $hr_m[2] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<!-- ============ VISION, MISSION AND VALUES ============ -->
<section class="define" aria-labelledby="mission-title">
	<div class="wrap">
		<div class="section-head">
			<p class="eyebrow">Vision, mission &amp; values</p>
			<h2 id="mission-title">We measure success by what happens to the patient</h2>
		</div>
		<div class="os-mv">
			<div class="reveal">
				<p class="mv-label">Our vision</p>
				<h3>Great hospital care, whatever the size, place or budget of the hospital</h3>
				<p>From a clinic in Gujarat to a specialty center in Texas, every patient deserves care backed by good software.</p>
			</div>
			<div class="reveal">
				<p class="mv-label">Our mission</p>
				<h3>Give every hospital AI-powered tools that make better care the normal way of working</h3>
				<p>Software that fits India's ABDM model and the needs of healthcare in the USA: simple, connected and in the cloud.</p>
			</div>
		</div>
		<ul class="os-values" aria-label="Our values">
			<li class="reveal">
				<?php echo $hr_icon( '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>' ); // phpcs:ignore -- static SVG ?>
				<h3>Patient above all</h3>
				<p>Every feature starts with one question: does this make the patient's experience better?</p>
			</li>
			<li class="reveal">
				<?php echo $hr_icon( '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>' ); // phpcs:ignore -- static SVG ?>
				<h3>Global, and local</h3>
				<p>We know ABDM as an Indian team does, and US healthcare standards as a global team does.</p>
			</li>
			<li class="reveal">
				<?php echo $hr_icon( '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 11l-3 3-2-2"/>' ); // phpcs:ignore -- static SVG ?>
				<h3>Built for the 3 a.m. shift</h3>
				<p>We build for the doctors and nurses who use our software under pressure, not only for administrators.</p>
			</li>
			<li class="reveal">
				<?php echo $hr_icon( '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>' ); // phpcs:ignore -- static SVG ?>
				<h3>Data is a responsibility</h3>
				<p>Privacy, security and compliance are built into the base of the system, not added later.</p>
			</li>
		</ul>
	</div>
</section>

<!-- ============ STANDARDS ============ -->
<section class="compliance" aria-labelledby="compliance-title">
	<div class="wrap">
		<div class="section-head center">
			<p class="eyebrow">Our standards</p>
			<h2 id="compliance-title">Certified and built on global standards</h2>
		</div>
		<div class="comp-grid">
			<a class="comp-item comp-link reveal" href="<?php echo esc_url( HR_ABDM_CERT_URL ); ?>" target="_blank" rel="noopener" title="Official ABDM listing for Healthray (opens a PDF on abdm.gov.in)"><img src="<?php echo esc_url( $hr_media . '/2026/12/ayushman-bharat-digital-mission-150x150.webp' ); ?>" alt="ABDM-compliant HMS - NHA approved" loading="lazy" decoding="async" width="56" height="56"><span>ABDM</span></a>
			<div class="comp-item reveal"><img src="<?php echo esc_url( $hr_media . '/2026/12/abha-healthray-emblem-150x150.webp' ); ?>" alt="ABHA integrated hospital management system" loading="lazy" decoding="async" width="56" height="56"><span>ABHA</span></div>
			<div class="comp-item reveal"><img src="<?php echo esc_url( $hr_media . '/2025/07/NHA.webp' ); ?>" alt="NHA approved hospital software" loading="lazy" decoding="async" width="56" height="56"><span>NHA Approved</span></div>
			<a class="comp-item reveal" href="https://nabh.co/software/healthray/" target="_blank" rel="noopener" title="View Healthray's listing on the official NABH portal"><img src="<?php echo esc_url( $hr_media . '/2026/07/NABH-ehr-certified-150x150.webp' ); ?>" alt="NABH certified healthcare software - Healthray listed on the official NABH portal" loading="lazy" decoding="async" width="56" height="56"><span>NABH Certified</span></a>
			<div class="comp-item reveal"><img src="<?php echo esc_url( $hr_media . '/2026/03/Hipaa-healthray-150x150.webp' ); ?>" alt="HIPAA-compliant hospital management software" loading="lazy" decoding="async" width="56" height="56"><span>HIPAA</span></div>
			<div class="comp-item reveal"><img src="<?php echo esc_url( $hr_media . '/2026/03/iso-27001-healthray-150x150.webp' ); ?>" alt="ISO 27001 certified hospital software" loading="lazy" decoding="async" width="56" height="56"><span>ISO 27001</span></div>
			<div class="comp-item reveal"><img src="<?php echo esc_url( $hr_media . '/2026/03/hl7-healthray-150x150.webp' ); ?>" alt="HL7-compatible hospital software" loading="lazy" decoding="async" width="56" height="56"><span>HL7</span></div>
			<div class="comp-item reveal"><img src="<?php echo esc_url( $hr_media . '/2025/07/FHIR.webp' ); ?>" alt="FHIR-compliant health data interoperability" loading="lazy" decoding="async" width="56" height="56"><span>FHIR</span></div>
			<?php hr_compliance_extra_badges(); ?>
		</div>
	</div>
</section>

<!-- ============ WHO WE SERVE (plain links, no cards) ============ -->
<section class="define" aria-labelledby="serve-title">
	<div class="wrap">
		<div class="section-head">
			<p class="eyebrow">Who we serve</p>
			<h2 id="serve-title">Hospital management software for every kind of care</h2>
		</div>
		<ul class="os-serve">
			<li><a href="<?php echo esc_url( home_url( '/solutions/multispeciality-hospitals/' ) ); ?>"><b>Multi-specialty hospitals</b><span>Many departments on one real-time system, with no silos.</span></a></li>
			<li><a href="<?php echo esc_url( home_url( '/solutions/hospital-chains/' ) ); ?>"><b>Clinic and hospital chains</b><span>One system at every site, with central reports and branch control.</span></a></li>
			<li><a href="<?php echo esc_url( home_url( '/laboratory-information-management-system/' ) ); ?>"><b>Diagnostic and lab centers</b><span>Faster reports, built-in billing and NABL-ready workflows.</span></a></li>
			<li><a href="<?php echo esc_url( home_url( '/pharmacy-management-system/' ) ); ?>"><b>Pharmacies</b><span>Stock, expiry, e-prescriptions and GST in one pharmacy system.</span></a></li>
			<li><a href="<?php echo esc_url( home_url( '/hospital-information-management-system/' ) ); ?>"><b>Government and trust hospitals</b><span>ABDM compliant and NHA approved, with ABHA and PM-JAY.</span></a></li>
			<li><a href="<?php echo esc_url( home_url( '/clinic-management-software/' ) ); ?>"><b>Clinics</b><span>Appointments, prescriptions and bills for one doctor or many.</span></a></li>
		</ul>
	</div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<?php echo do_shortcode( '[hr_testimonials eyebrow="Customer stories" title="What hospitals say about Healthray"]' ); ?>

<!-- ============ FINAL CTA with form ============ -->
<section aria-labelledby="cta-title" style="padding-top:0">
	<div class="wrap">
		<div class="cta">
			<div class="cta-grid">
				<div class="cta-copy">
					<h2 id="cta-title">See what Healthray can do for your hospital</h2>
					<p>A 30-minute demo on your own workflow, from registration and OPD to IPD, lab, pharmacy and billing.</p>
					<ul class="cta-points">
						<li><?php echo $hr_check; // phpcs:ignore -- static SVG ?> Free demo, you do not have to buy</li>
						<li><?php echo $hr_check; // phpcs:ignore -- static SVG ?> Data migration and staff training included</li>
						<li><?php echo $hr_check; // phpcs:ignore -- static SVG ?> Support in English, Hindi and Gujarati</li>
					</ul>
				</div>

				<div class="lead-card">
					<h2>Book a free demo</h2>
					<p>Tell us about your hospital, and we call you to fix a time.</p>
					<?php echo do_shortcode( $hr_form ); ?>
				</div>
			</div>
			<svg class="ecg-bg" viewBox="0 0 1200 70" preserveAspectRatio="none" aria-hidden="true">
				<path d="M0 35 H200 l15-18 20 36 15-30 12 12 H480 l14-22 18 40 14-26 10 8 H800 l15-18 20 36 15-30 12 12 H1200"/>
			</svg>
		</div>
	</div>
</section>

</main>
