<?php
/**
 * Template Name: Healthray - Security
 * Template Post Type: page
 *
 * Page:   /security/ "How Healthray keeps patient data safe" (menu: Build Trust > Security). Organic SEO page: indexed.
 * Source: marketing's package "healthray-security" (1 Dec 2026). Words, pictures and spacing are approved: do not change.
 * CSS/JS:  inline in this file (<style> at the top, <script> at the bottom) so the page is managed in one file.
 *         base.php prints <head> before this file runs, so the package's own get_header()/wp_enqueue_scripts/wp_head
 *         lines were removed. Mulish already loads site-wide.
 * Images: media library uploads/2026/12 for this page's own pictures; existing faces, badges and Shraddha/Prabh logos
 *         in the media library; other hospital logos in assets/ppc-hims/.
 * Form:   NEW LEAD FORM (CF7 9a13f7a) shown as it is in the hero card, same as the home page and other landing pages.
 * FAQ:    healthray_security_faq_items() in functions.php (page accordion + FAQPage schema via hr_head_faqs).
 * SEO:    title and description are set in Yoast for this page.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }


$hr_up    = 'https://healthray.com/wp-content/uploads/2026/12/';           // pictures made for this page
$hr_media = 'https://healthray.com/wp-content/uploads/';                   // existing faces, badges, logos
$hr_logo  = get_stylesheet_directory_uri() . '/assets/ppc-hims/';          // hospital logos used across the site
$hr_faq   = function_exists( 'healthray_security_faq_items' ) ? healthray_security_faq_items() : array();
?>
<style id="hr-sec-css">
.hr-sec{--hr-sticky:127px}@media (max-width:1024px){.hr-sec{--hr-sticky:104px}}
/* Healthray: Security page ("How Healthray keeps patient data safe"). Every rule is scoped under .hr-sec so it does not touch the theme.
   Built 2026.12.01 from the approved page. Do not edit by hand without telling marketing: the design was approved section by section. */

/* theme guard: stop common theme / Bootstrap rules from leaking into the page */
.hr-sec :where(h1,h2,h3,h4,h5,h6){font-family:inherit;text-transform:none;font-style:normal;text-shadow:none;margin:0}
.hr-sec :where(p,li,span,small,b,strong,label,figcaption,blockquote,summary,details,i,em){font-family:inherit;text-transform:none}
.hr-sec :where(h1,h2,h3,h4,h5,h6){color:inherit;line-height:inherit;letter-spacing:inherit;padding:0;border:0;background:none}
.hr-sec :where(p,li,span,label,summary,dd,dt){font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit;font-weight:inherit;margin:0}
.hr-sec :where(img,video,svg,picture){border:0;border-radius:0;box-shadow:none;max-width:100%;padding:0;background:none}
.hr-sec :where(figure,section,article,blockquote){margin:0;padding:0;border:0}
.hr-sec :where(ul,ol){margin:0;padding:0;list-style:none}
.hr-sec :where(summary){display:block}
.hr-sec :where(button,input,select,textarea){font-family:inherit;text-transform:none;letter-spacing:normal;height:auto;line-height:normal;box-shadow:none;margin:0}
.hr-sec :where(a,button){text-shadow:none;text-transform:none}
.hr-sec :where(details){border:0;padding:0;margin:0}
.hr-sec .card{border:0}
.hr-sec .lead{font-weight:400}
.hr-sec .btn{letter-spacing:normal;text-transform:none;box-shadow:none;border:0;white-space:normal;height:auto}
.hr-sec .btn,.hr-sec .btn:hover,.hr-sec .btn:focus,.hr-sec .btn:visited{color:#fff}
.hr-sec .in{opacity:1}
.hr-sec section[id],.hr-sec #a-form{scroll-margin-top:var(--hr-sticky,24px)}
.hr-sec .err{background:#fdecec;color:#9b1c1c;border-radius:var(--hr-radius-sm);padding:10px 14px;font-size:14.5px;font-weight:700;margin-bottom:12px}

.hr-sec{--ink:var(--hr-hero-bg); --navy:var(--hr-primary-color); --blue:var(--hr-blue); --blue-d:var(--hr-blue-dark); --sky:#8ec0ff;
  --tint:var(--brand-tint); --slate:var(--hr-ink-soft); --line:#d8e2f2; --white:#ffffff; --star:#f5a623;
  --font: var(--hr-font);
  color-scheme:light;}
.hr-sec,.hr-sec *{box-sizing:border-box}
.hr-sec [hidden]{display:none!important}
.hr-sec{background:var(--white);color:var(--slate);font-family:var(--font);font-size:16px;line-height:1.5}
.hr-sec p,.hr-sec h1,.hr-sec h2,.hr-sec h3,.hr-sec ul,.hr-sec ol,.hr-sec figure,.hr-sec blockquote{margin:0;padding:0}
.hr-sec ul,.hr-sec ol{list-style:none}
.hr-sec button,.hr-sec input{font-family:inherit}
.hr-sec .hr-page{container-type:inline-size}
.hr-sec .in{max-width:1200px;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
.hr-sec button:focus-visible,.hr-sec input:focus-visible,.hr-sec a:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-sec .top{background:var(--white);border-bottom:1px solid #e8eef8}
.hr-sec .top .in{display:flex;align-items:center;gap:24px;padding-block:12px}
.hr-sec .top img{height:38px;width:auto;display:block}
.hr-sec .top nav{flex:1;display:flex;gap:4px;font-size:15px;font-weight:700;color:var(--navy)}
.hr-sec .top nav span{padding:8px 10px}
.hr-sec .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--blue);color:var(--white);font-weight:800;text-decoration:none;border:0;border-radius:var(--hr-radius-md);padding:15px 26px;font-size:16px;cursor:pointer;line-height:1.2;min-height:48px}
.hr-sec .btn:hover{background:var(--blue-d)}
.hr-sec .top .btn{border-radius:var(--hr-radius-pill);padding:11px 20px;font-size:14.5px;min-height:42px}
.hr-sec .h1{font-weight:800;letter-spacing:-.02em;line-height:1.1;text-wrap:balance}
.hr-sec .h1 em{font-style:normal}
.hr-sec .lead{font-size:18px;line-height:1.55}
.hr-sec .faces{display:flex;flex:none}
.hr-sec .faces img{width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--white);background:var(--white)}
.hr-sec .faces img+img{margin-left:-10px}
.hr-sec .tiles{display:flex;gap:8px;flex:none}
.hr-sec .tiles span{width:46px;height:46px;border-radius:var(--hr-radius-sm);background:var(--white);display:grid;place-items:center;padding:6px}
.hr-sec .tiles img{max-width:100%;max-height:100%;display:block}
.hr-sec .stars{color:var(--star);font-style:normal;letter-spacing:1px}
.hr-sec .chosen{display:flex;align-items:center;justify-content:space-between;gap:10px;background:var(--tint);border-radius:var(--hr-radius-sm);padding:10px 14px;font-size:14.5px;font-weight:700;color:var(--navy)}
.hr-sec .chosen button{border:0;background:none;color:var(--blue);font-weight:700;font-size:14px;cursor:pointer;text-decoration:underline;min-height:32px}
.hr-sec .done{background:#eaf7ef;color:#14532d;border-radius:var(--hr-radius-md);padding:16px;font-weight:700;font-size:15px}
.hr-sec .small{font-size:13.5px}
.hr-sec .more{display:inline-flex;align-items:center;gap:8px;font-weight:800;font-size:16px;text-decoration:none}
.hr-sec .more::after{content:"↓";font-size:18px}
.hr-sec .a-hero{background:linear-gradient(135deg,var(--hr-hero-bg) 0%,#122652 60%,var(--hr-primary-color) 120%);color:#dce6f5}
.hr-sec .a-hero .in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:60px 72px;align-items:center}
.hr-sec .a-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-sec .a-copy{display:flex;flex-direction:column;gap:16px}
.hr-sec .a-hero .h1{font-size:48px;color:var(--white)}
.hr-sec .a-hero .h1 em{color:var(--sky)}
.hr-sec .a-hero .more{color:var(--white)}
.hr-sec .money{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid rgba(255,255,255,.16);border-bottom:1px solid rgba(255,255,255,.16)}
.hr-sec .money div{padding:16px 16px 16px 0;font-size:14px;line-height:1.45;color:#c8d5ea}
.hr-sec .money div+div{padding-left:16px;border-left:1px solid rgba(255,255,255,.16)}
.hr-sec .money b{display:block;font-size:26px;font-weight:900;color:var(--white);letter-spacing:-.02em;line-height:1.15;font-variant-numeric:tabular-nums}
.hr-sec .a-trust{display:flex;flex-direction:column;gap:14px}
.hr-sec .hrow{display:flex;align-items:center;gap:14px}
.hr-sec .hrow p{font-size:15px;color:#dce6f5;min-width:0}
.hr-sec .hrow p b{color:var(--white)}
.hr-sec .rates{display:flex;flex-wrap:wrap;gap:8px 22px;font-size:14.5px;color:#dce6f5}
.hr-sec .rates b{color:var(--white)}
.hr-sec .card{background:var(--white);border-radius:20px;padding:28px;color:var(--slate);box-shadow:0 24px 60px rgba(5,12,32,.35);display:flex;flex-direction:column;gap:14px;min-width:0}
.hr-sec .card h2{font-size:26px;font-weight:800;color:var(--ink);letter-spacing:-.01em}
.hr-sec .prog{display:flex;align-items:center;gap:12px}
.hr-sec .prog small{font-size:12px;font-weight:800;letter-spacing:.08em;color:var(--blue);white-space:nowrap}
.hr-sec .prog div{flex:1;height:5px;background:var(--tint);border-radius:9px;overflow:hidden}
.hr-sec .prog i{display:block;height:100%;width:50%;background:var(--blue);border-radius:9px}
.hr-sec .q{font-size:18px;font-weight:800;color:var(--ink)}
.hr-sec .opts{display:grid;grid-template-columns:1fr 1fr;gap:9px}
.hr-sec .opts button{display:flex;justify-content:space-between;align-items:center;width:100%;text-align:left;border:1.5px solid var(--line);background:var(--white);border-radius:var(--hr-radius-md);padding:14px 16px;font-size:16px;font-weight:700;color:var(--ink);cursor:pointer;min-height:52px}
.hr-sec .opts button::after{content:"›";font-size:22px;line-height:1;color:var(--blue)}
.hr-sec .opts button:hover{border-color:var(--blue);background:var(--tint)}
.hr-sec .opts button.wide{grid-column:1/-1;border-style:dashed;font-weight:600;color:var(--slate)}
.hr-sec .s2{display:flex;flex-direction:column;gap:12px}
.hr-sec .sec{padding-block:76px}
.hr-sec .sec.tint{background:var(--tint)}
.hr-sec .sh{display:flex;flex-direction:column;gap:12px;margin-bottom:40px;max-width:780px}
.hr-sec .sh.c{margin-inline:auto;text-align:center;align-items:center}
.hr-sec .eyebrow{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--blue)}
.hr-sec .sh h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;text-wrap:balance}
.hr-sec .sh h2 .hl{color:var(--blue)}
.hr-sec .sh p.lead{max-width:62ch}
.hr-sec .logos{padding-block:26px 24px;border-bottom:1px solid var(--line);background:var(--white)}
.hr-sec .lg-label{font-size:13px;font-weight:700;color:var(--hr-ink-faint);text-align:center;margin-bottom:8px}
.hr-sec .marquee{overflow:hidden;padding-top:14px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent);mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent)}
.hr-sec .marquee-track{display:flex;width:max-content;animation:hr-sec-logoscroll 70s linear infinite}
.hr-sec .marquee:hover .marquee-track{animation-play-state:paused}
@keyframes hr-sec-logoscroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.hr-sec .logos ul{display:flex;align-items:center;gap:24px;padding:0 24px 0 0;flex:0 0 auto}
.hr-sec .logos li{position:relative;flex:0 0 auto}
.hr-sec .lg-tile{width:200px;height:94px;padding:0 12px;overflow:hidden;border:1px solid var(--line);border-radius:var(--hr-radius-soft);background:var(--white);display:grid;place-items:center;transition:border-color .2s,box-shadow .2s}
.hr-sec .logos li:hover .lg-tile{border-color:#c5d6f2;box-shadow:var(--hr-shadow-sm)}
.hr-sec .lg-tile img{width:168px;height:62px;max-width:none;object-fit:contain;display:block}
.hr-sec .lg-badge{position:absolute;top:-11px;left:50%;transform:translateX(-50%);display:inline-flex;align-items:center;gap:5px;white-space:nowrap;background:rgba(239,244,255,.82);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);border:1px solid #c5d6f2;color:var(--navy);font-size:11px;font-weight:700;border-radius:30px;padding:4px 9px 4px 7px;box-shadow:var(--hr-shadow-xs)}
.hr-sec .lg-badge svg{width:13px;height:13px;color:var(--blue);opacity:.8;flex:none}
.hr-sec .lg-badge.mc{background:var(--blue);color:var(--white);font-size:11.5px;font-weight:800;border:0;box-shadow:0 0 0 3px var(--white);-webkit-backdrop-filter:none;backdrop-filter:none}
.hr-sec .lg-badge.mc svg{color:var(--white);opacity:1}
@media (prefers-reduced-motion: reduce){
.hr-sec .marquee{overflow-x:auto;-webkit-mask-image:none;mask-image:none}
.hr-sec .marquee-track{animation:none}
.hr-sec .logos ul[aria-hidden]{display:none}
}
.hr-sec .player{position:relative;max-width:1180px;margin-inline:auto;overflow:hidden;border-radius:28px;background:linear-gradient(160deg,#e6eefc 0%,#d9e5fa 100%);box-shadow:0 1px 2px rgba(27,60,116,.06),0 24px 48px -16px rgba(27,60,116,.28)}
.hr-sec .player-screen{position:relative;aspect-ratio:16/9;overflow:hidden;background:#f4f7fd}
.hr-sec .player-poster,.hr-sec .player-screen video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.hr-sec .player-screen video{opacity:0;transition:opacity .5s cubic-bezier(.2,.7,.2,1)}
.hr-sec .player.is-ready .player-screen video{opacity:1}
.hr-sec .player .vt{position:absolute;z-index:2;left:clamp(10px,1.6vw,18px);bottom:clamp(10px,1.6vw,18px);width:48px;height:48px;padding:0;border-radius:50%;border:0;cursor:pointer;display:grid;place-items:center;color:var(--white);background:rgba(13,27,62,.82);box-shadow:0 6px 16px rgba(13,27,62,.25);transition:background-color .2s,opacity .2s,transform .2s}
.hr-sec .player .vt:hover{background:var(--navy)}
.hr-sec .player .vt:active{transform:scale(.94)}
.hr-sec .player .vt svg{width:18px;height:18px;fill:currentColor}
.hr-sec .player #walkBtn{left:auto;right:calc(clamp(10px,1.6vw,18px) + 58px)}
.hr-sec .player .vt-fs{left:auto;right:clamp(10px,1.6vw,18px)}
.hr-sec .player .vt-fs svg{width:20px;height:20px;fill:none}
.hr-sec .player.is-playing .i-play,.hr-sec .player:not(.is-playing) .i-pause{display:none}
.hr-sec .walk-cta{display:flex;justify-content:center;align-items:center;gap:14px 22px;flex-wrap:wrap;margin-top:34px;text-align:center}
.hr-sec .walk-cta p{font-size:17px}
.hr-sec .walk-cta p b{color:var(--navy)}
@container (max-width: 820px){
.hr-sec .sec{padding-block:44px}
.hr-sec .sh{margin-bottom:24px}
.hr-sec .sh h2{font-size:30px}
.hr-sec .logos{padding-block:22px 18px}
.hr-sec .logos .in{padding-inline:0}
.hr-sec .logos ul{gap:18px}
.hr-sec .lg-tile{width:176px;height:84px}
.hr-sec .lg-tile img{width:150px;height:54px}
.hr-sec .marquee-track{animation-duration:52s}
.hr-sec .player{border-radius:var(--hr-radius-card)}
.hr-sec .player .vt{width:42px;height:42px}
.hr-sec .walk-cta{margin-top:24px}
.hr-sec .walk-cta p{font-size:16px}
.hr-sec .top img{height:32px}
.hr-sec .top nav{display:none}
.hr-sec .top .in{justify-content:space-between}
.hr-sec .top .btn{padding:10px 16px;font-size:14px}
.hr-sec .lead{font-size:16.5px}
.hr-sec .a-hero .in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:32px 44px}
.hr-sec .a-l{display:contents}
.hr-sec .a-copy{order:1}
.hr-sec .card{order:2;padding:22px}
.hr-sec .money{order:3}
.hr-sec .a-trust{order:4}
.hr-sec .a-hero .h1{font-size:31px}
.hr-sec .card h2{font-size:22px}
.hr-sec .opts{grid-template-columns:1fr}
.hr-sec .money{grid-template-columns:1fr}
.hr-sec .money div+div{padding-left:0;border-left:0;border-top:1px solid rgba(255,255,255,.16)}
.hr-sec .money div{padding:12px 0}
.hr-sec .hrow{align-items:flex-start;flex-wrap:wrap}
.hr-sec .hrow p{flex:1 1 130px}
}
.hr-sec .hr-page p,.hr-sec .hr-page li,.hr-sec .hr-page h3,.hr-sec .hr-page summary{text-wrap:pretty}
.hr-sec .hr-page h1,.hr-sec .hr-page h2{text-wrap:balance}
.hr-sec .eyebrow,.hr-sec .prog small,.hr-sec .zt6 small,.hr-sec .lab9{font-size:13px}
.hr-sec .lg-badge{font-size:12px}
.hr-sec .top .btn{min-height:44px}
.hr-sec .more{padding-block:10px}
.hr-sec .card,.hr-sec .player{border-radius:var(--hr-radius-lg)}
@container (max-width: 820px){
.hr-sec .card,.hr-sec .player{border-radius:var(--hr-radius-card)}
}
.hr-sec .ld-short{display:none}
@container (max-width: 820px){
.hr-sec .ld-full{display:none}
.hr-sec .ld-short{display:inline}
}
.hr-sec .sh{gap:14px}
.hr-sec .walk-cta{margin-top:40px}
@container (max-width: 820px){
.hr-sec .walk-cta{margin-top:28px;flex-direction:column;align-items:center;gap:14px}
.hr-sec .walk-cta .btn{width:100%;max-width:360px}
}
.hr-sec .d-hero{--rule:rgba(255,255,255,.18);position:relative;isolation:isolate;background:var(--hr-hero-bg);color:#dce6f5;overflow:hidden}
.hr-sec .d-bg{position:absolute;inset:0;z-index:-2;width:100%;height:100%;object-fit:cover;object-position:62% 40%;max-width:none}
.hr-sec .d-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.95) 0%,rgba(11,22,52,.87) 40%,rgba(13,27,62,.48) 68%,rgba(13,27,62,.28) 100%),linear-gradient(180deg,rgba(11,22,52,.2) 0%,rgba(11,22,52,0) 30%,rgba(11,22,52,.5) 100%)}
.hr-sec .d-hero .in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:64px 56px;align-items:center}
.hr-sec .d-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-sec .d-copy{display:flex;flex-direction:column;gap:16px}
.hr-sec .d-hero .h1{font-size:46px;color:var(--white);text-shadow:0 2px 18px rgba(0,0,0,.25)}
.hr-sec .d-hero .h1 em{color:var(--sky)}
.hr-sec .d-hero .lead{color:#e4ebf7}
.hr-sec .d-hero .more{color:var(--white)}
.hr-sec .d-hero .money{border-color:var(--rule)}
.hr-sec .d-hero .money div{color:#d3def0}
.hr-sec .d-hero .money div+div{border-left-color:var(--rule)}
.hr-sec .d-hero .money b{color:var(--white);white-space:nowrap}
.hr-sec .d-trust{display:flex;flex-direction:column;gap:14px}
.hr-sec .d-hero .tiles span{border:0}
.hr-sec .card h2{text-wrap:balance}
.hr-sec .d-cred{position:absolute;right:20px;bottom:14px;font-size:12.5px;font-weight:700;color:rgba(255,255,255,.82);background:rgba(11,22,52,.55);padding:5px 10px;border-radius:var(--hr-radius-pill)}
@container (max-width: 820px){
.hr-sec .d-hero .in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:150px 52px}
.hr-sec .d-l{display:contents}
.hr-sec .d-copy{order:1}
.hr-sec .d-hero .card{order:2}
.hr-sec .d-hero .money{order:3}
.hr-sec .d-trust{order:4}
.hr-sec .d-hero .h1{font-size:31px}
.hr-sec .d-bg{height:360px;object-position:55% 30%}
.hr-sec .d-hero::before{background:linear-gradient(180deg,rgba(11,22,52,.35) 0px,rgba(11,22,52,.75) 150px,rgba(11,22,52,.97) 330px,#0b1634 360px)}
.hr-sec .d-hero .money div+div{border-left:0;border-top:1px solid var(--rule)}
.hr-sec .d-cred{top:12px;bottom:auto;right:12px;font-size:12px}
}
@container (max-width: 820px){
.hr-sec .player .vt{width:44px;height:44px}
.hr-sec .player #walkBtn{right:calc(clamp(10px,1.6vw,18px) + 54px)}
}
.hr-sec .d-cred{font-size:13px}
@container (max-width: 820px){
.hr-sec .d-cred{font-size:12.5px}
}
.hr-sec .nw{white-space:nowrap}
.hr-sec .d-hero .eb{font-size:17px;font-weight:800;letter-spacing:.01em;color:var(--sky);line-height:1.3;margin:0}
.hr-sec .d-hero .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;color:#fff;text-wrap:balance;text-shadow:0 2px 18px rgba(0,0,0,.25);max-width:14em}
.hr-sec .d-hero .hl1 em{font-style:normal;color:var(--sky)}
.hr-sec .d-hero .d-copy .lead{max-width:34em}
.hr-sec .d-copy{gap:14px}
@container (max-width: 820px){
.hr-sec .d-hero .eb{font-size:15px}
.hr-sec .d-hero .hl1{font-size:34px;line-height:1.1}
}
.hr-sec .sx .eb{font-size:17px;font-weight:800;letter-spacing:.01em;line-height:1.3;margin:0}
.hr-sec .sx .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;text-wrap:balance;max-width:13em}
.hr-sec .sx .hl1 em{font-style:normal}
.hr-sec .sx .lead{max-width:34em}
.hr-sec .a-hero .eb{color:var(--sky)}
.hr-sec .a-hero .hl1{color:#fff}
.hr-sec .a-hero .hl1 em{color:var(--sky)}
.hr-sec .a-hero .lead{color:#e4ebf7}
.hr-sec .a-hero .tiles span{border:0}
@container (max-width: 820px){
.hr-sec .sx .eb{font-size:15px}
.hr-sec .sx .hl1{font-size:34px;line-height:1.1}
}
.hr-sec .l-hero{background:var(--white);color:var(--slate)}
.hr-sec .l-hero>.in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:60px 56px;align-items:center}
.hr-sec .l-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-sec .l-copy{display:flex;flex-direction:column;gap:14px}
.hr-sec .l-trust{display:flex;flex-direction:column;gap:14px}
.hr-sec .l-hero .eb{color:var(--blue)}
.hr-sec .l-hero .hl1{color:var(--navy)}
.hr-sec .l-hero .hl1 em{color:var(--blue)}
.hr-sec .l-hero .more{color:var(--blue)}
.hr-sec .l-hero .hrow p{color:var(--slate)}
.hr-sec .l-hero .hrow p b{color:var(--ink)}
.hr-sec .l-hero .rates{color:var(--slate)}
.hr-sec .l-hero .rates b{color:var(--ink)}
.hr-sec .l-hero .tiles span{border:1px solid var(--line)}
.hr-sec .l-hero .faces img{border-color:var(--white)}
.hr-sec .l-hero .card{box-shadow:0 22px 56px rgba(27,60,116,.16);border:1px solid var(--line)}
.hr-sec .l-pic{background:linear-gradient(180deg,var(--white) 0,var(--white) 18%,var(--tint) 18%,var(--tint) 100%)}
.hr-sec .l-pic .in{padding-bottom:56px}
.hr-sec .l-pic figure{max-width:1080px;margin-inline:auto}
@container (max-width: 900px){
.hr-sec .l-pic figure{max-width:620px}
}
.hr-sec .l-pic img{display:block;width:100%;height:auto;border-radius:var(--hr-radius-lg);box-shadow:0 1px 2px rgba(27,60,116,.06),0 24px 48px -16px rgba(27,60,116,.28)}
.hr-sec .l-pic figcaption{margin-top:16px;text-align:center;font-size:15px;color:var(--slate);text-wrap:balance}
@container (max-width: 820px){
.hr-sec .l-hero>.in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:32px 36px}
.hr-sec .l-l{display:contents}
.hr-sec .l-copy{order:1}
.hr-sec .l-hero .card{order:2}
.hr-sec .l-trust{order:3}
.hr-sec .l-pic .in{padding-bottom:40px}
.hr-sec .l-pic img{border-radius:var(--hr-radius-card)}
}
.hr-sec .q4 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-sec .f4{display:flex;align-items:center;gap:10px 28px;flex-wrap:wrap;margin-top:36px}
.hr-sec .go4{display:inline-flex;align-items:center;gap:8px;font-weight:800;font-size:17px;color:var(--blue);text-decoration:none;padding-block:10px}
.hr-sec .go4::after{content:"→"}
.hr-sec .go4:hover{text-decoration:underline}
.hr-sec .fn4{font-size:13.5px;color:#7a6a2a}
.hr-sec .r3a-grid{display:grid;grid-template-columns:minmax(0,1.45fr) minmax(0,.55fr);gap:48px;align-items:center}
.hr-sec .r3a-pic{margin:0}
.hr-sec .r3a-pic img{display:block;width:100%;height:auto}
.hr-sec .r3a-list{display:flex;flex-direction:column;gap:26px}
.hr-sec .r3a-list b{display:block;font-size:20px;font-weight:800;color:var(--ink)}
.hr-sec .r3a-list span{display:block;font-size:17px;line-height:1.5;margin-top:4px}
@container (max-width: 900px){
.hr-sec .r3a-grid{grid-template-columns:1fr;gap:26px}
.hr-sec .r3a-pic{max-width:620px}
.hr-sec .r3a-list{gap:20px}
}
.hr-sec .q5 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-sec .fn5{margin-top:30px;font-size:13.5px;color:#7a6a2a}
.hr-sec .s5b-grid{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);gap:56px;align-items:center}
.hr-sec .doc5{margin:0;background:#fff;border:1px solid var(--line);border-radius:var(--hr-radius-card);padding:30px 34px 26px;box-shadow:0 1px 2px rgba(27,60,116,.05),0 22px 44px -22px rgba(27,60,116,.25)}
.hr-sec .dsrc{font-size:13.5px;color:var(--hr-ink-faint);font-weight:700}
.hr-sec .dh{margin-top:16px;font-size:15px;font-weight:800;color:var(--ink)}
.hr-sec .doc5 blockquote{margin:10px 0 0;font-size:34px;line-height:1.25;font-weight:800;color:var(--navy);letter-spacing:-.015em;text-wrap:balance}
.hr-sec .doc5 figcaption{margin-top:22px;font-size:14.5px;color:var(--slate)}
.hr-sec .doc5 figcaption a{color:var(--blue);font-weight:700}
.hr-sec .s5b-list{display:flex;flex-direction:column;gap:22px}
.hr-sec .s5b-list b{display:block;font-size:19px;font-weight:800;color:var(--ink)}
.hr-sec .s5b-list span{display:block;font-size:17px;line-height:1.5;margin-top:3px}
@container (max-width: 900px){
.hr-sec .s5b-grid{grid-template-columns:1fr;gap:28px}
.hr-sec .doc5{padding:22px 20px;border-radius:16px}
.hr-sec .doc5 blockquote{font-size:25px}
}
.hr-sec .s6n{background:linear-gradient(135deg,var(--hr-hero-bg) 0%,#122652 100%);color:#c7d3ea}
.hr-sec .s6n .sh h2{color:#fff}
.hr-sec .s6n .sh h2 .hl{color:#8fb4ff}
.hr-sec .s6n .sh p.lead{color:#c7d3ea}
.hr-sec .s6n mark{background:rgba(255,215,90,.22);color:#ffe9a6;padding:1px 3px;border-radius:4px}
.hr-sec .s6n img{display:block;width:100%;height:auto;border-radius:var(--hr-radius-soft)}
.hr-sec .fn6{margin-top:30px;font-size:13.5px;color:#9fb0cf;max-width:90ch}
.hr-sec .s6c-lines{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:32px;margin-top:40px}
.hr-sec .s6c-lines b{display:block;font-size:18px;font-weight:800;color:#fff}
.hr-sec .s6c-lines span{display:block;font-size:16px;line-height:1.5;margin-top:5px;color:#dbe4f4}
@container (max-width: 900px){
.hr-sec .s6c-lines{grid-template-columns:1fr;gap:18px;margin-top:26px}
}
.hr-sec .desk2{margin:0 auto;max-width:1120px}
.hr-sec .desk2 img{border-radius:22px}
@container (max-width: 900px){
.hr-sec .desk2{max-width:520px}
.hr-sec .desk2 img{border-radius:16px}
}
.hr-sec .plain5{margin-top:14px;font-size:18px;font-weight:700;color:var(--ink)}
.hr-sec .q7 .ours{font-size:18px;line-height:1.55;color:var(--ink);font-weight:700}
.hr-sec .q7 .offer{font-size:18px;line-height:1.55;margin-top:8px}
.hr-sec .s7btn{margin-top:22px}
.hr-sec .fn7{margin-top:26px;font-size:13.5px;color:#7a6a2a}
.hr-sec .fn7 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit}
.hr-sec .ntc{display:grid;grid-template-columns:130px minmax(0,1fr) 300px;gap:36px;align-items:center;background:var(--tint);border-left:6px solid var(--navy);border-radius:4px var(--hr-radius-card) var(--hr-radius-card) 4px;padding:34px 36px}
.hr-sec .nd{text-align:center;border-right:1px solid #c9d6ec;padding-right:30px}
.hr-sec .nd b{display:block;font-size:64px;font-weight:900;color:var(--navy);line-height:1}
.hr-sec .nd span{display:block;font-size:16px;font-weight:800;color:var(--blue);margin-top:6px;white-space:nowrap}
.hr-sec .ntc h2{font-size:30px;font-weight:800;color:var(--navy);letter-spacing:-.015em;line-height:1.15}
.hr-sec .ntc h2 .hl{color:var(--blue)}
.hr-sec .ntc .lead{margin-top:8px;font-size:17px}
.hr-sec .ntc .ours{margin-top:12px;font-size:16.5px}
.hr-sec .nb .offer{font-size:16.5px;margin:0}
.hr-sec .nb .s7btn{margin-top:14px;width:100%}
@container (max-width: 900px){
.hr-sec .ntc{grid-template-columns:1fr;gap:18px;padding:26px 20px;border-radius:4px 16px 16px 4px}
.hr-sec .nd{text-align:left;border-right:0;padding-right:0;display:flex;align-items:baseline;gap:10px}
.hr-sec .nd b{font-size:44px}
.hr-sec .ntc h2{font-size:26px}
.hr-sec .nb .s7btn{max-width:360px}
}
.hr-sec .q8 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-sec .fn8{margin-top:28px;font-size:13.5px;color:#7a6a2a;max-width:90ch}
.hr-sec .q8 img{display:block;max-width:100%;height:auto}
.hr-sec .w8 .sh{margin-bottom:36px}
.hr-sec .wall{position:relative;display:flex;justify-content:center;align-items:flex-start;gap:34px;padding:44px 10px 10px}
.hr-sec .wall .rail{position:absolute;left:0;right:0;top:0;height:8px;border-radius:4px;background:linear-gradient(#cfd7e4,#b9c4d6)}
.hr-sec .fr{position:relative;display:flex;flex-direction:column;align-items:center;text-decoration:none;color:inherit}
.hr-sec .fr::before{content:"";position:absolute;top:-44px;left:50%;width:1.5px;height:44px;background:#9aa6ba}
.hr-sec .mat{display:block;background:#1f2937;padding:10px;border-radius:3px;box-shadow:0 18px 30px -10px rgba(13,27,62,.45)}
.hr-sec .mat img{background:#fff;border:12px solid #fff}
.hr-sec .fr-his .mat img,.hr-sec .fr-emr .mat img{width:200px}
.hr-sec .fr-wasa .mat img{width:250px}
.hr-sec .fr-abdm .mat img{width:170px}
.hr-sec .fr:hover .mat{transform:translateY(-3px);transition:transform .2s}
.hr-sec .plate{margin-top:14px;text-align:center;max-width:250px}
.hr-sec .plate b{display:block;font-size:15px;font-weight:800;color:var(--ink);line-height:1.3}
.hr-sec .plate i{display:block;font-style:normal;font-size:14px;color:var(--slate);margin-top:2px}
@container (max-width: 900px){
.hr-sec .wall{justify-content:flex-start;overflow-x:auto;scroll-snap-type:x mandatory;padding:44px 4px 12px;gap:22px}
.hr-sec .fr{scroll-snap-align:start;flex:none}
}
.hr-sec .cta8{display:flex;justify-content:center;align-items:center;gap:14px 24px;flex-wrap:wrap;margin-top:44px;text-align:center}
.hr-sec .cta8 p{font-size:18px;color:var(--slate);max-width:60ch;text-wrap:balance}
.hr-sec .lk8b{font-weight:800;font-size:17px;color:var(--blue);text-decoration:none;padding:12px 6px}
.hr-sec .lk8b:hover{text-decoration:underline}
.hr-sec .fn8.c{text-align:center;margin-inline:auto}
@container (max-width: 900px){
.hr-sec .cta8{flex-direction:column;margin-top:30px}
.hr-sec .cta8 .btn{width:100%;max-width:360px}
.hr-sec .cta8 p{font-size:16.5px}
}
.hr-sec .q9 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-sec .fn9{margin-top:26px;font-size:13.5px;color:#7a6a2a}
.hr-sec .acc9 details{border-bottom:1px solid var(--line)}
.hr-sec .acc9 details:first-child{border-top:1px solid var(--line)}
.hr-sec .acc9 summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;gap:20px;align-items:center;padding:20px 0;font-size:19px;font-weight:800;color:var(--ink);line-height:1.35}
.hr-sec .acc9 summary::-webkit-details-marker{display:none}
.hr-sec .acc9 summary::after{content:"+";font-size:26px;font-weight:600;color:var(--blue);flex:none;line-height:1}
.hr-sec .acc9 details[open] summary::after{content:"–"}
.hr-sec .acc9 summary:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-sec .acc9 p{font-size:17px;line-height:1.6;padding:0 40px 22px 0;max-width:70ch}
.hr-sec .acc9.one{max-width:820px;margin:0 auto}
.hr-sec .a9 .fn9{text-align:center}
@container (max-width: 900px){
.hr-sec .acc9 summary{font-size:17.5px;padding:17px 0}
.hr-sec .acc9 p{padding-right:0;font-size:16.5px}
}
.hr-sec .l10s .sh{margin-bottom:28px}
.hr-sec .zc{display:flex;justify-content:center}
.hr-sec .l10s .btn.big{font-size:18px;padding:19px 34px}
@container (max-width: 900px){
.hr-sec .l10s .btn.big{width:100%;max-width:360px;font-size:16.5px;padding:16px 18px}
}
.hr-sec .doc5 figcaption a{display:inline-block;padding-block:12px}
.hr-sec .proof5m{text-align:center;margin-top:40px}
.hr-sec .proof5m b{display:block;font-size:24px;font-weight:900;color:var(--navy);letter-spacing:-.01em}
.hr-sec .proof5m span{display:block;font-size:15px;color:var(--slate);margin-top:4px}
.hr-sec .hosp5{margin:40px 0 0;display:grid;grid-template-columns:320px minmax(0,1fr);gap:28px;align-items:center;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 1px 2px rgba(27,60,116,.05),0 18px 40px -22px rgba(27,60,116,.3)}
.hr-sec .hosp5 img{display:block;width:100%;height:100%;object-fit:cover;aspect-ratio:16/9}
.hr-sec .hosp5 figcaption{padding:20px 26px 20px 0;display:flex;flex-direction:column;gap:6px}
.hr-sec .hosp5 b{font-size:15px;font-weight:800;color:var(--blue)}
.hr-sec .hosp5 span{font-size:24px;font-weight:800;color:var(--ink);line-height:1.25;letter-spacing:-.01em}
.hr-sec .hosp5 a{color:var(--blue);font-weight:800;text-decoration:none;padding-block:8px;align-self:flex-start}
.hr-sec .ntc{grid-template-columns:130px minmax(0,1fr) 340px}
.hr-sec .nb{display:grid;grid-template-columns:92px minmax(0,1fr);gap:8px 16px;align-items:center}
.hr-sec .ck7{grid-row:span 2;width:92px;height:auto;border-radius:4px;box-shadow:0 10px 22px -8px rgba(27,60,116,.45);transform:rotate(-3deg)}
.hr-sec .nb .s7btn{grid-column:2}
@container (max-width: 900px){
.hr-sec .proof5m{margin-top:28px}
.hr-sec .proof5m b{font-size:20px}
.hr-sec .hosp5{grid-template-columns:1fr;gap:0}
.hr-sec .hosp5 figcaption{padding:18px 20px 20px}
.hr-sec .hosp5 span{font-size:20px}
.hr-sec .ntc{grid-template-columns:1fr}
.hr-sec .nb{grid-template-columns:76px minmax(0,1fr)}
.hr-sec .ck7{width:76px}
.hr-sec .nb .s7btn{grid-column:1/-1}
}
.hr-sec .hr-page p,.hr-sec .hr-page li,.hr-sec .hr-page figcaption,.hr-sec .r3a-list span,.hr-sec .s5b-list span,.hr-sec .s6c-lines span{text-wrap:pretty}
.hr-sec .plate b,.hr-sec .plate i{text-wrap:balance}
.hr-sec .tiles span{width:56px;height:56px;padding:5px}
.hr-sec .dot{font-style:normal}
.hr-sec .pbr{display:none}
.hr-sec .wall{display:grid;grid-auto-flow:column;grid-auto-columns:max-content;grid-template-rows:auto auto;justify-content:center;column-gap:34px;row-gap:0;clip-path:inset(0 -80px -90px -80px)}
.hr-sec .fr{display:grid;grid-row:span 2;grid-template-rows:subgrid;justify-items:center}
.hr-sec .fr::before{display:none}
.hr-sec .mat{position:relative;align-self:end}
.hr-sec .mat::before{content:"";position:absolute;bottom:100%;left:50%;width:1.5px;height:600px;background:#9aa6ba}
.hr-sec .plate{align-self:start;max-width:290px}
.hr-sec .plate .dot{font-weight:inherit}
.hr-sec .wbr{display:none}
@container (min-width: 901px) and (max-width: 1180px){
.hr-sec .plate .dot{display:none}
.hr-sec .plate .wbr{display:inline}
.hr-sec .wall{column-gap:22px}
.hr-sec .fr-his .mat img,.hr-sec .fr-emr .mat img{width:172px}
.hr-sec .fr-wasa .mat img{width:218px}
.hr-sec .fr-abdm .mat img{width:150px}
.hr-sec .plate{max-width:210px}
}
@container (max-width: 900px){
.hr-sec .wall{justify-content:start;overflow-x:auto;clip-path:none;column-gap:22px}
.hr-sec .small{font-size:14.5px}
.hr-sec .lg-label{font-size:14px}
.hr-sec .prog .lbl{font-size:14px}
.hr-sec .dsrc{font-size:14px}
.hr-sec .fn6{font-size:14px}
.hr-sec .proof5m .dot{display:none}
.hr-sec .proof5m .pbr{display:inline}
.hr-sec .doc5 figcaption .dot{display:none}
.hr-sec .doc5 figcaption a{display:block;padding-block:11px}
}
@container (min-width: 901px){
.hr-sec .r3a .f4{margin-top:0}
}
.hr-sec .ntc h2{max-width:none}
</style>

<div class="hr-sec">
<div class="hr-page">

  <!-- ===== Section 1 · Hero ===== -->
  <section class="l-hero sx">
    <div class="in">
      <div class="l-l">
        <div class="l-copy">
          <h1 class="eb">How Healthray keeps patient data safe</h1>
          <p class="hl1">Your patients' records stay <em>safe, private and yours</em>.</p>
          <p class="lead">Where is the data kept? Who can open it? What if something goes wrong? Below are the answers to what hospital owners ask us before they buy.</p>
        </div>
        <div class="l-trust">
          <div class="hrow">
            <div class="faces" aria-hidden="true"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt="" width="40" height="40"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Monil-Parmar-150x150.webp" alt="" width="40" height="40"><img src="<?php echo esc_url( $hr_media ); ?>2024/04/Dr.-Vimal-Dhaduk-150x150.webp" alt="" width="40" height="40"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Arpit-gajjar-150x150.webp" alt="" width="40" height="40"></div>
            <p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
          </div>
          <div class="hrow">
            <div class="tiles"><span><img src="<?php echo esc_url( $hr_media ); ?>2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="ABDM"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/03/iso-27001-healthray-150x150.webp" alt="ISO 27001"></span></div>
            <p><b>NABH certified, follows ABDM rules</b><br>NHA approved · ISO&nbsp;27001 data security</p>
          </div>
          <div class="rates"><span><b>4.8</b> <i class="stars">★★★★★</i> Google</span><span><b>4.8</b> <i class="stars">★★★★★</i> Capterra</span><span><b>5.0</b> <i class="stars">★★★★★</i> G2</span></div>
        </div>
      </div>
      <div class="card hf" id="a-form">
        <h2>See how Healthray keeps your patients' data safe, in a free demo</h2>
        <p>In a <span class="nw">30-minute</span> video call, we show your staff logins, who changed a bill, and how to download all your data.</p>
        <?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]' ); ?>
        <p class="small" style="text-align:center">The demo is free. You do not have to buy.</p>
      </div>
    </div>
    <div class="l-pic"><div class="in">
      <figure>
        <picture><source media="(max-width: 900px)" srcset="<?php echo esc_url( $hr_up ); ?>hero-m.webp"><img src="<?php echo esc_url( $hr_up ); ?>hero-wide.webp" alt="Healthray role settings for the front desk: view, edit and print are on, cancel is off, and deleting needs an OTP" width="1440" height="760" fetchpriority="high"></picture>
        <figcaption>A real Healthray screen. You choose what each staff member can do. Here the front desk needs an OTP to delete anything.</figcaption>
      </figure>
    </div></div>
  </section>

  <!-- ===== Section 2 · Logo strip (same as home page) ===== -->
  <section class="logos" aria-label="Hospitals using Healthray"><div class="in">
    <p class="lg-label">Hospitals and medical colleges that use Healthray</p>
    <div class="marquee"><div class="marquee-track" id="lgtrack">
      <ul id="lglist">
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>hzb-arogyam-multispeciality-hospital.webp" alt="HZB Arogyam Multispeciality Hospital, Hazaribagh, Jharkhand" width="1336" height="534" loading="lazy"></span><span class="lg-badge">150 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>vibrant-hospital.webp" alt="Vibrant Multispecialty Hospital, Vapi" width="1600" height="489" loading="lazy"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_media ); ?>2025/08/Shraddha-Arogya-Mandir.webp" alt="Shraddha Arogya Mandir, Vapi" width="900" height="270" loading="lazy"></span><span class="lg-badge">120+ beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>shri-manakula-vinayak-medical-college.webp" alt="Sri Manakula Vinayagar Medical College, Puducherry" width="502" height="170" loading="lazy"></span><span class="lg-badge mc">Medical college · 1,100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>parivar-super-speciality-hospital.webp" alt="Parivar Super Speciality Hospital, Madhya Pradesh" width="454" height="124" loading="lazy"></span><span class="lg-badge">140 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jeevan-rekha-hospital.webp" alt="Jeevan Rekha Hospital, West Bengal" width="525" height="150" loading="lazy"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>budha-baba-multispeciality-hospital.webp" alt="Budha Baba Multispecialty Hospital, Cuttack, Odisha" width="239" height="240" loading="lazy"></span><span class="lg-badge">130 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-medical-college.webp" alt="Heritage Medical College, Varanasi" width="401" height="150" loading="lazy"></span><span class="lg-badge mc">Medical college · 1,000 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>pims-multi-superspeciality-hospital.webp" alt="PIMS Multi-Superspeciality Hospital, Udaipur" width="1732" height="573" loading="lazy"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jj-plus-hospitals.webp" alt="JJ Plus Hospitals" width="298" height="60" loading="lazy"></span><span class="lg-badge">135 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jabalpur-hospital-research-center.webp" alt="Jabalpur Hospital &amp; Research Centre, Jabalpur, MP" width="541" height="176" loading="lazy"></span><span class="lg-badge">350 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_media ); ?>2025/08/Prabh-Aasra-Unified-Family.webp" alt="Prabh Aasra Charitable Hospital, Punjab" width="575" height="150" loading="lazy"></span><span class="lg-badge">120 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>heritage-hospital.webp" alt="Heritage Hospital, Noida" width="640" height="222" loading="lazy"></span><span class="lg-badge">100 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>universal-hospital.webp" alt="Universal Hospital, Surat" width="4573" height="880" loading="lazy"></span><span class="lg-badge">250 beds</span></li>
        <li><span class="lg-tile"><img src="<?php echo esc_url( $hr_logo ); ?>jupiter-hospital-group.webp" alt="Jupiter Hospital Group, Vadodara" width="220" height="220" loading="lazy"></span><span class="lg-badge">100 beds</span></li>
      </ul>
    </div></div>
  </div></section>

  <!-- ===== Section 8 · Our certificates ===== -->
  <section class="sec tint q8 w8" id="proof"><div class="in">
    <div class="sh c"><h2>Our certificates. <span class="hl">Open them and check.</span></h2><p class="lead">Checked by NABH, ABDM and an outside security company, not just by us.</p></div>
    <div class="wall"><span class="rail" aria-hidden="true"></span><a class="fr fr-his" href="https://nabh-portal-live.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/07/14171618/Healthray-HIS.pdf" target="_blank" rel="noopener"><span class="mat"><img src="<?php echo esc_url( $hr_up ); ?>cert-nabh-his.webp" alt="NABH - Hospital software (HIS) certificate: Advanced · valid till 16 Jun 2028" width="1000" height="1414" loading="lazy"></span>
        <span class="plate"><b>NABH · Hospital software (HIS)</b><i>Advanced · valid till 16 Jun 2028</i></span></a><a class="fr fr-emr" href="https://nabh-portal-live.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/07/14171430/Healthray-EMR.pdf" target="_blank" rel="noopener"><span class="mat"><img src="<?php echo esc_url( $hr_up ); ?>cert-nabh-emr.webp" alt="NABH - Patient records (EMR) certificate: Advanced · valid till 16 Jun 2028" width="1000" height="1414" loading="lazy"></span>
        <span class="plate"><b>NABH · Patient records (EMR)</b><i>Advanced · valid till 16 Jun 2028</i></span></a><a class="fr fr-wasa" href="https://nabh-portal-live.s3.ap-south-1.amazonaws.com/wp-content/uploads/2026/07/07125935/HealthRay.pdf" target="_blank" rel="noopener"><span class="mat"><img src="<?php echo esc_url( $hr_up ); ?>cert-wasa.webp" alt="Security test - Oxygen Consulting certificate: All problems fixed · tested Jun 2026" width="1000" height="854" loading="lazy"></span>
        <span class="plate"><b>Security test<em class="dot"> · </em><br class="wbr">Oxygen Consulting</b><i>All problems fixed<em class="dot"> · </em><br class="wbr">tested Jun 2026</i></span></a><a class="fr fr-abdm" href="https://abdm.gov.in/our-partners" target="_blank" rel="noopener"><span class="mat"><img src="<?php echo esc_url( $hr_media ); ?>2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="ABDM - Approved for ABHA (M1, M2, M3) certificate: Since Aug 2023" width="234" height="200" loading="lazy"></span>
        <span class="plate"><b>ABDM · Approved for ABHA (M1, M2, M3)</b><i>Since Aug 2023</i></span></a></div>
    <p class="proof5m"><b>5M+ patient records on Healthray<i class="dot"> · </i><br class="pbr">0 data leaks</b><span>since we started</span></p>
    <div class="cta8"><p>Your IT person can check all of this with us, live.</p><a class="btn" href="#a-form">Book a free demo</a></div>
  </div></section>

  <!-- ===== Section 4 · If something goes wrong ===== -->
  <section class="sec q4 r3a" id="bad"><div class="in">
    <div class="sh"><h2>If something goes wrong, <span class="hl">your counters keep working</span></h2><p class="lead">Four things that can go wrong, and what happens next.</p></div>
    <div class="r3a-grid">
      <figure class="r3a-pic"><picture><source media="(max-width: 900px)" srcset="<?php echo esc_url( $hr_up ); ?>s4-scenem.webp"><img src="<?php echo esc_url( $hr_up ); ?>s4-scene.webp" alt="A Healthray bill on the counter computer, and a phone with its hotspot turned on" width="1240" height="850" loading="lazy"></picture></figure>
      <ul class="r3a-list"><li><b>Internet stops</b><span>Turn on a phone hotspot and keep billing.</span></li><li><b>Computer breaks</b><span>Log in from another computer. Nothing is lost.</span></li><li><b>Our server stops</b><span>A second server starts working in its place.</span></li><li><b>Hacker attack or crash</b><span>Your data comes back from a backup kept at another place.</span></li></ul>
    </div>
    <div class="f4"><a class="go4" href="#a-form">See it in your demo</a></div>
  </div></section>

  <!-- ===== Section 5 · Where your data is kept ===== -->
  <section class="sec tint q5 s5b" id="data"><div class="in">
    <div class="sh"><h2>Where your data is kept, and <span class="hl">who can open it</span></h2><p class="lead">Four things we promise about your patients' data.</p></div>
    <div class="s5b-grid">
      <figure class="doc5">
        <p class="dh">8. Confidentiality</p>
        <blockquote>We will not sell, share, or rent your personal information to any third party.</blockquote>
        <p class="plain5">We never sell your data to anyone.</p>
        <figcaption>Healthray privacy policy, part 8<i class="dot"> · </i><a href="https://healthray.com/privacy-policy/">healthray.com/privacy-policy</a></figcaption>
      </figure>
      <ul class="s5b-list"><li><b>Kept in India</b><span>Online, on servers in India, or on a server inside your hospital.</span></li><li><b>Locked all the time</b><span>Locked so no one else can read it, when it is saved and when it is sent.</span></li><li><b>Opened only when you ask</b><span>Our support team opens it only to help you, and we note down every time.</span></li><li><b>Never sold, always yours</b><span>If you leave, you get all of it back within 30 days.</span></li></ul>
    </div>
    <figure class="hosp5"><img src="<?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir.webp" alt="Shraddha Arogya Mandir, Vapi, a hospital that uses Healthray" width="2507" height="1412" loading="lazy">
      <figcaption><b>Shraddha Arogya Mandir, Vapi</b><span>Moved 25 years of paper records into Healthray.</span><a href="https://healthray.com/case-studies/">Read their story</a></figcaption></figure>
  </div></section>

  <!-- ===== Section 6 · Each person sees only their part ===== -->
  <section class="sec s6n s6c" id="staff"><div class="in">
    <div class="sh"><h2>Each person on your staff sees <span class="hl">only their own work</span></h2><p class="lead">And you can always see who did what.</p></div>
    <figure class="desk2"><picture><source media="(max-width: 900px)" srcset="<?php echo esc_url( $hr_up ); ?>s6s-v1-m.webp"><img src="<?php echo esc_url( $hr_up ); ?>s6s-v1.webp" alt="One staff member, Imran Shaikh, in three Healthray screens: his own mobile login, the Billing role that opens only billing, and the activity log of his changes" width="1120" height="614" loading="lazy"></picture></figure>
    <div class="s6c-lines"><div><b>Own login for everyone</b><span>Each person logs in with their own mobile number. No shared passwords.</span></div><div><b>You decide who opens what</b><span>Choose what front desk, billing and lab staff can open.</span></div><div><b>A record of every change</b><span>See who made, changed or deleted a bill, and when.</span></div><div><b>Someone leaves? Stop their login</b><span>One click, and they cannot log in.</span></div></div>
    <p class="fn6">Pictures: real Healthray screens. Names are examples.</p>
  </div></section>

  <!-- ===== Section 7 · Get ready for the DPDP Act ===== -->
  <section class="sec q7 g7c" id="law"><div class="in">
    <div class="ntc">
      <div class="nd"><b>13</b><span>May 2027</span></div>
      <div class="nt">
        <h2>Get ready for <span class="hl">India's new data law (DPDP Act)</span></h2>
        <p class="lead">From 13 May 2027, this new law makes your hospital responsible for patients' data.</p>
        <p class="ours">Our part: we tell you within 24 hours if anything goes wrong with your data.</p>
      </div>
      <div class="nb"><img class="ck7" src="<?php echo esc_url( $hr_up ); ?>checklist-cover.webp" alt="Cover of the free DPDP Act checklist for hospitals" width="420" height="594" loading="lazy"><p class="offer">We wrote your part on one page: a free checklist.</p><a class="btn s7btn" id="s7-checklist" href="<?php echo esc_url( $hr_up ); ?>healthray-dpdp-checklist-for-hospitals.pdf" download target="_blank" rel="noopener">Get the free checklist</a></div>
    </div>
  </div></section>

  <!-- ===== Section 9 · Questions hospital owners ask us (same list as the FAQPage schema) ===== -->
  <section class="sec tint q9 a9" id="faq"><div class="in">
    <div class="sh c"><h2>Questions <span class="hl">hospital owners ask us</span></h2><p class="lead">Short answers. Ask anything else in your free demo.</p></div>
    <div class="acc9 one hr-fq-list"><?php foreach ( $hr_faq as $i => $item ) : ?><details name="hr-sec-faq"<?php echo 0 === $i ? ' open' : ''; ?>><summary><?php echo esc_html( $item['q'] ); ?></summary><p><?php echo esc_html( $item['a'] ); ?></p></details><?php endforeach; ?></div>
  </div></section>

  <!-- ===== Section 10 · Last call ===== -->
  <section class="sec l10s z1" id="book"><div class="in">
    <div class="sh c"><h2>Bring your IT person <span class="hl">to the demo</span></h2><p class="lead">Ask every question you have about your patients' data. We answer them on screen.</p></div>
    <div class="zc"><a class="btn big" href="#a-form">Book my free demo</a></div>
  </div></section>

</div>
</div><!-- /.hr-sec -->

<script id="hr-sec-js">
/* Healthray: Security page (temp-security.php). No jQuery. The lead form is the normal CF7 NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,form:'security_demo'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- DPDP checklist download */
  var ck=document.getElementById('s7-checklist');
  if(ck)ck.addEventListener('click',function(){pushEvent('security_checklist_download');});
  /* ---- certificate opened (NABH / security test / ABDM) */
  [].forEach.call(document.querySelectorAll('.wall .fr'),function(a){a.addEventListener('click',function(){
    var t=a.querySelector('.plate b');pushEvent('security_certificate_open',{certificate:t?t.textContent.replace(/\s+/g,' ').trim():''});});});

  /* ---- FAQ: only one answer open at a time (first one open on load). name="" does this in new browsers; this covers older ones */
  var faqs=document.querySelectorAll('.acc9 details');
  [].forEach.call(faqs,function(d){d.addEventListener('toggle',function(){
    if(d.open)[].forEach.call(faqs,function(o){if(o!==d&&o.open)o.open=false;});});});

  // logo strip: bed icon on every chip, then a hidden copy so the strip loops without a gap
  var bed='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  var list=document.getElementById('lglist');
  if(list){
    list.querySelectorAll('.lg-badge').forEach(function(b){ b.insertAdjacentHTML('afterbegin',bed); });
    var copy=list.cloneNode(true); copy.removeAttribute('id'); copy.setAttribute('aria-hidden','true');
    copy.querySelectorAll('img').forEach(function(i){ i.alt=''; });
    document.getElementById('lgtrack').appendChild(copy);
  }
})();
</script>
