<?php
/*
Template Name: Thank you
*/
// Used by /thank-you/, /thank-you-fb/, /thank-you-linkedin/ and /thank-you-openai/ (every form redirects here).
// Standalone (hr_is_standalone_page()): the PPC header (logo, no button) and footer, no menus, so the visitor stays here.
// Styles: css/thank-you.css, printed by inc/landing-pages.php. The Google Ads conversion fires in templates/head.php.
?>
<?php get_template_part('templates/ppc/header', null, array('cta' => '')); ?>
<main>
<section class="hr-ty">
	<div class="hr-ty-wrap">
		<div class="hr-ty-hd">
			<span class="hr-ty-tick" aria-hidden="true"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
			<h1>Thank you. <span>We got your details.</span></h1>
			<p>Someone from our team will call you within one business day.</p>
		</div>

		<ol class="hr-ty-steps">
			<li>
				<span class="hr-ty-n">1</span>
				<h2>We call you</h2>
				<p>On the number you gave us, within one business day. We ask a few questions about your hospital, clinic or lab.</p>
			</li>
			<li>
				<span class="hr-ty-n">2</span>
				<h2>We show you Healthray</h2>
				<p>On a free video call, at a time that suits you, we show you the parts you need.</p>
			</li>
			<li>
				<span class="hr-ty-n">3</span>
				<h2>You decide</h2>
				<p>We send you the price in writing. You do not have to buy anything.</p>
			</li>
		</ol>

	</div>
</section>
</main>
<?php get_template_part('templates/ppc/footer'); ?>
