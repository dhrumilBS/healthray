<?php

/**
 * Template Name: Contact Us
 * Template Post Type: page
 *
 * Page:   /contact/ (page 167). Body class: landing-page contact-page hr-contact-lp.
 * Design: approved section by section, 9 and 10 Dec 2026 (kit "healthray-contact-wordpress-2026-12-10"): top with the form,
 *         hospital logos, what happens after the form, office, questions. Marketing rule "no way out": on this page the
 *         header menu, footer and footer pop-up are hidden (hr-contact-lp rules at the top of css/contact.css).
 * CSS/JS: css/contact.css (inlined by inc/landing-pages.php, scoped to .hr-contact), js/contact.js (enqueued by inc/assets.php).
 * Form:   Contact Page CTA (CF7 da67515), the same form as before, shown in the card.
 * FAQ:    healthray_contact_faq_items() in inc/landing-pages.php feeds this list and the FAQPage schema (inc/schema.php).
 * Images: logos from assets/ppc-hims (as on the home page), faces and NABH from uploads and ABDM badge from uploads.
 */

if (! defined('ABSPATH')) {
	exit;
}

$hr_up = 'https://healthray.com/wp-content/uploads';
$hr_th = get_stylesheet_directory_uri() . '/assets';

// Logo strip: file, alt text, badge. Badges with "Medical college" get the blue style.
$hr_ct_logos = array(
	array($hr_th . '/ppc-hims/hzb-arogyam-multispeciality-hospital.webp', 'HZB Arogyam Multispeciality Hospital, Hazaribagh, Jharkhand', 310, 124, '150 beds'),
	array($hr_th . '/ppc-hims/vibrant-hospital.webp', 'Vibrant Multispecialty Hospital, Vapi', 336, 103, '120 beds'),
	array($hr_up . '/2025/08/Shraddha-Arogya-Mandir.webp', 'Shraddha Arogya Mandir, Vapi', 336, 101, '150 beds'),
	array($hr_th . '/ppc-hims/shri-manakula-vinayak-medical-college.webp', 'Sri Manakula Vinayagar Medical College, Puducherry', 336, 114, 'Medical college · 1,100 beds'),
	array($hr_th . '/ppc-hims/parivar-super-speciality-hospital.webp', 'Parivar Super Speciality Hospital, Madhya Pradesh', 336, 92, '140 beds'),
	array($hr_th . '/ppc-hims/jeevan-rekha-hospital.webp', 'Jeevan Rekha Hospital, West Bengal', 336, 96, '120 beds'),
	array($hr_th . '/ppc-hims/budha-baba-multispeciality-hospital.webp', 'Budha Baba Multispecialty Hospital, Cuttack, Odisha', 123, 124, '130 beds'),
	array($hr_th . '/ppc-hims/heritage-medical-college.webp', 'Heritage Medical College, Varanasi', 331, 124, 'Medical college · 1,000 beds'),
	array($hr_th . '/ppc-hims/pims-multi-superspeciality-hospital.webp', 'PIMS Multi-Superspeciality Hospital, Udaipur', 336, 111, '120 beds'),
	array($hr_th . '/ppc-hims/jj-plus-hospitals.webp', 'JJ Plus Hospitals', 298, 60, '135 beds'),
	array($hr_th . '/ppc-hims/jabalpur-hospital-research-center.webp', 'Jabalpur Hospital & Research Centre, Jabalpur, MP', 336, 109, '350 beds'),
	array($hr_th . '/ppc-hims/prabh-aasra-charitable-hospital.webp', 'Prabh Aasra Charitable Hospital, Punjab', 336, 88, '120 beds'),
	array($hr_th . '/ppc-hims/heritage-hospital.webp', 'Heritage Hospital, Noida', 336, 117, '100 beds'),
	array($hr_th . '/ppc-hims/universal-hospital.webp', 'Universal Hospital, Surat', 336, 65, '250 beds'),
	array($hr_th . '/ppc-hims/jupiter-hospital-group.webp', 'Jupiter Hospital Group, Vadodara', 124, 124, '100 beds'),
);
?>
<main id="contact-main" class="hr-contact">
	<div class="hr-page">

		<section class="sx ct ct2" aria-label="Contact Healthray">
			<div class="in">
				<div class="ct-l">
					<div class="ct-copy">
						<h1 class="eb">Contact Healthray</h1>
						<p class="hl1">Want to see Healthray and know the price? <em>Fill this form.</em></p>
						<p class="sub1">The form takes less than 1 minute. We will call you on WhatsApp or on your phone.</p>
					</div>
					<div class="ct-trust">
						<div class="hrow">
							<div class="faces" aria-hidden="true"><img src="<?php echo esc_url($hr_up . '/2025/10/Dr.-Bhaumik-Rathore-150x150.webp'); ?>" alt="" width="80" height="80"><img src="<?php echo esc_url($hr_up . '/2025/10/Dr.-Monil-Parmar-150x150.webp'); ?>" alt="" width="80" height="80"><img src="<?php echo esc_url($hr_up . '/2024/04/Dr.-Vimal-Dhaduk-150x150.webp'); ?>" alt="" width="80" height="80"><img src="<?php echo esc_url($hr_up . '/2025/10/Dr.-Arpit-gajjar-150x150.webp'); ?>" alt="" width="80" height="80"></div>
							<p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
						</div>
						<div class="hrow">
							<div class="tiles"><span><img src="<?php echo esc_url($hr_up . '/2026/07/NABH-ehr-certified-150x150.webp'); ?>" alt="NABH certified" width="92" height="92"></span><span><img src="<?php echo esc_url($hr_up . '/2026/12/ayushman-bharat-digital-mission-150x150.webp'); ?>" alt="ABDM badge of Healthray: Integrated M1, M2, M3, NHCX" width="92" height="92"></span></div>
							<p><b>NABH certified</b><br>ABDM approved for ABHA and online insurance claims</p>
						</div>
					</div>
				</div>
				<div class="ct-r" id="contact-form">
					<div class="card cf-compact">
						<h2>Book a free demo or ask us anything</h2>
						<p>Demo, price, help or any other question: write it in the message box.</p>
						<?php echo do_shortcode('[contact-form-7 id="da67515" title="Contact Page CTA"]'); ?>
						<p class="help">Already use Healthray? Call <a href="tel:+918980880819">89808&nbsp;80819</a>, 24×7.</p>
					</div>
				</div>
			</div>
		</section>

		<section class="logos" aria-label="Hospitals using Healthray">
			<div class="in">
				<p class="lg-label">Hospitals and medical colleges that use Healthray</p>
				<div class="marquee">
					<div class="marquee-track">
						<ul>
							<?php foreach ($hr_ct_logos as $hr_l) : ?>
								<li><span class="lg-tile"><img src="<?php echo esc_url($hr_l[0]); ?>" alt="<?php echo esc_attr($hr_l[1]); ?>" width="<?php echo (int) $hr_l[2]; ?>" height="<?php echo (int) $hr_l[3]; ?>" loading="lazy" decoding="async"></span><span class="lg-badge<?php echo 0 === strpos($hr_l[4], 'Medical college') ? ' mc' : ''; ?>"><?php echo esc_html($hr_l[4]); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
		</section>

		<section class="sec s3 s3b" id="after-the-form">
			<div class="in">
				<div class="sh c">
					<h2>What happens <span class="hl">after I fill this form?</span></h2>
					<p class="in3">Here is each step, so you know what to expect.</p>
				</div>
				<ol class="tl4">
					<li class="st4"><span class="st4-n" aria-hidden="true">1</span><div class="st4-c"><h3><span class="sr">1. </span>We call you</h3><p>We ask a few questions: how many beds or doctors you have, which departments you have, and if you use software or paper now. This helps us show you the right things in the demo.</p></div></li>
					<li class="st4"><span class="st4-n" aria-hidden="true">2</span><div class="st4-c"><h3><span class="sr">2. </span>We show you the demo</h3><p>You see only what you need, like OPD, IPD, billing, lab or pharmacy. Your doctors, front desk or billing staff can also join the call.</p></div></li>
					<li class="st4"><span class="st4-n" aria-hidden="true">3</span><div class="st4-c"><h3><span class="sr">3. </span>We send you the price in writing</h3><p>The price is for what you chose and your number of beds or doctors. You can compare it with other software.</p></div></li>
					<li class="st4 last"><span class="st4-n" aria-hidden="true">4</span><div class="st4-c"><h3><span class="sr">4. </span>You decide to buy or not</h3><p>If you say no, we will not keep calling you.</p></div></li>
				</ol>
			</div>
		</section>

		<section class="s4 s4a" id="office" aria-labelledby="s4t">
			<div class="in">
				<h2 id="s4t">Our office is in Surat</h2>
				<address class="ad4"><b>Healthray Technologies Pvt. Ltd.</b><br>1st Floor, A - Millenium Point, Opp. Gabani Kidney Hospital, Station Road, Surat 395003, Gujarat</address>
				<p class="vi4">Want to see the software at our office? Fill the form above. When we call, tell us, and we will fix a day and time for you.</p>
			</div>
		</section>

		<section class="sec q5" id="faq">
			<div class="in">
				<div class="sh c">
					<h2>Common questions <span class="hl">before the demo</span></h2>
				</div>
				<div class="ls5 c5">
					<?php foreach (healthray_contact_faq_items() as $hr_i => $hr_q) : ?>
						<details class="qa5" name="contact-faq" <?php echo 0 === $hr_i ? ' open' : ''; ?>>
							<summary><?php echo esc_html($hr_q['q']); ?></summary>
							<p><?php echo esc_html($hr_q['a']); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

	</div>
</main>