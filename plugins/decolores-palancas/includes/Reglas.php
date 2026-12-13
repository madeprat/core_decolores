<?php
/**
 * Reglas de las cartas de palanca, sin dependencias de WordPress (se prueban en tests/run.php).
 *
 * @package DeColores\Palancas
 */

namespace DeColores\Palancas;

/**
 * Código del Cursillo, destinatario, plazos y ficha antispam del formulario.
 */
final class Reglas {

	/** Letras y cifras sin las que se confunden (0/O, 1/I/L). */
	private const ALFABETO = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

	public const LARGO_CODIGO = 6;
	public const MAX_CARTA    = 4000;
	public const MAX_PARTICIPANTES = 200;

	/**
	 * Código nuevo para un Cursillo.
	 *
	 * @param callable(int,int):int $azar Generador de enteros (random_int).
	 */
	public static function generar_codigo( callable $azar ): string {
		$codigo = '';
		for ( $i = 0; $i < self::LARGO_CODIGO; $i++ ) {
			$codigo .= self::ALFABETO[ $azar( 0, strlen( self::ALFABETO ) - 1 ) ];
		}
		return $codigo;
	}

	/**
	 * «ab-3 k7» → «AB3K7»: el código se escribe como sea.
	 */
	public static function normalizar_codigo( string $codigo ): string {
		return (string) preg_replace( '/[^A-Z0-9]/', '', strtoupper( $codigo ) );
	}

	public static function codigo_valido( string $escrito, string $guardado ): bool {
		$guardado = self::normalizar_codigo( $guardado );
		return '' !== $guardado && hash_equals( $guardado, self::normalizar_codigo( $escrito ) );
	}

	/**
	 * Destinatario: 0 es «para todos»; 1…N, un participante. Cualquier otra cosa no vale.
	 */
	public static function destino( string $valor, int $participantes ): ?int {
		if ( ! preg_match( '/^\d{1,3}$/', trim( $valor ) ) ) {
			return null;
		}
		$n = (int) $valor;
		return 0 === $n || ( $n >= 1 && $n <= min( $participantes, self::MAX_PARTICIPANTES ) ) ? $n : null;
	}

	/**
	 * Día en que se borran las cartas: el último día del Cursillo más los días de plazo.
	 *
	 * @param string $fin Fecha Y-m-d.
	 */
	public static function fecha_borrado( string $fin, int $dias ): string {
		return gmdate( 'Y-m-d', strtotime( substr( $fin, 0, 10 ) . ' 12:00:00 UTC' ) + max( 0, $dias ) * 86400 );
	}

	public static function caducadas( string $fin, int $dias, string $hoy ): bool {
		return '' !== $fin && $hoy > self::fecha_borrado( $fin, $dias );
	}

	/**
	 * Texto de la carta, sin espacios sobrantes. null si está vacía o es demasiado larga.
	 */
	public static function carta( string $texto ): ?string {
		$texto = trim( str_replace( "\r\n", "\n", $texto ) );
		if ( '' === $texto || mb_strlen( $texto, 'UTF-8' ) > self::MAX_CARTA ) {
			return null;
		}
		return (string) preg_replace( "/\n{3,}/", "\n\n", $texto );
	}

	/**
	 * Ficha que viaja oculta en el formulario: cuándo se abrió, firmado. Un envío antes de unos segundos o con
	 * la ficha cambiada es automático.
	 */
	public static function ficha( int $ahora, string $clave ): string {
		return $ahora . '.' . substr( hash_hmac( 'sha256', (string) $ahora, $clave ), 0, 20 );
	}

	public static function ficha_valida( string $ficha, string $clave, int $ahora, int $minimo = 4, int $maximo = 86400 ): bool {
		if ( ! preg_match( '/^(\d+)\.([a-f0-9]{20})$/', $ficha, $m ) ) {
			return false;
		}
		$abierta = (int) $m[1];
		return hash_equals( self::ficha( $abierta, $clave ), $ficha ) && $ahora - $abierta >= $minimo && $ahora - $abierta <= $maximo;
	}
}
