<?php

/**
 * Site header: logo, four dropdown menus (Products, Solutions, Resources, Why Healthray), Login and Book a Demo.
 *
 * Printed by templates/header-top-navbar.php (base.php's header slot). From 981px the menus open on hover or
 * click as wide cards under the bar; at 980px and below the bar shows a menu button and the menus stack in
 * one scrolling sheet. The product tour card plays the home page video in a pop-up.
 * Links and copy: lib/header-menu.php. Helpers: lib/header.php. Styles: css/header.css. Script: js/header.js.
 *
 * @package stratusx-child
 */

if (! defined('ABSPATH')) {
	exit;
}

$hr_menu  = hr_header_menu();
$hr_right = hr_header_right();
$hr_chev  = '<svg class="hrn-chev" viewBox="0 0 10 10" aria-hidden="true"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8"></path></svg>';
?>
<a class="hr-skip-link" href="#hr-content">Skip to content</a>
<header class="hr-nav" id="hr-header"><div class="hrn-shell"><div class="hrn-bar">
	<a class="hrn-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Healthray home"><?php echo hr_header_logo_img(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper ?></a>
	<nav class="hrn-navwrap" aria-label="Main">
		<ul class="hrn-top">
			<?php foreach ($hr_menu as $hr_item) :
				$hr_pid = 'hr-menu-' . $hr_item['id'];
				?>
				<li><button class="hrn-tl" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($hr_pid); ?>"><span><?php echo esc_html($hr_item['label']); ?></span><?php echo $hr_chev; // phpcs:ignore WordPress.Security.EscapeOutput -- static markup ?></button>
					<div class="hrn-pnl" id="<?php echo esc_attr($hr_pid); ?>"><div class="hrn-inner">
						<div class="hrn-cols" data-n="<?php echo count($hr_item['cols']); ?>">
							<?php foreach ($hr_item['cols'] as $hr_col) : ?>
								<div class="hrn-col"><p class="hrn-lab"><?php echo esc_html($hr_col['lab']); ?></p><ul>
									<?php foreach ($hr_col['links'] as $hr_link) :
										if (! hr_header_link_shown($hr_link)) {
											continue;
										}
										?>
										<li><?php if (! empty($hr_link['more'])) : ?><a class="hrn-lk hrn-more" href="<?php echo esc_url(hr_header_url($hr_link['url'])); ?>"><?php echo esc_html($hr_link['label']); ?></a><?php else : ?><a class="hrn-lk" href="<?php echo esc_url(hr_header_url($hr_link['url'])); ?>"><span><?php echo esc_html($hr_link['label']); ?></span></a><?php endif; ?></li>
									<?php endforeach; ?>
								</ul></div>
							<?php endforeach; ?>
						</div>
						<?php if (! empty($hr_item['tour'])) :
							$hr_tour = $hr_item['tour'];
							$hr_vid  = hr_header_upload($hr_tour['video']);
							?>
							<a class="hrn-mtour hrn-js-video" href="<?php echo esc_url($hr_vid); ?>" data-video="<?php echo esc_url($hr_vid); ?>" aria-haspopup="dialog"><span class="hrn-mplay" aria-hidden="true"></span><span><b><?php echo esc_html($hr_tour['title']); ?></b><small><?php echo esc_html($hr_tour['small']); ?></small></span></a>
						<?php endif; ?>
						<?php if (! empty($hr_item['card'])) :
							$hr_card = $hr_item['card'];
							$hr_href = ! empty($hr_card['video']) ? hr_header_upload($hr_card['video']) : hr_header_url($hr_card['url']);
							?>
							<a class="hrn-card<?php echo ! empty($hr_card['video']) ? ' hrn-js-video' : ''; ?>" href="<?php echo esc_url($hr_href); ?>"<?php if (! empty($hr_card['video'])) : ?> data-video="<?php echo esc_url($hr_href); ?>" aria-haspopup="dialog"<?php endif; ?>><div class="hrn-pic" style="<?php echo esc_attr("background-image:url('" . esc_url(hr_header_upload($hr_card['img'])) . "');" . $hr_card['style']); ?>"><?php if (! empty($hr_card['play'])) : ?><span class="hrn-play"><i></i><?php echo esc_html($hr_card['play']); ?></span><?php endif; ?></div><div class="hrn-cb"><b><?php echo esc_html($hr_card['title']); ?></b><p><?php echo esc_html($hr_card['text']); ?></p><span class="hrn-go"><?php echo esc_html($hr_card['go']); ?></span></div></a>
						<?php endif; ?>
						<?php if (! empty($hr_item['trust'])) :
							$hr_trust = $hr_item['trust'];
							?>
							<div class="hrn-trust"><p class="hrn-lab">Trusted by</p>
								<div class="hrn-tg"><div class="hrn-faces"><?php foreach ($hr_trust['faces'] as $hr_face) : ?><img src="<?php echo esc_url(hr_header_upload($hr_face)); ?>" alt="" width="32" height="32" loading="lazy" decoding="async"><?php endforeach; ?></div><p class="hrn-tline"><b><?php echo esc_html($hr_trust['line']); ?></b><span><?php echo esc_html($hr_trust['sub']); ?></span></p></div>
								<div class="hrn-tg"><div class="hrn-tiles"><?php foreach ($hr_trust['badges'] as $hr_badge) : ?><figure title="<?php echo esc_attr($hr_badge['alt']); ?>"><span><img src="<?php echo esc_url(hr_header_upload($hr_badge['img'])); ?>" alt="<?php echo esc_attr($hr_badge['alt']); ?>" loading="lazy" decoding="async"></span><figcaption><?php echo esc_html($hr_badge['label']); ?></figcaption></figure><?php endforeach; ?></div></div>
								<div class="hrn-tg"><div class="hrn-rates"><?php foreach ($hr_trust['rates'] as $hr_rate) : ?><div><b><?php echo esc_html($hr_rate['score']); ?></b><i aria-hidden="true">★★★★★</i><small><?php echo esc_html($hr_rate['site']); ?></small></div><?php endforeach; ?></div></div>
							</div>
						<?php endif; ?>
					</div></div>
				</li>
			<?php endforeach; ?>
		</ul>
		<ul class="hrn-right">
			<li><a class="hrn-tl hrn-login" href="<?php echo esc_url(hr_header_url($hr_right['login']['url'])); ?>"><?php echo esc_html($hr_right['login']['label']); ?></a></li>
			<?php // js/script.js opens the lead popup from .hr-cta-btn (the Calendly address is the no-JS fallback). ?>
			<li><a class="hrn-cta hr-cta-btn" data-hr-popup="hrDemoPopup" href="<?php echo esc_url($hr_right['demo']['url']); ?>"><?php echo esc_html($hr_right['demo']['label']); ?></a></li>
		</ul>
	</nav>
	<button class="hrn-burger" type="button" aria-label="Open menu" aria-expanded="false"><svg class="hrn-i-open" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg><svg class="hrn-i-close" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg></button>
</div></div>
<div class="hr-scrim" aria-hidden="true"></div>
<div class="hr-video" role="dialog" aria-modal="true" aria-label="Healthray product tour video" hidden><div class="hr-video-box"><button class="hr-video-x" type="button" aria-label="Close video">&times;</button><video controls playsinline preload="none" poster="<?php echo esc_url(hr_header_upload('/2026/11/home-tour-poster.jpg')); ?>"></video></div></div>
</header>
