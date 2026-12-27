<?php
/**
 * Palancas recibidas desde el globo o desde una aplicación móvil para los Cursillos de la diócesis.
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Cada palanca es una entrada privada de tipo «decolores_palanca»: Cursillo (clave del servicio nacional), origen
 * (una diócesis o un país) y mensaje de la lista. Todas salen en el mural: quien envía una palanca lo sabe. Sin nombre,
 * correo, IP ni usuario.
 */
final class Palancas {

	public const TIPO     = 'decolores_palanca';
	public const OPCION   = 'decolores_mundo';
	public const TAREA    = 'decolores_mundo_borrar';
	private const RESUMEN = 'decolores_mundo_resumen';

	public static function registrar(): void {
		add_action( 'init', array( self::class, 'tipo' ) );
		add_action( 'init', array( self::class, 'cadenas' ) );
		add_action( self::TAREA, array( self::class, 'borrar_caducadas' ) );
		add_action( 'admin_init', array( self::class, 'texto_privacidad' ) );
		if ( ! wp_next_scheduled( self::TAREA ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::TAREA );
		}
	}

	public static function tipo(): void {
		register_post_type(
			self::TIPO,
			array(
				'label'              => __( 'Palancas del mundo', 'decolores' ),
				'public'             => false,
				'show_ui'            => false,
				'show_in_rest'       => false,
				'publicly_queryable' => false,
				'query_var'          => false,
				'rewrite'            => false,
				'supports'           => array(),
				'capabilities'       => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'       => true,
			)
		);
	}

	public static function desactivar(): void {
		wp_clear_scheduled_hook( self::TAREA );
	}

	/**
	 * @return array{mensajes: string, dias: int}
	 */
	public static function ajustes(): array {
		$guardado = (array) get_option( self::OPCION, array() );
		return array(
			'mensajes' => (string) ( $guardado['mensajes'] ?? implode(
				"\n",
				array(
					'Rezo por vosotros',
					'Ofrezco mi Eucaristía por vosotros',
					'Ofrezco un Rosario por vosotros',
					'Ofrezco mi trabajo de hoy por vosotros',
					'Ofrezco un sacrificio por vosotros',
					'Os acompañamos desde nuestra Ultreya',
				)
			) ),
			'dias'        => max( 1, min( 365, (int) ( $guardado['dias'] ?? 30 ) ) ),
			'nombre'      => (string) ( $guardado['nombre'] ?? '' ),
			'coordenadas' => (string) ( $guardado['coordenadas'] ?? '' ),
		);
	}

	/**
	 * Mensajes de la lista, en castellano (como se guardan).
	 *
	 * @return string[]
	 */
	public static function mensajes(): array {
		return Reglas::mensajes( self::ajustes()['mensajes'] );
	}

	/**
	 * Un mensaje en el idioma de la página (Idiomas → Traducciones, grupo «De Colores», con Polylang).
	 */
	public static function traducir( string $mensaje ): string {
		return function_exists( 'pll__' ) ? (string) pll__( $mensaje ) : $mensaje;
	}

	public static function cadenas(): void {
		if ( function_exists( 'pll_register_string' ) ) {
			foreach ( self::mensajes() as $i => $mensaje ) {
				pll_register_string( 'decolores_mundo_mensaje_' . $i, $mensaje, 'De Colores' );
			}
		}
	}

	public static function guardar( array $cursillo, string $origen, string $mensaje ): bool {
		$id = wp_insert_post(
			array(
				'post_type'    => self::TIPO,
				'post_status'  => 'private',
				'post_author'  => 0,
				'post_title'   => (string) $cursillo['clave'],
				'post_content' => $mensaje,
				'meta_input'   => array(
					'_decolores_clave'  => (string) $cursillo['clave'],
					'_decolores_origen' => $origen,
					'_decolores_fin'    => (string) $cursillo['fin'],
				),
			),
			true
		);
		delete_transient( self::RESUMEN );
		return ! is_wp_error( $id ) && $id > 0;
	}

	/**
	 * @return array<int, array{clave:string, origen:string, mensaje:string, fecha:string}>
	 */
	public static function todas( string $clave = '' ): array {
		$args = array(
			'post_type'        => self::TIPO,
			'post_status'      => 'private',
			'posts_per_page'   => -1,
			'orderby'          => 'date',
			'order'            => 'DESC',
			'suppress_filters' => true,
		);
		if ( '' !== $clave ) {
			$args['meta_key']   = '_decolores_clave'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['meta_value'] = $clave; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		}
		return array_map(
			static fn( \WP_Post $p ): array => array(
				'clave'   => (string) get_post_meta( $p->ID, '_decolores_clave', true ),
				'origen'  => (string) get_post_meta( $p->ID, '_decolores_origen', true ),
				'mensaje' => (string) $p->post_content,
				'fecha'   => (string) $p->post_date,
			),
			get_posts( $args )
		);
	}

	/**
	 * Lo que se muestra en el globo: palancas por Cursillo, arcos desde cada origen y las últimas del mural.
	 *
	 * @return array{cuentas: array<string,int>, arcos: array<int, array{origen:string, clave:string, n:int}>, mural: array<int, array<string,string>>}
	 */
	public static function resumen(): array {
		$guardado = get_transient( self::RESUMEN );
		if ( is_array( $guardado ) ) {
			return $guardado;
		}
		$cuentas = array();
		$arcos   = array();
		$mural   = array();
		foreach ( self::todas() as $p ) {
			$cuentas[ $p['clave'] ] = ( $cuentas[ $p['clave'] ] ?? 0 ) + 1;
			$k           = $p['origen'] . '|' . $p['clave'];
			$arcos[ $k ] = array(
				'origen' => $p['origen'],
				'clave'  => $p['clave'],
				'n'      => ( $arcos[ $k ]['n'] ?? 0 ) + 1,
			);
			if ( count( $mural ) < 12 ) {
				$mural[] = array(
					'origen'  => $p['origen'],
					'clave'   => $p['clave'],
					'mensaje' => $p['mensaje'],
					'fecha'   => substr( $p['fecha'], 0, 10 ),
				);
			}
		}
		$resumen = array( 'cuentas' => $cuentas, 'arcos' => array_values( $arcos ), 'mural' => $mural );
		set_transient( self::RESUMEN, $resumen, HOUR_IN_SECONDS );
		return $resumen;
	}

	/**
	 * Tarea diaria: borra las palancas de los Cursillos terminados hace más de los días de plazo.
	 */
	public static function borrar_caducadas(): void {
		$limite = gmdate( 'Y-m-d', strtotime( current_datetime()->format( 'Y-m-d' ) . ' 12:00:00 UTC' ) - self::ajustes()['dias'] * 86400 );
		$ids    = get_posts(
			array(
				'post_type'        => self::TIPO,
				'post_status'      => 'any',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array( 'key' => '_decolores_fin', 'value' => $limite, 'compare' => '<', 'type' => 'DATE' ),
				),
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
		if ( $ids ) {
			delete_transient( self::RESUMEN );
		}
	}

	public static function texto_privacidad(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		wp_add_privacy_policy_content(
			__( 'De Colores · El mundo está de Cursillo', 'decolores' ),
			wp_kses_post(
				'<p>' . sprintf(
					/* translators: %d: días */
					__( 'Las palancas que se envían desde el globo o desde una aplicación móvil guardan solo el Cursillo, el lugar desde el que se reza (una diócesis o un país, elegidos de una lista) y un mensaje de una lista cerrada, y se muestran en el mural de la web. No se guarda el nombre, el correo ni la dirección IP de quien la envía. Se borran %d días después de terminar el Cursillo.', 'decolores' ),
					self::ajustes()['dias']
				) . '</p>'
			)
		);
	}
}
