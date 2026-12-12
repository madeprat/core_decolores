<?php
/**
 * Interpreta la respuesta JSON del servicio nacional.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress, para poder probarlo de forma aislada.
 */
final class Parser {

	/**
	 * Avisos de registros descartados en la última interpretación.
	 *
	 * @var string[]
	 */
	public array $avisos = array();

	/**
	 * Convierte el JSON del servicio en Cursillos de una diócesis.
	 *
	 * @param string $json        Cuerpo de la respuesta.
	 * @param string $diocesis_id Identificador de diócesis (p. ej. "46").
	 * @return Cursillo[]
	 * @throws ServicioException Si la respuesta no tiene el formato esperado.
	 */
	public function parse( string $json, string $diocesis_id ): array {
		$this->avisos = array();

		$datos = json_decode( $json, true );
		if ( ! is_array( $datos ) ) {
			throw new ServicioException( 'La respuesta del servicio no es un JSON válido.' );
		}
		if ( ! isset( $datos['cursillos'] ) || ! is_array( $datos['cursillos'] ) ) {
			throw new ServicioException( 'La respuesta del servicio no contiene la lista de cursillos.' );
		}

		$resultado = array();
		foreach ( $datos['cursillos'] as $i => $registro ) {
			if ( ! is_array( $registro ) ) {
				$this->avisos[] = sprintf( 'Registro nº %d del servicio ignorado: formato no válido.', $i + 1 );
				continue;
			}
			if ( (string) ( $registro['diocesis_id'] ?? '' ) !== $diocesis_id ) {
				continue;
			}

			$inicio = (string) ( $registro['fecha_inicio'] ?? '' );
			$final  = (string) ( $registro['fecha_final'] ?? '' );
			if ( ! self::es_fecha( $inicio ) || ! self::es_fecha( $final ) || $final < $inicio ) {
				$this->avisos[] = sprintf( 'Registro nº %d del servicio ignorado: fechas no válidas (%s – %s).', $i + 1, $inicio, $final );
				continue;
			}

			$numero = $registro['numero'] ?? null;
			$numero = ( null !== $numero && '' !== $numero && ctype_digit( (string) $numero ) ) ? (int) $numero : null;

			$cursillo = new Cursillo(
				$diocesis_id,
				$inicio,
				$final,
				$numero,
				trim( (string) ( $registro['tipo'] ?? '' ) ),
				self::es_verdadero( $registro['anulado'] ?? false ),
				trim( (string) ( $registro['email'] ?? '' ) ),
				Textos::nombre_propio( (string) ( $registro['diocesis'] ?? '' ) )
			);

			// Si el servicio repitiera un Cursillo, prevalece el último.
			$resultado[ $cursillo->clave() ] = $cursillo;
		}

		return array_values( $resultado );
	}

	private static function es_fecha( string $valor ): bool {
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $valor ) ) {
			return false;
		}
		[ $a, $m, $d ] = array_map( 'intval', explode( '-', $valor ) );
		return checkdate( $m, $d, $a );
	}

	private static function es_verdadero( mixed $valor ): bool {
		return true === $valor || 1 === $valor || '1' === $valor || 'true' === $valor;
	}
}
