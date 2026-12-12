/* Página del Cursillo: copiar el enlace. */
( function () {
	'use strict';
	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '.de-redes--copiar' );
		if ( ! b ) {
			return;
		}
		e.preventDefault();
		var enlace = b.getAttribute( 'data-enlace' );
		var texto = b.querySelector( 'span' );
		var original = texto.textContent;
		var hecho = function () {
			texto.textContent = b.getAttribute( 'data-copiado' );
			setTimeout( function () {
				texto.textContent = original;
			}, 2000 );
		};
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( enlace ).then( hecho );
		} else {
			var t = document.createElement( 'textarea' );
			t.value = enlace;
			document.body.appendChild( t );
			t.select();
			document.execCommand( 'copy' );
			document.body.removeChild( t );
			hecho();
		}
	} );
} )();
