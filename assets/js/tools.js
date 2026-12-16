(() => {
	const rail = document.querySelector('.tools__rail');
	if (!rail) return;

	const tip = rail.querySelector('.tools__tip');
	let current;

	function hide() {
		current?.classList.remove('is-current');
		current = null;
		tip.hidden = true;
	}

	function show(button) {
		if (!button) return;
		hide();
		current = button;
		button.classList.add('is-current');
		tip.textContent = button.getAttribute('aria-label');
		tip.hidden = false;
		const center = button.offsetLeft + (button.offsetWidth - tip.offsetWidth) / 2;
		tip.style.left = Math.max(0, Math.min(center, rail.clientWidth - tip.offsetWidth)) + 'px';
		tip.style.top = button.offsetTop + button.offsetHeight + 4 + 'px';
	}

	for (const button of rail.querySelectorAll('button')) {
		button.addEventListener('pointerenter', event => {
			if (event.pointerType === 'mouse') show(button);
		});
		button.addEventListener('pointerleave', event => {
			if (event.pointerType === 'mouse') hide();
		});
		button.addEventListener('focus', () => show(button));
		button.addEventListener('blur', hide);
		button.addEventListener('click', () => show(button));
	}

	document.addEventListener('pointerdown', event => {
		if (current && !current.contains(event.target)) hide();
	});
	document.addEventListener('keydown', event => {
		if (event.key === 'Escape') hide();
	});
	new ResizeObserver(() => show(current)).observe(rail);
})();
