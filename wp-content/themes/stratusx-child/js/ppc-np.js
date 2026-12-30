/* Nepal partner Google Ads page (temp-ppc-np-partner.php): two-step form sent to the "Partner - PPC" Contact Form 7 form, phone button. Loaded deferred. */
(function () {
	'use strict';

	var $ = function (id) { return document.getElementById(id); };
	var F = $('start');
	if (!F) {
		return;
	}
	function track(ev, p) {
		try { (window.dataLayer = window.dataLayer || []).push(Object.assign({ event: ev, country: 'Nepal', segment: 'partner' }, p || {})); } catch (e) {}
	}

	// Phone: the fixed button shows only when the form is off the screen.
	if ('IntersectionObserver' in window) {
		new IntersectionObserver(function (e) { $('sticky').classList.toggle('show', !e[e.length - 1].isIntersecting); }).observe(F);
	} else {
		$('sticky').classList.add('show');
	}

	// "Apply now" buttons open the same form in a popup, without scrolling the page. The form moves into the popup and back,
	// so what the visitor already picked or typed stays.
	var home = document.createElement('div');
	var pop = document.createElement('div');
	pop.className = 'np-pop';
	pop.hidden = true;
	pop.innerHTML = '<div class="np-pop-box" role="dialog" aria-modal="true" aria-label="Apply now"><button type="button" class="np-pop-x" aria-label="Close">&times;</button></div>';
	document.body.appendChild(pop);
	var box = pop.firstChild;
	var opener = null;
	// The form changes height while it is in the popup; keep the button the visitor pressed where it was on screen.
	function keep(fn) {
		var t0 = opener ? opener.getBoundingClientRect().top : 0;
		fn();
		var d = opener ? opener.getBoundingClientRect().top - t0 : 0;
		if (d) {
			window.scrollTo({ top: window.scrollY + d, behavior: 'instant' });
		}
	}
	function openPop(e) {
		e.preventDefault();
		if (!pop.hidden) {
			return;
		}
		opener = e.currentTarget;
		keep(function () {
			home.style.height = F.offsetHeight + 'px';
			F.parentNode.insertBefore(home, F);
			box.appendChild(F);
			var bar = window.innerWidth - document.documentElement.clientWidth;
			document.documentElement.style.paddingRight = bar > 0 ? bar + 'px' : '';
			pop.hidden = false;
			document.documentElement.classList.add('np-pop-on');
		});
		var t = !$('s2').hidden ? $('f_name') : (F.querySelector('.ro [aria-pressed="true"]') || ro[0]);
		if ($('fa').hidden) {
			t = $('dn');
		}
		t.focus({ preventScroll: true });
		track('hr_partner_popup');
	}
	function closePop() {
		if (pop.hidden) {
			return;
		}
		keep(function () {
			home.parentNode.insertBefore(F, home);
			home.remove();
			pop.hidden = true;
			document.documentElement.classList.remove('np-pop-on');
			document.documentElement.style.paddingRight = '';
		});
		if (opener) {
			opener.focus({ preventScroll: true });
		}
	}
	pop.addEventListener('click', function (e) {
		if (e.target === pop || e.target.closest('.np-pop-x')) {
			closePop();
		}
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closePop();
		}
	});
	document.querySelectorAll('a[href="#start"]').forEach(function (a) {
		a.addEventListener('click', openPop);
	});

	// Steps
	var ro = [].slice.call(F.querySelectorAll('.ro button'));
	function up() {
		if (F.closest('.np-pop')) {
			F.parentNode.scrollTop = 0;
			return;
		}
		if (F.getBoundingClientRect().top < 0 || innerWidth <= 900) {
			F.scrollIntoView({ block: 'start' });
		}
	}
	function step(n) {
		$('s1').hidden = n !== 1;
		$('s2').hidden = n !== 2;
		F.dataset.step = n;
		$('stn').textContent = 'Step ' + n + ' of 2';
		(n === 2 ? $('f_name') : (F.querySelector('.ro [aria-pressed="true"]') || ro[0])).focus({ preventScroll: true });
		up();
	}
	ro.forEach(function (b) {
		b.addEventListener('click', function () {
			ro.forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
			$('f_role').value = $('pkr').textContent = b.textContent.trim();
			track('hr_partner_step1', { answer: $('f_role').value });
			step(2);
		});
	});
	$('bk').addEventListener('click', function () { step(1); });

	// Checks. Nepal mobile: 98XXXXXXXX, 0 98..., 977 98... or +977 98...; sent as "+977 98XXXXXXXX" (Nepal rule in cf7_country_rules()).
	function np(v) {
		var d = v.replace(/\D/g, '');
		if (d.length === 13 && d.indexOf('977') === 0) { d = d.slice(3); }
		if (d.length === 11 && d.charAt(0) === '0') { d = d.slice(1); }
		return /^9\d{9}$/.test(d) ? d : '';
	}
	var ok = {
		name: function (v) { return v.trim().length > 1; },
		number: function (v) { return !!np(v); },
		email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()); },
		city: function (v) { return v.trim().length > 1; }
	};
	function mark(k, g) {
		var e = $('f_' + k);
		e.closest('.fd').classList.toggle('bad', !g);
		e.setAttribute('aria-invalid', !g);
		return g;
	}
	function chk(k) { return mark(k, ok[k]($('f_' + k).value)); }
	Object.keys(ok).forEach(function (k) {
		var e = $('f_' + k);
		e.addEventListener('blur', function () { if (e.value) { chk(k); } });
		e.addEventListener('input', function () { if (e.getAttribute('aria-invalid') === 'true') { chk(k); } });
	});

	// What is sent: the fields, the page address and the ad details.
	function lead() {
		var fd = new FormData(F), q = new URLSearchParams(location.search);
		['utm_campaign', 'utm_source', 'utm_medium', 'utm_placement', 'utm_term', 'matchtype', 'utm_device', 'utm_sitelink', 'gclid', 'fbclid'].forEach(function (n) {
			if (!fd.get(n) && q.get(n)) { fd.set(n, q.get(n).slice(0, 200)); }
		});
		// Same rule as the other forms on the site: no source in the address means GoogleAds, Meta or Organic.
		if (!fd.get('utm_source')) {
			fd.set('utm_source', (fd.get('gclid') || q.get('gbraid') || q.get('wbraid') || q.get('gad_source')) ? 'GoogleAds' : fd.get('fbclid') ? 'Meta' : 'Organic');
		}
		fd.set('page-name', location.origin + location.pathname);
		fd.set('your-number', '+977 ' + np($('f_number').value));
		return fd;
	}

	// reCAPTCHA v3 (js/recaptcha-lazy.js settings): a fresh token right before sending. If it cannot load, send anyway: the server decides.
	function token() {
		var c = window.hrRecaptcha || window.wpcf7_recaptcha;
		if (!c || !c.sitekey) {
			return Promise.resolve('');
		}
		var act = (c.actions && c.actions.contactform) || 'contactform';
		return new Promise(function (res) {
			var t0 = Date.now(), end = setTimeout(function () { res(''); }, 8000);
			if (!window.grecaptcha && c.src && !document.querySelector('script[src="' + c.src + '"]')) {
				var s = document.createElement('script');
				s.src = c.src;
				s.async = true;
				document.head.appendChild(s);
			}
			(function wait() {
				if (window.grecaptcha && window.grecaptcha.execute) {
					window.grecaptcha.ready(function () {
						window.grecaptcha.execute(c.sitekey, { action: act }).then(function (t) { clearTimeout(end); res(t); }, function () { clearTimeout(end); res(''); });
					});
				} else if (Date.now() - t0 < 7000) {
					setTimeout(wait, 150);
				}
			})();
		});
	}

	function done(real) {
		if (real) {
			$('dnt').textContent = 'Thank you, ' + $('f_name').value.trim().split(/\s+/)[0].slice(0, 30) + '. We have your request.';
		} else {
			$('dnt').textContent = 'Preview only';
			$('dnx').hidden = true;
			$('dnp').hidden = false;
		}
		$('fa').hidden = true;
		$('dn').hidden = false;
		$('dn').focus({ preventScroll: true });
		up();
	}

	var btn = $('send'), txt = btn.textContent;
	F.addEventListener('submit', function (e) {
		e.preventDefault();
		$('e_send').hidden = true;
		if (btn.disabled) {
			return;
		}
		if (!$('f_role').value) {
			step(1);
			return;
		}
		var bad = Object.keys(ok).filter(function (k) { return !chk(k); });
		if (bad.length) {
			$('f_' + bad[0]).focus();
			return;
		}
		var url = F.getAttribute('data-endpoint');
		if (!url) {
			done(false);
			return;
		}
		btn.disabled = true;
		btn.textContent = 'Sending…';
		token().then(function (t) {
			var fd = lead();
			if (t) { fd.set('_wpcf7_recaptcha_response', t); }
			return fetch(url, { method: 'POST', body: fd, headers: { Accept: 'application/json, */*;q=0.1' } });
		}).then(function (r) { return r.json(); }).then(function (j) {
			if (j.status !== 'mail_sent') {
				(j.invalid_fields || []).forEach(function (f) {
					var k = String(f.field || '').replace('your-', '');
					if (ok[k]) { mark(k, false); }
				});
				throw new Error('Contact Form 7 said: ' + (j.status || j.code) + '. ' + (j.message || ''));
			}
			track('hr_partner_lead', { answer: $('f_role').value });
			done(true);
		}).catch(function (err) {
			if (window.console) { console.error('Healthray Nepal partner page:', err.message); }
			btn.disabled = false;
			btn.textContent = txt;
			$('e_send').hidden = false;
			track('hr_partner_error');
		});
	});
})();
