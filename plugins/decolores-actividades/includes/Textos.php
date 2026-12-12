<?php
/**
 * Utilidades de texto en español.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress, para poder probarlo.
 */
final class Textos {

	private const MINUSCULAS = array( 'de', 'del', 'la', 'las', 'el', 'los', 'y', 'e', 'i' );

	/**
	 * «SANTIAGO DE COMPOSTELA» → «Santiago de Compostela»; «ORIHUELA-ALICANTE» → «Orihuela-Alicante».
	 */
	public static function nombre_propio( string $texto ): string {
		$texto    = mb_strtolower( trim( preg_replace( '/\s+/u', ' ', $texto ) ), 'UTF-8' );
		$palabras = explode( ' ', $texto );
		foreach ( $palabras as $i => $palabra ) {
			if ( $i > 0 && in_array( $palabra, self::MINUSCULAS, true ) ) {
				continue;
			}
			$palabras[ $i ] = implode( '-', array_map( fn( $p ) => mb_convert_case( $p, MB_CASE_TITLE, 'UTF-8' ), explode( '-', $palabra ) ) );
		}
		return implode( ' ', $palabras );
	}

	/**
	 * Sustituye {marcadores} en una plantilla y limpia los huecos que queden vacíos.
	 *
	 * @param array<string,string> $valores Valores por marcador, sin llaves.
	 */
	public static function rellenar( string $plantilla, array $valores ): string {
		$texto = strtr( $plantilla, array_combine( array_map( fn( $k ) => '{' . $k . '}', array_keys( $valores ) ), array_values( $valores ) ) );
		$texto = preg_replace( '/\{[a-z_]+\}/', '', $texto );
		return trim( preg_replace( array( '/ {2,}/', '/ ([.,])/', '/\.{2,}/' ), array( ' ', '$1', '.' ), $texto ) );
	}
}
