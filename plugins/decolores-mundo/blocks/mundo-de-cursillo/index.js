( function ( blocks, element, blockEditor ) {
	'use strict';
	var el = element.createElement;
	blocks.registerBlockType( 'decolores/mundo-de-cursillo', {
		edit: function () {
			return el(
				'div',
				blockEditor.useBlockProps( { style: { padding: '48px 24px', borderRadius: '18px', background: '#0b1630', color: '#fff', textAlign: 'center' } } ),
				el( 'strong', null, 'El mundo está de Cursillo' ),
				el( 'p', { style: { margin: '8px 0 0', opacity: 0.8 } }, 'El globo se ve al publicar o en la vista previa.' )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );
