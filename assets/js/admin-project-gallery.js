/**
 * Native portfolio project gallery meta box.
 */
(function () {
	'use strict';

	var gallery = document.querySelector('[data-project-gallery]');
	var frame = null;
	var draggedItem = null;
	var strings = window.kriztianProjectGallery || {};
	var maxImages = 20;

	if (!gallery || !window.wp || !window.wp.media) {
		return;
	}

	var input = gallery.querySelector('[data-project-gallery-input]');
	var list = gallery.querySelector('[data-project-gallery-list]');
	var addButton = gallery.querySelector('[data-project-gallery-add]');
	var clearButton = gallery.querySelector('[data-project-gallery-clear]');

	if (!input || !list || !addButton || !clearButton) {
		return;
	}

	function getIds() {
		return input.value ? input.value.split(',').filter(Boolean) : [];
	}

	function updateInput() {
		var ids = Array.prototype.slice.call(list.querySelectorAll('[data-attachment-id]')).map(function (item) {
			return item.getAttribute('data-attachment-id');
		});

		input.value = ids.join(',');
	}

	function createItem(attachment) {
		var id = String(attachment.id);
		var sizes = attachment.attributes.sizes || {};
		var thumbnail = sizes.thumbnail || {};
		var imageUrl = thumbnail.url || attachment.attributes.url;
		var item = document.createElement('li');
		var thumb = document.createElement('div');
		var image = document.createElement('img');
		var remove = document.createElement('button');

		item.className = 'kriztian-project-gallery__item';
		item.setAttribute('draggable', 'true');
		item.setAttribute('data-attachment-id', id);

		thumb.className = 'kriztian-project-gallery__thumb';
		image.src = imageUrl;
		image.alt = attachment.attributes.alt || strings.thumbnailAlt || '';
		thumb.appendChild(image);

		remove.type = 'button';
		remove.className = 'button-link-delete kriztian-project-gallery__remove';
		remove.setAttribute('data-project-gallery-remove', '');
		remove.textContent = strings.remove || 'Remove';

		item.appendChild(thumb);
		item.appendChild(remove);

		return item;
	}

	function appendAttachments(attachments) {
		var existingIds = getIds();
		var count = existingIds.length;

		attachments.forEach(function (attachment) {
			var id = String(attachment.id);

			if (existingIds.indexOf(id) !== -1 || count >= maxImages) {
				return;
			}

			list.appendChild(createItem(attachment));
			existingIds.push(id);
			count++;
		});

		if (attachments.length && count >= maxImages && window.alert) {
			window.alert(strings.limitMessage || 'Project galleries can include up to 20 images.');
		}

		updateInput();
	}

	function openMediaFrame() {
		if (!frame) {
			frame = window.wp.media({
				title: strings.title || 'Select Project Gallery Images',
				button: {
					text: strings.button || 'Use Selected Images'
				},
				library: {
					type: 'image'
				},
				multiple: true
			});

			frame.on('select', function () {
				var selection = frame.state().get('selection');
				appendAttachments(selection.toArray());
				selection.reset();
			});
		}

		frame.open();
	}

	addButton.addEventListener('click', openMediaFrame);

	clearButton.addEventListener('click', function () {
		list.innerHTML = '';
		updateInput();
	});

	list.addEventListener('click', function (event) {
		if (!event.target.closest('[data-project-gallery-remove]')) {
			return;
		}

		event.target.closest('[data-attachment-id]').remove();
		updateInput();
	});

	list.addEventListener('dragstart', function (event) {
		draggedItem = event.target.closest('[data-attachment-id]');

		if (!draggedItem) {
			return;
		}

		draggedItem.classList.add('is-dragging');
		event.dataTransfer.effectAllowed = 'move';
	});

	list.addEventListener('dragover', function (event) {
		var target = event.target.closest('[data-attachment-id]');

		if (!draggedItem) {
			return;
		}

		event.preventDefault();
		if (target && target !== draggedItem) {
			// Move into the hovered grid slot, including moves within a row.
			var forward = draggedItem.compareDocumentPosition(target) & Node.DOCUMENT_POSITION_FOLLOWING;
			list.insertBefore(draggedItem, forward ? target.nextSibling : target);
			updateInput();
		}
	});

	list.addEventListener('dragend', function () {
		if (draggedItem) {
			draggedItem.classList.remove('is-dragging');
		}

		draggedItem = null;
		updateInput();
	});
}());
