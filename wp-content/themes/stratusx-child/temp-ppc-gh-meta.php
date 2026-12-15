<?php

/**
 * Template Name: PPC - HMS Meta Ghana
 * Ghana Facebook and Instagram ads page (page 83298, /ppc/hms-meta-ghana/). Same key, CSS and JS as the Google page
 * (key "gh": css/ppc-gh.css, js/ppc-gh.js); copy written for a reader who was not searching. Meta-only styles sit under .gh-meta.
 * Every button opens the lead popup (.hr-cta-btn), with the same form as the hero. Same shared "PPC Form" as the Kenya pages, +233 numbers.
 * SAMPLE: the two doctor photos (sample-doctor-*.webp); product pictures use example numbers.
 */

defined('ABSPATH') || exit;

// Settings for js/ppc-gh.js: fire the Meta Pixel "Lead" event when the form is sent.
$ppc_gh = array(
  'metaLead' => true,
);
wp_add_inline_script('ppc-gh', 'var hrPpcGh = ' . wp_json_encode($ppc_gh) . ';', 'before');

// Lead popup opened by every .hr-cta-btn: same "PPC Form" as the hero card.
add_filter('hr_ppc_popup_args', function () {
  return array(
    'form'  => '[contact-form-7 id="11eec7d" title="PPC Form"]',
    'title' => 'See how it works in your hospital',
    'text'  => 'A free 30-minute call. You pay nothing to look.',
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
<div class="page gh-meta">

  <!-- Section 1 · Hero -->
  <header class="top"><div class="wrap">
    <span class="brand"><img src="https://healthray.com/wp-content/uploads/2024/02/Healthray-Logo.svg" alt="Healthray" width="150" height="34"><span class="fb">Healthray</span></span>
    <div class="top-right"><a class="btn btn-sm hr-cta-btn" href="#a-form">Book a free call</a></div>
  </div></header>

  <main>
  <div class="d2">
  <section class="hero" id="a-form"><div class="wrap grid">
    <div>
      <span class="eyebrow"><span class="flag"><i></i><i></i><i></i></span>For hospital and clinic owners · Ghana</span>
      <h1>Do you know where <span>every cedi went today?</span></h1>
      <p class="sub">Cash, MoMo and NHIS on one screen. See it from your phone, even when you are not there.</p>
      <div class="cards">
        <div class="card iso">
          <span class="seal"><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"></span>
          <span class="seal"><img src="https://healthray.com/wp-content/uploads/2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified hospital software" width="150" height="150"></span><div><b>Your records are kept safe</b><small>We keep 5 million+ patient records. None has ever got out. (ISO 27001)</small></div>
        </div>
        <div class="card"><span class="logo noimg"><span class="fb">Google</span></span><span class="score">4.8</span><em>★★★★★</em></div>
        <div class="card"><span class="logo"><img src="https://healthray.com/wp-content/uploads/2023/11/capterra-1.webp" alt="Capterra"></span><span class="score">4.8</span><em>★★★★★</em></div>
        <div class="card"><span class="logo"><img src="https://healthray.com/wp-content/uploads/2024/05/g2-logo.webp" alt="G2"></span><span class="score">5.0</span><em>★★★★★</em></div>
      </div>
      <p class="used">Used by <b>2,500+ hospitals and clinics</b></p>
    </div>
    <div class="form-card">
      <h2>See how it works in your hospital</h2>
      <p class="fc-sub">A free 30-minute call. You pay nothing to look.</p>
      <?php // Shared "PPC Form", the same as the Kenya pages; js/ppc-gh.js puts +233 in front of the number. ?>
      <?php echo do_shortcode('[contact-form-7 id="11eec7d" title="PPC Form"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <p class="fine">We call you once to agree a time. We never give your number to anyone.</p>
    </div>
  </div></section>
  </div>

  <!-- Section 3 · Logo strip -->
  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>Hospitals and clinics already using Healthray</p>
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
    <div class="s4-hd"><h2>Six places where your hospital <span>loses money</span></h2><p>You do not have to blame anyone. The screen shows you what happened.</p></div>
    <div class="c1-t">
      <div class="c1-r c1-h"><span></span><span>Today</span><span>With Healthray</span></div>
      <div class="c1-r"><b>Records</b><span>Patient sees the doctor before paying.</span><span class="ck">Payment or NHIS card is checked first.</span></div>
      <div class="c1-r"><b>Consulting room</b><span>Tests and drugs on paper never reach the bill.</span><span class="ck">What the doctor orders goes on the bill.</span></div>
      <div class="c1-r"><b>Lab</b><span>Tests are done with no bill.</span><span class="ck">Every test goes on a patient's bill.</span></div>
      <div class="c1-r"><b>Dispensary</b><span>Drugs go out without a bill.</span><span class="ck">Every drug given is billed.</span></div>
      <div class="c1-r"><b>Cashier</b><span>MoMo goes to a staff member's own number.</span><span class="ck">You see what each cashier collected.</span></div>
      <div class="c1-r"><b>NHIS claims</b><span>NHIS rejects or cuts your claim and gives no reason.</span><span class="ck">You see every claim that was rejected or cut, and why.</span></div>
    </div>
    <div class="s4-end"><p>How many of these happen in your hospital? We show you how to stop them.</p><a class="btn hr-cta-btn" href="#a-form">Book a free call</a></div>
  </div></section>

  <!-- Section 7 · The owner's screen -->
  <section class="s7 v1"><div class="wrap">
    <div class="s7-hd"><h2>See your whole hospital <span>from your phone</span></h2><p class="lead">Patients, money and NHIS claims, even when you are not there.</p></div>
    <figure class="s7-pic"><div class="s7-fr"><img src="<?php echo esc_url($gh_img . 'owner-dashboard-v5.webp'); ?>" alt="Healthray hospital management software, owner screens: the hospital today, money collected by cash, MoMo and NHIS, what each cashier collected, and what NHIS still owes" width="1568" height="880" loading="lazy" decoding="async"></div><figcaption>These numbers are examples. Your screen shows your own numbers.</figcaption></figure>
    <div class="v1-g">
      <div class="pt"><b>Patients</b><p>Seen today, waiting, admitted.</p></div>
      <div class="pt"><b>Money</b><p>Cash, MoMo and NHIS. What each cashier took.</p></div>
      <div class="pt"><b>Beds</b><p>How many are in use.</p></div>
      <div class="pt"><b>NHIS</b><p>Your NHIS arrears: what NHIS has not paid you.</p></div>
    </div>
    <div class="s7-cta"><a class="btn hr-cta-btn" href="#a-form">Book a free call</a></div>
  </div></section>

  <!-- Section 5 · Your records -->
  <section class="s5 r3"><div class="wrap">
    <div class="r3-hd"><h2>Your patient records <span>belong to you. Always.</span></h2><p class="lead">Worried about putting your records online? Four things we promise.</p></div>
    <div class="r3-g">
      <div><b class="ck">Never locked</b><p>We never lock you out of your records, even if you owe us.</p></div>
      <div><b class="ck">Take a copy any time</b><p>Take a copy of your records any day.</p></div>
      <div><b class="ck">If you leave</b><p>You get all your records back in 30 days.</p></div>
      <div><b class="ck">Never sold</b><p>We never sell or share your patients' details.</p></div>
    </div>
    <div class="r3-b"><span><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150" loading="lazy"></span>We keep 5 million+ patient records. None has ever got out. (ISO 27001)</div>
  </div></section>

  <!-- Section 6 · NHIS and insurance claims -->
  <section class="s6 k1"><div class="wrap">
    <div class="s6-hd"><h2>Is NHIS rejecting <span>your claims?</span></h2><p class="lead">A wrong card or a wrong price can cut your claim. Healthray checks them for you.</p></div>
    <ol class="k1-g">
      <li><b>Card is checked</b><p>The NHIS card is checked when the patient comes in.</p></li>
      <li><b>Nothing left out</b><p>Every test and drug on the bill goes on the claim.</p></li>
      <li><b>No wrong prices</b><p>The 2026 NHIS prices are already in the system.</p></li>
      <li><b>Know your NHIS arrears</b><p>One screen shows claims sent, paid, rejected and not yet paid.</p></li>
    </ol>
    <p class="s6-x"><strong>Company and private insurance</strong> work the same way.</p>
  </div></section>

  <!-- Section 8 · How we get you started -->
  <section class="s8 w3"><div class="wrap">
    <div class="s8-hd"><h2>Tried software before? <span>This time we stay with you</span></h2><p class="lead">Software fails when nobody helps your staff. We start one department at a time. You do not close for even one day.</p></div>
    <ol>
      <li><b>We set it up</b><p>We put in your departments, your prices and the NHIS prices.</p></li>
      <li><b>We move your records</b><p>From your old system or your folders.</p></li>
      <li><b>We train your staff</b><p>Each team learns only its own part.</p></li>
      <li><b>We stay with you</b><p>Help on WhatsApp and phone.</p></li>
    </ol>
    <p class="s8-x">How long will it take for your hospital? <a class="hr-cta-btn" href="#a-form">Ask us on the call →</a></p>
  </div></section>

  <!-- Section 9 · What doctors say. SAMPLE PHOTOS: sample-doctor-1/2 are placeholders, replace with the real doctors' photos before launch -->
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
        <p class="s10-eb">What is Healthray?</p><h2>One system for every department. <span>No bill is missed.</span></h2>
        <div class="tb-t">
        <button type="button" class="on" data-t="0" aria-pressed="true"><b>OPD and doctors</b><span>No lost folders. What the doctor writes goes to the lab, the dispensary and the bill.</span></button>
        <button type="button" data-t="1" aria-pressed="false"><b>Wards</b><span>See every bed and who is in it. Nursing notes, theatre and maternity.</span></button>
        <button type="button" data-t="2" aria-pressed="false"><b>Lab and dispensary</b><span>Every test and drug goes on a patient's bill. You see how many drugs are left.</span></button>
        <button type="button" data-t="3" aria-pressed="false"><b>Money and reports</b><span>One bill for every patient. Cash, MoMo, card and NHIS in one place.</span></button>
        </div>
      </div>
      <div class="tb-p">
        <img class="on" data-p="0" src="<?php echo esc_url($gh_img . 'opd-doctor-gh.webp'); ?>" alt="The doctor's screen: the doctor's notes and prescription, with today's appointments beside it" width="1500" height="1000" loading="lazy" decoding="async">
        <img data-p="1" src="<?php echo esc_url($gh_img . 'wards-beds-gh.webp'); ?>" alt="The ward screen: which beds are free and who is in each bed, with nursing notes beside it" width="1500" height="1000" loading="lazy" decoding="async">
        <img data-p="2" src="<?php echo esc_url($gh_img . 'lab-dispensary-v3.webp'); ?>" alt="The dispensary screen: the drugs, what NHIS pays and what the patient pays, with the lab result beside it" width="1500" height="1000" loading="lazy" decoding="async">
        <img data-p="3" src="<?php echo esc_url($gh_img . 'billing-gh.webp'); ?>" alt="The bill screen: everything the patient used on one bill, what NHIS pays and what the patient pays, with a MoMo receipt" width="1500" height="1000" loading="lazy" decoding="async">
      </div>
    </div>
  </div></section>

  <!-- Price (Meta page only) -->
  <section class="sp"><div class="wrap sp-g">
    <div>
      <h2>A small clinic pays less <span>than a big hospital</span></h2>
      <p class="lead">There is no one price for everyone. You pay for your size and for the departments you use.</p>
    </div>
    <div>
      <dl>
        <div><dt>Your size</dt><dd>You pay for the beds you have today.</dd></div>
        <div><dt>Your departments</dt><dd>Start with records, the consulting room and the cashier. Add the lab or the wards later.</dd></div>
        <div><dt>Always in the price</dt><dd>Moving your old records. Training your staff. Help on WhatsApp and phone.</dd></div>
      </dl>
      <p class="sp-x">Your price comes in writing, in Ghana cedis, after the call. You do not have to buy.</p>
      <a class="btn hr-cta-btn" href="#a-form">Get a price for my hospital</a>
    </div>
  </div></section>

  <!-- Section 12 · FAQ -->
  <section class="s12 f2"><div class="wrap">
    <h2>Questions owners ask us</h2>
    <div>
      <details open><summary>Who is Healthray?</summary><p>A hospital software company from India. More than 2,500 hospitals and clinics use Healthray, some of them in Nigeria. It has the ISO 27001 certificate for keeping records safe.</p></details>
      <details><summary>What if the light or internet goes off?</summary><p>Your records are saved online, not on one computer. A laptop on battery and a phone hotspot keep you working.</p></details>
      <details><summary>My staff are new to computers. Will they manage?</summary><p>Yes. Each person sees only the screens for their own job, and we train every team before you start.</p></details>
      <details><summary>Who owns our patient records?</summary><p>You do. We keep them safe and follow Ghana's law on patient records (Data Protection Act). You can take a copy any time.</p></details>
      <details><summary>What happens on the call?</summary><p>A free online call of about 30 minutes. We show you how Healthray would work in a hospital like yours. You decide after.</p></details>
    </div>
    <p class="s12-x">Another question? <a class="hr-cta-btn" href="#a-form">Ask us on the call →</a></p>
  </div></section>

  <!-- Section 13 · Last call -->
  <section class="s13 z1"><div class="wrap">
    <h2><span>Stop guessing.</span><span>Start seeing.</span></h2>
    <p class="ln">Every day on paper, you are guessing where the money went. See it on a free 30-minute call.</p>
    <a class="btn hr-cta-btn" href="#a-form">Book a free call</a>
    <p class="sm">Free · Online · 30 minutes</p>
  </div></section>
  </main>

  <footer class="ft"><div class="wrap"><span>© 2026 Healthray Technologies Pvt. Ltd.</span><a href="https://healthray.com/privacy-policy/">Privacy policy</a></div></footer>

</div>
