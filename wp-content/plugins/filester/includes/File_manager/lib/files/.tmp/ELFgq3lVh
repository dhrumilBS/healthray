<?php

/**
 * Template Name: ABDM Landing
 * Template Post Type: page
 *
 * Page:       /abdm/ (page 27377). Organic page "ABDM software for hospitals, clinics and labs".
 * Body class: landing-page abdm-landing (functions.php body_class map)
 * CSS:        css/abdm-software.css (inlined in wp_head). Every rule is scoped under .hr-abdm.
 * JS:         js/abdm.js (enqueued in functions.php for page 27377).
 * Form:       NEW LEAD FORM (Contact Form 7), same as the other pages.
 * FAQ:        healthray_abdm_faq_items() in functions.php - the same list feeds this accordion
 *             and the FAQPage schema (hr_head_faqs filter).
 * SEO:        title, description and canonical are set in Yoast.
 */

$hr_media    = 'https://healthray.com/wp-content/uploads/2026/12/';
$hr_abdm_faq = function_exists('healthray_abdm_faq_items') ? healthray_abdm_faq_items() : array();
$hr_cert     = defined('HR_ABDM_CERT_URL') ? HR_ABDM_CERT_URL : 'https://abdm.gov.in/strapicms/uploads/Healthray_Technologies_Pvt_Ltd_5522fc4084.pdf';
$hr_ext      = '<svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M8 16 16 8M9 8h7v7" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<main>
	<div class="hr-abdm">
		<div class="hr-page">

			<!-- ===== Section 1 · hero + demo form ===== -->
			<section class="s1">
				<img class="bg" src="https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-1536x865.webp" srcset="https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-768x433.webp 768w, https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-1024x577.webp 1024w, https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-1536x865.webp 1536w, https://healthray.com/wp-content/uploads/2026/10/Shraddha-Aarogya-Mandir-2048x1153.webp 2048w" sizes="(max-width: 820px) 100vw, 64vw" alt="" width="1536" height="865" fetchpriority="high" decoding="async">
				<div class="in">
					<div class="copy">
						<h1 class="eb">ABDM software for hospitals, clinics and labs</h1>
						<p class="hl1">Start ABDM with software that the government has already certified for M1, M2 and M3.</p>
						<p class="sub1">Healthray has the government's ABDM certificate. You can check it yourself before you talk to us.</p>
					</div>
					<div class="card hf" id="demo-form">
						<h2>Book a free ABDM demo</h2>
						<p>On a video call, we show ABDM working in Healthray. You do not have to buy.</p>
						<?php echo do_shortcode('[contact-form-7 id="9a13f7a" title="NEW LEAD FORM - Home Page"]'); ?>
					</div>
				</div>
				<p class="cr">Photo: Shraddha Aarogya Mandir Hospital, Vapi. This hospital uses Healthray.</p>
			</section>
			<section class="s1p">
				<div class="in">
					<div class="sheet"><img src="<?php echo esc_url($hr_media); ?>ayushman-bharat-digital-mission.webp" alt="Ayushman Bharat Digital Mission (ABDM) logo" width="2048" height="1916"></div>
					<ul class="pf">
						<li><span>ABDM certificate: M1, M2, M3 and NHCX (online insurance claims).</span><a class="lk" href="<?php echo esc_url($hr_cert); ?>" target="_blank" rel="noopener" title="Official ABDM certificate for Healthray (PDF on abdm.gov.in)">See the certificate <?php echo $hr_ext; ?></a></li>
						<li><span>On the government's ABDM partner list since 31 August 2023.</span><a class="lk" href="<?php echo esc_url(defined('HR_ABDM_PARTNERS_URL') ? HR_ABDM_PARTNERS_URL : 'https://abdm.gov.in/our-partners'); ?>" target="_blank" rel="noopener">Check on abdm.gov.in <?php echo $hr_ext; ?></a></li>
						<li><span>NABH Digital Health certificate, Advanced level. Valid till 16&nbsp;June&nbsp;2028.</span><a class="lk" href="https://nabh.co/software/healthray/" target="_blank" rel="noopener">Check on nabh.co <?php echo $hr_ext; ?></a></li>
					</ul>
				</div>
			</section>

			<!-- ===== Section 2 · is ABDM mandatory for you ===== -->
			<section class="sec tint rule" id="mandatory">
				<div class="in">
					<div class="head">
						<h2 class="h2">Is ABDM mandatory for you? <em>Pick where you work.</em></h2>
						<p class="lead">There is no one rule for all. It depends on where you work.</p>
					</div>
					<div class="rpick" style="--dur:8s">
						<button type="button" class="tab" id="s2-t1" aria-controls="s2-p1" aria-expanded="true">Medical college with its own hospital</button>
						<div class="pan" id="s2-p1" role="region" aria-labelledby="s2-t1">
							<p class="ans">Yes, from now.</p>
							<p class="txt">On 17 July 2026 the National Medical Commission (NMC) told every medical college, government and private, to link its hospital's software with ABDM right away. NMC has said it may take action against a college that does not.</p><a class="lk" href="https://healthray.com/medical-college-software/">See Healthray for medical colleges</a>
						</div>
						<button type="button" class="tab" id="s2-t2" aria-controls="s2-p2" aria-expanded="false">Hospital with NABH, or getting ready for NABH</button>
						<div class="pan" id="s2-p2" role="region" aria-labelledby="s2-t2">
							<p class="ans">Not a must today.</p>
							<p class="txt">We did not find a NABH rule that says a hospital must be on ABDM. But NABH now also gives a Digital Health certificate to hospitals, and NABH says this certificate is in line with ABDM. If you plan to apply for it, start ABDM first.</p>
						</div>
						<button type="button" class="tab" id="s2-t3" aria-controls="s2-p3" aria-expanded="false">Hospital that treats Ayushman (PM&#8209;JAY) patients</button>
						<div class="pan" id="s2-p3" role="region" aria-labelledby="s2-t3">
							<p class="ans">Your state decides.</p>
							<p class="txt">We did not find one date for all of India. Your State Health Agency (SHA) sets its own date. Odisha, for example, gave its Ayushman hospitals till 31&nbsp;August&nbsp;2026 to connect their software with ABDM. Ask your SHA what it wants, and by when.</p>
						</div>
						<button type="button" class="tab" id="s2-t4" aria-controls="s2-p4" aria-expanded="false">Clinic, lab or scan centre</button>
						<div class="pan" id="s2-p4" role="region" aria-labelledby="s2-t4">
							<p class="ans">No national rule.</p>
							<p class="txt">No rule for all of India says a clinic or a lab must do ABDM. A few states ask every clinic and lab to do HFR registration. Most clinics start for a simpler reason: patients now come with an ABHA number. The government also gives an incentive for each patient record you share through ABDM (DHIS).</p>
						</div>
						<button type="button" class="hold" hidden aria-pressed="false">Pause</button>
					</div>
					<p class="end"><span>Not sure which rule is for you? Tell us where you work. We will tell you on the demo call.</span> <a class="lk todemo" href="#demo-form">Book a free ABDM demo</a></p>
				</div>
			</section>

			<!-- ===== Section 3 · three things change in one patient visit ===== -->
			<section class="sec visit" id="visit">
				<div class="in">
					<div class="head">
						<h2 class="h2">With ABDM, <em>three things change</em> in one patient visit.</h2>
						<p class="lead">The government calls them M1, M2 and M3.</p>
					</div>
					<div class="bento">
						<div class="tile big">
							<div>
								<p class="pl">At the reception desk <b>M1</b></p>
								<p class="say">Your staff create the patient's ABHA number, or find the one the patient already has.</p>
								<p class="also">Or the patient scans your hospital's QR code with the ABHA app (Scan &amp; Share).</p>
							</div><img class="shot pd" src="<?php echo esc_url($hr_media); ?>s3-abha-box.webp" width="520" height="444" alt="Healthray screen: Add Patient via ABHA, with three ways: Aadhaar, Mobile and ABHA ID" loading="lazy" decoding="async"><img class="shot pm" src="<?php echo esc_url($hr_media); ?>s3-abha-box-phone.webp" width="340" height="348" alt="Healthray screen: Add Patient via ABHA, with three ways: Aadhaar, Mobile and ABHA ID" loading="lazy" decoding="async">
						</div>
						<div class="tile">
							<p class="pl">After the visit <b>M2</b></p>
							<p class="say">The prescription and reports go to the patient's ABHA app.</p>
						</div>
						<div class="tile">
							<p class="pl">In the doctor's room <b>M3</b></p>
							<p class="say">The doctor sees old reports from other hospitals, after the patient says yes.</p>
						</div>
					</div>
					<p class="end"><span>Your staff do all this in Healthray. No other software, no second login.</span></p>
				</div>
			</section>

			<!-- ===== Section 4 · your part, Healthray's part ===== -->
			<section class="sec tint share" id="your-part">
				<div class="in">
					<div class="head">
						<h2 class="h2">You register your hospital and doctors. <em>Healthray adds ABDM to your software and trains your staff.</em></h2>
					</div>
					<div class="pair">
						<div class="mine">
							<p class="whose">What you do</p>
							<ul class="duty">
								<li>Do HFR registration for your hospital. HFR is the government's list of hospitals and clinics.</li>
								<li>Each doctor does HPR registration. HPR is the government's list of doctors. The doctor needs Aadhaar and the medical council registration number.</li>
								<li>Both are on one government site. <a class="lk" href="https://nhpr.abdm.gov.in/" target="_blank" rel="noopener">nhpr.abdm.gov.in <?php echo $hr_ext; ?></a></li>
							</ul>
						</div>
						<div class="ours">
							<p class="whose">What Healthray does</p>
							<ul class="duty">
								<li>Our team sits with you while you fill both forms.</li>
								<li>We add your HFR ID and each doctor's HPR ID into Healthray.</li>
								<li>We train your reception staff and your doctors.</li>
							</ul>
							<figure><img class="snap" src="https://healthray.com/wp-content/uploads/2025/12/Budha-Baba-Multispecialty-Hospital-1.webp" width="1220" height="610" alt="Staff of Budha Baba Multispeciality Hospital, Cuttack, at the hospital entrance" loading="lazy" decoding="async">
								<figcaption class="pc">Photo: Budha Baba Multispeciality Hospital, Cuttack. This hospital uses Healthray.</figcaption>
							</figure>
						</div>
					</div>
				</div>
			</section>

			<!-- ===== Section 5 · what you pay, what the government pays you ===== -->
			<section class="sec money" id="cost">
				<div class="in">
					<div class="head">
						<h2 class="h2">What you pay for ABDM, and <em>what the government pays you.</em></h2>
					</div>
					<div class="cost">
						<p class="whose">What you pay</p>
						<ul class="duty">
							<li>ABDM is included in your Healthray price. No extra charge for each ABHA number or each record you share.</li>
							<li>Healthray's price depends on the size of your hospital. You get it after the demo.</li>
							<li>No training fee.</li>
						</ul>
					</div>
					<div class="govt">
						<p class="whose">What the government pays you (DHIS)</p>
						<p class="eg">The government's own example: one clinic, one month.</p>
						<ul class="sum">
							<li><span>70 discharge summaries ×&nbsp;₹10</span> <i>=</i> <b>₹700</b></li>
							<li><span>80 prescriptions ×&nbsp;₹5</span> <i>=</i> <b>₹400</b></li>
							<li class="less"><span>No money for the first 100 records of the month</span> <i>=</i> <b>− ₹600</b></li>
							<li class="tot"><span>The clinic gets</span> <b>₹500</b></li>
						</ul>
						<p class="till"><span>These rates are for April to September 2026.</span> <a class="lk" href="https://healthray.com/dhis/">See the full DHIS rules</a></p>
					</div>
				</div>
			</section>

			<!-- ===== Section 7 · questions (section 6 is held until the team sends names) ===== -->
			<?php if ($hr_abdm_faq) : ?>
				<section class="sec tint ask" id="questions">
					<div class="in">
						<div class="head">
							<h2 class="h2">Questions hospitals ask <em>before they start ABDM.</em></h2>
						</div>
						<div class="hr-fq-list">
							<?php foreach ($hr_abdm_faq as $i => $hr_q) :
								$hr_lead = isset($hr_q['lead']) ? $hr_q['lead'] : '';
								$hr_rest = ('' !== $hr_lead && 0 === strpos($hr_q['a'], $hr_lead)) ? ltrim(substr($hr_q['a'], strlen($hr_lead))) : $hr_q['a'];
							?>
								<details name="abdm-faq" <?php echo 0 === $i ? ' open' : ''; ?>>
									<summary><?php echo esc_html($hr_q['q']); ?></summary>
									<div class="hr-fq-a">
										<p><?php if ('' !== $hr_lead && $hr_rest !== $hr_q['a']) : ?><b><?php echo esc_html($hr_lead); ?></b> <?php endif; ?><?php echo esc_html($hr_rest); ?></p>
									</div>
								</details>
							<?php endforeach; ?>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<!-- ===== Section 8 · last call ===== -->
			<section class="sec last" id="book-demo">
				<div class="in">
					<div class="blk">
						<h2 class="h2">Watch <em>one patient visit with ABDM</em> on a video call.</h2>
						<p class="lead">In 30 minutes, with a demo patient, we create an ABHA number, send a prescription to the ABHA app and open an old report from another hospital. All in Healthray.</p>
						<div class="go"><a class="btn todemo" href="#demo-form">Book a free ABDM demo</a>
							<p class="aft">We call you on your mobile to fix the time.</p>
						</div>
					</div>
				</div>
			</section>
		</div>

	</div><!-- /.hr-abdm -->
</main>