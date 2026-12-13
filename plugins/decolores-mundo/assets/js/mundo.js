/**
 * «El mundo está de Cursillo»: globo que gira con los Cursillos, palancas y mural.
 * Datos en el atributo data-mundo del contenedor (los pone el bloque en PHP).
 */
( function () {
	'use strict';

	var COLORES = { propio: '#C88A28', ahora: '#E0533D', proximo: '#6BA3D6' };
	var ARCOIRIS = [ '#E0533D', '#F08A2C', '#F4C430', '#4CAF6A', '#3D8BD9', '#8E5CC9' ];

	function el( etiqueta, clase, texto ) {
		var n = document.createElement( etiqueta );
		if ( clase ) {
			n.className = clase;
		}
		if ( undefined !== texto && null !== texto ) {
			n.textContent = texto;
		}
		return n;
	}

	function formato( texto, valor ) {
		return String( texto ).replace( /%(?:1\$)?[sd]/, valor );
	}

	function webgl() {
		try {
			var c = document.createElement( 'canvas' );
			return !! ( window.WebGLRenderingContext && ( c.getContext( 'webgl' ) || c.getContext( 'experimental-webgl' ) ) );
		} catch ( e ) {
			return false;
		}
	}

	function iniciar( raiz ) {
		var D;
		try {
			D = JSON.parse( raiz.getAttribute( 'data-mundo' ) || '{}' );
		} catch ( e ) {
			return;
		}
		var T = D.textos || {};
		var cursillos = D.cursillos || [];
		var resumen = D.resumen || { cuentas: {}, arcos: [], mural: [] };
		var porClave = {};
		cursillos.forEach( function ( c ) {
			porClave[ c.clave ] = c;
		} );

		var nombresPais = null;
		try {
			nombresPais = new Intl.DisplayNames( [ D.idioma || 'es' ], { type: 'region' } );
		} catch ( e ) {
			nombresPais = null;
		}
		var fechaCorta;
		try {
			fechaCorta = new Intl.DateTimeFormat( D.idioma || 'es', { day: 'numeric', month: 'short' } );
		} catch ( e ) {
			fechaCorta = { format: function ( d ) { return d.toISOString().slice( 0, 10 ); } };
		}

		function fecha( iso ) {
			return fechaCorta.format( new Date( iso + 'T12:00:00' ) );
		}
		function fechas( c ) {
			return c.inicio === c.fin ? fecha( c.inicio ) : fecha( c.inicio ) + ' – ' + fecha( c.fin );
		}
		function titulo( c ) {
			return null === c.numero ? T.cursillo : formato( T.cursillo_n, c.numero );
		}
		function lugar( origen ) {
			if ( 0 === origen.indexOf( 'p:' ) ) {
				var codigo = origen.slice( 2 );
				return nombresPais ? nombresPais.of( codigo ) : codigo;
			}
			return ( D.diocesis || {} )[ origen.slice( 2 ) ] || origen.slice( 2 );
		}
		function coordenadas( origen ) {
			var L = D.lugares || {};
			if ( 0 === origen.indexOf( 'p:' ) ) {
				return ( L.paises || {} )[ origen.slice( 2 ) ] || null;
			}
			return ( L.diocesis || {} )[ origen.slice( 2 ) ] || null;
		}
		function color( c ) {
			return c.propio ? COLORES.propio : ( c.ahora ? COLORES.ahora : COLORES.proximo );
		}

		// ── Estructura ─────────────────────────────────────────────
		raiz.textContent = '';
		var cabecera = el( 'header', 'dm-cabecera' );
		cabecera.appendChild( el( 'p', 'dm-etiqueta', T.titulo ) );
		cabecera.appendChild( el( 'p', 'dm-intro', T.intro ) );
		raiz.appendChild( cabecera );

		var cifras = el( 'div', 'dm-cifras' );
		function cifra( valor, texto, clase ) {
			var c = el( 'div', 'dm-cifra ' + ( clase || '' ) );
			var v = el( 'span', 'dm-cifra__valor', String( valor ) );
			c.appendChild( v );
			c.appendChild( el( 'span', 'dm-cifra__texto', texto ) );
			cifras.appendChild( c );
			return v;
		}
		var nAhora = cursillos.filter( function ( c ) { return c.ahora; } ).length;
		cifra( nAhora, T.ahora, 'is-ahora' );
		cifra( cursillos.length - nAhora, T.proximos );
		var totalPalancas = function () {
			return Object.keys( resumen.cuentas || {} ).reduce( function ( s, k ) { return s + resumen.cuentas[ k ]; }, 0 );
		};
		var vPalancas = cifra( totalPalancas(), T.palancas, 'is-palancas' );
		raiz.appendChild( cifras );

		var escena = el( 'div', 'dm-escena' );
		var lienzo = el( 'div', 'dm-globo' );
		var girar = el( 'button', 'dm-girar', T.parar );
		girar.type = 'button';
		var leyenda = el( 'ul', 'dm-leyenda' );
		[ [ 'propio', T.nuestra ], [ 'ahora', T.en_curso ], [ 'proximo', T.proximo ] ].forEach( function ( l ) {
			var li = el( 'li', '', l[ 1 ] );
			li.style.setProperty( '--dm-punto', COLORES[ l[ 0 ] ] );
			leyenda.appendChild( li );
		} );
		var marco = el( 'div', 'dm-marco' );
		marco.appendChild( lienzo );
		marco.appendChild( girar );
		marco.appendChild( leyenda );
		escena.appendChild( marco );
		var panel = el( 'aside', 'dm-panel' );
		escena.appendChild( panel );
		raiz.appendChild( escena );

		var muro = el( 'section', 'dm-muro' );
		raiz.appendChild( muro );

		if ( ! cursillos.length ) {
			panel.appendChild( el( 'p', 'dm-aviso', T.vacio ) );
		}

		// ── Globo ───────────────────────────────────────────────────
		var globo = null;
		var girando = true;
		var reanudar = null;
		var seleccion = null;

		function puntos() {
			return cursillos.filter( function ( c ) { return null !== c.lat; } ).map( function ( c ) {
				return { c: c, lat: c.lat, lng: c.lng, color: color( c ), sel: seleccion === c.clave };
			} );
		}
		function anillos() {
			return puntos().filter( function ( p ) { return p.c.ahora || p.c.propio || p.sel; } );
		}
		function arcos( extra ) {
			var lista = ( resumen.arcos || [] ).map( function ( a, i ) {
				var o = coordenadas( a.origen );
				var c = porClave[ a.clave ];
				if ( ! o || ! c || null === c.lat ) {
					return null;
				}
				return {
					slat: o[ 0 ], slng: o[ 1 ], elat: c.lat, elng: c.lng,
					colores: [ ARCOIRIS[ i % ARCOIRIS.length ], ARCOIRIS[ ( i + 2 ) % ARCOIRIS.length ] ],
					grosor: Math.min( 1.4, 0.35 + Math.log2( a.n + 1 ) * 0.3 ),
					etiqueta: lugar( a.origen ) + ' → ' + titulo( c ) + ' · ' + c.diocesis,
				};
			} ).filter( Boolean );
			return extra ? lista.concat( extra ) : lista;
		}
		function pausar( ms ) {
			if ( ! globo ) {
				return;
			}
			globo.controls().autoRotate = false;
			clearTimeout( reanudar );
			if ( girando ) {
				reanudar = setTimeout( function () { globo.controls().autoRotate = true; }, ms );
			}
		}
		function pintarGlobo( extra ) {
			if ( globo ) {
				globo.pointsData( puntos() ).ringsData( anillos() ).arcsData( arcos( extra ) );
			}
		}

		if ( 'function' === typeof window.Globe && webgl() ) {
			try {
				globo = window.Globe()( lienzo )
					.globeImageUrl( D.textura )
					.backgroundColor( 'rgba(0,0,0,0)' )
					.showAtmosphere( true )
					.atmosphereColor( '#C88A28' )
					.atmosphereAltitude( 0.2 )
					.pointColor( function ( p ) { return p.color; } )
					.pointAltitude( function ( p ) { return p.sel ? 0.09 : 0.04; } )
					.pointRadius( function ( p ) { return p.sel ? 0.75 : ( p.c.propio ? 0.6 : 0.42 ); } )
					.pointLabel( function ( p ) {
						var d = document.createElement( 'div' );
						d.className = 'dm-etiqueta-globo';
						d.appendChild( el( 'strong', '', p.c.diocesis ) );
						d.appendChild( el( 'span', '', titulo( p.c ) + ' · ' + fechas( p.c ) ) );
						return d.outerHTML;
					} )
					.onPointClick( function ( p ) { elegir( p.c.clave, true ); } )
					.ringColor( function ( p ) {
						var rgb = p.color === COLORES.propio ? '200,138,40' : ( p.color === COLORES.ahora ? '224,83,61' : '107,163,214' );
						return function ( t ) { return 'rgba(' + rgb + ',' + Math.max( 0, 1 - t ) + ')'; };
					} )
					.ringMaxRadius( function ( p ) { return p.sel ? 5 : 2.6; } )
					.ringPropagationSpeed( 1.4 )
					.ringRepeatPeriod( 1500 )
					.arcStartLat( function ( a ) { return a.slat; } )
					.arcStartLng( function ( a ) { return a.slng; } )
					.arcEndLat( function ( a ) { return a.elat; } )
					.arcEndLng( function ( a ) { return a.elng; } )
					.arcColor( function ( a ) { return a.colores; } )
					.arcStroke( function ( a ) { return a.grosor; } )
					.arcAltitudeAutoScale( 0.45 )
					.arcDashLength( 0.45 )
					.arcDashGap( 0.25 )
					.arcDashAnimateTime( 1800 )
					.arcLabel( function ( a ) { return a.etiqueta.replace( /[&<>"]/g, function ( x ) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ x ]; } ); } );

				globo.pointOfView( { lat: 30, lng: -12, altitude: 2.2 }, 0 );
				var controles = globo.controls();
				controles.autoRotate = true;
				controles.autoRotateSpeed = 0.5;
				controles.enableZoom = true;
				controles.minDistance = 130;
				controles.maxDistance = 420;
				lienzo.addEventListener( 'pointerdown', function () { pausar( 7000 ); } );
				lienzo.addEventListener( 'wheel', function () { pausar( 7000 ); }, { passive: true } );

				var ajustar = function () {
					globo.width( lienzo.clientWidth ).height( lienzo.clientHeight );
				};
				ajustar();
				if ( window.ResizeObserver ) {
					new ResizeObserver( ajustar ).observe( lienzo );
				}
				pintarGlobo();
			} catch ( e ) {
				globo = null;
			}
		}
		if ( ! globo ) {
			raiz.classList.add( 'is-sin-globo' );
			girar.hidden = true;
			var aviso = el( 'p', 'dm-aviso', T.sin_3d );
			lienzo.appendChild( aviso );
		}

		girar.addEventListener( 'click', function () {
			girando = ! girando;
			girar.textContent = girando ? T.parar : T.girar;
			if ( globo ) {
				globo.controls().autoRotate = girando;
			}
		} );

		// ── Panel ───────────────────────────────────────────────────
		function fila( c ) {
			var b = el( 'button', 'dm-fila' + ( c.propio ? ' is-propio' : '' ) );
			b.type = 'button';
			b.style.setProperty( '--dm-punto', color( c ) );
			b.appendChild( el( 'span', 'dm-fila__diocesis', c.diocesis ) );
			b.appendChild( el( 'span', 'dm-fila__detalle', titulo( c ) + ' · ' + fechas( c ) ) );
			b.addEventListener( 'click', function () { elegir( c.clave, true ); } );
			return b;
		}

		function lista() {
			panel.textContent = '';
			panel.appendChild( el( 'p', 'dm-panel__ayuda', T.elige ) );
			var ahora = cursillos.filter( function ( c ) { return c.ahora; } );
			var proximos = cursillos.filter( function ( c ) { return ! c.ahora; } );
			if ( ahora.length ) {
				panel.appendChild( el( 'h3', 'dm-panel__titulo is-ahora', T.ahora ) );
				ahora.forEach( function ( c ) { panel.appendChild( fila( c ) ); } );
			}
			if ( proximos.length ) {
				panel.appendChild( el( 'h3', 'dm-panel__titulo', T.proximos ) );
				proximos.slice( 0, 12 ).forEach( function ( c ) { panel.appendChild( fila( c ) ); } );
			}
		}

		function selector( nombre, etiqueta, grupos ) {
			var p = el( 'p', 'dm-campo' );
			var id = 'dm-' + nombre + '-' + Math.random().toString( 36 ).slice( 2, 7 );
			var l = el( 'label', '', etiqueta );
			l.htmlFor = id;
			var s = el( 'select' );
			s.id = id;
			s.name = nombre;
			grupos.forEach( function ( g ) {
				var destino = s;
				if ( g.titulo ) {
					destino = document.createElement( 'optgroup' );
					destino.label = g.titulo;
					s.appendChild( destino );
				}
				g.opciones.forEach( function ( o ) {
					var op = el( 'option', '', o[ 1 ] );
					op.value = o[ 0 ];
					destino.appendChild( op );
				} );
			} );
			p.appendChild( l );
			p.appendChild( s );
			return { nodo: p, select: s };
		}

		function formulario( c, tarjeta ) {
			var f = el( 'form', 'dm-formulario' );
			var dioc = Object.keys( D.diocesis || {} ).map( function ( k ) { return [ 'd:' + k, D.diocesis[ k ] ]; } );
			var paises = ( D.paises || [] ).filter( function ( k ) { return 'ES' !== k; } ).map( function ( k ) {
				return [ 'p:' + k, nombresPais ? nombresPais.of( k ) : k ];
			} ).sort( function ( a, b ) { return a[ 1 ].localeCompare( b[ 1 ] ); } );
			var origen = selector( 'origen', T.desde, [ { titulo: T.diocesis_es, opciones: dioc }, { titulo: T.otros_paises, opciones: paises } ] );
			var claveSede = Object.keys( D.diocesis || {} ).filter( function ( k ) { return D.diocesis[ k ] === c.diocesis; } )[ 0 ];
			if ( claveSede ) {
				origen.select.value = 'd:' + claveSede;
			}
			var mensaje = selector( 'mensaje', T.mensaje, [ { opciones: ( D.mensajes || [] ).map( function ( m, i ) { return [ String( i ), m ]; } ) } ] );
			var trampa = el( 'input', 'dm-trampa' );
			trampa.name = 'web';
			trampa.tabIndex = -1;
			trampa.autocomplete = 'off';
			trampa.setAttribute( 'aria-hidden', 'true' );
			var boton = el( 'button', 'dm-boton', T.enviar );
			boton.type = 'submit';
			var estado = el( 'p', 'dm-estado' );
			estado.setAttribute( 'role', 'status' );
			f.appendChild( origen.nodo );
			f.appendChild( mensaje.nodo );
			f.appendChild( trampa );
			f.appendChild( el( 'p', 'dm-privacidad', T.privacidad ) );
			f.appendChild( boton );
			f.appendChild( estado );

			f.addEventListener( 'submit', function ( ev ) {
				ev.preventDefault();
				boton.disabled = true;
				boton.textContent = T.enviando;
				estado.textContent = '';
				fetch( D.rest, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					credentials: 'omit',
					body: JSON.stringify( { clave: c.clave, origen: origen.select.value, mensaje: mensaje.select.value, ficha: D.ficha, web: trampa.value } ),
				} ).then( function ( r ) {
					return r.json();
				} ).then( function ( r ) {
					if ( ! r || ! r.ok ) {
						throw new Error( r && r.error ? r.error : T.error );
					}
					resumen = r.resumen || resumen;
					vPalancas.textContent = String( totalPalancas() );
					var o = coordenadas( origen.select.value );
					pintarGlobo( o && null !== c.lat ? [ { slat: o[ 0 ], slng: o[ 1 ], elat: c.lat, elng: c.lng, colores: ARCOIRIS.slice( 0, 3 ), grosor: 1.6, etiqueta: '' } ] : null );
					f.replaceWith( el( 'p', 'dm-gracias', T.gracias ) );
					contador( c, tarjeta );
					pintarMuro();
				} ).catch( function ( e ) {
					estado.textContent = e && e.message ? e.message : T.error;
					boton.disabled = false;
					boton.textContent = T.enviar;
				} );
			} );
			return f;
		}

		function contador( c, tarjeta ) {
			var n = ( resumen.cuentas || {} )[ c.clave ] || 0;
			var previo = tarjeta.querySelector( '.dm-tarjeta__palancas' );
			if ( previo ) {
				previo.remove();
			}
			if ( n ) {
				tarjeta.insertBefore( el( 'p', 'dm-tarjeta__palancas', n + ' · ' + T.palancas ), tarjeta.querySelector( '.dm-tarjeta__accion' ) );
			}
		}

		function elegir( clave, volar ) {
			var c = porClave[ clave ];
			if ( ! c ) {
				return;
			}
			seleccion = clave;
			pintarGlobo();
			if ( globo && volar && null !== c.lat ) {
				pausar( 12000 );
				globo.pointOfView( { lat: c.lat, lng: c.lng, altitude: 1.5 }, 1100 );
			}
			panel.textContent = '';
			var volver = el( 'button', 'dm-volver', '← ' + T.cerrar );
			volver.type = 'button';
			volver.addEventListener( 'click', function () {
				seleccion = null;
				pintarGlobo();
				lista();
			} );
			panel.appendChild( volver );

			var tarjeta = el( 'article', 'dm-tarjeta' + ( c.propio ? ' is-propio' : '' ) );
			tarjeta.style.setProperty( '--dm-punto', color( c ) );
			tarjeta.appendChild( el( 'p', 'dm-tarjeta__estado', c.ahora ? T.en_curso : T.proximo ) );
			tarjeta.appendChild( el( 'h3', 'dm-tarjeta__diocesis', c.diocesis ) );
			var t = el( 'p', 'dm-tarjeta__titulo', titulo( c ) );
			if ( c.tipo ) {
				t.appendChild( el( 'span', 'dm-tipo', c.tipo ) );
			}
			tarjeta.appendChild( t );
			tarjeta.appendChild( el( 'p', 'dm-tarjeta__fechas', fechas( c ) ) );
			var accion = el( 'div', 'dm-tarjeta__accion' );
			tarjeta.appendChild( accion );
			contador( c, tarjeta );

			if ( c.propio && c.abierto ) {
				accion.appendChild( formulario( c, tarjeta ) );
			} else if ( c.propio ) {
				accion.appendChild( el( 'p', 'dm-nota', T.aun_no ) );
			} else if ( c.correo ) {
				accion.appendChild( el( 'p', 'dm-nota', T.no_web ) );
				var a = el( 'a', 'dm-boton', T.correo );
				a.href = 'mailto:' + c.correo + '?subject=' + encodeURIComponent( formato( T.asunto, titulo( c ) + ' · ' + c.diocesis ) );
				accion.appendChild( a );
			} else {
				accion.appendChild( el( 'p', 'dm-nota', T.sin_correo ) );
			}
			panel.appendChild( tarjeta );
		}

		// ── Mural ───────────────────────────────────────────────────
		function pintarMuro() {
			muro.textContent = '';
			muro.appendChild( el( 'h3', 'dm-muro__titulo', T.muro ) );
			var mural = resumen.mural || [];
			if ( ! mural.length ) {
				muro.appendChild( el( 'p', 'dm-nota', T.muro_vacio ) );
				return;
			}
			var ul = el( 'ul', 'dm-muro__lista' );
			mural.forEach( function ( p, i ) {
				var c = porClave[ p.clave ];
				var li = el( 'li', 'dm-luz' );
				li.style.setProperty( '--dm-luz', ARCOIRIS[ i % ARCOIRIS.length ] );
				li.appendChild( el( 'p', 'dm-luz__mensaje', '«' + p.mensaje + '»' ) );
				li.appendChild( el( 'p', 'dm-luz__ruta', lugar( p.origen ) + ' → ' + ( c ? titulo( c ) + ' · ' + c.diocesis : '' ) ) );
				ul.appendChild( li );
			} );
			muro.appendChild( ul );
		}

		lista();
		pintarMuro();
	}

	function todo() {
		document.querySelectorAll( '.decolores-mundo[data-mundo]' ).forEach( iniciar );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', todo );
	} else {
		todo();
	}
} )();
