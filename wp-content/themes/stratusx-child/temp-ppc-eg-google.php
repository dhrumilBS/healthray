<?php

/**
 * Template Name: PPC - HMS Google Egypt
 * TODO: add the Google Ads conversion ID.
 */

defined('ABSPATH') || exit;

$ppc_eg = array(
  'adsConversion' => '',
);
wp_add_inline_script('ppc-eg', 'var hrPpcEg = ' . wp_json_encode($ppc_eg) . ';', 'before');

add_filter('hr_ppc_popup_args', function () {
  return array(
    'form'  => '[contact-form-7 id="11eec7d" title="PPC Form"]',
    'title' => 'Book a free demo',
    'text'  => 'In a 30-minute video call, we show you the software for a hospital or clinic of your size.',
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
$eg_activity = array(
  array('Nour Adel', 'Heba Mostafa', 'Billing', '23/12/2026 16:56'),
  array('Dr. Amr Saleh', 'Heba Mostafa', 'Patient', '23/12/2026 16:41'),
  array('Nour Adel', 'Heba Mostafa', 'Appointment', '23/12/2026 16:20'),
  array('Hany Samir', 'Omar Farouk', 'Billing', '23/12/2026 15:45'),
  array('Hany Samir', 'Karim Nabil', 'Ipd Registration', '23/12/2026 15:12'),
  array('Dr. Amr Saleh', 'Mohamed Ali', 'Patient', '23/12/2026 14:43'),
  array('Nour Adel', 'Mohamed Ali', 'Appointment', '23/12/2026 14:28'),
  array('Nour Adel', 'Sara Mahmoud', 'Billing', '23/12/2026 13:23'),
);
$eg_bills = array(
  array('one', 'OPDBILL10482', '06/12/2026 18:10', 'First Consultation', '400.00'),
  array('two', 'OPDBILL10611', '13/12/2026 18:25', 'Follow-up Appointment', '200.00'),
);
$eg_claims = array(
  array('Ahmed Hassan', 'IPDBILL2231', '02/09/2026', '12,400.00', '0.00', '12,400.00'),
  array('Mona Ibrahim', 'IPDBILL2247', '18/09/2026', '18,500.00', '18,500.00', '0.00'),
  array('Nour Khaled', 'IPDBILL2262', '30/09/2026', '7,950.00', '0.00', '7,950.00'),
  array('Omar Farouk', 'IPDBILL2275', '14/10/2026', '16,200.00', '4,200.00', '12,000.00'),
  array('Mohamed Ali', 'IPDBILL2290', '12/11/2026', '9,800.00', '9,800.00', '0.00'),
  array('Heba Mostafa', 'IPDBILL2304', '05/12/2026', '21,000.00', '21,000.00', '0.00'),
);
$eg_doctors = array(
  array('photo' => 'photo-1', 'name' => 'Dr. Sahar Abdel Razek', 'role' => 'Oncologist', 'place' => 'Specialized Universal Network of Oncology (SUN), Alexandria', 'quote' => 'Cancer patients come back many times, for many months. With Healthray I open one file and see every visit, test and treatment, so I don’t have to look for papers.'),
  array('photo' => 'photo-2', 'name' => 'Dr. Shimaa Abdelatti Osman', 'role' => 'Clinical oncologist', 'place' => 'Cairo Oncology Center (Cairo Cure), Cairo', 'quote' => 'Many of our patients are on insurance. Now we can see which bills the insurance company has not paid yet, and for which patient.'),
  array('photo' => 'photo-3', 'name' => 'Dr. Ahmed Mohamed Tawfik', 'role' => 'Urology, kidney stone treatment', 'place' => 'Ganzouri Specialized Hospital, Cairo', 'quote' => 'Before a procedure I see the patient’s scans, lab results and past visits in one place. It saves time for me and for the patient.'),
  array('photo' => 'photo-4', 'name' => 'Dr. Ali Genedy', 'role' => 'Consultant surgeon', 'place' => 'Ibn Sina Specialized Hospital, Cairo', 'quote' => 'From admission to discharge, everything goes on the same bill: the operation, the room, the medicines. The family knows the amount early.'),
  array('photo' => 'photo-5', 'name' => 'Dr. Diaa Eldin Abdelfattah Mostafa', 'role' => 'Urologist', 'place' => 'Elofok Medical Center, Cairo', 'quote' => 'Reception picks visit or follow-up and the right price goes on the bill. My staff learned it quickly.'),
);
?>
<div class="page">

  <?php get_template_part('templates/ppc/header', null, array('href' => '#a-form', 'class' => 'hr-cta-btn')); ?>

  <main>
  <div class="uh u2">
  <section class="hero" id="a-form"><div class="wrap grid">
    <div>
      <span class="eyebrow"><span class="eflag"><i></i><i></i><i></i></span>Hospital management software · Egypt</span>
      <h1>Hospital management system <span>for hospitals and clinics in Egypt</span></h1>
      <p class="sub">Bookings, patient files, bills, pharmacy and insurance claims in one place. See today’s money on your phone.</p>
      <div class="etrust">
        <p class="eused"><b>2,500+ hospitals and clinics</b> use Healthray</p>
        <div class="u-badges"><img src="https://healthray.com/wp-content/uploads/2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"><div><b>Your patient files are safe</b><small>We look after more than 5 million patient files. We passed ISO 27001, a world test for keeping files safe.</small></div></div>
        <div class="u-stars"><span><b>4.8</b><em>★★★★★</em>Google</span><span><b>4.8</b><em>★★★★★</em>Capterra</span><span><b>5.0</b><em>★★★★★</em>G2</span></div>
      </div>
    </div>
    <div class="form-card">
      <h2>Book a free demo</h2>
      <p class="fc-sub">In a 30-minute video call, we show you the software for a hospital or clinic of your size.</p>
      <?php echo do_shortcode('[contact-form-7 id="11eec7d" title="PPC Form"]'); ?>
      <p class="fine">We call you once to choose a time. We never give your number to anyone.</p>
    </div>
  </div></section>
  </div>

  <section class="logos" aria-label="Hospitals using Healthray"><div class="wrap">
    <p>These hospitals and clinics use Healthray</p>
    <div class="marquee"><div class="marquee-track">
      <?php foreach (array(false, true) as $eg_copy) : ?>
      <ul<?php echo $eg_copy ? ' aria-hidden="true"' : ''; ?>>
        <li><span class="logo-txt"><b>The Cardiac Clinic</b></span></li>
        <li><span class="logo-txt"><b>Tender Love Medcare</b></span></li>
        <?php foreach ($eg_logos as $eg_file => $eg_logo) : ?>
        <li><img src="<?php echo esc_url('https://healthray.com/en-ng/wp-content/uploads/sites/2/' . $eg_file . '.webp'); ?>" alt="<?php echo $eg_copy ? '' : esc_attr($eg_logo[0]); ?>" width="<?php echo (int) $eg_logo[1]; ?>" height="<?php echo (int) $eg_logo[2]; ?>" loading="lazy" decoding="async"></li>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div></div>
  </div></section>

  <section class="x2a"><div class="wrap">
      <div class="x2hd"><h2>Universal Health Insurance is&nbsp;coming. <span>Are your patient files ready?</span></h2><p class="lead">To join, a private hospital needs GAHAR approval first. GAHAR checks how you keep your patient files.</p></div>
      <div class="x2pic"><div class="a2w" role="img" aria-label="The Healthray activity log. Each line shows who did it, for which patient, in which part of the software, and the date and time.">
        <div class="a2b">Activity Log</div>
        <div class="a2f"><span class="g">Search Patient</span><span class="a2o"><small>Select Date Range</small>17/12/2026 – 23/12/2026</span><em>Reset</em></div>
        <table><thead><tr><th>Done by</th><th>Patient</th><th class="a2o">Module</th><th>Date</th></tr></thead><tbody>
        <?php foreach ($eg_activity as $eg_row) : ?>
          <tr><td><?php echo esc_html($eg_row[0]); ?></td><td><?php echo esc_html($eg_row[1]); ?></td><td class="a2o"><?php echo esc_html($eg_row[2]); ?></td><td><?php echo esc_html($eg_row[3]); ?></td></tr>
        <?php endforeach; ?>
        </tbody></table>
      </div></div>
      <div class="x2pt"><p>Every patient file in one place, easy to find.</p><p>You can see who changed a file, and when.</p><p>When someone asks for a bill, a claim or a report, you find it fast.</p><p class="x2nt">We can’t give you GAHAR approval. We help you keep your files ready for it.</p></div>
  </div></section>

  <section class="b3s"><div class="wrap">
      <div class="b3" role="img" aria-label="Two printed Healthray bills for the same patient: the first visit is 400 Egyptian pounds, the follow-up one week later is 200">
        <?php foreach ($eg_bills as $eg_bill) : ?>
        <div class="b3p <?php echo esc_attr($eg_bill[0]); ?>">
          <div class="hd"><div><b>Your hospital name</b><span>Your address and phone number</span></div><div class="dr"><b>Dr. Amr Saleh</b></div></div>
          <div class="ti">OPD BILL</div>
          <div class="dt"><p><b>PATIENT NAME:</b> MONA IBRAHIM</p><p><b>BILL NO:</b> <?php echo esc_html($eg_bill[1]); ?></p><p><b>AGE/GENDER:</b> 34Y / F</p><p><b>BILL DATE:</b> <?php echo esc_html($eg_bill[2]); ?></p></div>
          <table><thead><tr><th>NO.</th><th>PARTICULARS</th><th>UNIT</th><th>RATE</th><th>AMOUNT</th></tr></thead><tbody><tr><td>1</td><td><?php echo esc_html($eg_bill[3]); ?></td><td>1.00</td><td><?php echo esc_html($eg_bill[4]); ?></td><td><?php echo esc_html($eg_bill[4]); ?></td></tr><tr class="tt"><td colspan="2">TOTAL (EGP)</td><td class="h"></td><td class="h"></td><td><?php echo esc_html($eg_bill[4]); ?></td></tr></tbody></table>
          <p class="pd"><b>PAID AMOUNT (EGP)</b><b><?php echo esc_html($eg_bill[4]); ?></b></p>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="b3t"><h2>One price for a visit, another for a follow-up</h2><p class="ld">Set your prices in pounds. Healthray puts the right price on the bill.</p>
      <p>Change a price once, and new bills use the new price.</p>
      <p>The patient gets a printed receipt each time.</p>
      <p>At the end of the day, see how much came in cash and how much by card.</p></div>
  </div></section>

  <section class="b4s"><div class="wrap">
      <div class="b4t"><div><h2>See which insurance companies <span>have not paid you</span></h2><p class="b4l">Some take 4 months to pay. See each claim, and how many days you have waited.</p></div>
      <div><ul><li>Save the insurance approval before you treat the patient.</li><li>Save each company’s prices once, so the bill is right.</li><li>Each claim shows: paid, not paid yet, or sent back.</li><li>If a claim is sent back, you see why. Fix it and send it again.</li></ul><a class="x4x hr-cta-btn" href="#a-form">See your claims on a free demo →</a></div></div>
      <div class="b4w" role="img" aria-label="The Healthray bill list for one insurance company, in Egyptian pounds. Each bill shows its date, the total, what is still due and what is paid. EGP 53,500 is still due.">
        <div class="b4tab"><b>Bill Receipt</b><span>Claim Management</span></div>
        <div class="b4f"><span><small>Payer</small>Insurance B</span><span class="b4o"><small>Start Date</small>01/09/2026</span><span class="b4o"><small>End Date</small>23/12/2026</span><span class="b4o"><small>Bills Type</small>IPD</span><em>Show</em></div>
        <table><thead><tr><th class="b4o">No.</th><th>Name</th><th class="b4o">Bill No.</th><th>Bill Date</th><th class="r b4o">Total Amount (EGP)</th><th class="r">Due Amount<i class="b4o"> (EGP)</i></th><th class="r b4o">Paid Amount (EGP)</th></tr></thead><tbody>
        <?php foreach ($eg_claims as $eg_i => $eg_c) : ?>
          <tr><td class="b4o"><?php echo (int) $eg_i + 1; ?></td><td><?php echo esc_html($eg_c[0]); ?></td><td class="b4o"><?php echo esc_html($eg_c[1]); ?></td><td><?php echo esc_html($eg_c[2]); ?></td><td class="r b4o"><?php echo esc_html($eg_c[3]); ?></td><td class="r"><?php echo esc_html($eg_c[4]); ?></td><td class="r b4o"><?php echo esc_html($eg_c[5]); ?></td></tr>
        <?php endforeach; ?>
        </tbody></table>
        <div class="b4e"><span>Total Amount: <b>EGP 85,850.00</b></span><span>Total Due Amount: <b class="d">EGP 53,500.00</b></span></div>
      </div>
  </div></section>

  <section class="y5c"><div class="wrap">
      <div class="y5t"><h2>Sell old and new medicine boxes at the right price</h2><p class="y5l">The old box has the old price. The new box has the new price. Healthray puts the right price on the bill for each box.</p><ul><li>See how many old boxes and new boxes you have.</li><li>You see which box expires first, so you use it first.</li><li>Before you order, you see what you paid last time.</li></ul></div>
      <picture><source media="(max-width:900px)" srcset="<?php echo esc_url($eg_img . 'stock-list-eg-phone.webp'); ?>" width="1040" height="900"><img src="<?php echo esc_url($eg_img . 'stock-list-eg.webp'); ?>" width="1800" height="1000" loading="lazy" decoding="async" alt="The Healthray stock list in Egyptian pounds. Amoxicillin 1 g is listed two times: 14 old boxes at EGP 38 and 50 new boxes at EGP 52, each with its expiry date"></picture>
  </div></section>

  <section class="w6a"><div class="wrap">
      <div class="w6m"><svg viewBox="0 0 1086 962" aria-hidden="true"><path class="land" d="M26.8 962.0L26.8 238.0L14.3 212.0L0.0 157.0L19.6 122.0L23.2 96.0L13.4 72.0L12.5 50.0L28.6 27.0L41.1 5.0L75.9 9.0L116.0 1.0L156.2 8.0L200.8 17.0L226.7 25.0L249.9 41.0L282.1 38.0L303.5 53.0L334.7 57.0L379.3 79.0L419.5 69.0L450.8 52.0L465.9 39.0L479.3 30.0L490.9 35.0L506.1 15.0L531.1 20.0L562.3 2.0L598.0 14.0L638.2 9.0L656.1 29.0L678.4 35.0L709.6 57.0L749.8 48.0L781.0 50.0L812.3 47.0L849.7 30.0L865.8 77.0L879.2 122.0L910.4 213.0L889.9 262.0L876.5 312.0L869.4 352.0L856.9 376.0L852.4 389.0L834.6 379.0L794.4 338.0L772.1 300.0L756.9 272.0L739.1 252.0L714.1 202.0L700.7 167.0L682.8 202.0L710.5 251.0L727.5 292.0L749.8 326.0L776.5 367.0L789.9 397.0L815.8 436.0L826.5 489.0L855.1 552.0L880.1 602.0L910.4 655.0L937.2 712.0L962.2 766.0L990.8 772.0L969.3 792.0L965.8 822.0L974.7 854.0L1004.2 887.0L1039.9 907.0L1066.6 937.0L1086.3 962.0Z"/><g class="nile"><path d="M598.0 962.0C601.8 956.2 611.4 937.8 620.3 927.0C629.3 916.2 639.7 907.8 651.6 897.0C663.5 886.2 679.1 875.3 691.8 862.0C704.4 848.7 721.1 834.5 727.5 817.0C733.9 799.5 728.9 774.5 730.1 757.0C731.3 739.5 734.9 727.5 734.6 712.0C734.3 696.5 734.0 677.3 728.4 664.0C722.7 650.7 703.7 644.3 700.7 632.0C697.7 619.7 707.4 603.3 710.5 590.0C713.6 576.7 721.8 558.7 719.4 552.0C717.0 545.3 704.0 548.0 696.2 550.0C688.5 552.0 681.2 565.3 673.0 564.0C664.8 562.7 655.2 551.7 647.1 542.0C639.1 532.3 632.2 516.8 624.8 506.0C617.4 495.2 610.2 487.3 602.5 477.0C594.8 466.7 586.6 456.5 578.4 444.0C570.2 431.5 559.7 417.3 553.4 402.0C547.2 386.7 542.4 368.7 540.9 352.0C539.4 335.3 539.7 318.2 544.5 302.0C549.2 285.8 563.2 271.7 569.5 255.0C575.7 238.3 579.7 219.2 582.0 202.0C584.2 184.8 582.7 160.3 582.9 152.0"/><path d="M582.9 152.0C578.2 146.2 562.3 129.5 555.2 117.0C548.0 104.5 544.8 88.7 540.0 77.0C535.3 65.3 532.3 57.2 526.6 47.0C521.0 36.8 509.5 21.2 506.1 16.0"/><path d="M582.9 152.0C583.2 144.5 582.9 121.2 584.6 107.0C586.4 92.8 588.4 77.8 593.6 67.0C598.8 56.2 608.7 51.2 615.9 42.0C623.0 32.8 633.0 17.0 636.4 12.0"/></g></svg><div class="w6in"><h2>Keep your patient&nbsp;files inside your hospital</h2><p class="w6l">Healthray can run on a computer server in your hospital, so the files stay with you.</p></div></div>
      <div class="w6s"><p>Each worker has their own password and sees only what you allow.</p><p>Our team opens your patient files only to help you, and we write it down every time.</p><p>If you leave Healthray, you get all your patient files back within 30 days.</p></div>
  </div></section>

  <section class="v7c"><div class="wrap">
      <div class="v7d"><div class="sw"><svg viewBox="0 0 440 130" aria-hidden="true"><path d="M70 130L220 12L370 130"/><circle cx="220" cy="12" r="9"/></svg><div class="bd"><span lang="ar" dir="rtl">مفتوح</span><b>OPEN</b></div></div></div>
      <div class="v7t"><h2>Start using Healthray without closing your hospital</h2><p class="v7l">Keep using your paper or old program until your staff are ready.</p><p>Send us your patient list in Excel, and we put it in for you.</p><p>We train your staff online, each on their own work.</p><p>After you start, you can call us day or night.</p><a class="v7x hr-cta-btn" href="#a-form">Ask how you would start on a free <span>demo →</span></a></div>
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
      <div><h2>Questions hospital owners in Egypt ask</h2><a class="u9-x hr-cta-btn" href="#a-form">Ask us your question on a free demo →</a></div>
      <div class="ls9">
        <?php
        hr_faq_list(array(
          array('q' => 'How much does it cost?', 'a' => 'It depends on how big you are and which departments you need. A small clinic pays less than a big hospital. After the demo, we send you the price in writing, so you can check it before you decide.'),
          array('q' => 'Is it for a clinic or a full hospital?', 'a' => 'Both. A clinic can use it for bookings, patient files and bills. A hospital can also use it for beds, operations, the lab, the pharmacy and insurance claims.'),
          array('q' => 'Can we bill in Egyptian pounds?', 'a' => 'Yes. You set your own prices in pounds, with one price for a visit and another for a follow-up. The right price goes on the bill, and the patient gets a printed receipt.'),
          array('q' => 'Will it help us get ready for Universal Health Insurance?', 'a' => 'It helps with your patient files. Each patient’s visits, tests and medicines are in one file, and every change is saved with the name of the person who made it. GAHAR also checks your building and staff, and we can’t do that part for you.'),
          array('q' => 'Does it send receipts to the Tax Authority?', 'a' => 'Not today. Healthray prints a receipt for the patient, but it does not send it to the Tax Authority. You keep sending receipts the way you do now.'),
          array('q' => 'What if the internet stops?', 'a' => 'Connect your computer to the internet on your mobile phone and keep working. The patient files you already saved are not lost. If your internet stops often, tell us on the demo, and we will talk about a server inside your hospital.'),
          array('q' => 'Does it work in Arabic?', 'a' => 'Not the screens. They are in English today. If you need Arabic on the papers you give patients, tell us before the demo and we will show you what is possible.'),
          array('q' => 'My staff are not good with computers. Will they manage?', 'a' => 'Yes. We train them online, and each person learns only their own work. After you start, they can call us day or night.'),
        ), 'eg-faq');
        ?>
      </div>
  </div></section>

  <section class="u10"><div class="wrap">
      <h2>See how Healthray works for your hospital</h2>
      <p>Tell us your visit price and your insurance companies. We show you how it works in a free demo.</p>
      <a class="btn u10-b hr-cta-btn" href="#a-form">Book a free demo</a>
  </div></section>
  </main>

  <?php get_template_part('templates/ppc/footer'); ?>

</div>
