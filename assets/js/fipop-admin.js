/**
 * Field Info Popup for Contact Form 7: admin page behaviour. Form builder rows (add, remove, options and
 * required controls by field type) and a warning before leaving the page with unsaved changes.
 */
(function () {
	'use strict';

	/**
	 * Shows or hides the options and required controls of a row, by the chosen field type.
	 *
	 * @param {HTMLTableRowElement} row Builder row.
	 */
	function syncRow(row) {
		var select = row.querySelector('.fipop-type-select');
		var option = select ? select.options[select.selectedIndex] : null;
		var opts = row.querySelector('.fipop-opts');
		var req = row.querySelector('.fipop-req');
		var note = row.querySelector('.fipop-req-note');
		if (!option) {
			return;
		}
		if (opts) {
			opts.hidden = option.getAttribute('data-options') !== '1';
			if (opts.labels && opts.labels[0]) {
				opts.labels[0].hidden = opts.hidden;
			}
		}
		if (req) {
			req.disabled = option.getAttribute('data-required') !== '1';
			if (req.disabled) {
				req.checked = false;
			}
			if (note) {
				note.hidden = !req.disabled;
			}
		}
	}

	/**
	 * Numbers the Remove buttons, disables Remove when only one row is left and disables
	 * Add field when the list is full.
	 *
	 * @param {HTMLTableSectionElement} body  Builder table body.
	 * @param {string}                  label Accessible name format with %d for the row number.
	 * @param {?HTMLButtonElement}      add   Add field button.
	 * @param {number}                  max   Largest number of rows.
	 */
	function refreshRows(body, label, add, max) {
		var buttons = body.querySelectorAll('.fipop-remove-row');
		if (add && max > 0) {
			add.disabled = buttons.length >= max;
		}
		Array.prototype.forEach.call(buttons, function (button, index) {
			if (label) {
				button.setAttribute('aria-label', label.replace('%d', function () {
					return String(index + 1);
				}));
			}
			button.disabled = buttons.length < 2;
		});
	}

	/**
	 * Tells whether a select list differs from its loaded state. A single-choice list with no
	 * preselected option starts on its first option.
	 *
	 * @param {HTMLSelectElement} el Select list.
	 * @return {boolean}
	 */
	function selectChanged(el) {
		var defaults = Array.prototype.filter.call(el.options, function (o) { return o.defaultSelected; });
		if (!el.multiple && defaults.length === 0) {
			return el.selectedIndex > 0;
		}
		return Array.prototype.some.call(el.options, function (o) { return o.selected !== o.defaultSelected; });
	}

	/**
	 * Tells whether a form has a control whose value differs from the value it was loaded with.
	 *
	 * @param {HTMLFormElement} form Form.
	 * @return {boolean}
	 */
	function isDirty(form) {
		var i, el;
		for (i = 0; i < form.elements.length; i += 1) {
			el = form.elements[i];
			if (el.type === 'hidden' || el.type === 'submit' || el.type === 'button') {
				continue;
			}
			if (el.type === 'checkbox' || el.type === 'radio') {
				if (el.checked !== el.defaultChecked) {
					return true;
				}
			} else if (el.tagName === 'SELECT') {
				if (selectChanged(el)) {
					return true;
				}
			} else if (typeof el.value === 'string' && el.value !== el.defaultValue) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Warns before leaving the page while any form other than the one being submitted has unsaved changes.
	 */
	function watchUnsaved() {
		var page = document.querySelector('.fipop-admin');
		var submitting = null;
		if (!page) {
			return;
		}
		page.addEventListener('submit', function (event) {
			submitting = event.target;
		});
		window.addEventListener('beforeunload', function (event) {
			var forms = page.querySelectorAll('.fipop-form-box form');
			var dirty = Array.prototype.some.call(forms, function (form) {
				return form !== submitting && isDirty(form);
			});
			if (dirty) {
				event.preventDefault();
				event.returnValue = '';
			}
			submitting = null;
		});
	}

	// Shows the appearance settings on the preview box while they are edited, before they are saved.
	function setupStyle() {
		var box = document.querySelector('.fipop-style-box');
		var dialog, title, text, color, titleCss, bodyCss, update;
		if (!box) {
			return;
		}
		dialog = box.querySelector('.fipop-preview-dialog');
		title = box.querySelector('.fipop-preview-title');
		text = box.querySelector('.fipop-preview-body');
		color = document.getElementById('fipop-style-bg');
		titleCss = document.getElementById('fipop-style-title-css');
		bodyCss = document.getElementById('fipop-style-body-css');
		update = function (picked) {
			var value = typeof picked === 'string' ? picked : color.value;
			dialog.style.backgroundColor = /^#([0-9a-f]{3}){1,2}$/i.test(value) ? value : '';
			title.style.cssText = titleCss.value;
			text.style.cssText = bodyCss.value;
		};
		box.addEventListener('input', update);
		if (window.jQuery && window.jQuery.fn.wpColorPicker) {
			window.jQuery(color).wpColorPicker({
				change: function (event, ui) {
					update(ui.color.toString());
				},
				clear: function () {
					update('');
				}
			});
		}
		update();
	}

	document.addEventListener('DOMContentLoaded', function () {
		var builder = document.querySelector('.fipop-builder');
		var template = document.getElementById('fipop-row-template');
		var table = builder ? builder.querySelector('.fipop-rows') : null;
		var body = table ? table.querySelector('tbody') : null;
		var label = table ? table.getAttribute('data-remove-label') : '';
		var max = table ? parseInt(table.getAttribute('data-max-rows'), 10) || 0 : 0;
		var add = builder ? builder.querySelector('.fipop-add-row') : null;
		var next;

		watchUnsaved();
		setupStyle();

		if (!builder || !template || !body) {
			return;
		}
		next = body.querySelectorAll('.fipop-row').length;

		Array.prototype.forEach.call(body.querySelectorAll('.fipop-row'), syncRow);
		refreshRows(body, label, add, max);

		builder.addEventListener('change', function (event) {
			if (event.target.classList.contains('fipop-type-select')) {
				syncRow(event.target.closest('.fipop-row'));
			}
		});

		builder.addEventListener('click', function (event) {
			var row, html, fresh, first, target;
			if (event.target.classList.contains('fipop-add-row')) {
				if (event.target.disabled) {
					return;
				}
				// The template holds only markup printed by the plugin; __i__ becomes the new row number.
				html = template.innerHTML.split('__i__').join(String(next));
				next += 1;
				body.insertAdjacentHTML('beforeend', html);
				fresh = body.lastElementChild;
				syncRow(fresh);
				refreshRows(body, label, add, max);
				first = fresh.querySelector('select');
				if (first) {
					first.focus();
				}
			} else if (event.target.classList.contains('fipop-remove-row')) {
				row = event.target.closest('.fipop-row');
				if (row && body.querySelectorAll('.fipop-row').length > 1) {
					target = row.nextElementSibling || row.previousElementSibling;
					row.remove();
					refreshRows(body, label, add, max);
					target = target ? target.querySelector('.fipop-remove-row') : null;
					if (!target || target.disabled) {
						target = builder.querySelector('.fipop-add-row');
					}
					if (target) {
						target.focus();
					}
				}
			}
		});
	});
}());
