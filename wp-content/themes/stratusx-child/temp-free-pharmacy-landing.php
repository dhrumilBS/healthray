<?php
/**
 * Template Name: Free Pharmacy Software
 * Template Post Type: page
 *
 * Page:       /free-pharmacy-software/ (page 45963)
 * Body class: free-software-landing free-pharmacy-landing (no shared landing-page class)
 * CSS:        css/free-software.css, shared with the free pathology lab page (inlined in wp_head, inc/landing-pages.php)
 * JS:         js/free-software.js (testimonial slider, shared; enqueued in inc/assets.php). FAQ: shared hr_faq_list() (lib/faq.php).
 * FAQ:        healthray_free_pharmacy_faq_items() in inc/landing-pages.php (page accordion + FAQPage schema)
 *
 * Rebuilt in code from the Elementor page. Copy edited 11 Dec 2026 (grammar, facts, free plan FAQ); keep
 * the keywords (free pharmacy software, free pharmacy billing software) when editing. Free plan facts
 * (10 bills a month, 1 user, prices) match temp-pharma-software.php. Forms unchanged:
 *   - hero: CF7 "Phama Page Form" (b040b32)
 *   - CTA:  CF7 "CTA Form - CTA section" (3de5d32)
 * Hero: text left, lead form right (lead-card lab-form-wrapper label-none); no hero image.
 * Testimonials and the data protection + CTA band were the Elementor templates 45948 and 26869;
 * their copy is now in this file. The templates stay in use elsewhere.
 */
$fpl_media = 'https://healthray.com/wp-content/uploads';
$fpl_tick  = $fpl_media . '/2024/03/tick.svg';
$fpl_faq   = function_exists('healthray_free_pharmacy_faq_items') ? healthray_free_pharmacy_faq_items() : array();

$fpl_stats = array(
	array('2024/10/Happy-Clients-Healthray-1.svg', '1M+', 'Happy Clients', 'orange'),
	array('2024/10/Active-Hospitals-Healthray.svg', '1000+', 'Active Hospitals', 'blue'),
	array('2024/10/Installed-pharma-software-Healthray.svg', '300+', 'Pharmacy Installations', 'red'),
	array('2024/10/Physicians-Healthray.svg', '700+', 'Physicians', 'pink'),
);

$fpl_features = array(
	array('2024/10/Data-reports-Healthray.svg', 'Data reports', 'Clear data reports show how your pharmacy is doing, help you plan to improve performance and make it easy to act quickly.'),
	array('2024/10/CRM-management-Healthray.svg', 'CRM management', 'Keep each customer’s details in one place, from contact information to medical history. Find any record by patient ID and stay in better touch with your customers.'),
	array('2024/10/Inventory-analysis-Healthray.svg', 'Inventory analysis', 'Stock records update continuously, so you can follow every item at each step and avoid running out of stock.'),
	array('2024/10/User-friendly-interface-Healthray.svg', 'User-friendly interface', 'A simple interface is easy to learn and quick to use at the counter. Training costs stay low and customers are served faster.'),
	array('2024/10/Efficient-claim-management-Healthray.svg', 'Efficient claim management', 'Process insurance claims and get reimbursements faster. The software automates the steps, so there is less manual work and fewer errors.'),
	array('2024/10/Generate-digital-invoice-Healthray.svg', 'Generate digital invoice', 'With free pharmacy billing software, you can create bills with your own logo. Each bill pulls in the customer’s details and calculates the total automatically.'),
	array('2024/10/Integrated-systems-Healthray.svg', 'Integrated systems', 'Healthray’s pharmacy system connects with other medical systems, so your pharmacy works more closely with doctors and other healthcare teams.'),
	array('2024/10/Real-time-updates-Healthray.svg', 'Real-time updates', 'Every transaction is recorded the moment it happens, from stock coming in and going out to the money moving through your pharmacy, so you can make the right decisions on time.'),
);

$fpl_benefits = array(
	array('2024/10/Improve-patient-safety-Healthray.webp', 'Improve Patient Safety Healthray', 'Improve <span>patient safety</span>', array(
		'Compliance with pharmacy regulations',
		'Stock management',
		'Information monitoring',
		'Electronic payment system',
		'Fewer errors',
		'No duplicate data',
	)),
	array('2024/10/Statistical-decision-Healthray.webp', 'Statistical Decision Healthray', 'Data-driven <span>decisions</span>', array(
		'Consolidated information',
		'Automation tools',
		'Connected medical systems',
		'Built-in governance rules',
		'Easy-to-read data',
		'Better data quality',
	)),
	array('2024/10/Cloud-based-system-Healthray.webp', 'Cloud-based System Healthray', '<span>Cloud-based</span> system', array(
		'Scalability',
		'Easy document transfer',
		'Data security',
		'Quick insights',
		'Backup and data recovery',
		'Lower expenses',
	)),
);

// Testimonials: logo, name, location, quote, stars. Quotes are the customers' own words (Elementor template 45948),
// with look-alike Cyrillic letters replaced by plain ones. Dropped 11 Dec 2026: Shushrusha (same quote as Universal Pharmacy).
$fpl_testimonials = array(
	array('2024/02/Universal-Pharmacy-Healthray.webp', 'Universal Pharmacy', '', 'The customizable features of Healthray\'s Pharmacy Management System allow us to tailor it to fit the specific needs of our pharmacy.', 5),
	array('2024/02/Beladiya-Pharmacy-Healthray.webp', 'Beladiya Pharmacy', '', 'I am very satisfied with Healthray\'s software. It is a user-friendly and secure system that simplifies pharmacy operations and enhances quality control.', 5),
	array('2024/02/Raaz-Pharmacy-Healthray.webp', 'Raaz Pharmacy', '', 'Since using Healthray\'s Pharmacy Management System, our pharmacy has experienced a noticeable increase in operational efficiency.', 5),
	array('2024/02/Sonani-Denrtal-Pharmacy-Healthray.webp', 'Sonani Dental Pharmacy', '', 'I appreciate how responsive the development team behind Healthray\'s Pharmacy Management System is to user feedback and suggestions.', 5),
	array('2024/02/Naritva-Pharmacy-Healthray.webp', 'Naritva Medical Store', '', 'The reporting features in Healthray\'s Pharmacy Management System have been invaluable for tracking sales and inventory trends.', 5),
	array('2024/02/Om-Pharmacy-Healthray.webp', 'Om Medical', '', 'The automated reminders in Healthray\'s Pharmacy Management System help ensure that patients never miss a refill.', 5),
	array('2024/02/Radient-Pharmacy-Healthray.webp', 'Radient Pharmacy', '', 'I highly recommend Healthray\'s Pharmacy Management System to any pharmacy looking to modernize and streamline their operations.', 5),
	array('2024/02/Satva-Pharmacy-Healthray.webp', 'Satva Pharmacy', '', 'We\'ve been able to reduce medication errors significantly since switching to Healthray\'s Pharmacy Management System.', 5),
	array('2024/02/Suhani-Pharmacy-Healthray.webp', 'Suhani Pharmacy', '', 'The customer service provided by Healthray\'s Pharmacy Management System team sets a high standard for excellence.', 5),
);
?>
<main class="fpl-page">

	<!-- Hero -->
	<section class="fpl-hero">
		<div class="fpl-wrap fpl-hero-row">
			<div class="fpl-hero-text">
				<h1 class="fpl-title">Free Pharmacy <span>Software</span></h1>
				<p class="fpl-hero-desc">Run your medical store on Healthray’s free pharmacy software, with billing, stock and customer records in one place. The free plan includes 10 bills a month for 1 user, with no time limit and no card needed. Book a free demo to see it in action.</p>
			</div>
			<div class="fpl-hero-lead lead-card lab-form-wrapper label-none">
				<?php echo do_shortcode('[contact-form-7 id="b040b32" title="Phama Page Form"]'); ?>
			</div>
		</div>
	</section>

	<!-- Stats -->
	<section class="fpl-stats-sec">
		<div class="fpl-wrap fpl-wrap-wide">
			<div class="fpl-stats">
				<?php foreach ($fpl_stats as $fpl_stat) : ?>
					<div class="fpl-stat fpl-stat-<?php echo esc_attr($fpl_stat[3]); ?>">
						<img src="<?php echo esc_url($fpl_media . '/' . $fpl_stat[0]); ?>" alt="" width="60" height="60" loading="lazy">
						<p class="fpl-stat-num"><?php echo esc_html($fpl_stat[1]); ?></p>
						<p class="fpl-stat-label"><?php echo esc_html($fpl_stat[2]); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 8 reasons -->
	<section class="fpl-features-sec">
		<div class="fpl-wrap fpl-wrap-wide">
			<div class="fpl-panel">
				<h2 class="fpl-sec-title">8 Reasons to Choose <span>Free Pharmacy Software</span></h2>
				<p class="fpl-sec-sub">Look at these eight points when you choose free pharmacy software, then make your decision.</p>
				<div class="fpl-tiles">
					<?php foreach ($fpl_features as $fpl_feature) : ?>
						<div class="fpl-tile">
							<img src="<?php echo esc_url($fpl_media . '/' . $fpl_feature[0]); ?>" alt="" width="84" height="84" loading="lazy">
							<h3><?php echo esc_html($fpl_feature[1]); ?></h3>
							<p><?php echo esc_html($fpl_feature[2]); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Benefits -->
	<section class="fpl-benefits-sec">
		<div class="fpl-wrap">
			<h2 class="fpl-sec-title">Cut Pharmacy Costs With <span>These Benefits</span></h2>
			<p class="fpl-sec-sub">Healthray’s pharmacy software keeps patients safe, turns your data into clear decisions and runs securely in the cloud.</p>
			<div class="fpl-benefits">
				<?php foreach ($fpl_benefits as $fpl_benefit) : ?>
					<div class="fpl-benefit fpl-benefit-media">
						<img class="fpl-benefit-img" src="<?php echo esc_url($fpl_media . '/' . $fpl_benefit[0]); ?>" alt="<?php echo esc_attr($fpl_benefit[1]); ?>" width="432" height="242" loading="lazy">
						<h3><?php echo wp_kses($fpl_benefit[2], array('span' => array())); ?></h3>
						<ul class="fpl-ticks">
							<?php foreach ($fpl_benefit[3] as $fpl_item) : ?>
								<li><img src="<?php echo esc_url($fpl_tick); ?>" alt="" width="20" height="20" loading="lazy"><span><?php echo esc_html($fpl_item); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Testimonials (copy from the PMS Testimonials Elementor template 45948) -->
	<section class="fpl-testi-sec" aria-labelledby="fpl-testi-title">
		<div class="fpl-wrap">
			<h2 id="fpl-testi-title" class="fpl-sec-title">What <span>Our Customers</span> Say About Our <span>Pharmacy Management System</span></h2>
			<p class="fpl-sec-sub">Hear from the pharmacies and medical stores that run on Healthray’s <a href="https://healthray.com/pharmacy-management-system/" target="_blank" rel="noopener">pharmacy management software</a> every day.</p>
			<div class="fpl-slider fpl-slider-full" data-fpl-slider>
				<div class="fpl-slider-track" tabindex="0" aria-label="Customer reviews">
					<?php foreach ($fpl_testimonials as $fpl_t) : ?>
						<figure class="fpl-review">
							<div class="fpl-review-head">
								<img src="<?php echo esc_url($fpl_media . '/' . $fpl_t[0]); ?>" alt="<?php echo esc_attr($fpl_t[1]); ?>" width="64" height="64" loading="lazy">
								<figcaption>
									<span class="fpl-review-name"><?php echo esc_html($fpl_t[1]); ?></span>
									<?php if ('' !== $fpl_t[2]) : ?><span class="fpl-review-loc"><?php echo esc_html($fpl_t[2]); ?></span><?php endif; ?>
								</figcaption>
							</div>
							<span class="fpl-stars" role="img" aria-label="<?php echo esc_attr('Rated ' . $fpl_t[4] . ' out of 5'); ?>">
								<?php for ($fpl_i = 1; $fpl_i <= 5; $fpl_i++) : ?>
									<svg class="<?php echo $fpl_i <= $fpl_t[4] ? 'on' : 'off'; ?>" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6-4.9-4.6 6.6-.8z"/></svg>
								<?php endfor; ?>
							</span>
							<blockquote><p><?php echo esc_html($fpl_t[3]); ?></p></blockquote>
						</figure>
					<?php endforeach; ?>
				</div>
				<div class="fpl-slider-dots" role="group" aria-label="Choose review"></div>
			</div>
		</div>
	</section>

	<!-- FAQ -->
	<section class="fpl-faq-sec" aria-labelledby="fpl-faq-title">
		<div class="fpl-wrap fpl-wrap-faq">
			<div class="fpl-pre">GET ANSWERS</div>
			<h2 id="fpl-faq-title" class="fpl-faq-title">Frequently Asked Questions</h2>
			<?php hr_faq_list(array_map(function ($f) { return array('q' => $f['q'], 'html' => $f['a']); }, $fpl_faq), 'fpl-faq'); ?>
		</div>
	</section>

	<!-- Data protection + CTA (copy from the CTA footer Elementor template 26869) -->
	<section class="fpl-dp-sec">
		<div class="fpl-wrap fpl-dp">
			<div class="fpl-dp-text">
				<h2 class="fpl-dp-title">How We Protect Your Data</h2>
				<p>Patient data security is built into every layer of Healthray. We follow India’s Digital Personal Data Protection (DPDP) Act, 2023 and ABDM’s data-sharing rules, and align with international frameworks such as HIPAA and GDPR.</p>
				<p>Every record is protected against unauthorised access, so your teams can share information safely across departments and locations.</p>
				<ul class="fpl-ticks fpl-dp-list">
					<?php foreach (array('All data encrypted in transit and at rest', 'Secure cloud storage with regular backups', 'Multi-factor authentication (MFA) on every login', 'Your data is never shared without your consent') as $fpl_point) : ?>
						<li><img src="<?php echo esc_url($fpl_tick); ?>" alt="" width="16" height="16" loading="lazy"><span><?php echo esc_html($fpl_point); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="fpl-dp-media">
				<img src="<?php echo esc_url($fpl_media . '/2024/02/Certified-Healthray.webp'); ?>" alt="Certified-Healthray" width="557" height="242" loading="lazy">
			</div>
		</div>
	</section>

	<section class="fpl-cta-sec">
		<div class="fpl-wrap fpl-cta">
			<h2 class="fpl-cta-title">Transform your pharmacy with Healthray and save time every day!</h2>
			<div class="fpl-cta-form">
				<?php echo do_shortcode('[contact-form-7 id="3de5d32" title="CTA Form - CTA section"]'); ?>
			</div>
		</div>
	</section>

</main>
