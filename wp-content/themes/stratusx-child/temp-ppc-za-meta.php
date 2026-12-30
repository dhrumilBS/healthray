<?php

/**
 * Template Name: PPC - HMS Meta South Africa
 * TODO: marketing to confirm the facts listed in the handover (claims answer, "day or night" support, patient part on the same account).
 */

defined('ABSPATH') || exit;

$ppc_za = array(
  'metaLead' => true,
);
wp_add_inline_script('ppc-za', 'var hrPpcZa = ' . wp_json_encode($ppc_za) . ';', 'before');

add_filter('hr_ppc_popup_args', function () {
  return array(
    'form'  => '[contact-form-7 id="11eec7d" title="PPC Form"]',
    'title' => 'See which medical aid still owes you',
    'text'  => 'A 30-minute video call, at a time you pick in South African time. No need to buy.',
  );
});

hr_ppc_za_form('Show me on a demo');

$za_up = 'https://healthray.com/en-ng/wp-content/uploads/sites/2/2025/02/';
$za_logos = array(
  array('text', 'The Cardiac Clinic'),
  array('text', 'Tender Love Medcare'),
  array('St.-Niklaus-Medical-Center', 'St. Niklaus Medical Center', 385, 171),
  array('Redbridge-Healthcare', 'Redbridge Healthcare', 338, 158),
  array('Riverfront-Medical-Hub', 'Riverfront Medical Hub', 348, 201),
  array('Havanacare-Specialist-Clinic', 'Havanacare Specialist Clinic', 313, 115),
  array('text', 'Biosystems Healthcare'),
  array('text', 'Royal Hands Healthcare'),
  array('EuroCure-MultiCare-Hospital', 'EuroCure MultiCare Hospital', 339, 196),
);
$za_accounts = array(
  array('Thabo Mokoena', '86,250', '86,250', '0'),
  array('Anele Dlamini', '38,400', '4,200', '34,200'),
  array('Johan Venter', '142,700', '142,700', '0'),
  array('Fatima Patel', '12,900', '3,250', '9,650'),
  array('Sipho Nkosi', '54,300', '54,300', '0'),
);
$za_doctors = array(
  array('Havanacare-Specialist-Clinic', 313, 115, 'Dr. Ibrahim Yusuf', 'Havannah Specialist Clinic, Kano', '“With Healthray, our paper-based system is a thing of the past. It’s efficient and helps avoid double bookings and missing charts.”'),
  array('Riverfront-Medical-Hub', 348, 201, 'Dr. Chinedu Eze', 'Riverfront Medical Hub, Port Harcourt', '“Healthray keeps our surgery records organized and accessible for consultations and follow-ups.”'),
  array('St.-Niklaus-Medical-Center', 385, 171, 'Dr. Emeka Okonkwo', 'St. Niklaus Medical Center', '“It’s reliable and secure. I trust it completely in my daily rounds.”'),
);
$za_faq = array(
  array('q' => 'Who is Healthray?', 'a' => 'We make hospital software. More than 2,500 hospitals and clinics use it every day, and the people who use it rate it 4.8 out of 5 on Google.'),
  array('q' => 'How much does it cost?', 'a' => 'It depends on how many beds you have and which departments you need. After the demo we send you the price in writing.'),
  array('q' => 'Does Healthray send our claims to the medical aids?', 'a' => 'No. You send claims the way you do today. Healthray keeps each account and shows you what the medical aid paid and what is still due.'),
  array('q' => 'What happens if the internet goes off?', 'a' => 'Healthray needs internet. Most hospitals keep a second internet line, or use mobile data, for that. Your records are not lost, because they are not kept on one computer.'),
  array('q' => 'Can we bring our old patient files?', 'a' => 'Yes. We move your patient records from your old system. We also help you enter the important ones from paper files.'),
  array('q' => 'If we stop using Healthray, do we get our files back?', 'a' => 'Yes. The records are yours. We give you a copy.'),
  array('q' => 'Are our patient records safe?', 'a' => 'Healthray has passed ISO 27001, a world test for keeping records safe. Each staff member sees only what they need for their job, and every change is saved with their name.'),
);
$za_cur = '<svg class="cur" viewBox="0 0 16 20"><path d="M1.5 1.5v14l3.7-3.3 2.6 5.9 2.3-1-2.6-5.8h5z" fill="#0D1B3E" stroke="#fff" stroke-width="1.3" stroke-linejoin="round"/></svg>';
?>
<div class="page za-meta">

  <?php get_template_part('templates/ppc/header', null, array('cta' => 'Book a demo', 'href' => '#a-form', 'class' => 'hr-cta-btn')); ?>

  <main>
  <section class="hero" id="a-form"><div class="wrap g">
    <div class="col">
      <div class="w">
        <span class="eyebrow"><svg viewBox="0 0 30 20" aria-hidden="true"><rect width="30" height="20" fill="#001489"/><rect width="30" height="10" fill="#E03C31"/><path d="M0 0L13 10L0 20M13 10H30" stroke="#fff" stroke-width="6.7" fill="none"/><path d="M0 0L13 10L0 20M13 10H30" stroke="#007749" stroke-width="4" fill="none"/><path d="M0 4L7.8 10L0 16Z" fill="#000" stroke="#FFB81C" stroke-width="1.3"/></svg><span>For private hospitals and day hospitals <span class="ct"><i>· </i>South Africa</span></span></span>
        <h1>The patient went home weeks ago. <span>The medical aid still has not paid.</span></h1>
        <p class="sub">Healthray is hospital software that shows every unpaid and short-paid account, by medical aid and by date.</p>
      </div>
      <div class="tr">
        <p class="used"><b>2,500+ hospitals and clinics</b> use Healthray</p>
        <div class="iso"><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"><div><b>Your records are kept safe</b><small>We keep more than 5 million patient records. Not one has ever been leaked.</small></div></div>
        <div class="stars"><span><b>4.8</b><em>★★★★★</em>Google</span><span><b>4.8</b><em>★★★★★</em>Capterra</span><span><b>5.0</b><em>★★★★★</em>G2</span></div>
      </div>
    </div>
    <div class="col">
      <div class="form-card" id="demo-form">
        <h2>See which medical aid still owes you</h2>
        <p class="fc-sub">A 30-minute video call, at a time you pick in South African time. No need to buy.</p>
        <?php echo do_shortcode('[contact-form-7 id="11eec7d" title="PPC Form"]'); ?>
        <p class="fine">We reply on WhatsApp or email first. We never give your number to anyone.</p>
      </div>
    </div>
  </div></section>

  <section class="m3 m3a" id="medical-aid"><div class="wrap g">
    <div>
      <h2>Pick a medical aid. <span>See every account it has not paid.</span></h2>
      <p class="ln">Each account shows what you billed, what was paid and what is still due.</p>
      <ul class="pts">
        <li>Show only the accounts that are still due.</li>
        <li>See unpaid accounts by date, so old ones are not forgotten.</li>
        <li>What the patient must pay is on the same account.</li>
        <li>Download the list to Excel for your credit controller.</li>
      </ul>
      <a class="lk hr-cta-btn" href="#a-form">See this list on a demo →</a>
    </div>
    <div class="pn" role="img" aria-label="Two pieces of the Healthray billing screen. First, the payer list with Medical aid A picked. Then the list of that medical aid's accounts: five patients, with total, due and paid amounts. Total due amount R290,700.">
      <div class="ui dd" aria-hidden="true">
        <div class="fd"><small>Payer</small>Medical aid A</div>
        <ul><li>My Hospital</li><li class="on">Medical aid A<?php echo $za_cur; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?></li><li>Medical aid B</li><li>Medical aid C</li></ul>
      </div>
      <div class="ui ls" aria-hidden="true">
        <div class="tb"><span class="on">Bill Receipt</span><span>Claim Management</span></div>
        <div class="r h"><span>Name</span><span class="n">Total Amount (R)</span><span class="n">Due Amount (R)</span><span class="n">Paid Amount</span></div>
        <?php foreach ($za_accounts as $za_row) : ?>
        <div class="r"><b><?php echo esc_html($za_row[0]); ?></b><span class="n"><?php echo esc_html($za_row[1]); ?></span><span class="n due"><?php echo esc_html($za_row[2]); ?></span><span class="n"><?php echo esc_html($za_row[3]); ?></span></div>
        <?php endforeach; ?>
        <div class="tot"><span>Total Amount<b>R334,550</b></span><span class="due">Total Due Amount<b>R290,700</b></span></div>
      </div>
    </div>
  </div></section>

  <section class="m6 m6a" id="help"><div class="wrap g">
    <div class="pn" role="img" aria-label="Two pieces on a night-blue panel. First, a contact called Healthray Support with three ways to reach it: call, WhatsApp and email. Then a chat at ten past two at night: the ward writes that it cannot print an account, and Healthray Support answers and fixes it.">
      <div class="ui ct" aria-hidden="true">
        <div class="hd"><b>Healthray Support</b><small>02:10</small></div>
        <ul><li>Call</li><li class="on">WhatsApp<?php echo $za_cur; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?></li><li>Email</li></ul>
      </div>
      <div class="ch" aria-hidden="true">
        <div class="bar">Healthray Support<small>online</small></div>
        <div class="bd">
          <span class="day">Today</span>
          <div class="bu me">Good evening. The ward cannot print the account for Bed 7.<time>02:10</time></div>
          <div class="bu">Good evening, Sister. I am looking at it now.<time>02:13</time></div>
          <div class="bu">It is fixed. Please print again.<time>02:19</time></div>
          <div class="bu me">Printed. Thank you.<time>02:20</time></div>
        </div>
      </div>
    </div>
    <div>
      <h2>We have never heard of you. <span>Who helps us at 2&nbsp;am?</span></h2>
      <p class="ln">Fair question. Healthray makes hospital software, and more than 2,500 hospitals and clinics use it. This is how we help them.</p>
      <ul class="pts">
        <li>Call, WhatsApp or email us, day or night.</li>
        <li>We train your staff before you start. Each person learns their own job.</li>
        <li>When a new person joins your hospital, we train them too.</li>
        <li>You do not need an IT person in your hospital.</li>
      </ul>
      <a class="lk hr-cta-btn" href="#a-form">Ask us on a demo →</a>
    </div>
  </div></section>

  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>These hospitals and clinics use Healthray</p>
    <div class="marquee"><div class="marquee-track">
      <?php foreach (array(false, true) as $za_copy) : ?>
      <ul<?php echo $za_copy ? ' aria-hidden="true"' : ''; ?>>
        <?php foreach ($za_logos as $za_logo) : ?>
        <?php if ('text' === $za_logo[0]) : ?>
        <li><span class="logo-txt"><b><?php echo esc_html($za_logo[1]); ?></b></span></li>
        <?php else : ?>
        <li><img src="<?php echo esc_url($za_up . $za_logo[0] . '.webp'); ?>" alt="<?php echo $za_copy ? '' : esc_attr($za_logo[1]); ?>" width="<?php echo (int) $za_logo[2]; ?>" height="<?php echo (int) $za_logo[3]; ?>" loading="lazy" decoding="async"></li>
        <?php endif; ?>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div></div>
  </div></section>

  <section class="m4 m4a" id="billed"><div class="wrap g">
    <div class="pn" role="img" aria-label="Two pieces of the Healthray screen. First, a pharmacy order sent from the ward for one patient. Then that patient's bill so far, where the medicines line says 'from pharmacy' and is marked in blue.">
      <div class="ui od" aria-hidden="true">
        <div class="hd"><b>Pharmacy Order</b><small>Lerato Khumalo · General ward · Bed 7</small></div>
        <div class="r h"><span>Medicine</span><span class="n">Qty</span></div>
        <div class="r"><span>Paracetamol IV 1 g</span><span class="n">3</span></div>
        <div class="r"><span>Ringer’s lactate 1 L</span><span class="n">2</span></div>
        <div class="r"><span>Ceftriaxone 1 g</span><span class="n">2</span></div>
        <div class="ft2"><span class="bt">Send Order</span><?php echo $za_cur; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG ?></div>
      </div>
      <div class="ui ac" aria-hidden="true">
        <div class="hd"><b>IPD Bill</b><small>Lerato Khumalo · Day 4 · Payer: Medical aid A</small></div>
        <div class="tb"><span class="on">Bill till today</span><span>Deposits (1)</span><span class="c-x">Interim bill</span></div>
        <div class="r h"><span>Service</span><span class="n">Unit</span><span class="n c-x">Price (R)</span><span class="n">Total (R)</span></div>
        <div class="r"><span><b>Ward day</b> · General ward<span class="tg g">added at 12:00 am</span></span><span class="n">3 days</span><span class="n c-x">4,200</span><span class="n">12,600</span></div>
        <div class="r hl"><span><b>Medicines</b><span class="tg">from pharmacy</span></span><span class="n">—</span><span class="n c-x">—</span><span class="n">3,150</span></div>
        <div class="r"><span><b>Blood tests</b><span class="tg">from ward orders</span></span><span class="n">4</span><span class="n c-x">—</span><span class="n">1,980</span></div>
        <div class="r"><span><b>Theatre</b> · Hernia repair</span><span class="n">—</span><span class="n c-x">—</span><span class="n">21,000</span></div>
        <div class="tot"><span>Bill till today<b>R38,730</b></span></div>
      </div>
    </div>
    <div>
      <h2>You used it on the patient. <span>Did it go on the account?</span></h2>
      <p class="ln">A drip, a theatre pack, medicine to take home. If nobody writes it down, nobody pays you for it.</p>
      <ul class="pts">
        <li>When the ward orders medicine or a test for a patient, it goes on that patient’s account.</li>
        <li>The charge for the bed is added every night by itself.</li>
        <li>For an operation, the surgeon, the anaesthetist and the theatre are each charged on the account.</li>
        <li>One report shows what was ordered but not billed.</li>
      </ul>
      <a class="lk hr-cta-btn" href="#a-form">See that report on a demo →</a>
    </div>
  </div></section>

  <section class="p6" id="your-system"><div class="wrap">
    <div class="hd">
      <h2>You already have a system? <span>You do not have to change it today.</span></h2>
      <p class="ln">A demo is only a look. Compare it with what you have now, then decide.</p>
    </div>
    <ul class="pts">
      <li>If you move, we move your patient records from your old system.</li>
      <li>One department at a time. Your hospital does not close for even one day.</li>
      <li>We train your staff before they start.</li>
      <li>The records stay yours. If you ever leave, we give you a copy.</li>
    </ul>
    <a class="lk hr-cta-btn" href="#a-form">See it next to your own system →</a>
  </div></section>

  <section class="m7 m7b" id="hospitals"><div class="wrap g" id="m7pick">
    <div class="wd">
      <h2>2,500+ hospitals and clinics <span>use Healthray every day.</span></h2>
      <p class="ln">Rated 4.8 out of 5 on Google by the people who use it.</p>
    </div>
    <?php foreach ($za_doctors as $za_i => $za_doc) : ?>
    <button type="button" class="it" aria-selected="<?php echo 0 === $za_i ? 'true' : 'false'; ?>" aria-controls="m7v<?php echo (int) $za_i + 1; ?>"><img src="<?php echo esc_url($za_up . $za_doc[0] . '.webp'); ?>" alt="" width="<?php echo (int) $za_doc[1]; ?>" height="<?php echo (int) $za_doc[2]; ?>" loading="lazy" decoding="async"><span><b><?php echo esc_html($za_doc[3]); ?></b><?php echo esc_html($za_doc[4]); ?></span></button>
    <div class="pn vw<?php echo 0 === $za_i ? ' on' : ''; ?>" id="m7v<?php echo (int) $za_i + 1; ?>"><blockquote><?php echo esc_html($za_doc[5]); ?></blockquote><p><b><?php echo esc_html($za_doc[3]); ?></b> · <?php echo esc_html($za_doc[4]); ?></p></div>
    <?php endforeach; ?>
    <div class="end"><p class="ll">Also rated 4.8 on Capterra and 5.0 on G2, two sites where people review software.</p></div>
  </div></section>

  <section class="m8" id="questions"><div class="wrap g">
    <div>
      <h2>Questions hospital owners <span>ask us</span></h2>
      <a class="lk hr-cta-btn" href="#a-form">Ask your own question on a demo →</a>
    </div>
    <div><?php hr_faq_list($za_faq, 'za-faq'); ?></div>
  </div></section>

  <section class="m9 m9b" id="m9min"><div class="wrap">
    <h2>Which medical&nbsp;aid owes&nbsp;you <span>the most today?</span></h2>
    <div class="tm" aria-hidden="true"><span>0:00</span><i><b></b></i><span>1:00</span></div>
    <p class="ln">If that takes more than a minute to answer, give us 30 minutes. <span>A video call, at a time you pick in South African time.</span></p>
    <a class="btn hr-cta-btn" href="#a-form">Show me on a demo</a>
  </div></section>
  </main>

  <?php get_template_part('templates/ppc/footer'); ?>
</div>
