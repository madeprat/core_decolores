<?php
/**
 * Convierte las filas de la hoja en actividades, con los errores de cada fila.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress para poder probarlo.
 */
final class Programacion {

	/**
	 * Nombres de columna admitidos (ya normalizados) para cada dato.
	 */
	private const COLUMNAS = array(
		'titulo'       => array( 'titulo', 'actividad', 'nombre', 'event name' ),
		'fecha_inicio' => array( 'fecha de inicio', 'fecha inicio', 'inicio', 'fecha', 'dia', 'event start date' ),
		'hora_inicio'  => array( 'hora de inicio', 'hora inicio', 'hora', 'event start time' ),
		'fecha_fin'    => array( 'fecha de fin', 'fecha fin', 'fin', 'fecha final', 'event end date' ),
		'hora_fin'     => array( 'hora de fin', 'hora fin', 'hora final', 'event end time' ),
		'tipo'         => array( 'tipo', 'tipo de actividad', 'categoria', 'event category' ),
		'lugar'        => array( 'lugar', 'recinto', 'sitio', 'event venue name' ),
		'organiza'     => array( 'organiza', 'organizador', 'event organizers', 'event organizer name' ),
		'resumen'      => array( 'resumen', 'extracto', 'event excerpt' ),
		'descripcion'  => array( 'descripcion', 'event description' ),
		'enlace'       => array( 'enlace', 'web', 'url', 'event website' ),
	);

	/**
	 * @param string $tipo_cursillo Categoría de los Cursillos: esas filas se rechazan porque llegan del servicio.
	 */
	public function __construct( private string $tipo_cursillo = 'Cursillo' ) {}

	/**
	 * @param array<int,array<int,string|float>> $filas Filas de LectorHoja.
	 * @return array{actividades: Actividad[], errores: string[]}
	 */
	public function interpretar( array $filas ): array {
		$errores = array();
		if ( ! $filas ) {
			return array( 'actividades' => array(), 'errores' => array( 'El archivo está vacío.' ) );
		}

		$fila_cabecera = (int) array_key_first( $filas );
		$mapa          = $this->mapa( $filas[ $fila_cabecera ] );
		if ( ! isset( $mapa['titulo'], $mapa['fecha_inicio'] ) ) {
			return array( 'actividades' => array(), 'errores' => array( 'No encuentro las columnas «Título» y «Fecha de inicio» en la primera fila. Usa la plantilla.' ) );
		}
		unset( $filas[ $fila_cabecera ] );

		$actividades = array();
		$claves      = array();
		foreach ( $filas as $numero => $celdas ) {
			$v = fn( string $campo ) => isset( $mapa[ $campo ] ) ? ( $celdas[ $mapa[ $campo ] ] ?? '' ) : '';

			$titulo = trim( (string) $v( 'titulo' ) );
			if ( '' === $titulo ) {
				$errores[] = sprintf( 'Fila %d: falta el título.', $numero );
				continue;
			}
			$inicio = self::fecha( $v( 'fecha_inicio' ) );
			if ( null === $inicio ) {
				$errores[] = sprintf( 'Fila %d (%s): la fecha de inicio «%s» no es válida. Escríbela como 23/01/2027.', $numero, $titulo, self::mostrar( $v( 'fecha_inicio' ) ) );
				continue;
			}
			$fin = '' === self::mostrar( $v( 'fecha_fin' ) ) ? $inicio : self::fecha( $v( 'fecha_fin' ) );
			if ( null === $fin ) {
				$errores[] = sprintf( 'Fila %d (%s): la fecha de fin «%s» no es válida.', $numero, $titulo, self::mostrar( $v( 'fecha_fin' ) ) );
				continue;
			}
			$hora_inicio = self::hora( $v( 'hora_inicio' ) );
			$hora_fin    = self::hora( $v( 'hora_fin' ) );
			if ( null === $hora_inicio || null === $hora_fin ) {
				$errores[] = sprintf( 'Fila %d (%s): la hora no es válida. Escríbela como 18:30.', $numero, $titulo );
				continue;
			}
			if ( '' === $hora_inicio ) {
				$hora_fin = '';
			} elseif ( '' === $hora_fin ) {
				$hora_fin = $fin === $inicio ? self::sumar_hora( $hora_inicio ) : $hora_inicio;
			}
			if ( $fin . $hora_fin < $inicio . $hora_inicio ) {
				$errores[] = sprintf( 'Fila %d (%s): termina antes de empezar.', $numero, $titulo );
				continue;
			}

			$tipo = trim( (string) $v( 'tipo' ) );
			if ( '' !== $tipo && Actividad::normalizar( $tipo ) === Actividad::normalizar( $this->tipo_cursillo ) ) {
				$errores[] = sprintf( 'Fila %d (%s): los Cursillos llegan solos del servicio nacional; quita esta fila.', $numero, $titulo );
				continue;
			}

			$enlace = trim( (string) $v( 'enlace' ) );
			if ( '' !== $enlace && ! preg_match( '#^https?://#i', $enlace ) ) {
				$enlace = 'https://' . $enlace;
			}

			$actividad = new Actividad(
				$titulo,
				$inicio,
				$hora_inicio,
				$fin,
				$hora_fin,
				$tipo,
				trim( (string) $v( 'lugar' ) ),
				trim( (string) $v( 'organiza' ) ),
				trim( (string) $v( 'resumen' ) ),
				trim( (string) $v( 'descripcion' ) ),
				$enlace,
				(int) $numero
			);
			if ( isset( $claves[ $actividad->clave() ] ) ) {
				$errores[] = sprintf( 'Fila %d (%s): está repetida (igual que la fila %d).', $numero, $titulo, $claves[ $actividad->clave() ] );
				continue;
			}
			$claves[ $actividad->clave() ] = (int) $numero;
			$actividades[]                 = $actividad;
		}

		return array( 'actividades' => $actividades, 'errores' => $errores );
	}

	/**
	 * Columna de cada dato según la cabecera.
	 *
	 * @param array<int,string|float> $cabecera
	 * @return array<string,int>
	 */
	private function mapa( array $cabecera ): array {
		$mapa = array();
		foreach ( $cabecera as $indice => $nombre ) {
			$nombre = Actividad::normalizar( (string) $nombre );
			foreach ( self::COLUMNAS as $campo => $alias ) {
				if ( ! isset( $mapa[ $campo ] ) && in_array( $nombre, $alias, true ) ) {
					$mapa[ $campo ] = (int) $indice;
					break;
				}
			}
		}
		return $mapa;
	}

	/**
	 * Fecha de Excel (número de serie) o texto: 23/01/2027, 23-1-27, 23.01.2027 o 2027-01-23.
	 */
	public static function fecha( string|float $valor ): ?string {
		if ( is_float( $valor ) ) {
			if ( $valor < 1 ) {
				return null;
			}
			return gmdate( 'Y-m-d', (int) round( ( floor( $valor ) - 25569 ) * 86400 ) );
		}
		$valor = trim( $valor );
		if ( preg_match( '/^(\d{4})-(\d{1,2})-(\d{1,2})/', $valor, $m ) ) {
			[ , $a, $mes, $d ] = $m;
		} elseif ( preg_match( '#^(\d{1,2})[/.\-](\d{1,2})[/.\-](\d{2}|\d{4})$#', $valor, $m ) ) {
			[ , $d, $mes, $a ] = $m;
			$a = strlen( $a ) === 2 ? '20' . $a : $a;
		} elseif ( is_numeric( $valor ) ) {
			return self::fecha( (float) $valor );
		} else {
			return null;
		}
		if ( ! checkdate( (int) $mes, (int) $d, (int) $a ) ) {
			return null;
		}
		return sprintf( '%04d-%02d-%02d', $a, $mes, $d );
	}

	/**
	 * Hora de Excel (fracción del día) o texto: 18:30, 18.30, 18h, 18:30:00. Vacío si no hay hora; null si no es válida.
	 */
	public static function hora( string|float $valor ): ?string {
		if ( is_float( $valor ) ) {
			$minutos = (int) round( ( $valor - floor( $valor ) ) * 1440 );
			if ( 1440 === $minutos ) {
				$minutos = 1439;
			}
			return sprintf( '%02d:%02d', intdiv( $minutos, 60 ), $minutos % 60 );
		}
		$valor = mb_strtolower( trim( $valor ) );
		if ( '' === $valor ) {
			return '';
		}
		if ( ! preg_match( '/^(\d{1,2})(?:[:.h](\d{2}))?(?::\d{2})?\s*h?$/', $valor, $m ) ) {
			return null;
		}
		$h   = (int) $m[1];
		$min = (int) ( $m[2] ?? 0 );
		if ( $h > 23 || $min > 59 ) {
			return null;
		}
		return sprintf( '%02d:%02d', $h, $min );
	}

	private static function sumar_hora( string $hora ): string {
		[ $h, $m ] = array_map( 'intval', explode( ':', $hora ) );
		return $h >= 23 ? '23:59' : sprintf( '%02d:%02d', $h + 1, $m );
	}

	private static function mostrar( string|float $valor ): string {
		return is_float( $valor ) ? (string) $valor : trim( $valor );
	}
}
