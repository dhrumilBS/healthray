<?php

/**
 * Template Name: PPC - Partner Google Nepal
 * TODO: WhatsApp number ($np_whatsapp); marketing to confirm the Nepal facts (IRD bills, Nepali dates, SSF claims, eSewa/Khalti/Fonepay, billing without internet) and the NPR price examples.
 */

defined('ABSPATH') || exit;

$np_whatsapp = '';
$np_form     = function_exists('wpcf7_contact_form') ? wpcf7_contact_form(82204) : null;
$np_endpoint = $np_form ? rest_url('contact-form-7/v1/contact-forms/82204/feedback') : '';

$np_up = 'https://healthray.com/wp-content/uploads/';
$np_logos = array(
  '2024/09/HZB-Arogyam-Multispeciality-Hospital' => 'HZB Arogyam Multispeciality Hospital',
  '2024/06/Vibrant-Multispeciality-Hospital'     => 'Vibrant Multispeciality Hospital',
  '2025/08/Shraddha-Arogya-Mandir'               => 'Shraddha Aarogya Mandir',
  '2025/07/Parivar-Hospital'                     => 'Parivar Super Speciality Hospital',
  '2026/11/jeevan-rekha-hospital'                => 'Jeevan Rekha Hospital',
  '2025/12/Budha-Baba-Multispecialty-Hospital'   => 'Budha Baba Multispeciality Hospital',
  '2026/11/heritage-medical-college'             => 'Heritage Medical College',
  '2026/11/pims-multi-superspeciality-hospital-768x254' => 'PIMS Multi-Superspeciality Hospital',
  '2024/07/Jabalpur-Hospital-Research-Center'    => 'Jabalpur Hospital and Research Centre',
  '2024/04/Universal-Multispecialty-Hospital'    => 'Universal Hospital',
);
$np_roles = array('IT or computer business', 'Software dealer', 'Medical rep', 'Healthcare consultant', 'Medical equipment supplier', 'Something else');
$np_faq = array(
  array('q' => 'Is this a job or network marketing?', 'a' => 'Neither. You earn only when a hospital you introduce pays for Healthray. There is no salary, and no adding people under you.'),
  array('q' => 'Do I have to pay anything to join?', 'a' => 'No. You don’t pay anything to become a partner.'),
  array('q' => 'I don’t know software. Can I still join?', 'a' => 'Yes. You introduce the hospital. We do the demo, setup and training.'),
  array('q' => 'You are in India. How will I get my money?', 'a' => 'We pay you after the hospital pays. The payment date is fixed in your agreement. Our partner team explains the way of payment and the tax on the first call.'),
  array('q' => 'What if the hospital contacts Healthray directly?', 'a' => 'The hospital is saved in your name, so you still get your commission.'),
  array('q' => 'What happens after I apply?', 'a' => 'Our partner team calls you, explains the agreement and answers your questions. Then you tell us about your first hospital.'),
);
?>
<div class="page">

  <?php get_template_part('templates/ppc/header', null, array('cta' => 'Apply now', 'href' => '#start')); ?>

  <main>
  <section class="hero"><div class="wrap hg">
    <div class="ha">
      <span class="pill"><i></i>Healthray Partner Program, Nepal</span>
      <h1>Already work with hospitals? <span class="acc">Earn 40% commission, every year.</span></h1>
      <p class="sub">Introduce hospitals and clinics in Nepal to Healthray. We do the demo, setup and support. You earn 40% of what they pay us, every year they continue.</p>
      <p class="eg">Example: a hospital pays NPR 2,00,000 a year.<br>You get <b>NPR&nbsp;80,000</b>, every year.</p>
    </div>

    <form class="fc wpcf7-form" id="start" data-step="1" data-no-redirect data-endpoint="<?php echo esc_url($np_endpoint); ?>" novalidate>
      <?php if ($np_form) : ?>
      <input type="hidden" name="_wpcf7" value="82204"><input type="hidden" name="_wpcf7_version" value="<?php echo esc_attr(defined('WPCF7_VERSION') ? WPCF7_VERSION : ''); ?>"><input type="hidden" name="_wpcf7_locale" value="<?php echo esc_attr(get_locale()); ?>"><input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f82204-o1"><input type="hidden" name="_wpcf7_container_post" value="<?php echo (int) get_queried_object_id(); ?>"><input type="hidden" name="_wpcf7_recaptcha_response" value="">
      <?php endif; ?>
      <input type="hidden" name="speciality" id="f_role"><input type="hidden" name="country" value="Nepal"><input type="hidden" name="page-name">
      <input type="hidden" name="utm_campaign"><input type="hidden" name="utm_source"><input type="hidden" name="utm_medium"><input type="hidden" name="utm_placement"><input type="hidden" name="utm_term"><input type="hidden" name="matchtype"><input type="hidden" name="utm_device"><input type="hidden" name="utm_sitelink"><input type="hidden" name="gclid"><input type="hidden" name="fbclid">
      <div id="fa">
        <h2>Apply in 1 minute</h2>
        <p class="hint">Our partner team will call you within 1 working day.</p>
        <p class="stp"><b id="stn" aria-live="polite">Step 1 of 2</b><span aria-hidden="true"><i></i><i></i></span></p>
        <div id="s1">
          <p class="fq" id="q1">What do you do?</p>
          <div class="ro" role="group" aria-labelledby="q1">
            <?php foreach ($np_roles as $np_role) : ?>
            <button type="button" aria-pressed="false"><?php echo esc_html($np_role); ?></button>
            <?php endforeach; ?>
          </div>
          <p class="fine"><b>Free to join.</b> This is a business partnership, <b>not a job</b>.</p>
        </div>
        <div id="s2" hidden>
          <p class="pk"><span id="pkr"></span><button type="button" id="bk">Change</button></p>
          <div class="fd"><label for="f_name">Your name</label><input id="f_name" name="your-name" type="text" maxlength="80" autocomplete="name" aria-describedby="e_name"><span class="er" id="e_name">Please type your name.</span></div>
          <div class="fd"><label for="f_number">WhatsApp number</label><div class="tl"><span>+977</span><input id="f_number" name="your-number" type="tel" inputmode="tel" maxlength="18" autocomplete="tel-national" placeholder="98XXXXXXXX" aria-describedby="e_number"></div><span class="er" id="e_number">Please type a 10-digit number that starts with 9.</span></div>
          <div class="fd"><label for="f_email">Email</label><input id="f_email" name="your-email" type="email" maxlength="120" autocomplete="email" placeholder="you@gmail.com" aria-describedby="e_email"><span class="er" id="e_email">Please type your full email, like you@gmail.com.</span></div>
          <div class="fd"><label for="f_city">City</label><input id="f_city" name="your-city" type="text" maxlength="40" autocomplete="address-level2" placeholder="Biratnagar" aria-describedby="e_city"><span class="er" id="e_city">Please type your city.</span></div>
          <button class="btn btn-cta" type="submit" id="send">Apply now, it’s free</button>
          <p class="er show" id="e_send" role="alert" hidden>Sorry, that did not go through. Please try again.</p>
          <p class="fine"><b>Free to join.</b> We use your number only to talk about the partnership.</p>
        </div>
      </div>
      <div class="dn" id="dn" tabindex="-1" hidden><h2 id="dnt"></h2><p id="dnx">Our partner team will call you within 1 working day.</p><p class="pv" id="dnp" hidden>The form is not connected yet. Nothing was sent.</p></div>
    </form>

    <div class="hb">
      <ul class="nos">
        <li><i aria-hidden="true">✓</i><span>Free to join</span></li>
        <li><i aria-hidden="true">✓</i>No software knowledge needed</li>
        <li><i aria-hidden="true">✓</i>Not a job, nobody to recruit</li>
      </ul>
      <div class="trust">
        <img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150">
        <p><b>2,500+ hospitals and clinics</b> use Healthray<br><span class="stars" aria-hidden="true">★★★★★</span> <b>4.8</b> on Google · <b>ISO 27001</b></p>
      </div>
    </div>
  </div></section>

  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>Hospitals already using Healthray</p>
    <div class="mq"><div>
      <?php foreach (array(false, true) as $np_copy) : ?>
      <ul<?php echo $np_copy ? ' aria-hidden="true"' : ''; ?>>
        <?php foreach ($np_logos as $np_file => $np_name) : ?>
        <li><img src="<?php echo esc_url($np_up . $np_file . '.webp'); ?>" alt="<?php echo $np_copy ? '' : esc_attr($np_name); ?>" loading="lazy" decoding="async"></li>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div></div>
  </div></section>

  <section class="center" id="how"><div class="wrap">
    <h2 class="h2">How it works</h2>
    <p class="lead">You don’t need to know software. You only need to know the hospital.</p>
    <div class="g3">
      <div class="card cd"><span class="no" aria-hidden="true">1</span><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span><h3>You introduce</h3><p>Tell us about a hospital or clinic you know. It’s saved in your name.</p></div>
      <div class="card cd"><span class="no" aria-hidden="true">2</span><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></span><h3>We do the work</h3><p>Our team gives the demo, does the setup, trains the staff and gives support.</p></div>
      <div class="card cd"><span class="no" aria-hidden="true">3</span><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 2l4 4-4 4"/><path d="M3 11V9a3 3 0 0 1 3-3h15M7 22l-4-4 4-4"/><path d="M21 13v2a3 3 0 0 1-3 3H3"/></svg></span><h3>You earn every year</h3><p>When the hospital pays, you get your 40%. Again every year they use Healthray.</p></div>
    </div>
    <p class="more"><a class="btn btn-cta" href="#start">Apply now, it’s free</a></p>
  </div></section>

  <section class="tint center" id="earn"><div class="wrap">
    <h2 class="h2">The bigger the hospital, <span class="acc">the bigger your commission</span></h2>
    <p class="lead">You get 40% of what the hospital pays, every year they continue.</p>
    <div class="g3 lad">
      <div class="card rg"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 12 0V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 12 0v-4"/><circle cx="20" cy="10" r="2"/></svg></span><h3>Clinic</h3><p class="deal">Pays about <b>NPR 50,000 a year</b></p><p class="you">You get<b>NPR 20,000</b>every year</p></div>
      <div class="card rg r2"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M6 21V9l6-4 6 4v12M12 9v4M10 11h4"/></svg></span><h3>Small hospital</h3><p class="deal">Pays about <b>NPR 2,00,000 a year</b></p><p class="you">You get<b>NPR 80,000</b>every year</p></div>
      <div class="card rg r3"><span class="ic green"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M4 21V10h5v11M10 21V4h5v17M16 21v-8h4v8"/></svg></span><h3>Mid-size hospital</h3><p class="deal">Pays about <b>NPR 5,00,000 a year</b></p><p class="you">You get<b>NPR 2,00,000</b>every year</p></div>
    </div>
    <p class="note">These are examples. The real price depends on beds and what the hospital needs. You earn when the hospital pays, and it stops if the hospital stops.</p>
    <p class="more"><a class="btn btn-cta" href="#start">Apply now, it’s free</a></p>
  </div></section>

  <section id="nepal"><div class="wrap np">
    <div>
      <h2 class="h2">Made to work for <span class="acc">hospitals in Nepal</span></h2>
      <p class="lead">OPD, beds, billing, pharmacy and lab in one software.</p>
      <ul class="ck">
        <li><i aria-hidden="true">✓</i><span>Bills that follow Nepal’s tax rules (IRD)</span></li>
        <li><i aria-hidden="true">✓</i>Nepali dates</li>
        <li><i aria-hidden="true">✓</i>Health insurance and SSF claims</li>
        <li><i aria-hidden="true">✓</i>eSewa, Khalti and Fonepay</li>
        <li><i aria-hidden="true">✓</i>Billing keeps working without internet</li>
      </ul>
    </div>
    <figure><picture><source media="(max-width:700px)" srcset="https://healthray.com/wp-content/uploads/2026/12/screen-nepal-phone.webp" width="1131" height="1160"><img src="https://healthray.com/wp-content/uploads/2026/12/screen-nepal.webp" width="1680" height="1085" loading="lazy" decoding="async" alt="Healthray owner screen with a Nepali date, OPD visits, beds in use and money collected by cash, Fonepay, eSewa and Khalti"></picture><figcaption>The hospital owner’s screen in Healthray. Sample numbers.</figcaption></figure>
  </div></section>

  <section class="tint center" id="promises"><div class="wrap">
    <h2 class="h2">Our 4 promises to you</h2>
    <p class="lead">We know your biggest worries. Here’s our answer to each one.</p>
    <div class="g4">
      <div class="card cd"><span class="ic green"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/><path d="M9 12l2 2 4-4"/></svg></span><h3>The hospital stays yours</h3><p>Once you add a hospital, it’s saved in your name. If they contact us directly, you still get your commission.</p></div>
      <div class="card cd"><span class="ic green"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></span><h3>Paid on time</h3><p>You are paid after the hospital pays. The payment date is fixed in your agreement.</p></div>
      <div class="card cd"><span class="ic green"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1v-6h3zM3 19a2 2 0 0 0 2 2h1v-6H3z"/></svg></span><h3>We handle support</h3><p>If the hospital needs help, our support team takes the call. Not you.</p></div>
      <div class="card cd"><span class="ic green"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></span><h3>Everything in writing</h3><p>A simple agreement with your commission, your hospitals and your payment date.</p></div>
    </div>
  </div></section>

  <section class="center" id="faq"><div class="wrap">
    <h2 class="h2">Questions people ask us</h2>
    <div class="faq"><?php hr_faq_list($np_faq, 'np-faq'); ?></div>
  </div></section>

  <section class="final"><div class="wrap"><div class="box">
    <h2 class="h2">Start earning from the hospitals <span class="acc">you already know</span></h2>
    <div class="btns">
      <a class="btn btn-cta" href="#start">Apply now, it’s free</a>
      <?php if ($np_whatsapp) : ?>
      <a class="btn btn-wa" target="_blank" rel="noopener" href="<?php echo esc_url('https://wa.me/' . preg_replace('/\D/', '', $np_whatsapp) . '?text=' . rawurlencode('Hello Healthray, I want to become a partner in Nepal.')); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.5L3 21l2-5.7A8.5 8.5 0 1 1 21 11.5z"/></svg>Ask us on WhatsApp</a>
      <?php endif; ?>
    </div>
    <p class="small">Free to join · We call you within 1 working day</p>
  </div></div></section>
  </main>

  <?php get_template_part('templates/ppc/footer'); ?>
  <div class="sticky" id="sticky"><a class="btn btn-cta" href="#start">Apply now, it’s free</a></div>
</div>
