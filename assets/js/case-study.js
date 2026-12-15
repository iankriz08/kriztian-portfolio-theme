(() => {
	const picker = document.querySelector('.device-picker');
	if (picker) {
		const buttons = [...picker.querySelectorAll('button')];
		function select(button) {
			for (const item of buttons) {
				item.setAttribute('aria-pressed', String(item === button));
				document.getElementById(item.getAttribute('aria-controls')).hidden = item !== button;
			}
		}
		buttons.forEach(button => button.addEventListener('click', () => select(button)));
		select(buttons[0]);
		picker.hidden = false;
	}

	const dialog = document.querySelector('.art-viewer');
	if (!dialog?.showModal) return;
	const stage = dialog.querySelector('.art-stage');
	const image = stage.querySelector('img');
	let links, index, trigger, start;
	let scale = 1, x = 0, y = 0;

	function transform() {
		const dx = Math.max(0, (image.offsetWidth * scale - stage.clientWidth) / 2);
		const dy = Math.max(0, (image.offsetHeight * scale - stage.clientHeight) / 2);
		x = Math.min(dx, Math.max(-dx, x));
		y = Math.min(dy, Math.max(-dy, y));
		image.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + scale + ')';
		stage.style.cursor = scale > 1 ? 'grab' : 'zoom-in';
	}
	function show(i) {
		index = (i + links.length) % links.length;
		image.src = links[index].href;
		image.alt = links[index].querySelector('img').alt;
		dialog.querySelector('.art-caption').textContent = links[index].closest('figure').querySelector('figcaption')?.textContent || image.alt;
		dialog.querySelector('output').textContent = (index + 1) + ' / ' + links.length;
		scale = 1;
		x = y = 0;
		transform();
	}
	document.querySelectorAll('.showcase a').forEach(link => {
		link.addEventListener('click', event => {
			if (event.ctrlKey || event.metaKey || event.shiftKey) return;
			event.preventDefault();
			trigger = link;
			links = [...document.querySelectorAll('.showcase a')];
			dialog.showModal();
			show(links.indexOf(link));
		});
	});
	dialog.addEventListener('close', () => {
		start = null;
		trigger.focus({preventScroll: true});
	});
	function act(action) {
		if (action === 'close') return dialog.close();
		if (action === 'prev' || action === 'next') return show(index + (action === 'next' ? 1 : -1));
		if (action === 'fit') scale = 1;
		if (action === 'in') scale = Math.min(32, scale * 2);
		if (action === 'out') scale = Math.max(1, scale / 2);
		transform();
	}
	dialog.querySelectorAll('button').forEach(button => {
		button.addEventListener('click', () => act(button.dataset.action));
	});
	dialog.addEventListener('keydown', e => {
		const key = e.key;
		if (scale > 1 && key.startsWith('Arrow') && !e.shiftKey) {
			e.preventDefault();
			x += key === 'ArrowLeft' ? 80 : key === 'ArrowRight' ? -80 : 0;
			y += key === 'ArrowUp' ? 80 : key === 'ArrowDown' ? -80 : 0;
			transform();
			return;
		}
		const action = {ArrowLeft:'prev', ArrowRight:'next', '+':'in', '=':'in', '-':'out', '0':'fit'}[key];
		if (action && !e.ctrlKey && !e.metaKey) act(action);
	});
	stage.addEventListener('pointerdown', e => {
		if (!e.isPrimary) return;
		stage.setPointerCapture(e.pointerId);
		start = {x, y, left:e.clientX, top:e.clientY};
	});
	stage.addEventListener('pointermove', e => {
		if (!start || !e.isPrimary || scale === 1) return;
		x = start.x + e.clientX - start.left;
		y = start.y + e.clientY - start.top;
		transform();
	});
	stage.addEventListener('pointerup', e => {
		if (!start || !e.isPrimary) return;
		const dx = e.clientX - start.left, dy = e.clientY - start.top;
		if (scale === 1 && Math.abs(dx) > Math.max(45, Math.abs(dy))) act(dx < 0 ? 'next' : 'prev');
		else if (Math.hypot(dx,dy) < 6) act(scale === 1 ? 'in' : 'fit');
		start = null;
	});
	stage.addEventListener('pointercancel', () => { start = null; });
	image.addEventListener('load', transform);
	window.addEventListener('resize', () => { if (dialog.open) transform(); });
})();
