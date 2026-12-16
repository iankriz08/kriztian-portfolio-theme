(() => {
	const rail = document.querySelector('.tools__rail');
	if (!rail) return;

	const viewport = rail.querySelector('.tools__window');
	const list = rail.querySelector('.tools__list');
	const tip = rail.querySelector('.tools__tip');
	const motion = rail.querySelector('.tools__motion');
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');

	// Repeat only the images. Keep one accessible list and defer copies until nearby.
	function makeCopy() {
		const copy = document.createElement('ul');
		copy.className = list.className;
		copy.setAttribute('aria-hidden', 'true');
		for (const button of list.querySelectorAll('button')) {
			const item = document.createElement('li');
			const mark = document.createElement('span');
			mark.className = 'tools__copy';
			mark.dataset.name = button.getAttribute('aria-label');
			mark.append(button.querySelector('img').cloneNode());
			item.append(mark);
			copy.append(item);
		}
		return copy;
	}

	let copy;
	let current;
	let visible = false;
	let paused = false;
	let hovering = false;
	let touching = false;
	let settling;
	let animations = [];

	function playback() {
		const play = visible && !paused && !hovering && !touching && !current;
		for (const animation of animations) {
			if (play) animation.play();
			else animation.pause();
		}
	}

	// Move both equal-width lists by exactly one list length, including the gap.
	// Convert transforms to native scrolling before keyboard and touch interaction.
	function stop() {
		if (!animations.length) return;
		const offset = viewport.getBoundingClientRect().left - list.getBoundingClientRect().left;
		animations.forEach(animation => animation.cancel());
		animations = [];
		viewport.scrollLeft = offset % list.getBoundingClientRect().width;
	}

	function start() {
		if (reduced.matches || animations.length || current || touching || !visible || paused || hovering) return;
		const width = list.getBoundingClientRect().width;
		const time = (viewport.scrollLeft % width) * 40;
		viewport.scrollLeft = 0;
		animations = [list, copy].map(row => {
			const animation = row.animate(
				[{ transform: 'translateX(0)' }, { transform: 'translateX(-100%)' }],
				{ duration: width * 40, iterations: Infinity }
			);
			animation.currentTime = time;
			return animation;
		});
	}

	function reset() {
		stop();
		if (reduced.matches) copy?.remove();
		else if (visible && !copy?.isConnected) {
			copy ??= makeCopy();
			viewport.append(copy);
		}
		motion.hidden = reduced.matches;
		start();
	}

	function hide() {
		current?.classList.remove('is-current');
		current = null;
		tip.hidden = true;
		start();
		playback();
	}

	function show(mark) {
		current?.classList.remove('is-current');
		current = mark;
		playback();
		mark.classList.add('is-current');
		const bounds = viewport.getBoundingClientRect();
		const box = mark.getBoundingClientRect();
		const shift = Math.min(0, box.left - bounds.left - 6) || Math.max(0, box.right - bounds.right + 6);
		if (shift) viewport.scrollLeft += shift;
		tip.textContent = mark.dataset.name || mark.getAttribute('aria-label');
		tip.hidden = false;
		const center = mark.getBoundingClientRect().left - bounds.left + box.width / 2;
		tip.style.left = Math.max(0, Math.min(center - tip.offsetWidth / 2, rail.clientWidth - tip.offsetWidth)) + 'px';
	}

	viewport.addEventListener('pointerenter', event => {
		if (event.pointerType === 'touch') return;
		hovering = true;
		stop();
	});
	viewport.addEventListener('pointerover', event => {
		const mark = event.target.closest('button, .tools__copy');
		if (event.pointerType === 'mouse' && mark && mark !== current) {
			hovering = true;
			stop();
			show(mark);
		}
	});
	viewport.addEventListener('pointerout', event => {
		if (event.pointerType === 'mouse' && current && !current.contains(event.relatedTarget)) hide();
	});
	viewport.addEventListener('pointerleave', event => {
		if (event.pointerType === 'touch') return;
		hovering = false;
		hide();
	});
	viewport.addEventListener('focusin', event => {
		stop();
		show(event.target);
	});
	viewport.addEventListener('focusout', hide);
	viewport.addEventListener('click', event => {
		const mark = event.target.closest('button, .tools__copy');
		if (mark) show(mark);
	});
	document.addEventListener('pointerdown', event => {
		if (current && !viewport.contains(event.target)) hide();
	});
	document.addEventListener('keydown', event => {
		if (event.key === 'Escape' && current) hide();
	});

	function settle() {
		clearTimeout(settling);
		settling = setTimeout(() => {
			touching = false;
			start();
		}, 900);
	}
	viewport.addEventListener('touchstart', () => {
		touching = true;
		clearTimeout(settling);
		stop();
		hide();
	}, { passive: true });
	viewport.addEventListener('touchend', settle);
	viewport.addEventListener('touchcancel', settle);
	viewport.addEventListener('scroll', () => {
		if (touching) settle();
	}, { passive: true });

	motion.addEventListener('click', () => {
		paused = !paused;
		motion.classList.toggle('is-paused', paused);
		motion.title = paused ? 'Resume scrolling' : 'Pause scrolling';
		motion.setAttribute('aria-label', motion.title);
		if (paused) stop();
		else start();
	});
	motion.title = motion.getAttribute('aria-label');
	reduced.addEventListener('change', reset);
	new ResizeObserver(() => {
		reset();
		if (current) show(current);
	}).observe(list);
	new IntersectionObserver(([entry]) => {
		visible = entry.isIntersecting;
		if (visible && !copy?.isConnected) reset();
		playback();
	}).observe(viewport);
	reset();
})();
