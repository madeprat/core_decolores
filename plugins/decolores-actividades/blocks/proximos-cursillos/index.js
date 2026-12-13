( function ( blocks, element, serverSideRender, blockEditor, components, i18n ) {
	'use strict';
	var el = element.createElement;
	blocks.registerBlockType( 'decolores/proximos-cursillos', {
		edit: function ( props ) {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: i18n.__( 'Ajustes', 'decolores' ) },
						el( components.RangeControl, {
							label: i18n.__( 'Número de Cursillos', 'decolores' ),
							value: props.attributes.cantidad,
							min: 1,
							max: 12,
							onChange: function ( valor ) {
								props.setAttributes( { cantidad: valor || 6 } );
							},
						} )
					)
				),
				el( serverSideRender, { block: 'decolores/proximos-cursillos', attributes: props.attributes } )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.serverSideRender, window.wp.blockEditor, window.wp.components, window.wp.i18n );
