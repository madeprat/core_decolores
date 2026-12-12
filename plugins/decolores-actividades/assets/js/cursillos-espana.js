/**
 * Filtros de «Cursillos en otras diócesis»: muestran u ocultan sin recargar la página.
 */
( function () {
	'use strict';

	document.querySelectorAll( '.decolores-espana' ).forEach( function ( raiz ) {
		var form = raiz.querySelector( '.de-filtros' );
		if ( ! form ) {
			return;
		}
		var selects = form.querySelectorAll( 'select[data-filtro]' );
		var cuenta = raiz.querySelector( '.de-espana__cuenta' );
		var vacio = raiz.querySelector( '[data-sin-resultados]' );

		function aplicar() {
			var filtros = {};
			selects.forEach( function ( s ) {
				filtros[ s.getAttribute( 'data-filtro' ) ] = s.value;
			} );
			var visibles = 0;
			raiz.querySelectorAll( '[data-grupo]' ).forEach( function ( grupo ) {
				var enGrupo = 0;
				grupo.querySelectorAll( '.de-esp' ).forEach( function ( item ) {
					var ok = Object.keys( filtros ).every( function ( clave ) {
						return ! filtros[ clave ] || item.getAttribute( 'data-' + clave ) === filtros[ clave ];
					} );
					item.hidden = ! ok;
					if ( ok ) {
						enGrupo++;
					}
				} );
				grupo.hidden = 0 === enGrupo;
				visibles += enGrupo;
			} );
			if ( cuenta ) {
				cuenta.textContent = 1 === visibles
					? cuenta.getAttribute( 'data-plantilla-uno' )
					: cuenta.getAttribute( 'data-plantilla' ).replace( '%d', visibles );
			}
			if ( vacio ) {
				vacio.hidden = visibles > 0;
			}
		}

		form.hidden = false;
		form.addEventListener( 'change', aplicar );
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
		} );
	} );
} )();
