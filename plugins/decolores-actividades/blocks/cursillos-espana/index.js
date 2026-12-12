( function ( blocks, element, serverSideRender, blockEditor ) {
	'use strict';
	var el = element.createElement;
	blocks.registerBlockType( 'decolores/cursillos-espana', {
		edit: function () {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el( serverSideRender, { block: 'decolores/cursillos-espana' } )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.serverSideRender, window.wp.blockEditor );
