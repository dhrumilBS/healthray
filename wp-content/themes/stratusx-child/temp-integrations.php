<?php
/**
 * Template Name: Healthray - Integrations
 * Template Post Type: page
 *
 * Page:   /integrations/ (page 82868) "What Healthray works with" (menu: Build Trust > Integrations). Organic SEO page: indexed.
 * Source: marketing's package "healthray-integrations-wordpress" (1 Dec 2026). Words, pictures and spacing are approved: do not change.
 * CSS/JS: inline in this file (<style> at the top, <script> at the bottom) so the page is managed in one file.
 *         base.php prints <head> before this file runs, so the package's own get_header()/wp_enqueue_scripts/wp_head
 *         lines were removed. Mulish already loads site-wide.
 * Images: media library uploads/2026/12 for the photos, tiles, PM-JAY logo and app icons; existing faces, badges,
 *         ABDM/ABHA logos and Shraddha/Prabh logos in the media library; other hospital logos in assets/ppc-hims/.
 *         WhatsApp, Gmail, UPI, Razorpay, TallyPrime and the Healthray logo are inline SVG code in this file.
 * Form:   NEW LEAD FORM (CF7 9a13f7a) shown as it is in the hero card, same as the home page and other landing pages.
 * SEO:    title and description are set in Yoast for this page.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

$hr_up    = 'https://healthray.com/wp-content/uploads/2026/12/';            // photos and tiles made for this page
$hr_media = 'https://healthray.com/wp-content/uploads/';                    // existing faces, badges, logos
$hr_logo  = get_stylesheet_directory_uri() . '/assets/ppc-hims/';           // hospital logos used across the site
?>
<style id="hr-int-css">
.hr-int{--hr-sticky:127px}@media (max-width:1024px){.hr-int{--hr-sticky:104px}}
/* Healthray: Integrations page ("What Healthray works with"). Every rule is scoped under .hr-int so it does not touch the theme.
   Built 2026.12.01 from the approved page. Do not edit by hand without telling marketing: the design was approved section by section. */

/* theme guard: stop common theme / Bootstrap rules from leaking into the page */
.hr-int :where(h1,h2,h3,h4,h5,h6){font-family:inherit;text-transform:none;font-style:normal;text-shadow:none;margin:0}
.hr-int :where(p,li,span,small,b,strong,label,figcaption,blockquote,summary,details,i,em){font-family:inherit;text-transform:none}
.hr-int :where(h1,h2,h3,h4,h5,h6){color:inherit;line-height:inherit;letter-spacing:inherit;padding:0;border:0;background:none}
.hr-int :where(p,li,span,label,summary,dd,dt){font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit;font-weight:inherit;margin:0}
.hr-int :where(img,video,svg,picture){border:0;border-radius:0;box-shadow:none;max-width:100%;padding:0;background:none}
.hr-int :where(figure,section,article,blockquote){margin:0;padding:0;border:0}
.hr-int :where(ul,ol){margin:0;padding:0;list-style:none}
.hr-int :where(summary){display:block}
.hr-int :where(button,input,select,textarea){font-family:inherit;text-transform:none;letter-spacing:normal;height:auto;line-height:normal;box-shadow:none;margin:0}
.hr-int :where(a,button){text-shadow:none;text-transform:none}
.hr-int :where(details){border:0;padding:0;margin:0}
.hr-int .card{border:0}
.hr-int .lead{font-weight:400}
.hr-int .btn{letter-spacing:normal;text-transform:none;box-shadow:none;border:0;white-space:normal;height:auto}
.hr-int .btn,.hr-int .btn:hover,.hr-int .btn:focus,.hr-int .btn:visited{color:#fff}
.hr-int .in{opacity:1}
.hr-int section[id],.hr-int #a-form{scroll-margin-top:var(--hr-sticky,24px)}
.hr-int .err{background:#fdecec;color:#9b1c1c;border-radius:var(--hr-radius-sm);padding:10px 14px;font-size:14.5px;font-weight:700;margin-bottom:12px}

.hr-int{--ink:var(--hr-hero-bg); --navy:var(--hr-primary-color); --blue:var(--hr-blue); --blue-d:var(--hr-blue-dark); --sky:#8ec0ff;
  --tint:var(--brand-tint); --slate:var(--hr-ink-soft); --line:#d8e2f2; --white:#ffffff; --star:#f5a623;
  --font: var(--hr-font);
  color-scheme:light;}
.hr-int,.hr-int *{box-sizing:border-box}
.hr-int [hidden]{display:none!important}
.hr-int{background:var(--white);color:var(--slate);font-family:var(--font);font-size:16px;line-height:1.5}
.hr-int p,.hr-int h1,.hr-int h2,.hr-int h3,.hr-int ul,.hr-int ol,.hr-int figure,.hr-int blockquote{margin:0;padding:0}
.hr-int ul,.hr-int ol{list-style:none}
.hr-int button,.hr-int input{font-family:inherit}
.hr-int .hr-page{container-type:inline-size}
.hr-int .in{max-width:1200px;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
.hr-int button:focus-visible,.hr-int input:focus-visible,.hr-int a:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-int .top{background:var(--white);border-bottom:1px solid #e8eef8}
.hr-int .top .in{display:flex;align-items:center;gap:24px;padding-block:12px}
.hr-int .top img{height:38px;width:auto;display:block}
.hr-int .top nav{flex:1;display:flex;gap:4px;font-size:15px;font-weight:700;color:var(--navy)}
.hr-int .top nav span{padding:8px 10px}
.hr-int .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--blue);color:var(--white);font-weight:800;text-decoration:none;border:0;border-radius:var(--hr-radius-md);padding:15px 26px;font-size:16px;cursor:pointer;line-height:1.2;min-height:48px}
.hr-int .btn:hover{background:var(--blue-d)}
.hr-int .top .btn{border-radius:var(--hr-radius-pill);padding:11px 20px;font-size:14.5px;min-height:42px}
.hr-int .h1{font-weight:800;letter-spacing:-.02em;line-height:1.1;text-wrap:balance}
.hr-int .h1 em{font-style:normal}
.hr-int .lead{font-size:18px;line-height:1.55}
.hr-int .faces{display:flex;flex:none}
.hr-int .faces img{width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--white);background:var(--white)}
.hr-int .faces img+img{margin-left:-10px}
.hr-int .tiles{display:flex;gap:8px;flex:none}
.hr-int .tiles span{width:46px;height:46px;border-radius:var(--hr-radius-sm);background:var(--white);display:grid;place-items:center;padding:6px}
.hr-int .tiles img{max-width:100%;max-height:100%;display:block}
.hr-int .stars{color:var(--star);font-style:normal;letter-spacing:1px}
.hr-int .chosen{display:flex;align-items:center;justify-content:space-between;gap:10px;background:var(--tint);border-radius:var(--hr-radius-sm);padding:10px 14px;font-size:14.5px;font-weight:700;color:var(--navy)}
.hr-int .chosen button{border:0;background:none;color:var(--blue);font-weight:700;font-size:14px;cursor:pointer;text-decoration:underline;min-height:32px}
.hr-int .done{background:#eaf7ef;color:#14532d;border-radius:var(--hr-radius-md);padding:16px;font-weight:700;font-size:15px}
.hr-int .small{font-size:13.5px}
.hr-int .more{display:inline-flex;align-items:center;gap:8px;font-weight:800;font-size:16px;text-decoration:none}
.hr-int .more::after{content:"↓";font-size:18px}
.hr-int .a-hero{background:linear-gradient(135deg,var(--hr-hero-bg) 0%,#122652 60%,var(--hr-primary-color) 120%);color:#dce6f5}
.hr-int .a-hero .in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:60px 72px;align-items:center}
.hr-int .a-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-int .a-copy{display:flex;flex-direction:column;gap:16px}
.hr-int .a-hero .h1{font-size:48px;color:var(--white)}
.hr-int .a-hero .h1 em{color:var(--sky)}
.hr-int .a-hero .more{color:var(--white)}
.hr-int .money{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid rgba(255,255,255,.16);border-bottom:1px solid rgba(255,255,255,.16)}
.hr-int .money div{padding:16px 16px 16px 0;font-size:14px;line-height:1.45;color:#c8d5ea}
.hr-int .money div+div{padding-left:16px;border-left:1px solid rgba(255,255,255,.16)}
.hr-int .money b{display:block;font-size:26px;font-weight:900;color:var(--white);letter-spacing:-.02em;line-height:1.15;font-variant-numeric:tabular-nums}
.hr-int .a-trust{display:flex;flex-direction:column;gap:14px}
.hr-int .hrow{display:flex;align-items:center;gap:14px}
.hr-int .hrow p{font-size:15px;color:#dce6f5;min-width:0}
.hr-int .hrow p b{color:var(--white)}
.hr-int .rates{display:flex;flex-wrap:wrap;gap:8px 22px;font-size:14.5px;color:#dce6f5}
.hr-int .rates b{color:var(--white)}
.hr-int .card{background:var(--white);border-radius:20px;padding:28px;color:var(--slate);box-shadow:0 24px 60px rgba(5,12,32,.35);display:flex;flex-direction:column;gap:14px;min-width:0}
.hr-int .card h2{font-size:26px;font-weight:800;color:var(--ink);letter-spacing:-.01em}
.hr-int .prog{display:flex;align-items:center;gap:12px}
.hr-int .prog small{font-size:12px;font-weight:800;letter-spacing:.08em;color:var(--blue);white-space:nowrap}
.hr-int .prog div{flex:1;height:5px;background:var(--tint);border-radius:9px;overflow:hidden}
.hr-int .prog i{display:block;height:100%;width:50%;background:var(--blue);border-radius:9px}
.hr-int .q{font-size:18px;font-weight:800;color:var(--ink)}
.hr-int .opts{display:grid;grid-template-columns:1fr 1fr;gap:9px}
.hr-int .opts button{display:flex;justify-content:space-between;align-items:center;width:100%;text-align:left;border:1.5px solid var(--line);background:var(--white);border-radius:var(--hr-radius-md);padding:14px 16px;font-size:16px;font-weight:700;color:var(--ink);cursor:pointer;min-height:52px}
.hr-int .opts button::after{content:"›";font-size:22px;line-height:1;color:var(--blue)}
.hr-int .opts button:hover{border-color:var(--blue);background:var(--tint)}
.hr-int .opts button.wide{grid-column:1/-1;border-style:dashed;font-weight:600;color:var(--slate)}
.hr-int .s2{display:flex;flex-direction:column;gap:12px}
.hr-int .sec{padding-block:76px}
.hr-int .sec.tint{background:var(--tint)}
.hr-int .sh{display:flex;flex-direction:column;gap:12px;margin-bottom:40px;max-width:780px}
.hr-int .sh.c{margin-inline:auto;text-align:center;align-items:center}
.hr-int .eyebrow{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--blue)}
.hr-int .sh h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;text-wrap:balance}
.hr-int .sh h2 .hl{color:var(--blue)}
.hr-int .sh p.lead{max-width:62ch}
.hr-int .logos{padding-block:26px 24px;border-bottom:1px solid var(--line);background:var(--white)}
.hr-int .lg-label{font-size:13px;font-weight:700;color:var(--hr-ink-faint);text-align:center;margin-bottom:8px}
.hr-int .marquee{overflow:hidden;padding-top:14px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent);mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent)}
.hr-int .marquee-track{display:flex;width:max-content;animation:hr-int-logoscroll 70s linear infinite}
.hr-int .marquee:hover .marquee-track{animation-play-state:paused}
@keyframes hr-int-logoscroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.hr-int .logos ul{display:flex;align-items:center;gap:24px;padding:0 24px 0 0;flex:0 0 auto}
.hr-int .logos li{position:relative;flex:0 0 auto}
.hr-int .lg-tile{width:200px;height:94px;padding:0 12px;overflow:hidden;border:1px solid var(--line);border-radius:var(--hr-radius-soft);background:var(--white);display:grid;place-items:center;transition:border-color .2s,box-shadow .2s}
.hr-int .logos li:hover .lg-tile{border-color:#c5d6f2;box-shadow:var(--hr-shadow-sm)}
.hr-int .lg-tile img{width:168px;height:62px;max-width:none;object-fit:contain;display:block}
.hr-int .lg-badge{position:absolute;top:-11px;left:50%;transform:translateX(-50%);display:inline-flex;align-items:center;gap:5px;white-space:nowrap;background:rgba(239,244,255,.82);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);border:1px solid #c5d6f2;color:var(--navy);font-size:11px;font-weight:700;border-radius:30px;padding:4px 9px 4px 7px;box-shadow:var(--hr-shadow-xs)}
.hr-int .lg-badge svg{width:13px;height:13px;color:var(--blue);opacity:.8;flex:none}
.hr-int .lg-badge.mc{background:var(--blue);color:var(--white);font-size:11.5px;font-weight:800;border:0;box-shadow:0 0 0 3px var(--white);-webkit-backdrop-filter:none;backdrop-filter:none}
.hr-int .lg-badge.mc svg{color:var(--white);opacity:1}
@media (prefers-reduced-motion: reduce){
.hr-int .marquee{overflow-x:auto;-webkit-mask-image:none;mask-image:none}
.hr-int .marquee-track{animation:none}
.hr-int .logos ul[aria-hidden]{display:none}
}
.hr-int .player{position:relative;max-width:1180px;margin-inline:auto;overflow:hidden;border-radius:28px;background:linear-gradient(160deg,#e6eefc 0%,#d9e5fa 100%);box-shadow:0 1px 2px rgba(27,60,116,.06),0 24px 48px -16px rgba(27,60,116,.28)}
.hr-int .player-screen{position:relative;aspect-ratio:16/9;overflow:hidden;background:#f4f7fd}
.hr-int .player-poster,.hr-int .player-screen video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.hr-int .player-screen video{opacity:0;transition:opacity .5s cubic-bezier(.2,.7,.2,1)}
.hr-int .player.is-ready .player-screen video{opacity:1}
.hr-int .player .vt{position:absolute;z-index:2;left:clamp(10px,1.6vw,18px);bottom:clamp(10px,1.6vw,18px);width:48px;height:48px;padding:0;border-radius:50%;border:0;cursor:pointer;display:grid;place-items:center;color:var(--white);background:rgba(13,27,62,.82);box-shadow:0 6px 16px rgba(13,27,62,.25);transition:background-color .2s,opacity .2s,transform .2s}
.hr-int .player .vt:hover{background:var(--navy)}
.hr-int .player .vt:active{transform:scale(.94)}
.hr-int .player .vt svg{width:18px;height:18px;fill:currentColor}
.hr-int .player #walkBtn{left:auto;right:calc(clamp(10px,1.6vw,18px) + 58px)}
.hr-int .player .vt-fs{left:auto;right:clamp(10px,1.6vw,18px)}
.hr-int .player .vt-fs svg{width:20px;height:20px;fill:none}
.hr-int .player.is-playing .i-play,.hr-int .player:not(.is-playing) .i-pause{display:none}
.hr-int .walk-cta{display:flex;justify-content:center;align-items:center;gap:14px 22px;flex-wrap:wrap;margin-top:34px;text-align:center}
.hr-int .walk-cta p{font-size:17px}
.hr-int .walk-cta p b{color:var(--navy)}
@container (max-width: 820px){
.hr-int .sec{padding-block:44px}
.hr-int .sh{margin-bottom:24px}
.hr-int .sh h2{font-size:30px}
.hr-int .logos{padding-block:22px 18px}
.hr-int .logos .in{padding-inline:0}
.hr-int .logos ul{gap:18px}
.hr-int .lg-tile{width:176px;height:84px}
.hr-int .lg-tile img{width:150px;height:54px}
.hr-int .marquee-track{animation-duration:52s}
.hr-int .player{border-radius:var(--hr-radius-card)}
.hr-int .player .vt{width:42px;height:42px}
.hr-int .walk-cta{margin-top:24px}
.hr-int .walk-cta p{font-size:16px}
.hr-int .top img{height:32px}
.hr-int .top nav{display:none}
.hr-int .top .in{justify-content:space-between}
.hr-int .top .btn{padding:10px 16px;font-size:14px}
.hr-int .lead{font-size:16.5px}
.hr-int .a-hero .in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:32px 44px}
.hr-int .a-l{display:contents}
.hr-int .a-copy{order:1}
.hr-int .card{order:2;padding:22px}
.hr-int .money{order:3}
.hr-int .a-trust{order:4}
.hr-int .a-hero .h1{font-size:31px}
.hr-int .card h2{font-size:22px}
.hr-int .opts{grid-template-columns:1fr}
.hr-int .money{grid-template-columns:1fr}
.hr-int .money div+div{padding-left:0;border-left:0;border-top:1px solid rgba(255,255,255,.16)}
.hr-int .money div{padding:12px 0}
.hr-int .hrow{align-items:flex-start;flex-wrap:wrap}
.hr-int .hrow p{flex:1 1 130px}
}
.hr-int .hr-page p,.hr-int .hr-page li,.hr-int .hr-page h3,.hr-int .hr-page summary{text-wrap:pretty}
.hr-int .hr-page h1,.hr-int .hr-page h2{text-wrap:balance}
.hr-int .eyebrow,.hr-int .prog small,.hr-int .zt6 small,.hr-int .lab9{font-size:13px}
.hr-int .lg-badge{font-size:12px}
.hr-int .top .btn{min-height:44px}
.hr-int .more{padding-block:10px}
.hr-int .card,.hr-int .player{border-radius:var(--hr-radius-lg)}
@container (max-width: 820px){
.hr-int .card,.hr-int .player{border-radius:var(--hr-radius-card)}
}
.hr-int .ld-short{display:none}
@container (max-width: 820px){
.hr-int .ld-full{display:none}
.hr-int .ld-short{display:inline}
}
.hr-int .sh{gap:14px}
.hr-int .walk-cta{margin-top:40px}
@container (max-width: 820px){
.hr-int .walk-cta{margin-top:28px;flex-direction:column;align-items:center;gap:14px}
.hr-int .walk-cta .btn{width:100%;max-width:360px}
}
.hr-int .d-hero{--rule:rgba(255,255,255,.18);position:relative;isolation:isolate;background:var(--hr-hero-bg);color:#dce6f5;overflow:hidden}
.hr-int .d-bg{position:absolute;inset:0;z-index:-2;width:100%;height:100%;object-fit:cover;object-position:62% 40%;max-width:none}
.hr-int .d-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.95) 0%,rgba(11,22,52,.87) 40%,rgba(13,27,62,.48) 68%,rgba(13,27,62,.28) 100%),linear-gradient(180deg,rgba(11,22,52,.2) 0%,rgba(11,22,52,0) 30%,rgba(11,22,52,.5) 100%)}
.hr-int .d-hero .in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:64px 56px;align-items:center}
.hr-int .d-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-int .d-copy{display:flex;flex-direction:column;gap:16px}
.hr-int .d-hero .h1{font-size:46px;color:var(--white);text-shadow:0 2px 18px rgba(0,0,0,.25)}
.hr-int .d-hero .h1 em{color:var(--sky)}
.hr-int .d-hero .lead{color:#e4ebf7}
.hr-int .d-hero .more{color:var(--white)}
.hr-int .d-hero .money{border-color:var(--rule)}
.hr-int .d-hero .money div{color:#d3def0}
.hr-int .d-hero .money div+div{border-left-color:var(--rule)}
.hr-int .d-hero .money b{color:var(--white);white-space:nowrap}
.hr-int .d-trust{display:flex;flex-direction:column;gap:14px}
.hr-int .d-hero .tiles span{border:0}
.hr-int .card h2{text-wrap:balance}
.hr-int .d-cred{position:absolute;right:20px;bottom:14px;font-size:12.5px;font-weight:700;color:rgba(255,255,255,.82);background:rgba(11,22,52,.55);padding:5px 10px;border-radius:var(--hr-radius-pill)}
@container (max-width: 820px){
.hr-int .d-hero .in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:150px 52px}
.hr-int .d-l{display:contents}
.hr-int .d-copy{order:1}
.hr-int .d-hero .card{order:2}
.hr-int .d-hero .money{order:3}
.hr-int .d-trust{order:4}
.hr-int .d-hero .h1{font-size:31px}
.hr-int .d-bg{height:360px;object-position:55% 30%}
.hr-int .d-hero::before{background:linear-gradient(180deg,rgba(11,22,52,.35) 0px,rgba(11,22,52,.75) 150px,rgba(11,22,52,.97) 330px,#0b1634 360px)}
.hr-int .d-hero .money div+div{border-left:0;border-top:1px solid var(--rule)}
.hr-int .d-cred{top:12px;bottom:auto;right:12px;font-size:12px}
}
@container (max-width: 820px){
.hr-int .player .vt{width:44px;height:44px}
.hr-int .player #walkBtn{right:calc(clamp(10px,1.6vw,18px) + 54px)}
}
.hr-int .d-cred{font-size:13px}
@container (max-width: 820px){
.hr-int .d-cred{font-size:12.5px}
}
.hr-int .nw{white-space:nowrap}
.hr-int .d-hero .eb{font-size:17px;font-weight:800;letter-spacing:.01em;color:var(--sky);line-height:1.3;margin:0}
.hr-int .d-hero .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;color:#fff;text-wrap:balance;text-shadow:0 2px 18px rgba(0,0,0,.25);max-width:14em}
.hr-int .d-hero .hl1 em{font-style:normal;color:var(--sky)}
.hr-int .d-hero .d-copy .lead{max-width:34em}
.hr-int .d-copy{gap:14px}
@container (max-width: 820px){
.hr-int .d-hero .eb{font-size:15px}
.hr-int .d-hero .hl1{font-size:34px;line-height:1.1}
}
.hr-int .sx .eb{font-size:17px;font-weight:800;letter-spacing:.01em;line-height:1.3;margin:0}
.hr-int .sx .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;text-wrap:balance;max-width:13em}
.hr-int .sx .hl1 em{font-style:normal}
.hr-int .sx .lead{max-width:34em}
.hr-int .a-hero .eb{color:var(--sky)}
.hr-int .a-hero .hl1{color:#fff}
.hr-int .a-hero .hl1 em{color:var(--sky)}
.hr-int .a-hero .lead{color:#e4ebf7}
.hr-int .a-hero .tiles span{border:0}
@container (max-width: 820px){
.hr-int .sx .eb{font-size:15px}
.hr-int .sx .hl1{font-size:34px;line-height:1.1}
}
.hr-int .l-hero{background:var(--white);color:var(--slate)}
.hr-int .l-hero>.in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:56px;padding-block:60px 56px;align-items:center}
.hr-int .l-l{display:flex;flex-direction:column;gap:26px;min-width:0}
.hr-int .l-copy{display:flex;flex-direction:column;gap:14px}
.hr-int .l-trust{display:flex;flex-direction:column;gap:14px}
.hr-int .l-hero .eb{color:var(--blue)}
.hr-int .l-hero .hl1{color:var(--navy)}
.hr-int .l-hero .hl1 em{color:var(--blue)}
.hr-int .l-hero .more{color:var(--blue)}
.hr-int .l-hero .hrow p{color:var(--slate)}
.hr-int .l-hero .hrow p b{color:var(--ink)}
.hr-int .l-hero .rates{color:var(--slate)}
.hr-int .l-hero .rates b{color:var(--ink)}
.hr-int .l-hero .tiles span{border:1px solid var(--line)}
.hr-int .l-hero .faces img{border-color:var(--white)}
.hr-int .l-hero .card{box-shadow:0 22px 56px rgba(27,60,116,.16);border:1px solid var(--line)}
.hr-int .l-pic{background:linear-gradient(180deg,var(--white) 0,var(--white) 18%,var(--tint) 18%,var(--tint) 100%)}
.hr-int .l-pic .in{padding-bottom:56px}
.hr-int .l-pic figure{max-width:1080px;margin-inline:auto}
@container (max-width: 900px){
.hr-int .l-pic figure{max-width:620px}
}
.hr-int .l-pic img{display:block;width:100%;height:auto;border-radius:var(--hr-radius-lg);box-shadow:0 1px 2px rgba(27,60,116,.06),0 24px 48px -16px rgba(27,60,116,.28)}
.hr-int .l-pic figcaption{margin-top:16px;text-align:center;font-size:15px;color:var(--slate);text-wrap:balance}
@container (max-width: 820px){
.hr-int .l-hero>.in{grid-template-columns:minmax(0,1fr);gap:22px;padding-block:32px 36px}
.hr-int .l-l{display:contents}
.hr-int .l-copy{order:1}
.hr-int .l-hero .card{order:2}
.hr-int .l-trust{order:3}
.hr-int .l-pic .in{padding-bottom:40px}
.hr-int .l-pic img{border-radius:var(--hr-radius-card)}
}
.hr-int .q4 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-int .f4{display:flex;align-items:center;gap:10px 28px;flex-wrap:wrap;margin-top:36px}
.hr-int .go4{display:inline-flex;align-items:center;gap:8px;font-weight:800;font-size:17px;color:var(--blue);text-decoration:none;padding-block:10px}
.hr-int .go4::after{content:"→"}
.hr-int .go4:hover{text-decoration:underline}
.hr-int .fn4{font-size:13.5px;color:#7a6a2a}
.hr-int .r3a-grid{display:grid;grid-template-columns:minmax(0,1.45fr) minmax(0,.55fr);gap:48px;align-items:center}
.hr-int .r3a-pic{margin:0}
.hr-int .r3a-pic img{display:block;width:100%;height:auto}
.hr-int .r3a-list{display:flex;flex-direction:column;gap:26px}
.hr-int .r3a-list b{display:block;font-size:20px;font-weight:800;color:var(--ink)}
.hr-int .r3a-list span{display:block;font-size:17px;line-height:1.5;margin-top:4px}
@container (max-width: 900px){
.hr-int .r3a-grid{grid-template-columns:1fr;gap:26px}
.hr-int .r3a-pic{max-width:620px}
.hr-int .r3a-list{gap:20px}
}
.hr-int .q5 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-int .fn5{margin-top:30px;font-size:13.5px;color:#7a6a2a}
.hr-int .s5b-grid{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);gap:56px;align-items:center}
.hr-int .doc5{margin:0;background:#fff;border:1px solid var(--line);border-radius:var(--hr-radius-card);padding:30px 34px 26px;box-shadow:0 1px 2px rgba(27,60,116,.05),0 22px 44px -22px rgba(27,60,116,.25)}
.hr-int .dsrc{font-size:13.5px;color:var(--hr-ink-faint);font-weight:700}
.hr-int .dh{margin-top:16px;font-size:15px;font-weight:800;color:var(--ink)}
.hr-int .doc5 blockquote{margin:10px 0 0;font-size:34px;line-height:1.25;font-weight:800;color:var(--navy);letter-spacing:-.015em;text-wrap:balance}
.hr-int .doc5 figcaption{margin-top:22px;font-size:14.5px;color:var(--slate)}
.hr-int .doc5 figcaption a{color:var(--blue);font-weight:700}
.hr-int .s5b-list{display:flex;flex-direction:column;gap:22px}
.hr-int .s5b-list b{display:block;font-size:19px;font-weight:800;color:var(--ink)}
.hr-int .s5b-list span{display:block;font-size:17px;line-height:1.5;margin-top:3px}
@container (max-width: 900px){
.hr-int .s5b-grid{grid-template-columns:1fr;gap:28px}
.hr-int .doc5{padding:22px 20px;border-radius:16px}
.hr-int .doc5 blockquote{font-size:25px}
}
.hr-int .s6n{background:linear-gradient(135deg,var(--hr-hero-bg) 0%,#122652 100%);color:#c7d3ea}
.hr-int .s6n .sh h2{color:#fff}
.hr-int .s6n .sh h2 .hl{color:#8fb4ff}
.hr-int .s6n .sh p.lead{color:#c7d3ea}
.hr-int .s6n mark{background:rgba(255,215,90,.22);color:#ffe9a6;padding:1px 3px;border-radius:4px}
.hr-int .s6n img{display:block;width:100%;height:auto;border-radius:var(--hr-radius-soft)}
.hr-int .fn6{margin-top:30px;font-size:13.5px;color:#9fb0cf;max-width:90ch}
.hr-int .s6c-lines{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:32px;margin-top:40px}
.hr-int .s6c-lines b{display:block;font-size:18px;font-weight:800;color:#fff}
.hr-int .s6c-lines span{display:block;font-size:16px;line-height:1.5;margin-top:5px;color:#dbe4f4}
@container (max-width: 900px){
.hr-int .s6c-lines{grid-template-columns:1fr;gap:18px;margin-top:26px}
}
.hr-int .desk2{margin:0 auto;max-width:1120px}
.hr-int .desk2 img{border-radius:22px}
@container (max-width: 900px){
.hr-int .desk2{max-width:520px}
.hr-int .desk2 img{border-radius:16px}
}
.hr-int .plain5{margin-top:14px;font-size:18px;font-weight:700;color:var(--ink)}
.hr-int .q7 .ours{font-size:18px;line-height:1.55;color:var(--ink);font-weight:700}
.hr-int .q7 .offer{font-size:18px;line-height:1.55;margin-top:8px}
.hr-int .s7btn{margin-top:22px}
.hr-int .fn7{margin-top:26px;font-size:13.5px;color:#7a6a2a}
.hr-int .fn7 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit}
.hr-int .ntc{display:grid;grid-template-columns:130px minmax(0,1fr) 300px;gap:36px;align-items:center;background:var(--tint);border-left:6px solid var(--navy);border-radius:4px var(--hr-radius-card) var(--hr-radius-card) 4px;padding:34px 36px}
.hr-int .nd{text-align:center;border-right:1px solid #c9d6ec;padding-right:30px}
.hr-int .nd b{display:block;font-size:64px;font-weight:900;color:var(--navy);line-height:1}
.hr-int .nd span{display:block;font-size:16px;font-weight:800;color:var(--blue);margin-top:6px;white-space:nowrap}
.hr-int .ntc h2{font-size:30px;font-weight:800;color:var(--navy);letter-spacing:-.015em;line-height:1.15}
.hr-int .ntc h2 .hl{color:var(--blue)}
.hr-int .ntc .lead{margin-top:8px;font-size:17px}
.hr-int .ntc .ours{margin-top:12px;font-size:16.5px}
.hr-int .nb .offer{font-size:16.5px;margin:0}
.hr-int .nb .s7btn{margin-top:14px;width:100%}
@container (max-width: 900px){
.hr-int .ntc{grid-template-columns:1fr;gap:18px;padding:26px 20px;border-radius:4px 16px 16px 4px}
.hr-int .nd{text-align:left;border-right:0;padding-right:0;display:flex;align-items:baseline;gap:10px}
.hr-int .nd b{font-size:44px}
.hr-int .ntc h2{font-size:26px}
.hr-int .nb .s7btn{max-width:360px}
}
.hr-int .q8 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-int .fn8{margin-top:28px;font-size:13.5px;color:#7a6a2a;max-width:90ch}
.hr-int .q8 img{display:block;max-width:100%;height:auto}
.hr-int .w8 .sh{margin-bottom:36px}
.hr-int .wall{position:relative;display:flex;justify-content:center;align-items:flex-start;gap:34px;padding:44px 10px 10px}
.hr-int .wall .rail{position:absolute;left:0;right:0;top:0;height:8px;border-radius:4px;background:linear-gradient(#cfd7e4,#b9c4d6)}
.hr-int .fr{position:relative;display:flex;flex-direction:column;align-items:center;text-decoration:none;color:inherit}
.hr-int .fr::before{content:"";position:absolute;top:-44px;left:50%;width:1.5px;height:44px;background:#9aa6ba}
.hr-int .mat{display:block;background:#1f2937;padding:10px;border-radius:3px;box-shadow:0 18px 30px -10px rgba(13,27,62,.45)}
.hr-int .mat img{background:#fff;border:12px solid #fff}
.hr-int .fr-his .mat img,.hr-int .fr-emr .mat img{width:200px}
.hr-int .fr-wasa .mat img{width:250px}
.hr-int .fr-abdm .mat img{width:170px}
.hr-int .fr:hover .mat{transform:translateY(-3px);transition:transform .2s}
.hr-int .plate{margin-top:14px;text-align:center;max-width:250px}
.hr-int .plate b{display:block;font-size:15px;font-weight:800;color:var(--ink);line-height:1.3}
.hr-int .plate i{display:block;font-style:normal;font-size:14px;color:var(--slate);margin-top:2px}
@container (max-width: 900px){
.hr-int .wall{justify-content:flex-start;overflow-x:auto;scroll-snap-type:x mandatory;padding:44px 4px 12px;gap:22px}
.hr-int .fr{scroll-snap-align:start;flex:none}
}
.hr-int .cta8{display:flex;justify-content:center;align-items:center;gap:14px 24px;flex-wrap:wrap;margin-top:44px;text-align:center}
.hr-int .cta8 p{font-size:18px;color:var(--slate);max-width:60ch;text-wrap:balance}
.hr-int .lk8b{font-weight:800;font-size:17px;color:var(--blue);text-decoration:none;padding:12px 6px}
.hr-int .lk8b:hover{text-decoration:underline}
.hr-int .fn8.c{text-align:center;margin-inline:auto}
@container (max-width: 900px){
.hr-int .cta8{flex-direction:column;margin-top:30px}
.hr-int .cta8 .btn{width:100%;max-width:360px}
.hr-int .cta8 p{font-size:16.5px}
}
.hr-int .q9 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-int .fn9{margin-top:26px;font-size:13.5px;color:#7a6a2a}
.hr-int .acc9 details{border-bottom:1px solid var(--line)}
.hr-int .acc9 details:first-child{border-top:1px solid var(--line)}
.hr-int .acc9 summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;gap:20px;align-items:center;padding:20px 0;font-size:19px;font-weight:800;color:var(--ink);line-height:1.35}
.hr-int .acc9 summary::-webkit-details-marker{display:none}
.hr-int .acc9 summary::after{content:"+";font-size:26px;font-weight:600;color:var(--blue);flex:none;line-height:1}
.hr-int .acc9 details[open] summary::after{content:"–"}
.hr-int .acc9 summary:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-int .acc9 p{font-size:17px;line-height:1.6;padding:0 40px 22px 0;max-width:70ch}
.hr-int .acc9.one{max-width:820px;margin:0 auto}
.hr-int .a9 .fn9{text-align:center}
@container (max-width: 900px){
.hr-int .acc9 summary{font-size:17.5px;padding:17px 0}
.hr-int .acc9 p{padding-right:0;font-size:16.5px}
}
.hr-int .l10s .sh{margin-bottom:28px}
.hr-int .zc{display:flex;justify-content:center}
.hr-int .l10s .btn.big{font-size:18px;padding:19px 34px}
@container (max-width: 900px){
.hr-int .l10s .btn.big{width:100%;max-width:360px;font-size:16.5px;padding:16px 18px}
}
.hr-int .doc5 figcaption a{display:inline-block;padding-block:12px}
.hr-int .proof5m{text-align:center;margin-top:40px}
.hr-int .proof5m b{display:block;font-size:24px;font-weight:900;color:var(--navy);letter-spacing:-.01em}
.hr-int .proof5m span{display:block;font-size:15px;color:var(--slate);margin-top:4px}
.hr-int .hosp5{margin:40px 0 0;display:grid;grid-template-columns:320px minmax(0,1fr);gap:28px;align-items:center;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 1px 2px rgba(27,60,116,.05),0 18px 40px -22px rgba(27,60,116,.3)}
.hr-int .hosp5 img{display:block;width:100%;height:100%;object-fit:cover;aspect-ratio:16/9}
.hr-int .hosp5 figcaption{padding:20px 26px 20px 0;display:flex;flex-direction:column;gap:6px}
.hr-int .hosp5 b{font-size:15px;font-weight:800;color:var(--blue)}
.hr-int .hosp5 span{font-size:24px;font-weight:800;color:var(--ink);line-height:1.25;letter-spacing:-.01em}
.hr-int .hosp5 a{color:var(--blue);font-weight:800;text-decoration:none;padding-block:8px;align-self:flex-start}
.hr-int .ntc{grid-template-columns:130px minmax(0,1fr) 340px}
.hr-int .nb{display:grid;grid-template-columns:92px minmax(0,1fr);gap:8px 16px;align-items:center}
.hr-int .ck7{grid-row:span 2;width:92px;height:auto;border-radius:4px;box-shadow:0 10px 22px -8px rgba(27,60,116,.45);transform:rotate(-3deg)}
.hr-int .nb .s7btn{grid-column:2}
@container (max-width: 900px){
.hr-int .proof5m{margin-top:28px}
.hr-int .proof5m b{font-size:20px}
.hr-int .hosp5{grid-template-columns:1fr;gap:0}
.hr-int .hosp5 figcaption{padding:18px 20px 20px}
.hr-int .hosp5 span{font-size:20px}
.hr-int .ntc{grid-template-columns:1fr}
.hr-int .nb{grid-template-columns:76px minmax(0,1fr)}
.hr-int .ck7{width:76px}
.hr-int .nb .s7btn{grid-column:1/-1}
}
.hr-int .hr-page p,.hr-int .hr-page li,.hr-int .hr-page figcaption,.hr-int .r3a-list span,.hr-int .s5b-list span,.hr-int .s6c-lines span{text-wrap:pretty}
.hr-int .plate b,.hr-int .plate i{text-wrap:balance}
.hr-int .tiles span{width:56px;height:56px;padding:5px}
.hr-int .dot{font-style:normal}
.hr-int .pbr{display:none}
.hr-int .wall{display:grid;grid-auto-flow:column;grid-auto-columns:max-content;grid-template-rows:auto auto;justify-content:center;column-gap:34px;row-gap:0;clip-path:inset(0 -80px -90px -80px)}
.hr-int .fr{display:grid;grid-row:span 2;grid-template-rows:subgrid;justify-items:center}
.hr-int .fr::before{display:none}
.hr-int .mat{position:relative;align-self:end}
.hr-int .mat::before{content:"";position:absolute;bottom:100%;left:50%;width:1.5px;height:600px;background:#9aa6ba}
.hr-int .plate{align-self:start;max-width:290px}
.hr-int .plate .dot{font-weight:inherit}
.hr-int .wbr{display:none}
@container (min-width: 901px) and (max-width: 1180px){
.hr-int .plate .dot{display:none}
.hr-int .plate .wbr{display:inline}
.hr-int .wall{column-gap:22px}
.hr-int .fr-his .mat img,.hr-int .fr-emr .mat img{width:172px}
.hr-int .fr-wasa .mat img{width:218px}
.hr-int .fr-abdm .mat img{width:150px}
.hr-int .plate{max-width:210px}
}
@container (max-width: 900px){
.hr-int .wall{justify-content:start;overflow-x:auto;clip-path:none;column-gap:22px}
.hr-int .small{font-size:14.5px}
.hr-int .lg-label{font-size:14px}
.hr-int .prog .lbl{font-size:14px}
.hr-int .dsrc{font-size:14px}
.hr-int .fn6{font-size:14px}
.hr-int .proof5m .dot{display:none}
.hr-int .proof5m .pbr{display:inline}
.hr-int .doc5 figcaption .dot{display:none}
.hr-int .doc5 figcaption a{display:block;padding-block:11px}
}
@container (min-width: 901px){
.hr-int .r3a .f4{margin-top:0}
}
.hr-int .ntc h2{max-width:none}
.hr-int .ih .hl1{max-width:15em}
.hr-int .ih .names{display:flex;flex-wrap:wrap;gap:6px 22px;font-size:17px;font-weight:800;color:var(--ink);line-height:1.45;margin:0}
.hr-int .ih .names span{white-space:nowrap}
.hr-int .ih mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-int .ih .lead{font-size:17px}
.hr-int .l4 mark{background:linear-gradient(transparent 55%,#ffe17a 55%);color:inherit;padding:0 1px}
.hr-int .t4{position:relative;display:flex;flex-direction:column;align-items:stretch;background:#fff;border:1px solid var(--line);border-radius:var(--hr-radius-card);padding:0;overflow:hidden;cursor:pointer;font:inherit;text-align:left;transition:transform .15s,box-shadow .15s,border-color .15s}
.hr-int .t4:hover{transform:translateY(-2px);box-shadow:0 14px 30px -12px rgba(27,60,116,.35);border-color:#c5d6f2}
.hr-int .t4[aria-pressed="true"]{border-color:var(--blue);box-shadow:0 0 0 3px rgba(15,104,234,.18)}
.hr-int .t4 .ph{display:block;aspect-ratio:1;background:#fff;overflow:hidden}
.hr-int .t4 .im{display:block;width:100%;height:100%}
.hr-int .t4 .im.k-photo,.hr-int .t4 .im.k-tile{object-fit:cover}
.hr-int .t4 .im.k-logo{object-fit:contain;padding:22%}
.hr-int .t4 .ph:has(.k-app){display:grid;place-items:center;background:#f3f6fb}
.hr-int .t4 .im.k-app{width:54%;height:54%;object-fit:cover;border-radius:23%;box-shadow:0 10px 22px -8px rgba(13,27,62,.35)}
.hr-int .t4 .nm{display:block;padding:10px 12px 12px;font-size:15px;font-weight:800;color:var(--ink);line-height:1.25}
.hr-int .det4{margin-top:22px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px 20px;display:flex;flex-wrap:wrap;align-items:baseline;gap:4px 12px;box-shadow:0 14px 30px -18px rgba(27,60,116,.35)}
.hr-int .det4 b{font-size:19px;color:var(--ink)}
.hr-int .det4 span{font-size:17px;color:var(--slate)}
.hr-int .det4 span a{color:var(--blue);font-weight:800}
.hr-int .det4 i{font-style:normal;font-size:13.5px;font-weight:700;color:var(--slate);margin-left:auto}
.hr-int .wall4{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));grid-auto-flow:dense;gap:14px;margin-top:8px}
.hr-int .ask4{display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;gap:6px;border:2px dashed #b9c8e2;border-radius:var(--hr-radius-card);padding:16px;text-decoration:none;background:#f7f9fd;min-height:100%}
.hr-int .ask4 b{font-size:18px;font-weight:800;color:var(--ink);line-height:1.25}
.hr-int .ask4 span{font-size:15px;font-weight:800;color:var(--blue)}
.hr-int .ask4:hover{border-color:var(--blue);background:var(--hr-sky)}
.hr-int .wall4 .t4 .nm{font-size:14px;text-align:center}
.hr-int .hrc{grid-column:3 / span 2;grid-row:2 / span 2;border-radius:22px;background:linear-gradient(135deg,var(--hr-hero-bg),var(--hr-primary-color));display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px}
.hr-int .hrc svg{display:block;width:62%;height:auto;background:#fff;border-radius:16px;padding:16px 18px}
.hr-int .hrc span{color:#c7d3ea;font-weight:800;font-size:17px}
.hr-int .emp{border:1.5px dashed var(--line);border-radius:var(--hr-radius-card)}
@container (max-width: 900px){
.hr-int .wall4{grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.hr-int .hrc{grid-column:1/-1;grid-row:auto;flex-direction:row;padding:18px}
.hr-int .wall4 .t4 .nm{font-size:14px!important}
.hr-int .hrc svg{width:46%}
.hr-int .emp{display:none}
.hr-int .wall4 .t4 .nm{font-size:13px;padding:8px 6px 10px}
.hr-int .det4 i{margin-left:0;width:100%}
}
@media (prefers-reduced-motion: reduce){
.hr-int .t4{transition:none}
.hr-int .t4:hover{transform:none}
}
@container (min-width: 560px) and (max-width: 900px){
.hr-int .wall4{grid-template-columns:repeat(4,minmax(0,1fr))!important}
}
.hr-int .lc h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;text-wrap:balance}
.hr-int .lc .lead{margin-top:12px;font-size:18px;max-width:46ch}
.hr-int .lc .btn.big{font-size:18px;padding:19px 34px;margin-top:28px;display:inline-flex}
.hr-int .lc1g{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);grid-template-areas:"w p" "b p";column-gap:56px;align-items:end}
.hr-int .lc1w{grid-area:w}
.hr-int .pad1{grid-area:p;align-self:center}
.hr-int .lc1b{grid-area:b;align-self:start}
.hr-int .pad1{background:#fffdf6;border-radius:var(--hr-radius-xs);padding:30px 30px 34px;box-shadow:0 1px 2px rgba(27,60,116,.08),0 22px 40px -18px rgba(27,60,116,.35);transform:rotate(1.5deg);border-top:28px solid #f3d36b;max-width:440px;justify-self:end;width:100%}
.hr-int .pt1{font-size:15px;font-weight:800;color:#8a6a10;letter-spacing:.01em}
.hr-int .pad1 ul{list-style:none;margin:16px 0 0;padding:0}
.hr-int .pad1 li{padding:14px 0 0}
.hr-int .pad1 li span{display:block;font-size:17px;font-weight:700;color:var(--ink)}
.hr-int .pad1 li i{display:block;height:30px;border-bottom:1.5px solid #d9cfae}
@container (max-width: 900px){
.hr-int .lc h2{font-size:30px}
.hr-int .lc .lead{font-size:16.5px}
.hr-int .lc .btn.big{width:100%;max-width:360px;justify-content:center;font-size:16.5px;padding:16px 18px}
.hr-int .lc1g{grid-template-columns:1fr;grid-template-areas:"w" "p" "b";row-gap:26px}
.hr-int .lc1b .btn.big{margin-top:4px}
.hr-int .pad1{justify-self:stretch;max-width:none;transform:rotate(1deg)}
}
.hr-int .wall4{position:relative}
.hr-int .det4.pop{position:absolute;z-index:6;margin:0;width:min(400px,100%);box-shadow:0 22px 44px -16px rgba(13,27,62,.45);border-color:#c5d6f2}
.hr-int .det4.pop::before{content:"";position:absolute;top:-8px;left:var(--ax,40px);width:14px;height:14px;background:#fff;border-left:1px solid #c5d6f2;border-top:1px solid #c5d6f2;transform:rotate(45deg)}
.hr-int .det4 .x4{position:absolute;top:6px;right:6px;width:40px;height:40px;border:0;background:none;font-size:22px;line-height:1;color:var(--slate);cursor:pointer;border-radius:var(--hr-radius-sm)}
.hr-int .det4 .x4:hover{background:var(--tint)}
.hr-int .det4.pop b{padding-right:34px}
.hr-int .t4 .im.wide-logo{padding:20% 11%}
.hr-int .t4:focus-visible{outline:3px solid var(--sky);outline-offset:3px}
@media (hover: none){
.hr-int .t4:hover{transform:none;box-shadow:none;border-color:var(--line)}
.hr-int .t4[aria-pressed="true"]{border-color:var(--blue);box-shadow:0 0 0 3px rgba(15,104,234,.18)}
}
@container (max-width: 900px){
.hr-int .hrc svg{max-width:260px}
}
@container (max-width: 350px){
.hr-int .wall4{grid-template-columns:repeat(2,minmax(0,1fr))!important}
}
</style>

<div class="hr-int">
<div class="hr-page">

  <!-- ===== Section 1 · Hero (approved 1 Dec 2026: Design 1, light; picture band removed 1 Dec at the user's request, the logo wall below is the picture) ===== -->
  <section class="l-hero sx ih">
    <div class="in">
      <div class="l-l">
        <div class="l-copy">
          <h1 class="eb">Healthray integrations: the machines and apps it works with</h1>
          <p class="hl1">Works with what your hospital already uses. <em>Your staff never type the same thing twice.</em></p>
          <p class="names"><span>Your lab machines</span><span>ABDM and ABHA</span><span>WhatsApp, SMS and email</span><span>Barcode printers</span><span>Tally</span></p>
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
        <h2>See Healthray work with your machines and apps, in a free demo</h2>
        <p>In a <span class="nw">30-minute</span> video call, we check each machine and app you use, one by one.</p>
        <?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]' ); ?>
        <p class="small" style="text-align:center">The demo is free. You do not have to buy.</p>
      </div>
    </div>
  </section>
  <!-- ===== Section 2 · Logo strip (fixed: same as home-new-page) ===== -->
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

<!-- ===== Section 3 · What Healthray works with (approved 1 Dec 2026: Design A, logo wall) ===== -->
  <section class="sec tint l4 l4a" id="list"><div class="in">
    <div class="sh c"><h2>What Healthray works with</h2><p class="lead">Find yours below. Tap it to see what it does.</p></div>
    <div class="wall4"><div class="hrc"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 150 83" fill="none" role="img" aria-label="Healthray"><g clip-path="url(#hrint-logo-clip0_610_322)"><path d="M67.3071 56.9909L65.418 52.8894C65.2325 52.4872 64.7599 52.2278 64.2145 52.2278H64.1705C63.5825 52.2429 63.1113 52.5448 62.967 52.9964L61.5025 57.6085L61.3047 58.2949L59.4554 46.3007C59.3771 45.7873 58.8715 45.4167 58.2272 45.3975H58.1777C57.5774 45.3975 57.0773 45.7063 56.9317 46.1661L53.328 57.5619L51.6876 54.2922C51.4939 53.9079 51.0268 53.6581 50.4882 53.6581C49.9442 53.6622 49.4743 53.9216 49.2916 54.3211L48.1334 56.8357H39.0989V58.9153H49.0333C49.5801 58.9153 50.0541 58.6559 50.2382 58.2523L50.5473 57.5797L52.4144 61.2996C52.6081 61.6853 53.0752 61.9338 53.6055 61.9338C53.6248 61.9338 53.6426 61.9338 53.6605 61.9338C54.243 61.9146 54.7101 61.6139 54.853 61.1651L57.7422 52.0287L59.645 64.3661C59.7247 64.8822 60.233 65.2542 60.8898 65.2693H60.9241C61.5368 65.2693 62.0411 64.9509 62.1771 64.4773L64.0016 58.1356L64.4412 56.7506L65.2051 58.4102C65.3905 58.8124 65.8631 59.0718 66.4154 59.0718L77.1082 59.0581V56.9785L67.3085 56.9895L67.3071 56.9909Z" fill="#E02528"></path><path d="M48.4865 56.3567H33.635V58.9144H48.4865V56.3567Z" fill="#E32428"></path><path d="M143.998 56.5049H66.9019V59.0626H143.998V56.5049Z" fill="#E32428"></path><path d="M149.047 57.7828C146.457 58.7436 143.245 60.3812 141.253 62.1148L142.822 57.7828L141.253 53.4507C143.245 55.1857 146.457 56.8219 149.047 57.7828Z" fill="#E32428"></path><path d="M72.2668 45.9823H68.4832V41.8369H66.0281V52.4077H68.4832V48.018H72.2668V52.4077H74.7068V41.8369H72.2668V45.9823Z" fill="#1D64AC"></path><path d="M79.0852 47.974H83.1326V45.9823H79.0852V43.8863H83.8237V41.8369H76.6301V52.4077H83.8388V50.3734H79.0852V47.974Z" fill="#1D64AC"></path><path d="M88.161 41.8369L84.218 52.4063H86.8284L87.5345 50.3048H90.9953L91.7015 52.4063H94.3118L90.3551 41.8369H88.161ZM90.307 48.2568H88.2228L89.2587 45.1285L90.307 48.2568Z" fill="#1D64AC"></path><path d="M97.7232 41.8369H95.2681V52.4077H102.205V50.3734H97.7232V41.8369Z" fill="#1D64AC"></path><path d="M101.434 43.8863H104.517V52.4077H106.971V43.8863H110.111V41.8369H101.434V43.8863Z" fill="#1D64AC"></path><path d="M117.625 45.9823H113.841V41.8369H111.388V52.4077H113.841V48.018H117.625V52.4077H120.066V41.8369H117.625V45.9823Z" fill="#1D64AC"></path><path d="M129.918 45.0983C129.918 44.5753 129.826 44.1018 129.645 43.6927C129.104 42.4779 127.834 41.8369 125.975 41.8369H121.99V52.4063H124.443V48.6631H125.857L127.774 52.4063H130.307V52.1386L128.15 48.0385C129.372 47.4195 129.918 46.5053 129.918 45.0983ZM124.443 43.8849H125.974C126.971 43.8849 127.477 44.3516 127.477 45.2713C127.477 46.3818 126.66 46.6137 125.974 46.6137H124.443V43.8849Z" fill="#1D64AC"></path><path d="M134.616 41.8369L130.673 52.4063H133.283L133.989 50.3048H137.45L138.156 52.4063H140.766L136.81 41.8369H134.616ZM136.762 48.2568H134.677L135.713 45.1285L136.762 48.2568Z" fill="#1D64AC"></path><path d="M146.407 41.8369L144.384 46.2102L142.374 41.8369H139.67L143.133 48.5656V52.4077H145.617V48.5656L149.096 41.8369H146.407Z" fill="#1D64AC"></path><path d="M69.0739 25.3419C67.5311 34.12 60.5134 40.7965 52.8898 47.3784C46.3832 52.9939 39.4438 58.5435 35.0818 65.2626C30.7197 58.5435 23.7803 52.9939 17.2737 47.3784C9.65014 40.7965 2.63244 34.12 1.08959 25.3419C-0.234818 17.7909 0.917855 10.9249 6.10008 4.95252C8.87116 1.76111 12.9914 0.178444 17.2723 0.0137262C24.3409 -0.256686 32.3409 3.34103 35.0804 9.95583C37.8226 3.34103 45.8226 -0.256686 52.8898 0.0137262C57.1721 0.178444 61.2924 1.76111 64.0634 4.95115C69.2457 10.9249 70.3997 17.7909 69.0739 25.3405V25.3419Z" fill="#E32428"></path><path d="M56.3876 28.9658H48.4156L43.3977 28.9726H43.3922C42.9182 28.9726 42.5115 28.7544 42.3563 28.4181L41.3918 26.3234L40.8066 28.1655L38.9807 34.5113C38.868 34.9038 38.4353 35.1688 37.9063 35.1688H37.8692C37.3128 35.155 36.8773 34.8476 36.8114 34.422L34.7877 21.2995L31.658 31.1922C31.5398 31.5642 31.14 31.8154 30.6372 31.8319H30.5877C30.1275 31.8319 29.725 31.6232 29.5628 31.3006L27.5227 27.2362L27.0514 28.2589C26.8975 28.5952 26.4909 28.8134 26.0155 28.8134H16.2666V28.8093H16.2625V26.6281H23.5316C24.7027 26.6281 25.7669 25.9466 26.2566 24.8827L26.4414 24.4813C26.5953 24.1478 26.9978 23.9295 27.4704 23.9268H27.4773C27.9376 23.9268 28.3401 24.1354 28.5022 24.458L30.3473 28.1353L34.0897 16.3044C34.212 15.9215 34.642 15.6648 35.16 15.6648H35.2039C35.7562 15.6813 36.189 15.9887 36.2536 16.4115L38.2319 29.2389L38.6565 27.762L38.6592 27.751L38.6606 27.7427L40.1237 23.1348C40.2419 22.76 40.6472 22.5088 41.1541 22.4965H41.194C41.668 22.4965 42.0746 22.7147 42.2299 23.051L42.3418 23.2942C43.3215 25.4217 45.4496 26.7846 47.7918 26.7846H56.3876V28.9658Z" fill="white"></path><path d="M16.5565 27.7197C16.5565 28.9004 15.5989 29.856 14.4187 29.856C13.2386 29.856 12.281 28.8991 12.281 27.7197C12.281 26.5404 13.2386 25.5835 14.4187 25.5835C15.5989 25.5835 16.5565 26.5404 16.5565 27.7197Z" fill="white"></path><path d="M78.2954 26.5142C78.2954 33.3281 72.767 38.8502 65.9485 38.8502C59.13 38.8502 53.6016 33.3267 53.6016 26.5142C53.6016 19.7018 59.13 14.1782 65.9485 14.1782C72.767 14.1782 78.2954 19.7018 78.2954 26.5142Z" fill="white"></path><path d="M76.5108 26.5141C76.5108 32.3424 71.7819 37.067 65.9485 37.067C60.1151 37.067 55.3862 32.3424 55.3862 26.5141C55.3862 20.6858 60.1151 15.9612 65.9485 15.9612C71.7819 15.9612 76.5108 20.6858 76.5108 26.5141Z" fill="#1D64AC"></path><path d="M65.9541 19.4712C65.6875 19.4712 65.4705 19.6881 65.4705 19.9545C65.4705 20.2208 65.6875 20.4377 65.9541 20.4377C66.2206 20.4377 66.4377 20.2208 66.4377 19.9545C66.4377 19.6881 66.2206 19.4712 65.9541 19.4712Z" fill="white"></path><path d="M70.9522 21.1174C69.9974 20.7563 68.912 20.1289 68.1509 19.8872C67.7662 19.7651 67.3706 19.7774 67.2359 19.9971C67.0546 20.295 67.262 20.9526 67.0793 21.2423C66.9241 21.4894 66.4281 21.3054 66.277 21.0487L66.2454 22.5822C66.2934 22.7401 66.4198 23.0586 66.7056 23.3675C67.0972 23.7918 67.8006 23.7396 67.8006 23.7396C67.8006 23.7396 66.7537 23.0394 66.6575 22.342C66.821 22.8568 67.5739 23.5268 67.9256 23.627C68.2691 23.7259 68.7307 23.66 68.7307 23.66C68.7307 23.66 67.3445 22.8156 67.1191 22.1566C67.3101 22.4834 67.9448 23.0367 68.39 23.2632C69.0453 23.5982 69.4327 23.6215 69.7858 23.5309C68.1262 22.8788 67.4406 21.915 67.4406 21.915C67.4406 21.915 69.2692 23.6929 70.7777 23.3799C70.2845 23.1644 68.4532 22.4065 67.692 21.6212C68.0204 21.9123 70.6486 23.5378 71.8205 23.1644C71.4963 23.0875 69.3585 22.3928 67.9036 21.1654C68.5301 21.6144 69.9191 22.4175 71.0456 22.7827C72.12 23.13 72.8166 22.8857 72.8166 22.8857C72.8166 22.8857 70.9028 22.4807 68.0328 20.6739C68.8241 21.0885 70.6431 22.1306 72.1173 22.526C73.248 22.8307 73.7934 22.4985 73.7934 22.4985C73.7934 22.4985 72.5514 22.3173 70.9715 21.6912C69.3915 21.0652 68.3034 20.3472 68.3034 20.3472C68.3034 20.3472 70.1073 21.2931 71.0319 21.6212C71.9551 21.9493 73.2864 22.3447 73.9005 22.2665C74.4034 22.2033 74.5792 22.0084 74.5792 22.0084C74.5792 22.0084 73.77 22.18 70.9509 21.1146L70.9522 21.1174Z" fill="white"></path><path d="M64.8164 21.2408C64.6337 20.9511 64.8412 20.2935 64.6598 19.9956C64.5265 19.7759 64.1295 19.7636 63.7462 19.8858C62.9851 20.1288 61.8997 20.7548 60.9449 21.1159C58.1271 22.1826 57.3179 22.0097 57.3179 22.0097C57.3179 22.0097 57.4937 22.2032 57.9966 22.2678C58.6107 22.346 59.942 21.9506 60.8666 21.6225C61.7912 21.2944 63.5951 20.3484 63.5951 20.3484C63.5951 20.3484 62.507 21.0665 60.927 21.6925C59.3471 22.3186 58.1051 22.4998 58.1051 22.4998C58.1051 22.4998 58.6505 22.8307 59.7812 22.5272C61.254 22.1305 63.0744 21.0884 63.8657 20.6752C60.9957 22.4819 59.0805 22.8869 59.0805 22.8869C59.0805 22.8869 59.7785 23.1313 60.8528 22.784C61.9794 22.4188 63.3684 21.6156 63.9949 21.1667C62.5413 22.3927 60.4022 23.0874 60.078 23.1656C61.2499 23.5377 63.8781 21.9136 64.2078 21.6225C63.4467 22.4078 61.6139 23.1656 61.1207 23.3812C62.6306 23.6928 64.4592 21.9163 64.4592 21.9163C64.4592 21.9163 63.7723 22.8787 62.114 23.5322C62.4685 23.6228 62.8545 23.5995 63.5099 23.2645C63.955 23.038 64.5884 22.4847 64.7807 22.1579C64.5554 22.8169 63.1692 23.6613 63.1692 23.6613C63.1692 23.6613 63.6308 23.7272 63.9742 23.6283C64.326 23.5281 65.0788 22.8581 65.2423 22.3433C65.1462 23.0421 64.0993 23.7409 64.0993 23.7409C64.0993 23.7409 64.8027 23.7931 65.1942 23.3688C65.48 23.0599 65.605 22.7414 65.6531 22.5835L65.6215 21.05C65.4718 21.3081 64.9744 21.4907 64.8192 21.2436L64.8164 21.2408Z" fill="white"></path><path d="M67.3319 27.0872C67.3319 26.6602 66.5103 26.2785 65.7849 25.9422C65.1007 25.625 64.5099 25.3504 64.5099 25.0429C64.5099 24.9317 64.5965 24.8342 64.694 24.8342C64.8383 24.8438 65.0087 24.7917 65.1749 24.6887C65.4469 24.5198 65.4552 24.399 65.3782 24.259C65.3274 24.1656 65.1886 24.1162 65.0238 24.1162C64.9221 24.1162 64.8108 24.1354 64.7037 24.1739C64.4467 24.2672 64.3918 24.3661 64.3423 24.4539C64.3341 24.4677 64.3258 24.4828 64.3176 24.4965L64.3135 24.5034L64.308 24.5061C64.1362 24.6118 63.9521 24.8521 63.9521 25.0429C63.9521 25.7005 64.8823 26.0795 65.7025 26.4131C66.274 26.6465 66.7727 26.8483 66.8359 27.1133H67.3305C67.3305 27.105 67.3305 27.0968 67.3305 27.0872H67.3319Z" fill="white"></path><path d="M67.9458 25.0443C67.9458 24.8534 67.7617 24.6118 67.59 24.5075L67.5845 24.5047L67.5818 24.4978C67.5735 24.4841 67.5653 24.4704 67.557 24.4553C67.5076 24.3674 67.4526 24.2686 67.1957 24.1752C66.9113 24.0722 66.6036 24.1107 66.5211 24.2603C66.4442 24.399 66.4525 24.5198 66.7245 24.6901C66.8907 24.793 67.0597 24.8452 67.2026 24.8356C67.3029 24.8356 67.3894 24.9331 67.3894 25.0443C67.3894 25.3518 66.7987 25.6264 66.1131 25.9435C66.0815 25.9586 66.0499 25.9723 66.0183 25.9874C66.2079 26.0767 66.3961 26.1673 66.5692 26.2607C67.274 25.9614 67.9458 25.6044 67.9458 25.0443Z" fill="white"></path><path d="M65.8727 26.5457C65.8095 26.5197 65.7436 26.4936 65.679 26.4675C65.565 26.4208 65.4482 26.3728 65.3328 26.3247C64.9069 26.5567 64.5744 26.808 64.5662 27.0771C64.7338 27.0784 64.8973 27.0935 65.0649 27.1031C65.124 26.8945 65.4537 26.7242 65.8727 26.5471V26.5457Z" fill="white"></path><path d="M66.1202 26.0353L66.2301 20.579C66.2301 20.4802 66.3208 20.4568 66.351 20.4568C66.3633 20.4568 66.3991 20.439 66.3991 20.3813C66.3991 20.3553 66.3922 20.3388 66.3839 20.3264C66.2754 20.4514 66.1202 20.5227 65.9539 20.5227C65.7877 20.5227 65.6269 20.45 65.5184 20.3196C65.5074 20.3306 65.4978 20.3484 65.4978 20.38C65.4978 20.4376 65.5335 20.4555 65.5459 20.4555C65.5761 20.4555 65.6668 20.4788 65.6668 20.5776L65.774 25.8719C65.7849 25.8774 65.7973 25.8829 65.8083 25.8884C65.9127 25.9365 66.0171 25.9845 66.1188 26.0339L66.1202 26.0353Z" fill="white"></path><path d="M65.7232 27.7759C65.3358 27.5164 65.0555 27.3297 65.0555 27.1704C65.0555 27.1471 65.0583 27.1251 65.0651 27.1032C64.9758 27.0977 64.9222 27.003 64.8329 26.9975C64.756 26.9933 64.6447 27.0771 64.5664 27.0771C64.5664 27.0812 64.5664 27.084 64.5664 27.0881C64.5664 27.526 65.1338 27.8789 65.6847 28.2193C66.1793 28.5255 66.6478 28.8152 66.6835 29.1598C66.7962 29.1598 66.9088 29.1639 67.0215 29.1694C66.994 28.6257 66.292 28.1562 65.7259 27.7773L65.7232 27.7759Z" fill="white"></path><path d="M66.108 26.646C66.0063 26.6007 65.8978 26.5568 65.7878 26.5115L65.8126 27.7663C65.9005 27.8253 65.9912 27.8857 66.0805 27.9489L66.1066 26.646H66.108Z" fill="white"></path><path d="M66.1752 27.7758C66.1189 27.8143 66.0598 27.8527 66.0007 27.8925C66.1148 27.9708 66.2302 28.0532 66.3415 28.1383C66.8374 27.8294 67.3114 27.5054 67.3306 27.1113C67.2345 27.1113 67.1465 27.0605 67.0504 27.0605C66.9803 27.0605 66.9034 27.1113 66.8347 27.1113C66.8388 27.1306 66.8415 27.1498 66.8415 27.169C66.8415 27.3283 66.5613 27.515 66.1738 27.7745L66.1752 27.7758Z" fill="white"></path><path d="M65.895 28.4184C65.8167 28.3676 65.7356 28.3182 65.6532 28.2674C65.6216 28.2482 65.5914 28.2289 65.5598 28.2097C65.1916 28.4994 64.8866 28.8248 64.877 29.1817C64.991 29.1749 65.1023 29.1666 65.2149 29.1543C65.2451 28.8879 65.535 28.6545 65.8936 28.4198L65.895 28.4184Z" fill="white"></path><path d="M65.9305 32.2782C66.2424 32.5953 66.296 32.9276 66.2795 33.1678C66.3097 33.0045 66.3028 32.7807 66.1847 32.5047C66.072 32.2411 65.9127 32.0572 65.7739 31.8952C65.5994 31.6933 65.4497 31.5176 65.4497 31.2609C65.4497 31.2389 65.4524 31.2169 65.4552 31.195C65.4043 31.195 65.3768 31.1099 65.326 31.1099C65.2917 31.1099 65.2326 31.1991 65.1982 31.1991C65.2051 31.508 65.3604 31.6988 65.9291 32.2768L65.9305 32.2782Z" fill="white"></path><path d="M65.9883 32.3386C66.2493 32.6366 66.296 32.9427 66.2795 33.1679C66.3098 33.0045 66.3029 32.7807 66.1847 32.5048C66.1476 32.4169 66.1051 32.3373 66.0583 32.2659C66.0419 32.2823 66.0254 32.3002 66.0075 32.318C66.0006 32.3249 65.9952 32.3318 65.9883 32.3386Z" fill="white"></path><path d="M66.1244 31.8953C66.079 31.9474 66.0323 32.001 65.9856 32.06C66.0131 32.0957 66.0406 32.1341 66.068 32.174C66.5667 31.6619 66.6973 31.4793 66.6973 31.1772C66.6973 31.1553 66.6945 31.1319 66.6904 31.1086C66.6478 31.1155 66.5475 31.0084 66.5049 31.0193C66.4623 31.0303 66.4774 31.1566 66.4348 31.169C66.4431 31.2006 66.4472 31.2308 66.4472 31.2624C66.4472 31.5191 66.2975 31.6934 66.123 31.8966L66.1244 31.8953Z" fill="white"></path><path d="M65.8385 32.2659C65.7932 32.3386 65.7506 32.4169 65.7135 32.5048C65.5954 32.7807 65.5885 33.0045 65.6187 33.1679C65.6022 32.9427 65.6489 32.6366 65.91 32.3386C65.9031 32.3318 65.8976 32.3249 65.8907 32.318C65.8729 32.3002 65.8564 32.2823 65.8385 32.2659Z" fill="white"></path><path d="M65.9264 33.4273C65.9264 33.4932 65.9387 33.5385 65.9484 33.5564C65.958 33.5385 65.9703 33.4932 65.9703 33.4273L65.9909 32.4319C65.9648 32.4004 65.9374 32.3674 65.9058 32.3345L65.9277 33.4287L65.9264 33.4273Z" fill="white"></path><path d="M65.9266 30.1452C65.5598 29.7896 65.2122 29.4546 65.2122 29.1992C65.2122 29.1841 65.2135 29.169 65.2149 29.1526C65.1531 29.1594 65.094 29.1484 65.0322 29.1526C64.9814 29.1567 64.9292 29.1773 64.877 29.18C64.877 29.1869 64.877 29.1924 64.877 29.1992C64.877 29.5576 65.3015 29.9406 65.7136 30.3113C66.0516 30.6161 66.3717 30.9058 66.4363 31.168C66.5201 31.1419 66.6053 31.1227 66.6918 31.1076C66.6382 30.8316 66.2769 30.4829 65.928 30.1452H65.9266Z" fill="white"></path><path d="M65.9059 30.568C65.844 30.5117 65.7808 30.4527 65.7163 30.395C65.4346 30.6792 65.1997 30.9565 65.1997 31.1776C65.1997 31.1858 65.1997 31.194 65.1997 31.2009C65.2835 31.1995 65.3701 31.1968 65.4552 31.1968C65.491 31.0018 65.6751 30.7904 65.9059 30.5694V30.568Z" fill="white"></path><path d="M65.991 30.126C66.0555 30.1877 66.1201 30.2509 66.1833 30.3141C66.1833 30.3141 66.1847 30.3127 66.1861 30.3113C66.5968 29.9406 67.0214 29.5562 67.0214 29.1993C67.0214 29.1883 67.0214 29.1773 67.0214 29.1663C66.9582 29.1636 66.9142 29.1224 66.851 29.1196C66.8015 29.1196 66.7329 29.1567 66.6848 29.1567C66.6861 29.1704 66.6875 29.1842 66.6875 29.1993C66.6875 29.4491 66.3537 29.7772 65.9937 30.126H65.991Z" fill="white"></path><path d="M65.8977 31.9502C65.9307 31.99 65.9651 32.0312 65.998 32.0765L66.0255 30.683C65.9761 30.6336 65.9239 30.5828 65.8689 30.532L65.8977 31.9502Z" fill="white"></path><path d="M66.0365 30.1699L66.0695 28.5321C65.9926 28.4799 65.9101 28.4263 65.825 28.3728L65.8579 29.9956C65.8936 30.0313 65.9307 30.067 65.9678 30.1013C65.9912 30.1233 66.0132 30.1466 66.0365 30.1686V30.1699Z" fill="white"></path><path d="M-9.09783e-05 76.6892C0.309029 75.7131 0.737675 74.7383 1.19517 73.9915L2.11154 73.9119C1.80242 74.7589 1.55375 75.7241 1.41362 76.5904L-0.00146484 76.6892H-9.09783e-05ZM1.94255 76.6892C2.25167 75.7131 2.68032 74.7383 3.13782 73.9915L4.05419 73.9119C3.75468 74.7589 3.4964 75.7241 3.35626 76.5904L1.94118 76.6892H1.94255Z" fill="#1D64AC"></path><path d="M6.32659 80.7998L4.73291 74.0903H6.35682L6.86515 76.848C7.0149 77.6537 7.15366 78.5199 7.26357 79.198H7.28418C7.39409 78.4718 7.55346 77.6647 7.72244 76.8384L8.28985 74.0903H9.90414L10.4427 76.918C10.5924 77.7045 10.7024 78.421 10.8013 79.1678H10.8219C10.9222 78.421 11.0706 77.6345 11.2107 76.8384L11.7589 74.0903H13.3031L11.5693 80.7998H9.92475L9.35734 77.9132C9.2282 77.2364 9.11829 76.6091 9.0386 75.8432H9.018C8.89847 76.5995 8.78856 77.2364 8.62919 77.9132L7.99172 80.7998H6.32797H6.32659Z" fill="#1D64AC"></path><path d="M14.1589 73.7319H15.6729V76.5102H15.6935C15.8529 76.3015 16.0521 76.1313 16.2912 76.0119C16.5206 75.8925 16.7995 75.8225 17.0784 75.8225C18.0456 75.8225 18.782 76.4896 18.782 77.9528V80.7997H17.268V78.1217C17.268 77.4848 17.0482 77.0469 16.4808 77.0469C16.0823 77.0469 15.8337 77.3063 15.7238 77.574C15.6839 77.6742 15.6743 77.8032 15.6743 77.913V80.7997H14.1603V73.7319H14.1589Z" fill="#1D64AC"></path><path d="M21.3635 78.8498C21.413 79.4773 22.0312 79.7766 22.7388 79.7766C23.2567 79.7766 23.6757 79.7065 24.0838 79.5775L24.283 80.603C23.7843 80.8021 23.177 80.9119 22.5189 80.9119C20.8648 80.9119 19.9182 79.9454 19.9182 78.4229C19.9182 77.1886 20.6848 75.824 22.3788 75.824C23.9533 75.824 24.5509 77.0486 24.5509 78.254C24.5509 78.5135 24.5207 78.7414 24.5014 78.8512H21.3621L21.3635 78.8498ZM23.1468 77.8147C23.1468 77.4467 22.9874 76.8289 22.2895 76.8289C21.652 76.8289 21.3924 77.4069 21.3525 77.8147H23.1454H23.1468Z" fill="#1D64AC"></path><path d="M25.6568 77.5344C25.6568 76.8178 25.6376 76.3496 25.6169 75.9309H26.9221L26.9716 76.8274H27.0114C27.2601 76.1203 27.8577 75.821 28.3262 75.821C28.465 75.821 28.535 75.821 28.6449 75.8416V77.275C28.535 77.2447 28.4059 77.2255 28.2369 77.2255C27.6791 77.2255 27.2999 77.5248 27.201 77.9916C27.1804 78.0918 27.1708 78.2113 27.1708 78.3307V80.8006H25.6568V77.5344Z" fill="#1D64AC"></path><path d="M30.7292 78.8498C30.7787 79.4773 31.3969 79.7766 32.1045 79.7766C32.6224 79.7766 33.0415 79.7065 33.4495 79.5775L33.6487 80.603C33.15 80.8021 32.5427 80.9119 31.8847 80.9119C30.2305 80.9119 29.2839 79.9454 29.2839 78.4229C29.2839 77.1886 30.0506 75.824 31.7445 75.824C33.319 75.824 33.9166 77.0486 33.9166 78.254C33.9166 78.5135 33.8864 78.7414 33.8672 78.8512H30.7279L30.7292 78.8498ZM32.5125 77.8147C32.5125 77.4467 32.3532 76.8289 31.6552 76.8289C31.0178 76.8289 30.7581 77.4069 30.7183 77.8147H32.5111H32.5125Z" fill="#1D64AC"></path><path d="M34.2765 81.9849C34.5856 81.098 34.8549 80.0628 34.9937 79.1567L36.5379 79.0579C36.2096 80.0738 35.7603 81.1186 35.2822 81.8956L34.2751 81.9849H34.2765Z" fill="#1D64AC"></path><path d="M44.8485 80.6102C44.5696 80.7502 43.9417 80.9095 43.1243 80.9095C40.8024 80.9095 39.6072 79.4558 39.6072 77.5451C39.6072 75.2555 41.2407 73.9817 43.274 73.9817C44.0612 73.9817 44.6589 74.1409 44.9282 74.2809L44.619 75.4861C44.3099 75.3571 43.8813 75.2377 43.3441 75.2377C42.1378 75.2377 41.2022 75.9638 41.2022 77.4572C41.2022 78.8011 41.9991 79.648 43.3551 79.648C43.814 79.648 44.3223 79.5492 44.6204 79.4284L44.8498 80.613L44.8485 80.6102Z" fill="#1D64AC"></path><path d="M49.9604 79.6157C49.9604 80.0839 49.9797 80.5315 50.0305 80.8006H48.6649L48.5756 80.3132H48.5453C48.2266 80.7017 47.7279 80.9104 47.1509 80.9104C46.1644 80.9104 45.5764 80.1937 45.5764 79.4167C45.5764 78.1522 46.7126 77.5454 48.4354 77.555V77.485C48.4354 77.2255 48.2953 76.8576 47.5493 76.8576C47.0506 76.8576 46.523 77.0265 46.2043 77.2255L45.9254 76.2494C46.2647 76.0599 46.9324 75.821 47.8186 75.821C49.4425 75.821 49.9604 76.7766 49.9604 77.9216V79.6144V79.6157ZM48.4863 78.501C47.6894 78.4913 47.0712 78.6794 47.0712 79.267C47.0712 79.6556 47.3308 79.845 47.6688 79.845C48.048 79.845 48.3557 79.5965 48.456 79.2876C48.4753 79.208 48.4863 79.1188 48.4863 79.0281V78.501Z" fill="#1D64AC"></path><path d="M51.355 77.5344C51.355 76.8178 51.3344 76.3496 51.3152 75.9309H52.6204L52.6698 76.8274H52.7097C52.9583 76.1203 53.5573 75.821 54.0244 75.821C54.1646 75.821 54.2333 75.821 54.3432 75.8416V77.275C54.2333 77.2447 54.1041 77.2255 53.9351 77.2255C53.3774 77.2255 52.9982 77.5248 52.8993 77.9916C52.88 78.0918 52.869 78.2113 52.869 78.3307V80.8006H51.355V77.5344Z" fill="#1D64AC"></path><path d="M56.4272 78.8498C56.4767 79.4773 57.0949 79.7766 57.8025 79.7766C58.3204 79.7766 58.7395 79.7065 59.1475 79.5775L59.3467 80.603C58.848 80.8021 58.2407 80.9119 57.5827 80.9119C55.9285 80.9119 54.9819 79.9454 54.9819 78.4229C54.9819 77.1886 55.7485 75.824 57.4425 75.824C59.017 75.824 59.6146 77.0486 59.6146 78.254C59.6146 78.5135 59.5844 78.7414 59.5651 78.8512H56.4272V78.8498ZM58.2105 77.8147C58.2105 77.4467 58.0511 76.8289 57.3532 76.8289C56.7157 76.8289 56.4561 77.4069 56.4162 77.8147H58.2091H58.2105Z" fill="#1D64AC"></path><path d="M68.6629 78.2315C68.6327 77.4258 68.6038 76.4498 68.6038 75.4739H68.5736C68.3648 76.3304 68.0859 77.2858 67.8262 78.0723L67.0088 80.6899H65.8231L65.106 78.1011C64.8875 77.305 64.6581 76.3496 64.4987 75.4725H64.4795C64.4396 76.3784 64.4094 77.4134 64.36 78.2494L64.2404 80.7984H62.835L63.2636 74.0889H65.2859L65.944 76.329C66.1528 77.095 66.363 77.9419 66.5114 78.7284H66.5417C66.7312 77.9515 66.9607 77.0661 67.1791 76.3194L67.8963 74.0889H69.8788L70.247 80.7984H68.7618L68.6615 78.2301L68.6629 78.2315Z" fill="#1D64AC"></path><path d="M72.7585 78.8498C72.808 79.4773 73.4262 79.7766 74.1338 79.7766C74.6517 79.7766 75.0708 79.7065 75.4788 79.5775L75.678 80.603C75.1793 80.8021 74.572 80.9119 73.914 80.9119C72.2598 80.9119 71.3132 79.9454 71.3132 78.4229C71.3132 77.1886 72.0798 75.824 73.7738 75.824C75.3483 75.824 75.9459 77.0486 75.9459 78.254C75.9459 78.5135 75.9157 78.7414 75.8964 78.8512H72.7585V78.8498ZM74.5418 77.8147C74.5418 77.4467 74.3824 76.8289 73.6845 76.8289C73.0471 76.8289 72.7874 77.4069 72.7475 77.8147H74.5404H74.5418Z" fill="#1D64AC"></path><path d="M78.2183 78.8498C78.2677 79.4773 78.886 79.7766 79.5935 79.7766C80.1114 79.7766 80.5305 79.7065 80.9385 79.5775L81.1377 80.603C80.639 80.8021 80.0318 80.9119 79.3737 80.9119C77.7195 80.9119 76.7729 79.9454 76.7729 78.4229C76.7729 77.1886 77.5396 75.824 79.2335 75.824C80.808 75.824 81.4056 77.0486 81.4056 78.254C81.4056 78.5135 81.3754 78.7414 81.3562 78.8512H78.2169L78.2183 78.8498ZM80.0015 77.8147C80.0015 77.4467 79.8422 76.8289 79.1442 76.8289C78.5068 76.8289 78.2471 77.4069 78.2073 77.8147H80.0002H80.0015Z" fill="#1D64AC"></path><path d="M84.2069 74.6079V75.9325H85.2936V77.0471H84.2069V78.8096C84.2069 79.3971 84.347 79.6661 84.8045 79.6661C85.0133 79.6661 85.104 79.6565 85.2524 79.6263L85.262 80.7711C85.0628 80.8507 84.7042 80.9111 84.2755 80.9111C83.7878 80.9111 83.3784 80.7313 83.1394 80.4828C82.8605 80.1946 82.7203 79.7265 82.7203 79.0388V77.0485H82.0732V75.9339H82.7203V75.0183L84.2055 74.6106L84.2069 74.6079Z" fill="#1D64AC"></path><path d="M86.3598 79.4772C86.6387 79.646 87.2171 79.8451 87.6649 79.8451C88.1128 79.8451 88.312 79.6859 88.312 79.4374C88.312 79.1889 88.1623 79.0694 87.5949 78.88C86.5878 78.5409 86.2004 77.9931 86.21 77.4261C86.21 76.5103 86.9876 75.8225 88.1925 75.8225C88.7599 75.8225 89.2682 75.9516 89.5677 76.1012L89.2985 77.1474C89.0786 77.0279 88.661 76.8687 88.242 76.8687C87.8738 76.8687 87.6636 77.0183 87.6636 77.2668C87.6636 77.4961 87.8532 77.6155 88.4508 77.8242C89.3768 78.1427 89.7656 78.6109 89.7766 79.3275C89.7766 80.2336 89.0594 80.9105 87.6636 80.9105C87.0261 80.9105 86.4573 80.7608 86.0891 80.5618L86.3584 79.4758L86.3598 79.4772Z" fill="#1D64AC"></path><path d="M94.0617 75.3641H92.2578V74.0903H97.4194V75.3641H95.5867V80.7998H94.0617V75.3641Z" fill="#1D64AC"></path><path d="M98.7341 78.8498C98.7836 79.4773 99.4018 79.7766 100.109 79.7766C100.627 79.7766 101.046 79.7065 101.454 79.5775L101.654 80.603C101.155 80.8021 100.548 80.9119 99.8895 80.9119C98.2354 80.9119 97.2888 79.9454 97.2888 78.4229C97.2888 77.1886 98.0554 75.824 99.7494 75.824C101.324 75.824 101.921 77.0486 101.921 78.254C101.921 78.5135 101.891 78.7414 101.872 78.8512H98.7328L98.7341 78.8498ZM100.517 77.8147C100.517 77.4467 100.358 76.8289 99.6601 76.8289C99.0226 76.8289 98.763 77.4069 98.7231 77.8147H100.516H100.517Z" fill="#1D64AC"></path><path d="M106.686 80.6812C106.417 80.8007 105.908 80.9105 105.331 80.9105C103.757 80.9105 102.751 79.944 102.751 78.4118C102.751 76.9881 103.728 75.8225 105.542 75.8225C105.94 75.8225 106.378 75.8925 106.697 76.012L106.458 77.1378C106.278 77.0581 106.01 76.9881 105.61 76.9881C104.813 76.9881 104.295 77.5551 104.305 78.3528C104.305 79.2493 104.903 79.7174 105.64 79.7174C105.999 79.7174 106.278 79.657 106.507 79.5582L106.687 80.684L106.686 80.6812Z" fill="#1D64AC"></path><path d="M107.722 73.7319H109.236V76.5102H109.255C109.415 76.3015 109.614 76.1313 109.853 76.0119C110.082 75.8925 110.361 75.8225 110.64 75.8225C111.607 75.8225 112.344 76.4896 112.344 77.9528V80.7997H110.83V78.1217C110.83 77.4848 110.61 77.0469 110.042 77.0469C109.644 77.0469 109.395 77.3063 109.285 77.574C109.246 77.6742 109.236 77.8032 109.236 77.913V80.7997H107.722V73.7319Z" fill="#1D64AC"></path><path d="M113.76 77.4851C113.76 76.8783 113.741 76.3593 113.72 75.9323H115.035L115.105 76.5996H115.135C115.335 76.2907 115.833 75.8225 116.64 75.8225C117.636 75.8225 118.383 76.4801 118.383 77.9134V80.8007H116.869V78.1029C116.869 77.4755 116.649 77.0471 116.103 77.0471C115.683 77.0471 115.435 77.3354 115.336 77.6141C115.296 77.7144 115.277 77.853 115.277 77.9931V80.8007H113.763V77.4851H113.76Z" fill="#1D64AC"></path><path d="M124.611 78.3116C124.611 80.0936 123.345 80.9105 122.04 80.9105C120.616 80.9105 119.519 79.9742 119.519 78.4008C119.519 76.8275 120.555 75.8225 122.12 75.8225C123.685 75.8225 124.611 76.8481 124.611 78.3116ZM121.084 78.361C121.084 79.1971 121.433 79.8245 122.08 79.8245C122.668 79.8245 123.047 79.2369 123.047 78.361C123.047 77.6347 122.768 76.8975 122.08 76.8975C121.353 76.8975 121.084 77.6443 121.084 78.361Z" fill="#1D64AC"></path><path d="M125.747 73.7319H127.261V80.7997H125.747V73.7319Z" fill="#1D64AC"></path><path d="M133.5 78.3116C133.5 80.0936 132.234 80.9105 130.929 80.9105C129.505 80.9105 128.408 79.9742 128.408 78.4008C128.408 76.8275 129.444 75.8225 131.009 75.8225C132.574 75.8225 133.5 76.8481 133.5 78.3116ZM129.973 78.361C129.973 79.1971 130.322 79.8245 130.969 79.8245C131.557 79.8245 131.936 79.2369 131.936 78.361C131.936 77.6347 131.657 76.8975 130.969 76.8975C130.242 76.8975 129.973 77.6443 129.973 78.361Z" fill="#1D64AC"></path><path d="M139.278 80.0927C139.278 81.0289 139.089 81.7948 138.54 82.2835C138.002 82.7419 137.275 82.8806 136.558 82.8806C135.921 82.8806 135.243 82.7516 134.805 82.5017L135.104 81.3569C135.414 81.5368 135.951 81.7248 136.52 81.7248C137.237 81.7248 137.785 81.3364 137.785 80.44V80.1216H137.766C137.477 80.5292 137.009 80.7585 136.451 80.7585C135.245 80.7585 134.389 79.7825 134.389 78.3797C134.389 76.8162 135.405 75.821 136.601 75.821C137.268 75.821 137.687 76.1093 137.936 76.5074H137.957L138.006 75.9295H139.321C139.302 76.2383 139.281 76.646 139.281 77.3735V80.0914L139.278 80.0927ZM137.764 77.913C137.764 77.8128 137.755 77.7139 137.734 77.6343C137.624 77.2362 137.336 76.9672 136.917 76.9672C136.368 76.9672 135.921 77.4655 135.921 78.3508C135.921 79.077 136.279 79.6452 136.917 79.6452C137.305 79.6452 137.615 79.3858 137.713 79.0276C137.753 78.9177 137.763 78.7585 137.763 78.6295V77.913H137.764Z" fill="#1D64AC"></path><path d="M141.829 75.9324L142.556 78.3222C142.636 78.6104 142.736 78.9687 142.795 79.2281H142.826C142.896 78.9687 142.975 78.6008 143.045 78.3222L143.643 75.9324H145.267L144.131 79.1375C143.433 81.0688 142.964 81.8457 142.417 82.333C141.89 82.7915 141.331 82.9507 140.953 83.0001L140.634 81.7153C140.824 81.6851 141.063 81.5959 141.292 81.4573C141.522 81.3379 141.77 81.099 141.92 80.8506C141.97 80.7806 142 80.701 142 80.631C142 80.5815 141.99 80.5019 141.93 80.3825L140.146 75.9324H141.831H141.829Z" fill="#1D64AC"></path><path d="M148.057 73.9104C147.748 74.8769 147.31 75.8517 146.862 76.5985L145.946 76.6878C146.245 75.8311 146.503 74.8755 146.643 73.9996L148.059 73.9104H148.057ZM150 73.9104C149.691 74.8769 149.262 75.8517 148.805 76.5985L147.888 76.6878C148.188 75.8311 148.446 74.8755 148.586 73.9996L150.001 73.9104H150Z" fill="#1D64AC"></path></g><defs><clipPath id="hrint-logo-clip0_610_322"><rect width="150" height="83" fill="white"></rect></clipPath></defs></svg><span>works with</span></div><button type="button" class="t4 k-photo" data-k="lab" aria-label="Lab machines"><span class="ph"><img class="im k-photo" src="<?php echo esc_url( $hr_up ); ?>photo-analyzer.webp" alt="" loading="lazy"></span><span class="nm">Lab machines</span></button><button type="button" class="t4 k-photo" data-k="bar" aria-label="Barcode printers and scanners"><span class="ph"><img class="im k-photo" src="<?php echo esc_url( $hr_up ); ?>photo-label-printer.webp" alt="" loading="lazy"></span><span class="nm">Barcode printers and scanners</span></button><button type="button" class="t4 k-photo" data-k="xray" aria-label="X-ray, CT and MRI images"><span class="ph"><img class="im k-photo" src="<?php echo esc_url( $hr_up ); ?>photo-xray.webp" alt="" loading="lazy"></span><span class="nm">X-ray, CT and MRI images</span></button><button type="button" class="t4 k-logo" data-k="abdm" aria-label="ABDM"><span class="ph"><img class="im k-logo" src="<?php echo esc_url( $hr_media ); ?>2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="" loading="lazy"></span><span class="nm">ABDM</span></button><button type="button" class="t4 k-logo" data-k="abha" aria-label="ABHA"><span class="ph"><img class="im k-logo" src="<?php echo esc_url( $hr_media ); ?>2026/12/abha-healthray-emblem-150x150.webp" alt="" loading="lazy"></span><span class="nm">ABHA</span></button><button type="button" class="t4 k-logo" data-k="pmjay" aria-label="PM-JAY (Ayushman Bharat)"><span class="ph"><img class="im k-logo" src="<?php echo esc_url( $hr_up ); ?>pmjay.webp" alt="" loading="lazy"></span><span class="nm">PM-JAY (Ayushman Bharat)</span></button><button type="button" class="t4 k-logo" data-k="wa" aria-label="WhatsApp"><span class="ph"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 175.216 175.552" class="im k-logo" aria-hidden="true" focusable="false"><defs><linearGradient id="hrint-whatsapp-b" x1="85.915" x2="86.535" y1="32.567" y2="137.092" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#57d163"/><stop offset="1" stop-color="#23b33a"/></linearGradient><filter id="hrint-whatsapp-a" width="1.115" height="1.114" x="-.057" y="-.057" color-interpolation-filters="sRGB"><feGaussianBlur stdDeviation="3.531"/></filter></defs><path fill="#b3b3b3" d="m54.532 138.45 2.235 1.324c9.387 5.571 20.15 8.518 31.126 8.523h.023c33.707 0 61.139-27.426 61.153-61.135.006-16.335-6.349-31.696-17.895-43.251A60.75 60.75 0 0 0 87.94 25.983c-33.733 0-61.166 27.423-61.178 61.13a60.98 60.98 0 0 0 9.349 32.535l1.455 2.312-6.179 22.558zm-40.811 23.544L24.16 123.88c-6.438-11.154-9.825-23.808-9.821-36.772.017-40.556 33.021-73.55 73.578-73.55 19.681.01 38.154 7.669 52.047 21.572s21.537 32.383 21.53 52.037c-.018 40.553-33.027 73.553-73.578 73.553h-.032c-12.313-.005-24.412-3.094-35.159-8.954zm0 0" filter="url(#hrint-whatsapp-a)"/><path fill="#fff" d="m12.966 161.238 10.439-38.114a73.42 73.42 0 0 1-9.821-36.772c.017-40.556 33.021-73.55 73.578-73.55 19.681.01 38.154 7.669 52.047 21.572s21.537 32.383 21.53 52.037c-.018 40.553-33.027 73.553-73.578 73.553h-.032c-12.313-.005-24.412-3.094-35.159-8.954z"/><path fill="url(#linearGradient1780)" d="M87.184 25.227c-33.733 0-61.166 27.423-61.178 61.13a60.98 60.98 0 0 0 9.349 32.535l1.455 2.312-6.179 22.559 23.146-6.069 2.235 1.324c9.387 5.571 20.15 8.518 31.126 8.524h.023c33.707 0 61.14-27.426 61.153-61.135a60.75 60.75 0 0 0-17.895-43.251 60.75 60.75 0 0 0-43.235-17.929z"/><path fill="url(#hrint-whatsapp-b)" d="M87.184 25.227c-33.733 0-61.166 27.423-61.178 61.13a60.98 60.98 0 0 0 9.349 32.535l1.455 2.313-6.179 22.558 23.146-6.069 2.235 1.324c9.387 5.571 20.15 8.517 31.126 8.523h.023c33.707 0 61.14-27.426 61.153-61.135a60.75 60.75 0 0 0-17.895-43.251 60.75 60.75 0 0 0-43.235-17.928z"/><path fill="#fff" fill-rule="evenodd" d="M68.772 55.603c-1.378-3.061-2.828-3.123-4.137-3.176l-3.524-.043c-1.226 0-3.218.46-4.902 2.3s-6.435 6.287-6.435 15.332 6.588 17.785 7.506 19.013 12.718 20.381 31.405 27.75c15.529 6.124 18.689 4.906 22.061 4.6s10.877-4.447 12.408-8.74 1.532-7.971 1.073-8.74-1.685-1.226-3.525-2.146-10.877-5.367-12.562-5.981-2.91-.919-4.137.921-4.746 5.979-5.819 7.206-2.144 1.381-3.984.462-7.76-2.861-14.784-9.124c-5.465-4.873-9.154-10.891-10.228-12.73s-.114-2.835.808-3.751c.825-.824 1.838-2.147 2.759-3.22s1.224-1.84 1.836-3.065.307-2.301-.153-3.22-4.032-10.011-5.666-13.647"/></svg></span><span class="nm">WhatsApp</span></button><button type="button" class="t4 k-tile" data-k="sms" aria-label="SMS"><span class="ph"><img class="im k-tile" src="<?php echo esc_url( $hr_up ); ?>tile2-sms.webp" alt="" loading="lazy"></span><span class="nm">SMS</span></button><button type="button" class="t4 k-logo" data-k="mail" aria-label="Email"><span class="ph"><svg xmlns="http://www.w3.org/2000/svg" viewBox="52 42 88 66" class="im k-logo" aria-hidden="true" focusable="false"><path fill="#4285f4" d="M58 108h14V74L52 59v43c0 3.32 2.69 6 6 6"/><path fill="#34a853" d="M120 108h14c3.32 0 6-2.69 6-6V59l-20 15"/><path fill="#fbbc04" d="M120 48v26l20-15v-8c0-7.42-8.47-11.65-14.4-7.2"/><path fill="#ea4335" d="M72 74V48l24 18 24-18v26L96 92"/><path fill="#c5221f" d="M52 51v8l20 15V48l-5.6-4.2c-5.94-4.45-14.4-.22-14.4 7.2"/></svg></span><span class="nm">Email</span></button><button type="button" class="t4 k-logo" data-k="upi" aria-label="UPI, card and cash"><span class="ph"><svg xmlns:svg="http://www.w3.org/2000/svg" xmlns="http://www.w3.org/2000/svg" id="hrint-upi-svg347" version="1.1" viewBox="0 0 130.54 46.118" class="im k-logo wide-logo" aria-hidden="true" focusable="false"><defs id="hrint-upi-defs341"><clipPath id="hrint-upi-clipPath28" clipPathUnits="userSpaceOnUse"><path id="hrint-upi-path26" d="M 0,216 H 432 V 0 H 0 Z" /></clipPath></defs><g id="hrint-upi-layer1" ><g id="hrint-upi-g22" transform="matrix(0.35277777,0,0,-0.35277777,-10.926321,61.158633)"><g id="hrint-upi-g24" clip-path="url(#hrint-upi-clipPath28)"><g id="hrint-upi-g30" transform="translate(33.9766,61.0674)"><path d="M 0,0 H 2.77 L 0.196,-10.751 c -0.382,-1.595 -0.31,-2.796 0.218,-3.597 0.526,-0.802 1.505,-1.203 2.936,-1.203 1.422,0 2.588,0.401 3.499,1.203 0.912,0.801 1.559,2.002 1.941,3.597 L 11.363,0 h 2.806 l -2.637,-11.017 c -0.573,-2.394 -1.594,-4.186 -3.056,-5.374 -1.463,-1.19 -3.381,-1.784 -5.754,-1.784 -2.375,0 -4.004,0.593 -4.891,1.778 -0.888,1.184 -1.043,2.978 -0.468,5.38 z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path32" /></g><g id="hrint-upi-g34" transform="translate(47.7734,43.3633)"><path d="M 0,0 4.406,18.405 12.778,7.582 C 13.002,7.277 13.228,6.95 13.451,6.603 13.674,6.256 13.902,5.866 14.136,5.43 l 2.939,12.274 h 2.593 L 15.265,-0.687 6.717,10.329 C 6.488,10.626 6.275,10.94 6.076,11.271 5.875,11.602 5.694,11.949 5.528,12.311 L 2.581,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path36" /></g><g id="hrint-upi-g38" transform="translate(67.2119,43.3633)"><path d="M 0,0 4.238,17.704 H 7.042 L 2.805,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path40" /></g><g id="hrint-upi-g42" transform="translate(74.0488,43.3633)"><path d="m 0,0 4.238,17.704 h 9.63 L 13.283,15.262 H 6.458 L 5.401,10.848 h 6.825 L 11.622,8.321 H 4.796 L 2.805,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path44" /></g><g id="hrint-upi-g46" transform="translate(86.7686,43.3633)"><path d="M 0,0 4.238,17.704 H 7.042 L 2.805,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path48" /></g><g id="hrint-upi-g50" transform="translate(93.6055,43.3633)"><path d="m 0,0 4.238,17.704 h 9.63 L 13.283,15.262 H 6.458 L 5.395,10.824 H 12.22 L 11.616,8.296 H 4.791 l -1.37,-5.72 h 6.825 L 9.63,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path52" /></g><g id="hrint-upi-g54" transform="translate(109.8818,45.9639)"><path d="m 0,0 h 2.358 c 1.296,0 2.29,0.089 2.981,0.266 0.691,0.177 1.325,0.476 1.906,0.895 0.789,0.571 1.448,1.283 1.978,2.134 0.529,0.85 0.93,1.841 1.2,2.97 0.269,1.129 0.343,2.117 0.221,2.966 -0.123,0.852 -0.441,1.563 -0.956,2.136 -0.387,0.418 -0.898,0.718 -1.536,0.896 -0.639,0.176 -1.679,0.265 -3.125,0.265 H 4.013 2.999 Z m -3.427,-2.601 4.238,17.705 h 3.783 c 2.46,0 4.16,-0.126 5.102,-0.38 0.94,-0.255 1.717,-0.681 2.328,-1.277 0.811,-0.782 1.327,-1.786 1.549,-3.01 C 13.794,9.211 13.716,7.812 13.34,6.24 12.964,4.668 12.373,3.275 11.567,2.062 10.763,0.848 9.766,-0.153 8.58,-0.943 7.683,-1.54 6.721,-1.965 5.699,-2.22 4.674,-2.473 3.146,-2.601 1.11,-2.601 H 0.355 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path56" /></g><g id="hrint-upi-g58" transform="translate(136.8799,53.666)"><path d="M 0,0 H 0.72 C 2.275,0 3.354,0.175 3.956,0.521 4.559,0.867 4.964,1.48 5.174,2.359 5.4,3.302 5.283,3.968 4.821,4.354 4.359,4.741 3.387,4.936 1.902,4.936 h -0.72 z m -0.741,-2.356 -1.902,-7.947 H -5.271 L -1.032,7.401 H 3.211 C 4.468,7.401 5.377,7.331 5.937,7.19 6.495,7.05 6.956,6.817 7.32,6.494 7.763,6.083 8.054,5.529 8.194,4.832 8.333,4.134 8.303,3.366 8.103,2.529 7.901,1.69 7.563,0.916 7.087,0.206 6.611,-0.503 6.053,-1.06 5.415,-1.462 4.897,-1.785 4.326,-2.015 3.7,-2.151 3.073,-2.289 2.132,-2.356 0.875,-2.356 H 0.322 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path60" /></g><g id="hrint-upi-g62" transform="translate(148.4458,50.3164)"><path d="M 0,0 H 4.809 L 4.006,4.04 C 3.968,4.297 3.932,4.593 3.901,4.928 3.872,5.263 3.852,5.636 3.839,6.047 3.653,5.66 3.466,5.299 3.279,4.964 3.093,4.63 2.912,4.322 2.734,4.04 Z M 6.092,-6.953 5.225,-2.394 H -1.612 L -4.707,-6.953 H -7.652 L 5.109,11.452 9.05,-6.953 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path64" /></g><g id="hrint-upi-g66" transform="translate(161.5161,43.3633)"><path d="m 0,0 1.938,8.103 -3.512,9.601 h 2.947 l 2.18,-6.01 c 0.05,-0.154 0.11,-0.355 0.179,-0.605 0.07,-0.25 0.138,-0.519 0.202,-0.81 0.176,0.282 0.357,0.55 0.538,0.799 0.181,0.25 0.364,0.479 0.549,0.689 l 5.133,5.937 H 12.96 L 4.72,8.103 2.781,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path68" /></g><g id="hrint-upi-g70" transform="translate(188.2803,52.1074)"><path d="M 0,0 C 0.001,0.137 0.041,0.515 0.119,1.136 0.179,1.652 0.226,2.08 0.26,2.419 0.093,2.015 -0.104,1.611 -0.33,1.209 -0.557,0.806 -0.817,0.395 -1.114,-0.025 l -6.773,-9.433 -2.21,9.626 c -0.094,0.396 -0.166,0.779 -0.214,1.149 -0.048,0.371 -0.081,0.738 -0.097,1.102 -0.096,-0.372 -0.218,-0.76 -0.367,-1.168 -0.149,-0.407 -0.327,-0.833 -0.536,-1.276 l -3.938,-8.719 h -2.58 l 8.495,18.455 2.418,-11.175 c 0.035,-0.177 0.086,-0.472 0.148,-0.883 0.062,-0.411 0.135,-0.919 0.22,-1.523 0.286,0.508 0.698,1.152 1.24,1.934 0.144,0.21 0.254,0.371 0.328,0.484 L 2.667,9.711 2.422,-8.744 h -2.606 z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path72" /></g><g id="hrint-upi-g74" transform="translate(192.9419,43.3633)"><path d="m 0,0 4.239,17.704 h 9.63 L 13.284,15.262 H 6.458 L 5.396,10.824 h 6.825 L 11.617,8.296 H 4.791 L 3.422,2.576 h 6.825 L 9.629,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path76" /></g><g id="hrint-upi-g78" transform="translate(205.791,43.3633)"><path d="M 0,0 4.406,18.405 12.778,7.582 C 13.002,7.277 13.228,6.95 13.451,6.603 13.674,6.256 13.902,5.866 14.136,5.43 l 2.939,12.274 h 2.594 L 15.265,-0.687 6.717,10.329 C 6.488,10.626 6.275,10.94 6.076,11.271 5.875,11.602 5.694,11.949 5.528,12.311 L 2.581,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path80" /></g><g id="hrint-upi-g82" transform="translate(234.4102,58.625)"><path d="M 0,0 -3.653,-15.262 H -6.458 L -2.806,0 h -4.585 l 0.585,2.442 H 5.146 L 4.562,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path84" /></g><g id="hrint-upi-g86" transform="translate(237.3213,46.9072)"><path d="M 0,0 2.494,1.063 C 2.519,0.274 2.763,-0.329 3.229,-0.744 3.695,-1.16 4.368,-1.367 5.25,-1.367 c 0.832,0 1.552,0.238 2.156,0.714 0.605,0.475 1.004,1.112 1.195,1.91 C 8.85,2.298 8.229,3.225 6.744,4.038 6.536,4.159 6.376,4.248 6.266,4.305 4.591,5.256 3.529,6.117 3.081,6.887 2.634,7.657 2.542,8.598 2.808,9.71 c 0.345,1.443 1.103,2.612 2.272,3.507 1.169,0.895 2.527,1.343 4.076,1.343 1.273,0 2.278,-0.252 3.013,-0.756 0.736,-0.505 1.156,-1.228 1.26,-2.171 L 10.96,10.472 c -0.214,0.556 -0.496,0.963 -0.846,1.222 -0.351,0.258 -0.795,0.387 -1.328,0.387 -0.754,0 -1.402,-0.203 -1.943,-0.604 C 6.305,11.073 5.952,10.533 5.789,9.855 5.535,8.791 6.272,7.8 8.001,6.881 8.134,6.809 8.238,6.751 8.313,6.711 9.826,5.906 10.81,5.117 11.261,4.347 11.713,3.576 11.802,2.615 11.525,1.463 11.124,-0.215 10.291,-1.547 9.025,-2.534 7.759,-3.521 6.249,-4.015 4.498,-4.015 c -1.471,0 -2.592,0.346 -3.364,1.04 C 0.36,-2.282 -0.018,-1.291 0,0" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path88" /></g><g id="hrint-upi-g90" transform="translate(258.0459,43.3633)"><path d="M 0,0 4.238,17.704 H 7.043 L 2.805,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path92" /></g><g id="hrint-upi-g94" transform="translate(264.8828,43.3633)"><path d="M 0,0 4.406,18.405 12.778,7.582 C 13.002,7.277 13.228,6.95 13.451,6.603 13.674,6.256 13.902,5.866 14.136,5.43 l 2.939,12.274 h 2.593 L 15.265,-0.687 6.717,10.329 c -0.229,0.297 -0.443,0.611 -0.642,0.942 -0.2,0.331 -0.382,0.678 -0.548,1.04 L 2.581,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path96" /></g><g id="hrint-upi-g98" transform="translate(293.502,58.625)"><path d="M 0,0 -3.654,-15.262 H -6.458 L -2.806,0 h -4.585 l 0.585,2.442 H 5.146 L 4.562,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path100" /></g><g id="hrint-upi-g102" transform="translate(296.5557,43.3633)"><path d="m 0,0 4.238,17.704 h 9.63 L 13.284,15.262 H 6.459 L 5.396,10.824 h 6.825 L 11.616,8.296 H 4.791 L 3.422,2.576 h 6.825 L 9.63,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path104" /></g><g id="hrint-upi-g106" transform="translate(314.6416,53.5225)"><path d="M 0,0 H 0.508 C 1.992,0 3.021,0.176 3.593,0.531 4.165,0.886 4.561,1.514 4.775,2.418 5.009,3.393 4.913,4.081 4.484,4.479 4.059,4.88 3.138,5.079 1.724,5.079 H 1.216 Z m -0.712,-2.237 -1.897,-7.922 h -2.628 l 4.239,17.704 h 3.913 c 1.147,0 2.019,-0.076 2.614,-0.23 C 6.125,7.162 6.605,6.909 6.968,6.553 7.4,6.127 7.68,5.573 7.81,4.896 7.937,4.22 7.904,3.478 7.712,2.673 7.373,1.254 6.773,0.143 5.913,-0.66 5.053,-1.461 3.951,-1.944 2.608,-2.104 l 4.014,-8.055 H 3.45 l -3.844,7.922 z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path108" /></g><g id="hrint-upi-g110" transform="translate(322.9258,43.3633)"><path d="m 0,0 4.238,17.704 h 9.63 L 13.284,15.262 H 6.458 L 5.401,10.848 h 6.826 L 11.622,8.321 H 4.797 L 2.805,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path112" /></g><g id="hrint-upi-g114" transform="translate(340.0449,50.3164)"><path d="M 0,0 H 4.81 L 4.007,4.04 C 3.968,4.297 3.933,4.593 3.902,4.928 3.873,5.263 3.853,5.636 3.84,6.047 3.653,5.66 3.466,5.299 3.28,4.964 3.094,4.63 2.912,4.322 2.734,4.04 Z M 6.093,-6.953 5.226,-2.394 H -1.611 L -4.706,-6.953 H -7.652 L 5.109,11.452 9.051,-6.953 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path116" /></g><g id="hrint-upi-g118" transform="translate(367.3555,56.7627)"><path d="m 0,0 c -0.627,0.693 -1.341,1.213 -2.143,1.56 -0.8,0.345 -1.688,0.52 -2.663,0.52 -1.885,0 -3.569,-0.621 -5.048,-1.862 -1.481,-1.242 -2.457,-2.85 -2.93,-4.826 -0.457,-1.911 -0.258,-3.486 0.596,-4.727 0.854,-1.242 2.158,-1.864 3.909,-1.864 1.023,0 2.039,0.186 3.051,0.557 1.012,0.371 2.033,0.931 3.06,1.682 l -0.779,-3.254 c -0.887,-0.556 -1.808,-0.972 -2.761,-1.245 -0.954,-0.274 -1.949,-0.411 -2.986,-0.411 -1.32,0 -2.488,0.221 -3.501,0.665 -1.014,0.443 -1.843,1.095 -2.484,1.959 -0.638,0.846 -1.047,1.843 -1.222,2.993 -0.178,1.148 -0.111,2.372 0.199,3.671 0.311,1.297 0.83,2.516 1.555,3.657 0.724,1.141 1.619,2.143 2.681,3.005 1.066,0.871 2.206,1.529 3.42,1.978 1.215,0.446 2.468,0.671 3.757,0.671 1.014,0 1.944,-0.152 2.791,-0.455 C -0.651,3.973 0.131,3.516 0.85,2.901 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path120" /></g><g id="hrint-upi-g122" transform="translate(367.627,43.3633)"><path d="m 0,0 4.238,17.704 h 9.63 L 13.283,15.262 H 6.459 L 5.396,10.824 h 6.825 L 11.616,8.296 H 4.791 L 3.422,2.576 h 6.825 L 9.63,0 Z" style="fill:#696a6a;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path124" /></g><g id="hrint-upi-g126" transform="translate(316.4629,76.4951)"><path d="M 0,0 H -19.283 L 7.535,96.855 h 19.284 z" style="fill:#66686c;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path128" /></g><g id="hrint-upi-g130" transform="translate(306.4521,170.2881)"><path d="m 0,0 c -1.337,1.843 -3.399,2.773 -6.2,2.773 h -106.036 l -5.252,-18.97 h 19.294 v 0.011 h 77.169 l -5.614,-20.272 h -77.171 l 0.007,0.042 h -19.286 l -16.007,-57.787 h 19.296 l 10.742,38.786 h 86.746 c 2.709,0 5.259,0.924 7.657,2.772 2.393,1.85 3.968,4.131 4.723,6.855 L 0.809,-6.996 C 1.593,-4.181 1.322,-1.845 0,0" style="fill:#66686c;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path132" /></g><g id="hrint-upi-g134" transform="translate(156.1196,82.541)"><path d="m 0,0 c -1.065,-3.835 -4.557,-6.488 -8.538,-6.488 h -99.491 c -2.711,0 -4.726,0.924 -6.051,2.77 -1.324,1.848 -1.608,4.134 -0.851,6.857 l 24.276,87.387 h 19.301 l -21.683,-78.05 h 77.206 l 21.683,78.05 h 19.297 z" style="fill:#66686c;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path136" /></g><g id="hrint-upi-g138" transform="translate(376.5859,173.1689)"><path d="m 0,0 24.414,-48.553 -51.322,-48.54 z" style="fill:#27803b;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path140" /></g><g id="hrint-upi-g142" transform="translate(359.4717,173.1689)"><path d="m 0,0 24.396,-48.553 -51.343,-48.54 z" style="fill:#e9661c;fill-opacity:1;fill-rule:nonzero;stroke:none" id="hrint-upi-path144" /></g></g></g></g></svg></span><span class="nm">UPI, card and cash</span></button><button type="button" class="t4 k-tile" data-k="link" aria-label="Payment link"><span class="ph"><img class="im k-tile" src="<?php echo esc_url( $hr_up ); ?>tile2-link.webp" alt="" loading="lazy"></span><span class="nm">Payment link</span></button><button type="button" class="t4 k-logo" data-k="razorpay" aria-label="Razorpay"><span class="ph"><svg xmlns="http://www.w3.org/2000/svg" fill="#072654" viewBox="0 0 1896 401" class="im k-logo wide-logo" aria-hidden="true" focusable="false"><path fill="#3395FF" d="M122.63 105.7l-15.75 57.97 90.15-58.3-58.96 219.98 59.88.05L285.05.48"/><path d="M25.6 232.92L.8 325.4h122.73l50.22-188.13L25.6 232.92m426.32-81.42c-3 11.15-8.78 19.34-17.4 24.57-8.6 5.22-20.67 7.84-36.25 7.84h-49.5l17.38-64.8h49.5c15.56 0 26.25 2.6 32.05 7.9 5.8 5.3 7.2 13.4 4.22 24.6m51.25-1.4c6.3-23.4 3.7-41.4-7.82-54-11.5-12.5-31.68-18.8-60.48-18.8H324.4l-66.5 248.1h53.67l26.8-100h35.2c7.9 0 14.12 1.3 18.66 3.8 4.55 2.6 7.22 7.1 8.04 13.6l9.58 82.6h57.5l-9.32-77c-1.9-17.2-9.77-27.3-23.6-30.3 17.63-5.1 32.4-13.6 44.3-25.4a92.6 92.6 0 0 0 24.44-42.5m130.46 86.4c-4.5 16.8-11.4 29.5-20.73 38.4-9.34 8.9-20.5 13.3-33.52 13.3-13.26 0-22.25-4.3-27-13-4.76-8.7-4.92-21.3-.5-37.8 4.42-16.5 11.47-29.4 21.17-38.7 9.7-9.3 21.04-13.95 34.06-13.95 13 0 21.9 4.5 26.4 13.43 4.6 8.97 4.7 21.8.2 38.5zm23.52-87.8l-6.72 25.1c-2.9-9-8.53-16.2-16.85-21.6-8.34-5.3-18.66-8-30.97-8-15.1 0-29.6 3.9-43.5 11.7-13.9 7.8-26.1 18.8-36.5 33-10.4 14.2-18 30.3-22.9 48.4-4.8 18.2-5.8 34.1-2.9 47.9 3 13.9 9.3 24.5 19 31.9 9.8 7.5 22.3 11.2 37.6 11.2a82.4 82.4 0 0 0 35.2-7.7 82.11 82.11 0 0 0 28.4-21.2l-7 26.16h51.9L709.3 149h-52zm238.65 0H744.87l-10.55 39.4h87.82l-116.1 100.3-9.92 37h155.8l10.55-39.4h-94.1l117.88-101.8m142.4 52c-4.67 17.4-11.6 30.48-20.75 39-9.15 8.6-20.23 12.9-33.24 12.9-27.2 0-36.14-17.3-26.86-51.9 4.6-17.2 11.56-30.13 20.86-38.84 9.3-8.74 20.57-13.1 33.82-13.1 13 0 21.78 4.33 26.3 13.05 4.52 8.7 4.48 21.67-.13 38.87m30.38-80.83c-11.95-7.44-27.2-11.16-45.8-11.16-18.83 0-36.26 3.7-52.3 11.1a113.09 113.09 0 0 0-41 32.06c-11.3 13.9-19.43 30.2-24.42 48.8-4.9 18.53-5.5 34.8-1.7 48.73 3.8 13.9 11.8 24.6 23.8 32 12.1 7.46 27.5 11.17 46.4 11.17 18.6 0 35.9-3.74 51.8-11.18 15.9-7.48 29.5-18.1 40.8-32.1 11.3-13.94 19.4-30.2 24.4-48.8 5-18.6 5.6-34.84 1.8-48.8-3.8-13.9-11.7-24.6-23.6-32.05m185.1 40.8l13.3-48.1c-4.5-2.3-10.4-3.5-17.8-3.5-11.9 0-23.3 2.94-34.3 8.9-9.46 5.06-17.5 12.2-24.3 21.14l6.9-25.9-15.07.06h-37l-47.7 176.7h52.63l24.75-92.37c3.6-13.43 10.08-24 19.43-31.5 9.3-7.53 20.9-11.3 34.9-11.3 8.6 0 16.6 1.97 24.2 5.9m146.5 41.1c-4.5 16.5-11.3 29.1-20.6 37.8-9.3 8.74-20.5 13.1-33.5 13.1s-21.9-4.4-26.6-13.2c-4.8-8.85-4.9-21.6-.4-38.36 4.5-16.75 11.4-29.6 20.9-38.5 9.5-8.97 20.7-13.45 33.7-13.45 12.8 0 21.4 4.6 26 13.9 4.6 9.3 4.7 22.2.28 38.7m36.8-81.4c-9.75-7.8-22.2-11.7-37.3-11.7-13.23 0-25.84 3-37.8 9.06-11.95 6.05-21.65 14.3-29.1 24.74l.18-1.2 8.83-28.1h-51.4l-13.1 48.9-.4 1.7-54 201.44h52.7l27.2-101.4c2.7 9.02 8.2 16.1 16.6 21.22 8.4 5.1 18.77 7.63 31.1 7.63 15.3 0 29.9-3.7 43.75-11.1 13.9-7.42 25.9-18.1 36.1-31.9 10.2-13.8 17.77-29.8 22.6-47.9 4.9-18.13 5.9-34.3 3.1-48.45-2.85-14.17-9.16-25.14-18.9-32.9m174.65 80.65c-4.5 16.7-11.4 29.5-20.7 38.3-9.3 8.86-20.5 13.27-33.5 13.27-13.3 0-22.3-4.3-27-13-4.8-8.7-4.9-21.3-.5-37.8 4.4-16.5 11.42-29.4 21.12-38.7 9.7-9.3 21.05-13.94 34.07-13.94 13 0 21.8 4.5 26.4 13.4 4.6 8.93 4.63 21.76.15 38.5zm23.5-87.85l-6.73 25.1c-2.9-9.05-8.5-16.25-16.8-21.6-8.4-5.34-18.7-8-31-8-15.1 0-29.68 3.9-43.6 11.7-13.9 7.8-26.1 18.74-36.5 32.9-10.4 14.16-18 30.3-22.9 48.4-4.85 18.17-5.8 34.1-2.9 47.96 2.93 13.8 9.24 24.46 19 31.9 9.74 7.4 22.3 11.14 37.6 11.14 12.3 0 24.05-2.56 35.2-7.7a82.3 82.3 0 0 0 28.33-21.23l-7 26.18h51.9l47.38-176.7h-51.9zm269.87.06l.03-.05h-31.9c-1.02 0-1.92.05-2.85.07h-16.55l-8.5 11.8-2.1 2.8-.9 1.4-67.25 93.68-13.9-109.7h-55.08l27.9 166.7-61.6 85.3h54.9l14.9-21.13c.42-.62.8-1.14 1.3-1.8l17.4-24.7.5-.7 77.93-110.5 65.7-93 .1-.06h-.03z"/></svg></span><span class="nm">Razorpay</span></button><button type="button" class="t4 k-photo" data-k="pos" aria-label="Card swipe machine"><span class="ph"><img class="im k-photo" src="<?php echo esc_url( $hr_up ); ?>photo-card-machine.webp" alt="" loading="lazy"></span><span class="nm">Card swipe machine</span></button><button type="button" class="t4 k-logo" data-k="tally" aria-label="Tally"><span class="ph"><svg viewBox="0 0 154 36" fill="none" xmlns="http://www.w3.org/2000/svg" class="im k-logo wide-logo" aria-hidden="true" focusable="false"><path d="M84.0694 21.9928V30.0396H81.3628V9.48877H88.9277C91.1757 9.48877 92.931 10.0615 94.205 11.2127C95.4791 12.3582 96.1132 13.8779 96.1132 15.772C96.1132 17.7681 95.4904 19.3049 94.2447 20.3767C92.9989 21.4541 91.2153 21.9928 88.8937 21.9928H84.0581H84.0694ZM84.0694 19.7755H88.9334C90.3829 19.7755 91.4871 19.4353 92.2572 18.7491C93.0272 18.0686 93.4123 17.0763 93.4123 15.789C93.4123 14.5017 93.0272 13.5831 92.2572 12.8515C91.4871 12.1143 90.4282 11.7344 89.0863 11.706H84.0694V19.7812V19.7755Z" fill="#221F1F"/><path d="M106.532 17.1106C106.136 17.0425 105.711 17.0142 105.247 17.0142C103.537 17.0142 102.376 17.7457 101.764 19.2031V30.0399H99.1597V14.7685H101.696L101.736 16.5321C102.591 15.1711 103.803 14.485 105.371 14.485C105.881 14.485 106.266 14.553 106.526 14.6835V17.1106H106.532Z" fill="#221F1F"/><path d="M108.943 10.7139C108.943 10.2886 109.073 9.9313 109.328 9.64209C109.583 9.35288 109.968 9.20544 110.478 9.20544C110.987 9.20544 111.372 9.35288 111.633 9.64209C111.893 9.9313 112.029 10.2886 112.029 10.7139C112.029 11.1392 111.899 11.4908 111.633 11.7743C111.372 12.0578 110.987 12.1996 110.478 12.1996C109.968 12.1996 109.589 12.0578 109.328 11.7743C109.068 11.4908 108.943 11.1392 108.943 10.7139ZM111.757 30.0342H109.153V14.7628H111.757V30.0342Z" fill="#221F1F"/><path d="M118.383 14.7685L118.451 16.4583C119.567 15.1427 121.079 14.4849 122.976 14.4849C125.11 14.4849 126.56 15.3015 127.33 16.9404C127.839 16.2088 128.496 15.6134 129.312 15.1597C130.121 14.7118 131.084 14.4792 132.194 14.4792C135.54 14.4792 137.239 16.2542 137.296 19.7984V30.0285H134.691V19.9515C134.691 18.8571 134.442 18.0462 133.944 17.5018C133.445 16.963 132.607 16.6908 131.435 16.6908C130.467 16.6908 129.663 16.9801 129.023 17.5585C128.383 18.1369 128.015 18.9138 127.907 19.8948V30.0285H125.286V20.0196C125.286 17.7966 124.199 16.6908 122.03 16.6908C120.32 16.6908 119.148 17.4167 118.519 18.8798V30.0285H115.915V14.7571H118.383V14.7685Z" fill="#221F1F"/><path d="M147.555 30.3178C145.488 30.3178 143.807 29.6373 142.51 28.2764C141.213 26.9154 140.568 25.1007 140.568 22.8211V22.3391C140.568 20.825 140.856 19.4753 141.434 18.2845C142.012 17.0936 142.821 16.1636 143.857 15.4888C144.894 14.8196 146.02 14.4794 147.232 14.4794C149.214 14.4794 150.754 15.1315 151.853 16.4415C152.951 17.7514 153.5 19.6228 153.5 22.0612V23.15H143.172C143.212 24.6527 143.648 25.872 144.492 26.7963C145.33 27.7206 146.4 28.1856 147.697 28.1856C148.62 28.1856 149.395 27.9985 150.035 27.6242C150.675 27.2499 151.236 26.7509 151.711 26.1271L153.302 27.369C152.023 29.3368 150.109 30.3178 147.555 30.3178ZM147.232 16.6286C146.179 16.6286 145.296 17.0142 144.582 17.7798C143.869 18.5453 143.427 19.6228 143.257 21.0064H150.896V20.808C150.822 19.481 150.465 18.4546 149.826 17.7231C149.186 16.9915 148.319 16.6286 147.232 16.6286Z" fill="#221F1F"/><path d="M5.45362 3.81819C5.81601 4.16411 6.46718 5.06576 7.3675 4.68582C8.30745 4.27185 13.0355 3.81819 14.587 3.60837C16.1385 3.43258 17.4748 3.6424 17.4748 3.6424C17.4748 3.6424 13.3583 9.06366 12.7071 9.96531C12.022 10.8329 8.51696 15.6985 7.83181 16.7022C7.14667 17.7456 5.52157 20.4506 4.76281 21.7719C4.03803 23.0931 5.26676 23.0194 5.26676 23.0194C5.26676 23.0194 8.08096 23.0875 8.69815 23.0875C9.27571 23.0534 9.3833 22.6735 9.45691 22.4637C9.56449 22.2539 9.77966 21.6981 10.2893 20.8305C10.7932 19.9629 11.988 18.0178 13.3243 15.8969C14.6606 13.7761 16.1781 11.7289 17.3672 10.1298C18.5563 8.5306 19.9662 6.69327 20.289 6.27364C20.6118 5.85967 21.9481 4.11874 22.2369 3.7388C22.5256 3.32484 22.6332 3.35886 23.1372 3.32484C23.6411 3.29081 26.9989 3.53465 28.3749 3.63673C29.7848 3.7388 31.8062 3.81252 33.069 3.9146C34.3317 4.01667 33.9693 3.35886 33.9693 3.35886C33.9693 3.35886 34.0429 2.55928 33.6805 1.69165C33.2841 0.790001 32.9557 0.926099 32.9557 0.926099C31.1494 0.404389 24.3999 0.0584717 22.486 0.0584717H21.8915C19.3491 0.0924963 13.0808 0.449755 11.6935 0.580183C10.176 0.716281 5.37435 1.54988 4.50801 1.7597C3.64167 1.96952 4.14562 2.49123 4.14562 2.49123C4.14562 2.49123 5.04593 3.42691 5.44796 3.81252L5.45362 3.81819Z" fill="#221F1F"/><path d="M71.6351 14.5531C71.6351 14.5531 71.2387 14.3433 69.6136 13.9974C67.9546 13.6174 67.5922 14.4851 67.5922 14.4851C67.5922 14.4851 65.3159 16.5322 63.9116 17.8195C62.5017 19.067 60.8766 20.1105 59.7611 20.7002C58.6796 21.324 57.5585 21.7096 57.1281 21.4317C56.6921 21.1879 57.1281 20.5301 57.4509 19.9744C57.7736 19.3846 59.5063 17.4735 59.9423 16.9518C60.3783 16.4301 62.3998 14.349 63.2661 13.5153C64.0985 12.6477 62.615 12.3699 61.9298 12.1941C61.2447 12.0523 60.8087 11.9502 60.1235 11.9502C59.4384 11.9502 59.1836 12.4379 59.1836 12.4379C59.1836 12.4379 57.9945 13.6514 57.6321 14.0711C57.3093 14.5247 54.0195 18.0293 52.972 19.0727C51.9244 20.1502 50.4805 21.1936 50.0445 21.3297C49.6085 21.4714 48.7422 21.6756 48.0231 20.808C47.2983 19.9744 47.9155 19.3846 48.8554 18.0973C49.8293 16.8498 52.3604 14.0314 53.5835 12.6817C54.8462 11.3264 59.5063 7.6461 60.4066 6.98829C61.3069 6.33048 60.769 6.12066 60.769 6.12066C60.769 6.12066 59.9367 5.59895 59.4667 5.42316C58.9967 5.21334 58.238 5.07724 57.4792 5.07724C56.7204 5.07724 56.3977 5.5309 56.3977 5.5309C56.3977 5.5309 53.7987 7.61208 53.2947 8.06574C52.7908 8.47971 47.1567 13.8329 46.1432 14.8707C45.0956 15.9141 42.1738 18.4489 41.1603 19.2825C40.1467 20.0821 39.2124 20.4961 38.6688 20.1161C38.1252 19.7702 38.3064 19.1805 38.6688 18.6587C38.9916 18.137 41.2339 15.4661 42.0266 14.5588C42.8193 13.6571 45.2768 11.1903 46.1432 10.3227C46.9755 9.45508 50.3673 6.60835 51.3412 5.80877C52.3548 5.00919 51.0864 4.52151 51.0864 4.52151C51.0864 4.52151 50.3616 4.10754 49.1725 3.8637C47.9834 3.61985 47.7286 3.93175 47.0774 4.35138C46.3923 4.76535 41.9134 9.28496 41.4434 9.76697C40.9734 10.2206 35.5602 15.5001 34.7278 16.3337C33.8615 17.1333 31.0813 19.5264 30.5377 19.878C30.0337 20.2579 28.4426 21.3353 28.0123 20.6775C27.5423 20.0197 28.5162 19.43 28.5162 19.43C28.5162 19.43 30.9341 17.173 31.7664 16.2373C32.6328 15.3016 32.1288 13.9123 31.9816 13.5607C31.8004 13.1808 31.1492 12.1374 29.9601 11.2017C28.771 10.266 27.5423 10.1923 26.7099 10.232C25.8436 10.3 24.5809 11.0656 23.7485 11.4455C22.9161 11.8595 20.4983 13.6344 20.4983 13.6344C20.4983 13.6344 18.5505 15.3016 17.4293 16.4471C16.3478 17.5586 15.4418 18.5283 16.6706 20.791C17.8993 23.0819 20.1359 23.6037 21.0419 23.7114C21.9082 23.8135 23.0634 22.9118 23.4597 22.5999C23.8561 22.254 23.9297 22.3901 24.2921 22.9458C24.6149 23.5016 25.6284 23.8815 26.5684 24.0573C27.4687 24.1991 27.8707 23.9893 29.4958 23.5356C31.0869 23.0819 34.0823 21.3127 34.6599 20.9327C35.2374 20.5188 35.2714 21.1425 35.781 22.0102C36.285 22.8778 37.4797 23.1897 38.5273 23.2974C39.6088 23.3655 40.1184 23.1216 40.8035 22.8097C41.4887 22.4979 43.329 21.6302 43.8725 21.2446C44.4161 20.8987 44.5237 20.8647 44.7389 21.4204C44.9541 21.9421 44.9937 22.3901 46.6528 23.5016C48.2779 24.6131 51.0241 23.9893 51.6356 23.7794C52.2868 23.5696 53.4759 22.9799 53.7647 22.8041C54.0535 22.6283 54.3083 23.116 54.9538 23.7397C55.5653 24.3295 56.8337 24.2955 57.6264 23.8078C58.4192 23.2861 58.0228 23.8758 58.0228 23.8758C58.0228 23.8758 56.7601 25.4807 56.3977 25.957C55.7465 26.8133 54.8122 28.1686 53.8326 29.5353C53.3513 30.2101 51.8112 32.9718 51.4148 33.6352C51.0524 34.3271 51.1996 34.2931 51.8508 34.6049C52.4623 34.9509 54.1271 35.0586 54.5234 35.0586C54.8858 35.0586 55.0274 34.6446 55.0274 34.6446C55.0274 34.6446 57.0772 31.7072 57.734 30.6864C58.6966 29.195 60.5425 27.1989 60.5425 27.1989C60.9049 26.6999 62.0431 25.441 62.3885 25.0213C62.966 24.3635 66.2502 20.9951 67.3374 19.9857C68.4189 18.9423 71.2387 16.4415 72.0654 15.6759C72.8978 14.9104 71.6294 14.5644 71.6294 14.5644L71.6351 14.5531ZM25.3113 18.1994C24.3374 18.8572 21.7724 20.5981 21.1212 20.7683C20.5096 20.9441 20.1076 21.1482 19.7113 20.6322C19.3149 20.1105 20.47 19.1067 20.47 19.1067C20.47 19.1067 22.5991 17.2297 23.4314 16.5719C24.2978 15.9141 26.608 14.1391 27.112 13.8953C27.6159 13.6514 27.9783 13.4076 28.4483 13.8272C28.9183 14.2809 28.5219 14.6949 28.3747 14.9047C28.2671 15.1145 26.2456 17.5416 25.3057 18.2051L25.3113 18.1994Z" fill="#221F1F"/><path d="M72.8969 30.3177C72.5741 30.1816 68.7464 28.8603 67.5913 28.5824C66.4361 28.2705 61.5608 27.2952 60.9097 27.2271C60.4623 27.1817 56.7592 26.6317 55.7852 26.5636C55.0095 26.5069 53.9393 26.4332 51.9915 26.2914C50.0436 26.1553 45.4571 25.9455 42.1729 25.9115C38.8491 25.8775 30.0441 26.3651 26.794 26.5353C23.5098 26.7111 15.7467 27.8566 13.2552 28.2025C10.7638 28.5824 2.78555 30.1816 1.12647 30.7033C-0.498624 31.191 1.41525 31.9565 2.60435 32.5066C3.79345 33.0623 5.02218 32.7504 5.02218 32.7504C5.02218 32.7504 7.44 32.3308 8.66874 32.0926C9.89747 31.8488 18.8836 30.5275 21.1259 30.1816C23.3626 29.8016 31.8504 29.0361 34.1607 28.8603C36.4709 28.7185 42.9317 28.7185 44.7776 28.6845C46.6179 28.6505 52.8295 28.9964 53.1522 29.0304C56.6289 29.4274 58.7863 29.864 58.7863 29.864C58.7863 29.864 61.9629 30.4197 63.3332 30.6976C64.7431 30.9415 69.9072 32.2627 71.0226 32.7107C72.1438 33.1644 72.6477 33.1644 72.9365 33.0567C73.2253 32.9149 73.9104 31.4235 73.9104 31.4235C74.018 30.6919 73.1857 30.4878 72.8969 30.312V30.3177Z" fill="#149EC2"/></svg></span><span class="nm">Tally</span></button><button type="button" class="t4 k-photo" data-k="own" aria-label="Healthray lab and pharmacy"><span class="ph"><img class="im k-photo" src="<?php echo esc_url( $hr_up ); ?>photo-hospital.webp" alt="" loading="lazy"></span><span class="nm">Healthray lab and pharmacy</span></button><button type="button" class="t4 k-app" data-k="dr" aria-label="Doctor app"><span class="ph"><img class="im k-app" src="<?php echo esc_url( $hr_up ); ?>app-dr.webp" alt="" loading="lazy"></span><span class="nm">Doctor app</span></button><button type="button" class="t4 k-app" data-k="pt" aria-label="Patient app"><span class="ph"><img class="im k-app" src="<?php echo esc_url( $hr_up ); ?>app-pt.webp" alt="" loading="lazy"></span><span class="nm">Patient app</span></button><button type="button" class="t4 k-photo" data-k="slip" aria-label="Bill slip printer"><span class="ph"><img class="im k-photo" src="<?php echo esc_url( $hr_up ); ?>photo-bill-printer.webp" alt="" loading="lazy"></span><span class="nm">Bill slip printer</span></button><button type="button" class="t4 k-tile" data-k="tv" aria-label="TV token screen"><span class="ph"><img class="im k-tile" src="<?php echo esc_url( $hr_up ); ?>tile2-tv.webp" alt="" loading="lazy"></span><span class="nm">TV token screen</span></button><a class="ask4" href="#a-form"><b>Don't see yours?</b><span>Ask us in your free demo</span></a></div>
    <div class="det4" aria-live="polite" hidden><b></b><span></span><i></i></div>
  </div></section>

<!-- ===== Last call (approved 1 Dec 2026: Design 1, paper note) ===== -->
  <section class="sec lc lc1" id="book"><div class="in">
    <div class="lc1g">
      <div class="lc1w"><h2>Check your machines and apps with us, on a video call</h2><p class="lead">Note down your lab machines and the software you use. In the free demo, we check each one with you.</p></div>
      <div class="pad1" aria-label="Things to note for the demo"><p class="pt1">For my Healthray demo</p><ul><li><span>Lab machine name and model</span><i></i></li><li><span>Your accounts software (like Tally)</span><i></i></li><li><span>The company that sends your SMS and WhatsApp messages</span><i></i></li></ul></div>
      <div class="lc1b"><a class="btn big" href="#a-form">Book my free demo</a></div>
    </div>
  </div></section>


</div>
</div><!-- /.hr-int -->

<script id="hr-int-js">
/* Healthray: Integrations page (temp-integrations.php). No jQuery. The lead form is the normal CF7 NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,form:'integrations_demo'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- list: which tile people open, and the "Don't see yours?" tile */
  [].forEach.call(document.querySelectorAll('.l4a .t4'),function(t){t.addEventListener('click',function(){
    pushEvent('integrations_tile_open',{item:t.getAttribute('aria-label')||t.dataset.k});});});
  var ask=document.querySelector('.l4a .ask4');
  if(ask)ask.addEventListener('click',function(){pushEvent('integrations_ask_click');});

  // logo strip: bed icon on every chip, then a hidden copy so the strip loops without a gap
  var bed='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  document.querySelectorAll('#lglist .lg-badge').forEach(function(b){ b.insertAdjacentHTML('afterbegin',bed); });
  var copy=document.getElementById('lglist').cloneNode(true); copy.removeAttribute('id'); copy.setAttribute('aria-hidden','true');
  copy.querySelectorAll('img').forEach(function(i){ i.alt=''; });
  document.getElementById('lgtrack').appendChild(copy);
})();

/* list: tap a tile, its line shows */
(function(){
  // Section 3: tap a tile, its line shows under the wall
  var D={"lab": {"g": "Lab and scans", "n": "Lab machines", "l": "Results come into the report by themselves. Nobody types them."}, "bar": {"g": "Lab and scans", "n": "Barcode printers and scanners", "l": "Print sample stickers. Scan a sticker to find the patient."}, "xray": {"g": "Lab and scans", "n": "X-ray, CT and MRI images", "l": "Add the image files to the patient's report."}, "abdm": {"g": "Government", "n": "ABDM", "l": "Healthray is on the government's approved list. <a href=\"https://abdm.gov.in/our-partners\" target=\"_blank\" rel=\"noopener\">See the list</a>"}, "abha": {"g": "Government", "n": "ABHA", "l": "Make or check the patient's ABHA at the counter, with an Aadhaar OTP."}, "pmjay": {"g": "Government", "n": "PM-JAY (Ayushman Bharat)", "l": "Bill Ayushman patients in the same software."}, "wa": {"g": "Messages to patients", "n": "WhatsApp", "l": "Reports and bills reach the patient's phone."}, "sms": {"g": "Messages to patients", "n": "SMS", "l": "Report and bill messages to the patient and the doctor who sent them."}, "mail": {"g": "Messages to patients", "n": "Email", "l": "Reports and bills by email."}, "upi": {"g": "Money", "n": "UPI, card and cash", "l": "Every payment is saved on the bill."}, "link": {"g": "Money", "n": "Payment link", "l": "Send a link. The patient pays from their phone."}, "razorpay": {"g": "Money", "n": "Razorpay", "l": "Patients pay online. The payment shows on the bill."}, "pos": {"g": "Money", "n": "Card swipe machine", "l": "Card payments on your machine are linked to the bill."}, "tally": {"g": "Money", "n": "Tally", "l": "Your bills go into your accountant's Tally."}, "own": {"g": "Healthray's own parts", "n": "Healthray lab and pharmacy", "l": "One patient record. The doctor's test order reaches the lab at once."}, "dr": {"g": "Healthray's own parts", "n": "Doctor app", "l": "Doctors see appointments and reports on their phone."}, "pt": {"g": "Healthray's own parts", "n": "Patient app", "l": "Patients get their prescription on their phone."}, "slip": {"g": "Printers and screens", "n": "Bill slip printer", "l": "Print small bills at the counter."}, "tv": {"g": "Printers and screens", "n": "TV token screen", "l": "Shows the next token number on the TV and calls it out."}};
  var sec=document.querySelector('.l4a'); if(!sec) return; var det=sec.querySelector('.det4');
  sec.querySelectorAll('.t4').forEach(function(t){ t.setAttribute('aria-pressed','false'); t.addEventListener('click',function(){
    var d=D[t.dataset.k]; sec.querySelectorAll('.t4').forEach(function(x){x.setAttribute('aria-pressed',x===t?'true':'false');});
    det.querySelector('b').innerHTML=(t.dataset.k==='tally'?'Tally':d.n); det.querySelector('span').innerHTML=d.l; det.querySelector('i').textContent=d.g; det.hidden=false;
  }); });
})();
/* tap card opens right under the tapped tile */
(function(){
  /* Strict QA (1 Dec 2026) integrations: show the tap line right under the tapped tile */
  var wall=document.querySelector('.l4a .wall4'), det=document.querySelector('.l4a .det4'); if(!wall||!det) return;
  wall.appendChild(det); det.classList.add('pop');
  var x=document.createElement('button'); x.type='button'; x.className='x4'; x.setAttribute('aria-label','Close'); x.textContent='\u00d7'; det.appendChild(x);
  var cur=null;
  function close(){ det.hidden=true; if(cur){cur.setAttribute('aria-pressed','false'); cur.focus({preventScroll:true});} cur=null; }
  function place(t){
    var W=wall.clientWidth, w=Math.min(400,W), l=t.offsetLeft+t.offsetWidth/2-w/2;
    l=Math.max(0,Math.min(l,W-w));
    det.style.width=w+'px'; det.style.left=l+'px'; det.style.top=(t.offsetTop+t.offsetHeight+12)+'px';
    det.style.setProperty('--ax',Math.max(16,Math.min(w-30,t.offsetLeft+t.offsetWidth/2-l-7))+'px');
    var r=det.getBoundingClientRect(); if(r.bottom>innerHeight-12) window.scrollBy({top:r.bottom-innerHeight+24,behavior:'smooth'});
  }
  wall.querySelectorAll('.t4').forEach(function(t){ t.addEventListener('click',function(){
    if(cur===t && !det.hidden){ close(); return; }
    cur=t; requestAnimationFrame(function(){ place(t); });
  }); });
  x.addEventListener('click',function(e){ e.stopPropagation(); close(); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape' && !det.hidden) close(); });
  document.addEventListener('click',function(e){ if(!det.hidden && !det.contains(e.target) && !e.target.closest('.t4')) close(); });
  window.addEventListener('resize',function(){ if(cur && !det.hidden) place(cur); });
})();
</script>
