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

	/**
	 * Tipo de Cursillo del servicio nacional, en el idioma de la página («Mixto» → «Mixed»).
	 * Un tipo que no se conoce se deja como viene.
	 */
	public static function tipo_cursillo( string $tipo ): string {
		$clave = mb_strtolower( trim( $tipo ), 'UTF-8' );
		switch ( $clave ) {
			case 'mixto':
				return __( 'Mixto', 'decolores' );
			case 'hombres':
				return __( 'Hombres', 'decolores' );
			case 'mujeres':
				return __( 'Mujeres', 'decolores' );
			case 'jóvenes':
			case 'jovenes':
				return __( 'Jóvenes', 'decolores' );
			case 'matrimonios':
				return __( 'Matrimonios', 'decolores' );
		}
		return $tipo;
	}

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

	/**
	 * Rellena una plantilla de varias líneas. Las líneas cuyos marcadores quedan todos vacíos
	 * (por ejemplo «Lugar: {lugar}» sin lugar) se quitan, y no se dejan más de una línea en blanco seguida.
	 *
	 * @param array<string,string> $valores
	 */
	public static function rellenar_lineas( string $plantilla, array $valores ): string {
		$salida = array();
		foreach ( preg_split( '/\R/', $plantilla ) as $linea ) {
			if ( preg_match_all( '/\{([a-z_]+)\}/', $linea, $m ) && $m[1] ) {
				$llenos = array_filter( $m[1], fn( $k ) => '' !== trim( (string) ( $valores[ $k ] ?? '' ) ) );
				if ( ! $llenos ) {
					continue;
				}
			}
			$linea = strtr( $linea, array_combine( array_map( fn( $k ) => '{' . $k . '}', array_keys( $valores ) ), array_values( $valores ) ) );
			$linea = trim( (string) preg_replace( array( '/\{[a-z_]+\}/', '/ {2,}/' ), array( '', ' ' ), $linea ) );
			if ( '' === $linea && ( ! $salida || '' === end( $salida ) ) ) {
				continue;
			}
			$salida[] = $linea;
		}
		return trim( implode( "\n", $salida ) );
	}
}
