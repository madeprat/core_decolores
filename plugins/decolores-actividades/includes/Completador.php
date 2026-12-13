<?php
/**
 * Completa los Cursillos: organizador de su diócesis, casa, imagen y extracto.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

/**
 * Solo rellena lo que está vacío. Lo que alguien ha puesto a mano nunca se cambia.
 */
final class Completador {

	/** Organizador único de la versión 0.1.1, que se sustituye por el de cada diócesis. */
	public const OPCION_ORGANIZADOR    = 'decolores_actividades_organizador_id';
	public const OPCION_ORGANIZADORES  = 'decolores_actividades_organizadores';
	private const NOMBRE_ANTIGUO       = 'Secretariado de Cursillos de Cristiandad';
	public const PREFIJO_IMAGENES   = 'decolores-cursillo';

	/** @var array<string,int|null> */
	private array $organizadores = array();

	/** @var int[]|null */
	private ?array $imagenes = null;

	public function __construct( private Ajustes $ajustes ) {}

	/**
	 * @return string[] Lo que se ha completado (para el registro).
	 */
	public function completar( int $evento_id ): array {
		$hecho = array();

		$clave       = (string) get_post_meta( $evento_id, AlmacenTec::META_CLAVE, true );
		$organizador = $this->organizador( (string) strtok( $clave, '-' ) );
		if ( $organizador ) {
			$actual  = (int) get_post_meta( $evento_id, '_EventOrganizerID', true );
			$antiguo = (int) get_option( self::OPCION_ORGANIZADOR, 0 );
			if ( ! $actual ) {
				add_post_meta( $evento_id, '_EventOrganizerID', $organizador );
				$hecho[] = 'organizador';
			} elseif ( $antiguo && $actual === $antiguo && $actual !== $organizador ) {
				// Sustituye el organizador genérico de la 0.1.1 por el de la diócesis.
				update_post_meta( $evento_id, '_EventOrganizerID', $organizador, $antiguo );
				$hecho[] = 'organizador';
			}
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
			$imagen = SelectorImagen::elegir( $clave, $this->imagenes() );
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
	 * Organizador de la diócesis del Cursillo: su Secretariado, con los datos de la ficha de la diócesis
	 * del servicio nacional (correo, teléfono, web y redes). Se crea uno por diócesis y se mantiene al día.
	 */
	public function organizador( string $diocesis_id ): ?int {
		if ( array_key_exists( $diocesis_id, $this->organizadores ) ) {
			return $this->organizadores[ $diocesis_id ];
		}
		$this->organizadores[ $diocesis_id ] = null;

		$plantilla = $this->ajustes->get( 'organizador_nombre' );
		if ( '' === $plantilla || '' === $diocesis_id ) {
			return null;
		}
		if ( self::NOMBRE_ANTIGUO === $plantilla ) {
			$plantilla = Ajustes::por_defecto()['organizador_nombre'];
		}

		$ficha = $this->ficha_diocesis( $diocesis_id );
		if ( ! $ficha ) {
			return null;
		}

		$nombre = Textos::rellenar( $plantilla, array( 'diocesis' => $ficha['nombre'] ) );
		$mapa   = (array) get_option( self::OPCION_ORGANIZADORES, array() );
		$id     = (int) ( $mapa[ $diocesis_id ] ?? 0 );

		if ( ! $id || 'tribe_organizer' !== get_post_type( $id ) || 'trash' === get_post_status( $id ) ) {
			$id = (int) wp_insert_post(
				array(
					'post_type'   => 'tribe_organizer',
					'post_status' => 'publish',
					'post_title'  => $nombre,
				)
			);
			$mapa[ $diocesis_id ] = $id;
			update_option( self::OPCION_ORGANIZADORES, $mapa, false );
		} elseif ( get_the_title( $id ) !== $nombre ) {
			wp_update_post(
				array(
					'ID'         => $id,
					'post_title' => $nombre,
				)
			);
		}

		if ( $id ) {
			update_post_meta( $id, '_OrganizerPhone', $ficha['telefono'] );
			update_post_meta( $id, '_OrganizerEmail', $ficha['email'] );
			update_post_meta( $id, '_OrganizerWebsite', $ficha['web'] );
			update_post_meta( $id, '_decolores_diocesis_id', $diocesis_id );
			update_post_meta( $id, '_decolores_facebook', $ficha['facebook'] );
			update_post_meta( $id, '_decolores_instagram', $ficha['instagram'] );
			update_post_meta( $id, '_decolores_intendencia', $ficha['intendencia'] );
		}

		$this->organizadores[ $diocesis_id ] = $id ?: null;
		return $this->organizadores[ $diocesis_id ];
	}

	/**
	 * Ficha de la diócesis del servicio nacional, guardada una semana. Si falla, se reintenta en una hora.
	 *
	 * @param bool $solo_cache Si es true, no se consulta el servicio: para pintar páginas sin esperas.
	 * @return array<string,string>|null
	 */
	public function ficha_diocesis( string $diocesis_id, bool $solo_cache = false ): ?array {
		$cache = 'decolores_diocesis_' . $diocesis_id;
		$ficha = get_transient( $cache );
		if ( is_array( $ficha ) ) {
			return $ficha ?: null;
		}
		if ( $solo_cache ) {
			return null;
		}

		$base = preg_replace( '/\?.*$/', '', $this->ajustes->get( 'servicio_url' ) );
		$url  = add_query_arg( 'd', rawurlencode( $diocesis_id ), preg_replace( '/get-cursillos\.php$/', 'get-diocesis.php', $base ) );

		try {
			$respuesta = wp_safe_remote_get( $url, array( 'timeout' => 8, 'redirection' => 3 ) );
			if ( is_wp_error( $respuesta ) || 200 !== (int) wp_remote_retrieve_response_code( $respuesta ) ) {
				throw new ServicioException( 'sin respuesta' );
			}
			$ficha = ( new Parser() )->parse_diocesis( (string) wp_remote_retrieve_body( $respuesta ) );
			set_transient( $cache, $ficha, WEEK_IN_SECONDS );
			return $ficha;
		} catch ( ServicioException $e ) {
			// Si falla, no se vuelve a intentar en medio día: cada intento puede tardar segundos.
			set_transient( $cache, array(), 12 * HOUR_IN_SECONDS );
			return null;
		}
	}

	/**
	 * Descarga las fichas de diócesis que aún no están guardadas, como mucho $maximo por vez y sin pasar
	 * del momento $limite (marca de tiempo; 0, sin límite), para que la página de otras diócesis tenga el
	 * contacto de cada Secretariado. Lo que no da tiempo se descarga en la siguiente sincronización.
	 *
	 * @param string[] $ids Identificadores de diócesis.
	 * @return int Fichas descargadas.
	 */
	public function precargar_fichas( array $ids, int $maximo = 10, float $limite = 0 ): int {
		$descargadas = 0;
		foreach ( array_unique( $ids ) as $id ) {
			if ( $descargadas >= $maximo || ( $limite && microtime( true ) >= $limite ) ) {
				break;
			}
			if ( false === get_transient( 'decolores_diocesis_' . $id ) ) {
				$this->ficha_diocesis( (string) $id );
				++$descargadas;
			}
		}
		return $descargadas;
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
