<?php
/**
 * Template Name: Free Pathology Lab Software
 * Template Post Type: page
 *
 * Page:       /free-pathology-lab-software/ (page 32906)
 * Body class: free-software-landing free-pathology-landing (no shared landing-page class)
 * CSS:        css/free-software.css, shared with the free pharmacy page (inlined in wp_head, inc/landing-pages.php)
 * JS:         js/free-software.js (testimonial slider, shared; enqueued in inc/assets.php). FAQ: shared hr_faq_list() (lib/faq.php).
 * FAQ:        healthray_free_pathology_faq_items() in inc/landing-pages.php (page accordion + FAQPage schema)
 *
 * Rebuilt in code from the Elementor page. Copy edited 11 Dec 2026 (grammar, facts, free plan FAQ); keep
 * the keywords (free pathology lab software, pathology reporting software) when editing. Forms unchanged:
 *   - hero: CF7 "Lab Page Form" (e197127)
 *   - CTA:  CF7 "CTA Form - CTA section" (3de5d32)
 * Testimonials and the data protection + CTA band were the Elementor templates 38272 and 26869;
 * their copy is now in this file (new design). The templates stay in use on templates/template-lab-state*.php.
 */
$fpl_media = 'https://healthray.com/wp-content/uploads';
$fpl_tick  = $fpl_media . '/2024/03/tick.svg';
$fpl_faq   = function_exists('healthray_free_pathology_faq_items') ? healthray_free_pathology_faq_items() : array();

$fpl_stats = array(
	array('2024/06/Lab-Active-Healthray.svg', '100+', 'Active Labs', 'orange'),
	array('2024/06/Patient-Lab-Records-Healthray.svg', '10M+', 'Patient Lab Records', 'blue'),
	array('2024/06/Cities-Healthray.svg', '180+', 'Cities', 'red'),
	array('2024/06/24-7-support-system-Healthray.svg', '99.9% uptime', '24/7 support system', 'pink'),
);

$fpl_features = array(
	array('2024/06/Quickly-retrieve-information-Healthray.svg', 'Quickly retrieve information', 'Pathology lab software stores large amounts of lab data in a structured way, so any report or patient record can be found in seconds. In an emergency, that speed makes a real difference to care, and patient data stays safe and secure.'),
	array('2025/03/Fully-customized-option-Healthray.svg', 'Fully customized option', 'Need report templates that fit the way your lab works? With Healthray’s pathology software, you can design any type of template yourself, without switching between different software tools.'),
	array('2024/06/Regular-monitoring-Healthray.svg', 'Regular monitoring', 'Keep a constant eye on your lab stock with Healthray’s pathology lab software. Alerts and notifications warn you in time, so you can take preventive action and keep your inventory in good order.'),
	array('2024/06/Digital-reporting-Healthray.svg', 'Digital reporting', 'Replace long paper-based processes with digital reporting. Healthray’s pathology lab software creates, stores and shares test reports online.'),
	array('2024/06/Robust-integration-Healthray.svg', 'Robust integration', 'The software integrates with other systems, including electronic health records (EHR), lab instruments and human resource management systems. With this pathology reporting software, lab information moves faster, staff avoid double entry and patients get a smoother lab experience.'),
	array('2024/06/Easy-to-install-Healthray.svg', 'Easy to install', 'Install our free pathology lab software with no installation charges. Setup needs only basic configuration and no technical expertise, and the user-friendly interface keeps staff training costs low. Our team supports you through the installation with short, clear guides.'),
	array('2024/06/Financial-control-management​-Healthray.svg', 'Financial control management', 'Generate bills online, track lab expenses and share data with your accounts team, all in one place, so your lab finances stay under control.'),
	array('2024/06/Enhancing-lab-growth​-Healthray.svg', 'Enhancing lab growth', 'Pathology reporting software helps your lab grow: it scales with you, organizes your workflow, connects departments and supports better patient care. The result is a more efficient lab that stands out from its competitors.'),
);

$fpl_benefits = array(
	array('2024/05/Superior-lab-software.svg', 'Lab resource <span>management</span>', array(
		'Easier staff task scheduling',
		'Lower lab expenses',
		'Higher productivity',
		'Lower staff turnover',
		'Happier patients',
		'A positive work environment',
	)),
	array('2024/05/Enrich-your-Patients-Experience.svg', 'Better <span>patient</span> engagement', array(
		'Higher lab revenue',
		'Faster reports for quicker treatment decisions',
		'A healthier care environment',
		'Better-informed patients',
		'Reports shared online with patients',
		'Greater patient trust and confidence',
	)),
	array('2024/05/Superior-lab-software.svg', 'Expanded <span>lab</span> services', array(
		'Multiple revenue streams',
		'Wider patient reach',
		'Better patient care',
		'More job opportunities',
		'Stronger technology integration',
		'Advanced lab services',
	)),
);

// Testimonials: logo, name, location, quote, stars. Quotes are the customers' own words (Elementor template 38272);
// the Pratham Laboratory and Bansal Diagnostics quotes were dropped on 11 Dec 2026 (garbled wording).
$fpl_testimonials = array(
	array('2024/01/Diabcare-lab-1.webp', 'Diabcare Laboratory', 'Mumbai, Maharashtra', 'Healthray’s LIMS solution has comprehensive features that improves collaboration among internal staff and helps in immense patient satisfaction.', 5),
	array('2024/01/Universal-lab-1.webp', 'Universal Hospital', 'Surat, Gujarat', 'Healthray’s LIMS solution is the best lab software. It is the leading solution for automating the lab system and enhances productivity.', 5),
	array('2024/06/Om-Pathology-Lab-Healthray.webp', 'Om Pathology Lab', 'Surat, Gujarat', 'After utilizing Healthray\'s LIMS solution, our staff work is more simple and helps to reduce overall lab expenses due to its exceptional features.', 5),
	array('2024/06/Omed-Diagnostics-Healthray.webp', 'Omed Diagnostics', 'Cachar, Assam', 'This is an all-in-one lab solution and embracing Healthray’s LIMS is one of our leading decisions. It transforms our whole laboratory system.', 5),
	array('2024/06/Chakraa-Medical-Center-Healthray.webp', 'Chakraa Medical Center', 'Tirupur, Tamil Nadu', 'We are thrilled to use Healthray\'s LIMS solution to automate our laboratory operations and minimize errors. Recommend this software to all!', 5),
	array('2024/06/Shiv-Krishna-Hospital-Healthray.webp', 'Shiv Krishna Hospital', 'Ghaziabad, Uttar Pradesh', 'Our hospital has used this software for a long time. It supports us to manage the entire lab inventory and secure our whole transaction.', 4),
);
?>
<main class="fpl-page">

	<!-- Hero -->
	<section class="fpl-hero">
		<div class="fpl-wrap fpl-hero-row">
			<div class="fpl-hero-text">
				<h1 class="fpl-title">Free Pathology <span>Lab Software</span></h1>
				<p class="fpl-hero-desc">Keep your lab running with zero inventory downtime using Healthray’s pathology lab software. Create as many bills as you need, get 24-hour support at no extra charge and pay no hidden costs for staff training. Start with a free trial, and small pathology labs can use our free plan. Automation handles the routine work, from customized test reports to invoices, so your lab staff can focus on patients.</p>
			</div>
			<div class="fpl-hero-form">
				<?php echo do_shortcode('[contact-form-7 id="e197127" title="Lab Page Form"]'); ?>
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

	<!-- Why choose -->
	<section class="fpl-features-sec">
		<div class="fpl-wrap">
			<h2 class="fpl-sec-title">Why Choose the Best Free <span>Pathology Lab Software?</span></h2>
			<p class="fpl-sec-sub">Look for these key features when you choose <a href="https://healthray.com/laboratory-information-management-system/" rel="noopener" target="_blank">lab software</a>. Healthray’s pathology lab software has all of them.</p>
			<div class="fpl-features">
				<?php foreach ($fpl_features as $fpl_feature) : ?>
					<div class="fpl-feature">
						<div class="fpl-feature-head">
							<img src="<?php echo esc_url($fpl_media . '/' . $fpl_feature[0]); ?>" alt="" width="60" height="60" loading="lazy">
							<h3><?php echo esc_html($fpl_feature[1]); ?></h3>
						</div>
						<p><?php echo esc_html($fpl_feature[2]); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Unique benefits -->
	<section class="fpl-benefits-sec">
		<div class="fpl-wrap">
			<h2 class="fpl-sec-title">Unique Benefits of Our <span>Free Pathology</span> Software</h2>
			<p class="fpl-sec-sub fpl-narrow">Don’t wait: choose Healthray for your lab today and give your patients a better lab experience.</p>
			<div class="fpl-benefits">
				<?php foreach ($fpl_benefits as $fpl_benefit) : ?>
					<div class="fpl-benefit">
						<span class="fpl-benefit-icon"><img src="<?php echo esc_url($fpl_media . '/' . $fpl_benefit[0]); ?>" alt="" width="40" height="40" loading="lazy"></span>
						<h3><?php echo wp_kses($fpl_benefit[1], array('span' => array())); ?></h3>
						<ul class="fpl-ticks">
							<?php foreach ($fpl_benefit[2] as $fpl_item) : ?>
								<li><img src="<?php echo esc_url($fpl_tick); ?>" alt="" width="20" height="20" loading="lazy"><span><?php echo wp_kses($fpl_item, array()); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Reports band -->
	<section class="fpl-reports-sec">
		<div class="fpl-wrap">
			<h2 class="fpl-reports-title">Optimize Your Lab Resources with Our Software</h2>
			<p class="fpl-sec-sub fpl-narrow">Book a free trial of our online pathology lab software and get free software installation.<br>Reach out to us any time!</p>
			<img class="fpl-reports-img" src="<?php echo esc_url($fpl_media . '/2024/06/High-Quality-Lab-Reports-and-Lab-Bills-Printouts-Healthray.webp'); ?>" alt="High Quality Lab Reports And Lab Bills Printouts Healthray" width="964" height="921" loading="lazy">
		</div>
	</section>

	<!-- Testimonials (copy from the Lab Testimonial Elementor template 38272) -->
	<section class="fpl-testi-sec" aria-labelledby="fpl-testi-title">
		<div class="fpl-wrap">
			<h2 id="fpl-testi-title" class="fpl-sec-title">What <span>Our Customers</span> Say About <span>Our LIMS</span> System</h2>
			<p class="fpl-sec-sub">Hear from the labs and hospitals that run on Healthray’s LIMS system every day.</p>
			<div class="fpl-testi">
				<div class="fpl-testi-media">
					<img src="<?php echo esc_url($fpl_media . '/2024/06/What-Our-Customer-Say-About-Healthray-Medical-Laboratory-System.webp'); ?>" alt="What Our Customer Say About Healthray Medical Laboratory System" width="518" height="571" loading="lazy">
				</div>
				<div class="fpl-slider" data-fpl-slider>
					<div class="fpl-slider-track" tabindex="0" aria-label="Customer reviews">
						<?php foreach ($fpl_testimonials as $fpl_t) : ?>
							<figure class="fpl-review">
								<div class="fpl-review-head">
									<img src="<?php echo esc_url($fpl_media . '/' . $fpl_t[0]); ?>" alt="<?php echo esc_attr($fpl_t[1]); ?>" width="64" height="64" loading="lazy">
									<figcaption>
										<span class="fpl-review-name"><?php echo esc_html($fpl_t[1]); ?></span>
										<span class="fpl-review-loc"><?php echo esc_html($fpl_t[2]); ?></span>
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
		</div>
	</section>

	<!-- FAQ -->
	<section class="fpl-faq-sec" aria-labelledby="fpl-faq-title">
		<div class="fpl-wrap fpl-wrap-faq">
			<div class="fpl-pre">GET ANSWERS​</div>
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
			<h2 class="fpl-cta-title">Transform your lab with Healthray and save time every day!</h2>
			<div class="fpl-cta-form">
				<?php echo do_shortcode('[contact-form-7 id="3de5d32" title="CTA Form - CTA section"]'); ?>
			</div>
		</div>
	</section>

</main>
