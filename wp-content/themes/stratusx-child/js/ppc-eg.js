/* Egypt Google and Meta Ads pages (temp-ppc-eg-google.php, temp-ppc-eg-meta.php); loaded deferred, so the DOM is ready. */
(function () {
	'use strict';

	var HR = window.hrPpcEg || {};

	function track(event, data) {
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: event }, data || {}));
	}

	// Stepper: hospital size, then contact fields; keep the card top in view after a step change.
	var header = document.querySelector('.ppc-eg .top');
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
	document.querySelectorAll('.ppc-eg .lead-form.hr-demo-form').forEach(function (form) {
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

	// Mobile number: +20 box plus 10 digits; CF7 receives "+20 1001234567" (Egypt rule in cf7_country_rules()).
	// Accepts 0100 123 4567, 100 123 4567, 201001234567 or +20 100 123 4567.
	var CODE = '+20';
	var MAX = 10;
	function digitsOnly(value, keepLast) {
		var d = value.replace(/\D/g, '');
		if (d.indexOf('20') === 0 && d.length > MAX) {
			d = d.slice(2);
		}
		d = d.replace(/^0+/, '');
		if (d.length <= MAX) {
			return d;
		}
		return keepLast ? d.slice(-MAX) : d.slice(0, MAX);
	}
	document.querySelectorAll('.ppc-eg .lead-form.hr-demo-form input[name="your-number"]').forEach(function (input) {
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
		input.placeholder = '100 123 4567';
		input.setAttribute('inputmode', 'numeric');
		input.setAttribute('aria-label', 'Mobile number, Egypt ' + CODE);

		// Typing stops at 10 digits; paste or autofill keeps the last 10.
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
		if (HR.metaLead && typeof window.fbq === 'function') {
			window.fbq('track', 'Lead');
		}
	});

	// Section 8: the doctor quotes change by themselves once the section is on screen.
	var u8 = document.getElementById('u8');
	if (u8) {
		var faces = u8.querySelectorAll('[data-f]');
		var quotes = u8.querySelectorAll('[data-q]');
		var panel = u8.querySelector('.pn8');
		var at = 0;
		var timer = null;
		var seen = false;
		var hovered = false;

		// Hold the panel at the tallest quote, so the page does not jump.
		var fit = function () {
			var tallest = 0;
			quotes.forEach(function (q) {
				q.style.display = 'block';
				tallest = Math.max(tallest, q.offsetHeight);
				q.style.display = '';
			});
			if (tallest && panel) {
				panel.style.minHeight = tallest + 'px';
			}
		};
		var show = function (n) {
			at = n;
			faces.forEach(function (f, k) { f.classList.toggle('on', k === n); });
			quotes.forEach(function (q, k) { q.classList.toggle('on', k === n); });
		};
		// Auto slide, endless: each quote stays 2.5 seconds, then the next; after the last, the first again.
		var wait = function () {
			return 2500;
		};
		var play = function () {
			clearTimeout(timer);
			if (!seen || hovered) {
				return;
			}
			timer = setTimeout(function () {
				show((at + 1) % quotes.length);
				play();
			}, wait());
		};

		fit();
		window.addEventListener('load', fit);
		window.addEventListener('resize', fit);
		// A click on a face shows that doctor, then the slide carries on from there.
		faces.forEach(function (f, k) {
			f.addEventListener('click', function () {
				show(k);
				play();
			});
		});
		// Pause only while a mouse is over the section (taps on phones do not pause it).
		u8.addEventListener('pointerenter', function (e) {
			if (e.pointerType === 'mouse') {
				hovered = true;
				clearTimeout(timer);
			}
		});
		u8.addEventListener('pointerleave', function (e) {
			if (e.pointerType === 'mouse') {
				hovered = false;
				play();
			}
		});

		// Slide only while the section is on screen.
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				seen = entries[0].isIntersecting;
				if (seen) {
					play();
				} else {
					clearTimeout(timer);
				}
			}, { threshold: 0.4 }).observe(u8);
		} else {
			seen = true;
			play();
		}
	}
})();
