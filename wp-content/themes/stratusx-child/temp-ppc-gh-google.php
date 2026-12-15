<?php

/**
 * Template Name: PPC - HMS Google Ghana
 * Ghana Google Ads page (page 83289, /ppc/hms-google-ghana/). Key "gh" (hr_ppc_page_key()): css/ppc-gh.css printed
 * inline and js/ppc-gh.js by inc/ppc-pages.php. Every button opens the lead popup (.hr-cta-btn), with the same form as the hero.
 * Pictures from the Media Library (same logos and badges as the other PPC pages). SAMPLE: the two doctor photos (sample-doctor-*.webp); product pictures use example numbers.
 */

defined('ABSPATH') || exit;

// Settings for js/ppc-gh.js: Google Ads conversion as AW-XXX/label (fired when the form is sent).
$ppc_gh = array(
  'adsConversion' => '',
);
wp_add_inline_script('ppc-gh', 'var hrPpcGh = ' . wp_json_encode($ppc_gh) . ';', 'before');

// Lead popup opened by every .hr-cta-btn: same "PPC Form" as the hero card.
add_filter('hr_ppc_popup_args', function () {
  return array(
    'form'  => '[contact-form-7 id="11eec7d" title="PPC Form"]',
    'title' => 'Book a free demo',
    'text'  => '30 minutes, for a hospital or clinic of your size.',
  );
});

$gh_img = 'https://healthray.com/wp-content/uploads/2026/12/'; // doctor photos and product screens
$gh_logos = array(
  '2025/02/St.-Niklaus-Medical-Center'    => array('St. Niklaus Medical Center', 385, 171),
  '2025/02/Redbridge-Healthcare'         => array('Redbridge Healthcare', 338, 158),
  '2025/02/Riverfront-Medical-Hub'       => array('Riverfront Medical Hub', 348, 201),
  '2025/02/Havanacare-Specialist-Clinic' => array('Havanacare Specialist Clinic', 313, 115),
  '2025/04/Biosystems-Healthcare'        => array('Biosystems Healthcare', 141, 141),
  '2025/04/Royal-Hands-Healthcare'       => array('Royal Hands Healthcare', 500, 500),
  '2025/02/EuroCure-MultiCare-Hospital'  => array('EuroCure MultiCare Hospital', 339, 196),
);
?>
<div class="page">

  <!-- Section 1 · Hero -->
  <header class="top"><div class="wrap">
    <span class="brand"><img src="https://healthray.com/wp-content/uploads/2024/02/Healthray-Logo.svg" alt="Healthray" width="150" height="34"><span class="fb">Healthray</span></span>
    <div class="top-right"><a class="btn btn-sm hr-cta-btn" href="#a-form">Book a free demo</a></div>
  </div></header>

  <main>
  <div class="d2">
  <section class="hero" id="a-form"><div class="wrap grid">
    <div>
      <span class="eyebrow"><span class="flag"><i></i><i></i><i></i></span>Hospital management system · Ghana</span>
      <h1>Hospital management system that <span>stops money going missing</span></h1>
      <p class="sub">Bills, MoMo and NHIS claims in one system. Your patient records are always yours.</p>
      <div class="cards">
        <div class="card iso">
          <span class="seal"><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"></span>
          <span class="seal"><img src="https://healthray.com/wp-content/uploads/2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified hospital software" width="150" height="150"></span><div><b>ISO 27001 and NABH certified</b><small>5 million+ patient records · none ever leaked</small></div>
        </div>
        <div class="card"><span class="logo noimg"><span class="fb">Google</span></span><span class="score">4.8</span><em>★★★★★</em></div>
        <div class="card"><span class="logo"><img src="https://healthray.com/wp-content/uploads/2023/11/capterra-1.webp" alt="Capterra"></span><span class="score">4.8</span><em>★★★★★</em></div>
        <div class="card"><span class="logo"><img src="https://healthray.com/wp-content/uploads/2024/05/g2-logo.webp" alt="G2"></span><span class="score">5.0</span><em>★★★★★</em></div>
      </div>
      <p class="used">Used by <b>2,500+ hospitals and clinics</b></p>
    </div>
    <div class="form-card">
      <h2>Book a free demo</h2>
      <p class="fc-sub">30 minutes, for a hospital or clinic of your size.</p>
      <?php // Shared "PPC Form", the same as the Kenya pages; js/ppc-gh.js puts +233 in front of the number. ?>
      <?php echo do_shortcode('[contact-form-7 id="11eec7d" title="PPC Form"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <p class="fine">We call you once to agree a time. We never give your number to anyone.</p>
    </div>
  </div></section>
  </div>

  <!-- Section 3 · Logo strip -->
  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>Hospitals and clinics already using Healthray hospital software</p>
    <div class="marquee"><div class="marquee-track">
      <?php foreach (array(false, true) as $gh_copy) : ?>
      <ul<?php echo $gh_copy ? ' aria-hidden="true"' : ''; ?>>
        <li><span class="logo-txt"><b>The Cardiac Clinic</b></span></li>
        <li><span class="logo-txt"><b>Tender Love Medcare</b></span></li>
        <?php foreach ($gh_logos as $gh_file => $gh_logo) : ?>
        <li><img src="<?php echo esc_url('https://healthray.com/en-ng/wp-content/uploads/sites/2/' . $gh_file . '.webp'); ?>" alt="<?php echo $gh_copy ? '' : esc_attr($gh_logo[0]); ?>" width="<?php echo (int) $gh_logo[1]; ?>" height="<?php echo (int) $gh_logo[2]; ?>" loading="lazy" decoding="async"></li>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div></div>
  </div></section>

  <!-- Section 4 · Where money goes missing -->
  <section class="s4 c1"><div class="wrap">
    <div class="s4-hd"><h2>Six places where your hospital <span>loses money</span></h2><p>Most hospitals and clinics lose money in the same six places.</p></div>
    <div class="c1-t">
      <div class="c1-r c1-h"><span></span><span>Today</span><span>With Healthray</span></div>
      <div class="c1-r"><b>Records (OPD)</b><span>Patient sees the doctor before paying.</span><span class="ck">Payment or NHIS card is checked first.</span></div>
      <div class="c1-r"><b>Consulting room</b><span>Tests and drugs on paper never reach the bill.</span><span class="ck">What the doctor orders goes on the bill.</span></div>
      <div class="c1-r"><b>Lab</b><span>Tests are done with no bill.</span><span class="ck">Every test has a patient and a bill.</span></div>
      <div class="c1-r"><b>Dispensary</b><span>Drugs go out without a bill.</span><span class="ck">Every drug given is billed.</span></div>
      <div class="c1-r"><b>Cash office</b><span>MoMo goes to a staff member's own number.</span><span class="ck">You see what each cashier collected.</span></div>
      <div class="c1-r"><b>NHIS claims</b><span>Your claim is cut and you do not know why.</span><span class="ck">You see each cut and the reason.</span></div>
    </div>
    <div class="s4-end"><p>Which one costs you the most? We show you how to stop it on the demo.</p><a class="btn hr-cta-btn" href="#a-form">Book a free demo</a></div>
  </div></section>

  <!-- Section 5 · Your records -->
  <section class="s5 r3"><div class="wrap">
    <div class="r3-hd"><h2>Your patient records <span>belong to you. Always.</span></h2><p class="lead">Four things we promise about your records.</p></div>
    <div class="r3-g">
      <div><b class="ck">Never blocked</b><p>We never block your records, even if you owe us.</p></div>
      <div><b class="ck">Take a copy any time</b><p>Take a copy of your records any day.</p></div>
      <div><b class="ck">If you leave</b><p>You get all your records back in 30 days.</p></div>
      <div><b class="ck">Never sold</b><p>We never sell or share your patients' details.</p></div>
    </div>
    <div class="r3-b"><span><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150" loading="lazy"></span>ISO 27001 certified · 5 million+ patient records · none ever leaked</div>
  </div></section>

  <!-- Section 6 · NHIS and insurance claims -->
  <section class="s6 k1"><div class="wrap">
    <div class="s6-hd"><h2>Get all the NHIS money <span>you worked for</span></h2><p class="lead">Fewer cut claims. Nothing forgotten.</p></div>
    <ol class="k1-g">
      <li><b>Card checked first</b><p>The NHIS card is checked when the patient comes in.</p></li>
      <li><b>Made from the bill</b><p>Every test and drug on the bill goes on the claim.</p></li>
      <li><b>Right prices</b><p>The 2026 NHIS prices are already in.</p></li>
      <li><b>What NHIS owes you</b><p>One screen shows sent, paid, cut and still owed.</p></li>
    </ol>
    <p class="s6-x"><strong>Company and private insurance</strong> work the same way.</p>
  </div></section>

  <!-- Section 7 · The owner's screen -->
  <section class="s7 v1"><div class="wrap">
    <div class="s7-hd"><h2>See your whole hospital <span>from your phone</span></h2><p class="lead">Patients, money and NHIS claims, wherever you are.</p></div>
    <figure class="s7-pic"><div class="s7-fr"><img src="<?php echo esc_url($gh_img . 'owner-dashboard-v5.webp'); ?>" alt="Healthray hospital management software, owner screens: the hospital today, money collected by cash, MoMo and NHIS, what each cashier collected, and what NHIS still owes" width="1568" height="880" loading="lazy" decoding="async"></div><figcaption>These numbers are examples. Your screen shows your own numbers.</figcaption></figure>
    <div class="v1-g">
      <div class="pt"><b>Patients</b><p>Seen today, waiting, admitted.</p></div>
      <div class="pt"><b>Money</b><p>Cash, MoMo and NHIS collected today.</p></div>
      <div class="pt"><b>Beds</b><p>How many are in use.</p></div>
      <div class="pt"><b>NHIS</b><p>What NHIS still owes you.</p></div>
    </div>
    <div class="s7-cta"><a class="btn hr-cta-btn" href="#a-form">Book a free demo</a></div>
  </div></section>

  <!-- Section 8 · How we get you started -->
  <section class="s8 w3"><div class="wrap">
    <div class="s8-hd"><h2>Start without closing <span>for even one day</span></h2><p class="lead">We move you from paper or another system, one department at a time.</p></div>
    <ol>
      <li><b>We set it up</b><p>Your departments, prices and NHIS prices go in.</p></li>
      <li><b>We move your records</b><p>From your old system or your folders.</p></li>
      <li><b>We train your staff</b><p>Each team learns only its own part.</p></li>
      <li><b>We stay with you</b><p>Help on WhatsApp and phone.</p></li>
    </ol>
    <p class="s8-x">How long for your hospital? <a class="hr-cta-btn" href="#a-form">Ask us on the demo →</a></p>
  </div></section>

  <!-- Section 9 · What doctors say. SAMPLE PHOTOS: people/sample-doctor-1/2 are placeholders, replace with the real doctors' photos before launch -->
  <section class="s9 y2"><div class="wrap">
    <div class="s9-hd"><h2>What doctors in <span>West Africa say</span></h2><p class="lead">Three doctors in Nigeria who use Healthray every day.</p></div>
    <div class="y2-g">
      <blockquote class="big"><p>With Healthray, our paper-based system is a thing of the past. It's efficient and helps avoid double bookings and missing charts.</p><footer><img src="<?php echo esc_url($gh_img . 'sample-doctor-1.webp'); ?>" alt="Dr. Ibrahim Yusuf" width="56" height="56" loading="lazy"><div><b>Dr. Ibrahim Yusuf</b><span>Havannah Specialist Clinic, Kano</span></div></footer></blockquote>
      <div class="sm">
        <blockquote><p>"Healthray keeps our surgery records organized and accessible for consultations and follow-ups."</p><footer><img src="<?php echo esc_url($gh_img . 'sample-doctor-2.webp'); ?>" alt="Dr. Chinedu Eze" width="44" height="44" loading="lazy"><div><b>Dr. Chinedu Eze</b><span>Riverfront Medical Hub, Port Harcourt</span></div></footer></blockquote>
        <blockquote><p>"It's reliable and secure. I trust it completely in my daily rounds."</p><footer><i>EO</i><div><b>Dr. Emeka Okonkwo</b><span>St. Niklaus Medical Center</span></div></footer></blockquote>
      </div>
    </div>
    <p class="s9-x">Used by 2,500+ hospitals and clinics · 4.8 <em>★★★★★</em> on Google</p>
  </div></section>

  <!-- Section 10 · Everything in one system (click a department, screen on the right; js/ppc-gh.js) -->
  <section class="s10 p1"><div class="wrap">
    <div class="tb">
      <div>
        <p class="s10-eb">Hospital management software</p><h2>Everything your hospital needs, <span>in one system</span></h2>
        <div class="tb-t">
        <button type="button" class="on" data-t="0" aria-pressed="true"><b>OPD and doctors</b><span>Patient folders &middot; Appointments &middot; Doctor's notes and prescriptions</span></button>
        <button type="button" data-t="1" aria-pressed="false"><b>Wards</b><span>Admissions and beds &middot; Nursing notes &middot; Theatre and maternity</span></button>
        <button type="button" data-t="2" aria-pressed="false"><b>Lab and dispensary</b><span>Lab tests and results &middot; X-ray and scan reports &middot; Drugs and stock</span></button>
        <button type="button" data-t="3" aria-pressed="false"><b>Money and reports</b><span>A bill for every patient &middot; NHIS and insurance claims &middot; Cash, MoMo and card</span></button>
        </div>
      </div>
      <div class="tb-p">
        <img class="on" data-p="0" src="<?php echo esc_url($gh_img . 'opd-doctor-gh.webp'); ?>" alt="The doctor's screen: the doctor's notes and prescription, with today's appointments beside it" width="1500" height="1000" loading="lazy" decoding="async">
        <img data-p="1" src="<?php echo esc_url($gh_img . 'wards-beds-gh.webp'); ?>" alt="The ward screen: which beds are free and who is in each bed, with nursing notes beside it" width="1500" height="1000" loading="lazy" decoding="async">
        <img data-p="2" src="<?php echo esc_url($gh_img . 'lab-dispensary-v3.webp'); ?>" alt="The dispensary screen: the drugs, what NHIS pays and what the patient pays, with the lab result beside it" width="1500" height="1000" loading="lazy" decoding="async">
        <img data-p="3" src="<?php echo esc_url($gh_img . 'billing-gh.webp'); ?>" alt="The bill screen: everything the patient used on one bill, what NHIS pays and what the patient pays, with a MoMo receipt" width="1500" height="1000" loading="lazy" decoding="async">
      </div>
    </div>
    <p class="s10-it"><b>For your IT person:</b> cloud hospital management software with patient records (EMR), ISO 27001 certified, connects to lab machines, works for many branches.</p>
  </div></section>

  <!-- Section 11 · Standards -->
  <section class="s11 g3"><div class="wrap">
    <h2>Built to the rules hospitals trust</h2>
    <ul>
      <li><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001 certified" loading="lazy" width="150" height="150"><div><b>ISO 27001</b><span>Records kept safe</span></div></li>
      <li><img src="https://healthray.com/wp-content/uploads/2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified" loading="lazy" width="150" height="150"><div><b>NABH certified</b><span>Hospital quality check</span></div></li>
      <li><img src="https://healthray.com/wp-content/uploads/2026/03/hl7-healthray-150x150.webp" alt="HL7 International" loading="lazy" width="150" height="150"><div><b>HL7</b><span>Connects to lab machines</span></div></li>
    </ul>
  </div></section>

  <!-- Section 12 · FAQ -->
  <section class="s12 f2"><div class="wrap">
    <h2>Questions owners ask us</h2>
    <div>
      <details open><summary>How much does it cost?</summary><p>It depends on your size and departments. After the demo we send you a written price in Ghana cedis.</p></details>
      <details><summary>What if the light or internet goes off?</summary><p>Your records are saved online, not on one computer. A laptop on battery and a phone hotspot keep you working.</p></details>
      <details><summary>My staff are new to computers. Will they manage?</summary><p>Yes. Each person sees only the screens for their own job, and we train every team before you start.</p></details>
      <details><summary>Does it work with NHIS claims?</summary><p>Yes. The claim is made from the patient's bill, with the codes NHIS asks for (ICD-10).</p></details>
      <details><summary>Is Healthray also an EMR?</summary><p>Yes. Patient records (EMR), bills, lab, dispensary and wards are all in one hospital management system.</p></details>
      <details><summary>Who owns our patient records?</summary><p>You do. We keep them safe and follow Ghana's law on patient records (Data Protection Act). You can take a copy any time.</p></details>
      <details><summary>What happens in the demo?</summary><p>A free online call of about 30 minutes. We show you the Healthray hospital management software, made ready for a hospital like yours.</p></details>
    </div>
    <p class="s12-x">Another question? <a class="hr-cta-btn" href="#a-form">Ask us on the demo →</a></p>
  </div></section>

  <!-- Section 13 · Last call -->
  <section class="s13 z1"><div class="wrap">
    <h2><span>See it first.</span><span>Decide after.</span></h2>
    <p class="ln">A free 30-minute call. You pay nothing to look.</p>
    <a class="btn hr-cta-btn" href="#a-form">Book a free demo</a>
    <p class="sm">Free · Online · 30 minutes</p>
  </div></section>
  </main>

  <footer class="ft"><div class="wrap"><span>© 2026 Healthray Technologies Pvt. Ltd.</span><a href="https://healthray.com/privacy-policy/">Privacy policy</a></div></footer>

</div>

<script type="application/ld+json">{"@context": "https://schema.org", "@graph": [{"@type": "Organization", "name": "Healthray", "legalName": "Healthray Technologies Pvt. Ltd.", "url": "https://healthray.com/"}, {"@type": "SoftwareApplication", "name": "Healthray Hospital Management System", "alternateName": "Healthray Hospital Management Software", "applicationCategory": "BusinessApplication", "operatingSystem": "Web", "description": "Hospital management system and hospital management software for hospitals and clinics in Ghana. Bills, MoMo and NHIS claims in one system.", "areaServed": {"@type": "Country", "name": "Ghana"}}, {"@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": "How much does it cost?", "acceptedAnswer": {"@type": "Answer", "text": "It depends on your size and departments. After the demo we send you a written price in Ghana cedis."}}, {"@type": "Question", "name": "What if the light or internet goes off?", "acceptedAnswer": {"@type": "Answer", "text": "Your records are saved online, not on one computer. A laptop on battery and a phone hotspot keep you working."}}, {"@type": "Question", "name": "My staff are new to computers. Will they manage?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. Each person sees only the screens for their own job, and we train every team before you start."}}, {"@type": "Question", "name": "Does it work with NHIS claims?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. The claim is made from the patient's bill, with the codes NHIS asks for (ICD-10)."}}, {"@type": "Question", "name": "Is Healthray also an EMR?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. Patient records (EMR), bills, lab, dispensary and wards are all in one hospital management system."}}, {"@type": "Question", "name": "Who owns our patient records?", "acceptedAnswer": {"@type": "Answer", "text": "You do. We keep them safe and follow Ghana's law on patient records (Data Protection Act). You can take a copy any time."}}, {"@type": "Question", "name": "What happens in the demo?", "acceptedAnswer": {"@type": "Answer", "text": "A free online call of about 30 minutes. We show you the Healthray hospital management software, made ready for a hospital like yours."}}]}]}</script>
