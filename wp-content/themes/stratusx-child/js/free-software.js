/* Free software pages (temp-free-pathology-landing.php, temp-free-pharmacy-landing.php): testimonial slider.
 * Native scroll-snap track; this adds dots and autoplay (pauses on hover, focus or touch,
 * and when the visitor prefers reduced motion). */
(function () {
	document.querySelectorAll('[data-fpl-slider]').forEach(function (slider) {
		var track = slider.querySelector('.fpl-slider-track');
		var dotsBox = slider.querySelector('.fpl-slider-dots');
		var cards = track ? track.children : [];
		if (!track || !dotsBox || cards.length < 2) return;

		var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var timer = null;
		var paused = false;

		function perView() {
			var w = cards[0].getBoundingClientRect().width;
			return w ? Math.max(1, Math.round(track.clientWidth / w)) : 1;
		}
		function pageCount() {
			return Math.max(1, Math.ceil(cards.length / perView()));
		}
		function currentPage() {
			var step = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : track.clientWidth;
			return Math.round(track.scrollLeft / (step * perView()));
		}
		function goTo(page) {
			var count = pageCount();
			page = ((page % count) + count) % count;
			var card = cards[Math.min(page * perView(), cards.length - 1)];
			track.scrollTo({ left: card.offsetLeft - cards[0].offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
		}
		function buildDots() {
			dotsBox.innerHTML = '';
			for (var i = 0; i < pageCount(); i++) {
				var dot = document.createElement('button');
				dot.type = 'button';
				dot.setAttribute('aria-label', 'Show reviews ' + (i + 1));
				dot.addEventListener('click', goTo.bind(null, i));
				dotsBox.appendChild(dot);
			}
			markDot();
		}
		function markDot() {
			var page = Math.min(currentPage(), pageCount() - 1);
			Array.prototype.forEach.call(dotsBox.children, function (dot, i) {
				dot.setAttribute('aria-current', i === page ? 'true' : 'false');
			});
		}
		function start() {
			if (reduceMotion || timer) return;
			timer = setInterval(function () {
				if (!paused && !document.hidden) goTo(currentPage() + 1);
			}, 5000);
		}

		var scrollWait;
		track.addEventListener('scroll', function () {
			clearTimeout(scrollWait);
			scrollWait = setTimeout(markDot, 80);
		}, { passive: true });
		['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) {
			slider.addEventListener(ev, function () { paused = true; }, { passive: true });
		});
		['mouseleave', 'focusout'].forEach(function (ev) {
			slider.addEventListener(ev, function () { paused = false; });
		});
		var resizeWait;
		window.addEventListener('resize', function () {
			clearTimeout(resizeWait);
			resizeWait = setTimeout(buildDots, 150);
		});

		buildDots();
		start();
	});
})();
