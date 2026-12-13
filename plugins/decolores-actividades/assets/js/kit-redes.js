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

/**
 * Kit para redes: en el móvil, los botones de imagen abren el menú «Compartir» del teléfono (Instagram,
 * Facebook, WhatsApp…) con la imagen, y copian antes el texto para pegarlo en la publicación. Donde no se
 * puede compartir un archivo (en el ordenador), descargan la imagen como siempre.
 */
( function () {
	'use strict';
	if ( ! navigator.share || ! navigator.canShare || ! window.File || ! window.fetch ) {
		return;
	}
	var prueba;
	try {
		prueba = new File( [ '' ], 'prueba.jpg', { type: 'image/jpeg' } );
	} catch ( e ) {
		return;
	}
	if ( ! navigator.canShare( { files: [ prueba ] } ) ) {
		return;
	}

	function copiar( texto ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( texto ).catch( function () {} );
		}
		return Promise.resolve();
	}

	document.querySelectorAll( '[data-decolores-compartir]' ).forEach( function ( boton ) {
		boton.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			var campo = document.getElementById( boton.getAttribute( 'data-decolores-compartir' ) );
			var texto = campo ? campo.value : '';
			var original = boton.textContent;
			boton.setAttribute( 'aria-busy', 'true' );
			// Primero la imagen (el móvil exige que «Compartir» siga de cerca a la pulsación).
			fetch( boton.getAttribute( 'data-imagen' ), { credentials: 'same-origin' } )
				.then( function ( r ) {
					if ( ! r.ok ) {
						throw new Error( String( r.status ) );
					}
					return r.blob();
				} )
				.then( function ( blob ) {
					var archivo = new File( [ blob ], boton.getAttribute( 'data-archivo' ) || 'imagen.jpg', { type: 'image/jpeg' } );
					return copiar( texto ).then( function () {
						return navigator.share( { files: [ archivo ], text: texto } );
					} );
				} )
				.then( function () {
					boton.textContent = boton.getAttribute( 'data-hecho' ) || original;
				} )
				.catch( function ( error ) {
					if ( error && 'AbortError' === error.name ) {
						return;
					}
					window.location.href = boton.getAttribute( 'href' );
				} )
				.then( function () {
					boton.removeAttribute( 'aria-busy' );
					setTimeout( function () { boton.textContent = original; }, 3000 );
				} );
		} );
	} );
} )();
