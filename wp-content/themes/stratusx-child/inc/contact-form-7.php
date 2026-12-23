<?php
// Healthray child theme: CONTACT FORM 7 (PHONE, EMAIL, RECAPTCHA)
// Loaded by functions.php (section 12 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 12. CONTACT FORM 7 (PHONE, EMAIL, RECAPTCHA)
// =============================================================================

// Dial-code length rules
function cf7_country_rules()
{
	return [
		'1' => ['name' => 'United States/Canada', 'min' => 10, 'max' => 10],
		'7' => ['name' => 'Russia/Kazakhstan', 'min' => 10, 'max' => 10],
		'20' => ['name' => 'Egypt', 'min' => 10, 'max' => 10],
		'27' => ['name' => 'South Africa', 'min' => 9, 'max' => 9],
		'30' => ['name' => 'Greece', 'min' => 10, 'max' => 10],
		'31' => ['name' => 'Netherlands', 'min' => 9, 'max' => 9],
		'32' => ['name' => 'Belgium', 'min' => 8, 'max' => 9],
		'33' => ['name' => 'France', 'min' => 9, 'max' => 9],
		'34' => ['name' => 'Spain', 'min' => 9, 'max' => 9],
		'36' => ['name' => 'Hungary', 'min' => 9, 'max' => 9],
		'39' => ['name' => 'Italy', 'min' => 9, 'max' => 10],
		'40' => ['name' => 'Romania', 'min' => 9, 'max' => 9],
		'41' => ['name' => 'Switzerland', 'min' => 9, 'max' => 9],
		'43' => ['name' => 'Austria', 'min' => 10, 'max' => 13],
		'44' => ['name' => 'United Kingdom', 'min' => 10, 'max' => 10],
		'45' => ['name' => 'Denmark', 'min' => 8, 'max' => 8],
		'46' => ['name' => 'Sweden', 'min' => 7, 'max' => 10],
		'47' => ['name' => 'Norway', 'min' => 8, 'max' => 8],
		'48' => ['name' => 'Poland', 'min' => 9, 'max' => 9],
		'49' => ['name' => 'Germany', 'min' => 10, 'max' => 11],
		'51' => ['name' => 'Peru', 'min' => 9, 'max' => 9],
		'52' => ['name' => 'Mexico', 'min' => 10, 'max' => 10],
		'53' => ['name' => 'Cuba', 'min' => 8, 'max' => 8],
		'54' => ['name' => 'Argentina', 'min' => 10, 'max' => 10],
		'55' => ['name' => 'Brazil', 'min' => 10, 'max' => 11],
		'56' => ['name' => 'Chile', 'min' => 9, 'max' => 9],
		'57' => ['name' => 'Colombia', 'min' => 10, 'max' => 10],
		'58' => ['name' => 'Venezuela', 'min' => 10, 'max' => 10],
		'60' => ['name' => 'Malaysia', 'min' => 9, 'max' => 10],
		'61' => ['name' => 'Australia', 'min' => 9, 'max' => 9],
		'62' => ['name' => 'Indonesia', 'min' => 9, 'max' => 12],
		'63' => ['name' => 'Philippines', 'min' => 10, 'max' => 10],
		'64' => ['name' => 'New Zealand', 'min' => 8, 'max' => 10],
		'65' => ['name' => 'Singapore', 'min' => 8, 'max' => 8],
		'66' => ['name' => 'Thailand', 'min' => 9, 'max' => 9],
		'81' => ['name' => 'Japan', 'min' => 10, 'max' => 11],
		'82' => ['name' => 'South Korea', 'min' => 9, 'max' => 10],
		'84' => ['name' => 'Vietnam', 'min' => 9, 'max' => 10],
		'86' => ['name' => 'China', 'min' => 11, 'max' => 11],
		'90' => ['name' => 'Turkey', 'min' => 10, 'max' => 10],
		'91' => ['name' => 'India', 'min' => 10, 'max' => 10],
		'92' => ['name' => 'Pakistan', 'min' => 10, 'max' => 10],
		'93' => ['name' => 'Afghanistan', 'min' => 9, 'max' => 9],
		'94' => ['name' => 'Sri Lanka', 'min' => 9, 'max' => 9],
		'95' => ['name' => 'Myanmar', 'min' => 8, 'max' => 10],
		'98' => ['name' => 'Iran', 'min' => 10, 'max' => 10],
		'212' => ['name' => 'Morocco', 'min' => 9, 'max' => 9],
		'213' => ['name' => 'Algeria', 'min' => 9, 'max' => 9],
		'216' => ['name' => 'Tunisia', 'min' => 8, 'max' => 8],
		'218' => ['name' => 'Libya', 'min' => 9, 'max' => 9],
		'220' => ['name' => 'Gambia', 'min' => 7, 'max' => 7],
		'221' => ['name' => 'Senegal', 'min' => 9, 'max' => 9],
		'223' => ['name' => 'Mali', 'min' => 8, 'max' => 8],
		'224' => ['name' => 'Guinea', 'min' => 9, 'max' => 9],
		'225' => ['name' => 'Ivory Coast', 'min' => 10, 'max' => 10],
		'226' => ['name' => 'Burkina Faso', 'min' => 8, 'max' => 8],
		'227' => ['name' => 'Niger', 'min' => 8, 'max' => 8],
		'228' => ['name' => 'Togo', 'min' => 8, 'max' => 8],
		'229' => ['name' => 'Benin', 'min' => 8, 'max' => 8],
		'230' => ['name' => 'Mauritius', 'min' => 8, 'max' => 8],
		'231' => ['name' => 'Liberia', 'min' => 7, 'max' => 9],
		'232' => ['name' => 'Sierra Leone', 'min' => 8, 'max' => 8],
		'233' => ['name' => 'Ghana', 'min' => 9, 'max' => 9],
		'234' => ['name' => 'Nigeria', 'min' => 10, 'max' => 10],
		'235' => ['name' => 'Chad', 'min' => 8, 'max' => 8],
		'236' => ['name' => 'Central African Republic', 'min' => 8, 'max' => 8],
		'237' => ['name' => 'Cameroon', 'min' => 9, 'max' => 9],
		'238' => ['name' => 'Cape Verde', 'min' => 7, 'max' => 7],
		'239' => ['name' => 'São Tomé and Príncipe', 'min' => 7, 'max' => 7],
		'240' => ['name' => 'Equatorial Guinea', 'min' => 9, 'max' => 9],
		'241' => ['name' => 'Gabon', 'min' => 8, 'max' => 8],
		'242' => ['name' => 'Republic of the Congo', 'min' => 9, 'max' => 9],
		'243' => ['name' => 'DR Congo', 'min' => 9, 'max' => 9],
		'244' => ['name' => 'Angola', 'min' => 9, 'max' => 9],
		'245' => ['name' => 'Guinea-Bissau', 'min' => 7, 'max' => 7],
		'246' => ['name' => 'British Indian Ocean Territory', 'min' => 7, 'max' => 7],
		'248' => ['name' => 'Seychelles', 'min' => 7, 'max' => 7],
		'249' => ['name' => 'Sudan', 'min' => 9, 'max' => 9],
		'250' => ['name' => 'Rwanda', 'min' => 9, 'max' => 9],
		'251' => ['name' => 'Ethiopia', 'min' => 9, 'max' => 9],
		'252' => ['name' => 'Somalia', 'min' => 8, 'max' => 9],
		'253' => ['name' => 'Djibouti', 'min' => 8, 'max' => 8],
		'254' => ['name' => 'Kenya', 'min' => 9, 'max' => 9],
		'255' => ['name' => 'Tanzania', 'min' => 9, 'max' => 9],
		'256' => ['name' => 'Uganda', 'min' => 9, 'max' => 9],
		'257' => ['name' => 'Burundi', 'min' => 8, 'max' => 8],
		'258' => ['name' => 'Mozambique', 'min' => 9, 'max' => 9],
		'260' => ['name' => 'Zambia', 'min' => 9, 'max' => 9],
		'261' => ['name' => 'Madagascar', 'min' => 9, 'max' => 9],
		'263' => ['name' => 'Zimbabwe', 'min' => 9, 'max' => 9],
		'264' => ['name' => 'Namibia', 'min' => 9, 'max' => 9],
		'265' => ['name' => 'Malawi', 'min' => 9, 'max' => 9],
		'266' => ['name' => 'Lesotho', 'min' => 8, 'max' => 8],
		'267' => ['name' => 'Botswana', 'min' => 8, 'max' => 8],
		'268' => ['name' => 'Eswatini', 'min' => 8, 'max' => 8],
		'269' => ['name' => 'Comoros', 'min' => 7, 'max' => 7],
		'352' => ['name' => 'Luxembourg', 'min' => 9, 'max' => 9],
		'353' => ['name' => 'Ireland', 'min' => 9, 'max' => 9],
		'354' => ['name' => 'Iceland', 'min' => 7, 'max' => 9],
		'355' => ['name' => 'Albania', 'min' => 9, 'max' => 9],
		'356' => ['name' => 'Malta', 'min' => 8, 'max' => 8],
		'357' => ['name' => 'Cyprus', 'min' => 8, 'max' => 8],
		'358' => ['name' => 'Finland', 'min' => 9, 'max' => 10],
		'359' => ['name' => 'Bulgaria', 'min' => 8, 'max' => 9],
		'370' => ['name' => 'Lithuania', 'min' => 8, 'max' => 8],
		'371' => ['name' => 'Latvia', 'min' => 8, 'max' => 8],
		'372' => ['name' => 'Estonia', 'min' => 7, 'max' => 8],
		'373' => ['name' => 'Moldova', 'min' => 8, 'max' => 8],
		'374' => ['name' => 'Armenia', 'min' => 8, 'max' => 8],
		'375' => ['name' => 'Belarus', 'min' => 9, 'max' => 9],
		'376' => ['name' => 'Andorra', 'min' => 6, 'max' => 9],
		'377' => ['name' => 'Monaco', 'min' => 8, 'max' => 8],
		'378' => ['name' => 'San Marino', 'min' => 10, 'max' => 10],
		'380' => ['name' => 'Ukraine', 'min' => 9, 'max' => 9],
		'381' => ['name' => 'Serbia', 'min' => 8, 'max' => 9],
		'382' => ['name' => 'Montenegro', 'min' => 8, 'max' => 8],
		'383' => ['name' => 'Kosovo', 'min' => 8, 'max' => 8],
		'385' => ['name' => 'Croatia', 'min' => 8, 'max' => 9],
		'386' => ['name' => 'Slovenia', 'min' => 8, 'max' => 8],
		'387' => ['name' => 'Bosnia and Herzegovina', 'min' => 8, 'max' => 8],
		'389' => ['name' => 'North Macedonia', 'min' => 8, 'max' => 8],
		'420' => ['name' => 'Czech Republic', 'min' => 9, 'max' => 9],
		'421' => ['name' => 'Slovakia', 'min' => 9, 'max' => 9],
		'423' => ['name' => 'Liechtenstein', 'min' => 7, 'max' => 9],
		'852' => ['name' => 'Hong Kong', 'min' => 8, 'max' => 8],
		'853' => ['name' => 'Macau', 'min' => 8, 'max' => 8],
		'855' => ['name' => 'Cambodia', 'min' => 8, 'max' => 9],
		'856' => ['name' => 'Laos', 'min' => 8, 'max' => 10],
		'880' => ['name' => 'Bangladesh', 'min' => 10, 'max' => 10],
		'886' => ['name' => 'Taiwan', 'min' => 9, 'max' => 9],
		'960' => ['name' => 'Maldives', 'min' => 7, 'max' => 7],
		'961' => ['name' => 'Lebanon', 'min' => 7, 'max' => 8],
		'962' => ['name' => 'Jordan', 'min' => 9, 'max' => 9],
		'963' => ['name' => 'Syria', 'min' => 9, 'max' => 9],
		'964' => ['name' => 'Iraq', 'min' => 10, 'max' => 10],
		'965' => ['name' => 'Kuwait', 'min' => 8, 'max' => 8],
		'966' => ['name' => 'Saudi Arabia', 'min' => 9, 'max' => 9],
		'967' => ['name' => 'Yemen', 'min' => 9, 'max' => 9],
		'968' => ['name' => 'Oman', 'min' => 8, 'max' => 8],
		'970' => ['name' => 'Palestine', 'min' => 9, 'max' => 9],
		'971' => ['name' => 'United Arab Emirates', 'min' => 9, 'max' => 9],
		'972' => ['name' => 'Israel', 'min' => 9, 'max' => 9],
		'973' => ['name' => 'Bahrain', 'min' => 8, 'max' => 8],
		'974' => ['name' => 'Qatar', 'min' => 8, 'max' => 8],
		'975' => ['name' => 'Bhutan', 'min' => 8, 'max' => 8],
		'976' => ['name' => 'Mongolia', 'min' => 8, 'max' => 8],
		'977' => ['name' => 'Nepal', 'min' => 10, 'max' => 10],
		'992' => ['name' => 'Tajikistan', 'min' => 9, 'max' => 9],
		'993' => ['name' => 'Turkmenistan', 'min' => 8, 'max' => 8],
		'994' => ['name' => 'Azerbaijan', 'min' => 9, 'max' => 9],
		'995' => ['name' => 'Georgia', 'min' => 9, 'max' => 9],
		'996' => ['name' => 'Kyrgyzstan', 'min' => 9, 'max' => 9],
		'998' => ['name' => 'Uzbekistan', 'min' => 9, 'max' => 9],
	];
}

// Dial codes, longest first
function cf7_dial_codes_sorted()
{
	static $cache = null;
	if ($cache !== null) {
		return $cache;
	}

	$codes = array_keys(cf7_country_rules());
	usort($codes, function ($a, $b) {
		return strlen($b) - strlen($a);
	});
	$cache = $codes;
	return $cache;
}

// Parse phone into parts
function cf7_parse_phone($mobile_raw)
{
	$cleaned = preg_replace('/[\s\-\(\)]/', '', (string) $mobile_raw);

	if (strpos($cleaned, '+') !== 0) {
		return array('ok' => false, 'error' => 'missing_country_code');
	}

	$digits = substr($cleaned, 1);
	if ($digits === '' || !ctype_digit($digits)) {
		return array('ok' => false, 'error' => 'invalid_chars');
	}

	$rules = cf7_country_rules();
	$matchedCode = null;
	foreach (cf7_dial_codes_sorted() as $code) {
		if (strpos($digits, $code) === 0) {
			$matchedCode = $code;
			break;
		}
	}

	if ($matchedCode === null) {
		return array('ok' => false, 'error' => 'unsupported_country');
	}

	$national = substr($digits, strlen($matchedCode));
	$national = ltrim($national, '0');

	return array(
		'ok' => true,
		'code' => $matchedCode,
		'national' => $national,
		'name' => $rules[$matchedCode]['name'],
		'min' => $rules[$matchedCode]['min'],
		'max' => $rules[$matchedCode]['max'],
	);
}

// Phone format validation
add_filter('wpcf7_validate_tel*', 'cf7_validate_mobile_unified', 20, 2);
add_filter('wpcf7_validate_tel', 'cf7_validate_mobile_unified', 20, 2);

function cf7_validate_mobile_unified($result, $tag)
{
	if ($tag->name !== 'your-number') {
		return $result;
	}

	$mobile_raw = isset($_POST['your-number']) ? wp_unslash($_POST['your-number']) : '';

	if (trim($mobile_raw) === '') {
		$result->invalidate($tag, 'Please enter your mobile number.');
		return $result;
	}

	$parsed = cf7_parse_phone($mobile_raw);

	if (!$parsed['ok']) {
		$messages = array(
			'missing_country_code' => 'Please include the country code with a + sign.',
			'invalid_chars' => 'Please enter digits only after the + sign.',
			'unsupported_country' => 'This country code is not supported.',
		);
		$result->invalidate($tag, $messages[$parsed['error']] ?? 'Please enter a valid mobile number.');
		return $result;
	}

	$len = strlen($parsed['national']);
	if ($len < $parsed['min'] || $len > $parsed['max']) {
		$expected = $parsed['min'] === $parsed['max']
			? $parsed['min'] . ' digits'
			: $parsed['min'] . '-' . $parsed['max'] . ' digits';
		$result->invalidate($tag, $parsed['name'] . ' numbers must have ' . $expected . ' after the country code.');
	}

	return $result;
}

/*
 * PPC pages: phone must be a real Indian mobile (10 digits, starts with 6-9, not a dummy like 9999999999).
 * The /ppc/ templates below. Not the older /emr-software-ppc/ and /hospital-information-management-system-ppc/
 * pages, and not Kenya (temp-ppc-ke.php, temp-ppc-ke-meta.php), Ghana (temp-ppc-gh-google.php, temp-ppc-gh-meta.php), Uganda (temp-ppc-ug-google.php), Egypt (temp-ppc-eg-google.php) or Nigeria (temp-ppc-ng.php), which share
 * "PPC Form" with the HMS pages, so the rule goes by the page the form was sent from, not by the form.
 */
function hr_ppc_india_phone_templates()
{
	return array(
		'temp-ppc-hims-google.php',
		'temp-ppc-hims-chatgpt.php',
		'temp-ppc-hims-meta.php',
		'temp-ppc-clinic-google.php',
		'temp-ppc-clinic-meta.php',
		'temp-ppc-lab-google.php',
		'temp-ppc-diagnostic-google.php',
		'temp-ppc-pharma-google.php',
		'temp-ppc-pharma-meta.php',
		'temp-ppc-pharma-chatgpt.php',
		'temp-ppc-partner-meta.php',
	);
}

function hr_is_ppc_india_page($post_id)
{
	$post_id = (int) $post_id;
	return $post_id > 0 && in_array(get_page_template_slug($post_id), hr_ppc_india_phone_templates(), true);
}

// Digits of an Indian mobile ("+91 98765-43210", "09876543210" -> "9876543210"), or '' if it is not one.
function hr_india_mobile_digits($raw)
{
	$raw = trim((string) $raw);
	$d = preg_replace('/\D/', '', $raw);
	if ($raw !== '' && $raw[0] === '+') {
		// With a "+" it must be +91 and then the number ("+91 98765 432" is not 10 digits).
		if (strpos($d, '91') !== 0) {
			return '';
		}
		$d = ltrim(substr($d, 2), '0');
	} elseif (strlen($d) === 12 && strpos($d, '91') === 0) {
		$d = substr($d, 2);
	} elseif (strlen($d) === 11 && $d[0] === '0') {
		$d = substr($d, 1);
	}
	if (!preg_match('/^[6-9]\d{9}$/', $d)) {
		return '';
	}
	// Dummy numbers: one digit repeated (9999999999) or a straight run (9876543210).
	if (preg_match('/^(\d)\1{9}$/', $d) || $d === '9876543210' || $d === '6789012345') {
		return '';
	}
	return $d;
}

add_filter('wpcf7_validate_tel*', 'hr_validate_ppc_india_mobile', 22, 2);
add_filter('wpcf7_validate_tel', 'hr_validate_ppc_india_mobile', 22, 2);

function hr_validate_ppc_india_mobile($result, $tag)
{
	if ($tag->name !== 'your-number') {
		return $result;
	}
	$raw = isset($_POST['your-number']) ? wp_unslash($_POST['your-number']) : '';
	if (trim($raw) === '') {
		return $result; // "required" message already set above
	}
	$submission = class_exists('WPCF7_Submission') ? WPCF7_Submission::get_instance() : null;
	$page_id = $submission ? (int) $submission->get_meta('container_post_id') : 0;
	if (!$page_id && isset($_POST['_wpcf7_container_post'])) {
		$page_id = (int) $_POST['_wpcf7_container_post'];
	}
	if (!hr_is_ppc_india_page($page_id)) {
		return $result;
	}
	if (hr_india_mobile_digits($raw) === '') {
		$result->invalidate($tag, 'Please enter a valid 10-digit mobile number.');
	}
	return $result;
}

// Same check in the browser, HMS pages only: js/ppc-hims.js has no phone check of its own. Clinic, lab,
// diagnostic, pharma and partner check the number in their own JS (own error box and analytics events).
add_action('wp_footer', function () {
	if (!is_page() || !in_array(get_page_template_slug(get_queried_object_id()), array('temp-ppc-hims-google.php', 'temp-ppc-hims-chatgpt.php', 'temp-ppc-hims-meta.php'), true)) {
		return;
	}
?>
	<script id="hr-ppc-india-phone">
		(function() {
			var MSG = 'Please enter a valid 10-digit mobile number.';

			function mobile(v) {
				var s = String(v || '').trim(),
					d = s.replace(/\D/g, '');
				if (s.charAt(0) === '+') {
					if (d.indexOf('91') !== 0) return '';
					d = d.slice(2).replace(/^0+/, '');
				} else if (d.length === 12 && d.indexOf('91') === 0) d = d.slice(2);
				else if (d.length === 11 && d.charAt(0) === '0') d = d.slice(1);
				if (!/^[6-9]\d{9}$/.test(d) || /^(\d)\1{9}$/.test(d) || d === '9876543210' || d === '6789012345') return '';
				return d;
			}

			function tip(input, text) {
				var wrap = input.closest('.wpcf7-form-control-wrap') || input.parentNode;
				var t = wrap.querySelector('.hr-phone-tip');
				if (!text) {
					if (t) t.remove();
					input.removeAttribute('aria-invalid');
					return;
				}
				if (!t) {
					t = document.createElement('span');
					t.className = 'wpcf7-not-valid-tip hr-phone-tip';
					t.setAttribute('aria-live', 'polite');
					wrap.appendChild(t);
				}
				t.textContent = text;
				input.setAttribute('aria-invalid', 'true');
			}
			document.querySelectorAll('form.wpcf7-form input[name="your-number"]:not([type="hidden"])').forEach(function(input) {
				input.setAttribute('inputmode', 'numeric');
				input.addEventListener('input', function() {
					if (mobile(input.value)) tip(input, '');
				});
			});
			// Capture phase: runs before Contact Form 7's own submit handler and stops it when the number is wrong.
			document.addEventListener('submit', function(e) {
				var form = e.target;
				if (!form.classList || !form.classList.contains('wpcf7-form')) return;
				var input = form.querySelector('input[name="your-number"]:not([type="hidden"])');
				if (!input || input.value.trim() === '') return;
				if (mobile(input.value)) {
					tip(input, '');
					return;
				}
				e.preventDefault();
				e.stopImmediatePropagation();
				tip(input, MSG);
				input.focus();
			}, true);
		})();
	</script>
<?php
}, 30);

// Duplicate phone validation
add_filter('wpcf7_validate_tel*', 'cf7_validate_duplicate_mobile_unified', 25, 2);
add_filter('wpcf7_validate_tel', 'cf7_validate_duplicate_mobile_unified', 25, 2);

function cf7_validate_duplicate_mobile_unified($result, $tag)
{
	if ($tag->name !== 'your-number') {
		return $result;
	}

	$mobile_raw = isset($_POST['your-number']) ? wp_unslash($_POST['your-number']) : '';

	$parsed = cf7_parse_phone($mobile_raw);
	if (!$parsed['ok'] || !$parsed['national']) {
		return $result; // Format validator already flags it
	}

	if (cf7_mobile_exists_last_24_hours($parsed['national'], $parsed['code'])) {
		$result->invalidate($tag, 'You have already submitted this form. Our team will contact you soon.');
		global $cf7_duplicate_mobile_flag;
		$cf7_duplicate_mobile_flag = true;
	}

	return $result;
}

// "Other" fields validation
add_filter('wpcf7_validate_text', 'cf7_validate_other_fields', 20, 2);

function cf7_validate_other_fields($result, $tag)
{
	// "Other" field => its select
	$map = array(
		'your-business-other' => 'your-business',
		'your-speciality-other' => 'speciality',
	);

	if (!isset($map[$tag->name])) {
		return $result;
	}

	$parent = isset($_POST[$map[$tag->name]]) ? wp_unslash($_POST[$map[$tag->name]]) : '';
	if (is_array($parent)) {
		$parent = reset($parent);
	}

	$value = isset($_POST[$tag->name]) ? trim(wp_unslash($_POST[$tag->name])) : '';

	if ($parent === 'Other' && $value === '') {
		$result->invalidate($tag, 'Please specify.');
	}

	return $result;
}

// Duplicate message in response
add_filter('wpcf7_feedback_response', function ($response, $result) {
	global $cf7_duplicate_mobile_flag;
	if (($response['status'] ?? '') === 'validation_failed') {
		$response['message'] = !empty($cf7_duplicate_mobile_flag)
			? 'You have already submitted this form. Our team will contact you soon.'
			: '';
	}
	return $response;
}, 10, 2);

// Block duplicate phone submission
function cf7_block_duplicate_mobile($contact_form, &$abort, $submission)
{
	$tags = $contact_form->scan_form_tags(array('name' => 'your-number'));
	if (empty($tags)) {
		return;
	}

	$posted_data = $submission->get_posted_data();
	$parsed = cf7_parse_phone($posted_data['your-number'] ?? '');

	if (!$parsed['ok'] || !$parsed['national']) {
		return;
	}

	if (cf7_mobile_exists_last_24_hours($parsed['national'], $parsed['code'])) {
		$abort = true;
		$submission->set_status('cf7_duplicate_mobile');
		$submission->set_response('You have already submitted this form. Our team will contact you soon.');
	}
}

// Phone used in last 24h?
function cf7_mobile_exists_last_24_hours($mobile_national, $mobile_code)
{
	global $wpdb;
	$table = $wpdb->prefix . 'cf7_data_entry';
	$since = date('Y-m-d H:i:s', current_time('timestamp') - DAY_IN_SECONDS);

	// 1. Submission IDs from last 24h
	$recent_ids = $wpdb->get_col($wpdb->prepare("
		SELECT data_id FROM {$table}
		WHERE name = 'submit_time' AND value >= %s
	", $since));

	if (empty($recent_ids)) {
		return false;
	}

	// 2. Phone values for those IDs
	$placeholders = implode(',', array_fill(0, count($recent_ids), '%d'));
	$numbers = $wpdb->get_col($wpdb->prepare("
		SELECT value FROM {$table}
		WHERE name = 'your-number' AND data_id IN ($placeholders)
	", $recent_ids));

	// 3. Exact parsed-number match
	foreach ($numbers as $num) {
		$stored = cf7_parse_phone($num);
		if (!$stored['ok']) {
			continue; // Unparseable stored value: skip
		}
		if ($stored['code'] === $mobile_code && $stored['national'] === $mobile_national) {
			return true;
		}
	}

	return false;
}

// Normalise email
function cf7_normalize_email($email)
{
	return strtolower(trim((string) $email));
}

// Email used in last 24h?
function cf7_email_exists_last_24_hours($email, $field_name = 'your-email')
{
	global $wpdb;
	$table = $wpdb->prefix . 'cf7_data_entry';
	$since = date('Y-m-d H:i:s', current_time('timestamp') - DAY_IN_SECONDS);

	// 1. Submission IDs from last 24h
	$recent_ids = $wpdb->get_col($wpdb->prepare("
		SELECT data_id FROM {$table}
		WHERE name = 'submit_time' AND value >= %s
	", $since));

	if (empty($recent_ids)) {
		return false;
	}

	// 2. Email values for those IDs
	$placeholders = implode(',', array_fill(0, count($recent_ids), '%d'));
	$emails = $wpdb->get_col($wpdb->prepare("
		SELECT value FROM {$table}
		WHERE name = %s AND data_id IN ($placeholders)
	", array_merge(array($field_name), $recent_ids)));

	// 3. Exact normalised compare
	foreach ($emails as $stored) {
		if (cf7_normalize_email($stored) === $email) {
			return true;
		}
	}

	return false;
}

// Duplicate email validation
add_filter('wpcf7_validate', 'cf7_validate_duplicate_email_any', 30, 2);

function cf7_validate_duplicate_email_any($result, $tags)
{
	foreach ($tags as $tag) {
		if ($tag->basetype !== 'email') {
			continue;
		}
		if (!$result->is_valid($tag->name)) {
			continue; // Already has an error
		}

		$raw = isset($_POST[$tag->name]) ? wp_unslash($_POST[$tag->name]) : '';
		if (is_array($raw)) {
			$raw = reset($raw);
		}
		$email = cf7_normalize_email($raw);

		if ($email === '' || !is_email($email)) {
			continue;
		}

		if (cf7_email_exists_last_24_hours($email, $tag->name)) {
			$result->invalidate($tag, 'You have already submitted this form. Our team will contact you soon.');
			// Show form-level duplicate message
			global $cf7_duplicate_mobile_flag;
			$cf7_duplicate_mobile_flag = true;
		}
	}

	return $result;
}

// Live phone check script
add_action('wp_footer', function () {
	if (!function_exists('wpcf7_enqueue_scripts')) {
		return;
	}
?>
	<script id="cf7-phone-live-clear">
		(function() {
			var RULES = <?php echo wp_json_encode(cf7_country_rules()); ?>;
			var dialCodesSorted = Object.keys(RULES).sort(function(a, b) {
				return b.length - a.length;
			});

			function isPlausible(rawValue) {
				var cleaned = rawValue.replace(/[\s\-()]/g, '');
				if (cleaned.charAt(0) !== '+') return false;

				var digitsAfterPlus = cleaned.slice(1);
				if (!/^\d+$/.test(digitsAfterPlus)) return false;

				for (var i = 0; i < dialCodesSorted.length; i++) {
					var code = dialCodesSorted[i];
					if (digitsAfterPlus.indexOf(code) === 0) {
						var national = digitsAfterPlus.slice(code.length).replace(/^0+/, '');
						var r = RULES[code];
						return national.length >= r.min && national.length <= r.max;
					}
				}
				return false;
			}

			document.addEventListener('input', function(e) {
				var wrap = e.target.closest('.wpcf7-form-control-wrap.your-number');
				if (!wrap) return;

				var tip = wrap.querySelector('.wpcf7-not-valid-tip');
				if (!tip || tip.style.display === 'none' || !tip.textContent) return;

				var typedInput = wrap.querySelector('input[type="tel"], input[type="text"]');
				var raw = typedInput ? typedInput.value : '';

				if (raw && isPlausible(raw)) {
					tip.style.display = 'none';
					tip.textContent = '';
					wrap.querySelector('.wpcf7-form-control')?.classList.remove('wpcf7-not-valid');
					wrap.closest('form')?.classList.remove('wpcf7-invalid');
				}
			});
		})();
	</script>
<?php
}, 20);

// Hide the reCAPTCHA badge on every page, PPC and standalone pages included (they drop style.css).
// visibility, not display:none: Google's recommended way, reCAPTCHA keeps working.
add_action('wp_head', function () {
	echo '<style id="hr-recaptcha-badge">.grecaptcha-badge{visibility:hidden!important;opacity:0!important;pointer-events:none!important}</style>' . "\n";
}, 1);

// CookieYes off on the front end (Dec 2026): the Free plan's pageview limit is used up, so its script loaded
// render-blocking in <head> and showed nothing. Removes the plugin's front-end hooks only; the plugin and
// its dashboard link stay. To bring the banner back (e.g. after buying Pro), delete this block.
add_action('wp', function () {
	global $wp_filter;
	$hooks = array('wp_head' => array('insert_script', 'insert_styles'), 'wp_footer' => array('banner_html'), 'wp_enqueue_scripts' => array('enqueue_scripts'));
	foreach ($hooks as $hook => $methods) {
		if (empty($wp_filter[$hook])) {
			continue;
		}
		foreach ($wp_filter[$hook]->callbacks as $priority => $callbacks) {
			foreach ($callbacks as $cb) {
				$fn = $cb['function'];
				if (is_array($fn) && is_object($fn[0]) && strpos(get_class($fn[0]), 'CookieYes\\') === 0 && in_array($fn[1], $methods, true)) {
					remove_action($hook, $fn, $priority);
				}
			}
		}
	}
});

// CookieYes banner on phones: a thin bar with the 3 buttons in one row, so it no longer covers the lead
// forms (it took ~40% of a 375 px screen). Custom CSS in the CookieYes dashboard is Pro-only, so it lives here.
add_action('wp_head', function () {
	echo '<style id="hr-cky-mobile">@media (max-width:576px){'
		. 'html body .cky-consent-container .cky-consent-bar{padding:10px 12px!important}'
		. 'html body .cky-consent-container .cky-notice .cky-title{display:none!important}'
		. 'html body .cky-consent-container .cky-notice-des{font-size:13px!important;line-height:1.4!important;max-height:none!important;padding:0!important;margin:0 0 8px!important}'
		. 'html body .cky-consent-container .cky-notice-btn-wrapper{display:flex!important;flex-direction:row!important;flex-wrap:nowrap!important;gap:6px!important;margin:0!important;padding:0!important}'
		. 'html body .cky-consent-container .cky-notice-btn-wrapper .cky-btn{flex:1 1 0!important;width:auto!important;margin:0!important;padding:8px 4px!important;font-size:13px!important;line-height:1.2!important}'
		. '}</style>' . "\n";
}, 1);

// reCAPTCHA v3 pass mark: 0.3 instead of CF7's 0.5. At 0.5 real doctors from Google Ads (scores 0.30-0.49)
// were blocked as spam; bots still score below 0.3 (see the hr_cf7_spam_log option).
add_filter('wpcf7_recaptcha_threshold', function () {
	return 0.3;
});

// Lazy-load reCAPTCHA
add_action('wp_enqueue_scripts', function () {
	if (!wp_script_is('wpcf7-recaptcha', 'enqueued') || !class_exists('WPCF7_RECAPTCHA')) {
		return;
	}
	$service = WPCF7_RECAPTCHA::get_instance();
	if (!$service->is_active()) {
		return;
	}

	$api = apply_filters('wpcf7_use_recaptcha_net', false) ? 'https://www.recaptcha.net/recaptcha/api.js' : 'https://www.google.com/recaptcha/api.js';

	wp_dequeue_script('wpcf7-recaptcha'); // Also drops google-recaptcha api.js

	wp_enqueue_script('hr-recaptcha-lazy', get_stylesheet_directory_uri() . '/js/recaptcha-lazy.js', array('contact-form-7'), hr_asset_version('/js/recaptcha-lazy.js'), array('in_footer' => true, 'strategy' => 'defer'));
	wp_add_inline_script('hr-recaptcha-lazy', 'var hrRecaptcha = ' . wp_json_encode(array(
		'sitekey' => $service->get_sitekey(),
		'src' => add_query_arg('render', $service->get_sitekey(), $api),
		'actions' => apply_filters('wpcf7_recaptcha_actions', array('homepage' => 'homepage', 'contactform' => 'contactform')),
	)) . ';', 'before');
}, 30);

// Log last 100 spam rejections
add_action('wpcf7_submit', function ($contact_form, $result) {
	if (($result['status'] ?? '') !== 'spam' || !class_exists('WPCF7_Submission')) {
		return;
	}
	$submission = WPCF7_Submission::get_instance();
	$log = get_option('hr_cf7_spam_log', array());
	$log = is_array($log) ? $log : array();
	$log[] = array(
		'time' => current_time('mysql'),
		'form_id' => $contact_form->id(),
		'page' => $submission ? (string) $submission->get_meta('url') : '',
		'reasons' => $submission ? wp_list_pluck((array) $submission->get_spam_log(), 'reason') : array(),
	);
	update_option('hr_cf7_spam_log', array_slice($log, -100), false);
}, 10, 2);
