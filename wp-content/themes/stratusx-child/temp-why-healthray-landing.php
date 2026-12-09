<?php
/**
 * Template Name: Why Healthray Landing
 * Template Post Type: page
 *
 * Page:       /why-healthray/ (page 30243). Organic page "Why Healthray" (design approved 9 Dec 2026).
 * Body class: landing-page why-healthray-landing (functions.php body_class map)
 * CSS:        css/why-healthray.css (inlined in wp_head). Every rule is scoped under .hr-why.
 * JS:         js/why-healthray.js (enqueued in functions.php for page 30243): logo strip, video tour, GTM events.
 * Images:     live media library (healthray.com/wp-content/uploads). WhatsApp, UPI, Razorpay, TallyPrime logos still to upload (TODO in section 4).
 * Form:       NEW LEAD FORM (Contact Form 7), same as the other pages.
 * FAQ:        healthray_why_faq_items() in functions.php - the same list feeds the FAQ (shared hr-fq-list design)
 *             and the FAQPage schema (hr_head_faqs filter).
 * SEO:        title, description and canonical are set in Yoast.
 */

$hr_why_faq = function_exists( 'healthray_why_faq_items' ) ? healthray_why_faq_items() : array();
?>

<main>
<div class="hr-why">
<div class="hr-page">

  <!-- ===== Section 1 · Top (approved 9 Dec 2026: Design 3, navy over Jabalpur Hospital) ===== -->
  <section class="d-hero sx ih ih-d wh">
    <img class="d-bg" src="https://healthray.com/wp-content/uploads/2025/11/Jabalpur-Hospital.webp" srcset="https://healthray.com/wp-content/uploads/2025/11/Jabalpur-Hospital-768x301.webp 768w, https://healthray.com/wp-content/uploads/2025/11/Jabalpur-Hospital-1024x402.webp 1024w, https://healthray.com/wp-content/uploads/2025/11/Jabalpur-Hospital-1536x602.webp 1536w, https://healthray.com/wp-content/uploads/2025/11/Jabalpur-Hospital.webp 1632w" sizes="(max-width: 600px) 860px, 100vw" alt="Jabalpur Hospital and Research Centre building" width="1632" height="640" fetchpriority="high">
    <div class="in">
      <div class="d-l">
        <div class="d-copy">
          <h1 class="eb">Why Healthray</h1>
          <p class="hl1">Changing your hospital software is a big decision. <em>See the proof before you choose Healthray.</em></p>
          <p class="sub1">Results from real hospitals, and certificates you can check yourself on the NABH and ABDM websites.</p>
          <a class="jump" href="#answers">Read owners&#x27; questions and our answers <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 5v14M5 13l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
        <div class="d-trust">
          <div class="hrow">
            <div class="faces" aria-hidden="true"><img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Bhaumik-Rathore.webp" alt="" width="80" height="80"><img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Monil-Parmar.webp" alt="" width="80" height="80"><img src="https://healthray.com/wp-content/uploads/2024/04/Dr.-Vimal-Dhaduk-150x150.webp" alt="" width="80" height="80"><img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Arpit-gajjar.webp" alt="" width="80" height="80"></div>
            <p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
          </div>
          <div class="hrow">
            <div class="tiles"><span><img src="https://healthray.com/wp-content/uploads/2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified" width="92" height="92"></span><span><img src="https://healthray.com/wp-content/uploads/2026/12/ayushman-bharat-digital-mission-150x140.webp" alt="ABDM badge of Healthray: Integrated M1, M2, M3, NHCX" width="92" height="86"></span></div>
            <p><b>NABH certified</b><br>ABDM approved: ABHA and online insurance claims</p>
          </div>
        </div>
      </div>
      <div class="card hf" id="a-form">
        <h2>Book a free demo. <span class="h2b">Ask us every question you have.</span></h2>
        <p>In a <span class="nw">30-minute</span> video call, we show you the software for your kind of work.</p>
        <?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM - Home Page"]' ); ?>
        <p class="small">The demo is free. You do not have to buy.</p>
      </div>
    </div>
    <p class="d-cred">Jabalpur Hospital &amp; Research Centre · Jabalpur, Madhya Pradesh · 300+&nbsp;beds<span class="cr-x"> · uses Healthray</span></p>
  </section>

  <!-- ===== Section 2 · Sliding logos (fixed, same as the Support page) ===== -->
  <section class="logos" aria-label="Hospitals using Healthray"><div class="in">
    <p class="lg-label">Hospitals and medical colleges that use Healthray</p>
    <div class="marquee"><div class="marquee-track" id="lgtrack">
      <ul id="lglist">
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2024/09/HZB-Arogyam-Multispeciality-Hospital.webp" alt="HZB Arogyam Multispeciality Hospital, Hazaribagh, Jharkhand" width="204" height="100" decoding="async"></span><span class="lg-badge">150 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2024/06/Vibrant-Multispeciality-Hospital.webp" alt="Vibrant Multispecialty Hospital, Vapi" width="126" height="100" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2025/08/Shraddha-Arogya-Mandir.webp" alt="Shraddha Arogya Mandir, Vapi" width="900" height="270" decoding="async"></span><span class="lg-badge">150 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2024/11/Sri-Manakula-Vinayagar-Hospital.webp" alt="Sri Manakula Vinayagar Medical College, Puducherry" width="300" height="100" decoding="async"></span><span class="lg-badge mc">Medical college · 1,100 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2025/07/Parivar-Hospital.webp" alt="Parivar Super Speciality Hospital, Madhya Pradesh" width="400" height="126" decoding="async"></span><span class="lg-badge">140 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2026/11/jeevan-rekha-hospital.webp" alt="Jeevan Rekha Hospital, West Bengal" width="525" height="150" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2025/12/Budha-Baba-Multispecialty-Hospital.webp" alt="Budha Baba Multispecialty Hospital, Cuttack, Odisha" width="250" height="250" decoding="async"></span><span class="lg-badge">130 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2026/11/heritage-medical-college.webp" alt="Heritage Medical College, Varanasi" width="401" height="150" decoding="async"></span><span class="lg-badge mc">Medical college · 1,000 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2026/11/pims-multi-superspeciality-hospital-768x254.webp" alt="PIMS Multi-Superspeciality Hospital, Udaipur" width="768" height="254" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2026/11/jj-plus-hospitals.webp" alt="JJ Plus Hospitals" width="298" height="60" decoding="async"></span><span class="lg-badge">135 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2024/07/Jabalpur-Hospital-Research-Center.webp" alt="Jabalpur Hospital &amp; Research Centre, Jabalpur, MP" width="150" height="49" decoding="async"></span><span class="lg-badge">350 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2025/08/Prabh-Aasra-Unified-Family.webp" alt="Prabh Aasra Charitable Hospital, Punjab" width="575" height="150" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2026/11/heritage-hospital.webp" alt="Heritage Hospital, Noida" width="640" height="222" decoding="async"></span><span class="lg-badge">100 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2024/04/Universal-Multispecialty-Hospital.webp" alt="Universal Hospital, Surat" width="150" height="31" decoding="async"></span><span class="lg-badge">250 beds</span></li>
        <li><span class="lg-tile"><img src="https://healthray.com/wp-content/uploads/2024/07/Jupiter-Hospital.webp" alt="Jupiter Hospital Group, Vadodara" width="150" height="150" decoding="async"></span><span class="lg-badge">100 beds</span></li>
      </ul>
    </div></div>
  </div></section>

  <!-- ===== Section 3 · Video tour (fixed design; words approved 9 Dec 2026) ===== -->
  <section class="sec tint" id="tour" aria-labelledby="tourTitle"><div class="in">
    <div class="sh c">
      <p class="eyebrow">1-minute video</p>
      <h2 id="tourTitle">Watch how one patient <span class="hl">moves through Healthray</span></h2>
      <p class="lead">From reception to the doctor, admission, billing, TPA and discharge. The patient is not real, but every screen is from the real Healthray software.</p>
    </div>
    <div class="player" id="player">
      <div class="player-screen">
        <img class="player-poster" src="https://healthray.com/wp-content/uploads/2026/11/home-tour-poster-1536x864.jpg" srcset="https://healthray.com/wp-content/uploads/2026/11/home-tour-poster-768x432.jpg 768w, https://healthray.com/wp-content/uploads/2026/11/home-tour-poster-1024x576.jpg 1024w, https://healthray.com/wp-content/uploads/2026/11/home-tour-poster-1536x864.jpg 1536w, https://healthray.com/wp-content/uploads/2026/11/home-tour-poster.jpg 1920w" sizes="(max-width: 1220px) 100vw, 1180px" width="1536" height="864" alt="Healthray video tour: the IPD bill of a sample admitted patient, with bed, doctor visits, nursing, lab and pharmacy on one bill" loading="lazy">
        <video id="tourVideo" muted loop playsinline preload="none" disablepictureinpicture width="1920" height="1080" aria-hidden="true"><source data-src="https://healthray.com/wp-content/uploads/2026/11/home-tour-web.mp4" type="video/mp4"></video>
      </div>
      <button type="button" class="vt" id="tourBtn" aria-label="Play the video tour">
        <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.4-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>
        <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
      </button>
      <button type="button" class="vt vt-fs" id="tourFs" aria-label="Watch the video tour full screen">
        <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V5a1 1 0 0 1 1-1h4M15 4h4a1 1 0 0 1 1 1v4M20 15v4a1 1 0 0 1-1 1h-4M9 20H5a1 1 0 0 1-1-1v-4"/></svg>
      </button>
    </div>
    <div class="walk-cta">
      <p><b>Want to see it for your own hospital?</b></p>
      <a class="btn" href="#a-form">Book a free demo</a>
    </div>
  </div></section>
  <!-- ===== Section 4 · MAIN · Questions owners ask (approved 9 Dec 2026: Design 2, tiles with proof) ===== -->
  <section class="sec q4 q4b" id="answers"><div class="in">
    <div class="sh"><h2>Questions owners ask <span class="hl">before they choose Healthray</span></h2><p class="lead">Short answers. Most come with proof you can check.</p></div>
    <div class="g2">
      <article class="t2 t-stop">
        <figure class="pr4 ph4 rb4"><img src="https://healthray.com/wp-content/uploads/2026/11/bg-rainbow-900.webp" alt="Rainbow Superspeciality Hospital building, Vapi" width="900" height="506" loading="lazy" decoding="async"><figcaption>Rainbow Hospital, Vapi (100 beds) moved to Healthray in 14 working days. Its work did not stop for even one day.</figcaption></figure>
        <div class="tx2"><h3>Will our hospital work stop while we move to Healthray?</h3><p>No. Your old software keeps running until Healthray is ready. One department starts at a time.</p><a class="lk4" href="https://healthray.com/implementation/" target="_blank" rel="noopener">See the starting steps&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="t2 t-help">
        <div class="pr4 call4"><span>Try it: call</span><a href="tel:+918980880819">89808&nbsp;80819</a><span>at any time.</span></div>
        <div class="tx2"><h3>Will we still get help after we pay?</h3><p>Yes. Call, WhatsApp, chat or email us, day or night. Every customer gets the same help. If a call does not fix it, our team can come to your hospital.</p><a class="lk4" href="https://healthray.com/support/" target="_blank" rel="noopener">How our help works&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="t2 t-staff">
        <figure class="pr4 ph4 qt4"><img src="https://healthray.com/wp-content/uploads/2025/11/Lilavati-Clinic-Wellness-1024x490.webp" alt="Front desk at Lilavati Clinic and Wellness, Ahmedabad" width="1024" height="490" loading="lazy" decoding="async">
          <figcaption><img class="fc4" src="https://healthray.com/wp-content/uploads/2025/11/Dr.-Gunjan-Desai-150x150.webp" alt="" width="56" height="56" loading="lazy"><span><q>Training took two rounds for some of us, but the team stayed with us until it stuck.</q><b>Dr. Gunjan Desai</b><span>Lilavati Clinic &amp; Wellness, Ahmedabad</span></span></figcaption></figure>
        <div class="tx2"><h3>Will our staff learn it?</h3><p>Our team teaches each person at your hospital, in your language, until they understand. Training is free, also for staff who join later.</p><a class="lk4" href="https://healthray.com/implementation/" target="_blank" rel="noopener">How we start at your hospital&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="t2 t-works">
        <div class="pr4 wk4"><img class="an4" src="https://healthray.com/wp-content/uploads/2026/12/photo-analyzer.webp" alt="A blood test machine in a lab" width="675" height="900" loading="lazy" decoding="async"><ul class="lg4" aria-label="Some of what Healthray works with">
          <?php /* TODO: WhatsApp, UPI, Razorpay and TallyPrime logos are not in the media library yet. Upload them, then put these back with their media URLs:
          <li><img src="MEDIA-URL/s4/whatsapp.svg" alt="WhatsApp" width="120" height="34"></li>
          <li><img src="MEDIA-URL/s4/upi.svg" alt="UPI" width="96" height="34"></li>
          <li><img src="MEDIA-URL/s4/razorpay.svg" alt="Razorpay" width="120" height="30"></li>
          <li><img src="MEDIA-URL/s4/tallyprime.svg" alt="TallyPrime" width="120" height="30"></li>
          */ ?>
          <li><img src="https://healthray.com/wp-content/uploads/2026/12/ayushman-bharat-digital-mission-150x140.webp" alt="ABDM badge of Healthray" width="60" height="56"></li>
        </ul></div>
        <div class="tx2"><h3>Will it work with our lab machines and other software?</h3><p>Yes. Healthray works with lab machines, ABDM and ABHA, WhatsApp and SMS, UPI, card machines, Razorpay and Tally.</p><a class="lk4" href="https://healthray.com/integrations/" target="_blank" rel="noopener">See all machines and software it works with&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="t2 t-safe">
        <figure class="pr4 sc4"><picture><source media="(max-width: 600px)" srcset="https://healthray.com/wp-content/uploads/2026/12/s6s-v1-m-768x1155.webp" width="768" height="1155"><img src="https://healthray.com/wp-content/uploads/2026/12/s6s-v1-1024x561.webp" alt="Healthray screens: a staff member logs in with his own mobile, his role opens only billing, and the activity log records every bill he changes. Sample names" width="1024" height="561" loading="lazy" decoding="async"></picture></figure>
        <div class="tx2"><h3>Are our patients' records safe?</h3><p><b class="nl4">Healthray has never had a data leak.</b> Your data stays in India and is locked with a code, so no outsider can read it. Each staff member sees only their own work, and every change is saved with their name.</p><a class="lk4" href="https://healthray.com/security/" target="_blank" rel="noopener">How we keep your data safe&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="t2 t-net">
        <figure class="pr4 sc4 hs4"><picture><source media="(max-width: 600px)" srcset="https://healthray.com/wp-content/uploads/2026/12/s4-scenem-768x821.webp" width="768" height="821"><img src="https://healthray.com/wp-content/uploads/2026/12/s4-scene-1024x702.webp" alt="An OPD bill in Healthray on the counter computer, working on a mobile phone's hotspot. Sample names" width="1024" height="702" loading="lazy" decoding="async"></picture></figure>
        <div class="tx2"><h3>What if the internet stops?</h3><p>Turn on the hotspot of any mobile phone and keep working. Your work is saved as you go.</p></div>
      </article>
      <article class="t2 t-leave">
        <div class="tx2"><h3>If we stop using Healthray, do we get our data?</h3><p>Yes. Your patients' data is yours. We give all of it back to you.</p></div>
      </article>
    </div>
  </div></section>
  <!-- ===== Section 5 · What is free, and what you pay for (approved 9 Dec 2026: Design 1, two lists) ===== -->
  <section class="sec tint q5 q5a" id="free-and-paid"><div class="in">
    <div class="sh"><h2>What is free, <span class="hl">and what you pay for</span></h2><p class="lead">Other than the Healthray price, you pay for only two things.</p></div>
    <div class="w5a">
      <div class="col5 fr5"><h3>Free</h3><ul>
          <li><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Moving your old data into Healthray</span></li>
          <li><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Software updates</span></li>
          <li><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Small changes you ask for</span></li>
          <li><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>No AMC for updates and help, if Healthray is on your own server</span></li>
        </ul></div>
      <div class="col5 py5"><h3>You pay for</h3><ul>
          <li><span class="rp5" aria-hidden="true">₹</span><span>Big changes made only for your hospital</span></li>
          <li><span class="rp5" aria-hidden="true">₹</span><span>SMS and WhatsApp messages sent to your patients</span></li>
        </ul></div>
    </div>
  </div></section>
  <!-- ===== Section 6 · Certificates you can open and check yourself (approved 9 Dec 2026: Design 1, frames in a row) ===== -->
  <section class="sec q6 q6a" id="certificates"><div class="in">
    <div class="sh c"><h2>Certificates you can open <span class="hl">and check yourself</span></h2><p class="lead">Each one opens on the NABH or ABDM website, not on ours.</p></div>
    <div class="wl6">
      <a class="fr6 fr6-his" href="https://nabh-portal-live.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/07/14171618/Healthray-HIS.pdf" target="_blank" rel="noopener"><span class="mt6"><img src="https://healthray.com/wp-content/uploads/2026/12/cert-nabh-his-724x1024.webp" alt="NABH · Hospital software (HIS) certificate: Advanced · valid till 16 Jun 2028" width="724" height="1024" loading="lazy" decoding="async"></span>
        <span class="pl6"><b>NABH · Hospital software (HIS)</b><i>Advanced · valid till 16 Jun 2028</i><em>Opens on the NABH website&nbsp;<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M9 5h10v10M19 5L6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></em></span></a>
      <a class="fr6 fr6-emr" href="https://nabh-portal-live.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/07/14171430/Healthray-EMR.pdf" target="_blank" rel="noopener"><span class="mt6"><img src="https://healthray.com/wp-content/uploads/2026/12/cert-nabh-emr-724x1024.webp" alt="NABH · Patient records (EMR) certificate: Advanced · valid till 16 Jun 2028" width="724" height="1024" loading="lazy" decoding="async"></span>
        <span class="pl6"><b>NABH · Patient records (EMR)</b><i>Advanced · valid till 16 Jun 2028</i><em>Opens on the NABH website&nbsp;<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M9 5h10v10M19 5L6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></em></span></a>
      <a class="fr6 fr6-wasa" href="https://nabh-portal-live.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/07/07125935/HealthRay.pdf" target="_blank" rel="noopener"><span class="mt6"><img src="https://healthray.com/wp-content/uploads/2026/12/cert-wasa-768x656.webp" alt="Security test · Oxygen Consulting certificate: All problems fixed · tested Jun 2026" width="768" height="656" loading="lazy" decoding="async"></span>
        <span class="pl6"><b>Security test · Oxygen Consulting</b><i>All problems fixed · tested Jun 2026</i><em>Opens on the NABH website&nbsp;<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M9 5h10v10M19 5L6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></em></span></a>
      <a class="fr6 fr6-abdm" href="https://abdm.gov.in/our-partners" target="_blank" rel="noopener"><span class="mt6"><img src="https://healthray.com/wp-content/uploads/2026/12/ayushman-bharat-digital-mission-768x719.webp" alt="ABDM certificate: Since Aug 2023" width="768" height="719" loading="lazy" decoding="async"></span>
        <span class="pl6"><b>ABDM certificate</b><i>Since Aug 2023</i><em>Opens on the ABDM website&nbsp;<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M9 5h10v10M19 5L6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></em></span></a>
    </div>
  </div></section>
  <!-- ===== Section 7 · Hospitals like yours (approved 9 Dec 2026: Design 2, one large, two beside) ===== -->
  <section class="sec tint q7 q7b" id="hospitals"><div class="in">
    <div class="sh"><h2>Hospitals like yours <span class="hl">that use Healthray</span></h2><p class="lead">120 to 250 beds. Read each hospital&#x27;s full story.</p></div>
    <div class="g7b">
      <article class="c7b big">
        <div class="ph7"><img src="https://healthray.com/wp-content/uploads/2025/10/Universal-Hospital-1024x490.webp" srcset="https://healthray.com/wp-content/uploads/2025/10/Universal-Hospital-768x367.webp 768w, https://healthray.com/wp-content/uploads/2025/10/Universal-Hospital-1024x490.webp 1024w" sizes="(max-width: 820px) 92vw, 640px" alt="Universal Hospital building, Surat" width="1024" height="490" loading="lazy" decoding="async"></div>
        <div class="tx7"><p class="wh7"><b>Universal Hospital</b><span>Surat · 250&nbsp;beds</span></p><p class="rs7">Before Healthray: 2,000 sheets of paper a day. Now: 200.</p><a class="lk7" href="https://healthray.com/case-studies/universal-hospital/">Read Universal's story&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="c7b sm">
        <div class="ph7"><img src="https://healthray.com/wp-content/uploads/2025/12/Vibrant-Hospital-Healthray-768x384.webp" srcset="https://healthray.com/wp-content/uploads/2025/12/Vibrant-Hospital-Healthray-768x384.webp 768w, https://healthray.com/wp-content/uploads/2025/12/Vibrant-Hospital-Healthray-1024x512.webp 1024w" sizes="(max-width: 820px) 92vw, 300px" alt="Vibrant Multispecialty Hospital building, Vapi" width="768" height="384" loading="lazy" decoding="async"></div>
        <div class="tx7"><p class="wh7"><b>Vibrant Multispecialty Hospital</b><span>Vapi · 120&nbsp;beds</span></p><p class="rs7">Saved ₹25 lakh in one year.</p><a class="lk7" href="https://healthray.com/case-studies/vibrant-hospital/">Read Vibrant's story&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
      <article class="c7b sm">
        <div class="ph7"><img src="https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-768x433.webp" srcset="https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-768x433.webp 768w, https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-1024x577.webp 1024w" sizes="(max-width: 820px) 92vw, 300px" alt="Shraddha Aarogya Mandir Hospital building, Vapi" width="768" height="433" loading="lazy" decoding="async"></div>
        <div class="tx7"><p class="wh7"><b>Shraddha Aarogya Mandir Hospital</b><span>Vapi · 150&nbsp;beds</span></p><p class="rs7">Moved 25+ years of old paper records into Healthray.</p><a class="lk7" href="https://healthray.com/case-studies/shraddha-aarogya-mandir-hospital/">Read Shraddha's story&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
      </article>
    </div>
    <p class="all7"><a class="lk7" href="https://healthray.com/customers/">See all our customers&nbsp;<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></p>
  </div></section>
  <!-- ===== Section 8 · More questions about Healthray (FAQ) (approved 9 Dec 2026: Design 3, one centred column) ===== -->
  <section class="sec q8 q8c" id="faq"><div class="in">
    <div class="sh c"><h2>Other questions <span class="hl">hospitals ask us</span></h2></div>
    <?php hr_faq_list( $hr_why_faq, 'why-faq', 'c8' ); ?>
  </div>
  </section>
  <!-- ===== Section 9 · Last call (approved 9 Dec 2026: Design 1, Budha Baba Hospital photo banner) ===== -->
  <section class="sec q9 q9a" id="book"><div class="in">
    <div class="ban9">
      <img class="bg9" src="https://healthray.com/wp-content/uploads/2025/12/Budha-Baba-Multispecialty-Hospital-1.webp" srcset="https://healthray.com/wp-content/uploads/2025/12/Budha-Baba-Multispecialty-Hospital-1-768x384.webp 768w, https://healthray.com/wp-content/uploads/2025/12/Budha-Baba-Multispecialty-Hospital-1.webp 1220w" sizes="(max-width: 820px) 100vw, 1160px" alt="Staff of Budha Baba Multispeciality Hospital, Cuttack, at the hospital entrance" width="1220" height="610" loading="lazy" decoding="async">
      <div class="tx9"><h2>See Healthray working <span class="hl">before you decide</span></h2><p class="lead">A free video call with our team. We show you the screens your hospital will use.</p><a class="btn bt9" href="#a-form">Book my free demo</a></div>
      <p class="cp9">Budha Baba Multispeciality Hospital, Cuttack. This hospital uses Healthray.</p>
    </div>
  </div></section>

</div>
</div><!-- /.hr-why -->
</main>
