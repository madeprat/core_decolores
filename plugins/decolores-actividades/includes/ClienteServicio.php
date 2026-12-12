<?php
/**
 * Lectura del servicio nacional del MCC España.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class ClienteServicio {

	/**
	 * Meses hacia delante que se piden al servicio. Hoy el servicio devuelve 3 meses
	 * y no tiene en cuenta estos parámetros; cuando los admita, se cubrirá el curso entero.
	 */
	private const MESES = 15;

	public function __construct( private Ajustes $ajustes, private Parser $parser ) {}

	/**
	 * @return Cursillo[]
	 * @throws ServicioException Si no se puede leer o interpretar el servicio.
	 */
	public function cursillos(): array {
		$hoy = current_datetime();
		$url = add_query_arg(
			array(
				'desde' => $hoy->format( 'Y-m-d' ),
				'hasta' => $hoy->modify( '+' . self::MESES . ' months' )->format( 'Y-m-d' ),
			),
			$this->ajustes->get( 'servicio_url' )
		);

		$respuesta = wp_safe_remote_get(
			$url,
			array(
				'timeout'     => 20,
				'redirection' => 3,
				'user-agent'  => 'DeColores-Actividades/' . DECOLORES_ACTIVIDADES_VERSION . '; ' . home_url( '/' ),
				'headers'     => array( 'Accept' => 'application/json' ),
			)
		);

		if ( is_wp_error( $respuesta ) ) {
			throw new ServicioException( 'No se ha podido conectar con el servicio nacional: ' . $respuesta->get_error_message() );
		}
		$codigo = (int) wp_remote_retrieve_response_code( $respuesta );
		if ( 200 !== $codigo ) {
			throw new ServicioException( sprintf( 'El servicio nacional ha respondido con el código %d.', $codigo ) );
		}

		return $this->parser->parse( (string) wp_remote_retrieve_body( $respuesta ), $this->ajustes->get( 'diocesis_id' ) );
	}

	/**
	 * Avisos de registros descartados en la última lectura.
	 *
	 * @return string[]
	 */
	public function avisos(): array {
		return $this->parser->avisos;
	}
}
