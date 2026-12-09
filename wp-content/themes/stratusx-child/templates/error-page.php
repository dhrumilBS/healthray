<?php
/**
 * Error page (404 and 410): one design, in the look of the new header/footer (Mulish, navy #1b3c74,
 * blue #0f68ea, pill buttons). Printed by 404.php and 410.php with
 * get_template_part('templates/error-page', null, array('code' => ..., 'title' => ..., 'text' => ..., 'eyebrow' => ...)).
 * "Book a free demo" opens the NEW LEAD FORM popup, the same way as the header button.
 *
 * @package stratusx-child
 */

$hr_err = wp_parse_args($args ?? array(), array(
	'code'    => '404',
	'eyebrow' => 'Page not found',
	'title'   => 'We couldn\'t find that page',
	'text'    => 'The link may be old, or the page may have moved. Go back to the home page, or book a free demo with our team.',
));

?>
<style>
	.hr-err { --ink: var(--hr-hero-bg); --navy: var(--hr-primary-color); --blue: var(--hr-blue); --blue-dk: #0a52bd; --slate: var(--hr-ink-soft); --line: #e3e8f0; --tint: var(--brand-tint);
		display: block; padding: 72px 0 96px; background: var(--hr-hero-gradient); font-family: var(--hr-font); color: var(--slate); text-align: center; }
	.hr-err *, .hr-err *::before, .hr-err *::after { box-sizing: border-box; }
	.hr-err .wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }
	.hr-err-eyebrow { display: inline-flex; align-items: center; gap: 10px; margin: 0 0 14px; color: var(--blue); font-size: 14px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
	.hr-err-eyebrow::before { content: ""; width: 22px; height: 2px; background: currentColor; }
	.hr-err-code { margin: 0; font-size: clamp(96px, 16vw, 168px); font-weight: 900; line-height: .9; letter-spacing: -.04em; color: var(--navy); background: linear-gradient(180deg, var(--navy) 30%, var(--blue)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
	.hr-err h1 { max-width: 760px; margin: 18px auto 0; font-family: inherit; font-size: clamp(30px, 4vw, 44px); font-weight: 800; line-height: 1.15; letter-spacing: -.01em; text-transform: none; color: var(--ink); }
	.hr-err-text { max-width: 600px; margin: 16px auto 0; font-size: 18px; line-height: 1.6; color: var(--slate); }
	.hr-err-btns { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 32px; }
	.hr-err-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 50px; padding: 0 28px; border: 2px solid var(--blue); border-radius: var(--hr-radius-pill); background: var(--blue); color: #fff; font-size: 16px; font-weight: 700; line-height: 1; text-decoration: none; box-shadow: 0 8px 20px rgba(15, 104, 234, .26); transition: background .15s, border-color .15s, color .15s; }
	.hr-err-btn:hover, .hr-err-btn:focus { background: var(--blue-dk); border-color: var(--blue-dk); color: #fff; }
	.hr-err-btn.is-ghost { background: #fff; color: var(--blue); box-shadow: none; }
	.hr-err-btn.is-ghost:hover, .hr-err-btn.is-ghost:focus { background: var(--tint); color: var(--blue-dk); }
	.hr-err-btn svg { width: 18px; height: 18px; flex: none; }
	.hr-err-help { margin: 40px 0 0; font-size: 15.5px; text-align: center; }
	.hr-err-help a { color: var(--blue); font-weight: 700; }
	@media (max-width: 560px) {
		.hr-err { padding: 48px 0 64px; }
		.hr-err-text { font-size: 16.5px; }
		.hr-err-btns { flex-direction: column; }
		.hr-err-btn { width: 100%; }
	}
</style>

<main class="hr-err" id="main-content">
	<div class="wrap">
		<p class="hr-err-eyebrow"><?php echo esc_html($hr_err['eyebrow']); ?></p>
		<p class="hr-err-code" aria-hidden="true"><?php echo esc_html($hr_err['code']); ?></p>
		<h1><?php echo esc_html($hr_err['title']); ?></h1>
		<p class="hr-err-text"><?php echo esc_html($hr_err['text']); ?></p>

		<div class="hr-err-btns">
			<a class="hr-err-btn" href="<?php echo esc_url(home_url('/')); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
				Go to home page
			</a>
			<a class="hr-err-btn is-ghost hr-cta-btn" data-hr-popup="hrDemoPopup" href="<?php echo esc_url(home_url('/contact/')); ?>">Book a free demo</a>
		</div>


		<p class="hr-err-help">Followed a link from our site? <a href="<?php echo esc_url(home_url('/contact/')); ?>">Tell us</a> and we will fix it.</p>
	</div>
</main>
