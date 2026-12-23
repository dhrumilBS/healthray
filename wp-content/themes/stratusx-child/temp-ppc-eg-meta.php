<?php

/**
 * Template Name: PPC - HMS Meta Egypt
 */

defined('ABSPATH') || exit;

$ppc_eg = array(
  'metaLead' => true,
);
wp_add_inline_script('ppc-eg', 'var hrPpcEg = ' . wp_json_encode($ppc_eg) . ';', 'before');

add_filter('hr_ppc_popup_args', function () {
  return array(
    'form'  => '[contact-form-7 id="11eec7d" title="PPC Form"]',
    'title' => 'Book a free video call',
    'text'  => 'It takes 30 minutes. We show you our hospital software for a hospital or clinic like yours.',
  );
});

$eg_img = 'https://healthray.com/wp-content/uploads/2026/12/';
$eg_logos = array(
  '2025/02/St.-Niklaus-Medical-Center'    => array('St. Niklaus Medical Center', 385, 171),
  '2025/02/Redbridge-Healthcare'         => array('Redbridge Healthcare', 338, 158),
  '2025/02/Riverfront-Medical-Hub'       => array('Riverfront Medical Hub', 348, 201),
  '2025/02/Havanacare-Specialist-Clinic' => array('Havanacare Specialist Clinic', 313, 115),
  '2025/04/Biosystems-Healthcare'        => array('Biosystems Healthcare', 141, 141),
  '2025/04/Royal-Hands-Healthcare'       => array('Royal Hands Healthcare', 500, 500),
  '2025/02/EuroCure-MultiCare-Hospital'  => array('EuroCure MultiCare Hospital', 339, 196),
);
$eg_doctors = array(
  array('photo' => 'photo-1', 'name' => 'Dr. Sahar Abdel Razek', 'role' => 'Oncologist', 'place' => 'Specialized Universal Network of Oncology (SUN), Alexandria', 'quote' => 'Cancer patients come back many times, for many months. With Healthray I open one file and see every visit, test and treatment, so I don’t have to look for papers.'),
  array('photo' => 'photo-2', 'name' => 'Dr. Shimaa Abdelatti Osman', 'role' => 'Clinical oncologist', 'place' => 'Cairo Oncology Center (Cairo Cure), Cairo', 'quote' => 'Many of our patients are on insurance. Now we can see which bills the insurance company has not paid yet, and for which patient.'),
  array('photo' => 'photo-3', 'name' => 'Dr. Ahmed Mohamed Tawfik', 'role' => 'Urology, kidney stone treatment', 'place' => 'Ganzouri Specialized Hospital, Cairo', 'quote' => 'Before a procedure I see the patient’s scans, lab results and past visits in one place. It saves time for me and for the patient.'),
  array('photo' => 'photo-4', 'name' => 'Dr. Ali Genedy', 'role' => 'Consultant surgeon', 'place' => 'Ibn Sina Specialized Hospital, Cairo', 'quote' => 'From admission to discharge, everything goes on the same bill: the operation, the room, the medicines. The family knows the amount early.'),
  array('photo' => 'photo-5', 'name' => 'Dr. Diaa Eldin Abdelfattah Mostafa', 'role' => 'Urologist', 'place' => 'Elofok Medical Center, Cairo', 'quote' => 'Reception picks visit or follow-up and the right price goes on the bill. My staff learned it quickly.'),
);
?>
<div class="page eg-meta">

  <?php get_template_part('templates/ppc/header', null, array('cta' => 'Show me how it works', 'href' => '#book', 'class' => 'hr-cta-btn')); ?>

  <main>
  <div class="uh u2">
  <section class="hero"><div class="wrap grid">
    <div>
      <span class="eyebrow"><span class="eflag"><i></i><i></i><i></i></span>Hospital management software · Egypt</span>
      <h1><span class="mq">Your patient went home four months ago.</span> The insurance company has not paid you yet.</h1>
      <p class="sub">Healthray is software for your whole hospital or clinic. See who has not paid you, and manage bookings, patient files, bills, lab and pharmacy in one place.</p>
      <div class="etrust">
        <p class="eused"><b>2,500+ hospitals and clinics</b> use Healthray</p>
        <div class="u-badges"><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"><div><b>Your patient files are safe</b><small>We keep more than 5 million patient files. We have ISO 27001, a certificate for keeping files safe.</small></div></div>
        <div class="u-stars"><span><b>4.8</b><em>★★★★★</em>Google</span><span><b>4.8</b><em>★★★★★</em>Capterra</span><span><b>5.0</b><em>★★★★★</em>G2</span></div>
      </div>
    </div>
    <div class="form-card" id="book">
      <h2>Book a free video call</h2>
      <p class="fc-sub">It takes 30 minutes. We show you our hospital software for a hospital or clinic like yours.</p>
      <?php echo do_shortcode('[contact-form-7 id="11eec7d" title="PPC Form"]'); ?>
      <p class="fine">We call you once to choose a time. You do not have to buy. We never give your number to anyone.</p>
    </div>
  </div></section>
  </div>

  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>These hospitals and clinics use Healthray</p>
    <div class="marquee"><div class="marquee-track">
      <?php foreach (array(false, true) as $eg_copy) : ?>
      <ul<?php echo $eg_copy ? ' aria-hidden="true"' : ''; ?>>
        <?php foreach ($eg_logos as $eg_file => $eg_logo) : ?>
        <li><img src="<?php echo esc_url('https://healthray.com/en-ng/wp-content/uploads/sites/2/' . $eg_file . '.webp'); ?>" alt="<?php echo $eg_copy ? '' : esc_attr($eg_logo[0]); ?>" width="<?php echo (int) $eg_logo[1]; ?>" height="<?php echo (int) $eg_logo[2]; ?>" loading="lazy" decoding="async"></li>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div></div>
  </div></section>

  <section class="px px-1"><div class="wrap">
    <div class="tx"><h2>You paid for everything. The insurance company has not paid you.</h2>
    <div class="big"><p>You paid the nurses.</p><p>You paid for the medicine.</p><p class="w">The insurance company can take up to four months to pay you.</p></div>
    <p class="end">Do you know how much they have not paid you? With paper bills, someone has to open every file and count.</p></div>
    <img src="<?php echo esc_url($eg_img . 'unpaid-bill-eg.webp'); ?>" width="1600" height="1280" loading="lazy" decoding="async" alt="A hospital bill in Healthray with the patient’s wristband. Insurance B has paid 0 and has not paid EGP 18,500">
  </div></section>

  <section class="px pl alt px-2"><div class="wrap">
    <div class="tx"><h2><span class="blk">Choose an insurance company.</span> See how much it has not paid you.</h2>
    <p class="ld">See the patient’s name, the bill and the date.</p><p>The red number is the money this company has not paid you yet.</p><p>When you call the company, the patient’s name, bill number and date are on your screen.</p><a class="mx hr-cta-btn" href="#book">See this list on a free call →</a></div>
    <img src="<?php echo esc_url($eg_img . 'insurance-list-eg.webp'); ?>" width="1600" height="1280" loading="lazy" decoding="async" alt="The Healthray list for one insurance company: 4 bills, EGP 53,500 not paid">
  </div></section>

  <section class="px px-3"><div class="wrap">
    <div class="tx"><h2>New visit, but the patient paid the follow-up price? You lose EGP 200.</h2><p class="ld">When reception is busy, it is easy to take the wrong price.</p>
      <p>Save both prices one time. Reception chooses visit or <span class="nw">follow-up</span>, and the price comes on the bill.</p>
      <p>At the end of the day, see how much patients paid in cash and how much by card.</p>
      <p class="ex">EGP 400 and EGP 200 are examples. You set your own prices.</p></div>
    <img src="<?php echo esc_url($eg_img . 'visit-price-eg.webp'); ?>" width="1600" height="1280" loading="lazy" decoding="async" alt="Reception chooses first visit, EGP 400, or follow-up, EGP 200, and the receipt shows EGP 400">
  </div></section>

  <section class="px pl alt px-4"><div class="wrap">
    <div class="tx"><h2>The same medicine has an old price and a new price</h2><p class="ld">For example, the old box is EGP 38 and the new box is EGP 52. If your staff sell the new box at the old price, you lose EGP 14.</p><ul><li>Healthray puts the right price on the bill for each box.</li><li>You see the expiry date of every box, so you know which one to sell first.</li><li>Before you buy more, you see the price you paid last time.</li></ul><a class="mx hr-cta-btn" href="#book">See your pharmacy on a free call →</a></div>
    <img src="<?php echo esc_url($eg_img . 'two-prices-eg.webp'); ?>" width="1600" height="1280" loading="lazy" decoding="async" alt="The Healthray stock list: the same medicine at EGP 38 in the old box and EGP 52 in the new box">
  </div></section>

  <section class="px px-5"><div class="wrap">
    <div class="tx"><h2>One software for your whole hospital</h2><p>Reception books the patient.</p><p>The doctor opens the patient’s file.</p><p>The lab and pharmacy add to the same bill.</p><p>You see the money at the end of the day.</p></div>
    <img src="<?php echo esc_url($eg_img . 'one-patient-eg.webp'); ?>" width="1600" height="1280" loading="lazy" decoding="async" alt="One patient in three Healthray screens: reception, doctor and bill">
  </div></section>

  <section class="v7c"><div class="wrap">
      <div class="v7d"><div class="sw"><svg viewBox="0 0 440 130" aria-hidden="true"><path d="M70 130L220 12L370 130"/><circle cx="220" cy="12" r="9"/></svg><div class="bd"><span lang="ar" dir="rtl">مفتوح</span><b>OPEN</b></div></div></div>
      <div class="v7t"><h2>Start Healthray without closing your hospital</h2><p class="v7l">Your staff can keep using paper until they are ready.</p><p>Send us your patient list in Excel, and we put it in for you.</p><p>We teach your staff online. Each person learns only their own work.</p><p>After you start, you can call us day or night.</p><a class="v7x hr-cta-btn" href="#book">Ask us how to <span>start →</span></a></div>
  </div></section>

  <section class="u8" id="u8"><div class="wrap">
      <h2>Doctors in Egypt who use <span>Healthray</span></h2>
      <div class="fc8">
        <?php foreach ($eg_doctors as $eg_i => $eg_doc) : ?>
        <button type="button" data-f="<?php echo (int) $eg_i; ?>"<?php echo 0 === $eg_i ? ' class="on"' : ''; ?> aria-label="<?php echo esc_attr($eg_doc['name']); ?>"><img src="<?php echo esc_url($eg_img . $eg_doc['photo'] . '.webp'); ?>" width="84" height="84" loading="lazy" decoding="async" alt=""></button>
        <?php endforeach; ?>
      </div>
      <div class="pn8" aria-live="polite">
        <?php foreach ($eg_doctors as $eg_i => $eg_doc) : ?>
        <?php $eg_quote = trim($eg_doc['quote']); ?>
        <div data-q="<?php echo (int) $eg_i; ?>"<?php echo 0 === $eg_i ? ' class="on"' : ''; ?>>
          <?php if ('' !== $eg_quote) : ?>
          <p class="q8 has-quote">&ldquo;<?php echo esc_html($eg_quote); ?>&rdquo;</p>
          <p class="who8"><b><?php echo esc_html($eg_doc['name']); ?></b><span><?php echo esc_html($eg_doc['role']); ?></span><span><?php echo esc_html($eg_doc['place']); ?></span></p>
          <?php else : ?>
          <p class="q8"><?php echo esc_html($eg_doc['place']); ?></p>
          <p class="who8"><b><?php echo esc_html($eg_doc['name']); ?></b><span><?php echo esc_html($eg_doc['role']); ?></span></p>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
  </div></section>

  <section class="u9"><div class="wrap g9">
      <div><h2>Questions and answers</h2></div>
      <div class="ls9">
        <?php
        hr_faq_list(array(
          array('q' => 'Who is Healthray?', 'a' => 'A software company from India. More than 2,500 hospitals and clinics use our software. The doctors in Egypt on this page use it too.'),
          array('q' => 'Will Healthray get the money from the insurance company for me?', 'a' => 'No. You call the company for your money. Healthray shows you which company has not paid, for which patient, and how much.'),
          array('q' => 'How much does it cost?', 'a' => 'It depends on how big you are and which departments you need. A small clinic pays less than a big hospital. After the call, we send you the price in writing, so you can check it before you decide.'),
          array('q' => 'What happens on the free call?', 'a' => 'We call you once to choose a time. Then, on a 30-minute video call, we show you the insurance list, the bills and the pharmacy. You can ask anything. You do not have to buy.'),
          array('q' => 'Is it only for insurance?', 'a' => 'No. You can also use it for bookings, patient files, bills, beds, the lab and the pharmacy.'),
          array('q' => 'Where are my patient files kept?', 'a' => 'They can stay on a computer server inside your hospital. Each worker has their own password and sees only what you allow.'),
          array('q' => 'Does it work in Arabic?', 'a' => 'Not the screens. They are in English today. If you need Arabic on the papers you give patients, tell us before the call and we will show you what is possible.'),
          array('q' => 'My staff are not good with computers. Will they manage?', 'a' => 'Yes. We train them online, and each person learns only their own work. After you start, they can call us day or night.'),
        ), 'eg-meta-faq');
        ?>
      </div>
  </div></section>

  <section class="u10"><div class="wrap">
      <h2>How much money have insurance companies not paid you?</h2>
      <p>Not sure? We show you how to find it on a free video call.</p>
      <a class="btn u10-b hr-cta-btn" href="#book">Show me how it works</a>
  </div></section>
  </main>

  <?php get_template_part('templates/ppc/footer'); ?>

</div>
