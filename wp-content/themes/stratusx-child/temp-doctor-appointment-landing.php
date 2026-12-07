<?php
/**
 * Template Name: Doctor Appointment System Landing
 * Template Post Type: page
 *
 * Page:       /doctor-appointment-system/ (page 67557)
 * Body class: landing-page doctor-appointment-landing
 * CSS:        css/common-landing.css + css/doctor-appointment.css (both inlined in wp_head, functions.php section 7)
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

// End-to-end flow: the 12 features, each with its cover image (uploads 2025/11) and the page copy.
$hr_flow = array(
	array('Dynamic-Appointment-Queue', 'Dynamic Appointment Queue', 'You can view your entire day at a glance - see which patients booked, checked in, or are being seen now. This is just what the hospital appointment system of Healthray does. Instead of using messy registers or constant manual updates, you now rely on a live digital queue that updates automatically. The system colour-coded patient phases, indicated projected waiting times and provided your team with real-time visibility of bottlenecks.'),
	array('Front-Desk-Workflow-Hub', 'Front-Desk Workflow Hub', 'The main center of your functioning is your reception area. The Healthray clinic scheduling software converts it from a reactive desk to a proactive command center. Front-desk employees have the ability to confirm, check-in, update, and even do on-the-fly rescheduling all on a single dashboard. When a patient cancels, the slot opens instantly for rebooking - no lost notes, no double bookings, and no coordination chaos.'),
	array('Multi-Resource-Booking', 'Multi-Resource Booking', 'A real doctor appointment system should not be just simple scheduling - and Healthray provides this. Most clinics schedule not only people but also rooms, OTs, staff, machines and resources. You can allocate an operation theatre, nurse, technician or diagnostic machine, and the system checks availability and avoids conflicts. For large hospitals, this alone can save hours of coordination daily.'),
	array('Instant-Check-In-Alerts', 'Instant Check-In Alerts', 'Chaos in the waiting room destroys patient trust and wastes valuable time. The hospital appointment management system sends instant alerts to doctors when patients check in. Doctors can see who arrived and how long they have waited, adjusting consultations easily. No more front-desk staff chasing updates or making endless calls - communication with everyone is automatic.'),
	array('Connected-with-Records-and-Billing', 'Connected With Records and Billing', 'One of the largest drains on clinic productivity is manual data entry. Healthray connects every appointment directly to each patient\'s electronic health record and billing module. The system instantly adds the doctor\'s notes, prescriptions and invoices to the booking after each consultation. Your staff no longer waste time on data reconciliation; all data is in one place, ready when you need it.'),
	array('Zero-No-Shows', 'Zero No-Shows', 'Every clinic knows the frustration of empty slots and last-minute cancellations. Healthray solves this with automated appointment reminders over WhatsApp, SMS and email at set times before the appointment. With one tap, patients can confirm, reschedule or cancel, and every action updates your dashboard in real time. Clinics using this have recorded a 30-40% reduction in no-shows within weeks.'),
	array('Experience-Feedback-Loop', 'Experience Feedback Loop', 'Most systems end at checkout - Healthray does not. After every visit, the system automatically sends a short feedback form to the patient. You can monitor satisfaction, pinpoint staff or process problems, and use live patient feedback to improve the quality of care. The system compiles answers into trend reports that reveal what is working and what needs improvement.'),
	array('Automatic-follow-up-stages-of-appointments', 'Automatic Follow-up', 'Your team does not need constant back-and-forth - Healthray automates it. As a patient moves through each stage (scheduled, checked-in, waiting, engaged, completed) the system updates the status for everyone involved. Nurses, receptionists and doctors share the same real-time view of patient status, with no refresh or manual update needed.'),
	array('Cross-platform-Calendar-Syncing', 'Cross-platform Calendar Syncing', 'Physicians already use calendars on their phones or email. The online doctor appointment software by Healthray works directly with Google Calendar, Outlook and iCal, updating everywhere the moment a booking is made, changed or cancelled. When a physician blocks personal time, the system automatically marks that slot as unavailable - flexibility with no extra effort.'),
	array('Appointment-History-and-Analytics', 'Appointment History and Analytics', 'The system stores and indexes all your past appointments so you can search them in seconds. Healthray does not merely record - it provides insight. You can follow appointment trends, busiest periods and frequent cancellations by department or physician. Know which services are in demand, which slots fill fastest and which underperform, all visible on your dashboard.'),
	array('Guided-Setup-and-Training', 'Guided Setup and Training', 'Technology is only as good as how your team uses it, which is why Healthray provides one-on-one training with every new customer. During onboarding, our specialists configure your schedules, departments, user permissions and communication templates, and teach your staff the main operations - bookings, check-ins, follow-ups and reports. The support does not end at installation.'),
	array('Doctor-Staff-and-Patient-Custom-Logins', 'Doctor, Staff and Patient Custom Logins', 'Every role in your clinic has its own needs, and the online doctor appointment software by Healthray reflects them. Physicians get personal dashboards to see upcoming appointments, check patient reports and record clinical notes. Front-desk teams handle check-in, cancellations and messages without touching medical data. Patients log in to confirm bookings, see their history and leave feedback - each within a secure, role-based system.'),
);

// "What it means for your clinic": five outcome groups, three points each (title + copy).
$hr_benefits = array(
	array('eyebrow' => 'Profitability', 'items' => array(
		array('Maximize Billable Hours', 'A minute a doctor spends waiting costs income. Healthray intelligently fills calendars so your most valuable resource - your practitioners - stays productively occupied. A predictable schedule means predictable revenue.'),
		array('Fill Cancellations Automatically', 'With smart waitlists built into the hospital appointment booking system, no slot is left empty. The system automatically notifies patients who wanted earlier appointments, filling gaps instantly without extra calls.'),
		array('Revenue Intelligence', 'Track revenue by department, doctor and service type with powerful analytics. You know which processes are profitable and where efficiency is lost, so decisions are data-driven rather than assumption-based.'),
	)),
	array('eyebrow' => 'Adaptability', 'items' => array(
		array('Custom Slot Durations', 'Assign different durations to different processes within your doctor appointment schedule. From minute-long consultations to hours-long sessions, everything is flexible with precise accuracy.'),
		array('Multi-Device Access', 'The whole scheduling process works on desktop, tablet and mobile, so your staff can run operations even away from the desk. Accessibility meets reliability.'),
		array('Personalized Communication', 'Decide how and when patients get automated reminders. Send messages over WhatsApp, SMS or email under your clinic name, so communication stays professional and builds trust.'),
	)),
	array('eyebrow' => 'Productivity', 'items' => array(
		array('Reduce Manual Work', 'The clinic scheduling software automates confirmations, updates and follow-ups so your team is not buried in paperwork. What took hours now happens in seconds.'),
		array('Central Dashboard', 'Control every operation - appointments, staff and resources - from a single, intuitive panel. The doctor appointment software is your clutter-free control room.'),
		array('Instant Reports', 'Get real-time reports on revenue, patient flow and cancellations. Insight is built in, so you can steer the day with a clear view.'),
	)),
	array('eyebrow' => 'Data Protection', 'items' => array(
		array('Medical-Grade Security', 'Your hospital appointment system encrypts all records and transfers, keeping confidential patient information to the highest healthcare compliance standards.'),
		array('Role-Based Access', 'Tiered permissions ensure control is limited, privacy is preserved and sensitive information is reached only by authorized staff.'),
		array('Audit Trails and Backup', 'Every change is documented, every update is tracked and all data is stored in the cloud - so nothing is lost and every action is accountable.'),
	)),
	array('eyebrow' => 'Seamless Connections', 'items' => array(
		array('Part of the Healthray Suite', 'The appointment system is intertwined with the EHR, billing, lab and pharmacy modules to form a complete hospital ecosystem that works as one.'),
		array('API-Ready Integrations', 'The hospital appointment management system is compatible with third-party apps, telemedicine tools and CRMs, so your data never sits in isolation.'),
		array('Real-Time Sync', 'Update a patient record, raise a bill or reschedule an appointment, and the change appears immediately across every connected system.'),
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
				<p>See online booking, the live queue and automated reminders set up for a clinic like yours. Our team replies within one business day.</p>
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
			<div class="grid-3 appt-engine">
				<div class="card reveal">
					<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></span>
					<h3>Book Anytime, Anywhere</h3>
					<p>Healthray's doctor appointment system lets patients book, reschedule or cancel online 24/7, on mobile or desktop. Every booking updates your hospital appointment system automatically, so the front desk is freed up and patients get the autonomy they want - no more missed calls or double bookings.</p>
				</div>
				<div class="card reveal">
					<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M8 2v4M16 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg></span>
					<h3>Calendar Control</h3>
					<p>Healthray centralizes every doctor, department and location into a single calendar. See your whole organization's day at a glance, and make or cancel appointments without jumping between systems. Live updates keep doctors, staff and patients on track - for multi-branch clinics, that means no scheduling conflicts and full visibility.</p>
				</div>
				<div class="card reveal">
					<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg></span>
					<h3>Specialty-Based Rules</h3>
					<p>Each area of medicine runs differently, and your software should know that. Set specific slot lengths, buffer times and session types for each department. Whether it is 10-minute general-practice follow-ups or 40-minute cardiology procedures, the system keeps the clinical flow on track so your day runs the way you want.</p>
				</div>
				<div class="card reveal">
					<span class="icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v2M12 19v2M5 12H3M21 12h-2M18.4 5.6l-1.4 1.4M7 17l-1.4 1.4M18.4 18.4 17 17M7 7 5.6 5.6"/><circle cx="12" cy="12" r="4"/></svg></span>
					<h3>AI-Assisted Suggestions</h3>
					<p>Every appointment is smartly automated. The system uses AI to suggest the best time slots, avoid overlaps and plan the doctor's workload, studying your historical data to keep things running smoothly day after day. Your schedule fills more constructively around patient traffic, and staff are never overbooked.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="soft" aria-labelledby="flow-title">
		<div class="wrap">
			<div class="section-head center">
				<p class="eyebrow">End to end</p>
				<h2 id="flow-title">End-to-End Clinic Scheduling Software Flow</h2>
				<p>At your clinic, appointments are more than time slots - they represent trust and consistency. Healthray turns your scheduling process into one smart, automated flow that tracks every step, from online booking to patient checkout. It is not another tool to manage; it is the system that manages everything.</p>
			</div>
			<div class="grid-3 appt-flow">
				<?php foreach ($hr_flow as $hr_f) : ?>
					<div class="card reveal">
						<div class="appt-flow__media">
							<img src="<?php echo esc_url($hr_media . '/2025/11/' . $hr_f[0] . '.webp'); ?>" width="480" height="320" loading="lazy" decoding="async" alt="<?php echo esc_attr($hr_f[1]); ?>">
						</div>
						<h3><?php echo esc_html($hr_f[1]); ?></h3>
						<p><?php echo esc_html($hr_f[2]); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section aria-labelledby="means-title">
		<div class="wrap">
			<div class="section-head center">
				<p class="eyebrow">What it means for your clinic</p>
				<h2 id="means-title">A Healthcare Scheduling Software That Works as One</h2>
				<p>The beauty of an end-to-end system lies not only in automation but in alignment. As part of Healthray's clinic management software, scheduling, communication and data come together under a single roof - no patient left behind, no open slots, and no effort spent just staying informed. The whole process, from booking to checkout, goes smoothly.</p>
			</div>
			<?php foreach ($hr_benefits as $hr_b) : ?>
				<div class="appt-ben reveal">
					<h3 class="appt-ben__title"><?php echo esc_html($hr_b['eyebrow']); ?></h3>
					<div class="grid-3">
						<?php foreach ($hr_b['items'] as $hr_i) : ?>
							<div class="card">
								<h4><?php echo esc_html($hr_i[0]); ?></h4>
								<p><?php echo esc_html($hr_i[1]); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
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
					<p>Healthray's doctor appointment system makes scheduling easy, improves the patient experience and keeps your clinic running at maximum efficiency. Book a free demo and see how the most advanced hospital appointment booking system can transform your operations.</p>
					<ul class="cta-points">
						<li><?php echo $hr_check; ?> Free demo - no credit card required</li>
						<li><?php echo $hr_check; ?> Data migration and staff training included</li>
						<li><?php echo $hr_check; ?> Live in a week with guided onboarding</li>
					</ul>
				</div>
				<div class="lead-card">
					<h2>Book a free demo</h2>
					<p>Tell us about your clinic and we will show the appointment system set up for you.</p>
					<?php echo do_shortcode('[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]'); ?>
				</div>
			</div>
			<svg class="ecg-bg" viewBox="0 0 1200 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 35 H200 l15-18 20 36 15-30 12 12 H480 l14-22 18 40 14-26 10 8 H800 l15-18 20 36 15-30 12 12 H1200"/></svg>
		</div></div>
	</section>

</main>
