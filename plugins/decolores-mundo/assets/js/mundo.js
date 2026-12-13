/**
 * «El mundo está de Cursillo». La página responde por orden a cuatro preguntas: quién está de Cursillo ahora,
 * cómo acompañarle (la palanca), qué está llegando (mural) y cuándo son los próximos. El fondo oscuro queda solo
 * para el globo. Más opciones: modo presentación, pantalla completa, compartir con QR, «Guardar recuerdo», CSV.
 * Datos en el atributo data-mundo del contenedor (los pone el bloque en PHP).
 */
( function () {
	'use strict';

	var COLORES = { propio: '#C88A28', ahora: '#E0533D', proximo: '#6BA3D6' };
	var RGB = { '#C88A28': '200,138,40', '#E0533D': '224,83,61', '#6BA3D6': '107,163,214' };
	var ARCOIRIS = [ '#E0533D', '#F08A2C', '#F4C430', '#4CAF6A', '#3D8BD9', '#8E5CC9' ];
	var VISTA_MUNDO = { lat: 30, lng: -12, altitude: 2.2 };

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

	function boton( clase, texto, titulo ) {
		var b = el( 'button', clase, texto );
		b.type = 'button';
		if ( titulo ) {
			b.title = titulo;
			b.setAttribute( 'aria-label', titulo );
		}
		return b;
	}

	function formato( texto, valor ) {
		return String( texto ).replace( /%(?:1\$)?[sd]/, valor );
	}

	function sinAcentos( s ) {
		return String( s ).toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' );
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
			return null === c.numero ? T.cursillo : formato( T.cursillo_n, c.numero ).replace( / (\d)/, '\u00a0$1' );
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
		function cuantas( c ) {
			return ( resumen.cuentas || {} )[ c.clave ] || 0;
		}
		function totalPalancas() {
			return Object.keys( resumen.cuentas || {} ).reduce( function ( s, k ) { return s + resumen.cuentas[ k ]; }, 0 );
		}
		function enlace( c, palanca ) {
			var u = new URL( window.location.href );
			u.hash = '';
			u.searchParams.delete( 'cursillo' );
			u.searchParams.delete( 'accion' );
			if ( c ) {
				u.searchParams.set( 'cursillo', c.clave );
				if ( palanca ) {
					u.searchParams.set( 'accion', 'palanca' );
				}
			}
			return u.href;
		}

		// ── Filtros ─────────────────────────────────────────────────
		var filtro = { texto: '', estado: '', tipo: '' };
		function visibles() {
			var t = sinAcentos( filtro.texto.trim() );
			return cursillos.filter( function ( c ) {
				if ( 'ahora' === filtro.estado && ! c.ahora ) {
					return false;
				}
				if ( 'proximo' === filtro.estado && c.ahora ) {
					return false;
				}
				if ( 'propio' === filtro.estado && ! c.propio ) {
					return false;
				}
				if ( filtro.tipo && c.tipo !== filtro.tipo ) {
					return false;
				}
				return ! t || sinAcentos( c.diocesis + ' ' + ( c.numero || '' ) + ' ' + c.tipo ).indexOf( t ) > -1;
			} );
		}
		function activos() {
			return ( filtro.texto.trim() ? 1 : 0 ) + ( filtro.estado ? 1 : 0 ) + ( filtro.tipo ? 1 : 0 );
		}

		// ── Estructura ─────────────────────────────────────────────
		raiz.textContent = '';
		function seccion( clase, titulo, texto ) {
			var n = el( 'section', 'dm-seccion ' + clase );
			if ( titulo ) {
				n.appendChild( el( 'h3', 'dm-seccion__titulo', titulo ) );
			}
			if ( texto ) {
				n.appendChild( el( 'p', 'dm-seccion__texto', texto ) );
			}
			return n;
		}

		// 0. Presentación y acción principal
		var cabecera = el( 'header', 'dm-cabecera' );
		cabecera.appendChild( el( 'h2', 'dm-titulo', T.titulo ) );
		cabecera.appendChild( el( 'p', 'dm-intro', T.intro ) );
		var cta = el( 'div', 'dm-cta' );
		cabecera.appendChild( cta );
		cabecera.appendChild( el( 'p', 'dm-que-es', T.que_es ) );
		var cifras = el( 'p', 'dm-cifras' );
		cabecera.appendChild( cifras );
		raiz.appendChild( cabecera );

		// 1. ¿Quién está de Cursillo ahora?
		var sAhora = seccion( 'dm-ahora', T.ahora );
		var tarjetasAhora = el( 'div', 'dm-tarjetas' );
		sAhora.appendChild( tarjetasAhora );
		sAhora.appendChild( el( 'p', 'dm-nota dm-nota--diocesis', T.nota_diocesis ) );
		raiz.appendChild( sAhora );

		// 2. El globo: ¿cómo acompañarle?
		var escena = el( 'section', 'dm-escena' );
		escena.setAttribute( 'aria-label', T.globo );
		var marco = el( 'div', 'dm-marco' );
		var lienzo = el( 'div', 'dm-globo' );
		marco.appendChild( lienzo );

		var herramientas = el( 'nav', 'dm-herramientas' );
		// Iconos dibujados (no caracteres): así quedan centrados con cualquier fuente.
		var ICONOS = {
			mas: '<path d="M12 5v14M5 12h14"/>',
			menos: '<path d="M5 12h14"/>',
			mundo: '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.6 2.6 2.6 14.4 0 17M12 3.5c-2.6 2.6-2.6 14.4 0 17"/>',
			girar: '<path d="M19.5 12a7.5 7.5 0 1 1-2.2-5.3"/><path d="M19.5 4v4.5H15"/>',
		};
		function herramienta( clase, icono, titulo ) {
			var b = boton( clase, '', titulo );
			b.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + ICONOS[ icono ] + '</svg>';
			return b;
		}
		var hMas = herramienta( 'dm-herramienta', 'mas', T.acercar );
		var hMenos = herramienta( 'dm-herramienta', 'menos', T.alejar );
		var hMundo = herramienta( 'dm-herramienta', 'mundo', T.vista_mundo );
		var hGirar = herramienta( 'dm-herramienta is-activa', 'girar', T.girar );
		[ hMas, hMenos, hMundo, hGirar ].forEach( function ( b ) { herramientas.appendChild( b ); } );
		marco.appendChild( herramientas );

		var opciones = el( 'div', 'dm-opciones' );
		var bOpciones = boton( 'dm-opciones__boton', T.mas_opciones );
		bOpciones.setAttribute( 'aria-expanded', 'false' );
		var menuOpciones = el( 'div', 'dm-opciones__menu' );
		menuOpciones.hidden = true;
		var bPresentar = boton( 'dm-opcion', '▶ ' + T.presentar );
		var bPantalla = boton( 'dm-opcion', '⛶ ' + T.pantalla );
		var bCompartir = boton( 'dm-opcion', '↗ ' + T.compartir );
		var bRecuerdo = boton( 'dm-opcion', '⎙ ' + T.recuerdo );
		[ bPresentar, bPantalla, bCompartir, bRecuerdo ].forEach( function ( b ) { menuOpciones.appendChild( b ); } );
		opciones.appendChild( bOpciones );
		opciones.appendChild( menuOpciones );
		marco.appendChild( opciones );

		var leyenda = el( 'ul', 'dm-leyenda' );
		[ [ 'propio', T.nuestra ], [ 'ahora', T.en_curso ], [ 'proximo', T.proximo ] ].forEach( function ( l ) {
			var li = el( 'li', '', l[ 1 ] );
			li.style.setProperty( '--dm-punto', COLORES[ l[ 0 ] ] );
			leyenda.appendChild( li );
		} );
		marco.appendChild( leyenda );

		var revelacion = el( 'div', 'dm-revelacion' );
		revelacion.setAttribute( 'aria-live', 'polite' );
		marco.appendChild( revelacion );

		escena.appendChild( marco );
		var detalle = el( 'aside', 'dm-detalle' );
		detalle.setAttribute( 'aria-live', 'polite' );
		escena.appendChild( detalle );
		raiz.appendChild( escena );

		// 3. ¿Qué está llegando?
		var muro = seccion( 'dm-muro' );
		raiz.appendChild( muro );

		// 4. ¿Cuándo son los próximos?
		var listado = seccion( 'dm-listado' );
		var cuerpoListado = el( 'div', 'dm-listado__cuerpo' );
		var listaEntera = false;
		var LISTA_CORTA = 6;
		raiz.appendChild( listado );

		var panelFiltros = el( 'form', 'dm-filtros' );
		var fTexto = el( 'input' );
		fTexto.type = 'search';
		fTexto.placeholder = T.buscar;
		fTexto.setAttribute( 'aria-label', T.buscar );
		var fEstado = el( 'select' );
		fEstado.setAttribute( 'aria-label', T.estado );
		[ [ '', T.todos_estados ], [ 'ahora', T.en_curso ], [ 'proximo', T.proximo ], [ 'propio', T.nuestra ] ].forEach( function ( o ) {
			var op = el( 'option', '', o[ 1 ] );
			op.value = o[ 0 ];
			fEstado.appendChild( op );
		} );
		var fTipo = el( 'select' );
		fTipo.setAttribute( 'aria-label', T.tipo );
		var opT = el( 'option', '', T.todos_tipos );
		opT.value = '';
		fTipo.appendChild( opT );
		Array.from( new Set( cursillos.map( function ( c ) { return c.tipo; } ).filter( Boolean ) ) ).sort().forEach( function ( t ) {
			var op = el( 'option', '', t );
			op.value = t;
			fTipo.appendChild( op );
		} );
		[ fTexto, fEstado, fTipo ].forEach( function ( n ) { panelFiltros.appendChild( n ); } );

		// ── Globo ───────────────────────────────────────────────────
		var globo = null;
		var girando = true;
		var reanudar = null;
		var seleccion = null;
		var extraArcos = [];

		function puntos() {
			return visibles().filter( function ( c ) { return null !== c.lat; } ).map( function ( c ) {
				return { c: c, lat: c.lat, lng: c.lng, color: color( c ), sel: seleccion === c.clave };
			} );
		}
		function anillos() {
			return puntos().filter( function ( p ) { return p.c.ahora || p.c.propio || p.sel; } );
		}
		function arcos() {
			var claves = {};
			visibles().forEach( function ( c ) { claves[ c.clave ] = true; } );
			return ( resumen.arcos || [] ).map( function ( a, i ) {
				var o = coordenadas( a.origen );
				var c = porClave[ a.clave ];
				if ( ! o || ! c || null === c.lat || ! claves[ c.clave ] ) {
					return null;
				}
				return {
					slat: o[ 0 ], slng: o[ 1 ], elat: c.lat, elng: c.lng,
					colores: [ ARCOIRIS[ i % ARCOIRIS.length ], ARCOIRIS[ ( i + 2 ) % ARCOIRIS.length ] ],
					grosor: Math.min( 1.4, 0.35 + Math.log2( a.n + 1 ) * 0.3 ),
					etiqueta: lugar( a.origen ) + ' → ' + titulo( c ) + ' · ' + c.diocesis,
				};
			} ).filter( Boolean ).concat( extraArcos );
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
		function pintarGlobo() {
			if ( globo ) {
				globo.pointsData( puntos() ).ringsData( anillos() ).arcsData( arcos() );
			}
		}
		function volarA( c, altitud ) {
			if ( globo && c && null !== c.lat ) {
				pausar( 12000 );
				globo.pointOfView( { lat: c.lat, lng: c.lng, altitude: altitud || 1.5 }, 1100 );
			}
		}
		function escapar( s ) {
			return String( s ).replace( /[&<>"]/g, function ( x ) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ x ]; } );
		}

		if ( 'function' === typeof window.Globe && webgl() ) {
			try {
				globo = window.Globe()( lienzo )
					.globeImageUrl( D.textura )
					.backgroundColor( 'rgba(0,0,0,0)' )
					.showAtmosphere( true )
					.atmosphereColor( '#8fc3f2' )
					.atmosphereAltitude( 0.2 )
					.pointColor( function ( p ) { return p.color; } )
					.pointAltitude( function ( p ) { return p.sel ? 0.09 : 0.04; } )
					.pointRadius( function ( p ) { return p.sel ? 0.75 : ( p.c.propio ? 0.6 : 0.42 ); } )
					.pointLabel( function ( p ) {
						return '<div class="dm-etiqueta-globo"><strong>' + escapar( p.c.diocesis ) + '</strong><span>' + escapar( titulo( p.c ) + ' · ' + fechas( p.c ) ) + '</span></div>';
					} )
					.onPointClick( function ( p ) { elegir( p.c.clave, true ); } )
					.ringColor( function ( p ) {
						var rgb = RGB[ p.color ] || '107,163,214';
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
					.arcLabel( function ( a ) { return escapar( a.etiqueta ); } );

				globo.pointOfView( VISTA_MUNDO, 0 );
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
			} catch ( e ) {
				globo = null;
			}
		}
		if ( ! globo ) {
			raiz.classList.add( 'is-sin-globo' );
			herramientas.hidden = true;
			bPresentar.hidden = true;
			lienzo.appendChild( el( 'p', 'dm-aviso', T.sin_3d ) );
		}
		function marcoVisible() {
			escena.scrollIntoView( { behavior: 'smooth', block: 'start' } );
		}

		function altitud( delta ) {
			if ( ! globo ) {
				return;
			}
			var p = globo.pointOfView();
			pausar( 8000 );
			globo.pointOfView( { lat: p.lat, lng: p.lng, altitude: Math.max( 0.6, Math.min( 4, p.altitude + delta ) ) }, 450 );
		}
		hMas.addEventListener( 'click', function () { altitud( -0.45 ); } );
		hMenos.addEventListener( 'click', function () { altitud( 0.45 ); } );
		hMundo.addEventListener( 'click', function () {
			if ( globo ) {
				globo.pointOfView( VISTA_MUNDO, 850 );
			}
		} );
		hGirar.addEventListener( 'click', function () {
			girando = ! girando;
			hGirar.classList.toggle( 'is-activa', girando );
			if ( globo ) {
				globo.controls().autoRotate = girando;
			}
		} );

		// ── 0 y 1: acción principal y «De Cursillo ahora» ─────────
		function abiertoPropio() {
			return cursillos.filter( function ( c ) { return c.propio && c.abierto; } )[ 0 ] || null;
		}
		function pintarCta() {
			cta.textContent = '';
			var c = abiertoPropio();
			var b = boton( 'dm-boton dm-boton--grande', c ? formato( T.cta_enviar, titulo( c ) ) : T.cta_acompanar );
			b.addEventListener( 'click', function () {
				if ( c ) {
					elegir( c.clave, true, true );
					marcoVisible();
				} else {
					sAhora.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
			} );
			cta.appendChild( b );
		}
		function pintarCifras() {
			var v = visibles();
			var nA = v.filter( function ( c ) { return c.ahora; } ).length;
			cifras.textContent = '';
			[ [ nA, T.c_ahora, 'is-ahora' ], [ v.length - nA, T.c_proximos, '' ], [ totalPalancas(), T.c_palancas, 'is-palancas' ] ].forEach( function ( x, i ) {
				if ( i ) {
					cifras.appendChild( el( 'span', 'dm-cifras__sep', '·' ) );
				}
				var s = el( 'span', 'dm-cifra ' + x[ 2 ] );
				s.appendChild( el( 'strong', '', String( x[ 0 ] ) ) );
				s.appendChild( document.createTextNode( ' ' + x[ 1 ] ) );
				cifras.appendChild( s );
			} );
		}
		function botonAccion( c, alElegir ) {
			if ( c.propio && c.abierto ) {
				var b = boton( 'dm-boton', T.enviar_corto );
				b.addEventListener( 'click', function () { elegir( c.clave, true, true ); marcoVisible(); } );
				return b;
			}
			if ( ! c.propio && c.correo ) {
				var a = el( 'a', 'dm-boton dm-boton--claro', T.correo_corto );
				a.href = 'mailto:' + c.correo + '?subject=' + encodeURIComponent( formato( T.asunto, titulo( c ) + ' · ' + c.diocesis ) );
				return a;
			}
			var v = boton( 'dm-boton dm-boton--claro', T.ver_globo );
			v.addEventListener( 'click', function () { elegir( c.clave, true, false ); if ( alElegir ) { marcoVisible(); } } );
			return v;
		}
		function tarjetaCursillo( c ) {
			var t = el( 'article', 'dm-cursillo' + ( c.propio ? ' is-propio' : '' ) + ( c.ahora ? ' is-ahora' : '' ) );
			t.style.setProperty( '--dm-punto', color( c ) );
			t.appendChild( el( 'p', 'dm-cursillo__estado', c.propio ? T.nuestra : ( c.ahora ? T.en_curso : T.proximo ) ) );
			t.appendChild( el( 'h4', 'dm-cursillo__diocesis', c.diocesis ) );
			t.appendChild( el( 'p', 'dm-cursillo__datos', titulo( c ) + ( c.tipo ? ' · ' + c.tipo : '' ) + ' · ' + fechas( c ) ) );
			if ( cuantas( c ) ) {
				t.appendChild( el( 'p', 'dm-cursillo__palancas', formato( T.n_palancas, cuantas( c ) ) ) );
			}
			var acc = el( 'div', 'dm-cursillo__accion' );
			acc.appendChild( botonAccion( c, true ) );
			t.appendChild( acc );
			return t;
		}
		function pintarAhora() {
			tarjetasAhora.textContent = '';
			var ahora = cursillos.filter( function ( c ) { return c.ahora; } );
			var lista = ahora;
			if ( ! ahora.length ) {
				tarjetasAhora.appendChild( el( 'p', 'dm-nota', T.ahora_vacio ) );
				lista = cursillos.slice( 0, 3 );
			}
			lista.sort( function ( a, b ) { return Number( b.propio ) - Number( a.propio ); } ).forEach( function ( c ) {
				tarjetasAhora.appendChild( tarjetaCursillo( c ) );
			} );
		}

		// ── 2: ficha del Cursillo elegido, junto al globo ─────────
		function pintarAyuda() {
			detalle.textContent = '';
			detalle.classList.remove( 'is-elegido' );
			detalle.appendChild( el( 'p', 'dm-detalle__ayuda', T.elige ) );
			detalle.appendChild( el( 'p', 'dm-detalle__ayuda dm-detalle__ayuda--suave', T.ayuda_colores ) );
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
			var sede = Object.keys( D.diocesis || {} ).filter( function ( k ) { return D.diocesis[ k ] === c.diocesis; } )[ 0 ];
			if ( sede ) {
				origen.select.value = 'd:' + sede;
			}
			var mensaje = selector( 'mensaje', T.mensaje, [ { opciones: ( D.mensajes || [] ).map( function ( m, i ) { return [ String( i ), m ]; } ) } ] );
			var trampa = el( 'input', 'dm-trampa' );
			trampa.name = 'web';
			trampa.tabIndex = -1;
			trampa.autocomplete = 'off';
			trampa.setAttribute( 'aria-hidden', 'true' );
			var enviar = el( 'button', 'dm-boton', T.enviar );
			enviar.type = 'submit';
			var estado = el( 'p', 'dm-estado' );
			estado.setAttribute( 'role', 'status' );
			[ origen.nodo, mensaje.nodo, trampa, el( 'p', 'dm-privacidad', T.privacidad ), enviar, estado ].forEach( function ( n ) { f.appendChild( n ); } );

			f.addEventListener( 'submit', function ( ev ) {
				ev.preventDefault();
				enviar.disabled = true;
				enviar.textContent = T.enviando;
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
					var o = coordenadas( origen.select.value );
					if ( o && null !== c.lat ) {
						extraArcos.push( { slat: o[ 0 ], slng: o[ 1 ], elat: c.lat, elng: c.lng, colores: ARCOIRIS.slice( 0, 3 ), grosor: 1.6, etiqueta: lugar( origen.select.value ) + ' → ' + titulo( c ) } );
					}
					f.replaceWith( el( 'p', 'dm-gracias', T.gracias ) );
					contador( c, tarjeta );
					cifrasYResto();
					pintarAhora();
				} ).catch( function ( e ) {
					estado.textContent = e && e.message ? e.message : T.error;
					enviar.disabled = false;
					enviar.textContent = T.enviar;
				} );
			} );
			return f;
		}

		function contador( c, tarjeta ) {
			var previo = tarjeta.querySelector( '.dm-tarjeta__palancas' );
			if ( previo ) {
				previo.remove();
			}
			if ( cuantas( c ) ) {
				tarjeta.insertBefore( el( 'p', 'dm-tarjeta__palancas', formato( T.n_palancas, cuantas( c ) ) ), tarjeta.querySelector( '.dm-tarjeta__accion' ) );
			}
		}

		function accionPalanca( c, tarjeta, accion ) {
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
		}

		function elegir( clave, volar, abrirFormulario ) {
			var c = porClave[ clave ];
			if ( ! c ) {
				return;
			}
			seleccion = clave;
			pintarGlobo();
			if ( volar ) {
				volarA( c );
			}
			detalle.textContent = '';
			detalle.classList.add( 'is-elegido' );
			var volver = boton( 'dm-volver', '× ' + T.cerrar );
			volver.addEventListener( 'click', function () {
				seleccion = null;
				verTodas = false;
				pintarGlobo();
				pintarAyuda();
				pintarMuro();
			} );
			detalle.appendChild( volver );

			var tarjeta = el( 'article', 'dm-tarjeta' + ( c.propio ? ' is-propio' : '' ) );
			tarjeta.style.setProperty( '--dm-punto', color( c ) );
			tarjeta.appendChild( el( 'p', 'dm-tarjeta__estado', c.propio ? T.nuestra : ( c.ahora ? T.en_curso : T.proximo ) ) );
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
			accionPalanca( c, tarjeta, accion );
			var compartirEste = boton( 'dm-enlace', T.compartir_este );
			compartirEste.addEventListener( 'click', function () { compartir( c ); } );
			tarjeta.appendChild( compartirEste );
			detalle.appendChild( tarjeta );
			pintarMuro();
			if ( abrirFormulario ) {
				var s = tarjeta.querySelector( 'select' );
				if ( s ) {
					setTimeout( function () { s.focus( { preventScroll: true } ); }, 600 );
				}
			}
		}

		// ── Mural ───────────────────────────────────────────────────
		var verTodas = false;
		function pintarMuro() {
			muro.textContent = '';
			var cab = el( 'div', 'dm-seccion__cabecera' );
			var c = porClave[ seleccion ];
			var soloEste = c && ! verTodas;
			cab.appendChild( el( 'h3', 'dm-seccion__titulo', soloEste ? T.muro + ' · ' + c.diocesis : T.muro ) );
			var directo = el( 'span', 'dm-directo', T.directo );
			directo.hidden = ! cursillos.some( function ( x ) { return x.ahora; } );
			cab.appendChild( directo );
			if ( c ) {
				var todas = boton( 'dm-enlace', verTodas ? T.ver_este : T.ver_todas );
				todas.addEventListener( 'click', function () {
					verTodas = ! verTodas;
					pintarMuro();
				} );
				cab.appendChild( todas );
			}
			muro.appendChild( cab );
			var mural = ( resumen.mural || [] ).filter( function ( p ) { return ! soloEste || p.clave === c.clave; } );
			if ( ! mural.length ) {
				muro.appendChild( el( 'p', 'dm-nota', T.muro_vacio ) );
				return;
			}
			var ul = el( 'ul', 'dm-muro__lista' );
			mural.forEach( function ( p, i ) {
				var x = porClave[ p.clave ];
				var li = el( 'li', 'dm-luz' );
				li.style.setProperty( '--dm-luz', ARCOIRIS[ i % ARCOIRIS.length ] );
				li.appendChild( el( 'p', 'dm-luz__mensaje', '«' + p.mensaje + '»' ) );
				li.appendChild( el( 'p', 'dm-luz__ruta', lugar( p.origen ) + ' → ' + ( x ? titulo( x ) + ' · ' + x.diocesis : '' ) ) );
				ul.appendChild( li );
			} );
			muro.appendChild( ul );
		}

		// ── 4: próximos Cursillos ─────────────────────────────────
		function pintarListado() {
			if ( ! panelFiltros.parentNode ) {
				var cab = el( 'div', 'dm-seccion__cabecera' );
				cab.appendChild( el( 'h3', 'dm-seccion__titulo', T.proximos ) );
				listado.appendChild( cab );
				listado.appendChild( panelFiltros );
				listado.appendChild( cuerpoListado );
			}
			var cuerpo = cuerpoListado;
			cuerpo.textContent = '';
			// Los que están en curso ya salen arriba, salvo que se pidan con el filtro.
			var todos = visibles().filter( function ( c ) { return ! c.ahora || 'ahora' === filtro.estado; } );
			cuerpo.appendChild( el( 'p', 'dm-nota', formato( T.n_cursillos, todos.length ) ) );
			if ( ! todos.length ) {
				cuerpo.appendChild( el( 'p', 'dm-nota', cursillos.length ? T.sin_resultados : T.vacio ) );
			}
			var ol = el( 'ol', 'dm-listado__lista' );
			( listaEntera ? todos : todos.slice( 0, LISTA_CORTA ) ).forEach( function ( c ) {
				var li = el( 'li', 'dm-item' + ( c.propio ? ' is-propio' : '' ) );
				li.style.setProperty( '--dm-punto', color( c ) );
				var info = el( 'div', 'dm-item__info' );
				info.appendChild( el( 'strong', '', c.diocesis ) );
				info.appendChild( el( 'span', '', titulo( c ) + ( c.tipo ? ' · ' + c.tipo : '' ) + ' · ' + fechas( c ) ) );
				li.appendChild( info );
				li.appendChild( el( 'span', 'dm-item__estado', c.propio ? T.nuestra : ( c.ahora ? T.en_curso : T.proximo ) ) );
				li.appendChild( botonAccion( c, true ) );
				ol.appendChild( li );
			} );
			cuerpo.appendChild( ol );
			var pie = el( 'div', 'dm-listado__pie' );
			if ( todos.length > LISTA_CORTA ) {
				var mas = boton( 'dm-boton dm-boton--claro', listaEntera ? T.ver_menos : formato( T.ver_lista, todos.length ) );
				mas.setAttribute( 'aria-expanded', listaEntera ? 'true' : 'false' );
				mas.addEventListener( 'click', function () {
					listaEntera = ! listaEntera;
					pintarListado();
					if ( ! listaEntera ) {
						listado.scrollIntoView( { behavior: 'smooth', block: 'start' } );
					}
				} );
				pie.appendChild( mas );
			}
			if ( todos.length ) {
				var csv = boton( 'dm-enlace', T.csv );
				csv.addEventListener( 'click', descargarCsv );
				pie.appendChild( csv );
			}
			cuerpo.appendChild( pie );
		}

		function descargarCsv() {
			var celda = function ( v ) { return '"' + String( null === v || undefined === v ? '' : v ).replace( /"/g, '""' ) + '"'; };
			var filas = [ [ T.csv_diocesis, T.csv_numero, T.tipo, T.csv_inicio, T.csv_fin, T.estado, T.palancas ] ];
			visibles().forEach( function ( c ) {
				filas.push( [ c.diocesis, c.numero, c.tipo, c.inicio, c.fin, c.ahora ? T.en_curso : T.proximo, cuantas( c ) ] );
			} );
			var texto = '﻿' + filas.map( function ( f ) { return f.map( celda ).join( ';' ); } ).join( '\r\n' );
			var a = document.createElement( 'a' );
			a.href = URL.createObjectURL( new Blob( [ texto ], { type: 'text/csv;charset=utf-8' } ) );
			a.download = 'cursillos-' + new Date().toISOString().slice( 0, 10 ) + '.csv';
			document.body.appendChild( a );
			a.click();
			a.remove();
		}

		// ── Compartir con QR ────────────────────────────────────────
		var capa = null;
		function qrSvg( qr ) {
			var n = qr.getModuleCount();
			var m = 4;
			var lado = n + m * 2;
			var d = '';
			for ( var y = 0; y < n; y++ ) {
				for ( var x = 0; x < n; x++ ) {
					if ( qr.isDark( y, x ) ) {
						d += 'M' + ( x + m ) + ' ' + ( y + m ) + 'h1v1h-1z';
					}
				}
			}
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + lado + ' ' + lado + '" shape-rendering="crispEdges" role="img" aria-label="QR"><rect width="' + lado + '" height="' + lado + '" fill="#fff"/><path d="' + d + '" fill="#0a1430"/></svg>';
		}
		function qrPng( qr, nombre ) {
			var n = qr.getModuleCount();
			var e = 16;
			var m = 4;
			var lado = ( n + m * 2 ) * e;
			var cv = document.createElement( 'canvas' );
			cv.width = cv.height = lado;
			var ctx = cv.getContext( '2d' );
			ctx.fillStyle = '#fff';
			ctx.fillRect( 0, 0, lado, lado );
			ctx.fillStyle = '#0a1430';
			for ( var y = 0; y < n; y++ ) {
				for ( var x = 0; x < n; x++ ) {
					if ( qr.isDark( y, x ) ) {
						ctx.fillRect( ( x + m ) * e, ( y + m ) * e, e, e );
					}
				}
			}
			var a = document.createElement( 'a' );
			a.download = nombre;
			a.href = cv.toDataURL( 'image/png' );
			document.body.appendChild( a );
			a.click();
			a.remove();
		}
		function cerrarCapa() {
			if ( capa ) {
				capa.hidden = true;
			}
		}
		function compartir( c ) {
			var url = enlace( c, !! ( c && c.propio && c.abierto ) );
			var nombre = c ? titulo( c ) + ' · ' + c.diocesis : T.titulo;
			if ( ! capa ) {
				capa = el( 'div', 'dm-capa' );
				capa.innerHTML = '<div class="dm-hoja" role="dialog" aria-modal="true" tabindex="-1"><button type="button" class="dm-x" aria-label="' + escapar( T.cerrar ) + '">×</button><p class="dm-hoja__etiqueta"></p><h3 class="dm-hoja__titulo"></h3><div class="dm-qr"></div><p class="dm-nota dm-hoja__ayuda"></p><p class="dm-url"></p><div class="dm-hoja__acciones"><button type="button" class="dm-boton" data-copiar></button><a class="dm-accion" data-whatsapp target="_blank" rel="noopener">WhatsApp</a><button type="button" class="dm-accion" data-png></button></div><p class="dm-aviso-copia" role="status"></p></div>';
				( document.fullscreenElement === escena ? escena : document.body ).appendChild( capa );
				capa.addEventListener( 'click', function ( e ) {
					if ( e.target === capa || e.target.classList.contains( 'dm-x' ) ) {
						cerrarCapa();
					}
				} );
				document.addEventListener( 'keydown', function ( e ) {
					if ( 'Escape' === e.key ) {
						cerrarCapa();
					}
				} );
			}
			if ( document.fullscreenElement === escena && capa.parentNode !== escena ) {
				escena.appendChild( capa );
			} else if ( document.fullscreenElement !== escena && capa.parentNode !== document.body ) {
				document.body.appendChild( capa );
			}
			capa.querySelector( '.dm-hoja__etiqueta' ).textContent = T.compartir;
			capa.querySelector( '.dm-hoja__titulo' ).textContent = nombre;
			capa.querySelector( '.dm-hoja__ayuda' ).textContent = T.qr_ayuda;
			capa.querySelector( '.dm-url' ).textContent = url.replace( /^https?:\/\//, '' );
			capa.querySelector( '[data-whatsapp]' ).href = 'https://wa.me/?text=' + encodeURIComponent( nombre + '\n' + url );
			var copiar = capa.querySelector( '[data-copiar]' );
			copiar.textContent = T.copiar;
			var aviso = capa.querySelector( '.dm-aviso-copia' );
			aviso.textContent = '';
			copiar.onclick = function () {
				( navigator.clipboard ? navigator.clipboard.writeText( url ) : Promise.reject() ).then( function () {
					aviso.textContent = T.copiado;
				}, function () {
					aviso.textContent = T.no_copiado;
				} );
			};
			var png = capa.querySelector( '[data-png]' );
			png.textContent = T.descargar_qr;
			var caja = capa.querySelector( '.dm-qr' );
			caja.textContent = '';
			if ( window.qrcode ) {
				if ( window.qrcode.stringToBytesFuncs && window.qrcode.stringToBytesFuncs[ 'UTF-8' ] ) {
					window.qrcode.stringToBytes = window.qrcode.stringToBytesFuncs[ 'UTF-8' ];
				}
				var qr = window.qrcode( 0, 'M' );
				qr.addData( url, 'Byte' );
				qr.make();
				caja.innerHTML = qrSvg( qr );
				png.hidden = false;
				png.onclick = function () { qrPng( qr, 'el-mundo-esta-de-cursillo-qr.png' ); };
			} else {
				png.hidden = true;
			}
			capa.hidden = false;
			capa.querySelector( '.dm-hoja' ).focus();
		}
		// ── Modo presentación y pantalla completa ───────────────────
		var presentando = false;
		var temporizador = null;
		var ocultar = null;
		var paso = 0;
		function candidatos() {
			return visibles().slice().sort( function ( a, b ) {
				return Number( b.ahora ) - Number( a.ahora ) || Number( b.propio ) - Number( a.propio ) || cuantas( b ) - cuantas( a );
			} );
		}
		function revelar( c ) {
			var origenes = [];
			( resumen.mural || [] ).forEach( function ( p ) {
				var l = lugar( p.origen );
				if ( p.clave === c.clave && origenes.indexOf( l ) < 0 ) {
					origenes.push( l );
				}
			} );
			revelacion.textContent = '';
			revelacion.appendChild( el( 'p', 'dm-revelacion__estado', c.ahora ? T.en_curso : T.proximo ) );
			revelacion.appendChild( el( 'h3', 'dm-revelacion__titulo', c.diocesis ) );
			revelacion.appendChild( el( 'p', 'dm-revelacion__texto', titulo( c ) + ' · ' + fechas( c ) + '. ' + ( cuantas( c ) ? formato( T.sosten, cuantas( c ) ) : T.silencio ) ) );
			if ( origenes.length ) {
				var o = el( 'p', 'dm-revelacion__origenes' );
				origenes.slice( 0, 8 ).forEach( function ( l ) { o.appendChild( el( 'span', '', l ) ); } );
				revelacion.appendChild( o );
			}
			revelacion.classList.add( 'is-visible' );
			clearTimeout( ocultar );
			ocultar = setTimeout( function () { revelacion.classList.remove( 'is-visible' ); }, 5200 );
		}
		function pasoPresentacion() {
			var lista = candidatos();
			if ( ! lista.length ) {
				return;
			}
			var c = lista[ paso % lista.length ];
			paso++;
			elegir( c.clave, true );
			revelar( c );
		}
		function presentar( activar ) {
			presentando = activar;
			bPresentar.textContent = presentando ? '■ ' + T.detener : '▶ ' + T.presentar;
			bPresentar.classList.toggle( 'is-activa', presentando );
			raiz.classList.toggle( 'is-presentando', presentando );
			clearInterval( temporizador );
			if ( presentando ) {
				paso = 0;
				pasoPresentacion();
				temporizador = setInterval( pasoPresentacion, 7200 );
			} else {
				revelacion.classList.remove( 'is-visible' );
			}
		}
		bPresentar.addEventListener( 'click', function () { cerrarOpciones(); presentar( ! presentando ); } );
		bPantalla.addEventListener( 'click', function () {
			cerrarOpciones();
			if ( document.fullscreenElement ) {
				document.exitFullscreen();
			} else if ( escena.requestFullscreen ) {
				escena.requestFullscreen().catch( function () {} );
			}
		} );
		document.addEventListener( 'fullscreenchange', function () {
			escena.classList.toggle( 'is-pantalla', document.fullscreenElement === escena );
		} );
		bRecuerdo.addEventListener( 'click', function () { cerrarOpciones(); window.print(); } );
		bCompartir.addEventListener( 'click', function () { cerrarOpciones(); compartir( porClave[ seleccion ] || null ); } );
		function cerrarOpciones() {
			menuOpciones.hidden = true;
			bOpciones.setAttribute( 'aria-expanded', 'false' );
		}
		bOpciones.addEventListener( 'click', function () {
			menuOpciones.hidden = ! menuOpciones.hidden;
			bOpciones.setAttribute( 'aria-expanded', menuOpciones.hidden ? 'false' : 'true' );
		} );
		document.addEventListener( 'click', function ( e ) {
			if ( ! opciones.contains( e.target ) ) {
				cerrarOpciones();
			}
		} );

		// ── Filtros: eventos ────────────────────────────────────────
		function aplicar() {
			filtro.texto = fTexto.value;
			filtro.estado = fEstado.value;
			filtro.tipo = fTipo.value;
			if ( seleccion && visibles().every( function ( c ) { return c.clave !== seleccion; } ) ) {
				seleccion = null;
				pintarAyuda();
			}
			cifrasYResto();
		}
		fTexto.addEventListener( 'input', aplicar );
		fEstado.addEventListener( 'change', aplicar );
		fTipo.addEventListener( 'change', aplicar );
		panelFiltros.addEventListener( 'submit', function ( e ) { e.preventDefault(); } );

		// ── Pintar todo ─────────────────────────────────────────────
		function cifrasYResto() {
			pintarCifras();
			pintarGlobo();
			pintarMuro();
			pintarListado();
		}

		pintarCta();
		pintarAhora();
		pintarAyuda();
		cifrasYResto();

		// Enlace directo: ?cursillo=<clave>[&accion=palanca]
		var params = new URLSearchParams( window.location.search );
		var directo = params.get( 'cursillo' );
		if ( directo && porClave[ directo ] ) {
			var abrir = 'palanca' === params.get( 'accion' ) && porClave[ directo ].propio && porClave[ directo ].abierto;
			setTimeout( function () { elegir( directo, true, abrir ); }, 400 );
			setTimeout( marcoVisible, 300 );
		}
	}

	function arrancar() {
		document.querySelectorAll( '.decolores-mundo[data-mundo]' ).forEach( iniciar );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', arrancar );
	} else {
		arrancar();
	}
} )();
