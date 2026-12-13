<?php
/**
 * Textos de fechas, traducibles (castellano, valenciano e inglés).
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin más dependencia de WordPress que __() y _x(), que los tests sustituyen.
 */
final class Fechas {

	/**
	 * Nombre del mes en minúscula («febrero»).
	 */
	public static function mes( int $m ): string {
		$meses = array(
			1  => __( 'enero', 'decolores' ),
			2  => __( 'febrero', 'decolores' ),
			3  => __( 'marzo', 'decolores' ),
			4  => __( 'abril', 'decolores' ),
			5  => __( 'mayo', 'decolores' ),
			6  => __( 'junio', 'decolores' ),
			7  => __( 'julio', 'decolores' ),
			8  => __( 'agosto', 'decolores' ),
			9  => __( 'septiembre', 'decolores' ),
			10 => __( 'octubre', 'decolores' ),
			11 => __( 'noviembre', 'decolores' ),
			12 => __( 'diciembre', 'decolores' ),
		);
		return $meses[ $m ] ?? '';
	}

	/**
	 * Mes con su preposición, tal como va detrás del día («de febrero»; en valenciano, «d'abril»).
	 */
	public static function de_mes( int $m ): string {
		$meses = array(
			1  => _x( 'de enero', 'detrás del día', 'decolores' ),
			2  => _x( 'de febrero', 'detrás del día', 'decolores' ),
			3  => _x( 'de marzo', 'detrás del día', 'decolores' ),
			4  => _x( 'de abril', 'detrás del día', 'decolores' ),
			5  => _x( 'de mayo', 'detrás del día', 'decolores' ),
			6  => _x( 'de junio', 'detrás del día', 'decolores' ),
			7  => _x( 'de julio', 'detrás del día', 'decolores' ),
			8  => _x( 'de agosto', 'detrás del día', 'decolores' ),
			9  => _x( 'de septiembre', 'detrás del día', 'decolores' ),
			10 => _x( 'de octubre', 'detrás del día', 'decolores' ),
			11 => _x( 'de noviembre', 'detrás del día', 'decolores' ),
			12 => _x( 'de diciembre', 'detrás del día', 'decolores' ),
		);
		return $meses[ $m ] ?? '';
	}

	/**
	 * Abreviatura del mes («feb»).
	 */
	public static function mes_corto( int $m ): string {
		$meses = array(
			1  => _x( 'ene', 'mes abreviado', 'decolores' ),
			2  => _x( 'feb', 'mes abreviado', 'decolores' ),
			3  => _x( 'mar', 'mes abreviado', 'decolores' ),
			4  => _x( 'abr', 'mes abreviado', 'decolores' ),
			5  => _x( 'may', 'mes abreviado', 'decolores' ),
			6  => _x( 'jun', 'mes abreviado', 'decolores' ),
			7  => _x( 'jul', 'mes abreviado', 'decolores' ),
			8  => _x( 'ago', 'mes abreviado', 'decolores' ),
			9  => _x( 'sep', 'mes abreviado', 'decolores' ),
			10 => _x( 'oct', 'mes abreviado', 'decolores' ),
			11 => _x( 'nov', 'mes abreviado', 'decolores' ),
			12 => _x( 'dic', 'mes abreviado', 'decolores' ),
		);
		return $meses[ $m ] ?? '';
	}

	private static function dia_semana( int $w ): string {
		$dias = array(
			__( 'domingo', 'decolores' ),
			__( 'lunes', 'decolores' ),
			__( 'martes', 'decolores' ),
			__( 'miércoles', 'decolores' ),
			__( 'jueves', 'decolores' ),
			__( 'viernes', 'decolores' ),
			__( 'sábado', 'decolores' ),
		);
		return $dias[ $w ] ?? '';
	}

	/**
	 * «jueves, 18 de febrero de 2027».
	 *
	 * @param string $fecha Fecha Y-m-d.
	 */
	public static function larga( string $fecha ): string {
		[ $a, $m, $d ] = array_map( 'intval', explode( '-', substr( $fecha, 0, 10 ) ) );
		$dia_semana    = (int) gmdate( 'w', gmmktime( 12, 0, 0, $m, $d, $a ) );
		/* translators: 1: día de la semana, 2: día, 3: mes con preposición («de febrero»), 4: año */
		return sprintf( __( '%1$s, %2$d %3$s de %4$d', 'decolores' ), self::dia_semana( $dia_semana ), $d, self::de_mes( $m ), $a );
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
			/* translators: 1: día, 2: mes con preposición («de marzo»), 3: año */
			return sprintf( __( '%1$d %2$s de %3$d', 'decolores' ), $d1, self::de_mes( $m1 ), $a1 );
		}
		if ( $a1 !== $a2 ) {
			/* translators: 1: día, 2: mes, 3: año de inicio; 4: día, 5: mes, 6: año de fin (meses con preposición) */
			return sprintf( __( 'Del %1$d %2$s de %3$d al %4$d %5$s de %6$d', 'decolores' ), $d1, self::de_mes( $m1 ), $a1, $d2, self::de_mes( $m2 ), $a2 );
		}
		if ( $m1 !== $m2 ) {
			/* translators: 1: día, 2: mes de inicio; 3: día, 4: mes de fin (meses con preposición); 5: año */
			return sprintf( __( 'Del %1$d %2$s al %3$d %4$s de %5$d', 'decolores' ), $d1, self::de_mes( $m1 ), $d2, self::de_mes( $m2 ), $a2 );
		}
		/* translators: 1: día de inicio, 2: día de fin, 3: mes con preposición («de febrero»), 4: año */
		return sprintf( __( 'Del %1$d al %2$d %3$s de %4$d', 'decolores' ), $d1, $d2, self::de_mes( $m2 ), $a2 );
	}
}
