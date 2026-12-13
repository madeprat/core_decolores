<?php
/**
 * Dónde se guardan las inscripciones, cuánto tiempo y de qué Cursillos.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Cada inscripción es una entrada privada de tipo «decolores_inscripcion», hija del evento del Cursillo (o sin
 * padre si la persona aún no sabe la fecha). Solo los datos del formulario: ni dirección IP ni usuario. Se borra
 * sola en la fecha guardada en _decolores_borrar.
 */
final class Inscripciones {

	public const TIPO   = 'decolores_inscripcion';
	public const OPCION = 'decolores_inscripcion';
	public const TAREA  = 'decolores_inscripcion_borrar';

	public const META_TELEFONO      = '_decolores_telefono';
	public const META_CORREO        = '_decolores_correo';
	public const META_CONTACTO      = '_decolores_contacto';
	public const META_FRANJA        = '_decolores_franja';
	public const META_ORIGEN        = '_decolores_origen_contacto';
	public const META_ESTADO        = '_decolores_estado';
	public const META_BORRAR        = '_decolores_borrar';
	public const META_CONSENTIMIENTO = '_decolores_consentimiento';

	private const EVENTO    = 'tribe_events';
	private const TAXONOMIA = 'tribe_events_cat';

	public static function registrar(): void {
		add_action( 'init', array( self::class, 'tipo' ) );
		add_action( self::TAREA, array( self::class, 'borrar_caducadas' ) );
		if ( ! wp_next_scheduled( self::TAREA ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::TAREA );
		}
	}

	public static function tipo(): void {
		register_post_type(
			self::TIPO,
			array(
				'label'               => __( 'Inscripciones', 'decolores' ),
				'public'              => false,
				'show_ui'             => false,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'query_var'           => false,
				'rewrite'             => false,
				'supports'            => array(),
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
			)
		);
	}

	public static function activar(): void {
		if ( ! wp_next_scheduled( self::TAREA ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::TAREA );
		}
	}

	public static function desactivar(): void {
		wp_clear_scheduled_hook( self::TAREA );
	}

	/**
	 * Ajustes con sus valores por defecto.
	 *
	 * @return array{aviso:string, datos_en_aviso:bool, dias:int, meses:int, prefijo:string, responsable:string, canal_formulario:bool, canal_telefono:bool, canal_whatsapp:bool, canal_correo:bool, presencial:string}
	 */
	public static function ajustes(): array {
		$a = (array) get_option( self::OPCION, array() );
		return array(
			'aviso'          => (string) ( $a['aviso'] ?? '' ),
			'datos_en_aviso' => ! empty( $a['datos_en_aviso'] ),
			'dias'           => max( 1, min( 365, (int) ( $a['dias'] ?? 30 ) ) ),
			'meses'          => max( 1, min( 24, (int) ( $a['meses'] ?? 6 ) ) ),
			'prefijo'        => (string) preg_replace( '/\D/', '', (string) ( $a['prefijo'] ?? '34' ) ),
			'responsable'    => (string) ( $a['responsable'] ?? '' ),
			// Formas de inscribirse: todas activas salvo que se quiten en los ajustes.
			'canal_formulario' => ! isset( $a['canal_formulario'] ) || ! empty( $a['canal_formulario'] ),
			'canal_telefono'   => ! isset( $a['canal_telefono'] ) || ! empty( $a['canal_telefono'] ),
			'canal_whatsapp'   => ! isset( $a['canal_whatsapp'] ) || ! empty( $a['canal_whatsapp'] ),
			'canal_correo'     => ! isset( $a['canal_correo'] ) || ! empty( $a['canal_correo'] ),
			'presencial'       => (string) ( $a['presencial'] ?? '' ),
		);
	}

	/**
	 * Datos de la diócesis que da De Colores · Actividades (filtro decolores_datos_sitio).
	 *
	 * @return array<string,string>
	 */
	public static function sitio(): array {
		$base  = array_fill_keys( array( 'diocesis', 'telefono', 'tel_href', 'email', 'whatsapp', 'contacto_nombre', 'texto_inscripcion' ), '' );
		$datos = apply_filters( 'decolores_datos_sitio', $base ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		$datos = array_map( 'strval', array_merge( $base, is_array( $datos ) ? $datos : array() ) );
		if ( '' === $datos['diocesis'] ) {
			$datos['diocesis'] = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		}
		return $datos;
	}

	/**
	 * Correo al que llegan los avisos: el de los ajustes; si no hay, el de contacto de la diócesis; si no, el de
	 * la administración de la web.
	 */
	public static function correo_aviso(): string {
		$aviso = self::ajustes()['aviso'];
		if ( is_email( $aviso ) ) {
			return $aviso;
		}
		$sitio = self::sitio()['email'];
		return is_email( $sitio ) ? $sitio : (string) get_option( 'admin_email' );
	}

	/**
	 * Cursillos de la diócesis abiertos a inscripción: los eventos publicados de la categoría de Cursillos de
	 * De Colores · Actividades que aún no han empezado, por fecha. Con Polylang, el del idioma principal.
	 *
	 * @return \WP_Post[]
	 */
	public static function cursillos(): array {
		$hoy   = current_datetime()->format( 'Y-m-d' );
		$lista = get_posts(
			array(
				'post_type'        => self::EVENTO,
				'post_status'      => 'publish',
				'posts_per_page'   => 40,
				'suppress_filters' => true,
				'lang'             => '',
				'orderby'          => 'meta_value',
				'meta_key'         => '_EventStartDate', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'order'            => 'ASC',
				'tax_query'        => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array( 'taxonomy' => self::TAXONOMIA, 'field' => 'name', 'terms' => self::categoria() ),
				),
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array( 'key' => '_EventStartDate', 'value' => $hoy, 'compare' => '>', 'type' => 'DATE' ),
					array(
						'relation' => 'OR',
						array( 'key' => '_tribe_events_status', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_tribe_events_status', 'value' => 'canceled', 'compare' => '!=' ),
					),
				),
			)
		);
		return array_slice( array_values( array_filter( $lista, static fn( \WP_Post $c ): bool => self::original( $c->ID ) === $c->ID ) ), 0, 12 );
	}

	public static function es_cursillo_abierto( int $id ): bool {
		foreach ( self::cursillos() as $c ) {
			if ( $c->ID === $id ) {
				return true;
			}
		}
		return false;
	}

	private static function categoria(): string {
		$ajustes = get_option( 'decolores_actividades' );
		return is_array( $ajustes ) && ! empty( $ajustes['categoria'] ) ? (string) $ajustes['categoria'] : 'Cursillo';
	}

	public static function original( int $id ): int {
		if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
			$original = (int) pll_get_post( $id, (string) pll_default_language() );
			return $original > 0 ? $original : $id;
		}
		return $id;
	}

	public static function inicio( int $cursillo ): string {
		return substr( (string) get_post_meta( $cursillo, '_EventStartDate', true ), 0, 10 );
	}

	public static function fin( int $cursillo ): string {
		return substr( (string) get_post_meta( $cursillo, '_EventEndDate', true ), 0, 10 );
	}

	/**
	 * «Cursillo nº 171 · 18–21 feb 2027» para listas y avisos.
	 */
	public static function nombre_cursillo( int $cursillo ): string {
		if ( ! $cursillo ) {
			return __( 'Sin fecha elegida', 'decolores' );
		}
		$inicio = self::inicio( $cursillo );
		$fin    = self::fin( $cursillo );
		$fechas = '';
		if ( '' !== $inicio ) {
			$fechas = wp_date( 'j M', strtotime( $inicio . ' 12:00:00 UTC' ), new \DateTimeZone( 'UTC' ) );
			if ( '' !== $fin && $fin !== $inicio ) {
				$fechas .= ' – ' . wp_date( 'j M Y', strtotime( $fin . ' 12:00:00 UTC' ), new \DateTimeZone( 'UTC' ) );
			}
		}
		return html_entity_decode( get_the_title( $cursillo ), ENT_QUOTES, 'UTF-8' ) . ( '' !== $fechas ? ' · ' . $fechas : '' );
	}

	/**
	 * Guarda una inscripción. Devuelve su id o 0.
	 *
	 * @param array<string,string> $v Valores ya validados.
	 */
	public static function guardar( array $v, string $texto_consentimiento ): int {
		$ajustes  = self::ajustes();
		$cursillo = (int) $v['cursillo'];
		$hoy      = current_datetime()->format( 'Y-m-d' );
		$id       = wp_insert_post(
			array(
				'post_type'    => self::TIPO,
				'post_status'  => 'private',
				'post_parent'  => $cursillo,
				'post_author'  => 0,
				'post_title'   => $v['nombre'],
				'post_content' => $v['comentario'],
				'meta_input'   => array(
					self::META_TELEFONO       => $v['telefono'],
					self::META_CORREO         => $v['correo'],
					self::META_CONTACTO       => $v['contacto'],
					self::META_FRANJA         => $v['franja'],
					self::META_ORIGEN         => $v['origen'],
					self::META_ESTADO         => 'nueva',
					self::META_BORRAR         => Reglas::fecha_borrado( $cursillo ? self::fin( $cursillo ) : '', $hoy, $ajustes['dias'], $ajustes['meses'] ),
					// Prueba del consentimiento: cuándo y con qué texto (su huella), sin guardar nada más.
					self::META_CONSENTIMIENTO => current_time( 'mysql' ) . ' · ' . substr( hash( 'sha256', $texto_consentimiento ), 0, 16 ),
				),
			),
			true
		);
		return is_wp_error( $id ) ? 0 : (int) $id;
	}

	/**
	 * @return \WP_Post[]
	 */
	public static function todas( ?int $cursillo = null ): array {
		$args = array(
			'post_type'        => self::TIPO,
			'post_status'      => 'private',
			'posts_per_page'   => -1,
			'orderby'          => 'date',
			'order'            => 'DESC',
			'suppress_filters' => true,
		);
		if ( null !== $cursillo ) {
			$args['post_parent'] = $cursillo;
		}
		return get_posts( $args );
	}

	public static function nuevas(): int {
		return count(
			get_posts(
				array(
					'post_type'        => self::TIPO,
					'post_status'      => 'private',
					'posts_per_page'   => -1,
					'fields'           => 'ids',
					'suppress_filters' => true,
					'meta_key'         => self::META_ESTADO, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'       => 'nueva', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				)
			)
		);
	}

	public static function es_inscripcion( int $id ): bool {
		return self::TIPO === get_post_type( $id );
	}

	/**
	 * Borra las inscripciones cuya fecha de borrado ya ha pasado. Lo hace la tarea diaria.
	 */
	public static function borrar_caducadas(): void {
		$hoy = current_datetime()->format( 'Y-m-d' );
		$ids = get_posts(
			array(
				'post_type'        => self::TIPO,
				'post_status'      => 'any',
				'posts_per_page'   => 500,
				'fields'           => 'ids',
				'suppress_filters' => true,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array( 'key' => self::META_BORRAR, 'value' => $hoy, 'compare' => '<', 'type' => 'DATE' ),
				),
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
	}
}
