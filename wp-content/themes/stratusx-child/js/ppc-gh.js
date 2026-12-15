/* Ghana Google and Meta ads pages (temp-ppc-gh-google.php, temp-ppc-gh-meta.php); loaded deferred, so the DOM is ready. */
(function () {
	'use strict';

	var HR = window.hrPpcGh || {};

	function track(event, data) {
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: event }, data || {}));
	}

	// Section 10: click a department, its screen shows on the right.
	document.querySelectorAll('.ppc-gh .s10 .tb').forEach(function (tb) {
		tb.querySelectorAll('[data-t]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				tb.querySelectorAll('[data-t],[data-p]').forEach(function (el) {
					var on = (el.dataset.t || el.dataset.p) === btn.dataset.t;
					el.classList.toggle('on', on);
					if (el.dataset.t) {
						el.setAttribute('aria-pressed', on ? 'true' : 'false');
					}
				});
			});
		});
	});

	// Stepper: bed size, then contact fields; keep the card top in view after a step change.
	var header = document.querySelector('.ppc-gh .top');
	function keepCardInView(form) {
		var card = form.closest('.form-card');
		if (!card) {
			return;
		}
		var headerH = header ? header.offsetHeight : 0;
		var top = card.getBoundingClientRect().top;
		if (top < headerH) {
			window.scrollBy({ top: top - headerH - 12 });
		}
	}
	document.querySelectorAll('.ppc-gh .lead-form.hr-demo-form').forEach(function (form) {
		var step1 = form.querySelector('.hr-step-1');
		var step2 = form.querySelector('.hr-step-2');
		var bedInput = form.querySelector('[name="bed_size"]');
		var selectedBed = form.querySelector('.hr-selected-bed-value');
		if (!step1 || !step2) {
			return;
		}
		form.querySelectorAll('.hr-bed-option').forEach(function (option) {
			option.addEventListener('click', function () {
				var bed = option.getAttribute('data-bed');
				if (bedInput) {
					bedInput.value = bed;
				}
				if (selectedBed) {
					selectedBed.textContent = bed;
				}
				step1.style.display = 'none';
				step2.style.display = 'block';
				track('hr_form_step1', { bed_size: bed });
				keepCardInView(form);
			});
		});
		form.querySelectorAll('.hr-back-step, .hr-change-bed').forEach(function (btn) {
			btn.addEventListener('click', function () {
				step2.style.display = 'none';
				step1.style.display = 'block';
				keepCardInView(form);
			});
		});
	});

	// Mobile number: +233 box plus 9 digits; CF7 receives "+233 241234567" (Ghana rule in cf7_country_rules()).
	// Accepts 024 123 4567, 24 123 4567, 233241234567 or +233 24 123 4567.
	var CODE = '+233';
	var MAX = 9;
	function digitsOnly(value, keepLast) {
		var d = value.replace(/\D/g, '');
		if (d.indexOf('233') === 0 && d.length > MAX) {
			d = d.slice(3);
		}
		d = d.replace(/^0+/, '');
		if (d.length <= MAX) {
			return d;
		}
		return keepLast ? d.slice(-MAX) : d.slice(0, MAX);
	}
	document.querySelectorAll('.ppc-gh .lead-form.hr-demo-form input[name="your-number"]').forEach(function (input) {
		var form = input.closest('form');
		var wrap = document.createElement('span');
		var cc = document.createElement('span');
		wrap.className = 'hr-phone';
		cc.className = 'hr-cc';
		cc.textContent = CODE;
		cc.setAttribute('aria-hidden', 'true');
		input.parentNode.insertBefore(wrap, input);
		wrap.appendChild(cc);
		wrap.appendChild(input);

		input.value = digitsOnly(input.value, true);
		input.placeholder = '24 123 4567';
		input.setAttribute('inputmode', 'numeric');
		input.setAttribute('aria-label', 'Mobile number, Ghana ' + CODE);

		// Typing stops at 9 digits; paste or autofill keeps the last 9.
		input.addEventListener('input', function (e) {
			var next = digitsOnly(input.value, e.inputType !== 'insertText');
			if (next !== input.value) {
				input.value = next;
			}
		});

		if (form) {
			form.addEventListener('formdata', function (e) {
				var d = digitsOnly(input.value, true);
				e.formData.set('your-number', d ? CODE + ' ' + d : '');
			});
		}
	});

	// Lead conversion when CF7 sends.
	document.addEventListener('wpcf7mailsent', function () {
		track('hr_lead_submit');
		if (HR.adsConversion && typeof window.gtag === 'function') {
			window.gtag('event', 'conversion', { send_to: HR.adsConversion });
		}
		// Meta page (temp-ppc-gh-meta.php): Meta Pixel "Lead", when the Pixel is on the page.
		if (HR.metaLead && typeof window.fbq === 'function') {
			window.fbq('track', 'Lead');
		}
	});
})();
