<?php
/**
 * Template Name: Healthray - Medical College Software
 * Template Post Type: page
 *
 * Page:   /solutions/medical-college/ (page 82836).
 * Source: marketing's package "healthray-medical-college-wordpress" (28 Nov 2026). Words, pictures and spacing are approved.
 * Files:  css/medical-college.css and js/medical-college.js (enqueued in inc/assets.php, is_page_template('temp-medical-college.php')).
 *         Page pictures and video: media library uploads/2026/11. Faces and badges: existing media library files.
 *         Hospital logos: assets/ppc-hims/ (same as the billing page).
 * Form:   CF7 8bc4c78 "Medical college software", in the hero card and in the site popup (#myPopup).
 *         Its 2 steps and the "+91" box run in js/medical-college.js. Every "Book a free demo" button has .hr-cta-btn.
 * SEO:    title and description in Yoast. FAQ schema: healthray_mc_solution_faq_items() in functions.php
 *         (the same list prints the FAQ below). Video schema and hero preload: functions.php section 7.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

$hr_mc_form = '[contact-form-7 id="8bc4c78" title="Medical college software"]';

add_filter( 'hr_ppc_popup_args', static function () use ( $hr_mc_form ) {
	return array(
		'form'  => $hr_mc_form,
		'title' => 'See your teaching hospital on Healthray',
		'text'  => 'In a free 30-minute video call we show Healthray set up for a hospital your size.',
	);
} );

$hr_up   = 'https://healthray.com/wp-content/uploads/2026/11/';
$hr_logo = get_stylesheet_directory_uri() . '/assets/ppc-hims/';
$hr_links = array(
	'multispeciality' => get_permalink( 82553 ),
	'chains'          => home_url( '/solutions/hospital-chains/' ),
);
$hr_mc_faqs = function_exists( 'healthray_mc_solution_faq_items' ) ? healthray_mc_solution_faq_items() : array();
?>
<div class="hr-mc">
<div class="page">
  <section class="a-hero bgv"><div class="in">
    <div class="a-l">
      <div class="a-copy">
        <h1 class="h1">Medical college software that makes an ABHA ID for <em>every patient in your teaching hospital</em>.</h1>
        <p class="lead"><span class="ld-full">NMC now checks your hospital's records on the ABDM dashboard. Healthray runs your whole teaching hospital, from registration to discharge, and makes the ABHA ID right at the registration counter.</span><span class="ld-short">NMC now checks your hospital's records on the ABDM dashboard. Healthray runs the whole hospital and makes the ABHA ID at registration.</span></p>
      </div>
      
      <div class="a-trust">
        <div class="hrow">
          <div class="faces" aria-hidden="true"><img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt=""><img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Monil-Parmar-150x150.webp" alt=""><img src="https://healthray.com/wp-content/uploads/2024/04/Dr.-Vimal-Dhaduk-150x150.webp" alt=""><img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Arpit-gajjar-150x150.webp" alt=""></div>
          <p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
        </div>
        <div class="hrow">
          <div class="tiles"><span><img src="https://healthray.com/wp-content/uploads/2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified"></span><span><img src="https://healthray.com/wp-content/uploads/2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="ABDM"></span><span><img src="https://healthray.com/wp-content/uploads/2025/07/NHA.webp" alt="NHA approved"></span><span><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001"></span></div>
          <p><b>NABH certified, follows ABDM rules</b><br>NHA approved · ISO 27001 data security</p>
        </div>
        <div class="rates"><span><b>4.8</b> <i class="stars">★★★★★</i> Google</span><span><b>4.8</b> <i class="stars">★★★★★</i> Capterra</span><span><b>5.0</b> <i class="stars">★★★★★</i> G2</span></div>
      </div>
    </div>
    <div class="card" id="a-form">
      <h2>See your teaching hospital on Healthray</h2>
      <p>In a free 30-minute video call we show Healthray set up for a hospital your size.</p>
      <?php if ( shortcode_exists( 'contact-form-7' ) ) { echo do_shortcode( $hr_mc_form ); } ?>
      <p class="small" style="text-align:center">The demo is free. You do not have to buy.</p>
    </div>
  </div></section>
  <section class="logos" aria-label="Hospitals using Healthray"><div class="in">
    <p class="lg-label">Hospitals and medical colleges that use Healthray</p>
    <div class="marquee"><div class="marquee-track" id="lgtrack">
      <ul id="lglist">
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>shri-manakula-vinayak-medical-college.webp" alt="Sri Manakula Vinayagar Medical College, Puducherry"></span><span class="lg-badge mc">Medical college · 1,100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-medical-college.webp" alt="Heritage Medical College, Varanasi"></span><span class="lg-badge mc">Medical college · 1,000 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>hzb-arogyam-multispeciality-hospital.webp" alt="HZB Arogyam Multispeciality Hospital, Hazaribagh, Jharkhand" width="1336" height="534"></span><span class="lg-badge">150 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>vibrant-hospital.webp" alt="Vibrant Multispecialty Hospital, Vapi" width="1600" height="489"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2025/08/Shraddha-Arogya-Mandir.webp" alt="Shraddha Arogya Mandir, Vapi"></span><span class="lg-badge">120+ beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>parivar-super-speciality-hospital.webp" alt="Parivar Super Speciality Hospital, Madhya Pradesh"></span><span class="lg-badge">140 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jeevan-rekha-hospital.webp" alt="Jeevan Rekha Hospital, West Bengal"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>budha-baba-multispeciality-hospital.webp" alt="Budha Baba Multispecialty Hospital, Cuttack, Odisha"></span><span class="lg-badge">130 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>pims-multi-superspeciality-hospital.webp" alt="PIMS Multi-Superspeciality Hospital, Udaipur"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jj-plus-hospitals.webp" alt="JJ Plus Hospitals"></span><span class="lg-badge">135 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jabalpur-hospital-research-center.webp" alt="Jabalpur Hospital &amp; Research Centre, Jabalpur, MP"></span><span class="lg-badge">350 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2025/08/Prabh-Aasra-Unified-Family.webp" alt="Prabh Aasra Charitable Hospital, Punjab"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-hospital.webp" alt="Heritage Hospital, Noida"></span><span class="lg-badge">100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>universal-hospital.webp" alt="Universal Hospital, Surat"></span><span class="lg-badge">250 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jupiter-hospital-group.webp" alt="Jupiter Hospital Group, Vadodara"></span><span class="lg-badge">100 beds</span></li>
      </ul>
    </div></div>
  </div></section>
  <section class="sec tint" id="how" aria-labelledby="walkTitle"><div class="in">
    <div class="sh c">
      <p class="eyebrow">Video tour</p>
      <h2 id="walkTitle">Watch a day at a <span class="hl">teaching hospital on Healthray</span></h2>
      <p class="lead">See ABHA registration, a busy OPD, the wards and the numbers your dean asks for. Patient names are made up. The screens are real Healthray.</p>
    </div>
    <div class="frame"><video id="walk" muted playsinline loop preload="none" poster="<?php echo esc_url( $hr_up ); ?>mc-tour-poster.webp" data-poster-phone="<?php echo esc_url( $hr_up ); ?>mc-tour-sq-poster.webp" aria-label="Healthray at a demo teaching hospital: ABHA at the registration counter, the OPD token board, the doctor admitting a patient, a bed picked on the bed board, and the dean's screen at 10 am. Click to pause or play."><source src="<?php echo esc_url( $hr_up ); ?>mc-tour-phone.mp4" type="video/mp4" media="(max-width:640px)"><source src="<?php echo esc_url( $hr_up ); ?>mc-tour.mp4" type="video/mp4"></video><button class="vplay" id="vplay" type="button" aria-label="Play the video"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></button></div>
    <div class="walk-cta">
      <p><b>Want to see it with your own hospital?</b> Book a free 30-minute demo.</p>
      <a class="btn hr-cta-btn" href="#a-form">Book a free demo</a>
    </div>
  </div></section>
  <section class="sec s4c" id="nmc">
    <div class="in">
      <div class="sh"><h2>What NMC checks in your hospital software, <span class="hl">and how Healthray does it</span></h2><p class="lead">NMC's notice of 17 July 2026 asks your hospital software (HMIS) to do these 4 things.</p></div>
      <div class="c4grid"><article class="c4 blue"><h3>An ABHA ID for every patient</h3><p>At the registration counter, staff make a new <a class="in-link" href="https://healthray.com/abdm/">ABHA ID</a> with the patient's Aadhaar or mobile number, or check the ABHA ID the patient already has. This works for OPD, IPD and emergency patients.</p><div class="c4pic"><img class="" src="<?php echo esc_url( $hr_up ); ?>s4-abha-m.webp" alt="Add Patient via ABHA: Aadhaar number and OTP, then ABHA verified for Mrs. Priya Mehta and Add patient to OPD. Sample patient" width="1040" height="840" loading="lazy"></div></article><article class="c4 mint"><h3>Every visit saved under the patient's ABHA ID</h3><p>OPD, IPD and emergency visits are saved in one patient file with the ABHA number. So each patient is counted once, with their department and doctor.</p><div class="c4pic"><img class="" src="<?php echo esc_url( $hr_up ); ?>s4-visits-m.webp" alt="Today's patients from OPD, emergency and IPD, each with ABHA ticked, and the patient file with the ABHA number. Sample patients" width="1040" height="840" loading="lazy"></div></article><article class="c4 peach"><h3>Your hospital ID (HFR) and doctor IDs (HPR) in the software</h3><p>NMC checks these IDs. Healthray adds them for you, so every patient record shows the right hospital and doctor.</p><div class="c4pic"><div class="proof4 ids4"><div class="pf-h"><span class="pf-i">✓</span>ABDM IDs set in Healthray</div>
  <div class="pf-row"><span>Hospital · HFR ID</span><b>IN24XXXXXXXX <i class="ok">✓</i></b></div>
  <div class="pf-row"><span>Dr. Rohan Shah · Medicine</span><b>HPR ID <i class="ok">✓</i></b></div>
  <div class="pf-row"><span>Dr. Kavita Joshi · Surgery</span><b>HPR ID <i class="ok">✓</i></b></div>
  <div class="pf-row"><span>Dr. Nikhil Rana · Orthopaedics</span><b>HPR ID <i class="ok">✓</i></b></div>
  <p class="pf-s">Sample hospital and doctors.</p></div></div></article><article class="c4 lilac"><h3>Patient records linked to ABHA, and registration by QR code (Scan &amp; Share)</h3><p>NMC checks that patient records are linked to ABHA on the ABDM dashboard. Healthray is on the government's ABDM partner list and has passed all 3 ABDM steps (M1, M2, M3). Patients can also register by scanning your hospital's QR code.</p><div class="c4pic"><div class="proof4"><div class="pf-h"><span class="pf-i">✓</span>ABDM partner · Hospital software (HMIS)</div>
  <div class="pf-row"><span>Company</span><b>Healthray Technologies Pvt. Ltd.</b></div>
  <div class="pf-row"><span>Linked with ABDM on</span><b>31 August 2023</b></div>
  <div class="pf-row"><span>ABDM steps passed</span><b><i class="ok">M1 ✓</i> <i class="ok">M2 ✓</i> <i class="ok">M3 ✓</i></b></div>
  <div class="pf-row"><span>Scan &amp; Share</span><b><i class="ok">✓</i></b></div>
  <p class="pf-s">ABDM partner list: abdm.gov.in</p></div></div></article></div>
    </div>
  </section>
  <section class="sec tint m6" id="numbers">
    <div class="in">
      <div class="cc6head"><div class="sh"><h2>Your hospital's numbers, <span class="hl">ready on the day the assessors come</span></h2><p class="lead">On inspection day, NMC assessors count filled beds at 10 am, and OPD patients, lab tests and X-rays up to 2 pm. They also check that every patient is real. This is from NMC's guide for assessors.</p></div><div class="cc6nav"><button type="button" class="cc6prev" aria-label="Previous">‹</button><button type="button" class="cc6next" aria-label="Next">›</button></div></div>
      <div class="cc6view" id="cc6view"><div class="cc6track" id="cc6track"><article class="cc6 on" data-i="0"><div class="cc6pic blue"><picture><source media="(max-width:640px)" srcset="<?php echo esc_url( $hr_up ); ?>s6-beds-m.webp" width="1040" height="880"><img class="m6-img" src="<?php echo esc_url( $hr_up ); ?>s6-beds-d.webp" alt="Bed board at 10:00 am: 412 beds with a patient, 71 free, 17 being cleaned, shown ward by ward. Bed 14 in Ward 6 opens Arjun Nair, General Surgery, ABHA linked. Sample data" width="2000" height="1280" loading="eager"></picture></div><div class="cc6tx"><span class="m6-when">10:00 am</span><h3>Filled beds, ward by ward</h3><p><a class="in-link" href="https://healthray.com/modules/ipd-management/">All your beds</a> are on one screen. Open it at 10 am and you see the filled beds without calling any ward.</p></div></article><article class="cc6" data-i="1"><div class="cc6pic mint"><picture><source media="(max-width:640px)" srcset="<?php echo esc_url( $hr_up ); ?>s6-opd-m.webp" width="1040" height="880"><img class="m6-img" src="<?php echo esc_url( $hr_up ); ?>s6-opd-d.webp" alt="OPD by department up to 2:00 pm: General Medicine 214, General Surgery 168, Obstetrics and Gynaecology 132, Paediatrics 121 and more, 853 in all, each with ABHA. Sample data" width="2000" height="1280" loading="eager"></picture></div><div class="cc6tx"><span class="m6-when">Up to 2:00 pm</span><h3>OPD patients by department</h3><p>Every OPD patient is registered under a department and a doctor. One report shows the count for each department and the time each patient came.</p></div></article><article class="cc6" data-i="2"><div class="cc6pic peach"><picture><source media="(max-width:640px)" srcset="<?php echo esc_url( $hr_up ); ?>s6-check-m.webp" width="1040" height="880"><img class="m6-img" src="<?php echo esc_url( $hr_up ); ?>s6-check-d.webp" alt="Patient file of Arjun Nair with ABHA number, admission to Ward 6, doctor's notes, lab and X-ray reports, nurse's notes and bill, all ticked. Sample patient" width="2000" height="1280" loading="eager"></picture></div><div class="cc6tx"><span class="m6-when">During the visit</span><h3>Show any patient the assessor asks for</h3><p>If the assessor points to a bed, open that patient's file. It has the ABHA ID, doctor's and nurse's notes, lab and X-ray reports, and the bill.</p></div></article><article class="cc6" data-i="3"><div class="cc6pic sky"><picture><source media="(max-width:640px)" srcset="<?php echo esc_url( $hr_up ); ?>s6-today-m.webp" width="1040" height="880"><img class="m6-img" src="<?php echo esc_url( $hr_up ); ?>s6-today-d.webp" alt="Hospital today: 412 of 500 beds filled, 46 admitted, 38 discharged, average stay 5.2 days, 853 OPD patients. Sample data" width="2000" height="1280" loading="eager"></picture></div><div class="cc6tx"><span class="m6-when">Every day</span><h3>No extra register to fill before the inspection</h3><p>One screen shows today's filled beds, admissions, discharges and OPD. The numbers come from your staff's daily work, so nobody writes a register by hand.</p></div></article></div></div>
      <div class="cc6dots" id="cc6dots"></div>
      <div class="m6-after"><p><b>Want to see your 10 am bed count?</b> We show it in the free demo.</p><a class="btn hr-cta-btn" href="#a-form">Book a free demo</a></div>
    </div>
  </section>
  <section class="sec m5" id="size">
    <div class="in">
      <div class="sh"><h2>Healthray runs teaching hospitals <span class="hl">of any size</span></h2><p class="lead">There is no limit on beds. The biggest medical college on Healthray today has 1,100 beds. Here is how it handles the morning OPD queue, many wards and every department your students train in.</p></div>
      <div class="z5rows"><div class="z5row"><div class="z5tx"><span class="z5n">01</span><h3>Every department, from emergency to MRD</h3><p>OPD, emergency, wards, ICU, OT, lab, radiology, blood bank, pharmacy, billing and MRD (medical records) all work in Healthray. A surgeon sees the X-ray report without calling anyone. Healthray covers 30+ specialities.</p></div><div class="z5pic"><picture><source media="(max-width:640px)" srcset="<?php echo esc_url( $hr_up ); ?>s5-file-m.webp" width="1040" height="880"><img class="m5-img" src="<?php echo esc_url( $hr_up ); ?>s5-file-d.webp" alt="One patient file: OPD visit, lab results, X-ray report, admission to Ward 6, surgery booked, deposit and ward medicines, each with its department and time. Sample patient" width="2000" height="1280" loading="lazy"></picture></div></div><div class="z5row flip"><div class="z5tx"><span class="z5n">02</span><h3>Many counters and wards working at the same time</h3><p><a class="in-link" href="https://healthray.com/modules/opd-management/">Registration counters</a>, nurse stations, doctors' desks and billing counters each have their own login, and all work at once.</p></div><div class="z5pic"><picture><source media="(max-width:640px)" srcset="<?php echo esc_url( $hr_up ); ?>s5-staff-m.webp" width="1040" height="880"><img class="m5-img" src="<?php echo esc_url( $hr_up ); ?>s5-staff-d.webp" alt="Staff logins: registration counters, Ward 6 nurse, surgery doctor, pharmacist and billing, each with their own login. Sample staff" width="2000" height="1280" loading="lazy"></picture></div></div><div class="z5row"><div class="z5tx"><span class="z5n">03</span><h3>Keeps working when the internet stops</h3><p>Put Healthray on a server inside your hospital, or use it online and on your own server together. Then OPD, billing and pharmacy keep running when the internet stops, and your data stays in your hospital.</p></div><div class="z5pic"><div class="m5-field peach"><div class="proof4 m5c"><div class="pf-h"><span class="pf-i">✓</span>Where Healthray runs</div>
  <div class="m5-two"><div><b>Online (cloud)</b><span>Open it on any computer in the hospital</span></div><div><b>Your own server</b><span>Works without internet</span></div></div></div></div></div></div></div>
    </div>
  </section>
  <section class="sec tint m7" id="switch">
    <div class="in">
      <div class="k7">
        <div class="k7card"><div class="k7big"><b>0 days</b><span>of work stopped at 7 hospitals when they moved to Healthray</span></div><div class="k7small"><b>Under 2 weeks</b><span>to start using Healthray at most of them (100 to 300+ beds). The longest took 18 working days.</span></div><p class="m7-note">From the hospital stories on healthray.com.</p></div>
        <div class="k7r"><div class="sh"><h2>Switch to Healthray <span class="hl">without stopping the hospital</span></h2><p class="lead">One department starts at a time, so OPD, wards and billing keep running while the rest wait their turn.</p></div><ol class="k7list"><li><span class="m7-lab">Before you start</span><h3>We first learn how each department works</h3><p>Our team sits with each department, as we did for a week each at Shraddha Aarogya Mandir, and moves your patient data from the old software. You choose a start date that is not close to the NMC inspection.</p></li><li><span class="m7-lab">First</span><h3>Registration and OPD</h3><p>The counters start on Healthray first, so ABHA IDs are made from day one.</p></li><li><span class="m7-lab">Next</span><h3>Wards, admission and billing</h3><p>Nurses and the billing counter start, one ward at a time. Other wards keep working the old way until their turn.</p></li><li><span class="m7-lab">Last</span><h3>Lab, radiology and pharmacy</h3><p>They start once doctors order tests and medicines in Healthray, so every order reaches the patient's file.</p></li></ol><div class="k7more"><div class="k7m"><span class="m7-lab">Your staff</span><h3>We train your staff at your hospital</h3><p>We train reception, nurses, doctors, pharmacy and billing at your hospital, one group at a time. So staff who are not good with computers learn only what their job needs.</p></div><div class="k7m"><span class="m7-lab">After you start</span><h3>Support 24 hours, every day</h3><p>A teaching hospital never closes, so our support team answers 24 hours a day, in English, Hindi and Gujarati.</p></div></div></div>
      </div>
    </div>
  </section>
  <section class="sec m8 n8" id="price">
    <div class="in">
      <div class="sh"><h2>What Healthray costs <span class="hl">for a teaching hospital</span></h2><p class="lead">There is no fixed price list, because every teaching hospital uses a different set of departments. Three things decide your price.</p></div>
      <div class="n8grid"><div class="n8big"><b>24 hours</b><span>to get your price in writing, after the demo</span></div><ol class="n8list"><li><h3>Number of beds</h3><p>You pay for the beds your teaching hospital has today.</p></li><li><h3>Departments you use</h3><p>Pay for the departments you use. Add more later in the same software.</p></li><li><h3>Online or your own server</h3><p>Where Healthray runs changes the price. Our online servers are in India.</p></li></ol></div>
      <div class="n8foot"><div><p class="m8-note">No extra charge for staff training or moving your old data. WhatsApp and SMS messages are paid separately.</p></div><a class="btn hr-cta-btn" href="#a-form">Get a price for my hospital</a></div>
    </div>
  </section>
  <section class="sec m9" id="faq">
    <div class="in c9">
      <div class="c9h"><h2 class="m9h">Questions <span class="hl">medical colleges ask us</span></h2><p class="m9ask">Did not find yours? <a class="hr-cta-btn" href="#a-form">Ask it in the free demo</a>.</p></div>
      <div class="c9list hr-fq-list"><?php foreach ( array_values( $hr_mc_faqs ) as $hr_i => $hr_q ) : ?><details class="q9" name="mc-faq"<?php echo 0 === $hr_i ? ' open' : ''; ?>><summary><?php echo esc_html( $hr_q['q'] ); ?></summary><div class="q9a"><p><?php echo esc_html( $hr_q['a'] ); ?></p></div></details><?php endforeach; ?></div></div>
    </div>
  </section>
  <section class="sec tint z10" id="book">
    <div class="in z10c">
      <div class="z10h"><h2>Get your teaching hospital on Healthray <span class="hl">before the next NMC visit</span></h2><p class="lead">Tell us your beds and college name. We call only to fix your demo time.</p></div>
      <div class="z10btns"><a class="btn hr-cta-btn" href="#a-form">Book a free demo</a><a class="btn line" href="#" data-share>Send this page to your dean</a></div>
      <p class="z10alt"><span>One hospital, not a college? <a href="<?php echo esc_url( $hr_links['multispeciality'] ); ?>">See software for multispeciality hospitals</a></span><span class="z10dot" aria-hidden="true"> · </span><span>More than one hospital? <a href="<?php echo esc_url( $hr_links['chains'] ); ?>">See software for hospital chains</a></span></p>
    </div>
  </section>

<div class="mbar" id="mbar"><a class="btn hr-cta-btn" href="#a-form">Book a free demo</a></div>
</div>
</div>
