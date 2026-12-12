<?php
/**
 * Qué cambia en la web al cargar una programación.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress para poder probarlo.
 */
final class PlanCarga {

	/**
	 * El archivo manda sobre las actividades que se cargaron antes desde Excel:
	 * - las nuevas se crean y las que cambian se actualizan;
	 * - las futuras que ya no están en el archivo van a la papelera, salvo que el archivo tenga errores
	 *   (una fila mal escrita no debe retirar su actividad); las pasadas se conservan como historia.
	 *
	 * @param Actividad[]                                                    $nuevas      Actividades válidas del archivo.
	 * @param array<string,array{id:int,huella:string,inicio:string,titulo:string,papelera?:bool}> $existentes  Por clave; las de la papelera se recuperan si vuelven al archivo.
	 * @return array{crear: Actividad[], actualizar: array<int,Actividad>, sin_cambios: int, retirar: array<int,string>}
	 */
	public static function calcular( array $nuevas, array $existentes, string $hoy, bool $hay_errores ): array {
		$plan = array( 'crear' => array(), 'actualizar' => array(), 'sin_cambios' => 0, 'retirar' => array() );

		$en_archivo = array();
		foreach ( $nuevas as $actividad ) {
			$clave                = $actividad->clave();
			$en_archivo[ $clave ] = true;
			if ( ! isset( $existentes[ $clave ] ) ) {
				$plan['crear'][] = $actividad;
			} elseif ( ! empty( $existentes[ $clave ]['papelera'] ) || $existentes[ $clave ]['huella'] !== $actividad->huella() ) {
				$plan['actualizar'][ $existentes[ $clave ]['id'] ] = $actividad;
			} else {
				++$plan['sin_cambios'];
			}
		}

		if ( ! $hay_errores && $nuevas ) {
			foreach ( $existentes as $clave => $e ) {
				if ( ! isset( $en_archivo[ $clave ] ) && empty( $e['papelera'] ) && $e['inicio'] >= $hoy ) {
					$plan['retirar'][ $e['id'] ] = $e['titulo'] . ' (' . $e['inicio'] . ')';
				}
			}
		}

		return $plan;
	}
}
