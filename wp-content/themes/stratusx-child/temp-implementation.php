<?php
/**
 * Template Name: Healthray - Implementation
 * Template Post Type: page
 *
 * Page:   /implementation/ "How your hospital starts using Healthray" (menu: Build Trust > Implementation). Organic SEO page: indexed.
 * Source: marketing's package "healthray-implementation-wordpress" (2 Dec 2026). Words, pictures and spacing are approved: do not change.
 * CSS/JS: inline in this file (<style> at the top, <script> at the bottom) so the page is managed in one file.
 *         base.php prints <head> before this file runs, so the package's own get_header()/wp_enqueue_scripts/wp_head
 *         lines were removed. Mulish already loads site-wide.
 * Images: media library uploads/2026/12 for the step pictures made for this page; hospital photos from the case studies,
 *         existing faces, badges, Shraddha photo and Shraddha/Prabh logos in the media library; other hospital logos in assets/ppc-hims/.
 * Form:   NEW LEAD FORM (CF7 9a13f7a) shown as it is in the hero card, same as the home page and other landing pages.
 * FAQ:    one open at a time, first open. FAQPage schema: healthray_implementation_faq_items() in functions.php (hr_head_faqs).
 * SEO:    title and description are set in Yoast for this page.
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

$hr_up    = 'https://healthray.com/wp-content/uploads/2026/12/';            // photos and step pictures made for this page
$hr_media = 'https://healthray.com/wp-content/uploads/';                    // existing faces, badges, logos
$hr_logo  = get_stylesheet_directory_uri() . '/assets/ppc-hims/';           // hospital logos used across the site
?>
<style id="hr-impl-css">
.hr-impl{--hr-sticky:127px}@media (max-width:1024px){.hr-impl{--hr-sticky:104px}}
/* Healthray: Implementation page ("How your hospital starts using Healthray"). Every rule is scoped under .hr-impl so it does not touch the theme.
   Built 2026.12.02 from the approved page. Do not edit by hand without telling marketing: the design was approved section by section. */

/* theme guard: stop common theme / Bootstrap rules from leaking into the page */
.hr-impl :where(h1,h2,h3,h4,h5,h6){font-family:inherit;text-transform:none;font-style:normal;text-shadow:none;margin:0}
.hr-impl :where(p,li,span,small,b,strong,label,figcaption,blockquote,summary,details,i,em){font-family:inherit;text-transform:none}
.hr-impl :where(h1,h2,h3,h4,h5,h6){color:inherit;line-height:inherit;letter-spacing:inherit;padding:0;border:0;background:none}
.hr-impl :where(p,li,span,label,summary,dd,dt){font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit;font-weight:inherit;margin:0}
.hr-impl :where(img,video,svg,picture){border:0;border-radius:0;box-shadow:none;max-width:100%;padding:0;background:none}
.hr-impl :where(figure,section,article,blockquote){margin:0;padding:0;border:0}
.hr-impl :where(ul,ol){margin:0;padding:0;list-style:none}
.hr-impl :where(summary){display:block}
.hr-impl :where(button,input,select,textarea){font-family:inherit;text-transform:none;letter-spacing:normal;height:auto;line-height:normal;box-shadow:none;margin:0}
.hr-impl :where(a,button){text-shadow:none;text-transform:none}
.hr-impl :where(details){border:0;padding:0;margin:0}
.hr-impl .card{border:0}
.hr-impl .lead{font-weight:400}
.hr-impl .btn{letter-spacing:normal;text-transform:none;box-shadow:none;border:0;white-space:normal;height:auto}
.hr-impl .btn,.hr-impl .btn:hover,.hr-impl .btn:focus,.hr-impl .btn:visited{color:#fff}
.hr-impl .in{opacity:1}
.hr-impl section[id],.hr-impl #a-form{scroll-margin-top:var(--hr-sticky,24px)}
.hr-impl .err{background:#fdecec;color:#9b1c1c;border-radius:10px;padding:10px 14px;font-size:14.5px;font-weight:700;margin-bottom:12px}

@font-face{font-family:"Mulish Fallback";src:local("Arial");font-weight:100 599;size-adjust:105%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:600 900;size-adjust:100%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
.hr-impl{--ink:#0d1b3e; --navy:#1b3c74; --blue:#0f68ea; --blue-d:#0b57c7; --sky:#8ec0ff;
  --tint:#eff4ff; --slate:#475569; --line:#d8e2f2; --white:#ffffff; --star:#f5a623;
  --font:"Mulish","Mulish Fallback",system-ui,-apple-system,"Segoe UI",sans-serif;
  color-scheme:light;}
.hr-impl,.hr-impl *{box-sizing:border-box}
.hr-impl [hidden]{display:none!important}
.hr-impl{background:var(--white);color:var(--slate);font-family:var(--font);font-size:16px;line-height:1.5}
.hr-impl p,.hr-impl h1,.hr-impl h2,.hr-impl h3,.hr-impl ul,.hr-impl ol{margin:0;padding:0}
.hr-impl ul,.hr-impl ol{list-style:none}
.hr-impl button,.hr-impl input{font-family:inherit}
.hr-impl .hr-page{container-type:inline-size}
.hr-impl .in{max-width:1200px;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
.hr-impl button:focus-visible,.hr-impl input:focus-visible,.hr-impl a:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-impl .top{background:var(--white);border-bottom:1px solid #e8eef8}
.hr-impl .top .in{display:flex;align-items:center;gap:24px;padding-block:12px}
.hr-impl .top img{height:38px;width:auto;display:block}
.hr-impl .top nav{flex:1;display:flex;gap:4px;font-size:15px;font-weight:700;color:var(--navy)}
.hr-impl .top nav span{padding:8px 10px}
.hr-impl .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--blue);color:var(--white);font-weight:800;text-decoration:none;border:0;border-radius:12px;padding:15px 26px;font-size:16px;cursor:pointer;line-height:1.2;min-height:48px}
.hr-impl .btn:hover{background:var(--blue-d)}
.hr-impl .top .btn{border-radius:999px;padding:11px 20px;font-size:14.5px;min-height:42px}
.hr-impl .lead{font-size:18px;line-height:1.55}
.hr-impl .faces{display:flex;flex:none}
.hr-impl .faces img{width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--white);background:var(--white)}
.hr-impl .faces img+img{margin-left:-10px}
.hr-impl .tiles{display:flex;gap:8px;flex:none}
.hr-impl .tiles span{width:46px;height:46px;border-radius:10px;background:var(--white);display:grid;place-items:center;padding:6px}
.hr-impl .tiles img{max-width:100%;max-height:100%;display:block}
.hr-impl .stars{color:var(--star);font-style:normal;letter-spacing:1px}
.hr-impl .chosen{display:flex;align-items:center;justify-content:space-between;gap:10px;background:var(--tint);border-radius:10px;padding:10px 14px;font-size:14.5px;font-weight:700;color:var(--navy)}
.hr-impl .chosen button{border:0;background:none;color:var(--blue);font-weight:700;font-size:14px;cursor:pointer;text-decoration:underline;min-height:32px}
.hr-impl .done{background:#eaf7ef;color:#14532d;border-radius:12px;padding:16px;font-weight:700;font-size:15px}
.hr-impl .small{font-size:13.5px}
.hr-impl .a-copy{display:flex;flex-direction:column;gap:16px}
.hr-impl .hrow{display:flex;align-items:center;gap:14px}
.hr-impl .hrow p{font-size:15px;color:#dce6f5;min-width:0}
.hr-impl .hrow p b{color:var(--white)}
.hr-impl .rates{display:flex;flex-wrap:wrap;gap:8px 22px;font-size:14.5px;color:#dce6f5}
.hr-impl .rates b{color:var(--white)}
.hr-impl .card{background:var(--white);border-radius:20px;padding:28px;color:var(--slate);box-shadow:0 24px 60px rgba(5,12,32,.35);display:flex;flex-direction:column;gap:14px;min-width:0}
.hr-impl .card h2{font-size:26px;font-weight:800;color:var(--ink);letter-spacing:-.01em}
.hr-impl .prog{display:flex;align-items:center;gap:12px}
.hr-impl .prog small{font-size:12px;font-weight:800;letter-spacing:.08em;color:var(--blue);white-space:nowrap}
.hr-impl .prog div{flex:1;height:5px;background:var(--tint);border-radius:9px;overflow:hidden}
.hr-impl .prog i{display:block;height:100%;width:50%;background:var(--blue);border-radius:9px}
.hr-impl .q{font-size:18px;font-weight:800;color:var(--ink)}
.hr-impl .opts{display:grid;grid-template-columns:1fr 1fr;gap:9px}
.hr-impl .opts button{display:flex;justify-content:space-between;align-items:center;width:100%;text-align:left;border:1.5px solid var(--line);background:var(--white);border-radius:12px;padding:14px 16px;font-size:16px;font-weight:700;color:var(--ink);cursor:pointer;min-height:52px}
.hr-impl .opts button::after{content:"›";font-size:22px;line-height:1;color:var(--blue)}
.hr-impl .opts button:hover{border-color:var(--blue);background:var(--tint)}
.hr-impl .opts button.wide{grid-column:1/-1;border-style:dashed;font-weight:600;color:var(--slate)}
.hr-impl .s2{display:flex;flex-direction:column;gap:12px}
.hr-impl .sec{padding-block:76px}
.hr-impl .sec.tint{background:var(--tint)}
.hr-impl .sh{display:flex;flex-direction:column;gap:12px;margin-bottom:40px;max-width:780px}
.hr-impl .sh.c{margin-inline:auto;text-align:center;align-items:center}
.hr-impl .sh h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;text-wrap:balance}
.hr-impl .sh p.lead{max-width:62ch}
.hr-impl .logos{padding-block:26px 24px;border-bottom:1px solid var(--line);background:var(--white)}
.hr-impl .lg-label{font-size:13px;font-weight:700;color:#64748b;text-align:center;margin-bottom:8px}
.hr-impl .marquee{overflow:hidden;padding-top:14px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent);mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent)}
.hr-impl .marquee-track{display:flex;width:max-content;animation:hr-impl-logoscroll 70s linear infinite}
.hr-impl .marquee:hover .marquee-track{animation-play-state:paused}
@keyframes hr-impl-logoscroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.hr-impl .logos ul{display:flex;align-items:center;gap:24px;padding:0 24px 0 0;flex:0 0 auto}
.hr-impl .logos li{position:relative;flex:0 0 auto}
.hr-impl .lg-tile{width:200px;height:94px;padding:0 12px;overflow:hidden;border:1px solid var(--line);border-radius:14px;background:var(--white);display:grid;place-items:center;transition:border-color .2s,box-shadow .2s}
.hr-impl .logos li:hover .lg-tile{border-color:#c5d6f2;box-shadow:0 8px 20px rgba(27,60,116,.08)}
.hr-impl .lg-tile img{width:168px;height:62px;max-width:none;object-fit:contain;display:block}
.hr-impl .lg-badge{position:absolute;top:-11px;left:50%;transform:translateX(-50%);display:inline-flex;align-items:center;gap:5px;white-space:nowrap;background:rgba(239,244,255,.82);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);border:1px solid #c5d6f2;color:var(--navy);font-size:11px;font-weight:700;border-radius:30px;padding:4px 9px 4px 7px;box-shadow:0 2px 6px rgba(27,60,116,.06)}
.hr-impl .lg-badge svg{width:13px;height:13px;color:var(--blue);opacity:.8;flex:none}
.hr-impl .lg-badge.mc{background:var(--blue);color:var(--white);font-size:11.5px;font-weight:800;border:0;box-shadow:0 0 0 3px var(--white);-webkit-backdrop-filter:none;backdrop-filter:none}
.hr-impl .lg-badge.mc svg{color:var(--white);opacity:1}
@media (prefers-reduced-motion: reduce){
.hr-impl .marquee{overflow-x:auto;-webkit-mask-image:none;mask-image:none}
.hr-impl .marquee-track{animation:none}
.hr-impl .logos ul[aria-hidden]{display:none}
}
@container (max-width: 820px){
.hr-impl .sec{padding-block:44px}
.hr-impl .sh{margin-bottom:24px}
.hr-impl .sh h2{font-size:30px}
.hr-impl .logos{padding-block:22px 18px}
.hr-impl .logos .in{padding-inline:0}
.hr-impl .logos ul{gap:18px}
.hr-impl .lg-tile{width:176px;height:84px}
.hr-impl .lg-tile img{width:150px;height:54px}
.hr-impl .marquee-track{animation-duration:52s}
.hr-impl .top img{height:32px}
.hr-impl .top nav{display:none}
.hr-impl .top .in{justify-content:space-between}
.hr-impl .top .btn{padding:10px 16px;font-size:14px}
.hr-impl .lead{font-size:16.5px}
.hr-impl .a-copy{order:1}
.hr-impl .card{order:2;padding:22px}
.hr-impl .card h2{font-size:22px}
.hr-impl .opts{grid-template-columns:1fr}
.hr-impl .hrow{align-items:flex-start;flex-wrap:wrap}
.hr-impl .hrow p{flex:1 1 130px}
}
.hr-impl .hr-page p,.hr-impl .hr-page li,.hr-impl .hr-page h3,.hr-impl .hr-page summary{text-wrap:pretty}
.hr-impl .hr-page h1,.hr-impl .hr-page h2{text-wrap:balance}
.hr-impl .prog small{font-size:13px}
.hr-impl .lg-badge{font-size:12px}
.hr-impl .top .btn{min-height:44px}
.hr-impl .card{border-radius:24px}
@container (max-width: 820px){
.hr-impl .card{border-radius:18px}
}
.hr-impl .sh{gap:14px}
.hr-impl .d-hero{--rule:rgba(255,255,255,.18);position:relative;isolation:isolate;background:#0d1b3e;color:#dce6f5;overflow:hidden}
.hr-impl .d-bg{position:absolute;inset:0;z-index:-2;width:100%;height:100%;object-fit:cover;object-position:62% 40%;max-width:none}
.hr-impl .d-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.95) 0%,rgba(11,22,52,.87) 40%,rgba(13,27,62,.48) 68%,rgba(13,27,62,.28) 100%),linear-gradient(180deg,rgba(11,22,52,.2) 0%,rgba(11,22,52,0) 30%,rgba(11,22,52,.5) 100%)}
.hr-impl .d-hero .in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:64px 56px;align-items:center}
.hr-impl .d-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-impl .d-copy{display:flex;flex-direction:column;gap:16px}
.hr-impl .d-trust{display:flex;flex-direction:column;gap:14px}
.hr-impl .d-hero .tiles span{border:0}
.hr-impl .card h2{text-wrap:balance}
.hr-impl .d-cred{position:absolute;right:20px;bottom:14px;font-size:12.5px;font-weight:700;color:rgba(255,255,255,.82);background:rgba(11,22,52,.55);padding:5px 10px;border-radius:999px}
@container (max-width: 820px){
.hr-impl .d-hero .in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:150px 52px}
.hr-impl .d-l{display:contents}
.hr-impl .d-copy{order:1}
.hr-impl .d-hero .card{order:2}
.hr-impl .d-trust{order:4}
.hr-impl .d-bg{height:360px;object-position:55% 30%}
.hr-impl .d-hero::before{background:linear-gradient(180deg,rgba(11,22,52,.35) 0px,rgba(11,22,52,.75) 150px,rgba(11,22,52,.97) 330px,#0b1634 360px)}
.hr-impl .d-cred{top:12px;bottom:auto;right:12px;font-size:12px}
}
.hr-impl .d-cred{font-size:13px}
@container (max-width: 820px){
.hr-impl .d-cred{font-size:12.5px}
}
.hr-impl .nw{white-space:nowrap}
.hr-impl .d-hero .eb{font-size:17px;font-weight:800;letter-spacing:.01em;color:var(--sky);line-height:1.3;margin:0}
.hr-impl .d-hero .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;color:#fff;text-wrap:balance;text-shadow:0 2px 18px rgba(0,0,0,.25);max-width:14em}
.hr-impl .d-hero .hl1 em{font-style:normal;color:var(--sky)}
.hr-impl .d-copy{gap:14px}
@container (max-width: 820px){
.hr-impl .d-hero .eb{font-size:15px}
.hr-impl .d-hero .hl1{font-size:34px;line-height:1.1}
}
.hr-impl .sx .eb{font-size:17px;font-weight:800;letter-spacing:.01em;line-height:1.3;margin:0}
.hr-impl .sx .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;text-wrap:balance;max-width:13em}
.hr-impl .sx .hl1 em{font-style:normal}
@container (max-width: 820px){
.hr-impl .sx .eb{font-size:15px}
.hr-impl .sx .hl1{font-size:34px;line-height:1.1}
}
.hr-impl .hr-page p,.hr-impl .hr-page li{text-wrap:pretty}
.hr-impl .tiles span{width:56px;height:56px;padding:5px}
@container (max-width: 900px){
.hr-impl .small{font-size:14.5px}
.hr-impl .lg-label{font-size:14px}
.hr-impl .prog .lbl{font-size:14px}
}
.hr-impl .ih .hl1{max-width:15em}
.hr-impl .ih .hl1{max-width:14em}
.hr-impl .ih .proof{font-size:18px;line-height:1.5;color:var(--slate);max-width:30em;margin:2px 0 0;text-wrap:pretty}
.hr-impl .ih .proof b{color:var(--ink);font-weight:800}
.hr-impl .ih-d .proof{color:#dce6f5}
.hr-impl .ih-d .proof b{color:#fff}
.hr-impl .ih-d .d-bg{object-position:70% 45%}
@container (max-width: 820px){
.hr-impl .ih-d .d-bg{height:330px;object-position:62% 40%}
.hr-impl .ih-d::before{background:linear-gradient(180deg,rgba(11,22,52,.25) 0px,rgba(11,22,52,.7) 150px,rgba(11,22,52,.97) 310px,#0b1634 330px)}
.hr-impl .ih-d .in{padding-block:150px 52px}
.hr-impl .ih-d .d-cred{top:12px;bottom:auto;right:12px;font-size:14px}
}
.hr-impl .r2b .sh{margin-bottom:34px}
.hr-impl .bento{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}
.hr-impl .bt{position:relative;background:#f4f6fa;border-radius:26px;overflow:hidden;display:flex;flex-direction:column;min-height:0}
.hr-impl .bt-tx{padding:28px 28px 0;text-align:center}
.hr-impl .bt-k{display:block;font-size:14px;font-weight:700;color:var(--slate);margin-bottom:6px}
.hr-impl .bt h3{font-size:24px;font-weight:800;color:var(--ink);line-height:1.2;margin:0 0 8px;text-wrap:balance}
.hr-impl .bt p{font-size:16px;color:var(--slate);line-height:1.5;margin:0 auto;max-width:30em;text-wrap:pretty}
.hr-impl .bt-pic{display:block;margin-top:auto}
.hr-impl .bt-s3 .bt-pic,.hr-impl .bt-s4 .bt-pic,.hr-impl .bt-s5 .bt-pic{padding:8px 4px 0}
.hr-impl .bt-pic img{display:block;width:100%;height:auto}
.hr-impl .bt-photo{grid-column:span 3;grid-row:span 1;min-height:480px;background:#0d1b3e}
.hr-impl .bt-photo .bt-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:40% 50%}
.hr-impl .bt-photo::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(13,27,62,.86) 0%,rgba(13,27,62,.55) 34%,rgba(13,27,62,0) 62%)}
.hr-impl .bt-photo .bt-tx{position:relative;z-index:1}
.hr-impl .bt-photo .bt-k{color:#c8d5ea}
.hr-impl .bt-photo h3{color:#fff}
.hr-impl .bt-photo p{color:#e4ebf7}
.hr-impl .bt-s2{grid-column:span 3}
.hr-impl .bt-s3,.hr-impl .bt-s4,.hr-impl .bt-s5{grid-column:span 2}
.hr-impl .bt-s3 .bt-tx,.hr-impl .bt-s4 .bt-tx,.hr-impl .bt-s5 .bt-tx{padding:26px 22px 0}
.hr-impl .bt-s3 h3,.hr-impl .bt-s4 h3,.hr-impl .bt-s5 h3{font-size:21px}
.hr-impl .bt-proof{grid-column:span 6;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);background:#0d1b3e;min-height:300px}
.hr-impl .bt-proof .bt-img{width:100%;height:100%;object-fit:cover}
.hr-impl .bt-q{align-self:center;padding:36px 44px;margin:0;font-size:24px!important;line-height:1.45!important;color:#dce6f5!important;max-width:none!important;text-align:left}
.hr-impl .bt-q b{color:#fff}
@container (max-width: 900px){
.hr-impl .bento{grid-template-columns:minmax(0,1fr);gap:12px}
.hr-impl .bt-photo,.hr-impl .bt-s2,.hr-impl .bt-s3,.hr-impl .bt-s4,.hr-impl .bt-s5,.hr-impl .bt-proof{grid-column:auto}
.hr-impl .bt-photo{min-height:430px}
.hr-impl .bt-tx,.hr-impl .bt-s3 .bt-tx,.hr-impl .bt-s4 .bt-tx,.hr-impl .bt-s5 .bt-tx{padding:24px 20px 0}
.hr-impl .bt h3,.hr-impl .bt-s3 h3,.hr-impl .bt-s4 h3,.hr-impl .bt-s5 h3{font-size:21px}
.hr-impl .bt-proof{grid-template-columns:minmax(0,1fr)}
.hr-impl .bt-proof .bt-img{height:200px}
.hr-impl .bt-q{padding:22px 20px 26px;font-size:19px!important}
}
.hr-impl .face{width:48px;height:48px;border-radius:50%;object-fit:cover;flex:none;background:#e6ecf5}
.hr-impl .by{display:flex;align-items:center;gap:12px;margin:0}
.hr-impl .by>span{display:flex;flex-direction:column;font-size:14.5px;line-height:1.35;color:var(--slate);min-width:0}
.hr-impl .by b{font-size:16px;color:var(--ink)}
.hr-impl .s4b .sh{margin-bottom:30px}
.hr-impl .mo{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));grid-template-areas:"u u l" "u u s" "v j j";gap:16px}
.hr-impl .mo-c{position:relative;border-radius:24px;overflow:hidden;background:var(--white);display:flex;flex-direction:column;box-shadow:0 1px 2px rgba(27,60,116,.05)}
.hr-impl .mo-q{font-size:19px;font-weight:700;line-height:1.4;color:var(--ink);margin:0 0 18px;text-wrap:pretty}
.hr-impl .mo-big{grid-area:u;min-height:560px;background:#0d1b3e;justify-content:flex-end}
.hr-impl .mo-big .mo-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.hr-impl .mo-big::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(11,22,52,.05) 25%,rgba(11,22,52,.92) 78%)}
.hr-impl .mo-big .mo-in{position:relative;z-index:1;padding:36px}
.hr-impl .mo-big .mo-q{font-size:28px;color:#fff;max-width:20em}
.hr-impl .mo-big .by>span{color:#c8d5ea}
.hr-impl .mo-big .by b{color:#fff}
.hr-impl .mo-quote{padding:28px;justify-content:space-between}
.hr-impl .mo-quote.warm{grid-area:l;background:#f7f1e6}
.hr-impl .mo-quote.cool{grid-area:v;background:#e8f0fb}
.hr-impl .mo-quote .mo-q{font-size:21px}
.hr-impl .mo-ph{grid-area:s}
.hr-impl .mo-img{display:block;width:100%;height:150px;object-fit:cover}
.hr-impl .mo-ph .mo-in,.hr-impl .mo-wide .mo-in{padding:22px 24px 24px}
.hr-impl .mo-wide{grid-area:j;flex-direction:row}
.hr-impl .mo-wide .mo-img{width:46%;height:auto;min-height:100%;flex:none}
.hr-impl .mo-wide .mo-in{align-self:center}
@container (max-width: 900px){
.hr-impl .mo{grid-template-columns:minmax(0,1fr);grid-template-areas:"u" "l" "s" "v" "j";gap:12px}
.hr-impl .mo-big{min-height:440px}
.hr-impl .mo-big .mo-in{padding:24px 20px}
.hr-impl .mo-big .mo-q{font-size:22px}
.hr-impl .mo-quote{padding:24px 20px}
.hr-impl .mo-quote .mo-q{font-size:19px}
.hr-impl .mo-wide{flex-direction:column}
.hr-impl .mo-wide .mo-img{width:100%;height:150px;min-height:0}
}
.hr-impl .s5b .sh{margin-bottom:34px}
.hr-impl .s5b{background:#0d1b3e}
.hr-impl .s5b .sh h2{color:#fff}
.hr-impl .s5b .sh .lead{color:#c8d5ea}
.hr-impl .pg{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));border-top:1px solid rgba(255,255,255,.18)}
.hr-impl .pg li{padding:26px 22px 6px 0;display:flex;flex-direction:column;gap:12px}
.hr-impl .pg li+li{padding-left:22px;border-left:1px solid rgba(255,255,255,.18)}
.hr-impl .pg b{font-size:24px;font-weight:800;line-height:1.2;color:#fff;letter-spacing:-.01em;text-wrap:balance}
.hr-impl .pg span{font-size:16px;line-height:1.5;color:#c8d5ea}
@container (max-width: 1100px){
.hr-impl .pg b{font-size:21px}
}
@container (max-width: 900px){
.hr-impl .pg{grid-template-columns:minmax(0,1fr)}
.hr-impl .pg li,.hr-impl .pg li+li{padding:20px 0;border-left:0;border-bottom:1px solid rgba(255,255,255,.18);gap:6px}
.hr-impl .pg b{font-size:21px}
}
.hr-impl .s6a .sh{margin-bottom:34px}
.hr-impl .sx-g{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.3fr);gap:24px;align-items:stretch}
.hr-impl .hc{background:#0d1b3e;border-radius:24px;padding:34px 34px 30px;color:#dce6f5;display:flex;flex-direction:column}
.hr-impl .hc-big{font-size:88px;font-weight:900;line-height:1;letter-spacing:-.03em;color:#fff;margin:0}
.hr-impl .hc-for{font-size:19px;font-weight:700;color:#fff;margin:8px 0 26px}
.hr-impl .hc-l{list-style:none;margin:auto 0 0;padding:0;border-top:1px solid rgba(255,255,255,.18)}
.hr-impl .hc-l li{padding:13px 0;border-bottom:1px solid rgba(255,255,255,.18);font-size:17px;color:#dce6f5}
.hr-impl .hc-l li:last-child{border-bottom:0;padding-bottom:0}
.hr-impl .rl{background:var(--white);border:1px solid var(--line);border-radius:24px;padding:10px 30px 14px}
.hr-impl .rl-h{display:flex;justify-content:space-between;gap:16px;padding:16px 0 12px;border-bottom:2px solid var(--ink);font-size:14.5px;font-weight:800;color:var(--slate);text-transform:uppercase;letter-spacing:.05em}
.hr-impl .rl ul{list-style:none;margin:0;padding:0}
.hr-impl .rl li{display:flex;justify-content:space-between;align-items:baseline;gap:20px;padding:20px 0;border-bottom:1px solid var(--line)}
.hr-impl .rl li:last-child{border-bottom:0}
.hr-impl .rl li span{font-size:19px;font-weight:700;color:var(--ink);line-height:1.35}
.hr-impl .rl li b{flex:none;text-align:right;font-size:16.5px;max-width:15em;line-height:1.4}
.hr-impl .v-free{color:#137a4a;font-weight:800}
.hr-impl .v-pay{color:var(--slate);font-weight:700}
@container (max-width: 900px){
.hr-impl .sx-g{grid-template-columns:minmax(0,1fr);gap:14px}
.hr-impl .hc{padding:26px 22px}
.hr-impl .hc-big{font-size:68px}
.hr-impl .rl{padding:6px 20px 10px}
.hr-impl .rl li{flex-direction:column;gap:4px;padding:16px 0}
.hr-impl .rl li b{text-align:left;max-width:none}
.hr-impl .rl li span{font-size:18px}
}
.hr-impl .s7a .sh{margin-bottom:30px}
.hr-impl .qa-ln{display:inline-block;padding:11px 0;margin:-11px 0;color:var(--blue);font-weight:700;text-decoration:none}
.hr-impl .qa-ln:hover{text-decoration:underline}
.hr-impl .fq-l{max-width:860px;margin:0 auto;border-top:1px solid var(--line)}
.hr-impl .fq{border-bottom:1px solid var(--line)}
.hr-impl .fq summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:22px 4px;font-size:20px;font-weight:700;color:var(--ink);line-height:1.35;min-height:44px}
.hr-impl .fq summary::-webkit-details-marker{display:none}
.hr-impl .fq summary i{flex:none;width:12px;height:12px;border-right:2.5px solid var(--slate);border-bottom:2.5px solid var(--slate);transform:rotate(45deg);margin:-6px 6px 0 0;transition:transform .2s}
.hr-impl .fq[open] summary i{transform:rotate(-135deg);margin-top:6px}
.hr-impl .fq p{margin:0;padding:0 4px 22px;font-size:17.5px;line-height:1.55;color:var(--slate);max-width:40em}
@container (max-width: 900px){
.hr-impl .fq summary{font-size:18px;padding:18px 2px}
.hr-impl .fq p{font-size:16.5px}
}
.hr-impl .s8g h2{font-size:44px;font-weight:800;letter-spacing:-.02em;line-height:1.12;text-wrap:balance;margin:0}
.hr-impl .s8g .lead{margin-top:12px;font-size:18px;max-width:42ch}
.hr-impl .s8g .btn.big{font-size:18px;padding:19px 34px;display:inline-flex}
.hr-impl .pb{position:relative;border-radius:28px;overflow:hidden;min-height:440px;display:flex;align-items:center;background:#0d1b3e}
.hr-impl .pb img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:70% 50%}
.hr-impl .pb::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(11,22,52,.94) 0%,rgba(11,22,52,.85) 38%,rgba(11,22,52,.2) 75%,rgba(11,22,52,0) 100%)}
.hr-impl .pb-tx{position:relative;z-index:1;padding:56px}
.hr-impl .s8g h2{color:#fff}
.hr-impl .s8g .lead{color:#dce6f5}
.hr-impl .s8g .btn.big{margin-top:28px}
@container (max-width: 900px){
.hr-impl .s8g h2{font-size:30px}
.hr-impl .s8g .lead{font-size:16.5px}
.hr-impl .s8g .btn.big{width:100%;max-width:360px;justify-content:center;font-size:16.5px;padding:16px 18px}
.hr-impl .pb{min-height:0;display:block}
.hr-impl .pb img{position:relative;height:200px;display:block}
.hr-impl .pb::after{background:linear-gradient(180deg,rgba(11,22,52,0) 0px,rgba(11,22,52,.4) 140px,#0d1b3e 200px)}
.hr-impl .pb-tx{padding:8px 20px 28px;margin-top:-10px}
}
.hr-impl #a-form{scroll-margin-top:var(--hr-sticky)}
.hr-impl .pb-tx{max-width:660px}
@container (min-width: 901px){
.hr-impl .pb::after{background:linear-gradient(90deg,rgba(11,22,52,.96) 0%,rgba(11,22,52,.9) 45%,rgba(11,22,52,.45) 72%,rgba(11,22,52,.1) 100%)}
.hr-impl .bt-s3 h3,.hr-impl .bt-s4 h3,.hr-impl .bt-s5 h3{font-size:20px}
}
@container (max-width: 900px){
.hr-impl .rl-h span:last-child{display:none}
.hr-impl .bt-photo{min-height:360px}
.hr-impl .bt-s2 .bt-pic,.hr-impl .bt-s3 .bt-pic,.hr-impl .bt-s4 .bt-pic,.hr-impl .bt-s5 .bt-pic{max-width:330px;margin-left:auto;margin-right:auto}
.hr-impl .bt-proof .bt-img{height:170px}
}
</style>

<div class="hr-impl">
<div class="hr-page">

  <!-- ===== Section 1 · Hero (approved 1 Dec 2026: Design 2, navy + real Lotus Hospital photo behind) ===== -->
  <section class="d-hero sx ih ih-d">
    <img class="d-bg" src="<?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-1536x865.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-768x432.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-1024x577.webp 1024w, <?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-1536x865.webp 1536w, <?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-2048x1153.webp 2048w, <?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital.webp 2508w" sizes="(max-width: 600px) 590px, 100vw" alt="" width="2508" height="1412" fetchpriority="high">
    <div class="in">
      <div class="d-l">
        <div class="d-copy">
          <h1 class="eb">Healthray implementation</h1>
          <p class="hl1">Our team comes to your hospital and sets up Healthray. <em>Your OPD and billing keep running.</em></p>
          <p class="proof"><b>Hospitals with 100 to 300+ beds</b> started this way in <b class="nw">18 working days</b> or less.</p>
        </div>
        <div class="d-trust">
          <div class="hrow">
            <div class="faces" aria-hidden="true"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt="" width="112" height="112"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Monil-Parmar-150x150.webp" alt="" width="112" height="112"><img src="<?php echo esc_url( $hr_media ); ?>2024/04/Dr.-Vimal-Dhaduk-150x150.webp" alt="" width="112" height="113"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Arpit-gajjar-150x150.webp" alt="" width="112" height="113"></div>
            <p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
          </div>
          <div class="hrow">
            <div class="tiles"><span><img src="<?php echo esc_url( $hr_media ); ?>2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified" width="150" height="150"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="ABDM" width="234" height="200"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001" width="150" height="150"></span></div>
            <p><b>NABH certified, follows ABDM rules</b><br>NHA approved · ISO&nbsp;27001 data security</p>
          </div>
          <div class="rates"><span><b>4.8</b> <i class="stars">★★★★★</i> Google</span><span><b>4.8</b> <i class="stars">★★★★★</i> Capterra</span><span><b>5.0</b> <i class="stars">★★★★★</i> G2</span></div>
        </div>
      </div>
      <div class="card hf" id="a-form">
        <h2>See how your hospital can start using Healthray, in a free demo</h2>
        <p>In a <span class="nw">30-minute</span> video call, we show you the steps for a hospital your size.</p>
        <?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]' ); ?>
        <p class="small" style="text-align:center">The demo is free. You do not have to buy.</p>
      </div>
    </div>
    <p class="d-cred">Lotus Hospital, Valsad · 200 beds · uses Healthray</p>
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
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jabalpur-hospital-research-center.webp" alt="Jabalpur Hospital &amp; Research Centre, Jabalpur, MP" width="541" height="176" loading="lazy" decoding="async"></span><span class="lg-badge">350 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_media ); ?>2025/08/Prabh-Aasra-Unified-Family.webp" alt="Prabh Aasra Charitable Hospital, Punjab" width="336" height="88" loading="lazy" decoding="async"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-hospital.webp" alt="Heritage Hospital, Noida" width="336" height="117" loading="lazy" decoding="async"></span><span class="lg-badge">100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>universal-hospital.webp" alt="Universal Hospital, Surat" width="336" height="65" loading="lazy" decoding="async"></span><span class="lg-badge">250 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jupiter-hospital-group.webp" alt="Jupiter Hospital Group, Vadodara" width="124" height="124" loading="lazy" decoding="async"></span><span class="lg-badge">100 beds</span></li>
      </ul>
    </div></div>
  </div></section>

<!-- ===== Section 3 · How your hospital switches (approved 1 Dec 2026: round 2, Design 2, tiles) ===== -->
  <section class="sec r2b">
    <div class="in">
      <div class="sh c"><h2>How your hospital starts using Healthray, step by step</h2><p class="lead">What happens from the day you buy to your first day on Healthray.</p></div>
      <div class="bento"><article class="bt bt-photo">
          <img class="bt-img" src="<?php echo esc_url( $hr_media ); ?>2025/12/Budha-Baba-Multispecialty-Hospital-1.webp" alt="Doctors and staff in front of BBMH Hospital, Cuttack, a hospital that switched to Healthray" loading="lazy" width="1220" height="610">
          <div class="bt-tx"><span class="bt-k">Step 1</span><h3>We see how you work</h3><p>Our team sits with each department and sees how files, tests and bills move today.</p></div>
        </article><article class="bt bt-s2">
          <div class="bt-tx"><span class="bt-k">Step 2</span><h3>We set up your rates and bills</h3><p>Your departments, rate lists and bill formats are ready in Healthray before anyone uses it.</p></div>
          <picture class="bt-pic"><source media="(max-width: 600px)" srcset="<?php echo esc_url( $hr_up ); ?>s3t-rate-m.webp" width="760" height="880"><img src="<?php echo esc_url( $hr_up ); ?>s3t-rate.webp" alt="Healthray rate list for bed, doctor visit and nursing in each ward, and the list of who pays (cash, TPA, company)" loading="lazy" width="1040" height="840"></picture>
        </article><article class="bt bt-s3">
          <div class="bt-tx"><span class="bt-k">Step 3</span><h3>Your old records are added</h3><p>From your registers, Excel or old software, so every patient&#39;s old history is already there.</p></div>
          <span class="bt-pic"><img src="<?php echo esc_url( $hr_up ); ?>s3t-import-m.webp" alt="An Excel sheet of old patients and the Healthray patient list Import Excel button" loading="lazy" width="760" height="880"></span>
        </article><article class="bt bt-s4">
          <div class="bt-tx"><span class="bt-k">Step 4</span><h3>Each person learns their own work</h3><p>Reception, billing, nurses and doctors each practise their own work before anything starts.</p></div>
          <span class="bt-pic"><img src="<?php echo esc_url( $hr_up ); ?>s3t-roles-m.webp" alt="Reception sees only registration, appointments, OPD bill and token; the billing desk sees only its own screens" loading="lazy" width="760" height="880"></span>
        </article><article class="bt bt-s5">
          <div class="bt-tx"><span class="bt-k">Step 5</span><h3>Departments start one by one</h3><p>OPD and registration start first. When they run well, IPD billing, then pharmacy and lab.</p></div>
          <span class="bt-pic"><img src="<?php echo esc_url( $hr_up ); ?>s3t-opd-m.webp" alt="Healthray OPD token board with waiting times, and a printed token" loading="lazy" width="760" height="880"></span>
        </article><article class="bt bt-proof">
          <img class="bt-img" src="<?php echo esc_url( $hr_media ); ?>2026/10/Rainbow-Hospital-1024x577.webp" alt="Rainbow Hospital, Vapi" loading="lazy" width="1024" height="577">
          <p class="bt-q"><b>Rainbow Hospital, Vapi (100 beds)</b> did these steps in <b class="nw">14 working days</b>. Its work did not stop for a day.</p>
        </article></div>
    </div>
  </section>

<!-- ===== Section 4 · Hospitals and clinics like yours (approved 1 Dec 2026: Design 2, mixed cards) ===== -->
  <section class="sec tint s4b">
    <div class="in">
      <div class="sh "><h2>Hospitals and clinics like yours that use Healthray</h2><p class="lead">In their own words.</p></div>
      <div class="mo">
        <article class="mo-c mo-big"><img class="mo-bg" src="<?php echo esc_url( $hr_media ); ?>2025/10/Universal-Hospital.webp" alt="Universal Hospital, Surat" loading="lazy" width="1472" height="704"><div class="mo-in"><p class="mo-q">“The Healthray team came to the hospital, trained the staff on-site and showed each workflow in a simple way.”</p><p class="by by"><img class="face" src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Monil-Parmar-150x150.webp" alt="" loading="lazy" width="112" height="112"><span><b>Dr. Monil Parmar</b><span>Universal Hospital, Surat</span><span>200 beds · <span class="nw">started in under 2 weeks</span></span></span></p></div></article>
        <article class="mo-c mo-quote warm"><p class="mo-q">“Training took two rounds for some of us, but the team stayed with us until it stuck.”</p><p class="by by"><img class="face" src="<?php echo esc_url( $hr_media ); ?>2025/11/Dr.-Gunjan-Desai-150x150.webp" alt="" loading="lazy" width="112" height="112"><span><b>Dr. Gunjan Desai</b><span>Lilavati Clinic &amp; Wellness, Ahmedabad</span><span>50+ specialities · <span class="nw">started in 11 working days</span></span></span></p></article>
        <article class="mo-c mo-ph"><img class="mo-img" src="<?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir.webp" alt="Shraddha Aarogya Mandir, Vapi" loading="lazy" width="1024" height="577"><div class="mo-in"><p class="mo-q">“Now I type her name and the whole history is right there.”</p><p class="by by"><img class="face" src="<?php echo esc_url( $hr_media ); ?>2026/10/Dr.-Deepika-Singhavi-150x150.webp" alt="" loading="lazy" width="112" height="112"><span><b>Dr. Deepika Singhavi</b><span>Shraddha Aarogya Mandir, Vapi</span><span>150 beds · <span class="nw">started in 18 working days</span></span></span></p></div></article>
        <article class="mo-c mo-quote cool"><p class="mo-q">“After switching to Healthray, we moved everything into one system.”</p><p class="by by"><img class="face" src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt="" loading="lazy" width="112" height="112"><span><b>Dr. Bhaumik Rathore</b><span>Vibrant Hospital, Vapi</span><span>200+ beds · <span class="nw">started in under 2 weeks</span></span></span></p></article>
        <article class="mo-c mo-wide"><img class="mo-img" src="<?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital.webp" alt="Jabalpur Hospital & Research Centre" loading="lazy" width="1632" height="640"><div class="mo-in"><p class="mo-q">“We no longer waste time on searching records.”</p><p class="by by"><img class="face" src="<?php echo esc_url( $hr_media ); ?>2026/10/Dr.-Rajesh-B.-Dhirawani-150x150.webp" alt="" loading="lazy" width="112" height="112"><span><b>Dr. Rajesh B. Dhirawani</b><span>Jabalpur Hospital &amp; Research Centre</span><span>300+ beds · <span class="nw">started in under 2 weeks</span></span></span></p></div></article>
      </div>
    </div>
  </section>

<!-- ===== Section 5 · Who comes to your hospital (approved 2 Dec 2026: Design 2, dark band) ===== -->
  <section class="sec s5b">
    <div class="in">
      <div class="sh "><h2>Who comes to your hospital, and when they leave</h2><p class="lead">Our team comes right away. Hospitals, labs and pharmacies each have their own team.</p></div>
      <ol class="pg"><li><b>Training goes on until your staff understand it.</b><span>No fixed hours, and in their own language. Our team is in every state.</span></li><li><b>Your old system keeps running.</b><span>Your staff keep using it until Healthray is fully ready.</span></li><li><b>We leave only when you say OK.</b><span>Until then, our team stays and sets everything up.</span></li><li><b>No training fees.</b><span>Also for staff who join later. After that, we help you on video call, and you get a user guide.</span></li><li><b>Your part is small.</b><span>You only give us some basic details about your hospital.</span></li></ol>
    </div>
  </section>

<!-- ===== Section 6 · Help after you start, and what you pay for (approved 2 Dec 2026: Design 1, help card + rate list) ===== -->
  <section class="sec s6a">
    <div class="in">
      <div class="sh "><h2>Help after you start, and what you pay for</h2><p class="lead">What happens after our team leaves.</p></div>
      <div class="sx-g">
        <div class="hc">
          <p class="hc-big">24×7</p>
          <p class="hc-for">for every hospital, clinic and lab</p>
          <ul class="hc-l"><li>By phone, email, chat, or by seeing your screen</li><li>In your own language</li><li>We reply and fix problems as fast as we can</li></ul>
        </div>
        <div class="rl">
          <div class="rl-h"><span>After you start</span><span>What you pay</span></div>
          <ul><li><span>Adding your old records</span><b class="v-free">Free</b></li><li><span>Small changes you ask for</span><b class="v-free">Free</b></li><li><span>Big changes made only for your hospital</span><b class="v-pay">The price depends on what you need</b></li><li><span>SMS and WhatsApp messages</span><b class="v-pay">Per message sent</b></li></ul>
        </div>
      </div>
    </div>
  </section>

<!-- ===== Section 7 · Questions owners ask us (approved 2 Dec 2026: Design 1, tap to open) ===== -->
  <section class="sec tint s7a">
    <div class="in">
      <div class="sh c"><h2>Questions owners ask us</h2></div>
      <div class="fq-l hr-fq-list"><details class="fq" name="hr-impl-faq" open><summary>What if there is no internet?</summary><p>Use the internet from your mobile phone and keep working. Nothing you type is lost.</p></details><details class="fq" name="hr-impl-faq"><summary>How many days will it take to start?</summary><p>It depends on the size of your hospital, what you need, and how many old records you have.</p></details><details class="fq" name="hr-impl-faq"><summary>Can a clinic or a lab start in one day?</summary><p>Yes, in one day.</p></details><details class="fq" name="hr-impl-faq"><summary>Do we pay for updates?</summary><p>No, updates are free.</p></details><details class="fq" name="hr-impl-faq"><summary>If we stop using Healthray, do we get our records back?</summary><p>Yes. We give you your records.</p></details><details class="fq" name="hr-impl-faq"><summary>Will it work with our lab machines?</summary><p><a class="qa-ln" href="/integrations/">See the full list <span aria-hidden="true">→</span></a></p></details><details class="fq" name="hr-impl-faq"><summary>Are our patients' records safe?</summary><p><a class="qa-ln" href="/security/">See how we keep them safe <span aria-hidden="true">→</span></a></p></details></div>
    </div>
  </section>

<!-- ===== Section 8 · Last call (approved 2 Dec 2026: round 3, Design 7, photo banner) ===== -->
  <section class="sec s8g" id="book"><div class="in">
    <div class="pb">
      <img src="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness.webp" alt="" loading="lazy" width="1472" height="704">
      <div class="pb-tx"><h2>Let's plan your hospital's first days on Healthray</h2><p class="lead">In a free video call, tell us how many beds and departments you have. We make the plan with you.</p><a class="btn big hr-cta-btn" href="#a-form">Book my free demo</a></div>
    </div>
  </div></section>

</div>
</div><!-- /.hr-impl -->

<script id="hr-impl-js">
/* Healthray: Implementation page (temp-implementation.php). No jQuery. The lead form is the normal CF7 NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,form:'implementation_demo'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- which questions people open (one open at a time), and the last-call button */
  var faqs=document.querySelectorAll('.s7a details');
  [].forEach.call(faqs,function(d){d.addEventListener('toggle',function(){
    if(d.open){[].forEach.call(faqs,function(o){if(o!==d&&o.open)o.open=false;});var q=d.querySelector('summary');pushEvent('implementation_faq_open',{question:q?q.textContent.trim():''});}});});
  var lc=document.querySelector('.s8g a[href="#a-form"]');
  if(lc)lc.addEventListener('click',function(){pushEvent('implementation_lastcall_click');});

  // logo strip: bed icon on every chip, then a hidden copy so the strip loops without a gap
  var bed='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  document.querySelectorAll('#lglist .lg-badge').forEach(function(b){ b.insertAdjacentHTML('afterbegin',bed); });
  var copy=document.getElementById('lglist').cloneNode(true); copy.removeAttribute('id'); copy.setAttribute('aria-hidden','true');
  copy.querySelectorAll('img').forEach(function(i){ i.alt=''; });
  document.getElementById('lgtrack').appendChild(copy);
})();
</script>
