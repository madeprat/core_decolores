/**
 * Cuenta atrás de los Cursillos. Sin dependencias.
 */
( function () {
	'use strict';

	function actualizar( el ) {
		var inicio = Date.parse( el.getAttribute( 'data-inicio' ) );
		var fin = Date.parse( el.getAttribute( 'data-fin' ) );
		if ( isNaN( inicio ) ) {
			return false;
		}
		var ahora = Date.now();
		var titulo = el.querySelector( '.decolores-cuenta__titulo' );
		var cifras = el.querySelector( '.decolores-cuenta__cifras' );

		if ( ahora >= inicio ) {
			var enCurso = ! isNaN( fin ) && ahora < fin;
			titulo.textContent = titulo.getAttribute( enCurso ? 'data-texto-curso' : 'data-texto-fin' );
			cifras.hidden = true;
			el.classList.add( enCurso ? 'is-en-curso' : 'is-celebrado' );
			el.hidden = false;
			return false;
		}

		var resto = Math.floor( ( inicio - ahora ) / 1000 );
		var valores = {
			d: Math.floor( resto / 86400 ),
			h: Math.floor( ( resto % 86400 ) / 3600 ),
			m: Math.floor( ( resto % 3600 ) / 60 ),
			s: resto % 60,
		};
		Object.keys( valores ).forEach( function ( u ) {
			var nodo = el.querySelector( '[data-u="' + u + '"]' );
			if ( nodo ) {
				nodo.textContent = String( valores[ u ] );
			}
		} );
		el.hidden = false;
		return true;
	}

	function iniciar() {
		document.querySelectorAll( '.decolores-cuenta' ).forEach( function ( el ) {
			if ( actualizar( el ) ) {
				var t = setInterval( function () {
					if ( ! actualizar( el ) ) {
						clearInterval( t );
					}
				}, 1000 );
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', iniciar );
	} else {
		iniciar();
	}
} )();
