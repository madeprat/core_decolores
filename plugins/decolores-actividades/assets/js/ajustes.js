/* Selector de imágenes de la pantalla de ajustes. */
( function ( $ ) {
	'use strict';
	var marco;
	$( '#decolores-imagenes-elegir' ).on( 'click', function ( e ) {
		e.preventDefault();
		if ( ! marco ) {
			marco = wp.media( {
				title: decoloresAjustes.titulo,
				button: { text: decoloresAjustes.boton },
				library: { type: 'image' },
				multiple: 'add',
			} );
			marco.on( 'open', function () {
				// Abrir en la biblioteca, no en «Subir archivos».
				marco.content.mode( 'browse' );
				var seleccion = marco.state().get( 'selection' );
				( $( '#decolores-imagenes' ).val() || '' ).split( ',' ).filter( Boolean ).forEach( function ( id ) {
					var adjunto = wp.media.attachment( id );
					adjunto.fetch();
					seleccion.add( adjunto );
				} );
			} );
			marco.on( 'select', function () {
				var ids = [];
				var vista = $( '#decolores-imagenes-vista' ).empty();
				marco.state().get( 'selection' ).each( function ( a ) {
					ids.push( a.id );
					var t = a.get( 'sizes' ) && a.get( 'sizes' ).thumbnail ? a.get( 'sizes' ).thumbnail.url : a.get( 'url' );
					vista.append( $( '<img>' ).attr( { src: t, alt: '' } ) );
				} );
				$( '#decolores-imagenes' ).val( ids.join( ',' ) );
			} );
		}
		marco.open();
	} );
	$( '#decolores-imagenes-quitar' ).on( 'click', function ( e ) {
		e.preventDefault();
		$( '#decolores-imagenes' ).val( '' );
		$( '#decolores-imagenes-vista' ).empty();
	} );
} )( jQuery );
