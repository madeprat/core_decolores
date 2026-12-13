<?php
/**
 * Bloque «El mundo está de Cursillo» y shortcode [decolores_mundo_de_cursillo].
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Pinta el contenedor con los datos; el globo lo dibuja assets/js/mundo.js con la librería globe.gl incluida.
 */
final class Bloque {

	public static function registrar(): void {
		add_shortcode( 'decolores_mundo_de_cursillo', array( self::class, 'pintar' ) );
		add_action( 'init', array( self::class, 'bloque' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'recursos' ) );
	}

	public static function bloque(): void {
		register_block_type( DECOLORES_MUNDO_DIR . 'blocks/mundo-de-cursillo', array( 'render_callback' => fn() => self::pintar() ) );
	}

	public static function recursos(): void {
		wp_register_script( 'decolores-globe', DECOLORES_MUNDO_URL . 'assets/vendor/globe.gl.min.js', array(), '2.46.2', array( 'in_footer' => true ) );
		wp_register_script( 'decolores-qr', DECOLORES_MUNDO_URL . 'assets/vendor/qrcode-generator-2.0.4.js', array(), '2.0.4', array( 'in_footer' => true ) );
		wp_register_script( 'decolores-mundo', DECOLORES_MUNDO_URL . 'assets/js/mundo.js', array( 'decolores-globe', 'decolores-qr' ), DECOLORES_MUNDO_VERSION, array( 'in_footer' => true ) );
		wp_register_style( 'decolores-mundo', DECOLORES_MUNDO_URL . 'assets/css/mundo.css', array(), DECOLORES_MUNDO_VERSION );
	}

	/**
	 * Resumen de palancas que puede ver cualquiera, con los mensajes en el idioma de la página.
	 *
	 * @return array<string, mixed>
	 */
	public static function resumen_publico(): array {
		$resumen          = Palancas::resumen();
		$resumen['mural'] = array_map(
			static function ( array $p ): array {
				$p['mensaje'] = Palancas::traducir( $p['mensaje'] );
				return $p;
			},
			$resumen['mural']
		);
		return $resumen;
	}

	public static function pintar(): string {
		wp_enqueue_style( 'decolores-mundo' );
		wp_enqueue_script( 'decolores-mundo' );

		$hoy       = current_datetime()->format( 'Y-m-d' );
		$cursillos = Datos::todos( $hoy );
		$mensajes  = array_map( array( Palancas::class, 'traducir' ), Palancas::mensajes() );
		$propia    = '';
		foreach ( $cursillos as $c ) {
			if ( $c['propio'] ) {
				$propia = $c['diocesis'];
				break;
			}
		}

		$datos = array(
			'textura'   => DECOLORES_MUNDO_URL . 'assets/vendor/earth-night.jpg',
			'rest'      => esc_url_raw( rest_url( 'decolores-mundo/v1/palanca' ) ),
			'ficha'     => Reglas::ficha( time(), Api::clave() ),
			'idioma'    => str_replace( '_', '-', determine_locale() ),
			'cursillos' => $cursillos,
			'resumen'   => self::resumen_publico(),
			'mensajes'  => $mensajes,
			'diocesis'  => Lugares::lista_diocesis(),
			'paises'    => array_keys( Lugares::PAISES ),
			'lugares'   => array(
				'paises'   => Lugares::PAISES,
				'diocesis' => array_map( static fn( string $n ): ?array => Lugares::origen( 'd:' . $n ), array_combine( array_keys( Lugares::lista_diocesis() ), array_keys( Lugares::lista_diocesis() ) ) ),
			),
			'propia'    => $propia,
			'textos'    => array(
				'titulo'       => __( 'El mundo está de Cursillo', 'decolores' ),
				'que_es'       => __( 'Una palanca es una oración, un sacrificio o una Eucaristía que se ofrece por quienes están viviendo su Cursillo.', 'decolores' ),
				/* translators: %s: «Cursillo nº 171» */
				'cta_enviar'   => __( 'Enviar una palanca al %s', 'decolores' ),
				'cta_acompanar' => __( 'Acompaña a quien está de Cursillo', 'decolores' ),
				'ahora_vacio'  => __( 'Ahora mismo no hay ningún Cursillo en marcha. Estos son los próximos:', 'decolores' ),
				'nota_diocesis' => __( 'Desde esta web se envían palancas a los Cursillos de nuestra diócesis, a partir de un mes antes. Para los de otras diócesis, la palanca se envía por correo a su Secretariado.', 'decolores' ),
				'globo'        => __( 'Globo con los Cursillos', 'decolores' ),
				'c_ahora'      => __( 'de Cursillo ahora', 'decolores' ),
				'c_proximos'   => __( 'próximos Cursillos', 'decolores' ),
				'c_palancas'   => __( 'palancas enviadas', 'decolores' ),
				'ayuda_colores' => __( 'En dorado, los de nuestra diócesis; en rojo, los que se están celebrando; en azul, los próximos. Las líneas de colores son palancas en camino.', 'decolores' ),
				'mas_opciones' => __( 'Más opciones', 'decolores' ),
				'enviar_corto' => __( 'Enviar palanca', 'decolores' ),
				'correo_corto' => __( 'Palanca por correo', 'decolores' ),
				'ver_globo'    => __( 'Ver en el globo', 'decolores' ),
				/* translators: %d: número de palancas */
				'n_palancas'   => __( '%d palancas recibidas', 'decolores' ),
				'intro'        => __( 'Mientras lees esto, en algún lugar hay personas viviendo su Cursillo. Acompáñalas con tu oración: una palanca llega hasta ellas.', 'decolores' ),
				'ahora'        => __( 'De Cursillo ahora', 'decolores' ),
				'proximos'     => __( 'Próximos Cursillos', 'decolores' ),
				'palancas'     => __( 'Palancas enviadas', 'decolores' ),
				'en_curso'     => __( 'En curso', 'decolores' ),
				'proximo'      => __( 'Próximamente', 'decolores' ),
				'cursillo'     => __( 'Cursillo', 'decolores' ),
				/* translators: %d: número del Cursillo */
				'cursillo_n'   => __( 'Cursillo nº %d', 'decolores' ),
				'elige'        => __( 'Toca un punto del globo para ver su Cursillo y acompañarlo.', 'decolores' ),
				'desde'        => __( 'Rezo desde', 'decolores' ),
				'diocesis_es'  => __( 'Diócesis de España', 'decolores' ),
				'otros_paises' => __( 'Otros países', 'decolores' ),
				'mensaje'      => __( 'Mi palanca', 'decolores' ),
				'enviar'       => __( 'Enviar mi palanca', 'decolores' ),
				'enviando'     => __( 'Enviando…', 'decolores' ),
				'gracias'      => __( '¡Tu palanca ha llegado! De Colores.', 'decolores' ),
				'no_web'       => __( 'Las palancas para este Cursillo se envían a su diócesis por correo.', 'decolores' ),
				'correo'       => __( 'Enviar una palanca por correo', 'decolores' ),
				'sin_correo'   => __( 'Su diócesis no ha publicado un correo para palancas.', 'decolores' ),
				'aun_no'       => __( 'Las palancas desde la web se abren 30 días antes del Cursillo.', 'decolores' ),
				/* translators: %s: «Cursillo nº 171 · Valencia» */
				'asunto'       => __( 'Palanca para el %s', 'decolores' ),
				'privacidad'   => __( 'Tu palanca aparecerá en el mural con el lugar y el mensaje. No guardamos tu nombre, tu correo ni tu dirección IP.', 'decolores' ),
				'muro'         => __( 'Palancas que han llegado', 'decolores' ),
				'muro_vacio'   => __( 'Aún no hay palancas en el mural. ¡Sé la primera luz!', 'decolores' ),
				'girar'        => __( 'Giro automático', 'decolores' ),
				'buscar'       => __( 'Buscar diócesis o número…', 'decolores' ),
				'estado'       => __( 'Estado', 'decolores' ),
				'todos_estados' => __( 'Todos los estados', 'decolores' ),
				'tipo'         => __( 'Tipo', 'decolores' ),
				'todos_tipos'  => __( 'Todos los tipos', 'decolores' ),
				'sin_resultados' => __( 'Ningún Cursillo coincide con los filtros.', 'decolores' ),
				'presentar'    => __( 'Modo presentación', 'decolores' ),
				'detener'      => __( 'Detener presentación', 'decolores' ),
				'pantalla'     => __( 'Pantalla completa', 'decolores' ),
				'compartir'    => __( 'Compartir', 'decolores' ),
				'compartir_este' => __( 'Compartir este Cursillo', 'decolores' ),
				'recuerdo'     => __( 'Guardar recuerdo', 'decolores' ),
				'acercar'      => __( 'Acercar', 'decolores' ),
				'alejar'       => __( 'Alejar', 'decolores' ),
				'vista_mundo'  => __( 'Vista mundial', 'decolores' ),
				'directo'      => __( 'En directo', 'decolores' ),
				'ver_todas'    => __( 'Ver todas', 'decolores' ),
				'ver_este'     => __( 'Solo este Cursillo', 'decolores' ),
				/* translators: %d: número de Cursillos */
				'n_cursillos'  => __( '%d Cursillos', 'decolores' ),
				'csv'          => __( 'Descargar listado (CSV)', 'decolores' ),
				/* translators: %d: número de Cursillos */
				'ver_lista'    => __( 'Ver los %d Cursillos', 'decolores' ),
				'ver_menos'    => __( 'Ver menos', 'decolores' ),
				'csv_diocesis' => __( 'Diócesis', 'decolores' ),
				'csv_numero'   => __( 'Número', 'decolores' ),
				'csv_inicio'   => __( 'Inicio', 'decolores' ),
				'csv_fin'      => __( 'Fin', 'decolores' ),
				'qr_ayuda'     => __( 'Escanéalo con la cámara del móvil para abrir esta página.', 'decolores' ),
				'copiar'       => __( 'Copiar enlace', 'decolores' ),
				'copiado'      => __( 'Enlace copiado.', 'decolores' ),
				'no_copiado'   => __( 'No se pudo copiar. Selecciona el enlace y cópialo.', 'decolores' ),
				'descargar_qr' => __( 'Descargar QR', 'decolores' ),
				/* translators: %d: número de palancas */
				'sosten'       => __( '%d palancas a la vista, y muchas más ofrecidas en silencio.', 'decolores' ),
				'silencio'     => __( 'Muchos rezan por vosotros en silencio.', 'decolores' ),
				'sin_3d'       => __( 'Tu navegador no puede mostrar el globo. Aquí tienes la lista de Cursillos.', 'decolores' ),
				'vacio'        => __( 'Ahora mismo no podemos mostrar los Cursillos. Vuelve a intentarlo más tarde.', 'decolores' ),
				'error'        => __( 'No se ha podido enviar la palanca. Vuelve a intentarlo.', 'decolores' ),
				'nuestra'      => __( 'Nuestra diócesis', 'decolores' ),
				'cerrar'       => __( 'Cerrar', 'decolores' ),
			),
		);

		$archivo = locate_template( 'decolores/mundo-de-cursillo.php' );
		$archivo = $archivo ? $archivo : DECOLORES_MUNDO_DIR . 'templates/mundo-de-cursillo.php';
		ob_start();
		( static function ( string $archivo, array $datos ): void {
			include $archivo;
		} )( $archivo, $datos );
		return (string) ob_get_clean();
	}
}
