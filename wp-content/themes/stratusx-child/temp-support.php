<?php
/**
 * Template Name: Healthray - Support
 * Template Post Type: page
 *
 * Page:   /support/ (page 82968) "Healthray support" (menu: Build Trust > Support). Organic SEO page: indexed.
 * Source: marketing's package "healthray-support-wordpress" (3 Dec 2026). Words, pictures and spacing are approved: do not change.
 * CSS/JS: inline in this file (<style> at the top, <script> at the bottom) so the page is managed in one file.
 *         base.php prints <head> before this file runs, so the package's own get_header()/wp_enqueue_scripts/wp_head
 *         lines (font, preload, SEO tags) were removed. Mulish already loads site-wide.
 * Images: hospital photos from the case studies, doctor photos from the reviews page, existing faces, badges and
 *         Shraddha/Prabh logos in the media library; other hospital logos in assets/ppc-hims/.
 * Form:   NEW LEAD FORM (CF7 9a13f7a) shown as it is in the hero card, same as the home page and other landing pages.
 * Schema: Organization contactPoint inline below; FAQPage from healthray_support_faq_items() in functions.php (hr_head_faqs).
 * FAQ:    one open at a time, first open.
 * SEO:    title, description and share image are set in Yoast for this page.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// "Book my free demo" buttons (.hr-cta-btn) open the site popup (templates/lead-popup.php, js/script.js) with the hero's form.
add_filter( 'hr_ppc_popup_args', static function () {
	return array(
		'form'  => '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]',
		'title' => 'Book a free demo',
		'text'  => 'In a 30-minute video call, we show you the software for your hospital, clinic, lab or pharmacy. The demo is free.',
	);
} );

$hr_media = 'https://healthray.com/wp-content/uploads/';                    // existing photos, faces, badges, logos
$hr_logo  = get_stylesheet_directory_uri() . '/assets/ppc-hims/';           // hospital logos used across the site
?>
<style id="hr-sup-css">
.hr-sup{--hr-sticky:127px}@media (max-width:1024px){.hr-sup{--hr-sticky:104px}}
/* Healthray: Support page ("Healthray support"). Every rule is scoped under .hr-sup so it does not touch the theme.
   Built 2026.12.03 from the approved page. Do not edit by hand without telling marketing: the design was approved section by section. */

/* theme guard: stop common theme / Bootstrap rules from leaking into the page */
.hr-sup :where(h1,h2,h3,h4,h5,h6){font-family:inherit;text-transform:none;font-style:normal;text-shadow:none;margin:0}
.hr-sup :where(p,li,span,small,b,strong,label,figcaption,blockquote,summary,details,i,em,mark){font-family:inherit;text-transform:none}
.hr-sup :where(h1,h2,h3,h4,h5,h6){color:inherit;line-height:inherit;letter-spacing:inherit;padding:0;border:0;background:none}
.hr-sup :where(p,li,span,label,summary,dd,dt){font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit;font-weight:inherit;margin:0}
.hr-sup :where(img,video,svg,picture){border:0;border-radius:0;box-shadow:none;max-width:100%;padding:0;background:none}
.hr-sup :where(figure,figcaption,section,article,blockquote){margin:0;padding:0;border:0;quotes:none;font-style:normal;background:none;box-shadow:none;text-align:inherit;font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit}
.hr-sup :where(blockquote)::before,.hr-sup :where(blockquote)::after{content:none}
.hr-sup :where(ul,ol){margin:0;padding:0;list-style:none}
.hr-sup :where(summary){display:block}
.hr-sup :where(button,input,select,textarea){font-family:inherit;text-transform:none;letter-spacing:normal;height:auto;line-height:normal;box-shadow:none;margin:0}
.hr-sup :where(a,button){text-shadow:none;text-transform:none}
.hr-sup :where(details){border:0;padding:0;margin:0}
.hr-sup .card{border:0}
.hr-sup .lead{font-weight:400}
.hr-sup .btn{letter-spacing:normal;text-transform:none;box-shadow:none;border:0;white-space:normal;height:auto}
.hr-sup .btn,.hr-sup .btn:hover,.hr-sup .btn:focus,.hr-sup .btn:visited{color:#fff}
.hr-sup .in{opacity:1}
/* "Book a demo" buttons jump to the form: leave room for the theme's sticky header (set --hr-sticky, see README) */
.hr-sup section[id],.hr-sup #a-form{scroll-margin-top:var(--hr-sticky,100px)}
.hr-sup .err{background:#fdecec;color:#9b1c1c;border-radius:10px;padding:10px 14px;font-size:14.5px;font-weight:700;margin-bottom:12px}

@font-face{font-family:"Mulish Fallback";src:local("Arial"),local("ArialMT");font-weight:100 599;size-adjust:103.6%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:600 649;size-adjust:99%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:650 749;size-adjust:101%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:750 900;size-adjust:104%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
.hr-sup{--ink:#0d1b3e; --navy:#1b3c74; --blue:#0f68ea; --blue-d:#0b57c7; --sky:#8ec0ff;
  --tint:#eff4ff; --slate:#475569; --line:#d8e2f2; --white:#ffffff; --star:#f5a623;
  --font:"Mulish","Mulish Fallback",system-ui,-apple-system,"Segoe UI",sans-serif;
  color-scheme:light;}
.hr-sup,.hr-sup *{box-sizing:border-box}
.hr-sup [hidden]{display:none!important}
.hr-sup{background:var(--white);color:var(--slate);font-family:var(--font);font-size:16px;line-height:1.5}
.hr-sup p,.hr-sup h1,.hr-sup h2,.hr-sup ul,.hr-sup ol,.hr-sup figure,.hr-sup blockquote{margin:0;padding:0}
.hr-sup ul,.hr-sup ol{list-style:none}
.hr-sup button,.hr-sup input{font-family:inherit}
.hr-sup .hr-page{container-type:inline-size}
.hr-sup .in{max-width:1200px;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
.hr-sup button:focus-visible,.hr-sup input:focus-visible,.hr-sup a:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-sup .top{background:var(--white);border-bottom:1px solid #e8eef8}
.hr-sup .top .in{display:flex;align-items:center;gap:24px;padding-block:12px}
.hr-sup .top img{height:38px;width:auto;display:block}
.hr-sup .top nav{flex:1;display:flex;gap:4px;font-size:15px;font-weight:700;color:var(--navy)}
.hr-sup .top nav span{padding:8px 10px}
.hr-sup .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--blue);color:var(--white);font-weight:800;text-decoration:none;border:0;border-radius:12px;padding:15px 26px;font-size:16px;cursor:pointer;line-height:1.2;min-height:48px}
.hr-sup .btn:hover{background:var(--blue-d)}
.hr-sup .top .btn{border-radius:999px;padding:11px 20px;font-size:14.5px;min-height:42px}
.hr-sup .lead{font-size:18px;line-height:1.55}
.hr-sup .faces{display:flex;flex:none}
.hr-sup .faces img{width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--white);background:var(--white)}
.hr-sup .faces img+img{margin-left:-10px}
.hr-sup .tiles{display:flex;gap:8px;flex:none}
.hr-sup .tiles span{width:46px;height:46px;border-radius:10px;background:var(--white);display:grid;place-items:center;padding:6px}
.hr-sup .tiles img{max-width:100%;max-height:100%;display:block}
.hr-sup .stars{color:var(--star);font-style:normal;letter-spacing:1px}
.hr-sup .chosen{display:flex;align-items:center;justify-content:space-between;gap:10px;background:var(--tint);border-radius:10px;padding:10px 14px;font-size:14.5px;font-weight:700;color:var(--navy)}
.hr-sup .chosen button{border:0;background:none;color:var(--blue);font-weight:700;font-size:14px;cursor:pointer;text-decoration:underline;min-height:32px}
.hr-sup .done{background:#eaf7ef;color:#14532d;border-radius:12px;padding:16px;font-weight:700;font-size:15px}
.hr-sup .small{font-size:13.5px}
.hr-sup .hrow{display:flex;align-items:center;gap:14px}
.hr-sup .hrow p{font-size:15px;color:#dce6f5;min-width:0}
.hr-sup .hrow p b{color:var(--white)}
.hr-sup .rates{display:flex;flex-wrap:wrap;gap:8px 22px;font-size:14.5px;color:#dce6f5}
.hr-sup .rates b{color:var(--white)}
.hr-sup .card{background:var(--white);border-radius:20px;padding:28px;color:var(--slate);box-shadow:0 24px 60px rgba(5,12,32,.35);display:flex;flex-direction:column;gap:14px;min-width:0}
.hr-sup .card h2{font-size:26px;font-weight:800;color:var(--ink);letter-spacing:-.01em}
.hr-sup .prog{display:flex;align-items:center;gap:12px}
.hr-sup .prog small{font-size:12px;font-weight:800;letter-spacing:.08em;color:var(--blue);white-space:nowrap}
.hr-sup .prog div{flex:1;height:5px;background:var(--tint);border-radius:9px;overflow:hidden}
.hr-sup .prog i{display:block;height:100%;width:50%;background:var(--blue);border-radius:9px}
.hr-sup .q{font-size:18px;font-weight:800;color:var(--ink)}
.hr-sup .opts{display:grid;grid-template-columns:1fr 1fr;gap:9px}
.hr-sup .opts button{display:flex;justify-content:space-between;align-items:center;width:100%;text-align:left;border:1.5px solid var(--line);background:var(--white);border-radius:12px;padding:14px 16px;font-size:16px;font-weight:700;color:var(--ink);cursor:pointer;min-height:52px}
.hr-sup .opts button::after{content:"›";font-size:22px;line-height:1;color:var(--blue)}
.hr-sup .opts button:hover{border-color:var(--blue);background:var(--tint)}
.hr-sup .opts button.wide{grid-column:1/-1;border-style:dashed;font-weight:600;color:var(--slate)}
.hr-sup .s2{display:flex;flex-direction:column;gap:12px}
.hr-sup .sec{padding-block:76px}
.hr-sup .sec.tint{background:var(--tint)}
.hr-sup .sh{display:flex;flex-direction:column;gap:12px;margin-bottom:40px;max-width:780px}
.hr-sup .sh h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;text-wrap:balance}
.hr-sup .sh p.lead{max-width:62ch}
.hr-sup .logos{padding-block:26px 24px;border-bottom:1px solid var(--line);background:var(--white)}
.hr-sup .lg-label{font-size:13px;font-weight:700;color:#64748b;text-align:center;margin-bottom:8px}
.hr-sup .marquee{overflow:hidden;padding-top:14px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent);mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent)}
.hr-sup .marquee-track{display:flex;width:max-content;animation:hr-sup-logoscroll 70s linear infinite}
.hr-sup .marquee:hover .marquee-track{animation-play-state:paused}
@keyframes hr-sup-logoscroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.hr-sup .logos ul{display:flex;align-items:center;gap:24px;padding:0 24px 0 0;flex:0 0 auto}
.hr-sup .logos li{position:relative;flex:0 0 auto}
.hr-sup .lg-tile{width:200px;height:94px;padding:0 12px;overflow:hidden;border:1px solid var(--line);border-radius:14px;background:var(--white);display:grid;place-items:center;transition:border-color .2s,box-shadow .2s}
.hr-sup .logos li:hover .lg-tile{border-color:#c5d6f2;box-shadow:0 8px 20px rgba(27,60,116,.08)}
.hr-sup .lg-tile img{width:168px;height:62px;max-width:none;object-fit:contain;display:block}
.hr-sup .lg-badge{position:absolute;top:-11px;left:50%;transform:translateX(-50%);display:inline-flex;align-items:center;gap:5px;white-space:nowrap;background:rgba(239,244,255,.82);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);border:1px solid #c5d6f2;color:var(--navy);font-size:11px;font-weight:700;border-radius:30px;padding:4px 9px 4px 7px;box-shadow:0 2px 6px rgba(27,60,116,.06)}
.hr-sup .lg-badge svg{width:13px;height:13px;color:var(--blue);opacity:.8;flex:none}
.hr-sup .lg-badge.mc{background:var(--blue);color:var(--white);font-size:11.5px;font-weight:800;border:0;box-shadow:0 0 0 3px var(--white);-webkit-backdrop-filter:none;backdrop-filter:none}
.hr-sup .lg-badge.mc svg{color:var(--white);opacity:1}
@media (prefers-reduced-motion: reduce){
.hr-sup .marquee{overflow-x:auto;-webkit-mask-image:none;mask-image:none}
.hr-sup .marquee-track{animation:none}
.hr-sup .logos ul[aria-hidden]{display:none}
}
@container (max-width: 820px){
.hr-sup .sec{padding-block:44px}
.hr-sup .sh{margin-bottom:24px}
.hr-sup .sh h2{font-size:30px}
.hr-sup .logos{padding-block:22px 18px}
.hr-sup .logos .in{padding-inline:0}
.hr-sup .logos ul{gap:18px}
.hr-sup .lg-tile{width:176px;height:84px}
.hr-sup .lg-tile img{width:150px;height:54px}
.hr-sup .marquee-track{animation-duration:52s}
.hr-sup .top img{height:32px}
.hr-sup .top nav{display:none}
.hr-sup .top .in{justify-content:space-between}
.hr-sup .top .btn{padding:10px 16px;font-size:14px}
.hr-sup .lead{font-size:16.5px}
.hr-sup .card{order:2;padding:22px}
.hr-sup .card h2{font-size:22px}
.hr-sup .opts{grid-template-columns:1fr}
.hr-sup .hrow{align-items:flex-start;flex-wrap:wrap}
.hr-sup .hrow p{flex:1 1 130px}
}
.hr-sup .hr-page p,.hr-sup .hr-page li,.hr-sup .hr-page summary{text-wrap:pretty}
.hr-sup .hr-page h1,.hr-sup .hr-page h2{text-wrap:balance}
.hr-sup .prog small{font-size:13px}
.hr-sup .lg-badge{font-size:12px}
.hr-sup .top .btn{min-height:44px}
.hr-sup .card{border-radius:24px}
@container (max-width: 820px){
.hr-sup .card{border-radius:18px}
}
.hr-sup .sh{gap:14px}
.hr-sup .d-hero{--rule:rgba(255,255,255,.18);position:relative;isolation:isolate;background:#0d1b3e;color:#dce6f5;overflow:hidden}
.hr-sup .d-bg{position:absolute;inset:0;z-index:-2;width:100%;height:100%;object-fit:cover;object-position:62% 40%;max-width:none}
.hr-sup .d-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.95) 0%,rgba(11,22,52,.87) 40%,rgba(13,27,62,.48) 68%,rgba(13,27,62,.28) 100%),linear-gradient(180deg,rgba(11,22,52,.2) 0%,rgba(11,22,52,0) 30%,rgba(11,22,52,.5) 100%)}
.hr-sup .d-hero .in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:64px 56px;align-items:center}
.hr-sup .d-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-sup .d-copy{display:flex;flex-direction:column;gap:16px}
.hr-sup .d-trust{display:flex;flex-direction:column;gap:14px}
.hr-sup .d-hero .tiles span{border:0}
.hr-sup .card h2{text-wrap:balance}
.hr-sup .d-cred{position:absolute;right:20px;bottom:14px;font-size:12.5px;font-weight:700;color:rgba(255,255,255,.82);background:rgba(11,22,52,.55);padding:5px 10px;border-radius:999px}
@container (max-width: 820px){
.hr-sup .d-hero .in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:150px 52px}
.hr-sup .d-l{display:contents}
.hr-sup .d-copy{order:1}
.hr-sup .d-hero .card{order:2}
.hr-sup .d-trust{order:4}
.hr-sup .d-bg{height:360px;object-position:55% 30%}
.hr-sup .d-hero::before{background:linear-gradient(180deg,rgba(11,22,52,.35) 0px,rgba(11,22,52,.75) 150px,rgba(11,22,52,.97) 330px,#0b1634 360px)}
.hr-sup .d-cred{top:12px;bottom:auto;right:12px;font-size:12px}
}
.hr-sup .d-cred{font-size:13px}
@container (max-width: 820px){
.hr-sup .d-cred{font-size:12.5px}
}
.hr-sup .nw{white-space:nowrap}
.hr-sup .d-hero .eb{font-size:17px;font-weight:800;letter-spacing:.01em;color:var(--sky);line-height:1.3;margin:0}
.hr-sup .d-hero .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;color:#fff;text-wrap:balance;text-shadow:0 2px 18px rgba(0,0,0,.25);max-width:14em}
.hr-sup .d-hero .hl1 em{font-style:normal;color:var(--sky)}
.hr-sup .d-copy{gap:14px}
@container (max-width: 820px){
.hr-sup .d-hero .eb{font-size:15px}
.hr-sup .d-hero .hl1{font-size:34px;line-height:1.1}
}
.hr-sup .sx .eb{font-size:17px;font-weight:800;letter-spacing:.01em;line-height:1.3;margin:0}
.hr-sup .sx .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;text-wrap:balance;max-width:13em}
.hr-sup .sx .hl1 em{font-style:normal}
@container (max-width: 820px){
.hr-sup .sx .eb{font-size:15px}
.hr-sup .sx .hl1{font-size:34px;line-height:1.1}
}
.hr-sup .hr-page p,.hr-sup .hr-page li,.hr-sup .hr-page figcaption{text-wrap:pretty}
.hr-sup .tiles span{width:56px;height:56px;padding:5px}
@container (max-width: 900px){
.hr-sup .small{font-size:14.5px}
.hr-sup .lg-label{font-size:14px}
.hr-sup .prog .lbl{font-size:14px}
}
.hr-sup .ih .hl1{max-width:15em}
.hr-sup .ih .hl1{max-width:13.5em}
.hr-sup .ih .cu{display:flex;align-items:center;gap:10px;margin:4px 0 0;font-size:18px;line-height:1.4;color:var(--slate)}
.hr-sup .ih .cu svg{flex:none;color:var(--blue)}
.hr-sup .ih .cu a{color:var(--ink);font-weight:800;text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:4px;text-decoration-color:rgba(15,104,234,.45);white-space:nowrap;display:inline-block;padding:9px 0;margin:-9px 0}
.hr-sup .ih .cu a:hover{text-decoration-color:var(--blue)}
.hr-sup .ih-d .cu{color:#dce6f5}
.hr-sup .ih-d .cu svg{color:var(--sky)}
.hr-sup .ih-d .cu a{color:#fff;text-decoration-color:rgba(255,255,255,.5)}
.hr-sup .ih-d .d-bg{object-position:78% 40%;filter:brightness(.72) saturate(.8)}
.hr-sup .ih-d::before{background:linear-gradient(90deg,rgba(9,18,44,.97) 0%,rgba(9,18,44,.93) 45%,rgba(11,22,52,.62) 64%,rgba(11,22,52,.42) 100%)}
@container (max-width: 820px){
.hr-sup .ih-d .d-bg{height:300px;object-position:70% 40%}
.hr-sup .ih-d::before{background:linear-gradient(180deg,rgba(9,18,44,.3) 0px,rgba(9,18,44,.75) 140px,rgba(9,18,44,.97) 280px,#09122c 300px)}
.hr-sup .ih-d .in{padding-block:140px 52px}
.hr-sup .ih-d .d-cred{top:12px;bottom:auto;right:12px;font-size:14px}
}
.hr-sup .r2 a{color:var(--ink);font-weight:800;text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:4px;text-decoration-color:rgba(15,104,234,.4)}
.hr-sup .r2 a:hover{text-decoration-color:var(--blue)}
.hr-sup .r2 li a{display:inline-block;padding:9px 0;margin:-9px 0}
.hr-sup .p4-head{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:40px;align-items:end;padding-bottom:28px;border-bottom:1.5px solid var(--ink)}
.hr-sup .p4-head h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;margin:0}
.hr-sup .p4-head .lead{margin:0;color:var(--slate);justify-self:end;max-width:24em;text-align:right}
.hr-sup .p4-call{padding:26px 0 30px;border-bottom:1px solid var(--line)}
.hr-sup .p4-k{margin:0 0 4px;font-size:18px;font-weight:800;color:var(--blue)}
.hr-sup .r2 .p4-num{display:block;width:max-content;max-width:100%;font-size:min(176px,15.2cqw);line-height:.95;font-weight:800;letter-spacing:-.045em;color:var(--navy);text-decoration:none;font-variant-numeric:tabular-nums;white-space:nowrap}
.hr-sup .r2 .p4-num:hover{color:var(--blue)}
.hr-sup .p4-more{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr))}
.hr-sup .p4-more li{display:flex;flex-direction:column;gap:6px;padding:22px 24px 0;border-left:1px solid var(--line);font-size:17px;line-height:1.5;color:var(--slate)}
.hr-sup .p4-more li:first-child{padding-left:0;border-left:0}
.hr-sup .p4-more b{font-size:18px;color:var(--ink)}
@container (max-width: 980px){
.hr-sup .p4-more{grid-template-columns:repeat(2,minmax(0,1fr))}
.hr-sup .p4-more li{padding:20px 20px 20px 0;border-left:0;border-bottom:1px solid var(--line)}
.hr-sup .p4-more li:nth-child(even){padding-left:20px;border-left:1px solid var(--line)}
}
@container (max-width: 640px){
.hr-sup .p4-head{grid-template-columns:1fr;gap:10px}
.hr-sup .p4-head h2{font-size:31px}
.hr-sup .p4-head .lead{justify-self:start;text-align:left}
.hr-sup .p4-more{grid-template-columns:1fr}
.hr-sup .p4-more li,.hr-sup .p4-more li:nth-child(even){padding:16px 0;border-left:0}
}
.hr-sup .s4 b{color:var(--ink);font-weight:800}
.hr-sup .m3{padding-bottom:76px;background:var(--tint)}
.hr-sup .m3-photo{position:relative;isolation:isolate;min-height:460px;color:#fff;overflow:hidden}
.hr-sup .m3-photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:60% 50%;z-index:-2}
.hr-sup .m3-photo::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.9) 0%,rgba(11,22,52,.7) 45%,rgba(11,22,52,.15) 80%)}
.hr-sup .m3-photo .in{padding-top:76px}
.hr-sup .m3 .sh h2{color:#fff}
.hr-sup .m3 .sh .lead{color:#e4ebf7;max-width:28em}
.hr-sup .m3-cred{position:absolute;right:20px;top:16px;margin:0;font-size:14px;font-weight:700;color:rgba(255,255,255,.9);background:rgba(11,22,52,.55);padding:5px 10px;border-radius:999px}
.hr-sup .m3-sheet{list-style:none;margin:-150px 0 0;padding:30px 0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));background:#fff;border-radius:24px;box-shadow:0 30px 60px -36px rgba(13,27,62,.45);position:relative}
.hr-sup .m3-sheet li{display:flex;flex-direction:column;gap:8px;padding:0 26px;border-left:1px solid var(--line);font-size:16.5px;line-height:1.5;color:var(--slate)}
.hr-sup .m3-sheet li:first-child{border-left:0}
.hr-sup .m3-sheet b{font-size:18.5px;line-height:1.3}
@container (max-width: 900px){
.hr-sup .m3-photo{min-height:420px}
.hr-sup .m3-photo::before{background:linear-gradient(180deg,rgba(11,22,52,.85) 0%,rgba(11,22,52,.6) 55%,rgba(11,22,52,.2) 100%)}
.hr-sup .m3-photo .in{padding-top:56px}
.hr-sup .m3-sheet{grid-template-columns:1fr;margin-top:-120px;padding:6px 22px}
.hr-sup .m3-sheet li{padding:18px 0;border-left:0;border-top:1px solid var(--line)}
.hr-sup .m3-sheet li:first-child{border-top:0}
.hr-sup .m3-cred{top:auto;bottom:130px;right:12px}
}
.hr-sup .s5 ul{list-style:none;margin:0;padding:0}
.hr-sup .s5 b{font-weight:800}
.hr-sup .f3{background:var(--navy);color:#fff;padding:76px 0}
.hr-sup .f3-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:64px;align-items:start}
.hr-sup .f3-zero{margin:0 0 6px;font-size:min(200px,17cqw);line-height:.9;font-weight:800;letter-spacing:-.05em;color:#fff}
.hr-sup .f3 .sh{margin:0}
.hr-sup .f3 .sh h2{color:#fff}
.hr-sup .f3 .sh .lead{color:#d6e1f5;max-width:24em}
.hr-sup .f3-k{margin:0 0 4px;font-size:14px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#b9cbec}
.hr-sup .f3-k+ul{border-top:1px solid rgba(255,255,255,.55)}
.hr-sup .f3-right ul+.f3-k{margin-top:40px}
.hr-sup .f3-right li{display:grid;grid-template-columns:minmax(150px,.7fr) minmax(0,1.3fr);gap:6px 24px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,.18);font-size:16.5px;line-height:1.5;color:#d6e1f5;align-items:baseline}
.hr-sup .f3-right b{font-size:20px;line-height:1.3;color:#fff}
.hr-sup .f3-paid li{color:#c3d1ea}
@container (max-width: 900px){
.hr-sup .f3{padding:56px 0}
.hr-sup .f3-grid{grid-template-columns:1fr;gap:36px}
.hr-sup .f3-zero{font-size:min(150px,34cqw)}
.hr-sup .f3-right li{grid-template-columns:1fr;gap:4px}
.hr-sup .f3-right b{font-size:19px}
}
.hr-sup .s6 h2{margin:0}
.hr-sup .s6 a{color:var(--blue);font-weight:700;text-decoration:underline;text-underline-offset:3px;display:inline-block;padding:8px 0;margin:-8px 0}
.hr-sup .qd{border-bottom:1px solid var(--line)}
.hr-sup .qd summary{list-style:none;cursor:pointer;display:grid;grid-template-columns:minmax(0,1fr) 22px;gap:20px;align-items:center;padding:22px 0;font-size:20px;line-height:1.35;font-weight:800;color:var(--ink)}
.hr-sup .qd summary::-webkit-details-marker{display:none}
.hr-sup .qd summary::after{content:"";width:18px;height:18px;justify-self:end;background:linear-gradient(var(--navy),var(--navy)) center/18px 2.5px no-repeat,linear-gradient(var(--navy),var(--navy)) center/2.5px 18px no-repeat;transition:transform .2s}
.hr-sup .qd[open] summary::after{transform:rotate(45deg)}
.hr-sup .qd summary:hover{color:var(--navy)}
.hr-sup .qd summary:focus-visible{outline:2px solid var(--blue);outline-offset:4px;border-radius:4px}
.hr-sup .qd p{margin:-6px 0 0;padding:0 44px 24px 0;font-size:17.5px;line-height:1.6;color:var(--slate);max-width:44em}
@media (prefers-reduced-motion: reduce){
.hr-sup .qd summary::after{transition:none}
}
.hr-sup .q1-h{font-size:56px;line-height:1.08;letter-spacing:-.02em;color:var(--navy);margin-bottom:28px!important}
.hr-sup .q1-list{max-width:820px;border-top:2px solid var(--ink)}
@container (max-width: 760px){
.hr-sup .q1-h{font-size:36px;margin-bottom:20px!important}
.hr-sup .qd summary{font-size:18px;padding:18px 0}
.hr-sup .qd p{padding-right:0;font-size:17px}
}
.hr-sup .s8 h2{margin:0;font-size:48px;line-height:1.1;letter-spacing:-.02em;font-weight:800;color:var(--navy);text-wrap:balance}
.hr-sup .s8 .lead{margin:14px 0 0;font-size:19px;line-height:1.55;color:var(--slate);max-width:34em}
.hr-sup .s8 .lc-btn{margin-top:28px;font-size:18px;padding:18px 34px}
.hr-sup .lc-user{margin:20px 0 0;font-size:16.5px;color:var(--slate)}
.hr-sup .lc-tel{color:var(--navy);font-weight:800;text-decoration:underline;text-underline-offset:3px;display:inline-block;padding:9px 0;margin:-9px 0;white-space:nowrap}
@container (max-width: 760px){
.hr-sup .s8 h2{font-size:32px}
.hr-sup .s8 .lead{font-size:17.5px}
.hr-sup .s8 .lc-btn{width:100%}
}
.hr-sup .l2-ban{position:relative;isolation:isolate;border-radius:28px;overflow:hidden;min-height:460px;display:flex;align-items:center;background:#0d1b3e}
.hr-sup .l2-ban img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:75% 40%;z-index:-2}
.hr-sup .l2-ban::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.95) 0%,rgba(11,22,52,.86) 42%,rgba(11,22,52,.25) 78%,rgba(11,22,52,.05) 100%)}
.hr-sup .l2-tx{padding:56px;max-width:660px}
.hr-sup .l2 h2{color:#fff}
.hr-sup .l2 .lead{color:#dce6f5}
.hr-sup .l2 .lc-user{color:#dce6f5}
.hr-sup .l2 .lc-tel{color:#fff}
.hr-sup .l2-cred{position:absolute;right:16px;bottom:14px;margin:0;font-size:14px;font-weight:700;color:rgba(255,255,255,.92);background:rgba(11,22,52,.55);padding:5px 10px;border-radius:999px}
@container (max-width: 900px){
.hr-sup .l2-ban{min-height:0;align-items:flex-end}
.hr-sup .l2-ban img{height:300px;object-position:45% 30%}
.hr-sup .l2-ban::before{background:linear-gradient(180deg,rgba(11,22,52,0) 0px,rgba(11,22,52,.15) 120px,#0d1b3e 290px,#0d1b3e 100%)}
.hr-sup .l2-tx{padding:200px 22px 64px}
.hr-sup .l2-cred{top:12px;bottom:auto;right:12px}
}
@container (max-width: 900px){
.hr-sup .d-cred,.hr-sup .ih-d .d-cred,.hr-sup .m3-cred,.hr-sup .l2-cred{left:12px;right:12px;width:fit-content;max-width:calc(100% - 24px);margin-left:auto;border-radius:12px;text-align:right}
}
.hr-sup .chosen button{min-height:44px;padding:0 4px}
.hr-sup .f-err{margin:2px 0 0;font-size:14px;font-weight:700;color:#b42318}
.hr-sup .q1-h{font-size:44px;font-weight:800;letter-spacing:-.02em;line-height:1.12}
.hr-sup .s8 h2{font-size:44px;line-height:1.12}
.hr-sup .s8 .lead{font-size:18px}
.hr-sup .card h2{line-height:1.25}
@container (min-width: 901px){
.hr-sup .m3-photo img{object-position:60% 100%}
}
.hr-sup .ih-d .d-cred{font-size:14px}
@container (max-width: 760px){
.hr-sup .q1-h{font-size:30px;margin-bottom:20px!important}
.hr-sup .s8 h2{font-size:30px}
.hr-sup .s8 .lead{font-size:16.5px}
.hr-sup .f3{padding:44px 0}
}
.hr-sup .tiles img{width:100%;height:100%;object-fit:contain;max-width:none;max-height:none}
.hr-sup .hf h2 .h2b{display:block;text-wrap:balance}
.hr-sup .q1 + .s8{padding-top:0}
@container (max-width: 640px){
.hr-sup .p4-head{gap:14px}
}
@container (max-width: 900px){
.hr-sup .l2-cred{top:auto;bottom:16px;right:auto;left:22px;margin:0;background:none;padding:0;border-radius:0;text-align:left;font-size:14px;font-weight:600;color:rgba(220,230,245,.75);max-width:calc(100% - 44px)}
.hr-sup .l2-tx{padding-bottom:64px}
}
.hr-sup .s7 .sh{margin-bottom:40px}
.hr-sup .s7 figure,.hr-sup .s7 blockquote{margin:0}
.hr-sup .s7 blockquote p{margin:0;text-wrap:pretty;text-indent:-.42em}
.hr-sup .s7-who{display:flex;align-items:center;gap:12px;margin-top:20px}
.hr-sup .s7-face{border-radius:50%;object-fit:cover;flex:none;background:var(--tint)}
.hr-sup .s7-who>span{display:flex;flex-direction:column;min-width:0;font-size:14.5px;line-height:1.4;color:var(--slate)}
.hr-sup .s7-who b{font-size:16px;color:var(--ink)}
.hr-sup .s7-more{display:inline-block;padding:10px 0;font-weight:800;font-size:16.5px;color:var(--blue);text-decoration:none}
.hr-sup .s7-more:hover{text-decoration:underline;text-underline-offset:3px}
@container (max-width: 640px){
.hr-sup .s7 .sh{margin-bottom:28px}
.hr-sup .s7 blockquote p{text-indent:0}
}
.hr-sup .v2-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:72px;align-items:start}
.hr-sup .v2-big blockquote p{font-size:34px;line-height:1.3;font-weight:700;letter-spacing:-.015em;color:var(--navy)}
.hr-sup .v2-big .s7-who{margin-top:28px}
.hr-sup .v2-side{border-left:1px solid var(--line);padding-left:48px}
.hr-sup .v2-sm+.v2-sm{margin-top:28px;padding-top:28px;border-top:1px solid var(--line)}
.hr-sup .v2-sm blockquote p{font-size:18.5px;line-height:1.55;color:var(--ink)}
.hr-sup .v2-sm .s7-who{margin-top:14px}
.hr-sup .v2-foot{margin:24px 0 0}
@container (max-width: 900px){
.hr-sup .v2-grid{grid-template-columns:1fr;gap:36px}
.hr-sup .v2-big blockquote p{font-size:25px}
.hr-sup .v2-side{border-left:0;padding-left:0;border-top:1px solid var(--line);padding-top:28px}
}
</style>

<div class="hr-sup">
<div class="hr-page">

  <!-- ===== Section 1 · Top (approved 3 Dec 2026: Design 3, navy + real Lilavati front desk behind, darkened to night) ===== -->
  <section class="d-hero sx ih ih-d">
    <img class="d-bg" src="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-768x367.webp 768w, <?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-1024x490.webp 1024w, <?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness.webp 1472w" sizes="(max-width: 600px) 860px, 100vw" alt="Front desk at Lilavati Clinic &amp; Wellness" width="1472" height="704" fetchpriority="high">
    <div class="in">
      <div class="d-l">
        <div class="d-copy">
          <h1 class="eb">Healthray support</h1>
          <p class="hl1">Call us any time, day or night. <em>Our team answers your call and helps you in your language.</em></p>
          <p class="cu"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg><span>Already use Healthray? Call <a href="tel:+918980880819">89808&nbsp;80819</a>.</span></p>
        </div>
        <div class="d-trust">
          <div class="hrow">
            <div class="faces" aria-hidden="true"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt="" width="80" height="80" decoding="async"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Monil-Parmar-150x150.webp" alt="" width="80" height="80" decoding="async"><img src="<?php echo esc_url( $hr_media ); ?>2024/04/Dr.-Vimal-Dhaduk-150x150.webp" alt="" width="80" height="80" decoding="async"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Arpit-gajjar-150x150.webp" alt="" width="80" height="80" decoding="async"></div>
            <p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
          </div>
          <div class="hrow">
            <div class="tiles"><span><img src="<?php echo esc_url( $hr_media ); ?>2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified" width="92" height="92" decoding="async"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="ABDM" width="92" height="79" decoding="async"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="92" height="92" decoding="async"></span></div>
            <p><b>NABH certified, follows ABDM rules</b><br>NHA approved · ISO&nbsp;27001 data security</p>
          </div>
          <div class="rates"><span><b>4.8</b> <i class="stars">★★★★★</i> Google</span><span><b>4.8</b> <i class="stars">★★★★★</i> Capterra</span><span><b>5.0</b> <i class="stars">★★★★★</i> G2</span></div>
        </div>
      </div>
      <div class="card hf" id="a-form">
        <h2>Book a free demo. <span class="h2b">See the software and how we help you.</span></h2>
        <p>In a <span class="nw">30-minute</span> video call, we show you the software and how to get help from us.</p>
        <?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]' ); ?>
        <p class="small" style="text-align:center">The demo is free. You do not have to buy.</p>
      </div>
    </div>
    <p class="d-cred">Front desk of Lilavati Clinic &amp; Wellness. This clinic uses Healthray.</p>
  </section>

<section class="logos" aria-label="Hospitals using Healthray"><div class="in">
    <p class="lg-label">Hospitals and medical colleges that use Healthray</p>
    <div class="marquee"><div class="marquee-track" id="lgtrack">
      <ul id="lglist">
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>hzb-arogyam-multispeciality-hospital.webp" alt="HZB Arogyam Multispeciality Hospital, Hazaribagh, Jharkhand" width="310" height="124" loading="lazy" decoding="async"></span><span class="lg-badge">150 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>vibrant-hospital.webp" alt="Vibrant Multispecialty Hospital, Vapi" width="336" height="103" loading="lazy" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_media ); ?>2025/08/Shraddha-Arogya-Mandir.webp" alt="Shraddha Arogya Mandir, Vapi" width="336" height="101" loading="lazy" decoding="async"></span><span class="lg-badge">120+ beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>shri-manakula-vinayak-medical-college.webp" alt="Sri Manakula Vinayagar Medical College, Puducherry" width="336" height="114" loading="lazy" decoding="async"></span><span class="lg-badge mc">Medical college · 1,100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>parivar-super-speciality-hospital.webp" alt="Parivar Super Speciality Hospital, Madhya Pradesh" width="336" height="92" loading="lazy" decoding="async"></span><span class="lg-badge">140 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jeevan-rekha-hospital.webp" alt="Jeevan Rekha Hospital, West Bengal" width="336" height="96" loading="lazy" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>budha-baba-multispeciality-hospital.webp" alt="Budha Baba Multispecialty Hospital, Cuttack, Odisha" width="123" height="124" loading="lazy" decoding="async"></span><span class="lg-badge">130 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-medical-college.webp" alt="Heritage Medical College, Varanasi" width="331" height="124" loading="lazy" decoding="async"></span><span class="lg-badge mc">Medical college · 1,000 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>pims-multi-superspeciality-hospital.webp" alt="PIMS Multi-Superspeciality Hospital, Udaipur" width="336" height="111" loading="lazy" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jj-plus-hospitals.webp" alt="JJ Plus Hospitals" width="298" height="60" loading="lazy" decoding="async"></span><span class="lg-badge">135 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jabalpur-hospital-research-center.webp" alt="Jabalpur Hospital &amp; Research Centre, Jabalpur, MP" width="336" height="109" loading="lazy" decoding="async"></span><span class="lg-badge">350 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_media ); ?>2025/08/Prabh-Aasra-Unified-Family.webp" alt="Prabh Aasra Charitable Hospital, Punjab" width="336" height="88" loading="lazy" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-hospital.webp" alt="Heritage Hospital, Noida" width="336" height="117" loading="lazy" decoding="async"></span><span class="lg-badge">100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>universal-hospital.webp" alt="Universal Hospital, Surat" width="336" height="65" loading="lazy" decoding="async"></span><span class="lg-badge">250 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jupiter-hospital-group.webp" alt="Jupiter Hospital Group, Vadodara" width="124" height="124" loading="lazy" decoding="async"></span><span class="lg-badge">100 beds</span></li>
      </ul>
    </div></div>
  </div></section>

  <!-- ===== Section 3 · Ways to reach our help team (approved 3 Dec 2026: round 2 Design 4, the number as a poster) ===== -->
  <section class="sec r2 p4" id="ways">
    <div class="in">
      <div class="p4-head"><h2>How to contact our help team</h2><p class="lead">Pick the way that is easiest for you.</p></div>
      <div class="p4-call">
        <p class="p4-k">Call us</p>
        <a class="p4-num" href="tel:+918980880819">89808&nbsp;80819</a>
      </div>
      <ul class="p4-more"><li><b>WhatsApp us</b><span>Send a message to <a href="https://wa.me/918980880819">89808&nbsp;80819</a></span></li><li><b>Chat with us</b><span>Inside your Healthray software, or on this website</span></li><li><b>Email us</b><span><a href="mailto:support@healthray.com">support@healthray.com</a></span></li><li><b>Show us your screen</b><span>Our team sees the problem on your computer and fixes it with you</span></li></ul>
    </div>
  </section>

  <!-- ===== Section 4 · What happens after you ask for help (approved 3 Dec 2026: Design 3, Jabalpur photo band + one sheet) ===== -->
  <section class="s4 m3" id="after">
    <div class="m3-photo">
      <img src="<?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital-768x301.webp 768w, <?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital-1024x402.webp 1024w, <?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital-1536x602.webp 1536w, <?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital.webp 1632w" sizes="(max-width: 600px) 900px, 100vw" alt="Jabalpur Hospital &amp; Research Centre building" width="1632" height="640" loading="lazy" decoding="async">
      <div class="in"><div class="sh"><h2>What happens after you ask for help</h2><p class="lead">Our help team stays with your problem until it is fixed.</p></div></div>
      <p class="m3-cred">Jabalpur Hospital &amp; Research Centre. This hospital uses Healthray.</p>
    </div>
    <div class="in"><ol class="m3-sheet"><li><b>Easy questions get an answer at once</b><span>In the chat, our help guide and AI answer them right away.</span></li><li><b>A person from our help team helps you</b><span>When you call, or when the chat can't answer, a person from our team solves it with you.</span></li><li><b>If needed, they talk to our other teams for you</b><span>You don't have to call anyone else.</span></li><li><b>Someone comes to your hospital</b><span>If phone or online help can't fix it, someone from our team comes to you.</span></li></ol></div>
  </section>

  <!-- ===== Section 5 · No extra charge for help (approved 3 Dec 2026: Design 3, big rupee zero on navy) ===== -->
  <section class="s5 f3" id="no-extra-charge">
    <div class="in f3-grid">
      <div class="f3-left">
        <p class="f3-zero" aria-hidden="true">&#8377;0</p>
        <div class="sh"><h2>No extra charge for help</h2><p class="lead">Big or small, every hospital, clinic and lab gets the same help, whatever plan you buy. Even on the free pharmacy plan.</p></div>
      </div>
      <div class="f3-right">
        <p class="f3-k">Free for you</p>
        <ul class="f3-free"><li><b>Help</b><span>Calls, chats, emails and help on your screen. No AMC (yearly charge) for help.</span></li><li><b>Updates</b><span>New options in your software, and fixes for problems.</span></li><li><b>Training</b><span>We teach your staff to use the software.</span></li><li><b>Small changes</b><span>Small changes in the software, to match how your hospital works.</span></li></ul>
        <p class="f3-k">What you pay for</p>
        <ul class="f3-paid"><li><b>Messages to patients</b><span>SMS and WhatsApp messages you send to patients from the software. You pay for each message.</span></li><li><b>Big changes</b><span>Big changes in the software, made only for your hospital.</span></li></ul>
      </div>
    </div>
  </section>

  <!-- ===== Section 7 · What doctors say about our help (approved 3 Dec 2026: Design 2, one big voice; quotes word for word from healthray.com/reviews/) ===== -->
  <section class="sec s7 v2 tint" id="doctors">
    <div class="in">
      <div class="sh"><h2>What doctors say about our help</h2></div>
      <div class="v2-grid">
        <figure class="v2-big"><blockquote><p>“If I face any issue, I can call them and someone responds who understands the problem, not just a standard answer.”</p></blockquote><figcaption class="s7-who"><img class="s7-face" src="<?php echo esc_url( $hr_media ); ?>2024/04/Dr.-Milan-Modi-150x150.webp" alt="" width="150" height="150" loading="lazy" decoding="async" style="width:72px;height:72px"><span><b>Dr. Milan Modi</b><span>Modi Allergy &amp; Chest Clinic</span></span></figcaption></figure>
        <div class="v2-side">
          <figure class="v2-sm"><blockquote><p>“Whenever we face any issue, the support team is helpful and resolves it within time.”</p></blockquote><figcaption class="s7-who"><img class="s7-face" src="<?php echo esc_url( $hr_media ); ?>2024/04/Dr.-Ketan-Rupala-150x150.webp" alt="" width="150" height="150" loading="lazy" decoding="async" style="width:44px;height:44px"><span><b>Dr. Ketan Rupala</b><span>Rupala Kidney &amp; Prostate Hospital</span></span></figcaption></figure>
          <figure class="v2-sm"><blockquote><p>“The Healthray team came to the hospital, trained the staff on-site…”</p></blockquote><figcaption class="s7-who"><img class="s7-face" src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Monil-Parmar-150x150.webp" alt="" width="150" height="150" loading="lazy" decoding="async" style="width:44px;height:44px"><span><b>Dr. Monil Parmar</b><span>Universal Superspeciality Hospital</span></span></figcaption></figure>
          <p class="v2-foot"><a class="s7-more" href="https://healthray.com/reviews/">Read more reviews from doctors <span aria-hidden="true">→</span></a></p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Section 6 · Common questions (approved 3 Dec 2026: Design 1, one narrow tap-to-open list; visit question waits for answer C) ===== -->
  <section class="sec s6 q1" id="questions">
    <div class="in">
      <h2 class="q1-h">Common questions</h2>
      <div class="q1-list hr-fq-list"><details class="qd" name="hr-sup-faq" open><summary>How will I know about a new update?</summary><p>We tell you by message or with a direct call.</p></details><details class="qd" name="hr-sup-faq"><summary>Will you call us after the software starts?</summary><p>Yes. After the software is set up, our team calls you to ask if everything is working well.</p></details><details class="qd" name="hr-sup-faq"><summary>Where can my staff find the help guide?</summary><p>Inside your Healthray software, on the home screen.</p></details><details class="qd" name="hr-sup-faq"><summary>How do you keep our patients' data safe?</summary><p>Read how on our <a href="https://healthray.com/security/">Security page</a>.</p></details><details class="qd" name="hr-sup-faq"><summary>How do you set up the software at our hospital?</summary><p>See each step on our <a href="https://healthray.com/implementation/">page about setting up Healthray</a>.</p></details></div>
    </div>
  </section>



  <!-- ===== Section 8 · Last call (approved 3 Dec 2026: Design 2, Vibrant hospital photo banner; heading choice 2) ===== -->
  <section class="sec s8 l2" id="book">
    <div class="in">
      <div class="l2-ban">
        <img src="<?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray-768x384.webp 768w, <?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray-1024x512.webp 1024w, <?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray.webp 1220w" sizes="(max-width: 600px) 720px, 1160px" alt="Vibrant Multi Speciality Hospital building in Vapi" width="1220" height="610" loading="lazy" decoding="async">
        <div class="l2-tx">
          <h2>Talk to us before you choose your software</h2>
          <p class="lead">Book a free video call. Bring your questions about help, updates and training.</p>
          <a class="btn lc-btn hr-cta-btn" href="#a-form">Book my free demo</a>
          <p class="lc-user">Already use Healthray? Call <a class="lc-tel" href="tel:+918980880819">89808&nbsp;80819</a>.</p>
        </div>
        <p class="l2-cred">Vibrant Multi Speciality Hospital. This hospital uses Healthray.</p>
      </div>
    </div>
  </section>
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "Organization",
   "@id": "https://healthray.com/#organization",
   "name": "Healthray",
   "url": "https://healthray.com/",
   "contactPoint": [
    {
     "@type": "ContactPoint",
     "contactType": "customer support",
     "telephone": "+91-89808-80819",
     "email": "support@healthray.com",
     "areaServed": "IN",
     "url": "https://healthray.com/support/",
     "hoursAvailable": {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
       "Monday",
       "Tuesday",
       "Wednesday",
       "Thursday",
       "Friday",
       "Saturday",
       "Sunday"
      ],
      "opens": "00:00",
      "closes": "23:59"
     }
    }
   ]
  }
 ]
}
</script>

</div>
</div><!-- /.hr-sup -->

<script id="hr-sup-js">
/* Healthray: Support page (temp-support.php). No jQuery. The lead form is the normal CF7 NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,page_type:'support'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- help links (current users), questions opened, last-call button, reviews link */
  document.addEventListener('click',function(e){
    var a=e.target.closest&&e.target.closest('.hr-sup a'); if(!a)return;
    var h=a.getAttribute('href')||'', where=(a.closest('section[id]')||{}).id||'top';
    if(h.indexOf('tel:')===0) pushEvent('support_call_click',{link_section:where});
    else if(h.indexOf('https://wa.me/')===0) pushEvent('support_whatsapp_click',{link_section:where});
    else if(h.indexOf('mailto:')===0) pushEvent('support_email_click',{link_section:where});
    else if(h==='#a-form' && where==='book') pushEvent('support_lastcall_click');
    else if(h.indexOf('/reviews/')>-1) pushEvent('support_reviews_click');
  });
  var faqs=document.querySelectorAll('.q1 details'); /* one open at a time */
  [].forEach.call(faqs,function(d){d.addEventListener('toggle',function(){
    if(d.open){[].forEach.call(faqs,function(o){if(o!==d&&o.open)o.open=false;});var q=d.querySelector('summary');pushEvent('support_faq_open',{question:q?q.textContent.trim():''});}});});

  // logo strip: bed icon on every chip, then a hidden copy so the strip loops without a gap
  var bed='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  document.querySelectorAll('#lglist .lg-badge').forEach(function(b){ b.insertAdjacentHTML('afterbegin',bed); });
  var copy=document.getElementById('lglist').cloneNode(true); copy.removeAttribute('id'); copy.setAttribute('aria-hidden','true');
  copy.querySelectorAll('img').forEach(function(i){ i.alt=''; });
  document.getElementById('lgtrack').appendChild(copy);
})();
</script>
