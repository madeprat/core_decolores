<?php
/**
 * Calendario iCalendar (RFC 5545) para suscribirse a los Cursillos.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress para poder probarlo.
 */
final class Ical {

	/**
	 * @param array<int,array<string,mixed>> $eventos Cada uno con uid, inicio y fin (Y-m-d H:i:s, hora local),
	 *                                                 inicio_utc y fin_utc (Y-m-d H:i:s), todo_dia, titulo,
	 *                                                 descripcion, url, lugar y anulado.
	 * @param string                         $nombre  Nombre del calendario.
	 * @param string                         $ahora   Fecha y hora UTC (Y-m-d H:i:s) para DTSTAMP.
	 */
	public static function generar( array $eventos, string $nombre, string $ahora ): string {
		$lineas = array(
			'BEGIN:VCALENDAR',
			'VERSION:2.0',
			'PRODID:-//De Colores//Actividades//ES',
			'CALSCALE:GREGORIAN',
			'METHOD:PUBLISH',
			'X-WR-CALNAME:' . self::texto( $nombre ),
			'REFRESH-INTERVAL;VALUE=DURATION:PT12H',
			'X-PUBLISHED-TTL:PT12H',
		);

		foreach ( $eventos as $e ) {
			$lineas[] = 'BEGIN:VEVENT';
			$lineas[] = 'UID:' . self::texto( (string) $e['uid'] );
			$lineas[] = 'DTSTAMP:' . self::utc( $ahora );
			if ( ! empty( $e['todo_dia'] ) ) {
				$fin      = gmdate( 'Ymd', strtotime( substr( (string) $e['fin'], 0, 10 ) . ' 12:00:00 UTC' ) + 86400 );
				$lineas[] = 'DTSTART;VALUE=DATE:' . str_replace( '-', '', substr( (string) $e['inicio'], 0, 10 ) );
				$lineas[] = 'DTEND;VALUE=DATE:' . $fin;
			} else {
				$lineas[] = 'DTSTART:' . self::utc( (string) $e['inicio_utc'] );
				$lineas[] = 'DTEND:' . self::utc( (string) $e['fin_utc'] );
			}
			$lineas[] = 'SUMMARY:' . self::texto( (string) $e['titulo'] );
			if ( '' !== (string) ( $e['descripcion'] ?? '' ) ) {
				$lineas[] = 'DESCRIPTION:' . self::texto( (string) $e['descripcion'] );
			}
			if ( '' !== (string) ( $e['lugar'] ?? '' ) ) {
				$lineas[] = 'LOCATION:' . self::texto( (string) $e['lugar'] );
			}
			if ( '' !== (string) ( $e['url'] ?? '' ) ) {
				$lineas[] = 'URL:' . (string) $e['url'];
			}
			$lineas[] = 'STATUS:' . ( empty( $e['anulado'] ) ? 'CONFIRMED' : 'CANCELLED' );
			$lineas[] = 'TRANSP:TRANSPARENT';
			$lineas[] = 'END:VEVENT';
		}

		$lineas[] = 'END:VCALENDAR';

		return implode( "\r\n", array_map( array( self::class, 'plegar' ), $lineas ) ) . "\r\n";
	}

	/**
	 * Escapa un texto: barra invertida, punto y coma, coma y saltos de línea.
	 */
	public static function texto( string $valor ): string {
		$valor = str_replace( array( '\\', ';', ',' ), array( '\\\\', '\;', '\\,' ), $valor );
		return str_replace( array( "\r\n", "\r", "\n" ), '\\n', $valor );
	}

	/**
	 * Parte las líneas de más de 75 bytes sin cortar caracteres UTF-8.
	 */
	public static function plegar( string $linea ): string {
		if ( strlen( $linea ) <= 75 ) {
			return $linea;
		}
		$partes = array();
		$actual = '';
		$limite = 75;
		foreach ( mb_str_split( $linea ) as $caracter ) {
			if ( strlen( $actual ) + strlen( $caracter ) > $limite ) {
				$partes[] = $actual;
				$actual   = '';
				$limite   = 74; // Las líneas de continuación empiezan por un espacio.
			}
			$actual .= $caracter;
		}
		$partes[] = $actual;
		return implode( "\r\n ", $partes );
	}

	private static function utc( string $fecha ): string {
		return str_replace( array( '-', ':', ' ' ), array( '', '', 'T' ), substr( $fecha, 0, 19 ) ) . 'Z';
	}
}
