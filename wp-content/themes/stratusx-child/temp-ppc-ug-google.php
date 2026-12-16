<?php

/**
 * Template Name: PPC - HMS Google Uganda
 * TODO: confirm the claims, money and pharmacy screens against the real product; add the Google Ads conversion ID.
 */

defined('ABSPATH') || exit;

$ppc_ug = array(
  'adsConversion' => '',
);
wp_add_inline_script('ppc-ug', 'var hrPpcUg = ' . wp_json_encode($ppc_ug) . ';', 'before');

add_filter('hr_ppc_popup_args', function () {
  return array(
    'form'  => '[contact-form-7 id="11eec7d" title="PPC Form"]',
    'title' => 'Book a free demo',
    'text'  => 'A 30-minute demo for a hospital or clinic of your size.',
  );
});

$ug_img = 'https://healthray.com/wp-content/uploads/2026/12/';
$ug_logos = array(
  '2025/02/St.-Niklaus-Medical-Center'    => array('St. Niklaus Medical Center', 385, 171),
  '2025/02/Redbridge-Healthcare'         => array('Redbridge Healthcare', 338, 158),
  '2025/02/Riverfront-Medical-Hub'       => array('Riverfront Medical Hub', 348, 201),
  '2025/02/Havanacare-Specialist-Clinic' => array('Havanacare Specialist Clinic', 313, 115),
  '2025/04/Biosystems-Healthcare'        => array('Biosystems Healthcare', 141, 141),
  '2025/04/Royal-Hands-Healthcare'       => array('Royal Hands Healthcare', 500, 500),
  '2025/02/EuroCure-MultiCare-Hospital'  => array('EuroCure MultiCare Hospital', 339, 196),
);
$ug_doctors = array(
  array('ug-grace-kansiime', 'Dr. Grace Kansiime', 'Medical doctor, Mbarara University of Science and Technology', '"We have used Healthray for some months now. Billing is much easier and we can see which patients have not paid. The team helps us when we call."'),
  array('ug-sekanabo-nimron', 'Dr. Sekanabo Nimron', 'Medical practitioner, Karugutu Health Centre IV', '"Easy to use. Our staff learned it in a few days."'),
  array('ug-kyozira-patricia-martha', 'Dr. Kyozira Patricia Martha', 'Medical doctor, Mukono General Hospital', '"Healthray has helped our hospital a lot. Patient records are easy to find, and I can see the last visit before the patient sits down. Before, we lost time looking for files. I am happy with it and I recommend it to other hospitals."'),
  array('ug-joseph-atuhura-tumwebaza', 'Dr. Joseph Atuhura Tumwebaza', 'Medical doctor and healthcare manager, Case Medcare, Jinja', '"As a manager I like the daily report. I see the money collected each day on my phone. Support is good, they answer on WhatsApp."'),
  array('ug-natuhwera-francis', 'Dr. Natuhwera Francis', 'Medical doctor', '"Good software. The pharmacy part shows us the drugs that are about to expire."'),
);
?>
<div class="page">

  <?php get_template_part('templates/ppc/header', null, array('href' => '#a-form', 'class' => 'hr-cta-btn')); ?>

  <main>
  <div class="uh u2">
  <section class="hero" id="a-form"><div class="wrap grid">
    <div>
      <span class="eyebrow"><span class="flag"><i></i><i></i><i></i><i></i><i></i><i></i></span>Hospital management system · Uganda</span>
      <h1>Hospital management system that <span>shows who has not paid</span></h1>
      <p class="sub">See patients who still owe you, insurance that has not paid, and the cash and mobile money that came in today.</p>
      <div class="u-trust">
        <div class="u-faces"><span><?php foreach (array('dr-ibrahim-yusuf', 'dr-michael-akinseli', 'dr-emeka-okonkwo', 'dr-chinedu-eze') as $ug_face) : ?><img src="<?php echo esc_url($ug_img . $ug_face . '.webp'); ?>" alt="" width="100" height="100"><?php endforeach; ?></span><p><b>2,500+ hospitals and clinics</b> use Healthray</p></div>
        <div class="u-badges"><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"><img src="https://healthray.com/wp-content/uploads/2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified hospital software" width="150" height="150"><div><b>Your records are kept safe</b><small>We keep more than 5 million patient records. Not one has ever been leaked.</small></div></div>
        <div class="u-stars"><span><b>4.8</b><em>★★★★★</em>Google</span><span><b>4.8</b><em>★★★★★</em>Capterra</span><span><b>5.0</b><em>★★★★★</em>G2</span></div>
      </div>
    </div>
    <div class="form-card">
      <h2>Book a free demo</h2>
      <p class="fc-sub">A 30-minute demo for a hospital or clinic of your size.</p>
      <?php echo do_shortcode('[contact-form-7 id="11eec7d" title="PPC Form"]'); ?>
      <p class="fine">We call you once to agree a time. We never give your number to anyone.</p>
    </div>
  </div></section>
  </div>

  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>Hospitals and clinics already using Healthray hospital software</p>
    <div class="marquee"><div class="marquee-track">
      <?php foreach (array(false, true) as $ug_copy) : ?>
      <ul<?php echo $ug_copy ? ' aria-hidden="true"' : ''; ?>>
        <li><span class="logo-txt"><b>The Cardiac Clinic</b></span></li>
        <li><span class="logo-txt"><b>Tender Love Medcare</b></span></li>
        <?php foreach ($ug_logos as $ug_file => $ug_logo) : ?>
        <li><img src="<?php echo esc_url('https://healthray.com/en-ng/wp-content/uploads/sites/2/' . $ug_file . '.webp'); ?>" alt="<?php echo $ug_copy ? '' : esc_attr($ug_logo[0]); ?>" width="<?php echo (int) $ug_logo[1]; ?>" height="<?php echo (int) $ug_logo[2]; ?>" loading="lazy" decoding="async"></li>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div></div>
  </div></section>

  <section class="s3"><div class="wrap">
      <h2>Why do patients go home <span>with a balance?</span></h2>
      <p class="lead">Three reasons, and how the hospital management software stops each one.</p>
      <div class="jl">
        <div><h3>With the doctor</h3><p class="pb">Some tests and drugs never reach the bill.</p><p class="fx">Every test and drug goes on the bill the same minute.</p></div>
        <div><h3>In the ward</h3><p class="pb">The bill is added up on the last day.</p><p class="fx">Each day in the ward goes on the bill that same day. The family hears the amount early.</p></div>
        <div><h3>Going home</h3><p class="pb">Nobody knows who still has a balance.</p><p class="fx">One list shows every patient who has not finished paying.</p></div>
      </div>
      <a class="s3-x hr-cta-btn" href="#a-form">See your own list on a free demo →</a>
  </div></section>

  <section class="u4"><div class="wrap g4">
      <div class="hd4">
      <h2>Which insurance <span>has not paid you?</span></h2>
      <p class="lead">See every claim you sent, and what happened to it.</p>
      </div>
      <div class="pic4"><picture><source media="(max-width:900px)" srcset="<?php echo esc_url($ug_img . 'insurance-claims-ug-phone.webp'); ?>" width="1050" height="1290"><img src="<?php echo esc_url($ug_img . 'insurance-claims-ug.webp'); ?>" width="1500" height="1000" loading="lazy" decoding="async" alt="Insurance claims in Healthray: each claim shows paid, not paid yet or rejected, and a rejected claim shows the reason"></picture></div>
      <div class="pt4">
        <p>Each insurance has its own prices. They are saved, so the bill is right the first time.</p>
        <p>Every claim shows one of three things: paid, not paid yet, or rejected.</p>
        <p>A rejected claim shows the reason, so you can fix it and send it again.</p>
        <a class="u4-x hr-cta-btn" href="#a-form">See your claims on a free demo →</a>
      </div>
  </div></section>

  <section class="u5"><div class="wrap g5">
      <div class="hd5">
      <h2>How much money <span>came in today?</span></h2>
      <p class="lead">See it on your phone, from anywhere.</p>
      </div>
      <div class="pic5"><picture><source media="(max-width:900px)" srcset="<?php echo esc_url($ug_img . 'money-today-ug-phone.webp'); ?>" width="1050" height="1290"><img src="<?php echo esc_url($ug_img . 'money-today-ug.webp'); ?>" width="1500" height="1000" loading="lazy" decoding="async" alt="Today's money in Healthray: total collected, cash and mobile money, and what each cashier collected"></picture></div>
      <div class="pt5">
        <p>Cash and mobile money, counted separately.</p>
        <p>What each cashier collected, by name.</p>
        <p>Every payment is saved on the patient's bill, so no money goes missing.</p>
        <a class="u5-x hr-cta-btn" href="#a-form">See your own numbers on a free demo →</a>
      </div>
  </div></section>

  <section class="u6"><div class="wrap g6">
      <div class="hd6">
      <h2>Which drugs will <span>expire next month?</span></h2>
      <p class="lead">You see it early, before the drugs are wasted.</p>
      </div>
      <div class="pic6"><picture><source media="(max-width:900px)" srcset="<?php echo esc_url($ug_img . 'pharmacy-stock-ug-phone.webp'); ?>" width="1050" height="1290"><img src="<?php echo esc_url($ug_img . 'pharmacy-stock-ug.webp'); ?>" width="1500" height="1000" loading="lazy" decoding="async" alt="Pharmacy stock in Healthray: each drug with its expiry date, and a warning for drugs that expire next month"></picture></div>
      <div class="pt6">
        <p>A warning comes before a drug expires, so you can use it or return it.</p>
        <p>You see when a drug is almost finished.</p>
        <p>No drug leaves the pharmacy without going on a bill.</p>
        <a class="u6-x hr-cta-btn" href="#a-form">See your pharmacy on a free demo →</a>
      </div>
  </div></section>

  <section class="u7"><div class="wrap">
      <h2>How long does it take to start?</h2>
      <p class="ans7">About <span>two weeks.</span></p>
      <p class="lead">We do the work with you.</p>
      <div class="pt7">
        <p>We set up the hospital management system for your departments.</p>
        <p>We train your staff, at reception, the cash office and the pharmacy.</p>
        <p>After you start, you can reach us by phone, WhatsApp and email.</p>
      </div>
      <a class="u7-x hr-cta-btn" href="#a-form">Ask us about your hospital →</a>
  </div></section>

  <section class="u8" id="u8"><div class="wrap">
      <h2>What doctors in Uganda <span>say</span></h2>
      <div class="fc8">
        <?php foreach ($ug_doctors as $ug_i => $ug_doc) : ?>
        <button type="button" data-f="<?php echo (int) $ug_i; ?>"<?php echo 0 === $ug_i ? ' class="on"' : ''; ?> aria-label="<?php echo esc_attr($ug_doc[1]); ?>"><img src="<?php echo esc_url($ug_img . $ug_doc[0] . '.webp'); ?>" width="84" height="84" loading="lazy" decoding="async" alt=""></button>
        <?php endforeach; ?>
      </div>
      <div class="pn8" aria-live="polite">
        <?php foreach ($ug_doctors as $ug_i => $ug_doc) : ?>
        <div data-q="<?php echo (int) $ug_i; ?>"<?php echo 0 === $ug_i ? ' class="on"' : ''; ?>><p class="q8"><?php echo esc_html($ug_doc[3]); ?></p><p class="who8"><b><?php echo esc_html($ug_doc[1]); ?></b><span><?php echo esc_html($ug_doc[2]); ?></span></p></div>
        <?php endforeach; ?>
      </div>
  </div></section>

  <section class="u9"><div class="wrap g9">
      <div><h2>Questions hospital owners <span>ask us</span></h2><a class="u9-x hr-cta-btn" href="#a-form">Ask your own question on a free demo →</a></div>
      <div class="ls9">
        <?php
        hr_faq_list(array(
          array('q' => 'How much does it cost?', 'a' => 'It depends on how big you are and which departments you need. A small clinic pays less than a big hospital. After the demo we send you the price in writing.'),
          array('q' => 'Does it work when the internet is off?', 'a' => 'No. Healthray needs internet. Most hospitals keep a second internet line or a MiFi for when the first one goes off. Your records are not lost, because they are not kept on one computer.'),
          array('q' => 'Is there a free one? Can we try before we pay?', 'a' => 'The demo is free, and we show you the system with your own questions. The software is paid. You see the price before you decide anything.'),
          array('q' => 'My staff are not good with computers. Will they manage?', 'a' => 'Yes. Each person sees only the screens for their own job, so there is less to learn. We train every team before you start.'),
          array('q' => 'We use paper files or another system now. Can we keep our old records?', 'a' => 'Yes. We move your patient records from your old system (EMR or HMIS). We also help you enter the important ones from paper files.'),
          array('q' => 'Do we need to buy new computers?', 'a' => 'Mostly no. Healthray opens on the internet like a website, so the computers you have, and even your phone, are usually enough. We look at your computers with you on the demo.'),
          array('q' => 'Are our patient records safe?', 'a' => 'Yes. Healthray has passed ISO 27001, a world test for keeping records safe. Each worker sees only what they need for their job, and every change is saved with their name. The records are yours.'),
        ), 'ug-faq');
        ?>
      </div>
  </div></section>

  <section class="u10"><div class="wrap">
      <h2>See it working <span>before you decide</span></h2>
      <p>The demo is free. You ask the questions, and we show you the hospital management system.</p>
      <a class="u10-x hr-cta-btn" href="#a-form">Book a free demo →</a>
  </div></section>
  </main>

  <?php get_template_part('templates/ppc/footer'); ?>

</div>
