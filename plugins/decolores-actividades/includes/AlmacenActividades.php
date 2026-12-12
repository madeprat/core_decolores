<?php
/**
 * Guarda en The Events Calendar las actividades cargadas desde Excel.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class AlmacenActividades {

	public const ORIGEN = 'excel';

	/** Descripción tal como vino del Excel, para devolverla igual al descargar la programación. */
	public const META_DESCRIPCION = '_decolores_descripcion_excel';

	/** @var array<string,int> */
	private array $cache_posts = array();

	/** @var string[] Lugares y organizadores creados en esta carga, para avisar. */
	public array $creados = array();

	public function __construct( private Ajustes $ajustes ) {}

	/**
	 * Actividades cargadas antes desde Excel, por clave. Las de la papelera se marcan para recuperarlas
	 * si vuelven al archivo; si hay una publicada y otra en la papelera con la misma clave, manda la publicada.
	 *
	 * @return array<string,array{id:int,huella:string,inicio:string,titulo:string,papelera:bool}>
	 */
	public function existentes(): array {
		$ids = get_posts(
			array(
				'post_type'        => AlmacenTec::POST_TYPE,
				'post_status'      => array( 'publish', 'draft', 'pending', 'future', 'private', 'trash' ),
				'fields'           => 'ids',
				'posts_per_page'   => -1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'meta_key'         => AlmacenTec::META_ORIGEN, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => self::ORIGEN, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		$existentes = array();
		foreach ( $ids as $id ) {
			$id       = (int) $id;
			$clave    = (string) get_post_meta( $id, AlmacenTec::META_CLAVE, true );
			$papelera = 'trash' === get_post_status( $id );
			if ( $papelera && isset( $existentes[ $clave ] ) ) {
				continue;
			}
			$existentes[ $clave ] = array(
				'papelera' => $papelera,
				'id'     => $id,
				'huella' => (string) get_post_meta( $id, AlmacenTec::META_HUELLA, true ),
				'inicio' => substr( (string) get_post_meta( $id, '_EventStartDate', true ), 0, 10 ),
				'titulo' => get_the_title( $id ),
			);
		}
		return $existentes;
	}

	public function crear( Actividad $a ): int {
		$args = array_merge(
			$this->datos( $a ),
			array(
				'status' => 'publish',
				'slug'   => sanitize_title( $a->titulo . '-' . $a->fecha_inicio ),
			)
		);
		$evento = tribe_events()->set_args( $args )->create();
		if ( ! $evento instanceof \WP_Post ) {
			throw new \RuntimeException( sprintf( 'No se pudo crear «%s» (fila %d).', $a->titulo, $a->fila ) );
		}
		$this->completar( (int) $evento->ID, $a );
		update_post_meta( $evento->ID, AlmacenTec::META_ORIGEN, self::ORIGEN );
		update_post_meta( $evento->ID, AlmacenTec::META_CLAVE, $a->clave() );
		return (int) $evento->ID;
	}

	public function actualizar( int $id, Actividad $a ): void {
		if ( 'trash' === get_post_status( $id ) ) {
			wp_untrash_post( $id );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
		}
		$args     = $this->datos( $a );
		$guardado = tribe_events()->in( array( $id ) )->set_args( $args )->save();
		if ( empty( $guardado ) ) {
			wp_update_post( array( 'ID' => $id, 'post_title' => $a->titulo ) );
			foreach ( $args as $clave => $valor ) {
				if ( str_starts_with( $clave, '_' ) ) {
					update_post_meta( $id, $clave, $valor );
				}
			}
		}
		$this->completar( $id, $a );
	}

	public function retirar( int $id ): void {
		wp_trash_post( $id );
	}

	/**
	 * @return array<string,mixed>
	 */
	private function datos( Actividad $a ): array {
		return array(
			'title'                 => $a->titulo,
			'start_date'            => $a->fecha_inicio . ' ' . ( $a->todo_dia() ? '00:00:00' : $a->hora_inicio . ':00' ),
			'end_date'              => $a->fecha_fin . ' ' . ( $a->todo_dia() ? '23:59:59' : $a->hora_fin . ':00' ),
			'all_day'               => $a->todo_dia(),
			'timezone'              => wp_timezone_string(),
			AlmacenTec::META_HUELLA => $a->huella(),
		);
	}

	/**
	 * Lo que no pasa por el ORM. Las celdas vacías de lugar, resumen, descripción y enlace no borran
	 * lo que se haya escrito en la web.
	 */
	private function completar( int $id, Actividad $a ): void {
		$post = array( 'ID' => $id );
		if ( '' !== $a->resumen ) {
			$post['post_excerpt'] = $a->resumen;
		}
		if ( '' !== $a->descripcion ) {
			$post['post_content'] = wp_kses_post( wpautop( $a->descripcion ) );
		}
		if ( count( $post ) > 1 ) {
			wp_update_post( $post );
		}

		wp_set_object_terms( $id, '' !== $a->tipo ? array( $a->tipo ) : array(), AlmacenTec::TAXONOMIA );

		if ( '' !== $a->lugar ) {
			update_post_meta( $id, '_EventVenueID', $this->buscar_o_crear( 'tribe_venue', $a->lugar ) );
		}

		$organizador = '' !== $a->organiza ? $this->buscar_o_crear( 'tribe_organizer', $a->organiza ) : $this->organizador_propio();
		if ( $organizador ) {
			update_post_meta( $id, '_EventOrganizerID', $organizador );
		}

		if ( '' !== $a->enlace ) {
			update_post_meta( $id, '_EventURL', esc_url_raw( $a->enlace ) );
		}

		update_post_meta( $id, self::META_DESCRIPCION, $a->descripcion );
	}

	/**
	 * Actividades cargadas desde Excel desde una fecha, tal como están ahora en la web, para descargarlas
	 * y corregirlas. Si nadie las ha tocado, al volver a subirlas salen «sin cambios».
	 *
	 * @return Actividad[]
	 */
	public function para_exportar( string $desde ): array {
		$ids = get_posts(
			array(
				'post_type'        => AlmacenTec::POST_TYPE,
				'post_status'      => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'fields'           => 'ids',
				'posts_per_page'   => -1,
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => AlmacenTec::META_ORIGEN,
						'value' => self::ORIGEN,
					),
					'inicio' => array(
						'key'     => '_EventStartDate',
						'value'   => $desde . ' 00:00:00',
						'compare' => '>=',
						'type'    => 'DATETIME',
					),
				),
				'orderby'          => 'inicio',
				'order'            => 'ASC',
			)
		);

		$propio      = $this->organizador_propio();
		$actividades = array();
		foreach ( $ids as $id ) {
			$id       = (int) $id;
			$m        = fn( string $k ): string => (string) get_post_meta( $id, $k, true );
			$todo_dia = in_array( $m( '_EventAllDay' ), array( 'yes', '1', 'true' ), true );
			$lugar    = (int) $m( '_EventVenueID' );
			$org      = (int) $m( '_EventOrganizerID' );
			$tipos    = wp_get_post_terms( $id, AlmacenTec::TAXONOMIA, array( 'fields' => 'names' ) );

			$actividades[] = new Actividad(
				(string) get_post_field( 'post_title', $id, 'raw' ),
				substr( $m( '_EventStartDate' ), 0, 10 ),
				$todo_dia ? '' : substr( $m( '_EventStartDate' ), 11, 5 ),
				substr( $m( '_EventEndDate' ), 0, 10 ),
				$todo_dia ? '' : substr( $m( '_EventEndDate' ), 11, 5 ),
				is_array( $tipos ) && $tipos ? (string) $tipos[0] : '',
				$lugar ? (string) get_post_field( 'post_title', $lugar, 'raw' ) : '',
				$org && $org !== $propio ? (string) get_post_field( 'post_title', $org, 'raw' ) : '',
				(string) get_post_field( 'post_excerpt', $id, 'raw' ),
				$m( self::META_DESCRIPCION ),
				$m( '_EventURL' )
			);
		}
		return $actividades;
	}

	/**
	 * Lugar u organizador por su nombre (sin distinguir mayúsculas ni acentos); si no existe, se crea solo con el nombre.
	 */
	private function buscar_o_crear( string $tipo, string $nombre ): int {
		$clave = $tipo . '|' . Actividad::normalizar( $nombre );
		if ( isset( $this->cache_posts[ $clave ] ) ) {
			return $this->cache_posts[ $clave ];
		}
		foreach ( get_posts( array( 'post_type' => $tipo, 'post_status' => 'publish', 'posts_per_page' => -1, 'suppress_filters' => true ) ) as $p ) {
			$this->cache_posts[ $tipo . '|' . Actividad::normalizar( $p->post_title ) ] ??= (int) $p->ID;
		}
		if ( ! isset( $this->cache_posts[ $clave ] ) ) {
			$this->cache_posts[ $clave ] = (int) wp_insert_post(
				array(
					'post_type'   => $tipo,
					'post_status' => 'publish',
					'post_title'  => $nombre,
				)
			);
			$this->creados[] = ( 'tribe_venue' === $tipo ? 'lugar' : 'organizador' ) . ' «' . $nombre . '»';
		}
		return $this->cache_posts[ $clave ];
	}

	/**
	 * Organizador del Secretariado de la propia diócesis, si ya lo creó la sincronización.
	 */
	private function organizador_propio(): int {
		$mapa = (array) get_option( 'decolores_actividades_organizadores', array() );
		$id   = (int) ( $mapa[ $this->ajustes->get( 'diocesis_id' ) ] ?? 0 );
		return $id && 'publish' === get_post_status( $id ) ? $id : 0;
	}
}
