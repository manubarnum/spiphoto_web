/* Bloc « Idées de recherche » : rendu côté serveur, simple repère dans l'éditeur. */
(function (blocks, element, blockEditor, i18n) {
	var el = element.createElement;
	var __ = i18n.__;
	blocks.registerBlockType('spiphoto/idees-recherche', {
		edit: function (props) {
			return el('div', blockEditor.useBlockProps({ className: 'sp-search-ideas-repere' }),
				el('p', null, props.attributes.label || __('Search ideas:', 'spiphoto-fse')),
				el('small', null, __('The search ideas will be displayed here.', 'spiphoto-fse'))
			);
		},
		save: function () { return null; }
	});
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.i18n);
