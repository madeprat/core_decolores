/**
 * Kit para redes: botón «Copiar texto».
 */
( function () {
	'use strict';
	document.querySelectorAll( '[data-decolores-copiar]' ).forEach( function ( boton ) {
		boton.addEventListener( 'click', function () {
			var campo = document.getElementById( boton.getAttribute( 'data-decolores-copiar' ) );
			if ( ! campo ) {
				return;
			}
			var original = boton.textContent;
			var avisar = function () {
				boton.textContent = boton.getAttribute( 'data-copiado' );
				setTimeout( function () { boton.textContent = original; }, 2000 );
			};
			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( campo.value ).then( avisar );
			} else {
				campo.select();
				document.execCommand( 'copy' );
				avisar();
			}
		} );
	} );
} )();
