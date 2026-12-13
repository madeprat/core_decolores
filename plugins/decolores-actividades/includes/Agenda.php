<?php
/**
 * Próximos Cursillos de toda España: orden y opciones de filtro.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress para poder probarlo.
 */
final class Agenda {


	/**
	 * Cursillos que no han terminado, por fecha de inicio y, el mismo día, por diócesis.
	 *
	 * @param Cursillo[] $cursillos Cursillos del servicio.
	 * @param string     $hoy       Fecha Y-m-d.
	 * @return Cursillo[]
	 */
	public static function proximos( array $cursillos, string $hoy ): array {
		$proximos = array_values( array_filter( $cursillos, fn( Cursillo $c ) => $c->fecha_final >= $hoy ) );
		usort(
			$proximos,
			fn( Cursillo $a, Cursillo $b ) => array( $a->fecha_inicio, $a->diocesis ) <=> array( $b->fecha_inicio, $b->diocesis )
		);
		return $proximos;
	}

	/**
	 * Opciones de los filtros: meses en orden, diócesis por nombre y tipos por nombre.
	 *
	 * @param Cursillo[] $cursillos Cursillos ya ordenados.
	 * @return array{meses: array<string,string>, diocesis: array<string,string>, tipos: array<string,string>}
	 */
	public static function filtros( array $cursillos ): array {
		$meses    = array();
		$diocesis = array();
		$tipos    = array();
		foreach ( $cursillos as $c ) {
			$meses[ self::mes( $c->fecha_inicio ) ] = self::nombre_mes( $c->fecha_inicio );
			$diocesis[ $c->diocesis_id ]            = '' !== $c->diocesis ? $c->diocesis : $c->diocesis_id;
			if ( '' !== $c->tipo ) {
				$tipos[ self::clave_tipo( $c->tipo ) ] = Textos::tipo_cursillo( $c->tipo );
			}
		}
		ksort( $meses );
		uasort( $diocesis, fn( $a, $b ) => self::orden( $a ) <=> self::orden( $b ) );
		uasort( $tipos, fn( $a, $b ) => self::orden( $a ) <=> self::orden( $b ) );
		return array( 'meses' => $meses, 'diocesis' => $diocesis, 'tipos' => $tipos );
	}

	/**
	 * Si el Cursillo se está celebrando en la fecha indicada.
	 */
	public static function en_curso( Cursillo $c, string $hoy ): bool {
		return $c->fecha_inicio <= $hoy && $hoy <= $c->fecha_final;
	}

	/**
	 * «2027-02».
	 */
	public static function mes( string $fecha ): string {
		return substr( $fecha, 0, 7 );
	}

	/**
	 * «Febrero de 2027».
	 */
	public static function nombre_mes( string $fecha ): string {
		/* translators: 1: mes en mayúscula inicial («Febrero»), 2: año */
		return sprintf( __( '%1$s de %2$d', 'decolores' ), self::mayuscula( Fechas::mes( (int) substr( $fecha, 5, 2 ) ) ), (int) substr( $fecha, 0, 4 ) );
	}

	private static function mayuscula( string $texto ): string {
		return mb_strtoupper( mb_substr( $texto, 0, 1 ) ) . mb_substr( $texto, 1 );
	}

	/**
	 * «18 feb».
	 *
	 * @return array{dia: string, mes: string}
	 */
	public static function dia_y_mes( string $fecha ): array {
		return array(
			'dia' => (string) (int) substr( $fecha, 8, 2 ),
			'mes' => Fechas::mes_corto( (int) substr( $fecha, 5, 2 ) ),
		);
	}

	/**
	 * Texto para ordenar alfabéticamente sin que los acentos lo manden al final.
	 */
	private static function orden( string $texto ): string {
		return strtr( mb_strtolower( $texto ), array( 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n~' ) );
	}

	/**
	 * Clave para filtrar por tipo: «Mixto» y «mixto» son el mismo.
	 */
	public static function clave_tipo( string $tipo ): string {
		return mb_strtolower( trim( $tipo ) );
	}
}
