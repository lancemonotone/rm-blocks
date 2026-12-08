/**
 * TinyMCE plugin: insert [rm_button] shortcode (optional primary).
 * TinyMCE 4 API (WordPress / ACF WYSIWYG). No jQuery.
 */
(function () {
	'use strict';

	if (typeof tinymce === 'undefined') {
		return;
	}

	tinymce.PluginManager.add('rm_button', function (editor) {
		function insertShortcode(data) {
			var label = (data.label || '').trim();
			var url = (data.url || '').trim();
			if (!label || !url) {
				return;
			}

			var primary = data.primary ? ' primary="1"' : '';
			var safeUrl = url.replace(/"/g, '');
			editor.insertContent(
				'[rm_button url="' + safeUrl + '"' + primary + ']' + label + '[/rm_button]'
			);
		}

		editor.addButton('rm_button', {
			text: 'Button',
			tooltip: 'Insert button shortcode',
			onclick: function () {
				editor.windowManager.open({
					title: 'Insert button',
					body: [
						{
							type: 'textbox',
							name: 'label',
							label: 'Label',
							value: editor.selection.getContent({ format: 'text' }) || '',
						},
						{
							type: 'textbox',
							name: 'url',
							label: 'URL',
							value: '',
						},
						{
							type: 'checkbox',
							name: 'primary',
							label: 'Primary (filled)',
							checked: false,
						},
					],
					onsubmit: function (e) {
						insertShortcode(e.data);
					},
				});
			},
		});
	});
})();
