/**
 * Field Info Popup for Contact Form 7: adds an information icon next to the label of each chosen Contact Form 7 field,
 * and opens an accessible popup when the icon is activated.
 *
 * Data comes from window.fipopConfig (shared texts) and window.fipopForms (form ID => fields),
 * both printed by the plugin. No library is needed.
 */
(function () {
	'use strict';

	/**
	 * Returns the value when it is a plain object, else an empty object. Page elements with the same
	 * id or name as a global variable (DOM clobbering) are not plain objects, so they are ignored.
	 *
	 * @param {*} value Value.
	 * @return {Object}
	 */
	function plain(value) {
		return Object.prototype.toString.call(value) === '[object Object]' ? value : {};
	}

	var config = plain(window.fipopConfig);
	var forms = plain(window.fipopForms);
	var SVG_NS = 'http://www.w3.org/2000/svg';
	var idCounter = 0;
	var openPopup = null;
	var reported = {};

	/**
	 * Returns the interface texts for a language, falling back to English.
	 *
	 * @param {string} lang he or en.
	 * @return {Object}
	 */
	function texts(lang) {
		var all = config.strings || {};
		return all[lang] || all.en || { about: '%s', close: 'Close', wrapped: '' };
	}

	/**
	 * Maps a language code to he or en.
	 *
	 * @param {string} code Language code such as he-IL.
	 * @return {string}
	 */
	function shortLang(code) {
		return /^he(?:[-_]|$)/i.test(code || '') ? 'he' : 'en';
	}

	/**
	 * Finds the language of a form: the form setting first, then the closest lang attribute,
	 * then the page language, then the site language.
	 *
	 * @param {HTMLElement} formEl Form element.
	 * @param {Object} data Form data.
	 * @return {string} he or en.
	 */
	function formLang(formEl, data) {
		var holder;
		if (data.lang) {
			return data.lang;
		}
		holder = formEl.closest('[lang]');
		if (holder && holder.getAttribute('lang')) {
			return shortLang(holder.getAttribute('lang'));
		}
		if (document.documentElement.lang) {
			return shortLang(document.documentElement.lang);
		}
		return config.siteLang || 'en';
	}

	/**
	 * Builds the round "i" icon as an SVG element.
	 *
	 * @return {SVGElement}
	 */
	function makeSvg() {
		var svg = document.createElementNS(SVG_NS, 'svg');
		var circle = document.createElementNS(SVG_NS, 'circle');
		var dot = document.createElementNS(SVG_NS, 'circle');
		var bar = document.createElementNS(SVG_NS, 'rect');
		svg.setAttribute('viewBox', '0 0 16 16');
		svg.setAttribute('width', '16');
		svg.setAttribute('height', '16');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		circle.setAttribute('cx', '8');
		circle.setAttribute('cy', '8');
		circle.setAttribute('r', '7.5');
		circle.setAttribute('class', 'fipop-icon-bg');
		dot.setAttribute('cx', '8');
		dot.setAttribute('cy', '4.6');
		dot.setAttribute('r', '1.2');
		dot.setAttribute('class', 'fipop-icon-fg');
		bar.setAttribute('x', '7');
		bar.setAttribute('y', '6.8');
		bar.setAttribute('width', '2');
		bar.setAttribute('height', '5.6');
		bar.setAttribute('rx', '0.6');
		bar.setAttribute('class', 'fipop-icon-fg');
		svg.appendChild(circle);
		svg.appendChild(dot);
		svg.appendChild(bar);
		return svg;
	}

	/**
	 * Returns an id that no element on the page uses yet.
	 *
	 * @param {string} prefix Id prefix.
	 * @return {string}
	 */
	function uniqueId(prefix) {
		var id;
		do {
			idCounter += 1;
			id = prefix + idCounter;
		} while (document.getElementById(id));
		return id;
	}

	/**
	 * Moves the text of a label (the nodes before the control, or all nodes when the label does not
	 * hold the control) into a span, so the icon can sit inside the label without becoming part of
	 * the control's accessible name.
	 *
	 * @param {HTMLElement}  label   Label element.
	 * @param {?HTMLElement} control Form control, or null.
	 * @return {?HTMLElement} The span, or null when the label has no text.
	 */
	function labelTextSpan(label, control) {
		var span = label.querySelector(':scope > .fipop-label-text, :scope > .fipop-label-line > .fipop-label-text, :scope > .fipop-label-line > .fipop-glue > .fipop-label-text');
		var node, next;
		if (span) {
			unplace(span);
			return span;
		}
		span = document.createElement('span');
		span.className = 'fipop-label-text';
		span.id = uniqueId('fipop-lt-');
		node = label.firstChild;
		while (node && !(control && (node === control || (node.contains && node.contains(control))))) {
			next = node.nextSibling;
			span.appendChild(node);
			node = next;
		}
		label.insertBefore(span, node);
		moveTrailingBreaks(span);
		if (!span.textContent.trim()) {
			// Nothing to name: put the nodes back where they were.
			while (span.firstChild) {
				label.insertBefore(span.firstChild, span);
			}
			span.remove();
			return null;
		}
		return span;
	}

	/**
	 * Tells whether a node is a line break or white space only.
	 *
	 * @param {Node} node Node.
	 * @return {boolean}
	 */
	function isBlank(node) {
		return (node.nodeType === Node.TEXT_NODE && !node.nodeValue.trim()) ||
			(node.nodeType === Node.ELEMENT_NODE && node.tagName === 'BR');
	}

	/**
	 * Moves line breaks and white space at the end of a text span to just after it, so the icon can
	 * follow the last word instead of starting a new line (Contact Form 7 puts a <br> after the label text).
	 *
	 * @param {HTMLElement} span Label text span.
	 */
	function moveTrailingBreaks(span) {
		var last = span.lastChild;
		var match;
		while (last && isBlank(last)) {
			span.parentNode.insertBefore(last, span.nextSibling);
			last = span.lastChild;
		}
		if (last && last.nodeType === Node.TEXT_NODE) {
			match = /\s+$/.exec(last.nodeValue);
			if (match) {
				span.parentNode.insertBefore(last.splitText(match.index), span.nextSibling);
			}
		}
	}

	/**
	 * Undoes an earlier placeWithText on the same text (the script can run twice on the same markup):
	 * the last word goes back into the text span and the extra spans are removed.
	 *
	 * @param {HTMLElement} span Label text span.
	 */
	function unplace(span) {
		var line = span.parentElement && span.parentElement.closest('.fipop-label-line');
		var end;
		if (!line || !line.contains(span)) {
			return;
		}
		end = line.querySelector('.fipop-label-end');
		if (end) {
			while (end.firstChild) {
				span.appendChild(end.firstChild);
			}
			Array.prototype.forEach.call(document.querySelectorAll('[aria-labelledby~="' + CSS.escape(end.id) + '"]'), function (el) {
				el.setAttribute('aria-labelledby', el.getAttribute('aria-labelledby').split(/\s+/).filter(function (id) {
					return id !== end.id;
				}).join(' '));
			});
		}
		line.parentNode.insertBefore(span, line);
		line.remove();
	}

	/**
	 * Puts the icon right after the label text and keeps it with the last word: the last word and the
	 * icon go into one span that does not break, so the icon is never alone on a line. The text and the
	 * icon also share one outer span, so a theme that lays out labels as flex or grid boxes keeps them
	 * together. The last word gets its own id and is added to every name that used the text span.
	 *
	 * @param {HTMLElement} span Label text span (class fipop-label-text).
	 * @param {HTMLElement} icon Icon button.
	 */
	function placeWithText(span, icon) {
		var line = document.createElement('span');
		var glue = document.createElement('span');
		var tail = document.createElement('span');
		var moved = [];
		var node = span.lastChild;
		var cut;
		unplace(span);
		line.className = 'fipop-label-line';
		glue.className = 'fipop-glue';
		span.parentNode.insertBefore(line, span);
		line.appendChild(span);
		line.appendChild(glue);
		// Collect the last word, from the end, up to the first white space.
		while (node) {
			if (node.nodeType === Node.TEXT_NODE) {
				cut = node.nodeValue.search(/\s\S*$/);
				if (cut >= 0) {
					moved.unshift(node.splitText(cut + 1));
					break;
				}
			}
			moved.unshift(node);
			node = node.previousSibling;
		}
		if (!node || !span.textContent.trim()) {
			// One word only: the whole text span goes with the icon.
			moved.forEach(function (part) {
				span.appendChild(part);
			});
			glue.appendChild(span);
		} else {
			tail.className = 'fipop-label-end';
			tail.id = uniqueId('fipop-lt-');
			moved.forEach(function (part) {
				tail.appendChild(part);
			});
			glue.appendChild(tail);
			if (span.id) {
				Array.prototype.forEach.call(document.querySelectorAll('[aria-labelledby~="' + CSS.escape(span.id) + '"]'), function (el) {
					el.setAttribute('aria-labelledby', el.getAttribute('aria-labelledby').split(/\s+/).map(function (id) {
						return id === span.id ? id + ' ' + tail.id : id;
					}).join(' '));
				});
			}
		}
		glue.appendChild(icon);
	}

	/**
	 * Names a control by one element, unless the page already names it another way.
	 *
	 * When the control has more labels (for example a quiz question in its own label), they stay part
	 * of the name, in page order.
	 *
	 * @param {?HTMLElement} control Form control.
	 * @param {HTMLElement}  el      Element whose text replaces the label that holds the icon.
	 * @param {?NodeList}    labels  All labels of the control, or null.
	 */
	function nameControl(control, el, labels) {
		var parts = [];
		if (!control || control.hasAttribute('aria-labelledby') || control.hasAttribute('aria-label')) {
			return;
		}
		Array.prototype.forEach.call(labels || [], function (other) {
			// Only labels of this copy of the form: the same form can appear twice with the same ids.
			if (other.closest('form') === control.form && !other.contains(el)) {
				parts.push(other);
			}
		});
		parts.push(el);
		parts.sort(function (a, b) {
			return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
		});
		control.setAttribute('aria-labelledby', parts.map(function (part) {
			if (!part.id) {
				part.id = uniqueId('fipop-lt-');
			}
			return part.id;
		}).join(' '));
	}

	/**
	 * Tells whether a label is hidden from sight (for example a screen-reader-only label).
	 *
	 * @param {HTMLElement} label Label element.
	 * @return {boolean}
	 */
	function isVisuallyHidden(label) {
		var style = window.getComputedStyle(label);
		var box = label.getBoundingClientRect();
		if (/(^|\s)(screen-reader-text|sr-only|visually-hidden)(\s|$)/.test(label.className)) {
			return true;
		}
		if ((style.clip && style.clip !== 'auto') || (style.clipPath && style.clipPath !== 'none')) {
			return true;
		}
		// A label inside a hidden tab or accordion has no boxes at all: that is not screen-reader-only styling.
		return label.getClientRects().length > 0 && (box.width <= 1 || box.height <= 1);
	}

	/**
	 * A label without a for attribute acts on its first form control. When the icon now comes first,
	 * the label is linked to the field by id; if that is not possible, the icon moves after the label.
	 *
	 * @param {HTMLElement}  icon    Icon button.
	 * @param {?HTMLElement} control Form control of the field.
	 */
	function keepLabelTarget(icon, control) {
		var label = icon.closest('label');
		if (!label || !control || !control.form || !control.form.contains(label) || label.hasAttribute('for') || label.control === control) {
			return;
		}
		if (!label.htmlFor) {
			if (!control.id) {
				control.id = uniqueId('fipop-field-');
			}
			// Only an id that belongs to this field alone: the same form can appear twice on a page.
			if (document.getElementById(control.id) === control) {
				label.htmlFor = control.id;
			}
		}
		if (label.control !== control) {
			label.insertAdjacentElement('afterend', icon);
		}
	}

	/**
	 * Tells whether an element is the same field in another copy of the same Contact Form 7 form.
	 *
	 * @param {HTMLElement}  formEl  This form.
	 * @param {HTMLElement}  control This form's control.
	 * @param {?HTMLElement} target  Element that a label points at.
	 * @return {boolean}
	 */
	function isOtherCopy(formEl, control, target) {
		var other = target && target.form;
		var idOf = function (f) {
			var input = f.querySelector('input[name="_wpcf7"]');
			return input ? input.value : '';
		};
		return !!(other && other !== formEl && other.classList.contains('wpcf7-form') &&
			idOf(other) !== '' && idOf(other) === idOf(formEl) && target.name === control.name);
	}

	/**
	 * Finds the label with a for attribute that comes right before the field wrapper in the form,
	 * with no other form control in between.
	 *
	 * @param {HTMLElement} formEl Form element.
	 * @param {HTMLElement} wrap   Contact Form 7 control wrapper of the field.
	 * @return {?HTMLLabelElement}
	 */
	function siblingLabel(formEl, wrap) {
		var before = function (a, b) {
			return !!(a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING);
		};
		var found = null;
		Array.prototype.forEach.call(formEl.querySelectorAll('label[for]'), function (label) {
			if (before(label, wrap) && !label.contains(wrap)) {
				found = label;
			}
		});
		if (!found) {
			return null;
		}
		if (Array.prototype.some.call(formEl.querySelectorAll('input:not([type="hidden"]), select, textarea'), function (c) {
			return before(found, c) && before(c, wrap);
		})) {
			return null;
		}
		return found;
	}

	/**
	 * Returns the element just before the field wrapper in the same parent, skipping line breaks
	 * and white space.
	 *
	 * @param {HTMLElement} wrap Contact Form 7 control wrapper.
	 * @return {?Node}
	 */
	function nodeBefore(wrap) {
		var node = wrap.previousSibling;
		while (node && isBlank(node)) {
			node = node.previousSibling;
		}
		return node;
	}

	/**
	 * Gives a group of checkboxes or radio buttons a name, or names a single control.
	 *
	 * @param {HTMLElement}  wrap    Contact Form 7 control wrapper.
	 * @param {?HTMLElement} control First control of the field.
	 * @param {HTMLElement}  span    Text that names the field.
	 */
	function nameField(wrap, control, span) {
		var group = wrap.querySelector('.wpcf7-radio, .wpcf7-checkbox');
		if (group) {
			if (!group.hasAttribute('aria-labelledby') && !group.hasAttribute('aria-label')) {
				if (!span.id) {
					span.id = uniqueId('fipop-lt-');
				}
				group.setAttribute('role', 'group');
				group.setAttribute('aria-labelledby', span.id);
			}
			return;
		}
		if (control && !(control.labels && control.labels.length)) {
			nameControl(control, span);
		}
	}

	/**
	 * Finds a label without a for attribute that stands right before the field, and links it to the field.
	 *
	 * @param {HTMLElement}  formEl  Form element.
	 * @param {HTMLElement}  wrap    Contact Form 7 control wrapper.
	 * @param {?HTMLElement} control First control of the field.
	 * @return {?{text: HTMLElement, place: function(HTMLElement)}}
	 */
	function labelBefore(formEl, wrap, control) {
		var label = nodeBefore(wrap);
		var group = wrap.querySelector('.wpcf7-radio, .wpcf7-checkbox');
		var span;
		// Options in a group have their own labels; a single field must not have one yet.
		if (!control || !label || label.nodeType !== Node.ELEMENT_NODE || label.tagName !== 'LABEL' ||
			label.hasAttribute('for') || label.querySelector('input, select, textarea, button') ||
			!label.textContent.trim() || !formEl.contains(label) || (!group && control.labels && control.labels.length)) {
			return null;
		}
		if (isVisuallyHidden(label)) {
			return null;
		}
		if (group) {
			// A label cannot point at a group. It points at the group box instead, so a click on it
			// does nothing (and never reaches the icon), and the group is named by aria-labelledby.
			if (!group.id) {
				group.id = uniqueId('fipop-group-');
			}
			label.htmlFor = group.id;
		} else {
			if (!control.id) {
				control.id = uniqueId('fipop-field-');
			}
			// An id used twice on the page (the same form shown twice) cannot be pointed at.
			label.htmlFor = document.getElementById(control.id) === control ? control.id : uniqueId('fipop-none-');
		}
		span = labelTextSpan(label, null);
		if (!span) {
			return null;
		}
		if (group) {
			nameField(wrap, control, span);
		} else {
			// The icon is inside the label now, so the label text alone names the field.
			nameControl(control, span, control.labels);
		}
		return { text: span, place: function (icon) { placeWithText(span, icon); } };
	}

	/**
	 * Finds a short title written as plain text right before the field in the same paragraph or box,
	 * after the last line break. A longer text is not treated as a title.
	 *
	 * @param {HTMLElement}  wrap    Contact Form 7 control wrapper.
	 * @param {?HTMLElement} control First control of the field.
	 * @return {?{text: HTMLElement, place: function(HTMLElement)}}
	 */
	function textBefore(wrap, control) {
		var node = wrap.previousSibling;
		var nodes = [];
		var span, text;
		if (wrap.closest('label, fieldset') || (control && (control.hasAttribute('aria-labelledby') || control.hasAttribute('aria-label')))) {
			return null;
		}
		while (node && isBlank(node)) {
			node = node.previousSibling;
		}
		// Placed by an earlier run of this script: use the same title again.
		if (node && node.nodeType === Node.ELEMENT_NODE && node.matches('.fipop-label-line, .fipop-label-text')) {
			span = node.matches('.fipop-label-text') ? node : node.querySelector('.fipop-label-text');
			if (span) {
				unplace(span);
				nameField(wrap, control, span);
				return { text: span, place: function (icon) { placeWithText(span, icon); } };
			}
		}
		while (node && !(node.nodeType === Node.ELEMENT_NODE && (node.tagName === 'BR' ||
			window.getComputedStyle(node).display.indexOf('inline') !== 0 ||
			node.matches('label, button, .wpcf7-form-control-wrap, [class*="fipop-"]') ||
			node.querySelector('input, select, textarea, button, label, .wpcf7-form-control-wrap, [class*="fipop-"]')))) {
			if (node.nodeType === Node.TEXT_NODE || node.nodeType === Node.ELEMENT_NODE) {
				nodes.unshift(node);
			}
			node = node.previousSibling;
		}
		text = nodes.map(function (part) { return part.textContent; }).join('').replace(/\s+/g, ' ').trim();
		if (!text || text.length > 150) {
			return null;
		}
		span = document.createElement('span');
		span.className = 'fipop-label-text';
		span.id = uniqueId('fipop-lt-');
		wrap.parentNode.insertBefore(span, nodes[0]);
		nodes.forEach(function (part) {
			span.appendChild(part);
		});
		moveTrailingBreaks(span);
		nameField(wrap, control, span);
		return { text: span, place: function (icon) { placeWithText(span, icon); } };
	}

	/**
	 * Finds where to put the icon for one field. The icon goes inside the label, right after its
	 * text, so it stays on the label line even when the theme shows labels as blocks.
	 *
	 * @param {HTMLElement} formEl Form element.
	 * @param {HTMLElement} wrap Contact Form 7 control wrapper of the field.
	 * @return {?{text: HTMLElement, place: function(HTMLElement)}} The label text element and a function that inserts the icon.
	 */
	function findLabel(formEl, wrap) {
		var control = wrap.querySelector('input, select, textarea');
		var label, outer, legend, itemLabel, span, holder, spot;

		// 0. The same form shown twice: Contact Form 7 drops the repeated control ids in the second copy,
		//    so its label points at the field of the first copy. Link that label to this copy's field.
		label = siblingLabel(formEl, wrap);
		if (control && !control.id && label && isOtherCopy(formEl, control, document.getElementById(label.htmlFor)) &&
			!(wrap.closest('label') && formEl.contains(wrap.closest('label'))) && !wrap.closest('fieldset')) {
			control.id = uniqueId('fipop-field-');
			label.htmlFor = control.id;
		}
		// 1. A label linked to the control with the for attribute.
		if (control && control.id) {
			label = formEl.querySelector('label[for="' + CSS.escape(control.id) + '"]');
			if (label) {
				if (isVisuallyHidden(label)) {
					return { text: label, place: function (icon) { label.insertAdjacentElement('afterend', icon); } };
				}
				span = labelTextSpan(label, control);
				if (span) {
					nameControl(control, span, control.labels);
					return { text: span, place: function (icon) { placeWithText(span, icon); } };
				}
				// No text before the control: keep the icon right after the label.
				return { text: label, place: function (icon) { label.insertAdjacentElement('afterend', icon); } };
			}
		}
		// 2. A label that wraps the control: the text before the control names it, and the icon follows that text.
		outer = wrap.closest('label');
		if (outer && formEl.contains(outer)) {
			span = labelTextSpan(outer, wrap);
			if (!span) {
				return null;
			}
			nameControl(control, span);
			return { text: span, place: function (icon) { placeWithText(span, icon); } };
		}
		// 2b. A label without a for attribute right before the field (for example <label>Email</label><br>[email]).
		spot = labelBefore(formEl, wrap, control);
		if (spot) {
			return spot;
		}
		// 3. A group of checkboxes or radio buttons inside a fieldset: the icon goes inside the legend.
		legend = wrap.closest('fieldset') ? wrap.closest('fieldset').querySelector('legend') : null;
		if (legend) {
			// The legend text goes into a span that names the group, so the icon is not read as part of it.
			span = labelTextSpan(legend, null);
			if (span) {
				nameControl(wrap.closest('fieldset'), span, null);
				return { text: span, place: function (icon) { placeWithText(span, icon); } };
			}
			return { text: legend, place: function (icon) { legend.appendChild(icon); } };
		}
		// 4. A short title written as plain text right before the field (for example "Entity type<br>[radio]").
		//    An acceptance box is named by its own text, so it goes to step 5.
		if (!wrap.querySelector('.wpcf7-acceptance')) {
			spot = textBefore(wrap, control);
			if (spot) {
				return spot;
			}
		}
		// 5. One checkbox with its own label (for example an acceptance box): the icon goes right after the label text.
		itemLabel = wrap.querySelectorAll('.wpcf7-list-item-label');
		if (itemLabel.length === 1) {
			holder = itemLabel[0].closest('label');
			span = labelTextSpan(itemLabel[0], null);
			if (!span) {
				return { text: itemLabel[0], place: function (icon) { itemLabel[0].insertAdjacentElement('afterend', icon); } };
			}
			if (holder) {
				nameControl(holder.querySelector('input'), span);
			}
			return { text: span, place: function (icon) { placeWithText(span, icon); } };
		}
		return null;
	}

	/**
	 * Tells whether the icon pushed the end of the label onto a new line.
	 *
	 * @param {HTMLElement} icon Icon button.
	 * @param {HTMLElement} text Label text element.
	 * @return {boolean}
	 */
	function isWrapped(icon, text) {
		var rects = text.getClientRects();
		var glue = icon.parentElement;
		var last, box, withIcon, without;
		if (!rects.length || !icon.offsetParent) {
			return false;
		}
		if (glue && glue.classList.contains('fipop-glue')) {
			// The icon keeps the last word with it: it wrapped when hiding it brings that word back up a line.
			withIcon = glue.getBoundingClientRect().bottom;
			icon.style.display = 'none';
			without = glue.getBoundingClientRect().bottom;
			icon.style.display = '';
			return withIcon > without + 1;
		}
		last = rects[rects.length - 1];
		box = icon.getBoundingClientRect();
		return box.top >= last.bottom - 1;
	}

	/**
	 * Marks wrapped icons and reports them, for logged-in administrators only.
	 *
	 * @param {Array} items Placed icons: {icon, text, formId, name, lang}.
	 */
	function checkWraps(items) {
		var report = config.report;
		if (!report || !report.url || !report.nonce) {
			return;
		}
		items.forEach(function (item) {
			var wrapped = isWrapped(item.icon, item.text);
			var key = item.formId + ':' + item.name + ':' + window.innerWidth;
			var body;
			item.icon.classList.toggle('fipop-icon--wrapped', wrapped);
			if (wrapped) {
				item.icon.setAttribute('title', texts(item.lang).wrapped);
			} else {
				item.icon.removeAttribute('title');
			}
			if (!wrapped || reported[key]) {
				return;
			}
			reported[key] = true;
			body = new FormData();
			body.append('action', 'fipop_wrap');
			body.append('nonce', report.nonce);
			body.append('form', String(item.formId));
			body.append('field', item.name);
			body.append('width', String(window.innerWidth));
			window.fetch(report.url, { method: 'POST', body: body, credentials: 'same-origin' }).catch(function () {});
		});
	}

	/**
	 * Returns the focusable elements inside a container.
	 *
	 * @param {HTMLElement} box Container.
	 * @return {HTMLElement[]}
	 */
	function focusables(box) {
		var list = box.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])');
		return Array.prototype.filter.call(list, function (el) {
			return el.offsetParent !== null || el === document.activeElement;
		});
	}

	/**
	 * Closes the open popup and returns the focus to its icon without scrolling.
	 */
	function closePopup() {
		var current = openPopup;
		if (!current) {
			return;
		}
		openPopup = null;
		document.removeEventListener('keydown', current.onKey, true);
		current.overlay.remove();
		current.trigger.setAttribute('aria-expanded', 'false');
		current.trigger.focus({ preventScroll: true });
	}

	/**
	 * Opens the popup of one field.
	 *
	 * @param {HTMLElement} trigger Icon button.
	 * @param {Object} entry Field data: title and html.
	 * @param {string} lang he or en.
	 */
	function open(trigger, entry, lang) {
		var t = texts(lang);
		var dir = lang === 'he' ? 'rtl' : 'ltr';
		var overlay = document.createElement('div');
		var box = document.createElement('div');
		var close = document.createElement('button');
		var title = document.createElement('h2');
		var body = document.createElement('div');
		var titleId = uniqueId('fipop-title-');

		closePopup();

		overlay.className = 'fipop-overlay';
		box.className = 'fipop-dialog';
		box.setAttribute('role', 'dialog');
		box.setAttribute('aria-modal', 'true');
		box.setAttribute('lang', lang);
		box.setAttribute('dir', dir);
		box.tabIndex = -1;

		close.type = 'button';
		close.className = 'fipop-close';
		close.setAttribute('aria-label', t.close);
		close.appendChild(document.createTextNode('×'));

		title.className = 'fipop-title';
		title.id = titleId;
		title.textContent = entry.title || trigger.getAttribute('data-fipop-label') || '';
		if (title.textContent) {
			box.setAttribute('aria-labelledby', titleId);
		} else {
			box.setAttribute('aria-label', trigger.getAttribute('aria-label') || '');
		}

		body.className = 'fipop-body';
		// The HTML was cleaned on the server with a fixed list of tags, on save and again on output.
		body.innerHTML = entry.html || '';

		box.appendChild(close);
		if (title.textContent) {
			box.appendChild(title);
		}
		box.appendChild(body);
		overlay.appendChild(box);

		// A click on the dark area closes the popup; a click inside the popup does not.
		overlay.addEventListener('click', function (event) {
			// A second click of a double click lands here right after opening: it must not close the popup.
			if (event.target === overlay && event.detail < 2) {
				closePopup();
			}
		});
		close.addEventListener('click', closePopup);

		openPopup = {
			overlay: overlay,
			trigger: trigger,
			onKey: function (event) {
				var items, first, last;
				if (event.key === 'Escape') {
					event.preventDefault();
					closePopup();
					return;
				}
				if (event.key !== 'Tab') {
					return;
				}
				items = focusables(box);
				if (!items.length) {
					event.preventDefault();
					box.focus();
					return;
				}
				first = items[0];
				last = items[items.length - 1];
				if (event.shiftKey && (document.activeElement === first || document.activeElement === box)) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && document.activeElement === last) {
					event.preventDefault();
					first.focus();
				}
			}
		};
		document.addEventListener('keydown', openPopup.onKey, true);
		document.body.appendChild(overlay);
		trigger.setAttribute('aria-expanded', 'true');
		close.focus({ preventScroll: true });
	}

	/**
	 * Adds the icons to one form.
	 *
	 * @param {HTMLFormElement} formEl Form element.
	 * @return {Array} Placed icons.
	 */
	function mountForm(formEl) {
		var idInput = formEl.querySelector('input[name="_wpcf7"]');
		var formId = idInput ? parseInt(idInput.value, 10) : 0;
		var data = formId && Object.prototype.hasOwnProperty.call(forms, formId) ? plain(forms[formId]) : null;
		var placed = [];
		var lang;
		if (!data || !data.fields || typeof data.fields !== 'object' || formEl.getAttribute('data-fipop-ready') === '1') {
			return placed;
		}
		formEl.setAttribute('data-fipop-ready', '1');
		lang = formLang(formEl, data);

		Object.keys(data.fields).forEach(function (name) {
			var entry = data.fields[name];
			var wrap = formEl.querySelector('.wpcf7-form-control-wrap[data-name="' + CSS.escape(name) + '"]');
			var spot, icon, labelText, heading;
			if (!wrap) {
				return;
			}
			spot = findLabel(formEl, wrap);
			if (!spot) {
				return;
			}
			labelText = spot.text.textContent.replace(/\s+/g, ' ').trim();
			icon = document.createElement('button');
			icon.type = 'button';
			icon.className = 'fipop-icon';
			icon.setAttribute('aria-haspopup', 'dialog');
			icon.setAttribute('aria-expanded', 'false');
			// A function as replacement keeps "$&" and similar text in a label from being read as special codes.
			icon.setAttribute('aria-label', texts(lang).about.replace('%s', function () { return labelText || name; }));
			icon.setAttribute('data-fipop-label', labelText);
			icon.appendChild(makeSvg());
			icon.addEventListener('click', function (event) {
				event.preventDefault();
				event.stopPropagation();
				open(icon, entry, lang);
			});
			spot.place(icon);
			keepLabelTarget(icon, wrap.querySelector('input, select, textarea'));
			heading = headingOf(formEl, icon);
			if (heading) {
				// The heading element itself is made as wide as its column by the stylesheet (fipop-heading).
				heading.classList.add('fipop-heading');
			}
			placed.push({ icon: icon, text: spot.text, formId: formId, name: name, lang: lang });
		});
		return placed;
	}

	/**
	 * Returns the heading element that holds the icon: the legend, the label, or the line made around
	 * a plain text title. Option labels inside a group, acceptance boxes and hidden labels have no heading.
	 *
	 * @param {HTMLElement} formEl Form element.
	 * @param {HTMLElement} icon   Icon button.
	 * @return {?HTMLElement}
	 */
	function headingOf(formEl, icon) {
		var holder;
		if (!icon.parentElement || !icon.parentElement.classList.contains('fipop-glue') || icon.closest('.wpcf7-list-item')) {
			return null;
		}
		holder = icon.closest('legend, label');
		if (holder && formEl.contains(holder)) {
			return holder;
		}
		return icon.closest('.fipop-label-line');
	}

	/**
	 * Adds the icons to every Contact Form 7 form on the page and watches for line wraps.
	 */
	function init() {
		var placed = [];
		var pending = false;
		Array.prototype.forEach.call(document.querySelectorAll('form.wpcf7-form'), function (formEl) {
			placed = placed.concat(mountForm(formEl));
		});
		if (!placed.length || !config.report) {
			return;
		}
		checkWraps(placed);
		// Fonts and images can change the layout after the first check.
		window.addEventListener('load', function () {
			checkWraps(placed);
		});
		window.addEventListener('resize', function () {
			if (pending) {
				return;
			}
			pending = true;
			window.requestAnimationFrame(function () {
				pending = false;
				checkWraps(placed);
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}());
