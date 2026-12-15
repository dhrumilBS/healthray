/* Kenya Meta ads page (temp-ppc-ke-meta.php); loaded deferred, so the DOM is ready. Based on js/ppc-shared.js (Kenya Google page). */
(function () {
	'use strict';

	var HR = window.hrPpcKeMeta || {};
	var q;
	try {
		q = new URLSearchParams(location.search);
	} catch (e) {
		q = null;
	}
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var header = document.querySelector('.ppc-ke-meta .top');

	function track(event, data) {
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: event }, data || {}));
	}

	// Broken images: show the text fallback (.fb), initials (data-fallback) or remove the image (data-fallback-remove).
	function imgFallback(img) {
		var parent = img.parentNode;
		if (!parent) {
			return;
		}
		if (img.hasAttribute('data-fallback-remove')) {
			img.remove();
		} else if (parent.querySelector('.fb')) {
			parent.classList.add('noimg');
		} else if (img.getAttribute('data-fallback')) {
			parent.textContent = img.getAttribute('data-fallback');
		}
	}
	document.querySelectorAll('.ppc-ke-meta img').forEach(function (img) {
		if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) {
			imgFallback(img);
		} else {
			img.addEventListener('error', function () {
				imgFallback(img);
			}, { once: true });
		}
	});

	// Deadline: after it, remove every [data-until] block (the "What changes on 4 January" section, deadline lines and FAQs).
	var deadline = Date.parse(HR.deadline || '2027-01-04T00:00:00+03:00');
	var afterDeadline = Date.now() >= deadline;
	if (afterDeadline) {
		document.querySelectorAll('.ppc-ke-meta [data-until]').forEach(function (el) {
			el.remove();
		});
	}

	// Ad match: headline follows the Meta ad (?angle=deadline|claims|mpesa|check|owner, or the same word in utm_content).
	// "deadline" is the default until the deadline; after it the default is "claims".
	var V = {
		deadline: {},
		claims: { h: 'Send SHA claims from the patient’s bill, and <span>see what SHA owes you</span>', s: 'Check cover, request pre‑authorisation and follow every claim in one system. For clinics, medical centres, nursing homes and hospitals.' },
		mpesa: { h: 'Every M‑Pesa, cash and card payment <span>on the patient’s bill</span>', s: 'No more searching for payments at the end of the day. SHA claims and eTIMS invoices come from the same bill. For clinics, medical centres, nursing homes and hospitals.' },
		check: { h: 'Choosing a DHA-certified system? <span>Check us on the registry first</span>', s: 'Check us on the official DHA registry, then book a free demo set up for your facility.' },
		owner: { h: 'Your whole clinic on your phone: <span>patients, cash and SHA claims</span>', s: 'See today’s patients, M‑Pesa collections and what SHA owes you, from anywhere. We set it up and train your staff.' }
	};
	var kw = (q && q.get('angle') || '').toLowerCase();
	var uc = (q && q.get('utm_content') || '').toLowerCase();
	if (!V[kw]) {
		kw = /deadline|portal|january/.test(uc) ? 'deadline'
			: /claim/.test(uc) ? 'claims'
				: /mpesa|m-pesa|cash/.test(uc) ? 'mpesa'
					: /check|registry|scam/.test(uc) ? 'check'
						: /owner|phone|dashboard/.test(uc) ? 'owner'
							: 'deadline';
	}
	if (kw === 'deadline' && afterDeadline) {
		kw = 'claims';
	}
	var v = V[kw];
	var h1 = document.getElementById('kwH1');
	var sub = document.getElementById('kwSub');
	if (v.h && h1) {
		h1.innerHTML = v.h;
	}
	if (v.s && sub) {
		sub.textContent = v.s;
	}
	// Avoid the same headline twice when the ad is about claims.
	if (kw === 'claims') {
		var shaTitle = document.getElementById('shaTitle');
		if (shaTitle) {
			shaTitle.textContent = 'How an SHA claim goes through Healthray';
		}
	}

	// Lead conversion when CF7 sends (hero card or popup).
	document.addEventListener('wpcf7mailsent', function () {
		track('hr_lead_submit', { ad_angle: kw });
		if (typeof window.fbq === 'function') {
			window.fbq('track', 'Lead');
		}
	});

	// Mobile bar: hidden while the hero form, final CTA or footer is on screen.
	var bar = document.getElementById('mbar');
	var barTargets = [
		document.getElementById('demo'),
		document.querySelector('.ppc-ke-meta .final'),
		document.querySelector('.ppc-ke-meta .foot')
	].filter(Boolean);
	if (bar && barTargets.length && 'IntersectionObserver' in window) {
		var onScreen = [];
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				var i = onScreen.indexOf(e.target);
				if (e.isIntersecting && i < 0) {
					onScreen.push(e.target);
				} else if (!e.isIntersecting && i > -1) {
					onScreen.splice(i, 1);
				}
			});
			bar.classList.toggle('away', onScreen.length > 0);
		}, { threshold: 0.25 });
		barTargets.forEach(function (t) {
			io.observe(t);
		});
	}

	// Header: hide on scroll down, show on scroll up (8px dead zone for touch jitter).
	if (header) {
		var lastY = window.scrollY;
		var ticking = false;
		var updateHeader = function () {
			ticking = false;
			var y = Math.max(0, window.scrollY);
			var delta = y - lastY;
			if (Math.abs(delta) < 8) {
				return;
			}
			header.classList.toggle('is-hidden', delta > 0 && y > header.offsetHeight);
			lastY = y;
		};
		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(updateHeader);
			}
		}, { passive: true });
		header.addEventListener('focusin', function () {
			header.classList.remove('is-hidden');
		});
	}

	// FAQ: one answer open at a time (fallback for browsers without <details name>).
	var faqs = Array.prototype.slice.call(document.querySelectorAll('.ppc-ke-meta .faq details'));
	faqs.forEach(function (d) {
		d.addEventListener('toggle', function () {
			if (d.open) {
				faqs.forEach(function (other) {
					if (other !== d) {
						other.open = false;
					}
				});
			}
		});
	});

	// FAQ: phones show 4 questions; "More questions" shows the rest.
	var faqMore = document.getElementById('faqMore');
	if (faqMore) {
		faqMore.addEventListener('click', function () {
			var faq = faqMore.closest('.faq');
			if (faq) {
				faq.classList.add('all');
			}
		});
	}

	// Stepper form: after a step change, scroll only if the card top is hidden (not in the popup).
	function keepCardInView(form) {
		var card = form.closest('.form-card');
		if (!card || form.closest('#myPopup')) {
			return;
		}
		var headerH = header ? header.offsetHeight : 0;
		var top = card.getBoundingClientRect().top;
		if (top < headerH) {
			window.scrollBy({ top: top - headerH - 12, behavior: reduceMotion ? 'auto' : 'smooth' });
		}
	}

	document.querySelectorAll('.lead-form.hr-demo-form').forEach(function (form) {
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
				if (!bed) {
					return;
				}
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

	// Mobile number: +254 box plus 9 digits; CF7 receives "+254 712345678" (Kenya rule in cf7_country_rules()).
	// Accepts 0712 345 678, 712 345 678, 0110 123 456, 254712345678 or +254 712 345 678.
	var CODE = '+254';
	var MAX = 9;
	function digitsOnly(value) {
		var d = value.replace(/\D/g, '');
		if (d.indexOf('254') === 0 && d.length > MAX) {
			d = d.slice(3);
		}
		d = d.replace(/^0+/, '');
		return d.length > MAX ? d.slice(-MAX) : d;
	}
	document.querySelectorAll('.lead-form.hr-demo-form input[name="your-number"]').forEach(function (input) {
		var form = input.closest('form');
		var box = document.createElement('span');
		var cc = document.createElement('span');
		box.className = 'hr-phone';
		cc.className = 'hr-cc';
		cc.textContent = CODE;
		cc.setAttribute('aria-hidden', 'true');
		input.parentNode.insertBefore(box, input);
		box.appendChild(cc);
		box.appendChild(input);

		input.value = digitsOnly(input.value);
		input.placeholder = '712 345 678';
		input.setAttribute('inputmode', 'numeric');
		input.setAttribute('aria-label', 'Mobile number, Kenya ' + CODE);

		// Typing stops at 9 digits; paste or autofill (e.g. +254... or 07...) keeps the last 9.
		function typed(value) {
			var d = value.replace(/\D/g, '');
			if (d.indexOf('254') === 0 && d.length > MAX) {
				d = d.slice(3);
			}
			return d.replace(/^0+/, '').slice(0, MAX);
		}
		input.addEventListener('input', function (e) {
			var next = e.inputType === 'insertText' ? typed(input.value) : digitsOnly(input.value);
			if (next !== input.value) {
				input.value = next;
			}
		});

		if (form) {
			form.addEventListener('formdata', function (e) {
				var d = digitsOnly(input.value);
				e.formData.set('your-number', d ? CODE + ' ' + d : '');
			});
		}
	});
})();
