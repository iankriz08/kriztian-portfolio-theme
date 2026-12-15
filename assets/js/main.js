/**
 * Homepage section-aware navigation state.
 */
(function () {
	'use strict';

	var navigation = document.getElementById('site-navigation');
	var toggle = document.querySelector('.theme-switch');
	if (toggle) {
		var root = document.documentElement;
		toggle.hidden = false;
		toggle.setAttribute('aria-pressed', String(root.dataset.theme === 'light'));
		toggle.addEventListener('click', function () {
			root.dataset.theme = root.dataset.theme === 'light' ? 'dark' : 'light';
			toggle.setAttribute('aria-pressed', String(root.dataset.theme === 'light'));
			try {
				localStorage.setItem('kb-theme', root.dataset.theme);
			} catch (error) {
				// The current page still works without persistent storage.
			}
		});
	}

	if (!navigation) {
		return;
	}

	var links = Array.prototype.slice.call(
		navigation.querySelectorAll('.main-navigation__link')
	);

	function getSectionId(link) {
		var explicitTarget = link.getAttribute('data-section-target');

		if (explicitTarget) {
			return explicitTarget;
		}

		if (link.hash) {
			return link.hash.slice(1);
		}

		return '';
	}

	var sectionLinks = links.map(function (link) {
		var sectionId = getSectionId(link);
		var section = sectionId ? document.getElementById(sectionId) : null;

		return section ? { link: link, section: section } : null;
	}).filter(Boolean);
	var updateQueued = false;

	if (!sectionLinks.length) {
		return;
	}

	function setActiveLink(activeLink) {
		links.forEach(function (link) {
			link.classList.toggle('is-active', link === activeLink);
			if (link === activeLink) {
				link.setAttribute('aria-current', 'location');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	}

	function getHeaderOffset() {
		var header = document.getElementById('masthead');

		return header ? header.getBoundingClientRect().height : 0;
	}

	function updateActiveLink() {
		var probe = getHeaderOffset() + (window.innerHeight * 0.32);
		var activeLink = null;
		var activeSectionTop = -Infinity;

		sectionLinks.forEach(function (item) {
			var sectionTop = item.section.getBoundingClientRect().top;

			if (sectionTop <= probe && sectionTop > activeSectionTop) {
				activeLink = item.link;
				activeSectionTop = sectionTop;
			}
		});

		setActiveLink(activeLink);
		updateQueued = false;
	}

	function queueActiveUpdate() {
		if (updateQueued) {
			return;
		}

		updateQueued = true;
		window.requestAnimationFrame(updateActiveLink);
	}

	sectionLinks.forEach(function (item) {
		item.link.addEventListener('click', function () {
			setActiveLink(item.link);
		});
	});

	window.addEventListener('scroll', queueActiveUpdate, { passive: true });
	window.addEventListener('resize', queueActiveUpdate);
	updateActiveLink();
}());
