<?php
/**
 * Textos de fechas en español.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress para poder probarlo.
 */
final class Fechas {

	private const MESES = array( 1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );

	private const DIAS = array( 'domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado' );

	/**
	 * «jueves, 18 de febrero de 2027».
	 *
	 * @param string $fecha Fecha Y-m-d.
	 */
	public static function larga( string $fecha ): string {
		[ $a, $m, $d ] = array_map( 'intval', explode( '-', substr( $fecha, 0, 10 ) ) );
		$dia_semana    = (int) gmdate( 'w', gmmktime( 12, 0, 0, $m, $d, $a ) );
		return sprintf( '%s, %d de %s de %d', self::DIAS[ $dia_semana ], $d, self::MESES[ $m ], $a );
	}

	/**
	 * «Del 18 al 21 de febrero de 2027», «Del 29 de octubre al 1 de noviembre de 2027»,
	 * «Del 30 de diciembre de 2026 al 2 de enero de 2027».
	 *
	 * @param string $inicio Fecha Y-m-d.
	 * @param string $fin    Fecha Y-m-d.
	 */
	public static function intervalo( string $inicio, string $fin ): string {
		[ $a1, $m1, $d1 ] = array_map( 'intval', explode( '-', substr( $inicio, 0, 10 ) ) );
		[ $a2, $m2, $d2 ] = array_map( 'intval', explode( '-', substr( $fin, 0, 10 ) ) );

		if ( $inicio === $fin ) {
			return sprintf( '%d de %s de %d', $d1, self::MESES[ $m1 ], $a1 );
		}
		if ( $a1 !== $a2 ) {
			return sprintf( 'Del %d de %s de %d al %d de %s de %d', $d1, self::MESES[ $m1 ], $a1, $d2, self::MESES[ $m2 ], $a2 );
		}
		if ( $m1 !== $m2 ) {
			return sprintf( 'Del %d de %s al %d de %s de %d', $d1, self::MESES[ $m1 ], $d2, self::MESES[ $m2 ], $a2 );
		}
		return sprintf( 'Del %d al %d de %s de %d', $d1, $d2, self::MESES[ $m2 ], $a2 );
	}
}
