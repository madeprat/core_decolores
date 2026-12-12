<?php
/**
 * Lista de Cursillos de toda España guardada en caché.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

/**
 * Se renueva en cada sincronización. Si caduca, se lee del servicio al pintar la página
 * (como mucho un intento cada 15 minutos) y, si el servicio falla, se usa la última copia buena.
 */
final class Nacional {

	public const CACHE  = 'decolores_actividades_nacional';
	public const COPIA  = 'decolores_actividades_nacional_copia';
	private const ESPERA = 'decolores_actividades_nacional_espera';

	public function __construct( private Ajustes $ajustes ) {}

	/**
	 * Guarda una respuesta del servicio ya comprobada.
	 */
	public static function guardar( string $json ): void {
		set_transient( self::CACHE, $json, 12 * HOUR_IN_SECONDS );
		update_option( self::COPIA, array( 'json' => $json, 'fecha' => time() ), false );
	}

	/**
	 * @return array{cursillos: Cursillo[], fecha: int}
	 */
	public function leer(): array {
		$json = get_transient( self::CACHE );

		if ( ! is_string( $json ) && ! get_transient( self::ESPERA ) ) {
			set_transient( self::ESPERA, 1, 15 * MINUTE_IN_SECONDS );
			try {
				$cliente = new ClienteServicio( $this->ajustes, new Parser() );
				$nuevo   = $cliente->json( 8 );
				( new Parser() )->parse( $nuevo, '' );
				self::guardar( $nuevo );
				$json = $nuevo;
			} catch ( ServicioException $e ) {
				$json = null;
			}
		}

		$copia = get_option( self::COPIA );
		$copia = is_array( $copia ) ? $copia : array();
		if ( ! is_string( $json ) ) {
			$json = (string) ( $copia['json'] ?? '' );
		}

		try {
			$cursillos = '' === $json ? array() : ( new Parser() )->parse( $json, '' );
		} catch ( ServicioException $e ) {
			$cursillos = array();
		}

		return array(
			'cursillos' => $cursillos,
			'fecha'     => (int) ( $copia['fecha'] ?? 0 ),
		);
	}

	public static function borrar(): void {
		delete_transient( self::CACHE );
		delete_transient( self::ESPERA );
		delete_option( self::COPIA );
	}
}
