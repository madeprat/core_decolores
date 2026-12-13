<?php
/**
 * Dónde se guardan las cartas y cuándo se borran.
 *
 * @package DeColores\Palancas
 */

namespace DeColores\Palancas;

/**
 * Cada carta es una entrada privada de tipo «decolores_carta», hija del evento del Cursillo, con el número del
 * destinatario (0 = para todos). No se guarda nada de quien la escribe: ni correo, ni IP, ni usuario.
 */
final class Cartas {

	public const TIPO          = 'decolores_carta';
	public const META_DESTINO  = '_decolores_destino';
	public const META_NUMEROS  = '_decolores_palancas_participantes';
	public const META_CODIGO   = '_decolores_palancas_codigo';
	public const META_ABIERTAS = '_decolores_palancas_abiertas';
	public const OPCION        = 'decolores_palancas';
	public const TAREA         = 'decolores_palancas_borrar';

	/**
	 * Los Cursillos son los eventos de The Events Calendar de la categoría de Cursillos de De Colores · Actividades
	 * (opción decolores_actividades, clave categoria; «Cursillo» si no hay), sincronizados o creados a mano.
	 */
	private const EVENTO    = 'tribe_events';
	private const TAXONOMIA = 'tribe_events_cat';

	public static function registrar(): void {
		add_action( 'init', array( self::class, 'tipo' ) );
		add_action( self::TAREA, array( self::class, 'borrar_caducadas' ) );
		add_action( 'before_delete_post', array( self::class, 'al_borrar_evento' ) );
		add_action( 'admin_init', array( self::class, 'texto_privacidad' ) );
		if ( ! wp_next_scheduled( self::TAREA ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::TAREA );
		}
	}

	public static function tipo(): void {
		register_post_type(
			self::TIPO,
			array(
				'label'               => __( 'Cartas de palanca', 'decolores' ),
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
	 * Días que se guardan las cartas después del último día del Cursillo.
	 */
	public static function dias(): int {
		$ajustes = (array) get_option( self::OPCION, array() );
		return max( 1, min( 90, (int) ( $ajustes['dias'] ?? 7 ) ) );
	}

	/**
	 * Cursillos de la diócesis cuyo plazo de cartas no ha acabado, por fecha.
	 *
	 * @return \WP_Post[]
	 */
	public static function cursillos(): array {
		$desde = gmdate( 'Y-m-d', strtotime( current_datetime()->format( 'Y-m-d' ) . ' 12:00:00 UTC' ) - self::dias() * DAY_IN_SECONDS );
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
					array( 'key' => '_EventEndDate', 'value' => $desde, 'compare' => '>=', 'type' => 'DATE' ),
					array(
						'relation' => 'OR',
						array( 'key' => '_tribe_events_status', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_tribe_events_status', 'value' => 'canceled', 'compare' => '!=' ),
					),
				),
			)
		);
		// Con Polylang, cada idioma tiene su copia del evento: las cartas van a la del idioma principal.
		return array_slice( array_values( array_filter( $lista, static fn( \WP_Post $c ): bool => self::original( $c->ID ) === $c->ID ) ), 0, 20 );
	}

	public static function es_cursillo( int $id ): bool {
		return self::EVENTO === get_post_type( $id ) && has_term( self::categoria(), self::TAXONOMIA, $id ) && self::original( $id ) === $id;
	}

	private static function categoria(): string {
		$ajustes = get_option( 'decolores_actividades' );
		return is_array( $ajustes ) && ! empty( $ajustes['categoria'] ) ? (string) $ajustes['categoria'] : 'Cursillo';
	}

	private static function original( int $id ): int {
		if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
			$original = (int) pll_get_post( $id, (string) pll_default_language() );
			return $original > 0 ? $original : $id;
		}
		return $id;
	}

	public static function fin( int $cursillo ): string {
		return substr( (string) get_post_meta( $cursillo, '_EventEndDate', true ), 0, 10 );
	}

	public static function inicio( int $cursillo ): string {
		return substr( (string) get_post_meta( $cursillo, '_EventStartDate', true ), 0, 10 );
	}

	public static function participantes( int $cursillo ): int {
		return max( 0, min( Reglas::MAX_PARTICIPANTES, (int) get_post_meta( $cursillo, self::META_NUMEROS, true ) ) );
	}

	/**
	 * Se pueden escribir cartas: abiertas por la Intendencia, con código, con participantes y antes de que acabe.
	 */
	public static function abiertas( int $cursillo ): bool {
		return '1' === get_post_meta( $cursillo, self::META_ABIERTAS, true )
			&& '' !== (string) get_post_meta( $cursillo, self::META_CODIGO, true )
			&& self::participantes( $cursillo ) > 0
			&& current_datetime()->format( 'Y-m-d' ) <= self::fin( $cursillo );
	}

	public static function guardar( int $cursillo, int $destino, string $texto ): bool {
		$id = wp_insert_post(
			array(
				'post_type'    => self::TIPO,
				'post_status'  => 'private',
				'post_parent'  => $cursillo,
				'post_author'  => 0,
				'post_title'   => 0 === $destino ? 'Para todos' : 'Para el nº ' . $destino,
				'post_content' => $texto,
				'meta_input'   => array( self::META_DESTINO => $destino ),
			),
			true
		);
		return ! is_wp_error( $id ) && $id > 0;
	}

	/**
	 * Cartas de un Cursillo, de la más antigua a la más nueva.
	 *
	 * @return array<int, array{destino:int, texto:string, fecha:string}>
	 */
	public static function de( int $cursillo ): array {
		$cartas = get_posts(
			array(
				'post_type'        => self::TIPO,
				'post_status'      => 'private',
				'post_parent'      => $cursillo,
				'posts_per_page'   => -1,
				'orderby'          => 'date',
				'order'            => 'ASC',
				'suppress_filters' => true,
			)
		);
		return array_map(
			static fn( \WP_Post $c ): array => array(
				'destino' => (int) get_post_meta( $c->ID, self::META_DESTINO, true ),
				'texto'   => (string) $c->post_content,
				'fecha'   => (string) $c->post_date,
			),
			$cartas
		);
	}

	public static function cuantas( int $cursillo ): int {
		$ids = get_posts(
			array(
				'post_type'        => self::TIPO,
				'post_status'      => 'private',
				'post_parent'      => $cursillo,
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		return count( $ids );
	}

	public static function borrar_de( int $cursillo ): int {
		$ids = get_posts(
			array(
				'post_type'        => self::TIPO,
				'post_status'      => 'any',
				'post_parent'      => $cursillo,
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
		return count( $ids );
	}

	/**
	 * Tarea diaria: borra las cartas de los Cursillos que acabaron hace más de los días de plazo, y las que se
	 * quedaron sin Cursillo.
	 */
	public static function borrar_caducadas(): void {
		$hoy     = current_datetime()->format( 'Y-m-d' );
		$padres  = array_unique(
			array_map(
				'intval',
				wp_list_pluck(
					get_posts(
						array(
							'post_type'        => self::TIPO,
							'post_status'      => 'any',
							'posts_per_page'   => -1,
							'suppress_filters' => true,
						)
					),
					'post_parent'
				)
			)
		);
		foreach ( $padres as $cursillo ) {
			if ( ! get_post( $cursillo ) || Reglas::caducadas( self::fin( $cursillo ), self::dias(), $hoy ) ) {
				self::borrar_de( $cursillo );
			}
		}
	}

	/**
	 * Si se borra un Cursillo, se borran con él sus cartas.
	 */
	public static function al_borrar_evento( int $id ): void {
		if ( self::EVENTO === get_post_type( $id ) ) {
			self::borrar_de( $id );
		}
	}

	/**
	 * Texto sugerido para la política de privacidad (Ajustes → Privacidad).
	 */
	public static function texto_privacidad(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		wp_add_privacy_policy_content(
			__( 'De Colores · Palancas', 'decolores' ),
			wp_kses_post(
				'<p>' . sprintf(
					/* translators: %d: días */
					__( 'Las cartas de palanca se dirigen a un número de participante, nunca a un nombre. La web guarda solo el texto de la carta y el número; no guarda el nombre, el correo ni la dirección IP de quien escribe. Las cartas solo las ven los administradores de la web para imprimirlas y entregarlas, y se borran automáticamente %d días después de terminar el Cursillo.', 'decolores' ),
					self::dias()
				) . '</p>'
			)
		);
	}
}
