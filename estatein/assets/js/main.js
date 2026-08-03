/**
 * Estatein theme scripts.
 * Vanilla JS, no dependencies. Handles the mobile navigation drawer and
 * a small sticky-header shadow on scroll.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var toggle = document.querySelector('.nav-toggle');
		var nav = document.getElementById('primary-nav');
		var body = document.body;
		var backdrop;

		if (toggle && nav) {
			toggle.addEventListener('click', function () {
				var open = nav.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				body.classList.toggle('nav-open', open);

				if (open) {
					backdrop = document.createElement('div');
					backdrop.className = 'nav-backdrop';
					backdrop.addEventListener('click', closeNav);
					body.appendChild(backdrop);
				} else {
					removeBackdrop();
				}
			});

			// Close the drawer when a link is tapped.
			nav.addEventListener('click', function (e) {
				if (e.target.closest('a')) { closeNav(); }
			});

			// Close on Escape.
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && nav.classList.contains('is-open')) { closeNav(); }
			});
		}

		function closeNav() {
			nav.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
			body.classList.remove('nav-open');
			removeBackdrop();
		}

		function removeBackdrop() {
			if (backdrop && backdrop.parentNode) {
				backdrop.parentNode.removeChild(backdrop);
				backdrop = null;
			}
		}

		// Announcement bar stays dismissed for the session only.
		var topbar = document.querySelector('.topbar');
		var topbarClose = document.querySelector('.topbar__close');
		if (topbar && topbarClose) {
			if (sessionStorage.getItem('estateinTopbar') === 'dismissed') {
				topbar.classList.add('is-dismissed');
			}
			topbarClose.addEventListener('click', function () {
				topbar.classList.add('is-dismissed');
				try { sessionStorage.setItem('estateinTopbar', 'dismissed'); } catch (e) {}
			});
		}

		// Office location filter tabs.
		document.querySelectorAll('.ftabs').forEach(function (tabs) {
			var container = document.querySelector(tabs.dataset.target || '');
			if (!container) { return; }

			tabs.addEventListener('click', function (e) {
				var tab = e.target.closest('.ftabs__tab');
				if (!tab) { return; }

				tabs.querySelectorAll('.ftabs__tab').forEach(function (t) {
					var active = t === tab;
					t.classList.toggle('is-active', active);
					t.setAttribute('aria-selected', active ? 'true' : 'false');
				});

				var filter = tab.dataset.filter;
				container.querySelectorAll('[data-group]').forEach(function (item) {
					var show = filter === 'all' || item.dataset.group === filter;
					item.hidden = !show;
				});
			});
		});

		// Card carousels. The track scrolls natively (touch/trackpad already
		// work); the arrows page by one viewport and the counter follows.
		document.querySelectorAll('[data-carousel]').forEach(function (nav) {
			var track = document.querySelector(nav.dataset.carousel);
			if (!track) { return; }

			var prev = nav.querySelector('[data-carousel-prev]');
			var next = nav.querySelector('[data-carousel-next]');
			var current = nav.querySelector('[data-carousel-current]');
			var total = nav.querySelector('[data-carousel-total]');

			var pad = function (n) { return n < 10 ? '0' + n : String(n); };

			// Page count comes from the item count, not scrollWidth — the gaps
			// between cards would otherwise round up to a phantom extra page.
			var metrics = function () {
				var kids = track.children;
				if (!kids.length) { return { items: 0, perView: 1, step: track.clientWidth }; }
				var itemWidth = kids[0].getBoundingClientRect().width;
				var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
				var perView = Math.max(1, Math.round((track.clientWidth + gap) / (itemWidth + gap)));
				return { items: kids.length, perView: perView, step: perView * (itemWidth + gap) };
			};

			var pages = function () {
				var m = metrics();
				return Math.max(1, Math.ceil(m.items / m.perView));
			};
			var page = function () {
				var m = metrics();
				return Math.min(pages(), Math.round(track.scrollLeft / m.step) + 1);
			};

			var sync = function () {
				var p = pages();
				if (current) { current.textContent = pad(page()); }
				if (total) { total.textContent = pad(p); }
				// Tolerance absorbs sub-pixel rounding at either end.
				var edge = 8;
				if (prev) { prev.disabled = track.scrollLeft <= edge; }
				if (next) { next.disabled = track.scrollLeft >= track.scrollWidth - track.clientWidth - edge; }
				nav.hidden = p < 2;
			};

			var step = function (dir) {
				track.scrollBy({ left: dir * metrics().step, behavior: 'smooth' });
			};

			if (prev) { prev.addEventListener('click', function () { step(-1); }); }
			if (next) { next.addEventListener('click', function () { step(1); }); }

			var raf;
			track.addEventListener('scroll', function () {
				cancelAnimationFrame(raf);
				raf = requestAnimationFrame(sync);
			}, { passive: true });

			window.addEventListener('resize', sync);
			sync();
		});

		// Property gallery: thumbnails, arrows and dots drive the main images.
		document.querySelectorAll('.gallery').forEach(function (gallery) {
			var thumbs = [].slice.call(gallery.querySelectorAll('.gallery__thumb'));
			var mains = [].slice.call(gallery.querySelectorAll('.gallery__main'));
			var dots = [].slice.call(gallery.querySelectorAll('.gallery__dot'));
			var prev = gallery.querySelector('.carousel-nav__btn--prev');
			var next = gallery.querySelector('.carousel-nav__btn--next');

			var sources = thumbs.map(function (t) {
				var img = t.querySelector('img');
				return img ? img.getAttribute('src') : '';
			}).filter(Boolean);

			if (sources.length < 2 || !mains.length) { return; }

			var index = 0;

			var render = function () {
				mains.forEach(function (main, offset) {
					if (getComputedStyle(main).display === 'none') { return; }
					var img = main.querySelector('img');
					if (img) { img.src = sources[(index + offset) % sources.length]; }
				});
				thumbs.forEach(function (t, i) { t.classList.toggle('is-active', i === index); });
				dots.forEach(function (d, i) { d.classList.toggle('is-active', i === index); });
			};

			var go = function (i) {
				index = (i + sources.length) % sources.length;
				render();
			};

			thumbs.forEach(function (t, i) {
				t.addEventListener('click', function () { go(i); });
			});
			dots.forEach(function (d, i) {
				d.addEventListener('click', function () { go(i); });
			});
			if (prev) { prev.addEventListener('click', function () { go(index - 1); }); }
			if (next) { next.addEventListener('click', function () { go(index + 1); }); }

			render();
		});

		// Sticky header subtle elevation once scrolled.
		var header = document.getElementById('site-header');
		if (header) {
			var onScroll = function () {
				header.style.boxShadow = window.scrollY > 8 ? '0 8px 30px rgba(0,0,0,.4)' : 'none';
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		}
	});
})();
