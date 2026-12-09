<?php
/**
 * Template Name: Healthray - Specialities
 * Template Post Type: page
 *
 * Page:   /specialities/ (create a page with the slug "specialities" and pick this template). Lists every published
 *         page on the Speciality Landing template, grouped (Specialists, Primary care, Ayurveda & Homeopathy), with a
 *         search box. New speciality pages appear here on their own once published (lib/specialities.php).
 * Header: once this page is published, the header shows "All N specialities →" under Solutions > By speciality.
 * CSS/JS: inline in this file, every rule scoped under .hr-spl. Mulish loads site-wide.
 * Popup:  "Book a free demo" buttons (.hr-cta-btn) open the site popup with the NEW LEAD FORM (CF7 9a13f7a).
 * Schema: CollectionPage + ItemList of the speciality pages, inline below.
 * SEO:    set the title and description in Yoast, e.g. "EMR Software for Every Speciality | Healthray".
 */

if (! defined('ABSPATH')) {
	exit;
}

add_filter('hr_ppc_popup_args', static function () {
	return array(
		'form'  => '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]',
		'title' => 'Book a free demo',
		'text'  => 'In a 30-minute video call, we show you the software for your hospital, clinic, lab or pharmacy. The demo is free.',
	);
});

$hr_spl_pages  = function_exists('hr_speciality_pages') ? hr_speciality_pages() : array();
$hr_spl_count  = count($hr_spl_pages);
$hr_spl_groups = array();
foreach (hr_speciality_groups() as $hr_key => $hr_label) {
	$hr_items = array_values(array_filter($hr_spl_pages, function ($p) use ($hr_key) {
		return $p['group'] === $hr_key;
	}));
	if ($hr_items) {
		$hr_spl_groups[$hr_key] = array('label' => $hr_label, 'items' => $hr_items);
	}
}
?>
<style id="hr-spl-css">
/* Specialities list page. Every rule is scoped under .hr-spl so it does not touch the theme. */
.hr-spl{--ink:var(--hr-hero-bg);--navy:var(--hr-primary-color);--blue:var(--hr-blue);--blue-d:var(--hr-blue-dark);--tint:var(--brand-tint);--soft:#f6f8fc;--slate:var(--hr-ink-soft);--muted:#5a6b7e;--line:#dde5f2;
  color:var(--slate);font-size:16px;line-height:1.55;background:#fff}
.hr-spl *,.hr-spl *::before,.hr-spl *::after{box-sizing:border-box}
.hr-spl :where(h1,h2,h3,p,ul,li,figure){margin:0;padding:0;font-family:inherit;text-transform:none}
.hr-spl ul{list-style:none}
.hr-spl a{text-decoration:none}
.hr-spl img{display:block;max-width:100%;height:auto;border:0;box-shadow:none}
.hr-spl .in{max-width:1200px;margin:0 auto;padding:0 20px}
.hr-spl .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:52px;padding:0 28px;border-radius:var(--hr-radius-pill);background:var(--blue);color:#fff;font-size:16.5px;font-weight:800;line-height:1;white-space:nowrap;box-shadow:0 10px 24px rgba(15,104,234,.25);transition:background .15s}
.hr-spl .btn:hover,.hr-spl .btn:focus-visible{background:var(--blue-d);color:#fff}
.hr-spl :focus-visible{outline:2px solid var(--blue);outline-offset:3px;border-radius:var(--hr-radius-sm)}

/* hero */
.hr-spl .hero{padding:56px 0 66px;background:var(--hr-hero-gradient,linear-gradient(to bottom,#fff 0%,#fff 30%,var(--brand-tint) 65%,var(--brand-tint) 100%))}
.hr-spl .eb{display:inline-flex;align-items:center;gap:10px;margin-bottom:14px;color:var(--blue);font-size:13.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.hr-spl .eb::before{content:"";width:28px;height:2px;background:currentColor}
.hr-spl h1{max-width:16em;color:var(--ink);font-size:clamp(32px,4.4vw,50px);line-height:1.1;font-weight:800;letter-spacing:-.02em}
.hr-spl h1 .hl{color:var(--blue)}
.hr-spl .lead{max-width:42em;margin-top:16px;font-size:18.5px;line-height:1.6;color:var(--slate)}
.hr-spl .bar{display:flex;flex-wrap:wrap;align-items:center;gap:14px;margin-top:28px}
.hr-spl .find{position:relative;flex:1 1 320px;max-width:460px}
.hr-spl .find input{width:100%;height:52px;margin:0;padding:0 18px 0 48px;border:1px solid var(--line);border-radius:var(--hr-radius-pill);background:#fff;color:var(--ink);font:inherit;font-size:16.5px;box-shadow:0 4px 14px rgba(15,40,90,.05)}
.hr-spl .find input:focus{outline:0;border-color:var(--blue);box-shadow:var(--hr-ring)}
.hr-spl .find svg{position:absolute;left:18px;top:50%;width:18px;height:18px;transform:translateY(-50%);color:var(--muted);pointer-events:none}
.hr-spl .jump{display:flex;flex-wrap:wrap;gap:8px;margin-top:22px}
.hr-spl .jump a{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 14px;border:1px solid var(--line);border-radius:var(--hr-radius-pill);background:#fff;color:var(--navy);font-size:14.5px;font-weight:700}
.hr-spl .jump a:hover{border-color:var(--blue);color:var(--blue)}
.hr-spl .jump b{color:var(--muted);font-weight:700}

/* groups and cards */
.hr-spl .grp{padding:28px 0 12px;scroll-margin-top:120px}
.hr-spl .grp h2{display:flex;align-items:baseline;gap:10px;margin-bottom:18px;color:var(--ink);font-size:clamp(22px,2.4vw,28px);line-height:1.25;font-weight:800}
.hr-spl .grp h2 small{color:var(--muted);font-size:15px;font-weight:700}
.hr-spl .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
.hr-spl .cd{display:flex;gap:14px;height:100%;padding:18px;border:1px solid var(--line);border-radius:16px;background:#fff;transition:border-color .15s,box-shadow .15s,transform .15s}
.hr-spl .cd:hover{border-color:var(--blue);box-shadow:0 12px 28px rgba(15,40,90,.10);transform:translateY(-2px)}
.hr-spl .ic{flex:none;display:grid;place-items:center;width:52px;height:52px;border-radius:var(--hr-radius-soft);background:var(--tint)}
.hr-spl .ic img{width:30px;height:30px;object-fit:contain}
.hr-spl .cd>span:last-child{display:flex;flex-direction:column;min-width:0}
.hr-spl .cd b{display:block;color:var(--ink);font-size:17px;line-height:1.3;font-weight:800}
.hr-spl .cd .tx{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden;margin-top:4px;color:var(--slate);font-size:14.5px;line-height:1.5}
.hr-spl .cd .go{display:inline-block;margin-top:auto;padding-top:10px;color:var(--blue);font-size:14px;font-weight:800}
.hr-spl .none{padding:24px 0;color:var(--slate);font-size:17px}
.hr-spl [hidden]{display:none!important}

/* last call */
.hr-spl .end{padding:48px 0 64px}
.hr-spl .end .box{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:24px;padding:36px 40px;border-radius:22px;background:linear-gradient(120deg,var(--hr-hero-bg) 0%,#122652 60%,#1a4aa0 100%);color:#c8d5e3}
.hr-spl .end h2{color:#fff;font-size:clamp(22px,2.6vw,30px);line-height:1.25;font-weight:800}
.hr-spl .end p{margin-top:8px;max-width:36em;font-size:17px}
.hr-spl .end .btn{background:#fff;color:var(--ink);box-shadow:none}
.hr-spl .end .btn:hover{background:var(--tint);color:var(--ink)}

@media (max-width:640px){
  .hr-spl .hero{padding:36px 0 28px}
  .hr-spl .lead{font-size:17px}
  .hr-spl .bar .btn{width:100%}
  .hr-spl .find{max-width:none}
  .hr-spl .end .box{padding:28px 22px}
  .hr-spl .end .btn{width:100%}
}
@media (prefers-reduced-motion:reduce){.hr-spl *{transition:none!important}}
</style>

<main class="hr-spl">
	<section class="hero">
		<div class="in">
			<p class="eb">EMR software by speciality</p>
			<h1>EMR software for <span class="hl"><?php echo (int) $hr_spl_count; ?> specialities</span></h1>
			<p class="lead">Healthray comes set up for your speciality: the templates, charts, tests and prescriptions doctors in your field use every day. Pick your speciality to see how it works.</p>
			<div class="bar">
				<label class="find">
					<span class="screen-reader-text">Find your speciality</span>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
					<input type="search" id="hr-spl-q" placeholder="Find your speciality, e.g. Cardiologist" autocomplete="off">
				</label>
				<a class="btn hr-cta-btn" href="#book">Book a free demo</a>
			</div>
			<?php if (count($hr_spl_groups) > 1) : ?>
				<nav class="jump" aria-label="Speciality groups">
					<?php foreach ($hr_spl_groups as $hr_key => $hr_group) : ?>
						<a href="#<?php echo esc_attr('sp-' . $hr_key); ?>"><?php echo esc_html($hr_group['label']); ?> <b><?php echo count($hr_group['items']); ?></b></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>

	<div class="in">
		<?php foreach ($hr_spl_groups as $hr_key => $hr_group) : ?>
			<section class="grp" id="<?php echo esc_attr('sp-' . $hr_key); ?>" aria-labelledby="<?php echo esc_attr('sp-' . $hr_key . '-h'); ?>">
				<h2 id="<?php echo esc_attr('sp-' . $hr_key . '-h'); ?>"><?php echo esc_html($hr_group['label']); ?> <small><?php echo count($hr_group['items']); ?></small></h2>
				<ul class="grid">
					<?php foreach ($hr_group['items'] as $hr_item) : ?>
						<li data-name="<?php echo esc_attr(strtolower($hr_item['name'] . ' ' . $hr_item['text'])); ?>">
							<a class="cd" href="<?php echo esc_url($hr_item['url']); ?>">
								<span class="ic"><img src="<?php echo esc_url($hr_item['icon']); ?>" alt="" width="30" height="30" loading="lazy" decoding="async"></span>
								<span><b><?php echo esc_html($hr_item['name']); ?></b><?php if ('' !== $hr_item['text']) : ?><span class="tx"><?php echo esc_html($hr_item['text']); ?></span><?php endif; ?><span class="go">See the EMR <span aria-hidden="true">→</span></span></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
		<p class="none" id="hr-spl-none" hidden>No speciality matches your search. Healthray works for every speciality: <a class="hr-cta-btn" href="#book">tell us yours in a free demo</a>.</p>
	</div>

	<section class="end" id="book">
		<div class="in">
			<div class="box">
				<div>
					<h2>Your speciality is not on the list?</h2>
					<p>Healthray works for every speciality. In a free 30-minute demo, we set it up with the templates your doctors use.</p>
				</div>
				<a class="btn hr-cta-btn" href="#book">Book a free demo</a>
			</div>
		</div>
	</section>
</main>

<?php
// Schema: this page lists the speciality pages.
$hr_spl_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'CollectionPage',
	'name'       => 'EMR software for every speciality',
	'url'        => get_permalink(),
	'mainEntity' => array(
		'@type'           => 'ItemList',
		'numberOfItems'   => $hr_spl_count,
		'itemListElement' => array_map(function ($p, $i) {
			return array('@type' => 'ListItem', 'position' => $i + 1, 'name' => 'EMR software for ' . $p['name'], 'url' => $p['url']);
		}, $hr_spl_pages, array_keys($hr_spl_pages)),
	),
);
?>
<script type="application/ld+json"><?php echo wp_json_encode($hr_spl_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

<script>
/* Search: hide cards that do not match, then hide empty groups. */
(function () {
	var q = document.getElementById('hr-spl-q');
	if (!q) return;
	var groups = document.querySelectorAll('.hr-spl .grp');
	var none = document.getElementById('hr-spl-none');
	q.addEventListener('input', function () {
		var v = q.value.trim().toLowerCase(), shown = 0;
		groups.forEach(function (g) {
			var n = 0;
			g.querySelectorAll('li[data-name]').forEach(function (li) {
				var hit = !v || li.getAttribute('data-name').indexOf(v) > -1;
				li.hidden = !hit;
				if (hit) n++;
			});
			g.hidden = n === 0;
			shown += n;
		});
		none.hidden = shown > 0;
	});
})();
</script>
