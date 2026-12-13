( function ( blocks, element, serverSideRender, blockEditor ) {
	'use strict';
	var el = element.createElement;
	blocks.registerBlockType( 'decolores/inscripcion', {
		edit: function () {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el( serverSideRender, { block: 'decolores/inscripcion' } )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.serverSideRender, window.wp.blockEditor );
