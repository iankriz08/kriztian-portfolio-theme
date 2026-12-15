/**
 * Native modular case study sections meta box.
 */
(function () {
	'use strict';

	var root = document.querySelector('[data-case-study-sections]');
	var frame = null;
	var draggedSection = null;
	var draggedItem = null;
	var strings = window.kriztianCaseStudySections || {};

	if (!root || !window.wp || !window.wp.media) {
		return;
	}

	var input = root.querySelector('[data-case-study-sections-input]');
	var list = root.querySelector('[data-case-study-sections-list]');
	var addSectionButton = root.querySelector('[data-case-study-add-section]');
	var layouts = strings.layouts || {};

	if (!input || !list || !addSectionButton) {
		return;
	}

	function getLayoutOptions(selectedLayout) {
		return Object.keys(layouts).map(function (value) {
			var selected = value === selectedLayout ? ' selected' : '';

			return '<option value="' + value + '"' + selected + '>' + layouts[value] + '</option>';
		}).join('');
	}

	function escapeAttribute(value) {
		return String(value || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
	}

	function escapeText(value) {
		return String(value || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
	}

	function getSectionCount() {
		return list.querySelectorAll('[data-case-study-section]').length;
	}

	function createSection(data) {
		var section = document.createElement('div');
		var title = data && data.title ? data.title : '';
		var description = data && data.description ? data.description : '';
		var layout = data && data.layout ? data.layout : 'featured_visual';
		var items = data && Array.isArray(data.items) ? data.items : [];
		var fallbackTitle = (strings.section || 'Section') + ' ' + (getSectionCount() + 1);

		section.className = 'kriztian-case-section';
		section.setAttribute('data-case-study-section', '');
		section.setAttribute('draggable', 'true');
		section.innerHTML =
			'<div class="kriztian-case-section__header">' +
				'<span class="kriztian-case-section__handle" aria-hidden="true">Drag</span>' +
				'<button type="button" class="button-link kriztian-case-section__toggle" data-case-study-toggle>' +
					'<span data-case-study-section-summary>' + escapeText(title || fallbackTitle) + '</span>' +
				'</button>' +
				'<div class="kriztian-case-section__header-actions">' +
					'<button type="button" class="button" data-case-study-duplicate-section>Duplicate</button>' +
					'<button type="button" class="button-link-delete" data-case-study-remove-section>Remove Section</button>' +
				'</div>' +
			'</div>' +
			'<div class="kriztian-case-section__body">' +
				'<label><span>Section Title</span><input type="text" value="' + escapeAttribute(title) + '" data-case-study-title></label>' +
				'<label><span>Short Description</span><textarea rows="3" data-case-study-description>' + escapeText(description) + '</textarea></label>' +
				'<label><span>Layout</span><select data-case-study-layout>' + getLayoutOptions(layout) + '</select></label>' +
				'<div class="kriztian-case-section__media">' +
					'<div class="kriztian-case-section__media-actions"><button type="button" class="button" data-case-study-add-images>Add Images</button></div>' +
					'<ul class="kriztian-case-section__items" data-case-study-items></ul>' +
				'</div>' +
			'</div>';

		items.forEach(function (item) {
			appendItem(section.querySelector('[data-case-study-items]'), item);
		});

		return section;
	}

	function createItem(attachment, label, caption) {
		var id = attachment.id || attachment.attachment_id;
		var sizes = attachment.attributes && attachment.attributes.sizes ? attachment.attributes.sizes : {};
		var thumbnail = sizes.thumbnail || {};
		var imageUrl = thumbnail.url || attachment.url || (attachment.attributes ? attachment.attributes.url : '');
		var imageAlt = attachment.alt || (attachment.attributes ? attachment.attributes.alt : '') || strings.thumbnailAlt || '';
		var item = document.createElement('li');

		item.className = 'kriztian-case-item';
		item.setAttribute('draggable', 'true');
		item.setAttribute('data-attachment-id', id);
		item.innerHTML =
			'<span class="kriztian-case-item__handle" aria-hidden="true">Drag</span>' +
			'<div class="kriztian-case-item__thumb"><img src="' + escapeAttribute(imageUrl) + '" alt="' + escapeAttribute(imageAlt) + '"></div>' +
			'<div class="kriztian-case-item__fields">' +
				'<label><span>Label</span><input type="text" value="' + escapeAttribute(label || '') + '" data-case-study-item-label></label>' +
				'<label><span>Caption</span><textarea rows="2" data-case-study-item-caption>' + escapeText(caption || '') + '</textarea></label>' +
				'<button type="button" class="button-link-delete" data-case-study-remove-image>' + (strings.removeImage || 'Remove Image') + '</button>' +
			'</div>';

		return item;
	}

	function appendItem(itemList, itemData) {
		var item = createItem({
			attachment_id: itemData.attachment_id,
			url: itemData.url || ''
		}, itemData.label, itemData.caption);

		if (!itemData.url) {
			var thumb = item.querySelector('.kriztian-case-item__thumb');
			thumb.innerHTML = '<span class="kriztian-case-item__placeholder">ID ' + itemData.attachment_id + '</span>';
		}

		itemList.appendChild(item);
	}

	function serialize() {
		var sections = Array.prototype.slice.call(list.querySelectorAll('[data-case-study-section]')).map(function (section) {
			return {
				title: section.querySelector('[data-case-study-title]').value,
				description: section.querySelector('[data-case-study-description]').value,
				layout: section.querySelector('[data-case-study-layout]').value,
				items: Array.prototype.slice.call(section.querySelectorAll('[data-attachment-id]')).map(function (item) {
					return {
						attachment_id: parseInt(item.getAttribute('data-attachment-id'), 10),
						label: item.querySelector('[data-case-study-item-label]').value,
						caption: item.querySelector('[data-case-study-item-caption]').value
					};
				})
			};
		});

		input.value = JSON.stringify(sections);
	}

	function updateSummary(section) {
		var title = section.querySelector('[data-case-study-title]').value;
		var summary = section.querySelector('[data-case-study-section-summary]');

		summary.textContent = title || (strings.section || 'Section');
	}

	function openMediaFrame(section) {
		var itemList = section.querySelector('[data-case-study-items]');

		frame = window.wp.media({
			title: strings.title || 'Select Case Study Images',
			button: {
				text: strings.button || 'Use Selected Images'
			},
			library: {
				type: 'image'
			},
			multiple: true
		});

		frame.on('select', function () {
			frame.state().get('selection').toArray().forEach(function (attachment) {
				itemList.appendChild(createItem(attachment));
			});

			serialize();
		});

		frame.open();
	}

	function getDragAfterElement(container, selector, y) {
		var items = Array.prototype.slice.call(container.querySelectorAll(selector + ':not(.is-dragging)'));

		return items.reduce(function (closest, child) {
			var box = child.getBoundingClientRect();
			var offset = y - box.top - (box.height / 2);

			if (offset < 0 && offset > closest.offset) {
				return { offset: offset, element: child };
			}

			return closest;
		}, { offset: Number.NEGATIVE_INFINITY, element: null }).element;
	}

	addSectionButton.addEventListener('click', function () {
		list.appendChild(createSection());
		serialize();
	});

	root.addEventListener('input', function (event) {
		var section = event.target.closest('[data-case-study-section]');

		if (section && event.target.matches('[data-case-study-title]')) {
			updateSummary(section);
		}

		serialize();
	});

	root.addEventListener('change', serialize);

	root.addEventListener('click', function (event) {
		var section = event.target.closest('[data-case-study-section]');

		if (event.target.closest('[data-case-study-toggle]') && section) {
			section.classList.toggle('is-collapsed');
		}

		if (event.target.closest('[data-case-study-remove-section]') && section) {
			section.remove();
			serialize();
		}

		if (event.target.closest('[data-case-study-duplicate-section]') && section) {
			serialize();
			var data = JSON.parse(input.value || '[]');
			var index = Array.prototype.indexOf.call(list.children, section);
			var previews = section.querySelectorAll('[data-attachment-id]');

			data[index].items.forEach(function (item, i) {
				var image = previews[i].querySelector('img');
				item.url = image ? image.src : '';
			});
			list.insertBefore(createSection(data[index]), section.nextSibling);
			serialize();
		}

		if (event.target.closest('[data-case-study-add-images]') && section) {
			openMediaFrame(section);
		}

		if (event.target.closest('[data-case-study-remove-image]')) {
			event.target.closest('[data-attachment-id]').remove();
			serialize();
		}
	});

	list.addEventListener('dragstart', function (event) {
		var section = event.target.closest('[data-case-study-section]');
		var item = event.target.closest('.kriztian-case-item');

		if (item) {
			draggedItem = item;
			item.classList.add('is-dragging');
			return;
		}

		if (section) {
			draggedSection = section;
			section.classList.add('is-dragging');
		}
	});

	list.addEventListener('dragover', function (event) {
		var itemList = event.target.closest('[data-case-study-items]');
		var afterElement;

		if (draggedItem && itemList) {
			event.preventDefault();
			afterElement = getDragAfterElement(itemList, '.kriztian-case-item', event.clientY);
			itemList.insertBefore(draggedItem, afterElement);
			return;
		}

		if (draggedSection) {
			event.preventDefault();
			afterElement = getDragAfterElement(list, '.kriztian-case-section', event.clientY);
			list.insertBefore(draggedSection, afterElement);
		}
	});

	list.addEventListener('dragend', function () {
		if (draggedSection) {
			draggedSection.classList.remove('is-dragging');
			draggedSection = null;
		}

		if (draggedItem) {
			draggedItem.classList.remove('is-dragging');
			draggedItem = null;
		}

		serialize();
	});
}());
