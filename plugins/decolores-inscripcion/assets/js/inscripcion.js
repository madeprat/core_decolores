/**
 * De Colores · Inscripción: en la página del Cursillo, el formulario está plegado tras «Quiero inscribirme».
 * Se abre al pulsar ese botón (o el de la tarjeta lateral) y al llegar con #inscripcion en la dirección, y
 * lleva el foco al primer campo.
 */
( function () {
	'use strict';
	if ( window.decoloresInscripcion ) {
		return;
	}
	window.decoloresInscripcion = true;

	function abrir( desplazar ) {
		var desplegable = document.getElementById( 'di-desplegable' );
		if ( ! desplegable ) {
			return false;
		}
		desplegable.open = true;
		var campo = document.getElementById( 'di-nombre' );
		if ( desplazar ) {
			desplegable.scrollIntoView( { behavior: 'smooth', block: 'start' } );
		}
		if ( campo ) {
			window.setTimeout( function () {
				campo.focus( { preventScroll: true } );
			}, desplazar ? 400 : 0 );
		}
		return true;
	}

	function alLlegar() {
		if ( /^#(inscripcion|decolores-inscripcion)$/.test( window.location.hash ) ) {
			abrir( true );
		}
	}

	document.addEventListener( 'click', function ( e ) {
		var enlace = e.target.closest ? e.target.closest( 'a.di-ir' ) : null;
		if ( enlace && abrir( true ) ) {
			e.preventDefault();
			if ( window.history && window.history.replaceState ) {
				window.history.replaceState( null, '', '#inscripcion' );
			}
		}
	} );

	document.addEventListener( 'toggle', function ( e ) {
		if ( e.target && 'di-desplegable' === e.target.id && e.target.open ) {
			var campo = document.getElementById( 'di-nombre' );
			if ( campo && document.activeElement !== campo ) {
				campo.focus( { preventScroll: true } );
			}
		}
	}, true );

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', alLlegar );
	} else {
		alLlegar();
	}
	window.addEventListener( 'hashchange', alLlegar );
}() );
