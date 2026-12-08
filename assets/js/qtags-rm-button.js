/**
 * Text-tab Quicktags control for [rm_button] (optional primary).
 * No jQuery.
 */
(function () {
	'use strict';

	function insertButtonShortcode() {
		if (typeof QTags === 'undefined') {
			return;
		}

		var label = window.prompt('Button label', '');
		if (label === null) {
			return;
		}
		label = String(label).trim();
		if (!label) {
			return;
		}

		var url = window.prompt('Button URL', '');
		if (url === null) {
			return;
		}
		url = String(url).trim().replace(/"/g, '');
		if (!url) {
			return;
		}

		var primary = window.confirm('Use primary (filled) style?');
		var primaryAttr = primary ? ' primary="1"' : '';
		QTags.insertContent(
			'[rm_button url="' + url + '"' + primaryAttr + ']' + label + '[/rm_button]'
		);
	}

	function register() {
		if (typeof QTags === 'undefined' || typeof QTags.addButton !== 'function') {
			return;
		}
		QTags.addButton(
			'rm_button',
			'btn',
			insertButtonShortcode,
			null,
			null,
			'Insert button shortcode',
			200
		);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', register);
	} else {
		register();
	}
})();
