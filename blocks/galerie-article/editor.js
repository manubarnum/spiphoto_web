/* Bloc « Galerie de l'article » : rendu côté serveur, simple repère dans l'éditeur. */
(function (blocks, element, blockEditor, i18n) {
	var el = element.createElement;
	var __ = i18n.__;
	blocks.registerBlockType('spiphoto/galerie-article', {
		edit: function () {
			return el('div', blockEditor.useBlockProps({ className: 'sp-galerie-repere' }),
				el('p', null, __('Post gallery', 'spiphoto-fse')),
				el('small', null, __('The galleries placed in the post will be displayed here.', 'spiphoto-fse'))
			);
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.i18n);
