<?php
/**
 * Lógica de sincronización: crea o actualiza eventos sin duplicar ni borrar.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress.
 */
final class Sincronizador {

	public function __construct( private AlmacenEventos $almacen ) {}

	/**
	 * @param Cursillo[] $cursillos Cursillos del servicio.
	 * @param string     $hoy       Fecha de hoy (Y-m-d).
	 * @return array{creados:int,actualizados:int,sin_cambios:int,anulados:int,descartados:int,desaparecidos:string[]}
	 */
	public function sincronizar( array $cursillos, string $hoy ): array {
		$resultado = array(
			'creados'       => 0,
			'actualizados'  => 0,
			'sin_cambios'   => 0,
			'anulados'      => 0,
			'descartados'   => 0,
			'desaparecidos' => array(),
		);

		$claves        = array();
		$ultimo_inicio = $hoy;

		foreach ( $cursillos as $cursillo ) {
			$claves[ $cursillo->clave() ] = true;
			if ( $cursillo->fecha_inicio > $ultimo_inicio ) {
				$ultimo_inicio = $cursillo->fecha_inicio;
			}
			if ( $cursillo->anulado ) {
				++$resultado['anulados'];
			}

			$id = $this->almacen->buscar( $cursillo->clave() );
			if ( null === $id ) {
				$this->almacen->crear( $cursillo );
				++$resultado['creados'];
			} elseif ( $this->almacen->descartado( $id ) ) {
				++$resultado['descartados'];
			} elseif ( $this->almacen->huella( $id ) !== $cursillo->huella() ) {
				$this->almacen->actualizar( $id, $cursillo );
				++$resultado['actualizados'];
			} else {
				++$resultado['sin_cambios'];
			}
		}

		// Cursillos futuros que ya teníamos, que caen dentro del periodo que cubre la respuesta y ya no vienen.
		// No se borran: se informan para revisarlos.
		foreach ( $this->almacen->sincronizados_entre( $hoy, $ultimo_inicio ) as $clave => $id ) {
			if ( ! isset( $claves[ $clave ] ) ) {
				$resultado['desaparecidos'][] = $clave;
			}
		}

		return $resultado;
	}
}
