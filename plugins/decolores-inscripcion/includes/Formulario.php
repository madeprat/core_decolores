<?php
/**
 * Formulario público de inscripción.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Bloque «Inscripción» y shortcode [decolores_inscripcion]. Pide lo mínimo para llamar a la persona; lo demás
 * se habla por teléfono. El envío se recibe en la misma página: si va bien se redirige (para no enviar dos veces
 * al recargar); si falla, el formulario vuelve relleno y con el motivo. ?cursillo=ID elige el Cursillo.
 */
final class Formulario {

	private const ENVIOS_POR_HORA = 5;

	/** @var array{error:string, valores:array<string,string>}|null */
	private ?array $resultado = null;

	public function registrar(): void {
		add_shortcode( 'decolores_inscripcion', array( $this, 'pintar' ) );
		add_shortcode( 'decolores_inscripcion_contacto', array( $this, 'contacto' ) );
		add_action( 'init', array( $this, 'bloque' ) );
		// En la página de cada Cursillo abierto a inscripción, el formulario sustituye al apartado «Inscripción»
		// de De Colores · Actividades.
		add_filter( 'decolores_inscripcion_evento', array( $this, 'en_evento' ), 10, 2 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		add_filter( 'decolores_evento_lateral', array( $this, 'tarjeta_evento' ), 10, 2 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		add_action( 'template_redirect', array( $this, 'recibir' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'recursos' ) );
	}

	public function bloque(): void {
		register_block_type( DECOLORES_INSCRIPCION_DIR . 'blocks/inscripcion', array( 'render_callback' => fn() => $this->pintar() ) );
		register_block_type( DECOLORES_INSCRIPCION_DIR . 'blocks/inscripcion-contacto', array( 'render_callback' => fn() => $this->contacto() ) );
	}

	/**
	 * Inscripción en la página de un evento: solo si es un Cursillo de la diócesis que aún no ha empezado.
	 */
	public function en_evento( string $html, int $evento ): string {
		$cursillo = Inscripciones::original( $evento );
		if ( ! Inscripciones::es_cursillo_abierto( $cursillo ) ) {
			return $html;
		}
		return '<div id="inscripcion" class="di-en-evento">' . $this->pintar( array( 'fijo' => $cursillo ) ) . '</div>';
	}

	/**
	 * Tarjeta de inscripción arriba de la columna lateral del Cursillo: «Quiero inscribirme», que abre el
	 * formulario de la columna principal, y las demás formas de contactar. Solo si hay formulario; sin él, las
	 * formas de contactar ya están en la columna principal.
	 */
	public function tarjeta_evento( string $html, int $evento ): string {
		$cursillo = Inscripciones::original( $evento );
		if ( ! Inscripciones::es_cursillo_abierto( $cursillo ) || ! Inscripciones::ajustes()['canal_formulario'] ) {
			return $html;
		}
		wp_enqueue_style( 'decolores-inscripcion' );
		wp_enqueue_script( 'decolores-inscripcion' );
		$canales = Canales::lista( Inscripciones::nombre_cursillo( $cursillo ) );
		$t       = '<section class="de-tarjeta di-tarjeta">';
		$t      .= '<h2 class="de-tarjeta__titulo">' . esc_html__( 'Inscripción abierta', 'decolores' ) . '</h2>';
		$t      .= '<p class="di-tarjeta__texto">' . esc_html__( 'Déjanos tu nombre y tu teléfono: te llamamos, te contamos cómo es y reservamos tu plaza. Sin compromiso.', 'decolores' ) . '</p>';
		$t      .= '<a class="di-canal is-principal di-ir" href="#inscripcion">' . esc_html__( 'Quiero inscribirme', 'decolores' ) . '</a>';
		if ( $canales ) {
			$t .= '<p class="di-tarjeta__o">' . esc_html__( '¿Prefieres hablar ya?', 'decolores' ) . '</p>';
			$t .= '<div class="di-tarjeta__canales">' . Canales::html( $canales ) . '</div>';
		}
		return $html . $t . '</section>';
	}

	/**
	 * Recuadro corto para otras páginas (por ejemplo, la portada): texto de inscripción, botón al formulario y
	 * las demás formas de contactar. Bloque «Inscripción: cómo contactar» o [decolores_inscripcion_contacto].
	 */
	public function contacto(): string {
		wp_enqueue_style( 'decolores-inscripcion' );
		$a     = Inscripciones::ajustes();
		$s     = Inscripciones::sitio();
		$html  = '<div class="di-contacto">';
		$texto = '' !== $s['texto_inscripcion'] ? $s['texto_inscripcion'] : __( 'Para inscribirte o resolver cualquier duda, ponte en contacto con el Secretariado.', 'decolores' );
		$html .= '<p class="di-contacto__texto">' . esc_html( $texto ) . '</p>';
		$pagina = Pagina::id();
		if ( $a['canal_formulario'] && $pagina && 'publish' === get_post_status( $pagina ) ) {
			$destino = function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) ? (int) pll_get_post( $pagina, (string) pll_current_language() ) : 0;
			$html   .= '<a class="di-canal is-principal" href="' . esc_url( (string) get_permalink( $destino ? $destino : $pagina ) ) . '">' . esc_html__( 'Inscríbete en línea', 'decolores' ) . '</a>';
		}
		$html .= Canales::html( Canales::lista() ) . '</div>';
		return $html;
	}

	public function recursos(): void {
		wp_register_style( 'decolores-inscripcion', DECOLORES_INSCRIPCION_URL . 'assets/css/inscripcion.css', array(), DECOLORES_INSCRIPCION_VERSION );
		wp_register_script( 'decolores-inscripcion', DECOLORES_INSCRIPCION_URL . 'assets/js/inscripcion.js', array(), DECOLORES_INSCRIPCION_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_register_script( 'decolores-telefono', DECOLORES_INSCRIPCION_URL . 'assets/js/telefono.js', array(), DECOLORES_INSCRIPCION_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	private static function clave(): string {
		return wp_salt( 'nonce' ) . 'decolores-inscripcion';
	}

	public function recibir(): void {
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['decolores_inscripcion'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- formulario público: la protección es la ficha firmada, el campo trampa y el límite de envíos.
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		$valores = array(
			'cursillo'   => sanitize_text_field( wp_unslash( (string) ( $_POST['cursillo'] ?? '' ) ) ),
			'nombre'     => sanitize_text_field( wp_unslash( (string) ( $_POST['nombre'] ?? '' ) ) ),
			'telefono'   => sanitize_text_field( wp_unslash( (string) ( $_POST['telefono'] ?? '' ) ) ),
			'correo'     => sanitize_text_field( wp_unslash( (string) ( $_POST['correo'] ?? '' ) ) ),
			'contacto'   => sanitize_key( wp_unslash( (string) ( $_POST['contacto'] ?? '' ) ) ),
			'franja'     => sanitize_key( wp_unslash( (string) ( $_POST['franja'] ?? '' ) ) ),
			'origen'     => sanitize_key( wp_unslash( (string) ( $_POST['origen'] ?? '' ) ) ),
			'comentario' => sanitize_textarea_field( wp_unslash( (string) ( $_POST['comentario'] ?? '' ) ) ),
			'acepto'     => isset( $_POST['acepto'] ) ? '1' : '',
		);
		$trampa  = (string) ( $_POST['web'] ?? '' );
		$ficha   = sanitize_text_field( wp_unslash( (string) ( $_POST['ficha'] ?? '' ) ) );
		// phpcs:enable

		$limpios = null;
		$error   = $this->comprobar( $valores, $trampa, $ficha, $limpios );
		if ( '' === $error && is_array( $limpios ) ) {
			$id = Inscripciones::guardar( $limpios, Privacidad::texto_consentimiento() );
			if ( $id ) {
				Correo::aviso( $id );
				Correo::acuse( $id );
				$pagina = (int) get_queried_object_id();
				$aqui   = $pagina ? (string) get_permalink( $pagina ) : home_url( '/' );
				wp_safe_redirect( add_query_arg( 'inscripcion', 'recibida', remove_query_arg( array( 'inscripcion', 'cursillo' ), $aqui ) ) . '#decolores-inscripcion' );
				exit;
			}
			$error = __( 'No se ha podido guardar la inscripción. Vuelve a intentarlo dentro de un rato o llámanos.', 'decolores' );
		}
		$this->resultado = array( 'error' => $error, 'valores' => $valores );
	}

	/**
	 * Motivo por el que no se acepta el envío, o '' si se acepta (y entonces deja los valores limpios).
	 *
	 * @param array<string,string>      $v       Valores enviados.
	 * @param array<string,string>|null $limpios Valores validados.
	 */
	private function comprobar( array $v, string $trampa, string $ficha, ?array &$limpios ): string {
		if ( '' !== $trampa || ! Reglas::ficha_valida( $ficha, self::clave(), time(), 3 ) ) {
			return __( 'No se ha podido enviar. Recarga la página y vuelve a intentarlo.', 'decolores' );
		}
		$cursillo = (int) $v['cursillo'];
		if ( $cursillo && ! Inscripciones::es_cursillo_abierto( $cursillo ) ) {
			return __( 'Ese Cursillo ya no admite inscripciones. Elige otra fecha o «Todavía no sé la fecha».', 'decolores' );
		}
		$nombre = Reglas::nombre( $v['nombre'] );
		if ( null === $nombre ) {
			return __( 'Escribe tu nombre.', 'decolores' );
		}
		$telefono = Reglas::telefono( $v['telefono'] );
		if ( null === $telefono ) {
			return __( 'Escribe un teléfono válido, con al menos 9 cifras.', 'decolores' );
		}
		$correo = Reglas::correo( $v['correo'] );
		if ( null === $correo ) {
			return __( 'El correo no parece correcto. Puedes dejarlo vacío.', 'decolores' );
		}
		$contacto = Reglas::opcion( $v['contacto'], Reglas::CONTACTO, 'llamada' );
		if ( 'correo' === $contacto && '' === $correo ) {
			return __( 'Si prefieres que te escribamos por correo, déjanos tu correo.', 'decolores' );
		}
		$comentario = Reglas::comentario( $v['comentario'] );
		if ( null === $comentario ) {
			/* translators: %d: número máximo de caracteres */
			return sprintf( __( 'El comentario es demasiado largo (como mucho %d caracteres).', 'decolores' ), Reglas::MAX_COMENTARIO );
		}
		if ( '1' !== $v['acepto'] ) {
			return __( 'Para poder llamarte necesitamos tu consentimiento: marca la casilla de protección de datos.', 'decolores' );
		}
		if ( ! $this->dentro_del_limite() ) {
			return __( 'Se han enviado muchas inscripciones desde esta conexión. Espera una hora o llámanos.', 'decolores' );
		}
		$limpios = array(
			'cursillo'   => (string) $cursillo,
			'nombre'     => $nombre,
			'telefono'   => $telefono,
			'correo'     => $correo,
			'contacto'   => $contacto,
			'franja'     => Reglas::opcion( $v['franja'], Reglas::FRANJA, 'cualquiera' ),
			'origen'     => Reglas::opcion( $v['origen'], Reglas::ORIGEN, '' ),
			'comentario' => $comentario,
		);
		return '';
	}

	/**
	 * Límite de envíos por conexión. La dirección IP no se guarda: solo una huella cifrada que caduca en una hora.
	 */
	private function dentro_del_limite(): bool {
		$ip    = sanitize_text_field( wp_unslash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
		$clave = 'decolores_inscripcion_' . substr( hash_hmac( 'sha256', $ip, self::clave() ), 0, 24 );
		$n     = (int) get_transient( $clave );
		if ( $n >= self::ENVIOS_POR_HORA ) {
			return false;
		}
		set_transient( $clave, $n + 1, HOUR_IN_SECONDS );
		return true;
	}

	/**
	 * Opciones de las listas, con sus textos.
	 *
	 * @return array<string, array<string,string>>
	 */
	public static function textos_opciones(): array {
		return array(
			'contacto' => array(
				'llamada'  => __( 'Llamada', 'decolores' ),
				'whatsapp' => __( 'WhatsApp', 'decolores' ),
				'correo'   => __( 'Correo', 'decolores' ),
			),
			'franja'   => array(
				'manana'     => __( 'Por la mañana', 'decolores' ),
				'tarde'      => __( 'Por la tarde', 'decolores' ),
				'cualquiera' => __( 'Me da igual', 'decolores' ),
			),
			'origen'   => array(
				'invitacion' => __( 'Me ha invitado alguien que ya hizo el Cursillo', 'decolores' ),
				'parroquia'  => __( 'En mi parroquia', 'decolores' ),
				'redes'      => __( 'En redes sociales o WhatsApp', 'decolores' ),
				'internet'   => __( 'Buscando en internet', 'decolores' ),
				'otro'       => __( 'De otra forma', 'decolores' ),
			),
			'estado'   => array(
				'nueva'      => __( 'Nueva', 'decolores' ),
				'contactada' => __( 'Contactada', 'decolores' ),
				'confirmada' => __( 'Plaza confirmada', 'decolores' ),
				'no_sigue'   => __( 'No sigue', 'decolores' ),
			),
		);
	}

	/**
	 * @param array<string,mixed>|string $opciones fijo: id del Cursillo ya elegido (página del evento).
	 */
	public function pintar( $opciones = array() ): string {
		wp_enqueue_style( 'decolores-inscripcion' );
		wp_enqueue_script( 'decolores-telefono' );
		wp_enqueue_script( 'decolores-inscripcion' );
		$fijo    = is_array( $opciones ) ? (int) ( $opciones['fijo'] ?? 0 ) : 0;
		$elegido = $fijo ? $fijo : ( isset( $_GET['cursillo'] ) ? Inscripciones::original( absint( $_GET['cursillo'] ) ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$ajustes = Inscripciones::ajustes();
		$pagina  = Pagina::id();
		$datos   = array(
			'cursillos'     => array_map(
				static fn( \WP_Post $c ): array => array(
					'id'     => $c->ID,
					'nombre' => Inscripciones::nombre_cursillo( $c->ID ),
				),
				Inscripciones::cursillos()
			),
			'recibida'      => isset( $_GET['inscripcion'] ) && 'recibida' === $_GET['inscripcion'], // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			'error'         => $this->resultado['error'] ?? '',
			'valores'       => $this->resultado['valores'] ?? array( 'cursillo' => $elegido ? (string) $elegido : '' ),
			'ficha'         => Reglas::ficha( time(), self::clave() ),
			'opciones'      => self::textos_opciones(),
			'informacion'   => Privacidad::informacion(),
			'consentimiento' => Privacidad::texto_consentimiento(),
			'politica'      => function_exists( 'get_privacy_policy_url' ) ? (string) get_privacy_policy_url() : '',
			'sitio'         => Inscripciones::sitio(),
			'maximo'        => Reglas::MAX_COMENTARIO,
			'fijo'          => $fijo ? array( 'id' => $fijo, 'nombre' => Inscripciones::nombre_cursillo( $fijo ) ) : null,
			'formulario'    => $ajustes['canal_formulario'],
			'canales'       => Canales::html( Canales::lista( $fijo ? Inscripciones::nombre_cursillo( $fijo ) : '' ) ),
			'abierto'       => ! empty( $this->resultado['error'] ),
			'otra_fecha'    => $fijo && $pagina && 'publish' === get_post_status( $pagina ) ? (string) get_permalink( $pagina ) : '',
		);
		if ( $fijo && '' !== ( $this->resultado['valores']['cursillo'] ?? '' ) && (int) $this->resultado['valores']['cursillo'] !== $fijo ) {
			$datos['error'] = '';
		}
		$archivo = locate_template( 'decolores/inscripcion.php' );
		$archivo = $archivo ? $archivo : DECOLORES_INSCRIPCION_DIR . 'templates/inscripcion.php';
		ob_start();
		( static function ( string $archivo, array $datos ): void {
			include $archivo;
		} )( $archivo, $datos );
		return (string) ob_get_clean();
	}
}
