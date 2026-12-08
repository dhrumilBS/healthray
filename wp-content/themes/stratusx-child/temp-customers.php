<?php
/**
 * Template Name: Healthray - Customers
 * Template Post Type: page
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

/*
 * Customer list. Each entry: name, place, beds ('' if none) and the tile:
 *   'l' => array(url, width, height, display width)   logo
 *   'p' => array(url, width, height)                   photo filling the tile
 *   't' => 'SGL'                                       text tile
 */
$hr_groups = array(
	array('college', 'Medical colleges', 'and more', 'medical colleges', array(
		array('Sri Manakula Vinayagar Medical College', 'Puducherry', '1,100', 'l' => array($hr_logo . 'shri-manakula-vinayak-medical-college.webp', 502, 170, 148)),
		array('Heritage Medical College', 'Varanasi, Uttar Pradesh', '1,000', 'l' => array($hr_logo . 'heritage-medical-college.webp', 401, 150, 148)),
		array('Mamta Medical College &amp; Hospital', 'Siwan, Bihar', '670', 'l' => array($hr_logo . 'mamta-medical-college-hospital.webp', 433, 433, 76)),
	)),
	array('hospital', 'Hospitals', 'and many more', 'hospitals', array(
		array('Jabalpur Hospital &amp; Research Centre', 'Jabalpur, Madhya Pradesh', '300+', 'l' => array($hr_logo . 'jabalpur-hospital-research-center.webp', 541, 176, 142)),
		array('Jeevan Rekha Hospital', 'Raiganj, West Bengal', '220', 'l' => array($hr_logo . 'jeevan-rekha-hospital.webp', 525, 150, 150)),
		array('Universal Hospital', 'Surat, Gujarat', '200', 'l' => array($hr_logo . 'universal-hospital.webp', 4573, 880, 168)),
		array('Vibrant Multi-Speciality Hospital', 'Vapi, Gujarat', '200+', 'l' => array($hr_logo . 'vibrant-hospital.webp', 1600, 489, 147)),
		array('Lotus Hospital', 'Valsad, Gujarat', '200', 'p' => array($hr_media . '2026/10/Lotus-Hospital-768x432.webp', 768, 432)),
		array('Shraddha Aarogya Mandir Hospital', 'Vapi, Gujarat', '150', 'l' => array($hr_media . '2025/08/Shraddha-Arogya-Mandir.webp', 900, 270, 168)),
		array('HZB Arogyam Multispeciality Hospital', 'Hazaribagh, Jharkhand', '150', 'l' => array($hr_logo . 'hzb-arogyam-multispeciality-hospital.webp', 1336, 534, 130)),
		array('Parivar Super Speciality Hospital', 'Madhya Pradesh', '140', 'l' => array($hr_logo . 'parivar-super-speciality-hospital.webp', 454, 124, 155)),
		array('PIMS Multi-Superspeciality Hospital', 'Udaipur, Rajasthan', '120', 'l' => array($hr_logo . 'pims-multi-superspeciality-hospital.webp', 1732, 573, 144)),
		array('Prabh Aasra Charitable Hospital', 'Punjab', '120', 'l' => array($hr_logo . 'prabh-aasra-charitable-hospital.webp', 575, 150, 158)),
		array('Budha Baba Multispeciality Hospital', 'Cuttack, Odisha', '100', 'l' => array($hr_logo . 'budha-baba-multispeciality-hospital.webp', 239, 240, 70)),
		array('Rainbow Super Speciality Hospital', 'Vapi, Gujarat', '100', 'p' => array($hr_media . '2026/10/Rainbow-Hospital-768x432.webp', 768, 432)),
		array('Heritage Hospital', 'Noida, Uttar Pradesh', '100', 'l' => array($hr_logo . 'heritage-hospital.webp', 640, 222, 159)),
		array('Gastron Super Speciality Hospital', 'Surat, Gujarat', '', 'l' => array($hr_media . '2024/06/Gastron.webp', 301, 100, 144)),
		array('Oriental Lily Hospital', 'Pune, Maharashtra', '', 'l' => array($hr_media . '2024/04/Oriental-Lily-Hospital.webp', 150, 150, 72)),
		array('Shushrusha Hospital', 'Navi Mumbai, Maharashtra', '', 'l' => array($hr_media . '2024/06/Shushrusha-Hospital.webp', 523, 100, 168)),
		array('Tanvir Hospital', 'Hyderabad, Telangana', '', 'l' => array($hr_media . '2024/10/Tanvir-Hospital.webp', 151, 68, 121)),
		array('GM Hospital', 'Mathura, Uttar Pradesh', '', 'l' => array($hr_media . '2024/09/GM-Hospital.webp', 100, 100, 70)),
		array('SGL Charitable Hospital', 'Jalandhar, Punjab', '', 't' => 'SGL'),
	)),
	array('clinic', 'Clinics', 'and many more', 'clinics', array(
		array('Lilavati Clinic &amp; Wellness', 'Ahmedabad, Gujarat', '', 'p' => array($hr_media . '2025/11/Lilavati-Clinic-Wellness-768x367.webp', 768, 367)),
		array('Dave Eye Hospital', 'Surat, Gujarat', '', 'l' => array($hr_media . '2025/08/Dr.-Dave-Eye-Hospital.webp', 732, 702, 72)),
		array('Modi Children Hospital', 'Vyara, Gujarat', '', 'l' => array($hr_media . '2025/08/Modi-Children-Hospital.webp', 1193, 712, 109)),
		array('Zenith Doctor House', 'Valsad, Gujarat', '', 'l' => array($hr_media . '2025/08/Zenith-Doctor-House.webp', 800, 252, 145)),
		array('Mehta Hospital', 'Valsad, Gujarat', '', 'l' => array($hr_media . '2025/08/Mehta-Hospital.webp', 559, 173, 148)),
		array('Pardi Hospital', 'Vapi, Gujarat', '', 'l' => array($hr_media . '2025/08/Pardi-Hospital.webp', 534, 198, 137)),
		array('Kanha Medical Centre', 'Chegur, Telangana', '', 'l' => array($hr_media . '2025/04/Kanha-Medical-Centre.webp', 150, 150, 70)),
		array('Chakraa Medical Center', 'Tiruppur, Tamil Nadu', '', 'l' => array($hr_media . '2024/09/Chakraa-Medical-Center.webp', 102, 100, 73)),
		array('Kishori Hospital', 'Bargarh, Odisha', '', 'l' => array($hr_media . '2025/04/Kishori-Hospital.webp', 150, 150, 76)),
	)),
	array('lab', 'Labs', 'and many more', 'labs', array(
		array('Pratham Laboratory', 'Surat, Gujarat', '', 'l' => array($hr_media . '2024/01/Pratham-lab-1.webp', 137, 137, 76)),
		array('Om Pathology Lab', 'Surat, Gujarat', '', 'l' => array($hr_media . '2024/06/Om-Pathology-Lab-Healthray.webp', 137, 137, 76)),
		array('Diabcare Laboratory', 'Mumbai, Maharashtra', '', 'l' => array($hr_media . '2024/01/Diabcare-lab-1.webp', 137, 137, 76)),
		array('Bansal Diagnostics', 'Kurukshetra, Haryana', '', 'l' => array($hr_media . '2024/06/Bansal-Diagnostics-Healthray.webp', 137, 137, 76)),
		array('Omed Diagnostics', 'Cachar, Assam', '', 'l' => array($hr_media . '2024/06/Omed-Diagnostics-Healthray.webp', 137, 137, 76)),
		array('Lab of Shiv Krishna Hospital', 'Ghaziabad, Uttar Pradesh', '', 'l' => array($hr_media . '2024/06/Shiv-Krishna-Hospital-Healthray.webp', 137, 137, 76), 'alt' => 'Shiv Krishna Hospital logo'),
		array('Lab of Jeevan Rekha Hospital', 'Raiganj, West Bengal', '', 'l' => array($hr_logo . 'jeevan-rekha-hospital.webp', 525, 150, 150), 'alt' => 'Jeevan Rekha Hospital logo'),
	)),
	array('pharmacy', 'Pharmacies', 'and many more', 'pharmacies', array(
		array('Universal Pharmacy', 'Surat, Gujarat', '', 'l' => array($hr_media . '2024/02/Universal-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Beladiya Pharmacy', 'Surat, Gujarat', '', 'l' => array($hr_media . '2024/02/Beladiya-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Raaz Pharmacy', 'Gujarat', '', 'l' => array($hr_media . '2024/02/Raaz-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Satva Pharmacy', 'Gujarat', '', 'l' => array($hr_media . '2024/02/Satva-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Suhani Pharmacy', 'Gujarat', '', 'l' => array($hr_media . '2024/02/Suhani-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Om Medical', 'Gujarat', '', 't' => 'OM'),
		array('Naritva Medical Store', 'Gujarat', '', 'l' => array($hr_media . '2024/02/Naritva-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Radient Pharmacy', 'Gujarat', '', 'l' => array($hr_media . '2024/02/Radient-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Sonani Dental Pharmacy', 'Gujarat', '', 'l' => array($hr_media . '2024/02/Sonani-Denrtal-Pharmacy-Healthray.webp', 150, 150, 76)),
		array('Shushrusha Ayurvedic &amp; Panchkarma', 'Maharashtra', '', 't' => 'SAP'),
		array('MediCeylon Pharmacy', 'Welipenna, Sri Lanka', '', 'l' => array($hr_media . '2025/04/MediCeylon-Pharmacy.webp', 150, 150, 76)),
	)),
);

/**
 * One customer tile (logo, photo or text) with name, place and beds.
 * @param array $c Customer entry from $hr_groups.
 */
function hr_cus_entry($c)
{
	echo '<li class="ce">';
	if (isset($c['l'])) {
		$alt = isset($c['alt']) ? $c['alt'] : $c[0] . ' logo';
		printf('<span class="lg"><img src="%s" alt="%s" width="%d" height="%d" style="--w:%d" loading="lazy" decoding="async"></span>', esc_url($c['l'][0]), $alt, (int) $c['l'][1], (int) $c['l'][2], (int) $c['l'][3]);
	} elseif (isset($c['p'])) {
		printf('<span class="lg ph"><img src="%s" alt="%s, %s" width="%d" height="%d" loading="lazy" decoding="async"></span>', esc_url($c['p'][0]), $c[0], esc_attr($c[1]), (int) $c['p'][1], (int) $c['p'][2]);
	} else {
		echo '<span class="lg tx" aria-hidden="true">' . esc_html($c['t']) . '</span>';
	}
	echo '<span class="ct"><b>' . $c[0] . '</b><span class="pl"><span><i>' . esc_html($c[1]) . '</i>';
	if ('' !== $c[2]) {
		echo ' <i class="nb">' . esc_html($c[2]) . '&nbsp;beds</i>';
	}
	echo '</span></span></span></li>';
}
?>
<style id="hr-cus-css">
.hr-cus{--hr-sticky:127px}@media (max-width:1024px){.hr-cus{--hr-sticky:104px}}
/* Healthray: Our Customers page ("Healthray customers"). Every rule is scoped under .hr-cus so it does not touch the theme.
   Built 2026.12.07 from the approved page. Do not edit by hand without telling marketing: the design was approved section by section. */

/* theme guard: stop common theme / Bootstrap rules from leaking into the page */
.hr-cus :where(h1,h2,h3,h4,h5,h6){font-family:inherit;text-transform:none;font-style:normal;text-shadow:none;margin:0}
.hr-cus :where(p,li,span,small,b,strong,label,figcaption,blockquote,summary,details,i,em,mark){font-family:inherit;text-transform:none}
.hr-cus :where(h1,h2,h3,h4,h5,h6){color:inherit;line-height:inherit;letter-spacing:inherit;padding:0;border:0;background:none}
.hr-cus :where(p,li,span,label,summary,dd,dt){font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit;font-weight:inherit;margin:0}
.hr-cus :where(img,video,svg,picture){border:0;border-radius:0;box-shadow:none;max-width:100%;padding:0;background:none}
.hr-cus :where(figure,figcaption,section,article,blockquote){margin:0;padding:0;border:0;quotes:none;font-style:normal;background:none;box-shadow:none;text-align:inherit;font-size:inherit;line-height:inherit;color:inherit;letter-spacing:inherit}
.hr-cus :where(blockquote)::before,.hr-cus :where(blockquote)::after{content:none}
.hr-cus :where(ul,ol){margin:0;padding:0;list-style:none}
.hr-cus :where(li){margin:0;padding:0;list-style:none}
.hr-cus :where(li)::before{content:none}
.hr-cus :where(summary){display:block}
.hr-cus :where(button,input,select,textarea){font-family:inherit;text-transform:none;letter-spacing:normal;height:auto;line-height:normal;box-shadow:none;margin:0}
.hr-cus :where(a,button){text-shadow:none;text-transform:none}
.hr-cus :where(details){border:0;padding:0;margin:0}
.hr-cus .card{border:0}
.hr-cus .lead{font-weight:400}
.hr-cus .btn{letter-spacing:normal;text-transform:none;box-shadow:none;border:0;white-space:normal;height:auto}
.hr-cus .btn,.hr-cus .btn:hover,.hr-cus .btn:focus,.hr-cus .btn:visited{color:#fff}
.hr-cus .in{opacity:1}
/* "Book a demo" buttons and the "See the customer list" link jump inside the page: leave room for the sticky header */
.hr-cus section[id],.hr-cus #a-form{scroll-margin-top:var(--hr-sticky,100px)}

@font-face{font-family:"Mulish Fallback";src:local("Arial"),local("ArialMT");font-weight:100 599;size-adjust:104%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:600 649;size-adjust:96.8%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:650 749;size-adjust:99.9%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
@font-face{font-family:"Mulish Fallback";src:local("Arial Bold"),local("Arial-BoldMT");font-weight:750 900;size-adjust:102.3%;ascent-override:96%;descent-override:24%;line-gap-override:0%}
.hr-cus{--ink:#0d1b3e; --navy:#1b3c74; --blue:#0f68ea; --blue-d:#0b57c7; --sky:#8ec0ff;
  --tint:#eff4ff; --slate:#475569; --line:#d8e2f2; --white:#ffffff; --star:#f5a623;
  --font:"Mulish","Mulish Fallback",system-ui,-apple-system,"Segoe UI",sans-serif;
  color-scheme:light;}
.hr-cus,.hr-cus *{box-sizing:border-box}
.hr-cus [hidden]{display:none!important}
.hr-cus{background:var(--white);color:var(--slate);font-family:var(--font);font-size:16px;line-height:1.5}
.hr-cus p,.hr-cus h1,.hr-cus h2,.hr-cus h3,.hr-cus ul,.hr-cus figure{margin:0;padding:0}
.hr-cus ul{list-style:none}
.hr-cus button,.hr-cus input{font-family:inherit}
.hr-cus .hr-page{container-type:inline-size}
.hr-cus .in{max-width:1200px;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
.hr-cus button:focus-visible,.hr-cus input:focus-visible,.hr-cus a:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-cus .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--blue);color:var(--white);font-weight:800;text-decoration:none;border:0;border-radius:12px;padding:15px 26px;font-size:16px;cursor:pointer;line-height:1.2;min-height:48px}
.hr-cus .btn:hover{background:var(--blue-d)}
.hr-cus .lead{font-size:18px;line-height:1.55}
.hr-cus .faces{display:flex;flex:none}
.hr-cus .faces img{width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--white);background:var(--white)}
.hr-cus .faces img+img{margin-left:-10px}
.hr-cus .tiles{display:flex;gap:8px;flex:none}
.hr-cus .tiles span{width:46px;height:46px;border-radius:10px;background:var(--white);display:grid;place-items:center;padding:6px}
.hr-cus .tiles img{max-width:100%;max-height:100%;display:block}
.hr-cus .small{font-size:13.5px}
.hr-cus .hrow{display:flex;align-items:center;gap:14px}
.hr-cus .hrow p{font-size:15px;color:#dce6f5;min-width:0}
.hr-cus .hrow p b{color:var(--white)}
.hr-cus .card{background:var(--white);border-radius:20px;padding:28px;color:var(--slate);box-shadow:0 24px 60px rgba(5,12,32,.35);display:flex;flex-direction:column;gap:14px;min-width:0}
.hr-cus .card h2{font-size:26px;font-weight:800;color:var(--ink);letter-spacing:-.01em}
.hr-cus .sec{padding-block:76px}
.hr-cus .sec.tint{background:var(--tint)}
.hr-cus .sh{display:flex;flex-direction:column;gap:12px;margin-bottom:40px;max-width:780px}
.hr-cus .sh h2{font-size:44px;font-weight:800;color:var(--navy);letter-spacing:-.02em;line-height:1.12;text-wrap:balance}
.hr-cus .sh p.lead{max-width:62ch}
@container (max-width: 820px){
.hr-cus .sec{padding-block:44px}
.hr-cus .sh{margin-bottom:24px}
.hr-cus .sh h2{font-size:30px}
.hr-cus .lead{font-size:16.5px}
.hr-cus .card{order:2;padding:22px}
.hr-cus .card h2{font-size:22px}
.hr-cus .hrow{align-items:flex-start;flex-wrap:wrap}
.hr-cus .hrow p{flex:1 1 130px}
}
.hr-cus .hr-page p,.hr-cus .hr-page li,.hr-cus .hr-page h3,.hr-cus .hr-page summary{text-wrap:pretty}
.hr-cus .hr-page h1,.hr-cus .hr-page h2{text-wrap:balance}
.hr-cus .card{border-radius:24px}
@container (max-width: 820px){
.hr-cus .card{border-radius:18px}
}
.hr-cus .sh{gap:14px}
.hr-cus .card h2{text-wrap:balance}
.hr-cus .nw{white-space:nowrap}
.hr-cus .sx .eb{font-size:17px;font-weight:800;letter-spacing:.01em;line-height:1.3;margin:0}
.hr-cus .sx .hl1{font-size:54px;font-weight:800;letter-spacing:-.025em;line-height:1.08;text-wrap:balance;max-width:13em}
@container (max-width: 820px){
.hr-cus .sx .eb{font-size:15px}
.hr-cus .sx .hl1{font-size:34px;line-height:1.1}
}
.hr-cus .l-hero{background:var(--white);color:var(--slate)}
.hr-cus .l-hero>.in{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);grid-template-rows:1fr auto auto 1fr;gap:0 56px;padding-block:60px 56px}
.hr-cus .l-copy{display:flex;flex-direction:column;gap:14px;grid-column:1;grid-row:2;min-width:0}
.hr-cus .l-trust{display:flex;flex-direction:column;gap:14px;grid-column:1;grid-row:3;margin-top:26px;min-width:0}
.hr-cus .l-hero .card{grid-column:2;grid-row:1 / 5;align-self:center}
.hr-cus .l-hero .eb{color:var(--blue)}
.hr-cus .l-hero .hl1{color:var(--navy)}
.hr-cus .l-hero .hrow p{color:var(--slate)}
.hr-cus .l-hero .hrow p b{color:var(--ink)}
.hr-cus .l-hero .tiles span{border:1px solid var(--line)}
.hr-cus .l-hero .faces img{border-color:var(--white)}
.hr-cus .l-hero .card{box-shadow:0 22px 56px rgba(27,60,116,.16);border:1px solid var(--line)}
@container (max-width: 820px){
.hr-cus .l-hero>.in{grid-template-columns:minmax(0,1fr);grid-template-rows:none;gap:22px;padding-block:32px 36px}
.hr-cus .l-copy,.hr-cus .l-trust,.hr-cus .l-hero .card{grid-column:auto;grid-row:auto;order:0}
.hr-cus .l-trust{margin-top:0}
}
.hr-cus .nb{display:grid;grid-template-columns:92px minmax(0,1fr);gap:8px 16px;align-items:center}
@container (max-width: 900px){
.hr-cus .nb{grid-template-columns:76px minmax(0,1fr)}
}
.hr-cus .hr-page p,.hr-cus .hr-page li,.hr-cus .hr-page figcaption{text-wrap:pretty}
.hr-cus .tiles span{width:56px;height:56px;padding:5px}
@container (max-width: 900px){
.hr-cus .small{font-size:14.5px}
}
.hr-cus .ih .hl1{max-width:13.5em}
.hr-cus .qd{border-bottom:1px solid var(--line)}
.hr-cus .qd summary{list-style:none;cursor:pointer;display:grid;grid-template-columns:minmax(0,1fr) 22px;gap:20px;align-items:center;padding:22px 0;font-size:20px;line-height:1.35;font-weight:800;color:var(--ink)}
.hr-cus .qd summary::-webkit-details-marker{display:none}
.hr-cus .qd summary::after{content:"";width:18px;height:18px;justify-self:end;background:linear-gradient(var(--navy),var(--navy)) center/18px 2.5px no-repeat,linear-gradient(var(--navy),var(--navy)) center/2.5px 18px no-repeat;transition:transform .2s}
.hr-cus .qd[open] summary::after{transform:rotate(45deg)}
.hr-cus .qd summary:hover{color:var(--navy)}
.hr-cus .qd summary:focus-visible{outline:2px solid var(--blue);outline-offset:4px;border-radius:4px}
.hr-cus .qd p{margin:-6px 0 0;padding:0 44px 24px 0;font-size:17.5px;line-height:1.6;color:var(--slate);max-width:44em}
@media (prefers-reduced-motion: reduce){
.hr-cus .qd summary::after{transition:none}
}
@container (max-width: 760px){
.hr-cus .qd summary{font-size:18px;padding:18px 0}
.hr-cus .qd p{padding-right:0;font-size:17px}
}
.hr-cus .card h2{line-height:1.25}
.hr-cus .tiles img{width:100%;height:100%;object-fit:contain;max-width:none;max-height:none}
.hr-cus .ch .hl1{max-width:14.5em;font-size:50px}
.hr-cus .ch .sub1{font-size:18px;line-height:1.5;max-width:31em;margin:0}
.hr-cus .l-hero.ch .sub1{color:var(--slate)}
.hr-cus .ch .jump{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;font-size:17px;font-weight:800;text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:5px;padding:10px 0;margin:-4px 0 -10px;min-height:44px}
.hr-cus .l-hero.ch .jump{color:var(--blue);text-decoration-color:rgba(15,104,234,.4)}
.hr-cus .ch .jump:hover{text-decoration-color:currentColor}
.hr-cus .ch .jump svg{flex:none}
@container (max-width: 820px){
.hr-cus .ch .hl1{font-size:32px}
.hr-cus .ch .sub1{font-size:16.5px}
.hr-cus .ch .jump{font-size:16.5px}
}
.hr-cus .ch-t>.in:first-child{padding-bottom:40px}
.hr-cus .ch-t>.in+.in{display:block;padding-top:0;padding-bottom:64px}
.hr-cus .ctiles{display:grid;grid-template-columns:1.32fr 1fr 1.18fr 1fr;gap:18px}
.hr-cus .ct{margin:0;min-width:0}
.hr-cus .ct img{display:block;width:100%;height:210px;object-fit:cover;border-radius:16px;max-width:none}
.hr-cus .ct-a img{object-position:40% 60%}
.hr-cus .ct-b img{object-position:60% 40%}
.hr-cus .ct-c img{object-position:40% 50%}
.hr-cus .ct-d img{object-position:45% 45%}
.hr-cus .ct figcaption{display:flex;flex-direction:column;gap:1px;padding:10px 2px 0}
.hr-cus .ct figcaption b{font-size:16px;line-height:1.3;color:var(--ink);font-weight:800}
.hr-cus .ct figcaption span{font-size:14.5px;color:var(--slate)}
@container (max-width: 900px){
.hr-cus .ch-t>.in:first-child{padding-bottom:28px}
.hr-cus .ch-t>.in+.in{padding-top:0;padding-bottom:44px}
.hr-cus .ctiles{grid-template-columns:1fr 1fr;gap:18px 12px}
.hr-cus .ct img{height:118px;border-radius:12px}
.hr-cus .ct figcaption b{font-size:14.5px}
.hr-cus .ct figcaption span{font-size:14px}
}
.hr-cus .cl{scroll-margin-top:60px}
.hr-cus .cl .sh{margin-bottom:28px}
.hr-cus .cl ul{list-style:none;margin:0;padding:0}
.hr-cus .cl-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px 24px}
.hr-cus .cl-types{display:flex;flex-wrap:wrap;gap:8px}
.hr-cus .cl-types button{font:700 15.5px/1.2 var(--font);min-height:44px;padding:8px 18px;border-radius:999px;border:1.5px solid var(--line);background:var(--white);color:var(--ink);cursor:pointer}
.hr-cus .cl-types button:hover{border-color:#b3c4e3}
.hr-cus .cl-types button[aria-pressed="true"]{background:var(--ink);border-color:var(--ink);color:var(--white)}
.hr-cus .lg{display:flex;align-items:center;justify-content:center;background:var(--white);border:1px solid var(--line);border-radius:14px;overflow:hidden;flex:none}
.hr-cus .lg img{display:block;width:calc(var(--w) * var(--k,1) * 1px);height:auto;max-width:84%}
.hr-cus .lg.ph img{width:100%;height:100%;max-width:none;object-fit:cover}
.hr-cus .lg.tx{font-size:calc(26px * var(--k,1));font-weight:800;letter-spacing:.04em;color:var(--navy)}
.hr-cus .ce .ct{display:block;min-width:0}
.hr-cus .ce b{display:block;font-size:16px;font-weight:800;color:var(--ink);line-height:1.3}
.hr-cus .ce .pl{display:block;overflow:hidden;font-size:14.5px;color:var(--slate);line-height:1.4;margin-top:3px}
.hr-cus .ce .pl>span{display:flex;flex-wrap:wrap;margin-left:-16px}
.hr-cus .ce .pl i{font-style:normal;position:relative;padding-left:16px}
.hr-cus .ce .pl i.nb{white-space:nowrap}
.hr-cus .ce .pl i::before{content:"·";position:absolute;left:6px}
.hr-cus .cg h3{font-size:22px;font-weight:800;color:var(--navy);line-height:1.2;letter-spacing:-.01em}
.hr-cus .c1 .cg{padding-top:40px}
.hr-cus .c1 .cg h3{padding-bottom:14px;margin-bottom:22px;border-bottom:1px solid var(--line)}
.hr-cus .c1 .cg-list{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:30px 20px}
.hr-cus .c1 .lg{height:108px;margin-bottom:12px}
@container (max-width: 1040px){
.hr-cus .c1 .cg-list{grid-template-columns:repeat(4,minmax(0,1fr))}
}
@container (max-width: 820px){
.hr-cus .c1 .cg-list{grid-template-columns:repeat(3,minmax(0,1fr))}
}
@container (max-width: 560px){
.hr-cus .c1 .cg{padding-top:30px}
.hr-cus .c1 .cg h3{font-size:20px;padding-bottom:12px;margin-bottom:18px}
.hr-cus .c1 .cg-list{grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 12px}
.hr-cus .c1 .lg{height:88px;margin-bottom:10px;--k:.78}
.hr-cus .c1 .ce b{font-size:15.5px}
.hr-cus .c1 .ce .ct span{font-size:14.5px}
}
.hr-cus .cl .cg[hidden]{display:none!important}
.hr-cus .c1 .pl i.nb{flex-basis:100%}
.hr-cus .c1 .cmore .lg{flex-direction:column;gap:3px;margin:0 12px 12px 0;background:var(--tint);border-color:#cfdcf3;border-radius:14px;overflow:visible;position:relative;
  box-shadow:6px 6px 0 -1px var(--white),6px 6px 0 0 #dbe5f6,12px 12px 0 -1px var(--white),12px 12px 0 0 #e6edf9}
.hr-cus .c1 .cmore b{font-size:19px;font-weight:800;color:var(--navy);line-height:1.2}
.hr-cus .c1 .cmore .lg span{font-size:14.5px;font-weight:600;color:var(--slate);line-height:1.3}
@container (max-width: 560px){
.hr-cus .c1 .cmore .lg{margin:0 10px 10px 0;box-shadow:5px 5px 0 -1px var(--white),5px 5px 0 0 #dbe5f6,10px 10px 0 -1px var(--white),10px 10px 0 0 #e6edf9}
.hr-cus .c1 .cmore b{font-size:17px}
}
.hr-cus .rs{scroll-margin-top:60px}
.hr-cus .rs .ph{position:relative;overflow:hidden;background:#dfe7f5}
.hr-cus .rs .ph img{position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:cover;max-width:none}
.hr-cus .rs .who{display:flex;flex-direction:column;gap:2px}
.hr-cus .rs .who b{font-size:17px;font-weight:800;color:var(--ink);line-height:1.3}
.hr-cus .rs .who span{font-size:14.5px;color:var(--slate);line-height:1.4}
.hr-cus .rs .what{font-size:16px;font-weight:700;color:var(--navy);line-height:1.35}
.hr-cus .rs .bn{display:flex;align-items:stretch;gap:14px}
.hr-cus .rs .bn>span{display:flex;flex-direction:column;min-width:0}
.hr-cus .rs .bn i{font-style:normal;font-size:14.5px;font-weight:800;color:var(--slate);line-height:1.2;margin-bottom:4px}
.hr-cus .rs .bn b{margin-top:auto;font-weight:800;line-height:1;letter-spacing:-.02em;font-variant-numeric:tabular-nums;white-space:nowrap}
.hr-cus .rs .bn em{font-style:normal;font-size:14.5px;line-height:1.3;margin-top:5px;color:var(--slate);white-space:nowrap}
.hr-cus .rs .bn .b b{font-size:26px;color:#6b7a94}
.hr-cus .rs .bn .n b{font-size:42px;color:var(--ink)}
.hr-cus .rs .bn .n em{color:var(--ink);font-weight:700}
.hr-cus .rs .bn .ar{align-self:flex-end;font-size:22px;font-weight:800;color:var(--blue);line-height:1;padding-bottom:26px;flex:none}
.hr-cus .rs .rl{display:inline-flex;align-items:center;gap:6px;min-height:44px;font-size:16px;font-weight:800;color:var(--blue);text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:4px}
.hr-cus .rs .rl:hover{color:var(--navy)}
.hr-cus .rs .r-all{margin-top:30px}
.hr-cus .rs .r-all .rl{font-size:17px}
.hr-cus .r1-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:20px}
.hr-cus .r1 .rc{grid-column:span 2;display:flex;flex-direction:column;background:var(--white);border:1px solid var(--line);border-radius:16px;overflow:hidden}
.hr-cus .r1 .rc .ph{aspect-ratio:16/9}
.hr-cus .r1 .rc .tx{display:flex;flex-direction:column;gap:10px;padding:20px 22px 12px;flex:1}
.hr-cus .r1 .rc .bn{margin-top:6px}
.hr-cus .r1 .rc .rl{margin-top:auto;align-self:flex-start}
.hr-cus .r1 .rc.w{grid-column:span 3;flex-direction:row}
.hr-cus .r1 .rc.w .ph{aspect-ratio:auto;flex:0 0 46%}
.hr-cus .r1 .rc.w .tx{padding:22px 24px 12px}
@container (max-width: 900px){
.hr-cus .r1-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.hr-cus .r1 .rc,.hr-cus .r1 .rc.w{grid-column:span 1;flex-direction:column}
.hr-cus .r1 .rc.w .ph{aspect-ratio:16/9;flex:none}
}
@container (max-width: 560px){
.hr-cus .r1-grid{grid-template-columns:minmax(0,1fr);gap:14px}
.hr-cus .r1 .rc .tx,.hr-cus .r1 .rc.w .tx{padding:16px 16px 8px;gap:8px}
.hr-cus .rs .bn .n b{font-size:36px}
.hr-cus .rs .bn .b b{font-size:23px}
}
.hr-cus .hv{scroll-margin-top:60px}
.hr-cus .hv .hv-p{position:relative;display:block;width:100%;overflow:hidden;background:#dfe7f5;border:0;padding:0;margin:0;border-radius:16px;color:var(--ink);font:inherit;text-align:left;cursor:pointer;-webkit-appearance:none;appearance:none}
.hr-cus .hv .hv-p[hidden]{display:none}
.hr-cus .hv .hv-p img{position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:cover;max-width:none}
.hr-cus .hv .hv-pb{position:absolute;left:12px;bottom:12px;display:inline-flex;align-items:center;gap:7px;height:40px;padding:0 16px 0 11px;border-radius:999px;background:var(--white);color:var(--ink);font-size:14.5px;font-weight:800;line-height:1;box-shadow:0 2px 10px rgba(13,27,62,.28);transition:background .15s,color .15s}
.hr-cus .hv .hv-pb svg{color:var(--blue);flex:none;transition:color .15s}
.hr-cus .hv .hv-p:hover .hv-pb,.hr-cus .hv .hv-p:focus-visible .hv-pb{background:var(--blue);color:var(--white)}
.hr-cus .hv .hv-p:hover .hv-pb svg,.hr-cus .hv .hv-p:focus-visible .hv-pb svg{color:var(--white)}
.hr-cus .hv .hv-p:focus-visible{outline:3px solid var(--blue);outline-offset:3px}
.hr-cus .hv .tx{display:flex;flex-direction:column;gap:5px;min-width:0}
.hr-cus .hv .who{display:flex;flex-wrap:wrap;align-items:baseline;gap:2px 10px}
.hr-cus .hv .who b{font-size:17px;font-weight:800;color:var(--ink);line-height:1.3}
.hr-cus .hv .who span{font-size:14.5px;color:var(--slate);line-height:1.4;white-space:nowrap}
.hr-cus .hv .role{font-size:14.5px;color:var(--slate);line-height:1.45;overflow:hidden}
.hr-cus .hv .role>span{display:flex;flex-wrap:wrap;margin-left:-16px}
.hr-cus .hv .role i{font-style:normal;position:relative;padding-left:16px}
.hr-cus .hv .role i+i::before{content:"·";position:absolute;left:6px}
.hr-cus .hv .talk{font-size:15.5px;color:var(--ink);line-height:1.5;margin-top:3px}
.hr-cus .hv .talk b{font-weight:800}
.hr-cus .hv .rl{display:inline-flex;align-items:center;gap:6px;min-height:44px;font-size:17px;font-weight:800;color:var(--blue);text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:4px}
.hr-cus .hv .rl:hover{color:var(--navy)}
.hr-cus .hv .hv-all{margin-top:30px}
.hr-cus .hv-d{position:fixed;inset:0;margin:auto;width:fit-content;height:fit-content;max-width:none;max-height:none;border:0;padding:0;background:transparent;overflow:visible;color:#fff;font-family:var(--font)}
.hr-cus .hv-d::backdrop{background:rgba(8,15,35,.96)}
.hr-cus .hv-d .hd{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:10px}
.hr-cus .hv-d .cp{display:flex;flex-direction:column;gap:1px;min-width:0}
.hr-cus .hv-d .cp b{font-size:16px;font-weight:800;color:#fff;line-height:1.3}
.hr-cus .hv-d .cp span{font-size:14.5px;color:#c9d6ec;line-height:1.4}
.hr-cus .hv-d .x{flex:none;display:grid;place-items:center;width:44px;height:44px;min-width:44px;min-height:44px;margin:0;padding:0;border-radius:50%;border:1.5px solid rgba(255,255,255,.5);background:transparent;color:#fff;font:400 18px/1 system-ui,sans-serif;text-align:center;box-shadow:none;cursor:pointer;transition:background .15s,color .15s}
.hr-cus .hv-d .x:focus-visible{outline:3px solid var(--sky);outline-offset:2px}
.hr-cus .hv-d .x:hover{background:#fff;color:var(--ink)}
.hr-cus .hv-d .bx{position:relative;width:min(92vw,960px,calc((100dvh - 150px) * var(--arn,1.78)));aspect-ratio:var(--arn,1.78);background:#000;border-radius:14px;overflow:hidden}
.hr-cus .hv-d video{position:absolute;inset:0;display:block;width:100%;height:100%}
.hr-cus .hv-d .er{margin-top:10px;font-size:14.5px;color:#fff;max-width:min(92vw,960px)}
.hr-cus .hv-d .er a{color:#fff;font-weight:800;text-decoration:underline}
.hr-cus .hv1-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:30px 24px}
.hr-cus .hv1 .hc{display:flex;flex-direction:column;gap:14px;min-width:0}
.hr-cus .hv1 .hc .hv-p{aspect-ratio:3/2;flex:none}
.hr-cus .hv1 .role i{flex-basis:100%}
.hr-cus .hv1 .hc.tall{grid-row:span 2}
.hr-cus .hv1 .hc.tall .hv-p{aspect-ratio:auto;flex:1 1 0;min-height:320px}
@container (max-width: 900px){
.hr-cus .hv1-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:26px 18px}
.hr-cus .hv1 .hc.tall{grid-row:auto}
.hr-cus .hv1 .hc.tall .hv-p{aspect-ratio:4/5;flex:none;min-height:0}
}
@container (max-width: 560px){
.hr-cus .hv1-grid{grid-template-columns:minmax(0,1fr);gap:20px}
.hr-cus .hv1 .hc{flex-direction:row;align-items:flex-start;gap:14px}
.hr-cus .hv1 .hc .hv-p{flex:0 0 116px;border-radius:12px}
.hr-cus .hv1 .hc.tall .hv-p{flex:0 0 116px}
.hr-cus .hv1 .hv-pb{left:8px;bottom:8px;width:40px;padding:0;justify-content:center}
.hr-cus .hv1 .hv-pb span{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}
.hr-cus .hv1 .hv-pb svg{margin-left:2px}
}
.hr-cus .fq{scroll-margin-top:60px}
.hr-cus .fq .sh{max-width:none;align-items:center;text-align:center}
.hr-cus .fq .fa{display:flex;flex-direction:column;gap:12px;min-width:0}
.hr-cus .fq .fa p{font-size:17.5px;line-height:1.6;color:var(--slate);margin:0;padding:0;max-width:44em}
.hr-cus .fq .fl a{display:inline-block;padding-block:10px;font-size:16.5px;line-height:1.45;font-weight:800;color:var(--blue);text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:4px}
.hr-cus .fq .fl a:hover{color:var(--navy)}
.hr-cus .fq .fa .fl{margin-top:-4px}
.hr-cus .fq1-list{max-width:820px;margin-inline:auto;border-top:2px solid var(--ink)}
.hr-cus .fq1 .qd{border-bottom-color:#c3d2ea}
.hr-cus .fq1 .qd .fa{margin-top:-6px;padding:0 44px 24px 0}
@container (max-width: 900px){
.hr-cus .fq1 .qd .fa{padding-right:0}
}
@container (max-width: 560px){
.hr-cus .fq1 .fa p{font-size:17px}
}
.hr-cus .end{scroll-margin-top:60px}
.hr-cus .end h2{margin:0;font-size:44px;font-weight:800;letter-spacing:-.02em;line-height:1.12;color:var(--navy);text-wrap:balance}
.hr-cus .end h2 span{display:block}
.hr-cus .end .lead{margin:14px 0 0;font-size:18px;line-height:1.55;color:var(--slate);max-width:36em}
.hr-cus .end .end-btn{margin-top:28px;font-size:18px;padding:18px 34px}
@container (max-width: 900px){
.hr-cus .end h2{font-size:30px}
.hr-cus .end .lead{font-size:16.5px}
.hr-cus .end .end-btn{width:100%;max-width:360px;font-size:16.5px;padding:16px 18px}
}
.hr-cus .end2-ban{position:relative;isolation:isolate;border-radius:28px;overflow:hidden;min-height:460px;display:flex;align-items:center;background:#0d1b3e}
.hr-cus .end2-ban img{position:absolute;inset:0;width:100%;height:100%;max-width:none;object-fit:cover;object-position:100% 62%;z-index:-2}
.hr-cus .end2-ban::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(11,22,52,.96) 0%,rgba(11,22,52,.9) 46%,rgba(11,22,52,.3) 76%,rgba(11,22,52,.05) 100%)}
.hr-cus .end2-tx{padding:56px;max-width:690px}
.hr-cus .end2 h2{color:var(--white)}
.hr-cus .end2 h2 .b{color:var(--sky)}
.hr-cus .end2 .lead{color:#dce6f5}
@container (max-width: 900px){
.hr-cus .end2-ban{min-height:0;align-items:flex-end;border-radius:22px}
.hr-cus .end2-ban img{height:300px;object-position:78% 60%}
.hr-cus .end2-ban::before{background:linear-gradient(180deg,rgba(11,22,52,0) 0px,rgba(11,22,52,.15) 130px,#0d1b3e 292px,#0d1b3e 100%)}
.hr-cus .end2-tx{padding:306px 22px 34px}
}
.hr-cus .ch-t>.in+.in{padding-bottom:0}
.hr-cus .rs .sh,.hr-cus .cl .sh{max-width:none}
.hr-cus .rs .sh h2,.hr-cus .cl .sh h2{max-width:24em}
@container (min-width: 561px) and (max-width: 900px){
.hr-cus .r1 .rc.w:last-child{grid-column:1 / -1;flex-direction:row}
.hr-cus .r1 .rc.w:last-child .ph{aspect-ratio:auto;flex:0 0 46%}
}
</style>

<div class="hr-cus">
<div class="hr-page">

  <!-- ===== Section 1 · Top (approved 3 Dec 2026: Design 2, light, words + form, then 4 real customer photos with name, city and beds) ===== -->
  <section class="l-hero sx ih ch ch-t">
    <div class="in">
      <div class="l-copy">
        <h1 class="eb">Healthray customers</h1>
        <p class="hl1">Before you buy, see who already uses Healthray.</p>
        <p class="sub1">You see the name and city of each customer, and the number of beds of each hospital.</p>
        <a class="jump" href="#customers">See the customer list <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 5v14M5 13l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      </div>
      <div class="card hf" id="a-form">
        <h2>Book a free demo.</h2>
        <p>In a <span class="nw">30-minute</span> video call, we show you the software for your hospital, clinic, lab or pharmacy.</p>
        <?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]' ); ?>
        <p class="small" style="text-align:center">The demo is free. You do not have to buy.</p>
      </div>
      <div class="l-trust">
        <div class="hrow">
          <div class="faces" aria-hidden="true"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Bhaumik-Rathore-150x150.webp" alt="" width="80" height="80" decoding="async"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Monil-Parmar-150x150.webp" alt="" width="80" height="80" decoding="async"><img src="<?php echo esc_url( $hr_media ); ?>2024/04/Dr.-Vimal-Dhaduk-150x150.webp" alt="" width="80" height="80" decoding="async"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Dr.-Arpit-gajjar-150x150.webp" alt="" width="80" height="80" decoding="async"></div>
          <p><b>2,500+ hospitals and clinics</b> across India use Healthray</p>
        </div>
        <div class="hrow">
          <div class="tiles"><span><img src="<?php echo esc_url( $hr_media ); ?>2026/07/NABH-ehr-certified-150x150.webp" alt="NABH certified" width="92" height="92" decoding="async"></span><span><img src="<?php echo esc_url( $hr_media ); ?>2026/12/ayushman-bharat-digital-mission-150x150.webp" alt="ABDM" width="92" height="79" decoding="async"></span></div>
          <p><b>NABH certified, follows ABDM rules</b><br>NHA approved</p>
        </div>
      </div>
    </div>
    <div class="in">
      <div class="ctiles">
        <figure class="ct ct-a"><img src="<?php echo esc_url( $hr_media ); ?>2025/12/Budha-Baba-Multispecialty-Hospital-1-768x384.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/12/Budha-Baba-Multispecialty-Hospital-1-300x150.webp 300w, <?php echo esc_url( $hr_media ); ?>2025/12/Budha-Baba-Multispecialty-Hospital-1-768x384.webp 768w" sizes="(max-width: 560px) 46vw, (max-width: 900px) 47vw, 380px" alt="Budha Baba Multispeciality Hospital, Cuttack" width="768" height="384" loading="lazy" decoding="async"><figcaption><b>Budha Baba Multispeciality Hospital</b><span>Cuttack, Odisha&nbsp;·&nbsp;100&nbsp;beds</span></figcaption></figure>
        <figure class="ct ct-b"><img src="<?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-768x433.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-300x169.webp 300w, <?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-768x433.webp 768w" sizes="(max-width: 560px) 46vw, (max-width: 900px) 47vw, 380px" alt="Shraddha Aarogya Mandir hospital building, Vapi" width="768" height="433" loading="lazy" decoding="async"><figcaption><b>Shraddha Aarogya Mandir Hospital</b><span>Vapi, Gujarat&nbsp;·&nbsp;150&nbsp;beds</span></figcaption></figure>
        <figure class="ct ct-c"><img src="<?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital-768x301.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital-300x118.webp 300w, <?php echo esc_url( $hr_media ); ?>2025/11/Jabalpur-Hospital-768x301.webp 768w" sizes="(max-width: 560px) 46vw, (max-width: 900px) 47vw, 380px" alt="Jabalpur Hospital and Research Centre building" width="768" height="301" loading="lazy" decoding="async"><figcaption><b>Jabalpur Hospital &amp; Research Centre</b><span>Jabalpur, Madhya Pradesh&nbsp;·&nbsp;300+&nbsp;beds</span></figcaption></figure>
        <figure class="ct ct-d"><img src="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-768x367.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-300x143.webp 300w, <?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-768x367.webp 768w" sizes="(max-width: 560px) 46vw, (max-width: 900px) 47vw, 380px" alt="Front desk at Lilavati Clinic and Wellness, Ahmedabad" width="768" height="367" loading="lazy" decoding="async"><figcaption><b>Lilavati Clinic &amp; Wellness</b><span>Ahmedabad, Gujarat&nbsp;·&nbsp;clinic</span></figcaption></figure>
      </div>
    </div>
  </section>

  <!-- ===== Section 3 · the customer list (Design 1: logo tiles by type) ===== -->
  <section class="sec cl c1" id="customers">
    <div class="in">
      <div class="sh"><h2>Find a hospital, clinic or lab like yours</h2><p class="lead">This list shows only some of our 2,500+ customers. Tap a button to see only hospitals, only clinics or only labs.</p></div>
      <div class="cl-bar"><div class="cl-types" role="group" aria-label="Type of customer"><button type="button" data-type="all" aria-pressed="true">All</button><button type="button" data-type="college" aria-pressed="false">Medical colleges</button><button type="button" data-type="hospital" aria-pressed="false">Hospitals</button><button type="button" data-type="clinic" aria-pressed="false">Clinics</button><button type="button" data-type="lab" aria-pressed="false">Labs</button><button type="button" data-type="pharmacy" aria-pressed="false">Pharmacies</button></div></div>
      <div class="cl-list">
        <?php foreach ( $hr_groups as $hr_g ) : ?>
        <div class="cg" data-t="<?php echo esc_attr( $hr_g[0] ); ?>"><h3><?php echo esc_html( $hr_g[1] ); ?></h3><ul class="cg-list"><?php
			foreach ( $hr_g[4] as $hr_c ) {
				hr_cus_entry( $hr_c );
			}
		?><li class="cmore"><span class="lg"><b><?php echo esc_html( $hr_g[2] ); ?></b><span><?php echo esc_html( $hr_g[3] ); ?></span></span></li></ul></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== Section 4 · what changed for them (photo cards) ===== -->
  <section class="sec tint rs r1" id="results">
    <div class="in">
      <div class="sh"><h2>What changed for 5 customers after Healthray</h2><p class="lead">One number from each customer. Each number is from the customer's story on our website.</p></div>
      <div class="r1-grid">
        <article class="rc">
          <div class="ph"><img src="<?php echo esc_url( $hr_media ); ?>2026/10/Rainbow-Hospital-768x432.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/10/Rainbow-Hospital-300x169.webp 300w, <?php echo esc_url( $hr_media ); ?>2026/10/Rainbow-Hospital-768x432.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/10/Rainbow-Hospital-1024x577.webp 1024w" sizes="(max-width:560px) 92vw, (max-width:900px) 46vw, 380px" alt="Rainbow Super Speciality Hospital building, Vapi" width="768" height="432" loading="lazy" decoding="async"></div>
          <div class="tx"><p class="who"><b>Rainbow Super Speciality Hospital</b><span>Vapi, Gujarat</span></p><p class="what">Time a patient waits to go home on discharge day</p><p class="bn"><span class="b"><i>Before</i><b>6</b><em>hours</em></span><span class="ar" aria-hidden="true">→</span><span class="n"><i>Now</i><b>3</b><em>hours</em></span></p><a class="rl" href="https://healthray.com/case-studies/rainbow-hospital-vapi/">Read Rainbow&#x27;s story <span aria-hidden="true">→</span></a></div>
        </article>
        <article class="rc">
          <div class="ph"><img src="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-768x367.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-300x143.webp 300w, <?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-768x367.webp 768w, <?php echo esc_url( $hr_media ); ?>2025/11/Lilavati-Clinic-Wellness-1024x490.webp 1024w" sizes="(max-width:560px) 92vw, (max-width:900px) 46vw, 380px" alt="Front desk of Lilavati Clinic &amp; Wellness, Ahmedabad" width="768" height="367" loading="lazy" decoding="async"></div>
          <div class="tx"><p class="who"><b>Lilavati Clinic &amp; Wellness</b><span>Ahmedabad, Gujarat</span></p><p class="what">Patients who took an appointment and did not come</p><p class="bn"><span class="b"><i>Before</i><b>21</b><em>out of 100</em></span><span class="ar" aria-hidden="true">→</span><span class="n"><i>Now</i><b>13</b><em>out of 100</em></span></p><a class="rl" href="https://healthray.com/case-studies/lilavati-clinic/">Read Lilavati&#x27;s story <span aria-hidden="true">→</span></a></div>
        </article>
        <article class="rc">
          <div class="ph"><img src="<?php echo esc_url( $hr_media ); ?>2025/10/Universal-Hospital-768x367.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/10/Universal-Hospital-300x143.webp 300w, <?php echo esc_url( $hr_media ); ?>2025/10/Universal-Hospital-768x367.webp 768w, <?php echo esc_url( $hr_media ); ?>2025/10/Universal-Hospital-1024x490.webp 1024w" sizes="(max-width:560px) 92vw, (max-width:900px) 46vw, 380px" alt="Universal Hospital building, Surat" width="768" height="367" loading="lazy" decoding="async"></div>
          <div class="tx"><p class="who"><b>Universal Hospital</b><span>Surat, Gujarat</span></p><p class="what">Paper used in one day</p><p class="bn"><span class="b"><i>Before</i><b>2,000</b><em>sheets</em></span><span class="ar" aria-hidden="true">→</span><span class="n"><i>Now</i><b>200</b><em>sheets</em></span></p><a class="rl" href="https://healthray.com/case-studies/universal-hospital/">Read Universal&#x27;s story <span aria-hidden="true">→</span></a></div>
        </article>
        <article class="rc w">
          <div class="ph"><img src="<?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray-768x384.webp" srcset="<?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray-300x150.webp 300w, <?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray-768x384.webp 768w, <?php echo esc_url( $hr_media ); ?>2025/12/Vibrant-Hospital-Healthray-1024x512.webp 1024w" sizes="(max-width:560px) 92vw, (max-width:900px) 46vw, 560px" alt="Vibrant Multi-Speciality Hospital building, Vapi" width="768" height="384" loading="lazy" decoding="async"></div>
          <div class="tx"><p class="who"><b>Vibrant Multi-Speciality Hospital</b><span>Vapi, Gujarat</span></p><p class="what">Money saved in one year</p><p class="bn one"><span class="n"><b>₹25 lakh</b></span></p><a class="rl" href="https://healthray.com/case-studies/vibrant-hospital/">Read Vibrant&#x27;s story <span aria-hidden="true">→</span></a></div>
        </article>
        <article class="rc w">
          <div class="ph"><img src="<?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-768x433.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-300x169.webp 300w, <?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-768x433.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/10/Shraddha-Aarogya-Mandir-1024x577.webp 1024w" sizes="(max-width:560px) 92vw, (max-width:900px) 46vw, 560px" alt="Shraddha Aarogya Mandir Hospital building, Vapi" width="768" height="433" loading="lazy" decoding="async"></div>
          <div class="tx"><p class="who"><b>Shraddha Aarogya Mandir Hospital</b><span>Vapi, Gujarat</span></p><p class="what">Old paper records added to Healthray</p><p class="bn one"><span class="n"><b>25+ years</b><em>of patient records</em></span></p><a class="rl" href="https://healthray.com/case-studies/shraddha-aarogya-mandir-hospital/">Read Shraddha&#x27;s story <span aria-hidden="true">→</span></a></div>
        </article>
      </div>
      <p class="r-all"><a class="rl" href="https://healthray.com/case-studies/">Read all 9 customer stories <span aria-hidden="true">→</span></a></p>
    </div>
  </section>

  <!-- ===== Section 5 · customer videos (picture wall) ===== -->
  <section class="sec hv hv1" id="videos">
    <div class="in">
      <div class="sh"><h2>Six customers talk about Healthray on video</h2><p class="lead">Two hospital managers and four doctors. The longest video is 1 minute 17 seconds.</p></div>
      <div class="hv1-grid">
        <article class="hc tall"><button type="button" class="hv-p" data-live="https://healthray.com/wp-content/uploads/2026/10/Bharat-Cancer-Hospital-Review.mp4" data-w="1080" data-h="1920" data-name="Vinay Patel" data-role="Admin Manager · Bharat Cancer Hospital" aria-label="Play video: Vinay Patel, 1 min 12 sec"><img src="<?php echo esc_url( $hr_media ); ?>2026/10/Vinay-patel-bharat-cancer-hospital-815x1024.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/10/Vinay-patel-bharat-cancer-hospital-768x965.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/10/Vinay-patel-bharat-cancer-hospital-815x1024.webp 815w" sizes="(max-width:560px) 116px, (max-width:900px) 46vw, 290px" alt="Vinay Patel sitting at a desk at Bharat Cancer Hospital" width="815" height="1024" loading="lazy" decoding="async" style="object-position:50% 22%"><span class="hv-pb"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg><span>Play video</span></span></button><div class="tx"><p class="who"><b>Vinay Patel</b><span>1 min 12 sec</span></p><p class="role"><span><i>Admin Manager</i><i>Bharat Cancer Hospital</i></span></p><p class="talk"><b>Talks about:</b> why the hospital left its old software, looked at other companies, and chose Healthray.</p></div></article>
        <article class="hc tall"><button type="button" class="hv-p" data-live="https://healthray.com/wp-content/uploads/2026/08/Universal-Hospital-Surat-Review_-How-Healthray-Streamlined-Our-Workflow.mp4" data-w="720" data-h="1280" data-name="Divyesh Gandhi" data-role="Head of Operations · Universal Hospital" aria-label="Play video: Divyesh Gandhi, 1 min 17 sec"><img src="<?php echo esc_url( $hr_media ); ?>2026/08/universal-hospital-healthray-576x1024.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/08/universal-hospital-healthray-576x1024.webp 576w, <?php echo esc_url( $hr_media ); ?>2026/08/universal-hospital-healthray-768x1365.webp 768w" sizes="(max-width:560px) 116px, (max-width:900px) 46vw, 290px" alt="Divyesh Gandhi sitting at a desk at Universal Hospital" width="576" height="1024" loading="lazy" decoding="async" style="object-position:50% 28%"><span class="hv-pb"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg><span>Play video</span></span></button><div class="tx"><p class="who"><b>Divyesh Gandhi</b><span>1 min 17 sec</span></p><p class="role"><span><i>Head of Operations</i><i>Universal Hospital</i></span></p><p class="talk"><b>Talks about:</b> using Healthray for more than 2 years, lower cost, and how fast the staff learned it.</p></div></article>
        <article class="hc"><button type="button" class="hv-p" data-live="https://healthray.com/wp-content/uploads/2026/08/Empowering-Healthcare_-A-Year-with-Healthray-_-Insights-from-Dr.-Samir-Gami.mp4" data-w="960" data-h="720" data-name="Dr. Samir Gami" data-role="Chest physician · Shivam Chest Clinic" aria-label="Play video: Dr. Samir Gami, 59 sec"><img src="<?php echo esc_url( $hr_media ); ?>2026/08/samir-gami-video-th-768x577.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/08/samir-gami-video-th-768x577.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/08/samir-gami-video-th-1024x769.webp 1024w" sizes="(max-width:560px) 116px, (max-width:900px) 46vw, 290px" alt="Dr. Samir Gami sitting at the clinic desk" width="768" height="577" loading="lazy" decoding="async" style="object-position:50% 45%"><span class="hv-pb"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg><span>Play video</span></span></button><div class="tx"><p class="who"><b>Dr. Samir Gami</b><span>59 sec</span></p><p class="role"><span><i>Chest physician</i><i>Shivam Chest Clinic</i></span></p><p class="talk"><b>Talks about:</b> reminders to patients, prescriptions sent on WhatsApp, and quick answers from the help team.</p></div></article>
        <article class="hc"><button type="button" class="hv-p" data-live="https://healthray.com/wp-content/uploads/2026/08/Transforming-Healthcare-with-Healthray.mp4" data-w="720" data-h="720" data-name="Dr. Sanket Diwanji" data-role="Hip and knee joint surgeon" aria-label="Play video: Dr. Sanket Diwanji, 39 sec"><img src="<?php echo esc_url( $hr_media ); ?>2026/08/Dr.-Sanket-Diwanji-thumbnail-768x654.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/08/Dr.-Sanket-Diwanji-thumbnail-768x654.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/08/Dr.-Sanket-Diwanji-thumbnail-1024x872.webp 1024w" sizes="(max-width:560px) 116px, (max-width:900px) 46vw, 290px" alt="Dr. Sanket Diwanji sitting at the clinic desk" width="768" height="654" loading="lazy" decoding="async" style="object-position:50% 100%"><span class="hv-pb"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg><span>Play video</span></span></button><div class="tx"><p class="who"><b>Dr. Sanket Diwanji</b><span>39 sec</span></p><p class="role"><span><i>Hip and knee joint surgeon</i></span></p><p class="talk"><b>Talks about:</b> how the software was made to fit a joint surgeon&#x27;s work, and the help he gets from our team.</p></div></article>
        <article class="hc"><button type="button" class="hv-p" data-live="https://healthray.com/wp-content/uploads/2026/08/Healthray-EMR-feedback-by-Dr-Payal-Choksi.mp4" data-w="1280" data-h="720" data-name="Dr. Payal Choksi" data-role="Dermatologist · Prasann Skin Care and Laser Clinic" aria-label="Play video: Dr. Payal Choksi, 29 sec"><img src="<?php echo esc_url( $hr_media ); ?>2026/08/dr.payal-video-thumbnail-1024x823.webp" sizes="(max-width:560px) 116px, (max-width:900px) 46vw, 290px" alt="Dr. Payal Choksi sitting in the clinic" width="1024" height="823" loading="lazy" decoding="async" style="object-position:50% 0%"><span class="hv-pb"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg><span>Play video</span></span></button><div class="tx"><p class="who"><b>Dr. Payal Choksi</b><span>29 sec</span></p><p class="role"><span><i>Dermatologist</i><i>Prasann Skin Care and Laser Clinic</i></span></p><p class="talk"><b>Talks about:</b> saving a patient&#x27;s before and after photos at each visit.</p></div></article>
        <article class="hc"><button type="button" class="hv-p" data-live="https://healthray.com/wp-content/uploads/2026/08/Healthray-EMR-software-Feedback-By-Dr.-Anup-Patki-India.mp4" data-w="1280" data-h="720" data-name="Dr. Anup Patki" data-role="Laparoscopic and general surgeon" aria-label="Play video: Dr. Anup Patki, 26 sec"><img src="<?php echo esc_url( $hr_media ); ?>2026/08/dr.patki-video-thumbnail-768x485.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/08/dr.patki-video-thumbnail-768x485.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/08/dr.patki-video-thumbnail-1024x646.webp 1024w" sizes="(max-width:560px) 116px, (max-width:900px) 46vw, 290px" alt="Dr. Anup Patki sitting at the hospital desk" width="768" height="485" loading="lazy" decoding="async" style="object-position:50% 35%"><span class="hv-pb"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg><span>Play video</span></span></button><div class="tx"><p class="who"><b>Dr. Anup Patki</b><span>26 sec</span></p><p class="role"><span><i>Laparoscopic and general surgeon</i></span></p><p class="talk"><b>Talks about:</b> how he uses Healthray for his patients at the hospital.</p></div></article>
      </div>
      <p class="hv-all"><a class="rl" href="https://healthray.com/reviews/">Read more reviews from doctors <span aria-hidden="true">→</span></a></p>
    </div>
  </section>
    <dialog class="hv-d" id="hv-d" aria-label="Customer video">
      <div class="hd"><p class="cp"><b></b><span></span></p><button type="button" class="x" aria-label="Close video">✕</button></div>
      <div class="bx"><video controls playsinline preload="none"></video></div>
      <p class="er" hidden>This video did not load. <a href="#" target="_blank" rel="noopener">Open it on healthray.com →</a></p>
    </dialog>

  <!-- ===== Section 7 · questions (narrow tap-to-open list). Same text as healthray_customers_faq_items() in functions.php ===== -->
  <section class="sec tint fq fq1" id="questions">
    <div class="in">
      <div class="sh"><h2>Questions people ask about our customers</h2></div>
      <div class="fq1-list hr-fq-list"><details class="qd" name="hr-cus-faq" open><summary>Do customers still get help after they pay?</summary><div class="fa"><p>Yes. Customers can call, WhatsApp, chat or email our help team, day or night. Help, training and new options in the software have no extra charge.</p><p class="fl"><a href="https://healthray.com/support/">See how our help works&nbsp;<span aria-hidden="true">→</span></a></p></div></details><details class="qd" name="hr-cus-faq"><summary>Was it hard for the staff in the first weeks?</summary><div class="fa"><p>For some staff, yes. Dr. Gunjan Desai of Lilavati Clinic &amp; Wellness says some of the staff needed training two times, and our team stayed with them until they learned it.</p><p class="fl"><a href="https://healthray.com/implementation/">See how we set up the software and train your staff&nbsp;<span aria-hidden="true">→</span></a></p></div></details><details class="qd" name="hr-cus-faq"><summary>What did these customers use before Healthray?</summary><div class="fa"><p>Some used paper. Some used other software. Shraddha Aarogya Mandir Hospital and Rainbow Super Speciality Hospital kept patient files on paper. At Universal Hospital and Vibrant Multi-Speciality Hospital, each department had its own software. Budha Baba Multispeciality Hospital used paper files and different software together.</p></div></details><details class="qd" name="hr-cus-faq"><summary>Were their old patient records added to Healthray?</summary><div class="fa"><p>Yes. At Lilavati Clinic &amp; Wellness, 10,400 old patient records were added to Healthray. At Vibrant Multi-Speciality Hospital and Budha Baba Multispeciality Hospital, the old records were added in 1 day.</p></div></details><details class="qd" name="hr-cus-faq"><summary>How can I check that these customers are real?</summary><div class="fa"><p>Each customer story on our website has that customer&#x27;s own website address. You can open it and check the hospital yourself.</p></div></details></div>
    </div>
  </section>

  <!-- ===== Section 8 · last call (hospital photo banner) ===== -->
  <section class="sec end end2" id="book">
    <div class="in">
      <div class="end2-ban">
        <img src="<?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-768x432.webp" srcset="<?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-768x432.webp 768w, <?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-1024x577.webp 1024w, <?php echo esc_url( $hr_media ); ?>2026/10/Lotus-Hospital-1536x865.webp 1536w" sizes="(max-width: 600px) 540px, 1160px" alt="Lotus Hospital building in Valsad, with its name board" width="1536" height="865" loading="lazy" decoding="async">
        <div class="end2-tx">
          <h2><span class="a">You have seen who uses Healthray.</span> <span class="b">Now see the software.</span></h2>
          <p class="lead">Book a free video call. Tell us which customer on this page is most like you. We show you the software for that kind of hospital, clinic or lab.</p>
          <a class="btn end-btn hr-cta-btn" href="#a-form">Book my free demo</a>
        </div>
      </div>
    </div>
  </section>

<script type="application/ld+json">
<?php
$hr_videos = array(
	array('vinay', 'Vinay Patel (Admin Manager, Bharat Cancer Hospital) talks about Healthray', 'Vinay Patel talks about why the hospital left its old software, looked at other companies, and chose Healthray.', '2026/10/Vinay-patel-bharat-cancer-hospital.webp', '2026-10-22T03:56:57+00:00', 'PT1M12S', '2026/10/Bharat-Cancer-Hospital-Review.mp4'),
	array('universal', 'Divyesh Gandhi (Head of Operations, Universal Hospital) talks about Healthray', 'Divyesh Gandhi talks about using Healthray for more than 2 years, lower cost, and how fast the staff learned it.', '2026/08/universal-hospital-healthray.webp', '2026-08-17T12:21:51+00:00', 'PT1M17S', '2026/08/Universal-Hospital-Surat-Review_-How-Healthray-Streamlined-Our-Workflow.mp4'),
	array('gami', 'Dr. Samir Gami (Chest physician, Shivam Chest Clinic) talks about Healthray', 'Dr. Samir Gami talks about reminders to patients, prescriptions sent on WhatsApp, and quick answers from the help team.', '2026/08/samir-gami-video-th.webp', '2026-08-17T12:26:10+00:00', 'PT59S', '2026/08/Empowering-Healthcare_-A-Year-with-Healthray-_-Insights-from-Dr.-Samir-Gami.mp4'),
	array('diwanji', 'Dr. Sanket Diwanji (Hip and knee joint surgeon) talks about Healthray', "Dr. Sanket Diwanji talks about how the software was made to fit a joint surgeon's work, and the help he gets from our team.", '2026/08/Dr.-Sanket-Diwanji-thumbnail.webp', '2026-08-17T12:42:39+00:00', 'PT39S', '2026/08/Transforming-Healthcare-with-Healthray.mp4'),
	array('payal', 'Dr. Payal Choksi (Dermatologist, Prasann Skin Care and Laser Clinic) talks about Healthray', "Dr. Payal Choksi talks about saving a patient's before and after photos at each visit.", '2026/08/dr.payal-video-thumbnail.webp', '2026-08-17T12:36:21+00:00', 'PT29S', '2026/08/Healthray-EMR-feedback-by-Dr-Payal-Choksi.mp4'),
	array('patki', 'Dr. Anup Patki (Laparoscopic and general surgeon) talks about Healthray', 'Dr. Anup Patki talks about how he uses Healthray for his patients at the hospital.', '2026/08/dr.patki-video-thumbnail.webp', '2026-08-17T12:36:28+00:00', 'PT26S', '2026/08/Healthray-EMR-software-Feedback-By-Dr.-Anup-Patki-India.mp4'),
);
$hr_graph = array();
foreach ( $hr_videos as $hr_v ) {
	$hr_graph[] = array(
		'@type'        => 'VideoObject',
		'@id'          => 'https://healthray.com/customers/#video-' . $hr_v[0],
		'name'         => $hr_v[1],
		'description'  => $hr_v[2],
		'thumbnailUrl' => $hr_media . $hr_v[3],
		'uploadDate'   => $hr_v[4],
		'duration'     => $hr_v[5],
		'contentUrl'   => $hr_media . $hr_v[6],
		'publisher'    => array( '@id' => 'https://healthray.com/#organization' ),
	);
}
echo wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $hr_graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
?>
</script>

</div>
</div><!-- /.hr-cus -->

<script id="hr-cus-js">
/* Healthray: Our Customers page (temp-customers.php). No jQuery. The lead form is the normal CF7 NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,page_type:'customers'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- GTM events: list buttons, videos, customer stories, questions, last-call button, reviews link */
  document.addEventListener('click',function(e){
    if(!e.target.closest)return;
    var b=e.target.closest('.hr-cus .cl-types button'); if(b){ pushEvent('customers_filter_click',{customer_type:b.dataset.type||''}); return; }
    var v=e.target.closest('.hr-cus .hv-p'); if(v){ pushEvent('customers_video_play',{video:v.dataset.name||''}); return; }
    var a=e.target.closest('.hr-cus a'); if(!a)return;
    var h=a.getAttribute('href')||'', where=(a.closest('section[id]')||{}).id||'top';
    if(h==='#a-form' && where==='book') pushEvent('customers_lastcall_click');
    else if(h==='#customers') pushEvent('customers_list_jump_click');
    else if(/\/case-studies\/[^/]+\/?$/.test(h)) pushEvent('customers_story_click',{story:h.replace(/\/$/,'').split('/').pop()});
    else if(h.indexOf('/case-studies/')>-1) pushEvent('customers_all_stories_click');
    else if(h.indexOf('/reviews/')>-1) pushEvent('customers_reviews_click');
  });
  var faqs=document.querySelectorAll('.hr-cus .fq1-list details'); /* one open at a time (first open on load) */
  [].forEach.call(faqs,function(d){d.addEventListener('toggle',function(){
    if(d.open){[].forEach.call(faqs,function(o){if(o!==d&&o.open)o.open=false;});var q=d.querySelector('summary');pushEvent('customers_faq_open',{question:q?q.textContent.trim():''});}});});

  // customer list: show only the picked type (every name stays in the page source)
  document.querySelectorAll('.hr-cus .cl').forEach(function(cl){
    var btns=cl.querySelectorAll('.cl-types button');
    btns.forEach(function(b){ b.addEventListener('click',function(){
      var t=b.dataset.type;
      btns.forEach(function(o){ o.setAttribute('aria-pressed', o===b?'true':'false'); });
      cl.querySelectorAll('.cg').forEach(function(g){ g.hidden = !(t==='all' || g.dataset.t===t); });
    }); });
  });

  // section 5: the pop-up video player
  (function(){
    var dlg=document.getElementById('hv-d'); if(!dlg || !dlg.showModal){ return; }
    var vid=dlg.querySelector('video'), bx=dlg.querySelector('.bx'), er=dlg.querySelector('.er');
    function stop(){ vid.pause(); vid.removeAttribute('src'); vid.load(); }
    dlg.addEventListener('close', stop);
    dlg.querySelector('.x').addEventListener('click', function(){ dlg.close(); });
    dlg.addEventListener('click', function(ev){ if(ev.target===dlg){ dlg.close(); } });
    vid.addEventListener('error', function(){ if(vid.getAttribute('src')){ er.hidden=false; } });
    document.querySelectorAll('.hr-cus .hv-p').forEach(function(a){
      a.addEventListener('click', function(){
        bx.style.setProperty('--arn', (a.dataset.w/a.dataset.h).toFixed(4));
        dlg.querySelector('.cp b').textContent=a.dataset.name; dlg.querySelector('.cp span').textContent=a.dataset.role;
        er.hidden=true; er.querySelector('a').href=a.dataset.live;
        var im=a.querySelector('img'); vid.poster=im.currentSrc||im.src;
        dlg.showModal(); vid.src=a.dataset.live; var p=vid.play(); if(p && p.catch){ p.catch(function(){}); }
      });
    });
  })();
})();
</script>
