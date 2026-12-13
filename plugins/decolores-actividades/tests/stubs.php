<?php
/**
 * Funciones de WordPress mínimas para los tests: devuelven el texto sin traducir.
 *
 * @package DeColores\Actividades
 */

if ( ! function_exists( '__' ) ) {
	function __( $texto, $dominio = 'default' ) { // phpcs:ignore
		return $texto;
	}
}

if ( ! function_exists( '_x' ) ) {
	function _x( $texto, $contexto, $dominio = 'default' ) { // phpcs:ignore
		return $texto;
	}
}
