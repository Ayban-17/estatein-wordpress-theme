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
