<?php
/**
 * Plan de publicación en redes: en qué momentos conviene publicar cada Cursillo y actividad, y cuáles tocan
 * hoy. Sin dependencias de WordPress, para poder probarlo.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Cada momento tiene una ventana de días. Si pasa sin publicarse, se salta: no se acumulan avisos viejos.
 *
 * - Cursillo: anuncio (de 60 a 8 días antes), una semana antes (de 7 a 2), la víspera y mientras se celebra
 *   (para pedir oración y palancas).
 * - Actividad: anuncio (de 30 a 2 días antes) y la víspera.
 * - Anulado: un único aviso de la anulación, hasta que acabe la fecha prevista.
 */
final class Publicaciones {

	public const ANUNCIO   = 'anuncio';
	public const SEMANA    = 'semana';
	public const VISPERA   = 'vispera';
	public const EN_MARCHA = 'en_marcha';
	public const ANULADO   = 'anulado';

	/**
	 * Momentos de un evento con su ventana (fechas Y-m-d, ambas incluidas), por orden.
	 *
	 * @return array<string, array{desde:string, hasta:string}>
	 */
	public static function momentos( string $inicio, string $fin, bool $es_cursillo, bool $anulado ): array {
		if ( ! self::fecha_valida( $inicio ) ) {
			return array();
		}
		$fin = self::fecha_valida( $fin ) && $fin >= $inicio ? $fin : $inicio;
		if ( $anulado ) {
			return array( self::ANULADO => array( 'desde' => '0000-01-01', 'hasta' => $fin ) );
		}
		$dia = static fn( int $dias ): string => gmdate( 'Y-m-d', (int) strtotime( $inicio . ' 12:00:00 UTC' ) + $dias * 86400 );
		if ( $es_cursillo ) {
			return array(
				self::ANUNCIO   => array( 'desde' => $dia( -60 ), 'hasta' => $dia( -8 ) ),
				self::SEMANA    => array( 'desde' => $dia( -7 ), 'hasta' => $dia( -2 ) ),
				self::VISPERA   => array( 'desde' => $dia( -1 ), 'hasta' => $dia( -1 ) ),
				self::EN_MARCHA => array( 'desde' => $inicio, 'hasta' => $fin ),
			);
		}
		return array(
			self::ANUNCIO => array( 'desde' => $dia( -30 ), 'hasta' => $dia( -2 ) ),
			self::VISPERA => array( 'desde' => $dia( -1 ), 'hasta' => $dia( -1 ) ),
		);
	}

	/**
	 * El momento que toca hoy, o '' si ninguno (o si ya está publicado).
	 *
	 * @param string[] $hechos Momentos ya publicados.
	 */
	public static function toca( string $inicio, string $fin, bool $es_cursillo, bool $anulado, string $hoy, array $hechos = array() ): string {
		foreach ( self::momentos( $inicio, $fin, $es_cursillo, $anulado ) as $clave => $v ) {
			if ( $hoy >= $v['desde'] && $hoy <= $v['hasta'] ) {
				return in_array( $clave, $hechos, true ) ? '' : $clave;
			}
		}
		return '';
	}

	/**
	 * Días que faltan desde $hoy hasta $inicio.
	 */
	public static function dias_hasta( string $inicio, string $hoy ): int {
		return (int) round( ( strtotime( $inicio . ' 12:00:00 UTC' ) - strtotime( $hoy . ' 12:00:00 UTC' ) ) / 86400 );
	}

	private static function fecha_valida( string $fecha ): bool {
		return 1 === preg_match( '/^\d{4}-\d{2}-\d{2}$/', $fecha );
	}
}
