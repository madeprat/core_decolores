<?php
/**
 * Almacén de eventos sobre The Events Calendar.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

/**
 * Guarda los Cursillos como eventos de The Events Calendar usando su ORM (`tribe_events()`).
 */
final class AlmacenTec implements AlmacenEventos {

	public const POST_TYPE   = 'tribe_events';
	public const TAXONOMIA   = 'tribe_events_cat';
	public const META_ORIGEN = '_decolores_origen';
	public const META_CLAVE  = '_decolores_origen_id';
	public const META_HUELLA = '_decolores_huella';
	public const META_TIPO   = '_decolores_tipo';
	public const META_NUMERO = '_decolores_numero';
	public const META_EMAIL  = '_decolores_email';
	public const META_ANULADO = '_decolores_anulado';
	public const META_DIOCESIS = '_decolores_diocesis';
	public const ORIGEN_MCC  = 'mcc-es';

	public function __construct( private Ajustes $ajustes ) {}

	public function buscar( string $clave ): ?int {
		$ids = get_posts(
			array(
				'post_type'        => self::POST_TYPE,
				'post_status'      => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ),
				'meta_key'         => self::META_CLAVE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => $clave, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'fields'           => 'ids',
				'posts_per_page'   => 1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);

		return $ids ? (int) $ids[0] : null;
	}

	public function descartado( int $evento_id ): bool {
		return 'trash' === get_post_status( $evento_id );
	}

	public function huella( int $evento_id ): string {
		return (string) get_post_meta( $evento_id, self::META_HUELLA, true );
	}

	public function crear( Cursillo $cursillo ): int {
		$args = array_merge(
			$this->datos_del_servicio( $cursillo, null ),
			array(
				'status'  => 'publish',
				'content' => '',
				// Dirección estable y legible: /cursillo-171/ o, sin número, /cursillo-2027-02-18/.
				'slug'    => sanitize_title( 'cursillo-' . ( null === $cursillo->numero ? $cursillo->fecha_inicio : $cursillo->numero ) ),
			)
		);

		$evento = tribe_events()->set_args( $args )->create();
		if ( ! $evento instanceof \WP_Post ) {
			throw new \RuntimeException( sprintf( 'No se pudo crear el evento del %s.', $cursillo->fecha_inicio ) );
		}

		// La categoría se asigna aparte: wp_insert_post ignora las taxonomías si no hay un usuario
		// con permisos, como ocurre en la sincronización automática.
		wp_set_object_terms( $evento->ID, array( $this->categoria_id() ), self::TAXONOMIA );
		update_post_meta( $evento->ID, self::META_ORIGEN, self::ORIGEN_MCC );
		update_post_meta( $evento->ID, self::META_CLAVE, $cursillo->clave() );

		return (int) $evento->ID;
	}

	public function actualizar( int $evento_id, Cursillo $cursillo ): void {
		$args = $this->datos_del_servicio( $cursillo, $evento_id );

		$guardado = tribe_events()->in( array( $evento_id ) )->set_args( $args )->save();
		if ( empty( $guardado ) ) {
			// El ORM solo encuentra eventos publicados; si el evento está en borrador se actualizan sus metadatos directamente.
			foreach ( $args as $clave => $valor ) {
				if ( str_starts_with( $clave, '_' ) ) {
					update_post_meta( $evento_id, $clave, $valor );
				}
			}
		}
	}

	public function sincronizados_entre( string $desde, string $hasta ): array {
		$ids = get_posts(
			array(
				'post_type'        => self::POST_TYPE,
				'post_status'      => array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'fields'           => 'ids',
				'posts_per_page'   => -1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => self::META_ORIGEN,
						'value' => self::ORIGEN_MCC,
					),
					array(
						'key'     => '_EventStartDate',
						'value'   => array( $desde . ' 00:00:00', $hasta . ' 23:59:59' ),
						'compare' => 'BETWEEN',
						'type'    => 'DATETIME',
					),
				),
			)
		);

		$resultado = array();
		foreach ( $ids as $id ) {
			$resultado[ (string) get_post_meta( $id, self::META_CLAVE, true ) ] = (int) $id;
		}
		return $resultado;
	}

	/**
	 * Solo lo que viene del servicio. Lugar, contenido, imagen y horario los gestiona el equipo y nunca se tocan.
	 *
	 * @return array<string,mixed>
	 */
	private function datos_del_servicio( Cursillo $cursillo, ?int $evento_id ): array {
		$args = array(
			'title'             => $cursillo->titulo(),
			'start_date'        => $cursillo->fecha_inicio . ' 00:00:00',
			'end_date'          => $cursillo->fecha_final . ' 23:59:59',
			'all_day'           => true,
			'timezone'          => wp_timezone_string(),
			self::META_HUELLA   => $cursillo->huella(),
			self::META_TIPO     => $cursillo->tipo,
			self::META_NUMERO   => null === $cursillo->numero ? '' : (string) $cursillo->numero,
			self::META_EMAIL    => $cursillo->email,
			self::META_ANULADO  => $cursillo->anulado ? '1' : '0',
			self::META_DIOCESIS => $cursillo->diocesis,
		);

		if ( $cursillo->anulado ) {
			$args['_tribe_events_status']        = 'canceled';
			$args['_tribe_events_status_reason'] = $this->ajustes->get( 'motivo_anulacion' );
		} elseif ( null !== $evento_id && '1' === get_post_meta( $evento_id, self::META_ANULADO, true ) ) {
			// Lo anulamos nosotros y el servicio ya no lo da por anulado: vuelve a programado.
			$args['_tribe_events_status']        = 'scheduled';
			$args['_tribe_events_status_reason'] = '';
		}

		return $args;
	}

	private function categoria_id(): int {
		$nombre = $this->ajustes->get( 'categoria' );
		$term   = term_exists( $nombre, self::TAXONOMIA );
		if ( ! $term ) {
			$term = wp_insert_term( $nombre, self::TAXONOMIA );
		}
		if ( is_wp_error( $term ) ) {
			throw new \RuntimeException( 'No se pudo crear la categoría de eventos «' . $nombre . '».' );
		}
		return (int) ( is_array( $term ) ? $term['term_id'] : $term );
	}
}
