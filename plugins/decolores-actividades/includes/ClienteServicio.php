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

	/**
	 * Cuerpo de la última respuesta leída, para guardarlo como lista nacional.
	 */
	public string $ultimo_json = '';

	public function __construct( private Ajustes $ajustes, private Parser $parser ) {}

	/**
	 * Cursillos de la diócesis configurada.
	 *
	 * @return Cursillo[]
	 * @throws ServicioException Si no se puede leer o interpretar el servicio.
	 */
	public function cursillos(): array {
		return $this->parser->parse( $this->json(), $this->ajustes->get( 'diocesis_id' ) );
	}

	/**
	 * Respuesta del servicio, con los Cursillos de todas las diócesis.
	 *
	 * @param int $espera Segundos de espera máximos.
	 * @throws ServicioException Si no se puede leer el servicio.
	 */
	public function json( int $espera = 20 ): string {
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
				'timeout'     => $espera,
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

		$this->ultimo_json = (string) wp_remote_retrieve_body( $respuesta );
		return $this->ultimo_json;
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
