<?php
/**
 * Registro de sincronizaciones, visible en la pantalla de ajustes.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Registro {

	public const OPCION  = 'decolores_actividades_registro';
	private const MAXIMO = 30;

	public function anotar( string $tipo, string $mensaje ): void {
		$entradas = $this->entradas();
		array_unshift(
			$entradas,
			array(
				'fecha'   => time(),
				'tipo'    => $tipo,
				'mensaje' => $mensaje,
			)
		);
		update_option( self::OPCION, array_slice( $entradas, 0, self::MAXIMO ), false );
	}

	/**
	 * @return array<int,array{fecha:int,tipo:string,mensaje:string}>
	 */
	public function entradas(): array {
		$entradas = get_option( self::OPCION, array() );
		return is_array( $entradas ) ? $entradas : array();
	}

	public static function etiqueta( string $tipo ): string {
		return match ( $tipo ) {
			'ok'    => __( 'Correcta', 'decolores' ),
			'aviso' => __( 'Correcta, con avisos', 'decolores' ),
			default => __( 'Error', 'decolores' ),
		};
	}
}
