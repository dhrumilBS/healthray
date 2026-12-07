<?php

/**
 * Country subsite header: Healthray logo, Contact link and a Book A Demo button that opens the lead popup.
 *
 * Printed by templates/header-top-navbar.php on every subsite (lib/header.php retires the subsites' Elementor
 * headers). Same bar styles as the main site header (css/header.css, .hr-nav--subsite block); there are no
 * dropdowns, so the links stay in the bar on phones too.
 * The popup (#myPopup, templates/lead-popup.php) is printed in the footer with each subsite's own form;
 * js/script.js opens it from any .hr-cta-btn.
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

$hr_contact = hr_subsite_contact_url();
?>
<a class="hr-skip-link" href="#hr-content">Skip to content</a>
<header class="hr-nav hr-nav--subsite" id="hr-header"><div class="hrn-shell"><div class="hrn-bar">
	<a class="hrn-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Healthray home"><?php echo hr_header_logo_img(true); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper ?></a>
	<nav class="hrn-navwrap" aria-label="Main">
		<ul class="hrn-right">
			<li><a class="hrn-tl" href="<?php echo esc_url($hr_contact['url']); ?>"<?php echo $hr_contact['current'] ? ' aria-current="page"' : ''; ?>>Contact</a></li>
			<li><a class="hrn-cta hr-cta-btn" href="<?php echo esc_url(HR_HEADER_DEMO_URL); ?>">Book a Demo</a></li>
		</ul>
	</nav>
</div></div></header>
