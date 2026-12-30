/* South Africa Google and Meta Ads pages (temp-ppc-za-google.php, temp-ppc-za-meta.php); loaded deferred, so the DOM is ready. */
(function () {
	'use strict';

	var HR = window.hrPpcZa || {};

	function track(event, data) {
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: event, country: 'South Africa' }, data || {}));
	}

	// Google page: the heading follows the searched word: ?kw=software|system, else "software" in utm_term. Default: system.
	if (document.getElementById('kwH1')) try {
		var q = new URLSearchParams(location.search);
		var kw = (q.get('kw') || '').toLowerCase();
		if (kw !== 'software' && kw !== 'system') {
			kw = /software/.test((q.get('utm_term') || '').toLowerCase()) ? 'software' : 'system';
		}
		document.documentElement.setAttribute('data-kw', kw);
		if (kw === 'software') {
			var h1 = document.getElementById('kwH1');
			var eyebrow = document.getElementById('kwEyebrow');
			if (h1) { h1.textContent = 'Hospital management software'; }
			if (eyebrow) { eyebrow.textContent = 'Hospital management software · South Africa'; }
			document.title = document.title.replace('Hospital Management System', 'Hospital Management Software');
		}
	} catch (e) {}

	// Stepper: kind of hospital, then contact fields; keep the card top in view after a step change.
	var header = document.querySelector('.ppc-za .top');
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
	document.querySelectorAll('.ppc-za .lead-form.hr-demo-form').forEach(function (form) {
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

	// Cell number: +27 box plus 9 digits; CF7 receives "+27 821234567" (South Africa rule in cf7_country_rules()).
	// Accepts 082 123 4567, 82 123 4567, 27821234567 or +27 82 123 4567.
	var CODE = '+27';
	var MAX = 9;
	function digitsOnly(value, keepLast) {
		var d = value.replace(/\D/g, '');
		if (d.indexOf('27') === 0 && d.length > MAX) {
			d = d.slice(2);
		}
		d = d.replace(/^0+/, '');
		if (d.length <= MAX) {
			return d;
		}
		return keepLast ? d.slice(-MAX) : d.slice(0, MAX);
	}
	document.querySelectorAll('.ppc-za .lead-form.hr-demo-form input[name="your-number"]').forEach(function (input) {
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
		input.placeholder = '82 123 4567';
		input.setAttribute('inputmode', 'numeric');
		input.setAttribute('aria-label', 'Cell number, South Africa ' + CODE);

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
		if (HR.metaLead && typeof window.fbq === 'function') {
			window.fbq('track', 'Lead');
		}
	});

	// Sections 5 and 7: a press on a row shows its panel.
	function picker(id) {
		var g = document.getElementById(id);
		if (!g) {
			return null;
		}
		var rows = g.querySelectorAll('.it');
		var select = function (row) {
			rows.forEach(function (r) {
				var on = r === row;
				r.setAttribute('aria-selected', on ? 'true' : 'false');
				document.getElementById(r.getAttribute('aria-controls')).classList.toggle('on', on);
			});
		};
		rows.forEach(function (r) {
			r.addEventListener('click', function () { select(r); });
		});
		return { g: g, rows: rows, select: select };
	}
	picker('m5desk');

	// Section 7: the blue bar on the open row fills in 6 seconds, then the next doctor opens.
	var m7 = picker('m7pick');
	if (m7) {
		m7.g.addEventListener('animationend', function (e) {
			if (e.animationName !== 'm7go') {
				return;
			}
			var i = Array.prototype.indexOf.call(m7.rows, e.target);
			if (i > -1) {
				m7.select(m7.rows[(i + 1) % m7.rows.length]);
			}
		});
	}

	// Meta page, "You already have a system?": the line and the four points come in once, when the section is on screen.
	var p6 = document.getElementById('your-system');
	if (p6 && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		p6.classList.add('anim');
		new IntersectionObserver(function (entries, observer) {
			if (!entries[0].isIntersecting) {
				return;
			}
			observer.disconnect();
			p6.classList.add('in');
		}, { threshold: 0.3 }).observe(p6);
	}

	// Section 9: a one-minute clock starts once when the section comes on screen (not with reduced motion).
	var m9 = document.getElementById('m9min');
	if (m9 && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var label = m9.querySelector('.tm span');
		var fill = m9.querySelector('.tm i b');
		var n = 0;
		new IntersectionObserver(function (entries, observer) {
			if (!entries[0].isIntersecting) {
				return;
			}
			observer.disconnect();
			var id = setInterval(function () {
				n++;
				fill.style.transform = 'scaleX(' + Math.min(n, 60) / 60 + ')';
				label.textContent = n > 59 ? '1:00' : '0:' + (n < 10 ? '0' : '') + n;
				if (n > 59) {
					clearInterval(id);
				}
			}, 1000);
		}, { threshold: 0.35 }).observe(m9);
	}
})();
