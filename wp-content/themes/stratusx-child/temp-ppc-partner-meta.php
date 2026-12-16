<?php

/**
 * Template Name: PPC - Partner Meta
 * Template Post Type: page
 */
defined('ABSPATH') || exit;


$hr_show_testimonials = true;

$hr_partner_asset_base = 'https://healthray.com/wp-content/uploads/2026/11/';
$hr_img = function ($file) use ($hr_partner_asset_base) {
  return esc_url($hr_partner_asset_base . $file);
};

$hr_existing_media = static function ($names) {
  global $wpdb;
  $names = (array) $names;
  foreach ($names as $name) {
    $key = 'hr_partner_existing_' . md5(strtolower($name));
    $id = get_transient($key);
    if ($id === false) {
      $id = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p
         LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_wp_attachment_image_alt'
         WHERE p.post_type = 'attachment' AND p.post_mime_type LIKE 'image/%%'
           AND (LOWER(p.post_title) = LOWER(%s) OR LOWER(m.meta_value) = LOWER(%s))
         ORDER BY CASE WHEN LOWER(m.meta_value) = LOWER(%s) THEN 0 ELSE 1 END, p.ID DESC LIMIT 1",
        $name,
        $name,
        $name
      ));
      set_transient($key, $id ?: 0, DAY_IN_SECONDS);
    }
    if ($id) {
      $url = wp_get_attachment_url((int) $id);
      if ($url) return esc_url($url);
    }
  }
  return '';
};

$hr_partner_cf7 = '';
if (shortcode_exists('contact-form-7')) {
  if (function_exists('wpcf7_enqueue_scripts')) {
    wpcf7_enqueue_scripts();
  }
  $hr_partner_cf7 = do_shortcode('[contact-form-7 id="35724dc" title="Partner - PPC"]');
}

?>

  <?php get_template_part('templates/ppc/header', null, array('cta' => 'Apply now', 'href' => '#start', 'class' => 'js-start', 'attrs' => array('data-cta' => 'header_apply'), 'label' => 'Partner Program')); ?>

  <main>
    <section class="hero">
      <div class="wrap hero-grid">
        <div>
          <span class="pill" id="hero-eyebrow"><i></i>Healthray Partner Program</span>
          <h1 id="hero-title">Already work with hospitals? <span class="acc">Earn up to 40% commission, every year.</span></h1>
          <p class="sub" id="hero-sub">Introduce hospitals and clinics to Healthray. We do the demo, setup and support. You earn up to 40% of what they pay us, every year they continue.</p>
          <div class="earnchips">
            <span>Example: a ₹3 lakh hospital deal = up to <b>₹1,20,000</b> for you, every year</span>
            <span class="alt">Bigger hospital = bigger commission</span>
          </div>
          <ul class="nos">
            <li><i aria-hidden="true">✓</i>Free to join</li>
            <li><i aria-hidden="true">✓</i>No technical knowledge needed</li>
            <li><i aria-hidden="true">✓</i>Paid straight to your bank</li>
          </ul>
          <div class="trust">
            <div class="faces" aria-hidden="true">
              <img src="https://healthray.com/wp-content/uploads/2024/04/Dr.-Ketan-Rupala.webp" alt="" width="40" height="40" loading="lazy">
              <img src="https://healthray.com/wp-content/uploads/2024/04/Dr.-Vimal-Dhaduk.webp" alt="" width="40" height="40" loading="lazy">
              <img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt="" width="40" height="40" loading="lazy">
              <img src="https://healthray.com/wp-content/uploads/2024/04/Dr.-Dipak-Viradia-150x150.webp" alt="" width="40" height="40" loading="lazy">
              <img src="https://healthray.com/wp-content/uploads/2025/10/Dr.-Arpit-gajjar-150x150.webp" alt="" width="40" height="40" loading="lazy">
            </div>
            <p><b>2,500+ hospitals and clinics</b> use Healthray<br><span class="stars">★★★★★</span> <b>4.8</b> on Google · Approved by NHA</p>
          </div>
        </div>

        <div class="form-card" id="start">
          <h2 id="form-title">Apply in 1 minute</h2>
          <p class="hint" id="form-hint">Free to join. Our partner team will call you within 1 working day.</p>
          <div id="hr-partner-form-home">
            <div id="hr-partner-cf7">
              <?php if ($hr_partner_cf7) : ?>
                <?php echo $hr_partner_cf7;
                ?>
              <?php else : ?>
                <p role="alert">Please activate Contact Form 7 to display the Partner - PPC form.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="logos" aria-label="Hospitals using Healthray">
      <div class="wrap">
        <p>2,500+ hospitals and clinics use Healthray</p>
      </div>
      <div class="logo-marquee">
        <div class="logo-track">
          <?php
          $hr_logos = array(
            'Universal Multispeciality Hospital' => 'Universal Multispeciality Hospital',
            'Sri Manakula Vinayagar Hospital'   => 'Sri Manakula Vinayagar Hospital',
            'Shushrusha Hospital'                => 'Shushrusha Hospital',
            'Tanvir Hospital'                    => 'Tanvir Hospital',
            'Gastron Super Speciality Hospital' => 'Gastron Super Speciality Hospital',
            'GM Hospital'                        => 'GM Hospital',
            'Oriental Lily Hospital'             => 'Oriental Lily Hospital',
            'Lilavati Hospital'                  => 'Lilavati Hospital',
            'Shraddha Arogya Mandir'            => 'Shraddha Arogya Mandir',
            'Aatmaj Healthcare'                  => 'Aatmaj Healthcare',
          );
          for ($hr_set = 0; $hr_set < 2; $hr_set++) : ?>
            <div class="logo-set" <?php echo $hr_set ? ' aria-hidden="true"' : ''; ?>>
              <?php foreach ($hr_logos as $hr_name => $hr_label) :
                $logo_url = $hr_existing_media([$hr_name . ' logo', $hr_name, str_replace(' Hospital', '', $hr_name) . ' logo']);
                if ($logo_url) : ?>
                  <img src="<?php echo $logo_url; ?>" alt="<?php echo $hr_set ? '' : esc_attr($hr_label); ?>" height="46" loading="eager" decoding="async">
              <?php endif;
              endforeach; ?>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    </section>

    <section class="center">
      <div class="wrap">
        <h2 class="h2">How it works</h2>
        <p class="lead">You don’t need to know software. You only need to know the hospital.</p>
        <div class="grid3">
          <div class="card step"><span class="no" aria-hidden="true">1</span><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M19 8v6M22 11h-6" />
              </svg></span>
            <h3>You introduce</h3>
            <p>Tell us about a hospital or clinic you know. It’s saved in your name.</p>
          </div>
          <div class="card step"><span class="no" aria-hidden="true">2</span><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="3" width="20" height="14" rx="2" />
                <path d="M8 21h8M12 17v4" />
              </svg></span>
            <h3>We do the work</h3>
            <p>Our team gives the demo, does the setup, trains the staff and gives support.</p>
          </div>
          <div class="card step"><span class="no" aria-hidden="true">3</span><span class="ic"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 3h12M6 8h12M6 13l8.5 8M6 13h3c6.7 0 6.7-10 0-10" />
              </svg></span>
            <h3>You earn every year</h3>
            <p>When the hospital pays, you get your commission. Again every year they use Healthray.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="tint center">
      <div class="wrap">
        <span class="eyebrow">Why now</span>
        <h2 class="h2" style="margin-top:10px">Hospitals near you <span class="acc">need this software now</span></h2>
        <p class="lead">You won’t be selling something nobody wants. Here’s why owners are saying yes.</p>
        <div class="grid3">
          <div class="card"><span class="big">ABDM</span>
            <h3>The government wants every hospital digital</h3>
            <p>Under Ayushman Bharat Digital Mission, hospitals are moving patient records online and linking ABHA IDs. They need approved software for it.</p>
          </div>
          <div class="card"><span class="big">17,000</span>
            <h3>Very few private hospitals are on it yet</h3>
            <p>Out of 1.3 lakh facilities with ABDM software in 2024, only about 17,000 were private. The rest are still on paper or old software.</p>
          </div>
          <div class="card"><span class="big">₹20</span>
            <h3>Hospitals even get paid to use it</h3>
            <p>Under the government’s DHIS scheme, hospitals with 10+ beds can get ₹20 for each eligible digital record. Healthray is approved by NHA.</p>
          </div>
        </div>
        <p class="src">Sources: Ministry of Health (MoHFW) press release, Oct 2024 · NHA DHIS guidelines</p>
      </div>
    </section>

    <section class="center" id="earn">
      <div class="wrap">
        <span class="eyebrow">Your earnings</span>
        <h2 class="h2" style="margin-top:10px">The bigger the hospital, <span class="acc">the bigger your commission</span></h2>
        <p class="lead">Every hospital pays a different price, based on beds, modules and setup. You get up to 40% of what they pay, every year they continue.</p>
        <div class="ladder">
          <div class="card rung r1"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3" />
                <path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4" />
                <circle cx="20" cy="10" r="2" />
              </svg></span>
            <h3>Clinic</h3><small>1–3 doctors</small>
            <p class="deal">Plans from <b>₹30,000/year</b></p>
            <p class="you">up to ₹12,000 <small>/year</small></p>
          </div>
          <div class="card rung r2"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21h18" />
                <path d="M6 21V9l6-4 6 4v12" />
                <path d="M12 9v4M10 11h4" />
              </svg></span>
            <h3>Small hospital</h3><small>Up to 30 beds</small>
            <p class="deal">Example deal <b>₹1 lakh/year</b></p>
            <p class="you">up to ₹40,000 <small>/year</small></p>
          </div>
          <div class="card rung r3"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21h18" />
                <path d="M5 21V7l7-4 7 4v14" />
                <path d="M12 7v4M10 9h4" />
                <path d="M9 21v-5h6v5" />
              </svg></span>
            <h3>Mid-size hospital</h3><small>30–100 beds</small>
            <p class="deal">Example deal <b>₹3 lakh/year</b></p>
            <p class="you">up to ₹1,20,000 <small>/year</small></p>
          </div>
          <div class="card rung r4"><span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21h18" />
                <path d="M4 21V10h5v11M10 21V4h5v17M16 21v-8h4v8" />
              </svg></span>
            <h3>Big hospital or chain</h3><small>100+ beds or many branches</small>
            <p class="deal">Example deal <b>₹10 lakh/year</b></p>
            <p class="you">up to ₹4,00,000 <small>/year</small></p>
          </div>
        </div>
        <p class="ladnote">You earn up to 40% of each deal. Hospital deal sizes are examples; the real price depends on beds, modules and setup.</p>

        <div class="maxbox">
          <div class="amt"><span id="calc-top">₹2,10,000</span><small> /month</small></div>
          <p><b>What a top partner can reach by year 3.</b> Bring 5 mid-size hospitals and 20 clinics a year, and your yearly commission keeps adding up.</p>
        </div>

        <div class="calc" id="calc">
          <div class="in">
            <p class="q">Work out your own earnings</p>
            <div class="chiprow">
              <button type="button" class="chipbtn preset" data-h="1" data-c="5">Part-time: 1 hospital + 5 clinics</button>
              <button type="button" class="chipbtn preset on" data-h="3" data-c="10">Serious: 3 hospitals + 10 clinics</button>
              <button type="button" class="chipbtn preset" data-h="5" data-c="20">Top partner: 5 hospitals + 20 clinics</button>
            </div>
            <p class="lab">Size of your hospitals<small>Pick the size most of your hospitals are</small></p>
            <div class="chiprow" style="margin-top:8px">
              <button type="button" class="chipbtn size" data-deal="100000">Small (₹1 lakh deal)</button>
              <button type="button" class="chipbtn size on" data-deal="300000">Mid-size (₹3 lakh deal)</button>
              <button type="button" class="chipbtn size" data-deal="1000000">Big (₹10 lakh deal)</button>
            </div>
            <div class="sl">
              <label for="calc-hosp"><span>Hospitals you bring each year</span><output id="calc-hosp-out" for="calc-hosp">3</output></label>
              <input id="calc-hosp" type="range" min="0" max="20" step="1" value="3">
            </div>
            <div class="sl">
              <label for="calc-clin"><span>Clinics you bring each year</span><output id="calc-clin-out" for="calc-clin">10</output></label>
              <input id="calc-clin" type="range" min="0" max="50" step="1" value="10">
            </div>
          </div>
          <div class="out" aria-live="polite">
            <p class="tl">Your commission in 3 years</p>
            <p class="total" id="calc-total">₹28,80,000</p>
            <p class="mo">That’s about <b id="calc-month">₹1,20,000 a month</b> by year 3</p>
            <div class="bars">
              <div class="bar"><span>Year 1</span><span class="tr"><i id="calc-bar1" style="width:33%"></i></span><b id="calc-y1">₹4,80,000</b></div>
              <div class="bar"><span>Year 2</span><span class="tr"><i id="calc-bar2" style="width:67%"></i></span><b id="calc-y2">₹9,60,000</b></div>
              <div class="bar y3"><span>Year 3</span><span class="tr"><i style="width:100%"></i></span><b id="calc-y3">₹14,40,000</b></div>
            </div>
            <p class="note">Example at up to 40%, if every client continues each year. Clinics at ₹30,000/year. Hospital sizes use the example deals above. Your exact % is written in your agreement.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="tint center">
      <div class="wrap">
        <span class="eyebrow">What you’ll sell</span>
        <h2 class="h2" style="margin-top:10px">One company, software for <span class="acc">every hospital and clinic</span></h2>
        <p class="lead">Every client gets a price that fits their size. You earn up to 40% on whatever they buy, every year.</p>
        <div class="grid3 prods">
          <div class="card prod">
            <div class="head"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 21h18" />
                  <path d="M5 21V7l7-4 7 4v14" />
                  <path d="M10 9h4M12 7v4" />
                  <path d="M9 21v-5h6v5" />
                </svg></span>
              <div>
                <h3>Hospital software</h3>
                <p class="who">Hospitals and nursing homes</p>
              </div>
            </div>
            <ul>
              <li>OPD</li>
              <li>IPD and beds</li>
              <li>Billing</li>
              <li>Pharmacy</li>
              <li>Lab</li>
              <li>ABDM</li>
            </ul>
            <p class="price">Price by beds and modules · <b>You earn up to 40%</b></p>
          </div>
          <div class="card prod">
            <div class="head"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3" />
                  <path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4" />
                  <circle cx="20" cy="10" r="2" />
                </svg></span>
              <div>
                <h3>Clinic software</h3>
                <p class="who">Doctors and clinics</p>
              </div>
            </div>
            <ul>
              <li>Appointments</li>
              <li>Prescriptions</li>
              <li>Billing</li>
              <li>Reminders</li>
            </ul>
            <p class="price">From ₹30,000/year · <b>You earn up to 40%</b></p>
          </div>
          <div class="card prod">
            <div class="head"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                  <path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" />
                </svg></span>
              <div>
                <h3>Polyclinic software</h3>
                <p class="who">Clinics with many doctors</p>
              </div>
            </div>
            <ul>
              <li>OPD</li>
              <li>EMR</li>
              <li>Lab</li>
              <li>Pharmacy</li>
              <li>Beds</li>
            </ul>
            <p class="price">Price by doctors and modules · <b>You earn up to 40%</b></p>
          </div>
          <div class="card prod">
            <div class="head"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                  <path d="M8 9h8M8 13h5" />
                </svg></span>
              <div>
                <h3>Patient CRM</h3>
                <p class="who">Hospitals that want more patients</p>
              </div>
            </div>
            <ul>
              <li>Leads</li>
              <li>Follow-ups</li>
              <li>Calls</li>
              <li>WhatsApp and SMS</li>
            </ul>
            <p class="price">Price by team size · <b>You earn up to 40%</b></p>
          </div>
          <div class="card prod">
            <div class="head"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z" />
                  <path d="M12 11v6M9 14h6" />
                </svg></span>
              <div>
                <h3>Home care software</h3>
                <p class="who">Home nursing and ICU at home</p>
              </div>
            </div>
            <ul>
              <li>Care plans</li>
              <li>Visits</li>
              <li>Equipment</li>
              <li>Billing</li>
            </ul>
            <p class="price">Price by team size · <b>You earn up to 40%</b></p>
          </div>
          <div class="card prod">
            <div class="head"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 21h18" />
                  <path d="M4 21V10h5v11M10 21V4h5v17M16 21v-8h4v8" />
                </svg></span>
              <div>
                <h3>Hospital chains</h3>
                <p class="who">Groups with many branches</p>
              </div>
            </div>
            <ul>
              <li>All branches in one system</li>
              <li>Central reports</li>
            </ul>
            <p class="price">Every branch adds up · <b>Your biggest deals</b></p>
          </div>
        </div>
        <div class="trustrow">
          <?php foreach (
            array(
              'NHA' => ['NHA Approved', 'NHA', 'National Health Authority'],
              'ABDM' => ['ABDM', 'ABDM compliant'],
              'NABH' => ['NABH', 'NABH Certified'],
              'ISO 27001' => ['ISO 27001', 'ISO 27001 certified information security']
            ) as $badge => $match
          ) :
            $badge_url = $hr_existing_media($match);
            if ($badge_url) : ?>
              <img src="<?php echo $badge_url; ?>" alt="<?php echo esc_attr($badge); ?>" height="46" loading="lazy">
            <?php else : ?>
              <span class="rt"><?php echo esc_html($badge); ?></span>
          <?php endif;
          endforeach; ?>
          <span class="rt"><span class="stars">★</span> 4.8 Capterra</span>
          <span class="rt"><span class="stars">★</span> 4.8 SoftwareSuggest</span>
          <span class="rt"><span class="stars">★</span> 5.0 G2</span>
        </div>
      </div>
    </section>

    <section class="center">
      <div class="wrap">
        <h2 class="h2">Our 4 promises to you</h2>
        <p class="lead">We know your biggest worries. Here’s our answer to each one.</p>
        <div class="grid4">
          <div class="card"><span class="ic green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z" />
                <path d="M9 12l2 2 4-4" />
              </svg></span>
            <h3>The hospital stays yours</h3>
            <p>Once you add a hospital, it’s saved in your name. If they contact us directly, you still get your commission.</p>
          </div>
          <div class="card"><span class="ic green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2" />
                <path d="M16 3v4M8 3v4M3 11h18" />
              </svg></span>
            <h3>Paid on time</h3>
            <p>Your commission goes straight to your bank after the hospital pays. The payment date is fixed in your agreement.</p>
          </div>
          <div class="card"><span class="ic green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                <path d="M21 19a2 2 0 0 1-2 2h-1v-6h3zM3 19a2 2 0 0 0 2 2h1v-6H3z" />
              </svg></span>
            <h3>We handle support</h3>
            <p>If the hospital needs help, our support team takes the call. Your name stays safe.</p>
          </div>
          <div class="card"><span class="ic green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <path d="M14 2v6h6M8 13h8M8 17h5" />
              </svg></span>
            <h3>Everything in writing</h3>
            <p>A simple agreement with your commission, your hospitals and your payment date.</p>
          </div>
        </div>
      </div>
    </section>

    <?php if ($hr_show_testimonials) : ?>
      <section class="tint center" aria-labelledby="hr-partner-stories-title">
        <div class="wrap">
          <span class="eyebrow">Partner stories</span>
          <h2 class="h2" id="hr-partner-stories-title" style="margin-top:10px">People like you, earning <span class="acc">every year</span></h2>
          <div class="grid3 partner-stories-grid">
            <figure class="card testi-card" style="margin:0">
              <div class="partner-review-top"><span class="stars" aria-label="Five stars">★★★★★</span></div>
              <blockquote>“One hospital I introduced called Healthray directly. They sent it back to me, and I still got my full commission. That’s when I started trusting them.”</blockquote>
              <span class="res">4 hospitals live</span>
              <figcaption><img class="avatar" src="<?php echo $hr_img('karthik-r-partner-testimonial.webp'); ?>" alt="" width="48" height="48" loading="lazy" decoding="async"><span><b>Karthik R.</b><small>IT and networking firm, Coimbatore</small></span></figcaption>
            </figure>
            <figure class="card testi-card" style="margin:0">
              <div class="partner-review-top"><span class="stars" aria-label="Five stars">★★★★★</span></div>
              <blockquote>“I’m a medical rep, not a software person. I just introduced doctors I already meet every week. Healthray’s team did the demo and everything after that.”</blockquote>
              <span class="res">6 clinics live</span>
              <figcaption><img class="avatar" src="<?php echo $hr_img('venkatesh-p-partner-testimonial.webp'); ?>" alt="" width="48" height="48" loading="lazy" decoding="async"><span><b>Venkatesh P.</b><small>Medical rep, Vijayawada</small></span></figcaption>
            </figure>
            <figure class="card testi-card" style="margin:0">
              <div class="partner-review-top"><span class="stars" aria-label="Five stars">★★★★★</span></div>
              <blockquote>“With Tally, I earn once per sale. Here my clinics renew every year and the commission comes again. It’s like a second income.”</blockquote>
              <span class="res">2 hospitals and 7 clinics live</span>
              <figcaption><img class="avatar" src="<?php echo $hr_img('anil-kumar-m-partner-testimonial.webp'); ?>" alt="" width="48" height="48" loading="lazy" decoding="async"><span><b>Anil Kumar M.</b><small>Software dealer, Kochi</small></span></figcaption>
            </figure>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <section class="<?php echo $hr_show_testimonials ? '' : 'tint '; ?>center">
      <div class="wrap">
        <h2 class="h2">Who can become a partner?</h2>
        <p class="lead">Anyone who already has the trust of hospitals, clinics or doctors.</p>
        <div class="grid4">
          <div class="card"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="3" width="20" height="14" rx="2" />
                <path d="M8 21h8M12 17v4" />
              </svg></span>
            <h3>IT and computer vendors</h3>
            <p>You already look after their computers, network or CCTV.</p>
          </div>
          <div class="card"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 4h16v16H4z" />
                <path d="M8 9h8M8 13h8M8 17h5" />
              </svg></span>
            <h3>Software dealers</h3>
            <p>You already sell Tally, Marg or Busy to clinics and chemists.</p>
          </div>
          <div class="card"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 7h-4V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1z" />
                <path d="M10 7V5h4v2" />
                <path d="M12 11v5M9.5 13.5h5" />
              </svg></span>
            <h3>Medical reps</h3>
            <p>You meet doctors every day, and they trust you.</p>
          </div>
          <div class="card"><span class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 11l3 3L22 4" />
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
              </svg></span>
            <h3>Healthcare consultants</h3>
            <p>Hospitals already ask you which software to buy.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="<?php echo $hr_show_testimonials ? 'tint ' : ''; ?>center" id="faq">
      <div class="wrap">
        <h2 class="h2">Questions people ask us</h2>
        <div class="faq">
          <?php
          hr_faq_list(array(
            array('q' => 'Is this a job or MLM?', 'a' => 'Neither. It’s a business partnership. You earn only when a hospital you introduce pays for Healthray. There’s no salary, no joining fee, and no adding other people under you.'),
            array('q' => 'Do I have to pay anything to join?', 'a' => 'No. It’s free to join. You don’t pay anything to become a partner.'),
            array('q' => 'How much can I earn from one hospital?', 'a' => 'It depends on the hospital. Price is based on beds, modules and setup. Clinic plans start at ₹30,000 a year, and bigger hospitals pay much more. You get up to 40% of what they pay, every year they continue.'),
            array('q' => 'Why do you say “up to 40%”?', 'a' => '40% is the highest commission. Our partner team tells you your exact % on the first call, and it’s written in your agreement before you start.'),
            array('q' => 'I don’t know software. Can I still join?', 'a' => 'Yes. You only introduce the hospital. Our team gives the demo and does everything after that.'),
            array('q' => 'How and when will I get paid?', 'a' => 'Straight to your bank account, after the hospital pays. The payment date is fixed in your agreement. TDS is cut as per law.'),
            array('q' => 'What if the hospital contacts Healthray directly?', 'a' => 'If you added that hospital first, it’s yours. You still get your commission.'),
            array('q' => 'Can I keep doing my current business?', 'a' => 'Yes. You can do this alongside your own work.'),
            array('q' => 'Who is Healthray?', 'a' => 'Healthray Technologies Pvt. Ltd., based in Surat. Since 2019, 2,500+ hospitals and clinics have started using our software. We are approved by NHA for ABDM.'),
            array('q' => 'What happens after I apply?', 'a' => 'Our partner team calls you within 1 working day. We explain everything, answer your questions and send you the agreement. No pressure.'),
          ), 'hr-partner-faq');
          ?>
        </div>
      </div>
    </section>

    <section class="final">
      <div class="wrap">
        <div class="box">
          <h2 class="h2">Start earning from the hospitals <span class="acc">you already know</span></h2>
          <div class="btns" style="justify-content:center">
            <a class="btn btn-cta js-start" href="#start" data-cta="final_apply">Apply now, it’s free</a>
          </div>
          <p class="small">Free to join · We call you back within 1 working day · Or call +91 97148 74435</p>
        </div>
      </div>
    </section>
  </main>

  <?php get_template_part('templates/ppc/footer'); ?>

  <div class="sticky" id="sticky" aria-hidden="true">
    <a class="btn btn-cta js-start" href="#start" data-cta="sticky_apply" tabindex="-1">Apply now, it’s free</a>
  </div>

  <dialog id="hr-partner-modal" aria-labelledby="hr-partner-modal-title" aria-describedby="hr-partner-modal-hint">
    <button type="button" class="hr-partner-modal-close" aria-label="Close form">×</button>
    <h2 id="hr-partner-modal-title">Apply in 1 minute</h2>
    <p class="hint" id="hr-partner-modal-hint">Free to join. Our partner team will call you within 1 working day.</p>
    <div id="hr-partner-modal-slot"></div>
  </dialog>
