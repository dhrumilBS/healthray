<?php
/**
 * Template Name: Doctor Appointment System Landing
 * Template Post Type: page
 *
 * Page:       /doctor-appointment-system/ (page 67557)
 * Body class: landing-page doctor-appointment-landing
 * CSS:        css/common-landing.css + css/doctor-appointment.css (both inlined in wp_head, inc/landing-pages.php)
 * Layout:     hero with form, clients, booking engine (plain list), 12-step flow (image + 2 lines, no cards),
 *             benefits (5 short lists), testimonials, FAQ, final form. Short copy, no number claims (10 Dec 2026).
 * JS:         none (FAQ uses native <details> + script.js initExclusiveDetails)
 * FAQ:        healthray_doctor_appointment_faq_items() in functions.php (page accordion + FAQPage schema)
 *
 * Rebuilt in code from the Elementor page; published copy preserved. Dropped on rebuild:
 *   - [journey_timeline]  (Our Story company timeline, out of place here)
 *   - Hospital Logo Slider (elementor-template 25539) -> native [hr_clients]
 *   - CTA footer (elementor-template 26869)            -> native .cta band
 *   - the app-store badge strip (peripheral)
 * The hero lead form keeps the same CF7 form id (9a13f7a).
 */
$hr_media    = 'https://healthray.com/wp-content/uploads';
$hr_appt_faq = function_exists('healthray_doctor_appointment_faq_items') ? healthray_doctor_appointment_faq_items() : array();
$hr_check    = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';

// End-to-end flow: 12 features, each with its cover image (uploads 2025/11). Short, plain copy; no number claims.
$hr_flow = array(
	array('Dynamic-Appointment-Queue', 'Live appointment queue', 'See the whole day at a glance: who booked, who checked in and who is with the doctor now, with the expected waiting time.'),
	array('Front-Desk-Workflow-Hub', 'Front desk on one screen', 'Confirm, check in and reschedule from one screen. A cancelled slot opens for booking at once, with no double bookings.'),
	array('Multi-Resource-Booking', 'Rooms, OT and machines too', 'Book an operation theatre, nurse, technician or machine with the appointment. The system checks it is free first.'),
	array('Instant-Check-In-Alerts', 'Check-in alerts for doctors', 'The doctor is told when a patient checks in and sees how long they have waited.'),
	array('Connected-with-Records-and-Billing', 'Linked to records and billing', 'Each appointment opens the patient record. Notes, prescriptions and the bill are added to the same visit.'),
	array('Zero-No-Shows', 'Fewer no-shows', 'Reminders go on WhatsApp, SMS and email before the visit. Patients confirm, reschedule or cancel in one tap.'),
	array('Experience-Feedback-Loop', 'Feedback after every visit', 'A short feedback form goes to the patient after the visit, and the answers show up as simple trend reports.'),
	array('Automatic-follow-up-stages-of-appointments', 'Status everyone can see', 'Scheduled, checked in, waiting, with the doctor, done: reception, nurses and doctors see the same status.'),
	array('Cross-platform-Calendar-Syncing', 'Google, Outlook and iCal sync', 'Bookings appear in the doctor\'s own calendar, and personal time blocked there is closed for booking.'),
	array('Appointment-History-and-Analytics', 'History and reports', 'Search past appointments in seconds and see the busiest hours, cancellations and demand by doctor or department.'),
	array('Guided-Setup-and-Training', 'Setup and training by our team', 'We set up your schedules, departments, user rights and message templates, and train your staff.'),
	array('Doctor-Staff-and-Patient-Custom-Logins', 'Own login for every role', 'Doctors, front desk and patients each get their own login and see only what they need.'),
);

// "What it means for your clinic": five groups, three short points each (no cards).
$hr_benefits = array(
	array('Revenue', array(
		array('Fewer empty slots', 'Doctors stay busy, so the day is predictable.'),
		array('Waitlist fills cancellations', 'Patients who wanted an earlier time are told when a slot opens.'),
		array('Revenue by doctor and service', 'See what earns and where time is lost.'),
	)),
	array('Flexible', array(
		array('Your own slot lengths', 'Short follow-ups and long procedures, per department.'),
		array('Any device', 'Desktop, tablet or mobile, at the desk or away from it.'),
		array('Messages in your clinic name', 'Choose how and when reminders go out.'),
	)),
	array('Less manual work', array(
		array('Automatic confirmations', 'Confirmations, updates and follow-ups go out by themselves.'),
		array('One dashboard', 'Appointments, staff and resources in one place.'),
		array('Reports when you need them', 'Revenue, patient flow and cancellations, live.'),
	)),
	array('Data safety', array(
		array('Encrypted records', 'Records and transfers are encrypted. ISO 27001 certified.'),
		array('Role-based access', 'Staff see only what their role needs.'),
		array('Audit trail and backup', 'Every change is logged, and data is backed up in the cloud.'),
	)),
	array('Connected', array(
		array('Part of Healthray', 'Works with the EHR, billing, lab and pharmacy modules.'),
		array('Works with other tools', 'Connects to telemedicine tools, CRMs and other apps.'),
		array('Real-time sync', 'A change in one place shows everywhere at once.'),
	)),
);
?>
<main>

	<nav class="crumbs" aria-label="Breadcrumb">
		<div class="wrap"><ol>
			<li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
			<li><span aria-current="page">Doctor Appointment System</span></li>
		</ol></div>
	</nav>

	<section class="hero" aria-labelledby="hero-title" style="padding-top:42px">
		<div class="wrap hero-grid">
			<div>
				<p class="eyebrow">24/7 online booking &middot; fewer no-shows &middot; one connected system</p>
				<h1 id="hero-title">Doctor Appointment System Built for
					<span class="pulse-word">Modern Healthcare
						<svg viewBox="0 0 300 26" aria-hidden="true" preserveAspectRatio="none"><path class="ecg-path" d="M0 13 H70 l8-9 10 18 8-16 6 7 H140 l7-11 9 20 7-13 5 4 H300"/></svg>
					</span>
				</h1>
				<p class="hero-sub">Simplify scheduling, reduce no-shows, and manage every patient interaction through one intelligent system.</p>
				<ul class="hero-points">
					<li><?php echo $hr_check; ?> Patients book, reschedule or cancel online, 24/7</li>
					<li><?php echo $hr_check; ?> One live calendar for every doctor, department and branch</li>
					<li><?php echo $hr_check; ?> Automated WhatsApp, SMS and email reminders cut no-shows</li>
					<li><?php echo $hr_check; ?> Connected to patient records and billing, end to end</li>
				</ul>
				<p class="hero-proof"><strong>2,500+ hospitals &amp; clinics</strong> <span class="dot"></span> <strong>5M+ patient records</strong> <span class="dot"></span> Rated <strong>4.8/5</strong> on Capterra &amp; SoftwareSuggest</p>
			</div>
			<div class="lead-card" id="demo-form">
				<h2>Book a free appointment-system demo</h2>
				<p>See online booking, the live queue and automatic reminders set up for a clinic like yours, on a free video call.</p>
				<?php echo do_shortcode('[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]'); ?>
			</div>
		</div>
	</section>

	<?php echo do_shortcode('[hr_clients eyebrow="Trusted across India" title="Clinics and hospitals that run on Healthray"]'); ?>

	<section aria-labelledby="engine-title">
		<div class="wrap">
			<div class="section-head center">
				<p class="eyebrow">Smart booking engine</p>
				<h2 id="engine-title">Smart Doctor Appointment Booking System Engine</h2>
			</div>
			<ul class="plain-feats appt-engine">
				<li class="reveal">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg>
					<h3>Book any time, from anywhere</h3>
					<p>Patients book, reschedule or cancel online, 24/7, on mobile or desktop. Every booking lands in your system by itself.</p>
				</li>
				<li class="reveal">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M8 2v4M16 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg>
					<h3>One calendar for every doctor</h3>
					<p>Every doctor, department and branch in one live calendar, so branches never clash.</p>
				</li>
				<li class="reveal">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg>
					<h3>Rules for each speciality</h3>
					<p>Set slot length, gaps and visit types per department: 10-minute follow-ups or 40-minute procedures.</p>
				</li>
				<li class="reveal">
					<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v2M12 19v2M5 12H3M21 12h-2M18.4 5.6l-1.4 1.4M7 17l-1.4 1.4M18.4 18.4 17 17M7 7 5.6 5.6"/><circle cx="12" cy="12" r="4"/></svg>
					<h3>Smart slot suggestions</h3>
					<p>The system suggests free slots, stops overlaps and spreads each doctor's load across the day.</p>
				</li>
			</ul>
		</div>
	</section>

	<section class="soft" aria-labelledby="flow-title">
		<div class="wrap">
			<div class="section-head center">
				<p class="eyebrow">End to end</p>
				<h2 id="flow-title">End-to-End Clinic Scheduling Software Flow</h2>
				<p>From online booking to checkout, every step of the visit is tracked in one clinic scheduling software.</p>
			</div>
			<ul class="appt-flow">
				<?php foreach ($hr_flow as $hr_f) : ?>
					<li class="reveal">
						<img src="<?php echo esc_url($hr_media . '/2025/11/' . $hr_f[0] . '.webp'); ?>" width="480" height="320" loading="lazy" decoding="async" alt="<?php echo esc_attr($hr_f[1]); ?>">
						<h3><?php echo esc_html($hr_f[1]); ?></h3>
						<p><?php echo esc_html($hr_f[2]); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section aria-labelledby="means-title">
		<div class="wrap">
			<div class="section-head center">
				<p class="eyebrow">What it means for your clinic</p>
				<h2 id="means-title">A Healthcare Scheduling Software That Works as One</h2>
				<p>Scheduling, reminders and patient data work as one, inside Healthray's <a href="<?php echo esc_url(home_url('/clinic-management-software/')); ?>">clinic management software</a>.</p>
			</div>
			<div class="appt-ben">
				<?php foreach ($hr_benefits as $hr_b) : ?>
					<div class="reveal">
						<h3><?php echo esc_html($hr_b[0]); ?></h3>
						<ul>
							<?php foreach ($hr_b[1] as $hr_i) : ?>
								<li><b><?php echo esc_html($hr_i[0]); ?></b> <?php echo esc_html($hr_i[1]); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php echo do_shortcode('[hr_testimonials eyebrow="Loved by clinics" title="What healthcare teams say about Healthray"]'); ?>

	<section id="faq" class="soft" aria-labelledby="faq-title">
		<div class="wrap">
			<div class="section-head center">
				<p class="eyebrow">FAQ</p>
				<h2 id="faq-title">Frequently Asked Questions</h2>
			</div>
			<div class="faq-list hr-fq-list">
				<?php foreach ($hr_appt_faq as $hr_idx => $hr_faq) : ?>
					<details name="appt-faq"<?php echo 0 === $hr_idx ? ' open' : ''; ?>>
						<summary><?php echo esc_html($hr_faq['q']); ?></summary>
						<div class="answer"><?php echo esc_html($hr_faq['a']); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section aria-labelledby="cta-title" style="padding-top:0">
		<div class="wrap"><div class="cta">
			<div class="cta-grid">
				<div class="cta-copy">
					<h2 id="cta-title">Ready to Automate Your Appointments?</h2>
					<p>A free demo on a video call: online booking, the live queue and reminders, set up for your clinic or hospital.</p>
					<ul class="cta-points">
						<li><?php echo $hr_check; ?> Free demo, you do not have to buy</li>
						<li><?php echo $hr_check; ?> Data migration and staff training included</li>
						<li><?php echo $hr_check; ?> Support in English, Hindi and Gujarati</li>
					</ul>
				</div>
				<div class="lead-card">
					<h2>Book a free demo</h2>
					<p>Tell us about your clinic, and we call you to fix a time.</p>
					<?php echo do_shortcode('[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]'); ?>
				</div>
			</div>
			<svg class="ecg-bg" viewBox="0 0 1200 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 35 H200 l15-18 20 36 15-30 12 12 H480 l14-22 18 40 14-26 10 8 H800 l15-18 20 36 15-30 12 12 H1200"/></svg>
		</div></div>
	</section>

</main>
