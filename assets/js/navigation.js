/**
 * Lightweight accessible mobile navigation.
 */
(function () {
	'use strict';

	var navigation = document.getElementById('site-navigation');

	if (!navigation) {
		return;
	}

	var toggle = navigation.querySelector('.main-navigation__toggle');
	var panel = document.getElementById('primary-navigation-panel');
	var links = navigation.querySelectorAll('a[href]');

	if (!toggle || !panel) {
		return;
	}

	function setMenuState(isOpen) {
		toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		navigation.classList.toggle('is-open', isOpen);
		document.body.classList.toggle('menu-open', isOpen);
	}

	function closeMenu() {
		setMenuState(false);
	}

	toggle.addEventListener('click', function () {
		var isOpen = toggle.getAttribute('aria-expanded') === 'true';
		setMenuState(!isOpen);
	});

	links.forEach(function (link) {
		link.addEventListener('click', closeMenu);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			closeMenu();
			toggle.focus();
		}
	});
}());
