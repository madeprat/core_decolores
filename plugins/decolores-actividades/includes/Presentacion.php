<?php
/**
 * Presentación pública: tarjeta del Cursillo, cuenta atrás, «Próximo Cursillo» y «Próximas actividades».
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Presentacion {

	private const SHORTCODE = 'decolores_proximo_cursillo';

	private bool $tarjeta_mostrada = false;

	private bool $pagina_completa = false;

	private static ?self $instancia = null;

	public static function instancia(): ?self {
		return self::$instancia;
	}

	public function __construct( private Ajustes $ajustes ) {}

	public function registrar(): void {
		self::$instancia = $this;
		add_action( 'init', array( $this, 'registrar_bloque' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'registrar_recursos' ) );
		add_filter( 'the_content', array( $this, 'tarjeta_en_evento' ), 5 );
		add_filter( 'tribe_events_template', array( $this, 'plantilla_evento' ), 20, 2 );
		add_filter( 'body_class', array( $this, 'clase_body' ) );
		// OceanWP: la página del Cursillo ocupa todo el ancho, sin barra lateral.
		add_filter( 'ocean_post_layout_class', array( $this, 'ancho_completo' ), 20 );
		add_shortcode( self::SHORTCODE, array( $this, 'proximo_cursillo' ) );
		add_shortcode( 'decolores_cuenta_atras', array( $this, 'cuenta_atras' ) );
		add_shortcode( 'decolores_cursillos_espana', array( $this, 'cursillos_espana' ) );
		add_shortcode( 'decolores_mundo_de_cursillo', array( $this, 'mundo_de_cursillo' ) );
		add_shortcode( 'decolores_proximas_actividades', array( $this, 'proximas_actividades' ) );
		add_shortcode( 'decolores_proximos_cursillos', array( $this, 'proximos_cursillos' ) );
		add_filter( 'decolores_datos_sitio', array( $this, 'datos_sitio' ) );
		add_action( 'wp_head', array( $this, 'etiquetas_compartir' ), 5 );
	}

	/**
	 * Shortcode [decolores_cuenta_atras id="123"]: tarjeta con la cuenta atrás de un Cursillo concreto.
	 *
	 * @param array<string,string>|string $atts Atributos del shortcode.
	 */
	public function cuenta_atras( $atts ): string {
		$atts = shortcode_atts( array( 'id' => '0' ), (array) $atts, 'decolores_cuenta_atras' );
		$id   = absint( $atts['id'] );
		if ( ! $id || AlmacenTec::POST_TYPE !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
			return '';
		}
		$datos               = $this->datos( $id );
		$datos['antetitulo'] = $datos['tipo'] ? __( 'Cursillo de Cristiandad', 'decolores' ) : '';
		return $this->plantilla( 'proximo-cursillo', $datos );
	}

	/**
	 * Etiquetas Open Graph para que el enlace de un Cursillo se vea con imagen al compartirlo.
	 * Si hay un plugin de SEO activo, lo hace él.
	 */
	public function etiquetas_compartir(): void {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
			return;
		}
		if ( ! is_singular( AlmacenTec::POST_TYPE ) ) {
			return;
		}
		$id = (int) get_queried_object_id();
		if ( ! $this->es_evento( $id ) ) {
			return;
		}
		$d           = $this->datos( $id );
		$extracto    = (string) get_post_field( 'post_excerpt', $id );
		$descripcion = $extracto ? $extracto : trim( $d['fechas'] . ( $d['tipo'] ? ' · ' . $d['tipo'] : '' ) );
		if ( $d['cancelado'] ) {
			$descripcion = __( 'Anulado', 'decolores' ) . ' · ' . $descripcion;
		}
		$etiquetas   = array(
			'og:type'        => 'website',
			'og:locale'      => get_locale(),
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:title'       => $d['titulo'],
			'og:description' => $descripcion,
			'og:url'         => $d['enlace'],
		);
		$imagen = get_the_post_thumbnail_url( $id, 'large' );
		if ( $imagen ) {
			$etiquetas['og:image'] = $imagen;
		}
		foreach ( $etiquetas as $propiedad => $valor ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $propiedad ), esc_attr( $valor ) );
		}
		printf( '<meta name="twitter:card" content="%s">' . "\n", $imagen ? 'summary_large_image' : 'summary' );
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $descripcion ) );
	}

	public function registrar_recursos(): void {
		wp_register_style( 'decolores-actividades', DECOLORES_ACTIVIDADES_URL . 'assets/css/decolores-actividades.css', array(), DECOLORES_ACTIVIDADES_VERSION );
		wp_register_script( 'decolores-cuenta-atras', DECOLORES_ACTIVIDADES_URL . 'assets/js/cuenta-atras.js', array(), DECOLORES_ACTIVIDADES_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_register_script( 'decolores-evento', DECOLORES_ACTIVIDADES_URL . 'assets/js/evento.js', array(), DECOLORES_ACTIVIDADES_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_register_script( 'decolores-cursillos-espana', DECOLORES_ACTIVIDADES_URL . 'assets/js/cursillos-espana.js', array(), DECOLORES_ACTIVIDADES_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

		// En la página de un evento, los estilos se cargan en la cabecera para evitar parpadeos.
		if ( is_singular( AlmacenTec::POST_TYPE ) ) {
			wp_enqueue_style( 'decolores-actividades' );
		}
	}

	public function registrar_bloque(): void {
		register_block_type(
			DECOLORES_ACTIVIDADES_DIR . 'blocks/proximo-cursillo',
			array( 'render_callback' => fn() => $this->proximo_cursillo() )
		);
		register_block_type(
			DECOLORES_ACTIVIDADES_DIR . 'blocks/cursillos-espana',
			array( 'render_callback' => fn() => $this->cursillos_espana() )
		);
		register_block_type(
			DECOLORES_ACTIVIDADES_DIR . 'blocks/mundo-de-cursillo',
			array( 'render_callback' => fn() => $this->mundo_de_cursillo() )
		);
		register_block_type(
			DECOLORES_ACTIVIDADES_DIR . 'blocks/proximos-cursillos',
			array( 'render_callback' => fn( $atributos ) => $this->proximos_cursillos( is_array( $atributos ) ? $atributos : array() ) )
		);
		register_block_type(
			DECOLORES_ACTIVIDADES_DIR . 'blocks/proximas-actividades',
			array( 'render_callback' => fn( $atributos ) => $this->proximas_actividades( is_array( $atributos ) ? $atributos : array() ) )
		);
	}

	/**
	 * Bloque y shortcode [decolores_proximos_cursillos cantidad="6"]: próximos Cursillos de la diócesis.
	 *
	 * @param array<string,mixed>|string $atts Atributos del bloque o del shortcode.
	 */
	public function proximos_cursillos( $atts = array() ): string {
		$atts      = shortcode_atts( array( 'cantidad' => 6 ), (array) $atts, 'decolores_proximos_cursillos' );
		$cantidad  = max( 1, min( 12, absint( $atts['cantidad'] ) ) );
		$cursillos = array();
		foreach ( $this->siguientes_cursillos( $cantidad ) as $id ) {
			$d           = $this->datos( $id );
			$inicio      = substr( (string) get_post_meta( $id, '_EventStartDate', true ), 0, 10 );
			$fin         = substr( (string) get_post_meta( $id, '_EventEndDate', true ), 0, 10 );
			$di          = Agenda::dia_y_mes( $inicio );
			$df          = Agenda::dia_y_mes( $fin ? $fin : $inicio );
			$mismo_mes   = substr( $inicio, 0, 7 ) === substr( $fin, 0, 7 );
			$cursillos[] = array(
				'enlace' => $d['enlace'],
				'titulo' => $d['titulo'],
				'fechas' => $d['fechas'],
				'tipo'   => $d['tipo'],
				'dia'    => $mismo_mes && $di['dia'] !== $df['dia'] ? $di['dia'] . '–' . $df['dia'] : $di['dia'],
				'mes'    => $di['mes'] . ' ' . substr( $inicio, 0, 4 ),
			);
		}
		return $this->plantilla(
			'proximos-cursillos',
			array(
				'estilo'           => $this->estilo(),
				'cursillos'        => $cursillos,
				'texto'            => $this->ajustes->texto( 'texto_sin_proximo' ),
				'sin_cuenta_atras' => true,
			)
		);
	}

	/**
	 * Datos de la diócesis para el tema (filtro «decolores_datos_sitio»): nombre de la diócesis, contacto
	 * del Secretariado y texto de inscripción. Si el tema pide un idioma (clave «idioma», código de Polylang),
	 * los textos traducibles salen en ese idioma. Manda lo escrito en los ajustes; lo que falte sale de la ficha del servicio nacional.
	 *
	 * @param array<string,string> $datos Valores recibidos.
	 * @return array<string,string>
	 */
	public function datos_sitio( $datos ): array {
		$idioma   = is_array( $datos ) ? sanitize_key( (string) ( $datos['idioma'] ?? '' ) ) : '';
		$ficha    = ( new Completador( $this->ajustes ) )->ficha_diocesis( $this->ajustes->get( 'diocesis_id' ), true ) ?? array();
		$telefono = $this->ajustes->get( 'contacto_telefono' );
		$telefono = self::telefono_legible( '' !== $telefono ? $telefono : (string) ( $ficha['telefono'] ?? '' ) );
		$whatsapp = preg_replace( '/\D/', '', $this->ajustes->get( 'contacto_whatsapp' ) );
		$cp_pob   = trim( ( $ficha['cp'] ?? '' ) . ' ' . ( $ficha['poblacion'] ?? '' ) );
		return array_merge(
			is_array( $datos ) ? $datos : array(),
			array(
				'diocesis'        => (string) ( $ficha['nombre'] ?? '' ),
				'direccion'       => trim( (string) ( $ficha['direccion'] ?? '' ) . ( $cp_pob ? ' · ' . $cp_pob : '' ), ' ·' ),
				'telefono'        => $telefono,
				'tel_href'        => $telefono ? 'tel:' . preg_replace( '/[^\d+]/', '', $telefono ) : '',
				'email'           => sanitize_email( $this->ajustes->get( 'contacto_email' ) ?: (string) ( $ficha['email'] ?? '' ) ),
				'whatsapp'        => $whatsapp ? 'https://wa.me/' . $whatsapp : '',
				'contacto_nombre' => $this->ajustes->texto( 'contacto_nombre', $idioma ),
				'facebook'        => (string) ( $ficha['facebook'] ?? '' ),
				'instagram'       => (string) ( $ficha['instagram'] ?? '' ),
				'web'             => (string) ( $ficha['web'] ?? '' ),
				'texto_inscripcion' => $this->ajustes->texto( 'texto_inscripcion', $idioma ),
			)
		);
	}

	/**
	 * Teléfono español de 9 cifras agrupado para leerlo («680 52 44 62»); cualquier otro, tal cual.
	 */
	public static function telefono_legible( string $telefono ): string {
		$cifras = preg_replace( '/\D/', '', $telefono );
		if ( 9 === strlen( (string) $cifras ) && preg_match( '/^[6789]/', (string) $cifras ) ) {
			return preg_replace( '/^(\d{3})(\d{2})(\d{2})(\d{2})$/', '$1 $2 $3 $4', (string) $cifras );
		}
		return trim( $telefono );
	}

	/**
	 * Bloque y shortcode [decolores_proximas_actividades cantidad="3"]: próximas actividades
	 * (todo lo que no es un Cursillo), sin las anuladas, con enlace al calendario.
	 *
	 * @param array<string,mixed>|string $atts Atributos del bloque o del shortcode.
	 */
	public function proximas_actividades( $atts = array() ): string {
		$atts     = shortcode_atts( array( 'cantidad' => 3 ), (array) $atts, 'decolores_proximas_actividades' );
		$cantidad = max( 1, min( 12, absint( $atts['cantidad'] ) ) );

		$otros = array();
		foreach ( ( new Calendario( $this->ajustes ) )->proximas_actividades( $cantidad ) as $id ) {
			$d       = $this->datos( $id );
			$tipos   = wp_get_post_terms( $id, AlmacenTec::TAXONOMIA, array( 'fields' => 'names' ) );
			$otros[] = array(
				'enlace' => $d['enlace'],
				'titulo' => $d['titulo'],
				'fechas' => $d['fechas'],
				'tipo'   => is_array( $tipos ) && $tipos ? (string) $tipos[0] : '',
				'imagen' => has_post_thumbnail( $id ) ? (string) get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy' ) ) : '',
				'fecha'  => Agenda::dia_y_mes( substr( (string) get_post_meta( $id, '_EventStartDate', true ), 0, 10 ) ),
			);
		}

		return $this->plantilla(
			'proximas-actividades',
			array(
				'estilo'           => $this->estilo(),
				'otros'            => $otros,
				'calendario'       => function_exists( 'tribe_get_events_link' ) ? (string) tribe_get_events_link() : '',
				'sin_cuenta_atras' => true,
			)
		);
	}

	/**
	 * Shortcode [decolores_cursillos_espana] y bloque «Cursillos en otras diócesis»:
	 * próximos Cursillos de toda España, con filtros por mes, diócesis y tipo y el contacto de cada Secretariado.
	 */
	public function cursillos_espana(): string {
		$lectura     = ( new Nacional( $this->ajustes ) )->leer();
		$hoy         = current_datetime()->format( 'Y-m-d' );
		$lista       = Agenda::proximos( $lectura['cursillos'], $hoy );
		$completador = new Completador( $this->ajustes );
		$almacen     = new AlmacenTec( $this->ajustes );
		$propia      = $this->ajustes->get( 'diocesis_id' );

		$grupos = array();
		foreach ( $lista as $c ) {
			$ficha    = $completador->ficha_diocesis( $c->diocesis_id, true ) ?? array();
			$telefono = (string) ( $ficha['telefono'] ?? '' );
			$enlace   = '';
			if ( $c->diocesis_id === $propia ) {
				$id = $almacen->buscar( $c->clave() );
				if ( $id && 'publish' === get_post_status( $id ) ) {
					$enlace = (string) get_permalink( $id );
				}
			}

			$mes                          = Agenda::mes( $c->fecha_inicio );
			$grupos[ $mes ]['titulo']     = Agenda::nombre_mes( $c->fecha_inicio );
			$grupos[ $mes ]['cursillos'][] = array(
				'diocesis'    => '' !== $c->diocesis ? $c->diocesis : $c->diocesis_id,
				'diocesis_id' => $c->diocesis_id,
				'mes'         => $mes,
				'tipo'        => Textos::tipo_cursillo( $c->tipo ),
				'tipo_clave'  => Agenda::clave_tipo( $c->tipo ),
				'numero'      => $c->numero,
				'fechas'      => Fechas::intervalo( $c->fecha_inicio, $c->fecha_final ),
				'fecha'       => Agenda::dia_y_mes( $c->fecha_inicio ),
				'anulado'     => $c->anulado,
				'en_curso'    => Agenda::en_curso( $c, $hoy ),
				'propia'      => $c->diocesis_id === $propia,
				'enlace'      => $enlace,
				'email'       => sanitize_email( (string) ( ( $ficha['email'] ?? '' ) ?: $c->email ) ),
				'telefono'    => $telefono,
				'tel_href'    => $telefono ? 'tel:' . preg_replace( '/[^\d+]/', '', $telefono ) : '',
				'web'         => (string) ( $ficha['web'] ?? '' ),
				'poblacion'   => (string) ( $ficha['poblacion'] ?? '' ),
			);
		}

		if ( $grupos ) {
			wp_enqueue_script( 'decolores-cursillos-espana' );
		}

		return $this->plantilla(
			'cursillos-espana',
			array(
				'estilo'           => $this->estilo(),
				'texto'            => $this->ajustes->texto( 'texto_otras_diocesis' ),
				'grupos'           => $grupos,
				'total'            => count( $lista ),
				'filtros'          => Agenda::filtros( $lista ),
				'fecha'            => $lectura['fecha'],
				'sin_cuenta_atras' => true,
			)
		);
	}

	/**
	 * Shortcode [decolores_mundo_de_cursillo] y bloque «El mundo está de Cursillo»: los Cursillos que se celebran
	 * ahora en toda España y los que empiezan esta semana, con un enlace para enviar una palanca por correo a su
	 * diócesis. La web no guarda ni envía nada: abre el correo de quien visita.
	 */
	public function mundo_de_cursillo(): string {
		$lectura     = ( new Nacional( $this->ajustes ) )->leer();
		$hoy         = current_datetime()->format( 'Y-m-d' );
		$mundo       = Agenda::mundo( $lectura['cursillos'], $hoy );
		$completador = new Completador( $this->ajustes );
		$propia      = $this->ajustes->get( 'diocesis_id' );

		$ficha = function ( Cursillo $c ) use ( $completador, $propia, $hoy ): array {
			$datos    = $completador->ficha_diocesis( $c->diocesis_id, true ) ?? array();
			$correo   = sanitize_email( (string) ( $datos['intendencia'] ?? '' ) );
			$correo   = is_email( $correo ) ? $correo : sanitize_email( (string) ( ( $datos['email'] ?? '' ) ?: $c->email ) );
			$diocesis = '' !== $c->diocesis ? $c->diocesis : $c->diocesis_id;
			$titulo   = null === $c->numero
				/* translators: %s: diócesis */
				? sprintf( __( 'Cursillo de %s', 'decolores' ), $diocesis )
				/* translators: 1: número del Cursillo, 2: diócesis */
				: sprintf( __( 'Cursillo nº %1$d de %2$s', 'decolores' ), $c->numero, $diocesis );
			$dia      = Agenda::dia_de( $c, $hoy );
			return array(
				'diocesis' => $diocesis,
				'numero'   => $c->numero,
				'tipo'     => Textos::tipo_cursillo( $c->tipo ),
				'fechas'   => Fechas::intervalo( $c->fecha_inicio, $c->fecha_final ),
				'dia'      => $dia['dia'],
				'total'    => $dia['total'],
				'propia'   => $c->diocesis_id === $propia,
				'correo'   => is_email( $correo ) ? $correo : '',
				/* translators: %s: «Cursillo nº 171 de Valencia» */
				'asunto'   => sprintf( __( 'Palanca para el %s', 'decolores' ), $titulo ),
			);
		};

		return $this->plantilla(
			'mundo-de-cursillo',
			array(
				'estilo'           => $this->estilo(),
				'texto'            => $this->ajustes->texto( 'texto_mundo' ),
				'ahora'            => array_map( $ficha, $mundo['ahora'] ),
				'pronto'           => array_map( $ficha, $mundo['pronto'] ),
				'leido'            => ! empty( $lectura['cursillos'] ),
				'sin_cuenta_atras' => true,
			)
		);
	}

	/**
	 * En la página de un evento (Cursillo o actividad), The Events Calendar usa nuestra plantilla completa.
	 */
	public function plantilla_evento( string $archivo, string $plantilla ): string {
		if ( ! in_array( $plantilla, array( 'single-event.php', 'single-event-blocks.php' ), true ) ) {
			return $archivo;
		}
		$id = (int) get_the_ID();
		if ( ! $id || ! $this->es_evento( $id ) ) {
			return $archivo;
		}
		$this->pagina_completa = true;
		$propia                = locate_template( 'decolores/pagina-cursillo.php' );
		return $propia ? $propia : DECOLORES_ACTIVIDADES_DIR . 'templates/pagina-cursillo.php';
	}

	/**
	 * Marca la página de un Cursillo para que el tema oculte su propia cabecera de título.
	 *
	 * @param string[] $clases Clases del body.
	 * @return string[]
	 */
	public function clase_body( array $clases ): array {
		if ( is_singular( AlmacenTec::POST_TYPE ) && $this->es_evento( (int) get_queried_object_id() ) ) {
			$clases[] = 'decolores-pagina-cursillo';
		}
		return $clases;
	}

	public function ancho_completo( string $clase ): string {
		if ( is_singular( AlmacenTec::POST_TYPE ) && $this->es_evento( (int) get_queried_object_id() ) ) {
			return 'full-width';
		}
		// Una página con la lista de otras diócesis tampoco necesita barra lateral.
		$post = get_post( get_queried_object_id() );
		if ( is_singular() && $post && ( has_block( 'decolores/cursillos-espana', $post ) || has_shortcode( $post->post_content, 'decolores_cursillos_espana' ) ) ) {
			return 'full-width';
		}
		return $clase;
	}

	/**
	 * HTML de la página completa del Cursillo actual. Lo usa templates/pagina-cursillo.php.
	 */
	public function pagina( int $id ): string {
		$this->tarjeta_mostrada = true; // El contenido del evento ya va dentro de la página: sin tarjeta.
		wp_enqueue_script( 'decolores-evento' );

		$datos = $this->datos( $id );

		$contenido = (string) get_post_field( 'post_content', $id );
		$datos['contenido'] = '' !== trim( $contenido ) ? apply_filters( 'the_content', $contenido ) : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		$datos['extracto']  = (string) get_post_field( 'post_excerpt', $id );

		$inicio                = substr( (string) get_post_meta( $id, '_EventStartDate', true ), 0, 10 );
		$fin                   = substr( (string) get_post_meta( $id, '_EventEndDate', true ), 0, 10 );
		$datos['inicio_largo'] = $inicio ? Fechas::larga( $inicio ) : '';
		$datos['fin_largo']    = $fin ? Fechas::larga( $fin ) : '';
		$datos['numero']       = (string) get_post_meta( $id, AlmacenTec::META_NUMERO, true );
		$datos['imagen_grande'] = has_post_thumbnail( $id ) ? (string) get_the_post_thumbnail( $id, 'large', array( 'loading' => 'eager' ) ) : '';
		$datos['direccion']    = function_exists( 'tribe_get_full_address' ) && get_post_meta( $id, '_EventVenueID', true ) ? trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) tribe_get_full_address( $id ) ) ), " \t\n\r\0\x0B," ) : '';
		$datos['mapa']         = function_exists( 'tribe_get_map_link' ) && $datos['direccion'] ? (string) tribe_get_map_link( $id ) : '';
		$datos['gcal']         = function_exists( 'tribe_get_gcal_link' ) ? (string) tribe_get_gcal_link( $id ) : '';
		$datos['ical']         = function_exists( 'tribe_get_single_ical_link' ) ? (string) tribe_get_single_ical_link( $id ) : '';

		$org_id               = (int) get_post_meta( $id, '_EventOrganizerID', true );
		$datos['organizador'] = array(
			'nombre'   => $org_id ? get_the_title( $org_id ) : '',
			'telefono' => $org_id ? (string) get_post_meta( $org_id, '_OrganizerPhone', true ) : '',
			'email'    => $org_id ? (string) get_post_meta( $org_id, '_OrganizerEmail', true ) : '',
			'web'      => $org_id ? (string) get_post_meta( $org_id, '_OrganizerWebsite', true ) : '',
		);

		/* translators: 1: título, 2: fechas */
		$texto              = sprintf( __( '%1$s · %2$s', 'decolores' ), $datos['titulo'], $datos['fechas'] );
		$url                = (string) $datos['enlace'];
		$datos['compartir'] = array(
			'whatsapp' => 'https://wa.me/?text=' . rawurlencode( $texto . ' ' . $url ),
			'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
			'telegram' => 'https://t.me/share/url?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $texto ),
			'correo'   => 'mailto:?subject=' . rawurlencode( $datos['titulo'] ) . '&body=' . rawurlencode( $texto . "\n" . $url ),
		);

		$cursillo             = $this->es_cursillo( $id );
		$datos['es_cursillo'] = $cursillo;
		$todo_dia             = in_array( (string) get_post_meta( $id, '_EventAllDay', true ), array( 'yes', '1', 'true' ), true );
		$hora_inicio          = substr( (string) get_post_meta( $id, '_EventStartDate', true ), 11, 5 );
		$hora_fin             = substr( (string) get_post_meta( $id, '_EventEndDate', true ), 11, 5 );
		$datos['horario']     = $todo_dia || '' === $hora_inicio ? '' : $hora_inicio . ' – ' . $hora_fin;
		$datos['web']         = '';

		if ( ! $cursillo ) {
			$tipos             = wp_get_post_terms( $id, AlmacenTec::TAXONOMIA, array( 'fields' => 'names' ) );
			$datos['tipo']     = is_array( $tipos ) && $tipos ? (string) $tipos[0] : '';
			$datos['diocesis'] = '';
			$datos['web']      = (string) get_post_meta( $id, '_EventURL', true );
			if ( $inicio === $fin ) {
				// Un solo día: «Fecha» y «Horario» en lugar de repetir el día en «Empieza» y «Termina».
				$datos['etiqueta_inicio'] = __( 'Fecha', 'decolores' );
				$datos['etiqueta_fin']    = __( 'Horario', 'decolores' );
				$datos['fin_largo']       = $datos['horario'] ? $datos['horario'] : __( 'Todo el día', 'decolores' );
				$datos['icono_fin']       = 'reloj';
			} elseif ( $datos['horario'] ) {
				$datos['inicio_largo'] .= ' · ' . $hora_inicio;
				$datos['fin_largo']    .= ' · ' . $hora_fin;
			}
			$whatsapp                      = preg_replace( '/\D/', '', $this->ajustes->get( 'contacto_whatsapp' ) );
			/* translators: 1: título de la actividad, 2: fechas */
			$mensaje                       = sprintf( __( 'Hola, me gustaría recibir información sobre «%1$s» (%2$s).', 'decolores' ), $datos['titulo'], $datos['fechas'] );
			$datos['contacto']['texto']    = '';
			$datos['contacto']['whatsapp'] = $whatsapp ? 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode( $mensaje ) : '';
		}

		$datos['suscripcion'] = $cursillo ? Calendario::enlaces() : array();

		$otros          = $cursillo ? $this->siguientes_cursillos( 3, $id ) : ( new Calendario( $this->ajustes ) )->proximas_actividades( 3, $id );
		$datos['otros'] = array();
		foreach ( $otros as $otro ) {
			$d                = $this->datos( $otro );
			$datos['otros'][] = array(
				'enlace' => $d['enlace'],
				'titulo' => $d['titulo'],
				'fechas' => $d['fechas'],
				'imagen' => has_post_thumbnail( $otro ) ? (string) get_the_post_thumbnail( $otro, 'medium_large', array( 'loading' => 'lazy' ) ) : '',
				'fecha'  => Agenda::dia_y_mes( substr( (string) get_post_meta( $otro, '_EventStartDate', true ), 0, 10 ) ),
			);
		}

		return $this->plantilla( 'evento-cursillo', $datos );
	}

	/**
	 * Añade la tarjeta del Cursillo al principio del contenido de su página.
	 */
	public function tarjeta_en_evento( string $contenido ): string {
		if ( $this->tarjeta_mostrada || ! is_singular( AlmacenTec::POST_TYPE ) || ! in_the_loop() || ! is_main_query() ) {
			return $contenido;
		}
		$id = (int) get_the_ID();
		if ( ! $this->es_cursillo( $id ) ) {
			return $contenido;
		}
		$this->tarjeta_mostrada = true;

		return $this->plantilla( 'tarjeta-cursillo', $this->datos( $id ) ) . $contenido;
	}

	/**
	 * Bloque y shortcode «Próximo Cursillo».
	 */
	public function proximo_cursillo(): string {
		$id = $this->siguiente_cursillo();
		return $this->plantilla(
			'proximo-cursillo',
			$id ? $this->datos( $id ) : array(
				'vacio'      => true,
				'antetitulo' => __( 'Próximo Cursillo', 'decolores' ),
				'texto'      => $this->ajustes->texto( 'texto_sin_proximo' ),
				'estilo'     => $this->estilo(),
			)
		);
	}

	/**
	 * Todos los eventos (Cursillos y actividades) usan la página propia.
	 */
	private function es_evento( int $id ): bool {
		return AlmacenTec::POST_TYPE === get_post_type( $id );
	}

	private function es_cursillo( int $id ): bool {
		return AlmacenTec::ORIGEN_MCC === get_post_meta( $id, AlmacenTec::META_ORIGEN, true )
			|| has_term( $this->ajustes->get( 'categoria' ), AlmacenTec::TAXONOMIA, $id );
	}

	private function siguiente_cursillo(): ?int {
		$ids = $this->siguientes_cursillos( 1 );
		return $ids ? $ids[0] : null;
	}

	/**
	 * Próximos Cursillos publicados y no anulados, por fecha de inicio.
	 *
	 * @return int[]
	 */
	private function siguientes_cursillos( int $cuantos, int $excluir = 0 ): array {
		return ( new Calendario( $this->ajustes ) )->proximos( $cuantos, $excluir );
	}

	/**
	 * Datos del evento listos para la plantilla.
	 *
	 * @return array<string,mixed>
	 */
	private function datos( int $id ): array {
		$inicio     = (string) get_post_meta( $id, '_EventStartDate', true );
		$fin        = (string) get_post_meta( $id, '_EventEndDate', true );
		$inicio_utc = (string) get_post_meta( $id, '_EventStartDateUTC', true );
		$fin_utc    = (string) get_post_meta( $id, '_EventEndDateUTC', true );
		$titulo     = get_the_title( $id );
		$fechas     = $inicio && $fin ? Fechas::intervalo( substr( $inicio, 0, 10 ), substr( $fin, 0, 10 ) ) : '';
		$cancelado  = 'canceled' === get_post_meta( $id, '_tribe_events_status', true );

		$telefono = $this->ajustes->get( 'contacto_telefono' );
		$whatsapp = preg_replace( '/\D/', '', $this->ajustes->get( 'contacto_whatsapp' ) );
		/* translators: 1: título del Cursillo, 2: fechas */
		$mensaje = sprintf( __( 'Hola, me gustaría recibir información sobre el %1$s (%2$s).', 'decolores' ), $titulo, $fechas );

		return array(
			'vacio'      => false,
			'antetitulo' => __( 'Próximo Cursillo', 'decolores' ),
			'id'         => $id,
			'titulo'     => $titulo,
			'enlace'     => get_permalink( $id ),
			'tipo'       => Textos::tipo_cursillo( (string) get_post_meta( $id, AlmacenTec::META_TIPO, true ) ),
			'diocesis'   => (string) get_post_meta( $id, AlmacenTec::META_DIOCESIS, true ),
			'fechas'     => $fechas,
			'inicio_iso' => $inicio_utc ? gmdate( 'c', strtotime( $inicio_utc . ' UTC' ) ) : '',
			'fin_iso'    => $fin_utc ? gmdate( 'c', strtotime( $fin_utc . ' UTC' ) ) : '',
			'cancelado'  => $cancelado,
			'motivo'     => $cancelado ? (string) get_post_meta( $id, '_tribe_events_status_reason', true ) : '',
			'lugar'      => function_exists( 'tribe_get_venue' ) ? (string) tribe_get_venue( $id ) : '',
			'imagen'     => has_post_thumbnail( $id ) ? (string) get_the_post_thumbnail( $id, 'large', array( 'class' => 'decolores-proximo__imagen', 'loading' => 'lazy' ) ) : '',
			'contacto'   => array(
				'texto'    => $this->ajustes->texto( 'texto_inscripcion' ),
				'nombre'   => $this->ajustes->texto( 'contacto_nombre' ),
				'telefono' => $telefono,
				'tel_href' => $telefono ? 'tel:' . preg_replace( '/[^\d+]/', '', $telefono ) : '',
				'whatsapp' => $whatsapp ? 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode( $mensaje ) : '',
			),
			'estilo'     => $this->estilo(),
		);
	}

	private function estilo(): string {
		return sprintf(
			'--decolores-principal:%s;--decolores-acento:%s;',
			$this->ajustes->get( 'color_principal' ),
			$this->ajustes->get( 'color_acento' )
		);
	}

	/**
	 * Carga una plantilla. El tema puede sustituirla con decolores/<nombre>.php.
	 *
	 * @param array<string,mixed> $datos Datos para la plantilla.
	 */
	private function plantilla( string $nombre, array $datos ): string {
		wp_enqueue_style( 'decolores-actividades' );
		if ( empty( $datos['vacio'] ) && empty( $datos['cancelado'] ) && empty( $datos['sin_cuenta_atras'] ) ) {
			wp_enqueue_script( 'decolores-cuenta-atras' );
		}

		$archivo = locate_template( 'decolores/' . $nombre . '.php' );
		if ( ! $archivo ) {
			$archivo = DECOLORES_ACTIVIDADES_DIR . 'templates/' . $nombre . '.php';
		}

		ob_start();
		( static function ( string $archivo, array $datos ): void {
			include $archivo;
		} )( $archivo, $datos );
		return (string) ob_get_clean();
	}
}
