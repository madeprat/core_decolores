<?php
/**
 * Reglas de las palancas del globo, sin dependencias de WordPress.
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Mensajes de la lista cerrada, origen y ficha antispam.
 */
final class Reglas {

	/**
	 * Mensajes de la lista, uno por línea, sin vacíos ni repetidos. Como mucho 12, de 140 caracteres.
	 *
	 * @return string[]
	 */
	public static function mensajes( string $texto ): array {
		$lineas = array_map( 'trim', explode( "\n", str_replace( "\r", '', $texto ) ) );
		$lineas = array_filter( $lineas, static fn( string $l ): bool => '' !== $l && mb_strlen( $l, 'UTF-8' ) <= 140 );
		return array_slice( array_values( array_unique( $lineas ) ), 0, 12 );
	}

	/**
	 * Índice del mensaje elegido o null si no es de la lista.
	 *
	 * @param string[] $mensajes Lista vigente.
	 */
	public static function mensaje( string $valor, array $mensajes ): ?int {
		return preg_match( '/^\d{1,2}$/', $valor ) && isset( $mensajes[ (int) $valor ] ) ? (int) $valor : null;
	}

	/**
	 * Identificador de un envío (un UUID o similar), o '' si no lo trae o no es válido.
	 */
	public static function envio( string $valor ): string {
		return preg_match( '/^[A-Za-z0-9\-]{16,64}$/', $valor ) ? $valor : '';
	}

	public static function origen( string $valor ): ?string {
		return preg_match( '/^(d:[A-Z \-]{2,40}|p:[A-Z]{2})$/', $valor ) && null !== Lugares::origen( $valor ) ? $valor : null;
	}

	/**
	 * «15.73, -88.59» (como las copia Google Maps) → [15.73, -88.59]; null si no son coordenadas válidas.
	 *
	 * @return array{0: float, 1: float}|null
	 */
	public static function coordenadas( string $texto ): ?array {
		if ( ! preg_match( '/^\s*(-?\d{1,2}(?:\.\d+)?)\s*[,;]\s*(-?\d{1,3}(?:\.\d+)?)\s*$/', $texto, $m ) ) {
			return null;
		}
		$lat = (float) $m[1];
		$lng = (float) $m[2];
		return abs( $lat ) <= 90 && abs( $lng ) <= 180 ? array( round( $lat, 4 ), round( $lng, 4 ) ) : null;
	}

	public static function ficha( int $ahora, string $clave ): string {
		return $ahora . '.' . substr( hash_hmac( 'sha256', (string) $ahora, $clave ), 0, 20 );
	}

	public static function ficha_valida( string $ficha, string $clave, int $ahora, int $minimo = 3, int $maximo = 86400 ): bool {
		if ( ! preg_match( '/^(\d+)\.([a-f0-9]{20})$/', $ficha, $m ) ) {
			return false;
		}
		$abierta = (int) $m[1];
		return hash_equals( self::ficha( $abierta, $clave ), $ficha ) && $ahora - $abierta >= $minimo && $ahora - $abierta <= $maximo;
	}
}
