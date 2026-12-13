/**
 * Botones de teléfono: en el móvil llaman; en un ordenador (sin pantalla táctil) copian el número y lo avisan,
 * porque ahí «llamar» no hace nada. El plugin De Colores · Inscripción lleva el mismo archivo: el primero que se carga lo hace.
 */
( function () {
	'use strict';
	if ( window.decoloresTelefono ) {
		return;
	}
	window.decoloresTelefono = true;

	function esOrdenador() {
		return window.matchMedia && window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	}

	function avisar( enlace, texto ) {
		var aviso = document.createElement( 'span' );
		aviso.className = 'decolores-copiado';
		aviso.setAttribute( 'role', 'status' );
		aviso.textContent = texto;
		aviso.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:99999;padding:12px 20px;border-radius:999px;background:#1e3663;color:#fff;font:600 15px/1.3 system-ui,sans-serif;box-shadow:0 6px 20px rgba(0,0,0,.25)';
		document.body.appendChild( aviso );
		setTimeout( function () { aviso.remove(); }, 2600 );
	}

	// En el ordenador, el botón dice al pasar el ratón que copia el número.
	if ( esOrdenador() ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			document.querySelectorAll( 'a[href^="tel:"]' ).forEach( function ( a ) {
				if ( ! a.title ) {
					a.title = a.getAttribute( 'data-copiar' ) || ( ( document.documentElement.lang || 'es' ).indexOf( 'en' ) === 0 ? 'Copy the number' : 'Copiar el número' );
				}
			} );
		} );
	}

	document.addEventListener( 'click', function ( e ) {
		var enlace = e.target.closest ? e.target.closest( 'a[href^="tel:"]' ) : null;
		if ( ! enlace || ! esOrdenador() || ! navigator.clipboard ) {
			return;
		}
		e.preventDefault();
		var numero = decodeURIComponent( enlace.getAttribute( 'href' ).slice( 4 ) );
		var copiado = ( document.documentElement.lang || 'es' ).indexOf( 'en' ) === 0 ? 'Number copied: ' : ( ( document.documentElement.lang || '' ).indexOf( 'ca' ) === 0 ? 'Número copiat: ' : 'Número copiado: ' );
		navigator.clipboard.writeText( numero ).then( function () {
			avisar( enlace, copiado + numero );
		}, function () {
			window.location.href = enlace.getAttribute( 'href' );
		} );
	} );
} )();
