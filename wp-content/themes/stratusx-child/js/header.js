/**
 * Site header (template-parts/site-header.php, css/header.css). No dependencies.
 *
 * - Menus: hover on desktop, tap on phones, keyboard support (Arrow Down opens, Up/Down move, Escape closes).
 * - Phones (980px and below): the menu button opens one scrolling sheet over a dim layer; tap the layer to close.
 * - Tour card: plays the home page video in a pop-up (without JS the link opens the video file).
 * - The link to the page being viewed turns blue.
 * - The header height is published as --hr-header-h for sticky offsets elsewhere.
 * - js/script.js dispatches "hr:nav-close" before it opens the demo popup.
 */
(function () {
	'use strict';

	var nav = document.getElementById('hr-header');
	if (!nav) {
		return;
	}
	var root = document.documentElement;

	// Header height for sticky offsets elsewhere (alternatives, case studies, blog TOC, home page)
	var publishHeight = function () {
		var height = Math.round(nav.getBoundingClientRect().height);
		if (height > 0) {
			root.style.setProperty('--hr-header-h', height + 'px');
		}
	};
	publishHeight();
	window.addEventListener('resize', publishHeight);
	window.addEventListener('load', publishHeight);

	// Skip link: the page wrapper from base.php has no id, so give it one
	var skip = document.querySelector('.hr-skip-link');
	if (skip) {
		var target = document.querySelector('.content') || document.querySelector('main');
		if (target) {
			if (!target.id) {
				target.id = 'hr-content';
			}
			skip.setAttribute('href', '#' + target.id);
		}
	}

	var isPhone = function () { return window.matchMedia('(max-width:980px)').matches; };
	var items = [].slice.call(nav.querySelectorAll('li')).filter(function (li) {
		var first = li.firstElementChild;
		return first && first.matches('button.hrn-tl');
	});
	function setOpen(li, o) {
		li.classList.toggle('hrn-open', o);
		li.firstElementChild.setAttribute('aria-expanded', String(o));
	}
	function closeAll(except) {
		items.forEach(function (x) { if (x !== except) { setOpen(x, false); } });
	}
	items.forEach(function (li) {
		var btn = li.firstElementChild, t;
		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			var o = !li.classList.contains('hrn-open');
			closeAll(li);
			setOpen(li, o);
		});
		li.addEventListener('mouseenter', function () {
			if (isPhone()) { return; }
			clearTimeout(t);
			var any = items.some(function (x) { return x.classList.contains('hrn-open'); });
			t = setTimeout(function () { closeAll(li); setOpen(li, true); }, any ? 0 : 80);
		});
		li.addEventListener('mouseleave', function () {
			if (isPhone()) { return; }
			clearTimeout(t);
			t = setTimeout(function () { setOpen(li, false); }, 170);
		});
		btn.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowDown') {
				e.preventDefault();
				closeAll(li);
				setOpen(li, true);
				var f = li.querySelector('.hrn-pnl a, .hrn-lpnl a');
				if (f) { f.focus(); }
			}
		});
		li.addEventListener('keydown', function (e) {
			var links = [].slice.call(li.querySelectorAll('.hrn-pnl a, .hrn-lpnl a')), i = links.indexOf(document.activeElement);
			if (e.key === 'Escape') {
				setOpen(li, false);
				btn.focus();
			} else if (i > -1 && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
				e.preventDefault();
				links[(i + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length].focus();
			}
		});
	});

	var burger = nav.querySelector('.hrn-burger');
	var modal = nav.querySelector('.hr-video'), vid = modal ? modal.querySelector('video') : null;
	function setMenu(o) {
		if (!burger) { return; }
		nav.classList.toggle('hrn-open', o);
		burger.setAttribute('aria-expanded', String(o));
		burger.setAttribute('aria-label', o ? 'Close menu' : 'Open menu');
		root.classList.toggle('hr-lock', o && isPhone());
		if (!o) { closeAll(); }
	}
	if (burger) {
		burger.addEventListener('click', function () { setMenu(!nav.classList.contains('hrn-open')); });
	}
	var scrim = nav.querySelector('.hr-scrim');
	if (scrim) { scrim.addEventListener('click', function () { setMenu(false); }); }
	window.addEventListener('resize', function () { if (!isPhone() && nav.classList.contains('hrn-open')) { setMenu(false); } });
	document.addEventListener('click', function (e) { if (!nav.contains(e.target)) { closeAll(); } });
	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (modal && !modal.hidden) { return; }
		if (nav.classList.contains('hrn-open')) { setMenu(false); burger.focus(); } else { closeAll(); }
	});
	// js/script.js: close the menu before the demo popup opens
	document.addEventListener('hr:nav-close', function () {
		if (nav.classList.contains('hrn-open')) { setMenu(false); } else { closeAll(); }
	});

	// Tour card: play the home page video in a pop-up
	function closeVideo() {
		if (!modal || modal.hidden) { return; }
		vid.pause();
		vid.removeAttribute('src');
		vid.load();
		modal.hidden = true;
		root.classList.toggle('hr-lock', nav.classList.contains('hrn-open') && isPhone());
	}
	[].slice.call(nav.querySelectorAll('.hrn-js-video')).forEach(function (a) {
		a.addEventListener('click', function (e) {
			if (!modal) { return; }
			e.preventDefault();
			closeAll();
			vid.src = a.getAttribute('data-video');
			modal.hidden = false;
			root.classList.add('hr-lock');
			var pr = vid.play();
			if (pr && pr.catch) { pr.catch(function () {}); }
			modal.querySelector('.hr-video-x').focus();
		});
	});
	if (modal) {
		modal.querySelector('.hr-video-x').addEventListener('click', closeVideo);
		modal.addEventListener('click', function (e) { if (e.target === modal) { closeVideo(); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeVideo(); } });
	}

	// Mark the current page: the link whose address matches this page turns blue
	var here = location.pathname.replace(/\/?$/, '/');
	[].slice.call(nav.querySelectorAll('.hrn-pnl a.hrn-lk')).forEach(function (a) {
		try {
			if (new URL(a.href).pathname === here) { a.setAttribute('aria-current', 'page'); }
		} catch (err) {}
	});
})();
