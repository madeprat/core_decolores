<?php
/**
 * Completa los Cursillos con lo que el servicio nacional no trae: organizador, casa e imagen.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

/**
 * Solo rellena lo que está vacío. Lo que alguien ha puesto a mano nunca se cambia.
 */
final class Completador {

	public const OPCION_ORGANIZADOR = 'decolores_actividades_organizador_id';
	public const PREFIJO_IMAGENES   = 'decolores-cursillo';

	private ?int $organizador = null;

	/** @var int[]|null */
	private ?array $imagenes = null;

	public function __construct( private Ajustes $ajustes ) {}

	/**
	 * @return string[] Lo que se ha completado (para el registro).
	 */
	public function completar( int $evento_id ): array {
		$hecho = array();

		$organizador = $this->organizador();
		if ( $organizador && ! get_post_meta( $evento_id, '_EventOrganizerID', true ) ) {
			add_post_meta( $evento_id, '_EventOrganizerID', $organizador );
			$hecho[] = 'organizador';
		}

		$recinto = (int) $this->ajustes->get( 'recinto_id' );
		if ( $recinto && 'tribe_venue' === get_post_type( $recinto ) && ! get_post_meta( $evento_id, '_EventVenueID', true ) ) {
			update_post_meta( $evento_id, '_EventVenueID', $recinto );
			$hecho[] = 'casa';
		}

		if ( $this->extracto( $evento_id ) ) {
			$hecho[] = 'extracto';
		}

		if ( ! has_post_thumbnail( $evento_id ) ) {
			$imagen = SelectorImagen::elegir( (string) get_post_meta( $evento_id, AlmacenTec::META_CLAVE, true ), $this->imagenes() );
			if ( $imagen ) {
				set_post_thumbnail( $evento_id, $imagen );
				$hecho[] = 'imagen';
			}
		}

		return $hecho;
	}

	/**
	 * Extracto generado con la plantilla de los ajustes. Se mantiene al día mientras nadie lo edite;
	 * si alguien lo cambia a mano, ya no se toca.
	 */
	private function extracto( int $evento_id ): bool {
		$plantilla = $this->ajustes->get( 'extracto' );
		if ( '' === $plantilla ) {
			return false;
		}
		$inicio = substr( (string) get_post_meta( $evento_id, '_EventStartDate', true ), 0, 10 );
		$fin    = substr( (string) get_post_meta( $evento_id, '_EventEndDate', true ), 0, 10 );
		$nuevo  = Textos::rellenar(
			$plantilla,
			array(
				'tipo'     => mb_strtolower( (string) get_post_meta( $evento_id, AlmacenTec::META_TIPO, true ), 'UTF-8' ),
				'diocesis' => (string) get_post_meta( $evento_id, AlmacenTec::META_DIOCESIS, true ),
				'numero'   => (string) get_post_meta( $evento_id, AlmacenTec::META_NUMERO, true ),
				'fechas'   => $inicio && $fin ? Fechas::intervalo( $inicio, $fin ) : '',
			)
		);

		$actual = (string) get_post_field( 'post_excerpt', $evento_id );
		$previo = (string) get_post_meta( $evento_id, '_decolores_extracto_auto', true );
		if ( $actual === $nuevo || ( '' !== $actual && $actual !== $previo ) ) {
			return false;
		}

		wp_update_post(
			array(
				'ID'           => $evento_id,
				'post_excerpt' => $nuevo,
			)
		);
		update_post_meta( $evento_id, '_decolores_extracto_auto', $nuevo );
		return true;
	}

	/**
	 * Organizador de The Events Calendar con los datos de contacto de los ajustes. Se crea una vez
	 * y se mantiene al día con los ajustes.
	 */
	public function organizador(): ?int {
		if ( null !== $this->organizador ) {
			return $this->organizador ?: null;
		}

		$nombre = $this->ajustes->get( 'organizador_nombre' );
		if ( '' === $nombre ) {
			$this->organizador = 0;
			return null;
		}

		$id = (int) get_option( self::OPCION_ORGANIZADOR, 0 );
		if ( ! $id || 'tribe_organizer' !== get_post_type( $id ) || 'trash' === get_post_status( $id ) ) {
			$id = (int) wp_insert_post(
				array(
					'post_type'   => 'tribe_organizer',
					'post_status' => 'publish',
					'post_title'  => $nombre,
				)
			);
			update_option( self::OPCION_ORGANIZADOR, $id, false );
		} elseif ( get_the_title( $id ) !== $nombre ) {
			wp_update_post(
				array(
					'ID'         => $id,
					'post_title' => $nombre,
				)
			);
		}

		if ( $id ) {
			update_post_meta( $id, '_OrganizerPhone', $this->ajustes->get( 'contacto_telefono' ) );
			update_post_meta( $id, '_OrganizerEmail', $this->ajustes->get( 'contacto_email' ) );
			update_post_meta( $id, '_OrganizerWebsite', home_url( '/' ) );
		}

		$this->organizador = $id;
		return $id ?: null;
	}

	/**
	 * Imágenes elegidas en los ajustes o, si no hay ninguna, las de la biblioteca de medios
	 * cuyo nombre empieza por «decolores-cursillo».
	 *
	 * @return int[]
	 */
	public function imagenes(): array {
		if ( null !== $this->imagenes ) {
			return $this->imagenes;
		}

		$elegidas = array_filter( array_map( 'intval', explode( ',', $this->ajustes->get( 'imagenes' ) ) ) );
		$elegidas = array_values( array_filter( $elegidas, 'wp_attachment_is_image' ) );

		if ( ! $elegidas ) {
			global $wpdb;
			$like     = $wpdb->esc_like( self::PREFIJO_IMAGENES ) . '%';
			$elegidas = array_map(
				'intval',
				$wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$wpdb->prepare(
						"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type LIKE 'image/%%' AND post_name LIKE %s ORDER BY post_name ASC",
						$like
					)
				)
			);
		}

		$this->imagenes = $elegidas;
		return $elegidas;
	}
}
