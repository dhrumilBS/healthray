/* ==========================================================================
   Healthray theme script (js/script.js, handle "child-script", every page)

   INDEX (search for the number, e.g. "== 7b")
   == 0   Helpers .................. getSiteData, getHomeUrl
   == 1   Nested lists ............. level-1/2/3 classes in .content-editor
   == 2   Lead popup ............... #myPopup: scroll trigger, .hr-cta-btn, focus trap
   == 2b  Header demo popup ........ #hrDemoPopup, [data-hr-popup]
   == 3   CF7 buttons .............. lock while sending, reset on error, "Sent"
   == 4   CF7 after submit ......... whitepaper PDF, thank-you redirect
   == 5   "Other" field ............ your-business / speciality selects
   == 6   Scroll reveal ............ .reveal -> .in
   == 6b  One-open <details name> .. FAQ fallback for old browsers
   == 6c  Shared FAQ lists ......... .hr-fq-list
   == 7   Tracking params .......... UTM / click IDs carried to internal links
   == 7b  CF7 UTM fields ........... fill empty UTM fields, default utm_source
   == 8   "More categories" ........ blog category dropdown
   == 9   Boot
   ========================================================================== */

/* == 0 Helpers */
function getSiteData() {
	return (typeof window.siteData !== 'undefined' && window.siteData) ? window.siteData : null;
}

function getHomeUrl() {
	var data = getSiteData();
	return String((data && data.homeUrl) || window.location.origin).replace(/\/+$/, '');
}

/* == 1 Nested lists */
function initNestedLists() {
	var parent = '.content-editor ol.main-list>li';
	for (var level = 1; level <= 3; level++) {
		document.querySelectorAll(parent + '>ol, ' + parent + '>ul').forEach(function (el) {
			el.classList.add('level-' + level);
			el.setAttribute('role', 'list-' + level);
		});
		parent += '>.level-' + level + '>li';
	}
}

/* == 2 Lead popup */
function initPopup() {
	var data = getSiteData();
	if (!data) return;

	var currentPageId = Number(data.pageId);
	var specificPageIds = (data.pageIds || []).map(Number);
	var popupTriggered = specificPageIds.indexOf(currentPageId) !== -1 || !!data.isLoggedIn;

	var popupBg = document.getElementById('popupBackground');
	var popup = document.getElementById('myPopup');
	var popupCloseBtn = document.getElementById('closePopup');
	var lastFocused = null;
	var previousBodyOverflow = '';
	var triggerPoint = Infinity;
	var scrollListening = false;

	if (popup) {
		popup.setAttribute('role', 'dialog');
		popup.setAttribute('aria-modal', 'true');
		popup.setAttribute('aria-hidden', 'true');
		if (!popup.hasAttribute('tabindex')) popup.setAttribute('tabindex', '-1');
	}

	function isPopupOpen() {
		return !!popup && popup.classList.contains('model-open');
	}

	function getFocusable() {
		if (!popup) return [];
		return Array.prototype.slice.call(popup.querySelectorAll(
			'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
		)).filter(function (el) { return el.offsetParent !== null; });
	}

	// Opens at half the page, only on pages at least twice the screen height
	function computeTriggerPoint() {
		var height = document.documentElement.scrollHeight;
		triggerPoint = height > window.innerHeight * 2 ? height / 2 : Infinity;
	}

	function handleScroll() {
		if (!popupTriggered && window.scrollY >= triggerPoint) openPopup();
	}

	function startScrollWatch() {
		if (popupTriggered || scrollListening) return;
		computeTriggerPoint();
		window.addEventListener('scroll', handleScroll, { passive: true });
		window.addEventListener('resize', computeTriggerPoint);
		window.addEventListener('load', computeTriggerPoint);
		scrollListening = true;
	}

	function stopScrollWatch() {
		if (!scrollListening) return;
		window.removeEventListener('scroll', handleScroll);
		window.removeEventListener('resize', computeTriggerPoint);
		window.removeEventListener('load', computeTriggerPoint);
		scrollListening = false;
	}

	function openPopup() {
		if (!popupBg || !popup || isPopupOpen()) return;
		lastFocused = document.activeElement;
		popupBg.style.display = 'block';
		popup.style.display = 'block';
		popup.classList.add('model-open');
		popup.setAttribute('aria-hidden', 'false');
		previousBodyOverflow = document.body.style.overflow;
		document.body.style.overflow = 'hidden';
		popupTriggered = true;
		stopScrollWatch();
		(getFocusable()[0] || popup).focus();
	}

	function closePopup() {
		if (!isPopupOpen()) return;
		if (popupBg) popupBg.style.display = 'none';
		if (popup) {
			popup.style.display = 'none';
			popup.classList.remove('model-open');
			popup.setAttribute('aria-hidden', 'true');
		}
		document.body.style.overflow = previousBodyOverflow;
		if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
		lastFocused = null;
	}

	startScrollWatch();
	if (popupCloseBtn) popupCloseBtn.addEventListener('click', closePopup);
	if (popupBg) popupBg.addEventListener('click', closePopup);

	document.querySelectorAll('.hr-cta-btn, a[href*="calendly.com/healthray"]').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			document.dispatchEvent(new CustomEvent('hr:nav-close')); // closes the mobile menu (js/header.js)
			openPopup();
		});
	});

	document.addEventListener('keydown', function (e) {
		if (!isPopupOpen()) return;
		if (e.key === 'Escape') { closePopup(); return; }
		if (e.key !== 'Tab') return;

		var focusable = getFocusable();
		if (!focusable.length) { e.preventDefault(); popup.focus(); return; }
		var first = focusable[0];
		var last = focusable[focusable.length - 1];
		if (e.shiftKey && (document.activeElement === first || document.activeElement === popup)) {
			e.preventDefault();
			last.focus();
		} else if (!e.shiftKey && document.activeElement === last) {
			e.preventDefault();
			first.focus();
		}
	});
}

/* == 2b Header demo popup (templates/demo-popup.php): only where #myPopup holds another form */
function initDemoPopup() {
	var pop = document.getElementById('hrDemoPopup');
	var bg = document.getElementById('hrDemoPopupBg');
	if (!pop) return;
	var closeBtn = pop.querySelector('.hr-demo-close');
	var lastFocused = null;
	var prevOverflow = '';

	function focusables() {
		return Array.prototype.slice.call(pop.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled])'))
			.filter(function (el) { return el.offsetParent !== null; });
	}
	function open() {
		if (!pop.hidden) return;
		lastFocused = document.activeElement;
		pop.hidden = false;
		if (bg) bg.hidden = false;
		prevOverflow = document.body.style.overflow;
		document.body.style.overflow = 'hidden';
		var f = focusables();
		(f[1] || f[0] || pop).focus();
	}
	function close() {
		if (pop.hidden) return;
		pop.hidden = true;
		if (bg) bg.hidden = true;
		document.body.style.overflow = prevOverflow;
		if (lastFocused && lastFocused.focus) lastFocused.focus();
		lastFocused = null;
	}

	// Capture phase, so the click never reaches the #myPopup handler on .hr-cta-btn
	document.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('[data-hr-popup="hrDemoPopup"]') : null;
		if (!btn) return;
		e.preventDefault();
		e.stopPropagation();
		document.dispatchEvent(new CustomEvent('hr:nav-close'));
		open();
	}, true);
	if (closeBtn) closeBtn.addEventListener('click', close);
	if (bg) bg.addEventListener('click', close);
	document.addEventListener('keydown', function (e) {
		if (pop.hidden) return;
		if (e.key === 'Escape') { close(); return; }
		if (e.key !== 'Tab') return;
		var f = focusables();
		if (!f.length) return;
		if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
		else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
	});
}

/* == 3 CF7 buttons */
function getBtn(formEl) {
	return (formEl && formEl.querySelector) ? formEl.querySelector('input[type="submit"], button[type="submit"]') : null;
}

function lockBtn(btn) {
	if (!btn) return;
	btn.disabled = true;
	btn.classList.add('sending');
	if (btn.tagName === 'INPUT') {
		btn.dataset.original = btn.value;
		btn.value = 'Sending...';
	} else {
		btn.dataset.original = btn.innerHTML;
		btn.innerHTML = 'Sending...';
	}
}

function resetBtn(btn) {
	if (!btn) return;
	btn.disabled = false;
	btn.classList.remove('sending');
	if (btn.tagName === 'INPUT') btn.value = btn.dataset.original || 'Submit';
	else btn.innerHTML = btn.dataset.original || 'Submit';
}

function markBtnSent(btn) {
	if (!btn) return;
	btn.disabled = true;
	if (btn.tagName === 'INPUT') btn.value = '✓ Sent';
	else btn.innerHTML = '&#10003; Sent';
	btn.classList.remove('sending');
	btn.classList.add('sent');
}

function initFormSubmitGuards() {
	document.querySelectorAll('.wpcf7 form').forEach(function (form) {
		form.addEventListener('submit', function (e) {
			var btn = getBtn(this);
			if (!btn) return;
			if (btn.classList.contains('sending') || btn.disabled) {
				e.preventDefault();
				e.stopImmediatePropagation();
				return false;
			}
			lockBtn(btn);
		});
	});
}

function initFormButtons() {
	['wpcf7invalid', 'wpcf7mailfailed', 'wpcf7spam', 'wpcf7aborted'].forEach(function (evt) {
		document.addEventListener(evt, function (e) { resetBtn(getBtn(e.target)); });
	});
	document.addEventListener('wpcf7mailsent', function (e) { markBtnSent(getBtn(e.target)); });
}

/* == 4 CF7 after submit */
var WHITEPAPER_FORM_ID = '61816';

function showWhitepaperLink(wrapper, url) {
	var old = wrapper.querySelector('.pdf-download-message');
	if (old) old.remove();
	var msg = document.createElement('div');
	msg.className = 'pdf-download-message';
	var link = document.createElement('a');
	link.href = url;
	link.target = '_blank';
	link.rel = 'noopener';
	link.className = 'pdf-btn';
	link.textContent = 'Download again';
	msg.appendChild(link);
	wrapper.appendChild(msg);
}

// The link is always shown too: browsers often block window.open after async work
function openWhitepaper(wrapper, url) {
	showWhitepaperLink(wrapper, url);
	window.open(url, '_blank');
}

function handleWhitepaperSubmit(event) {
	var form = event && event.target && event.target.closest ? event.target : null;
	var selector = '[data-form-id="' + WHITEPAPER_FORM_ID + '"]';
	var wrapper = (form && form.closest(selector)) || document.querySelector(selector);
	if (!wrapper) {
		console.warn('Wrapper missing for whitepaper form');
		return;
	}

	// PDF link comes with the CF7 response (hr_whitepaper_feedback_response(), lib/whitepaper-helpers.php)
	var response = event && event.detail ? event.detail.apiResponse : null;
	var download = response ? response.whitepaper_download : null;
	if (download && download.url) {
		openWhitepaper(wrapper, download.url);
		return;
	}

	// Fallback: nonce-checked admin-ajax lookup (lib/fn-admin.php)
	var postId = wrapper.getAttribute('data-post-id');
	var nonce = wrapper.getAttribute('data-nonce');
	var site = getSiteData() || {};
	var ajaxObj = window.ajax_obj || {};
	var ajaxUrl = site.ajaxUrl || ajaxObj.ajax_url || ajaxObj.ajaxurl || ajaxObj.url || window.ajaxurl;
	if (!ajaxUrl || !postId || !nonce) {
		alert('Invalid form data. Please reload and try again.');
		return;
	}

	fetch(ajaxUrl, {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
		body: new URLSearchParams({ action: 'get_whitepaper_pdf', nonce: nonce, post_id: postId })
	})
		.then(function (res) { return res.ok ? res.json() : Promise.reject('Network error'); })
		.then(function (data) {
			if (data && data.success && data.data && data.data.url) openWhitepaper(wrapper, data.data.url);
		})
		.catch(function (err) { console.error('Fetch error:', err); });
}

function redirectToThankYou() {
	try {
		var source = new URLSearchParams(window.location.search).get('utm_source') || '';
		var home = getHomeUrl();
		var target = home + '/thank-you/';
		if (source === 'FacebookAds') target = home + '/thank-you-fb/';
		else if (source === 'OpenAIAds') target = home + '/thank-you-openai/';
		window.location.href = target;
	} catch (err) {
		console.error('Redirect error:', err);
	}
}

// No redirect: add data-no-redirect to the form or its .wpcf7 wrapper
function initFormSubmitHandling() {
	document.addEventListener('wpcf7mailsent', function (event) {
		if (String(event.detail.contactFormId) === WHITEPAPER_FORM_ID) {
			handleWhitepaperSubmit(event);
			return;
		}
		var wrapper = event.target && event.target.closest ? event.target.closest('.wpcf7') : null;
		if (wrapper && wrapper.hasAttribute('data-no-redirect')) return;
		if (event.target && event.target.hasAttribute && event.target.hasAttribute('data-no-redirect')) return;
		setTimeout(redirectToThankYou, 400);
	}, false);
}

/* == 5 "Other" field */
function initOtherFieldToggle() {
	document.addEventListener('change', function (e) {
		if (!e.target || e.target.tagName !== 'SELECT') return;
		var name = e.target.getAttribute('name');
		if (name !== 'your-business' && name !== 'speciality') return;

		var form = e.target.closest('form');
		var wrap = form ? form.querySelector('.other-field-wrap[data-for="' + name + '"]') : null;
		if (!wrap) return;
		var input = wrap.querySelector('input');

		if (e.target.value === 'Other') {
			wrap.classList.add('is-visible');
			if (input) input.setAttribute('required', 'required');
		} else {
			wrap.classList.remove('is-visible');
			if (input) {
				input.removeAttribute('required');
				input.value = '';
			}
		}
	});

	// CF7 resets the form after sending without a "change" event
	document.addEventListener('wpcf7reset', function (e) {
		if (!e.target || !e.target.querySelectorAll) return;
		e.target.querySelectorAll('.other-field-wrap').forEach(function (wrap) {
			wrap.classList.remove('is-visible');
			var input = wrap.querySelector('input');
			if (input) input.removeAttribute('required');
		});
	});
}

/* == 6 Scroll reveal */
function initReveal() {
	var reveals = document.querySelectorAll('.reveal');
	if (!reveals.length) return;

	if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		reveals.forEach(function (el) { el.classList.add('in'); });
		return;
	}
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (!entry.isIntersecting) return;
			entry.target.classList.add('in');
			io.unobserve(entry.target);
		});
	}, { threshold: 0.15 });
	reveals.forEach(function (el) { io.observe(el); });
}

/* == 6b One-open <details name>: closes the others where the browser doesn't */
function initExclusiveDetails() {
	document.addEventListener('toggle', function (e) {
		var item = e.target;
		if (!item || item.tagName !== 'DETAILS' || !item.open || !item.getAttribute('name')) return;
		document.querySelectorAll('details[name]').forEach(function (other) {
			if (other !== item && other.open && other.getAttribute('name') === item.getAttribute('name')) other.open = false;
		});
	}, true); // toggle does not bubble
}

/* == 6c Shared FAQ lists (css/faq.css, lib/faq.php): first answer open, one open at a time */
function initFaqLists() {
	document.querySelectorAll('.hr-fq-list').forEach(function (list) {
		var items = Array.prototype.filter.call(list.children, function (el) { return el.tagName === 'DETAILS'; });
		if (!items.length) return;
		if (!items.some(function (d) { return d.open; })) items[0].open = true;
		items.forEach(function (d) {
			d.addEventListener('toggle', function () {
				if (!d.open) return;
				items.forEach(function (o) { if (o !== d && o.open) o.open = false; });
			});
		});
	});
}

/* == 7 Tracking params: /page/?utm_source=X -> internal links get ?utm_source=X */
function initTrackingParamPreserver() {
	var TRACKING_PARAMS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_placement', 'utm_device', 'utm_sitelink', 'matchtype', 'gclid', 'fbclid', 'msclkid'];
	var FILE_EXTENSION = /\.(pdf|docx?|xlsx?|pptx?|zip|rar|7z|csv|txt|png|jpe?g|gif|webp|svg|mp4|mp3)$/i;

	function normalizeHost(host) {
		return String(host).replace(/^www\./i, '').toLowerCase();
	}

	document.addEventListener('click', function (event) {
		var link = event.target.closest ? event.target.closest('a[href]') : null;
		var href = link && link.getAttribute('href');
		if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/.test(href)) return;

		var currentParams = new URLSearchParams(window.location.search);
		if (!TRACKING_PARAMS.some(function (p) { return !!currentParams.get(p); })) return;

		var url;
		try {
			url = new URL(href, window.location.href);
		} catch (error) {
			return;
		}
		if (url.protocol !== 'http:' && url.protocol !== 'https:') return;
		if (normalizeHost(url.hostname) !== normalizeHost(window.location.hostname)) return; // internal only
		if (FILE_EXTENSION.test(url.pathname)) return;

		var changed = false;
		TRACKING_PARAMS.forEach(function (param) {
			var value = currentParams.get(param);
			if (value && !url.searchParams.has(param)) {
				url.searchParams.set(param, value);
				changed = true;
			}
		});
		if (changed) link.href = url.toString();
	}, true);
}

/* == 7b CF7 UTM fields
   HandL fills them from cookies only after CookieYes consent. Right before a CF7 form is sent, empty
   fields are filled from the page address (HandL values are kept). Empty utm_source is sent as "Organic".
   gclid (Google Ads) and fbclid (Facebook / Instagram) are added to every form; no form needs an input for them. */
function initUtmFieldFallback() {
	var KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'utm_device', 'utm_placement', 'utm_sitelink', 'matchtype'];
	var CLICK_IDS = ['gclid', 'fbclid'];

	// HandL keeps click IDs in cookies, like the UTMs, for visitors who move to another page before the form
	function cookie(name) {
		var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
		try {
			return match ? decodeURIComponent(match[1]) : '';
		} catch (error) {
			return '';
		}
	}

	document.addEventListener('formdata', function (event) {
		var form = event.target;
		if (!form || !form.classList || !form.classList.contains('wpcf7-form')) return;

		var fd = event.formData;
		var query = new URLSearchParams(window.location.search);
		// Some ad links put the UTMs after the anchor (/page/#start?utm_source=...): read those too
		var hashQuery = window.location.hash.indexOf('?') > -1 ? new URLSearchParams(window.location.hash.split('?').slice(1).join('&')) : null;
		var param = function (key) { return query.get(key) || (hashQuery && hashQuery.get(key)) || ''; };
		KEYS.forEach(function (key) {
			if (fd.has(key) && !fd.get(key) && param(key)) fd.set(key, param(key));
		});
		// A tagged address is a new visit: its own click ID counts, not an older one from the cookie
		var newVisit = ['gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'utm_source'].some(param);
		CLICK_IDS.forEach(function (key) {
			var value = param(key) || (newVisit ? '' : cookie(key));
			if (value) fd.set(key, value);
		});
		if (fd.has('utm_source') && !String(fd.get('utm_source')).trim()) {
			// Ad click IDs mean a paid visit even when the UTMs are missing
			var medium = String(fd.get('utm_medium') || param('utm_medium')).toLowerCase();
			var source = (fd.get('gclid') || param('gbraid') || param('wbraid') || param('gad_source')) ? 'GoogleAds'
				: fd.get('fbclid') ? 'Meta'
					: param('msclkid') ? 'Bing'
						: /^(cpc|ppc|paid)/.test(medium) ? 'Paid'
							: 'Organic';
			fd.set('utm_source', source);
		}

		// handl_url_cf7 = full address, handl_url_base_cf7 = address without the query
		form.querySelectorAll('input.wpcf7-handl_url_cf7, input.wpcf7-handl_url_base_cf7').forEach(function (input) {
			if (!input.name || fd.get(input.name)) return;
			fd.set(input.name, input.classList.contains('wpcf7-handl_url_cf7')
				? window.location.href
				: window.location.origin + window.location.pathname);
		});
	}, true); // formdata does not bubble
}

/* == 8 "More categories" dropdown */
function initCategoryMoreDropdown() {
	var groups = Array.prototype.slice.call(document.querySelectorAll('.more-category'));
	if (!groups.length) return;

	var EDGE_GUTTER = 12;
	var MIN_VISIBLE = 180;
	var openGroup = null;
	var reflowFrame;

	function parts(group) {
		return {
			button: group.querySelector('.blog-category-more-link'),
			panel: group.querySelector('.blog-category-more-list')
		};
	}

	function items(group) {
		return Array.prototype.slice.call(group.querySelectorAll('.blog-category-more-scroll .cat-link'));
	}

	function isOpen(group) {
		var button = group.querySelector('.blog-category-more-link');
		return !!button && button.getAttribute('aria-expanded') === 'true';
	}

	// Keep the panel on screen; open it upward when there is no room below
	function place(group) {
		var el = parts(group);
		if (!el.button || !el.panel) return;

		el.panel.style.setProperty('--hr-more-shift', '0px');
		var panelBox = el.panel.getBoundingClientRect();
		var shift = 0;
		if (panelBox.left < EDGE_GUTTER) shift = EDGE_GUTTER - panelBox.left;
		else if (panelBox.right > window.innerWidth - EDGE_GUTTER) shift = (window.innerWidth - EDGE_GUTTER) - panelBox.right;
		if (shift) el.panel.style.setProperty('--hr-more-shift', Math.round(shift) + 'px');

		var triggerBox = el.button.getBoundingClientRect();
		var fitsBelow = window.innerHeight - triggerBox.bottom >= Math.min(panelBox.height, MIN_VISIBLE);
		var fitsAbove = triggerBox.top >= panelBox.height + EDGE_GUTTER;
		group.classList.toggle('is-flipped', !fitsBelow && fitsAbove);
	}

	function open(group) {
		if (openGroup && openGroup !== group) close(openGroup, false);
		var el = parts(group);
		if (!el.button || !el.panel) return;

		el.panel.hidden = false;
		el.button.setAttribute('aria-expanded', 'true');
		place(group);
		group.classList.add('is-open');

		var current = el.panel.querySelector('.cat-link.active');
		var scroller = el.panel.querySelector('.blog-category-more-scroll');
		if (current && scroller) scroller.scrollTop = Math.max(0, current.offsetTop - 8);
		openGroup = group;
	}

	function close(group, returnFocus) {
		var el = parts(group);
		if (!el.button || !el.panel) return;
		group.classList.remove('is-open', 'is-flipped');
		el.button.setAttribute('aria-expanded', 'false');
		el.panel.hidden = true;
		if (openGroup === group) openGroup = null;
		if (returnFocus) el.button.focus();
	}

	function moveFocus(group, from, step) {
		var links = items(group);
		if (!links.length) return;
		var index = links.indexOf(from);
		var next;
		if (step === 'first') next = 0;
		else if (step === 'last') next = links.length - 1;
		else if (index === -1) next = 0;
		else next = (index + step + links.length) % links.length;
		links[next].focus();
	}

	groups.forEach(function (group) {
		var el = parts(group);
		if (!el.button || !el.panel) return;

		el.button.addEventListener('click', function (event) {
			event.preventDefault();
			if (isOpen(group)) close(group, false);
			else open(group);
		});

		el.button.addEventListener('keydown', function (event) {
			if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;
			event.preventDefault();
			if (!isOpen(group)) open(group);
			moveFocus(group, null, event.key === 'ArrowDown' ? 'first' : 'last');
		});

		el.panel.addEventListener('keydown', function (event) {
			var steps = { ArrowDown: 1, ArrowUp: -1, Home: 'first', End: 'last' };
			if (!(event.key in steps)) return;
			event.preventDefault();
			var step = steps[event.key];
			moveFocus(group, typeof step === 'number' ? document.activeElement : null, step);
		});

		group.addEventListener('focusout', function (event) {
			if (event.relatedTarget && !group.contains(event.relatedTarget)) close(group, false);
		});
	});

	document.addEventListener('click', function (event) {
		if (openGroup && !openGroup.contains(event.target)) close(openGroup, false);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && openGroup) close(openGroup, true);
	});

	window.addEventListener('resize', function () {
		if (!openGroup) return;
		cancelAnimationFrame(reflowFrame);
		reflowFrame = requestAnimationFrame(function () {
			if (openGroup) place(openGroup);
		});
	});
}

/* == 9 Boot: CF7 and click listeners right away (no missed events), the rest on DOM ready */
initFormSubmitHandling();
initFormButtons();
initOtherFieldToggle();
initTrackingParamPreserver();
initUtmFieldFallback();
initExclusiveDetails();

document.addEventListener('DOMContentLoaded', function () {
	initNestedLists();
	initCategoryMoreDropdown();
	initFormSubmitGuards();
	initPopup();
	initDemoPopup();
	initReveal();
	initFaqLists();
});
