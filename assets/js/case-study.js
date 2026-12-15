/**
 * Lightweight accessible case study gallery carousel lightbox.
 */
(function () {
	'use strict';

	var triggers = Array.prototype.slice.call(document.querySelectorAll('[data-case-study-lightbox]'));
	var dialog = document.querySelector('[data-case-study-lightbox-dialog]');
	var image = dialog ? dialog.querySelector('[data-case-study-lightbox-image]') : null;
	var closeButton = dialog ? dialog.querySelector('[data-case-study-lightbox-close]') : null;
	var previousButton = dialog ? dialog.querySelector('[data-case-study-lightbox-prev]') : null;
	var nextButton = dialog ? dialog.querySelector('[data-case-study-lightbox-next]') : null;
	var counter = dialog ? dialog.querySelector('[data-case-study-lightbox-counter]') : null;
	var label = dialog ? dialog.querySelector('[data-case-study-lightbox-label]') : null;
	var caption = dialog ? dialog.querySelector('[data-case-study-lightbox-caption]') : null;
	var activeTrigger = null;
	var activeIndex = 0;
	var touchStartX = 0;

	if (!triggers.length || !dialog || !image || !closeButton || !previousButton || !nextButton || !counter) {
		return;
	}

	function getTriggerData(trigger) {
		var triggerImage = trigger.querySelector('img');

		return {
			src: trigger.getAttribute('href'),
			alt: triggerImage ? triggerImage.getAttribute('alt') || '' : '',
			label: trigger.getAttribute('data-case-study-lightbox-label') || '',
			caption: trigger.getAttribute('data-case-study-lightbox-caption') || ''
		};
	}

	function setText(element, text) {
		if (!element) {
			return;
		}

		element.textContent = text;
		element.hidden = !text;
	}

	function preloadAdjacent() {
		var previousIndex = (activeIndex - 1 + triggers.length) % triggers.length;
		var nextIndex = (activeIndex + 1) % triggers.length;

		[previousIndex, nextIndex].forEach(function (index) {
			var preloadImage = new window.Image();
			preloadImage.src = triggers[index].getAttribute('href');
		});
	}

	function updateLightbox() {
		var data = getTriggerData(triggers[activeIndex]);

		image.setAttribute('src', data.src);
		image.setAttribute('alt', data.alt);
		counter.textContent = String(activeIndex + 1) + ' / ' + String(triggers.length);
		setText(label, data.label);
		setText(caption, data.caption);
		preloadAdjacent();
	}

	function openLightbox(index) {
		activeIndex = index;
		activeTrigger = triggers[activeIndex];
		updateLightbox();
		dialog.hidden = false;
		dialog.setAttribute('aria-hidden', 'false');
		document.body.classList.add('case-study-lightbox-open');
		closeButton.focus();
	}

	function closeLightbox() {
		dialog.hidden = true;
		dialog.setAttribute('aria-hidden', 'true');
		image.setAttribute('src', '');
		image.setAttribute('alt', '');
		document.body.classList.remove('case-study-lightbox-open');

		if (activeTrigger) {
			activeTrigger.focus();
			activeTrigger = null;
		}
	}

	function showPrevious() {
		activeIndex = (activeIndex - 1 + triggers.length) % triggers.length;
		updateLightbox();
	}

	function showNext() {
		activeIndex = (activeIndex + 1) % triggers.length;
		updateLightbox();
	}

	function getFocusableElements() {
		return Array.prototype.slice.call(dialog.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'));
	}

	function trapFocus(event) {
		var focusable = getFocusableElements();
		var first = focusable[0];
		var last = focusable[focusable.length - 1];

		if (!focusable.length || event.key !== 'Tab') {
			return;
		}

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	}

	triggers.forEach(function (trigger, index) {
		trigger.addEventListener('click', function (event) {
			event.preventDefault();
			openLightbox(index);
		});
	});

	closeButton.addEventListener('click', closeLightbox);
	previousButton.addEventListener('click', showPrevious);
	nextButton.addEventListener('click', showNext);

	dialog.addEventListener('click', function (event) {
		if (event.target === dialog) {
			closeLightbox();
		}
	});

	dialog.addEventListener('touchstart', function (event) {
		if (!event.changedTouches.length) {
			return;
		}

		touchStartX = event.changedTouches[0].screenX;
	}, { passive: true });

	dialog.addEventListener('touchend', function (event) {
		var touchEndX;
		var swipeDistance;

		if (!event.changedTouches.length) {
			return;
		}

		touchEndX = event.changedTouches[0].screenX;
		swipeDistance = touchEndX - touchStartX;

		if (Math.abs(swipeDistance) < 50) {
			return;
		}

		if (swipeDistance > 0) {
			showPrevious();
		} else {
			showNext();
		}
	}, { passive: true });

	document.addEventListener('keydown', function (event) {
		if (dialog.hidden) {
			return;
		}

		if (event.key === 'Escape') {
			closeLightbox();
		}

		if (event.key === 'ArrowLeft') {
			showPrevious();
		}

		if (event.key === 'ArrowRight') {
			showNext();
		}

		trapFocus(event);
	});
}());
