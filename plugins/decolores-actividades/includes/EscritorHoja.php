<?php
/**
 * Rellena la hoja «Actividades» de la plantilla con filas, conservando formatos, listas y validaciones.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress ni librerías externas.
 */
final class EscritorHoja {

	private const FILAS_LIBRES = 300;

	/**
	 * Fila del Excel para una actividad: fechas y horas como valores de Excel, para que se vean y editen como siempre.
	 *
	 * @return array<int,string|float>
	 */
	public static function fila( Actividad $a ): array {
		return array(
			$a->titulo,
			self::serie_fecha( $a->fecha_inicio ),
			'' === $a->hora_inicio ? '' : self::serie_hora( $a->hora_inicio ),
			self::serie_fecha( $a->fecha_fin ),
			'' === $a->hora_fin ? '' : self::serie_hora( $a->hora_fin ),
			$a->tipo,
			$a->lugar,
			$a->organiza,
			$a->resumen,
			$a->descripcion,
			$a->enlace,
		);
	}

	public static function serie_fecha( string $fecha ): float {
		return (float) ( intdiv( (int) strtotime( $fecha . ' 00:00:00 UTC' ), 86400 ) + 25569 );
	}

	public static function serie_hora( string $hora ): float {
		[ $h, $m ] = array_map( 'intval', explode( ':', $hora ) );
		return ( $h * 60 + $m ) / 1440;
	}

	/**
	 * Copia la plantilla en un archivo temporal con la hoja de actividades rellena.
	 *
	 * @param array<int,array<int,string|float>> $filas Sin la cabecera.
	 * @return string Ruta del archivo temporal.
	 * @throws \RuntimeException Si no se puede generar.
	 */
	public static function xlsx( string $plantilla, array $filas ): string {
		$ruta = tempnam( sys_get_temp_dir(), 'decolores' );
		if ( ! $ruta || ! copy( $plantilla, $ruta ) ) {
			throw new \RuntimeException( 'No se puede preparar el Excel.' );
		}

		if ( class_exists( \ZipArchive::class ) ) {
			$zip = new \ZipArchive();
			if ( true !== $zip->open( $ruta ) ) {
				throw new \RuntimeException( 'No se puede abrir la plantilla.' );
			}
			$hoja = self::ruta_hoja( fn( string $p ) => false === ( $x = $zip->getFromName( $p ) ) ? null : $x );
			$zip->addFromString( $hoja, self::rellenar( (string) $zip->getFromName( $hoja ), $filas ) );
			$zip->close();
			return $ruta;
		}

		require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';
		$pcl   = new \PclZip( $ruta );
		$parte = function ( string $p ) use ( $pcl ) {
			$r = $pcl->extract( PCLZIP_OPT_BY_NAME, $p, PCLZIP_OPT_EXTRACT_AS_STRING );
			return is_array( $r ) && isset( $r[0]['content'] ) ? (string) $r[0]['content'] : null;
		};
		$hoja  = self::ruta_hoja( $parte );
		$xml   = self::rellenar( (string) $parte( $hoja ), $filas );
		$pcl->delete( PCLZIP_OPT_BY_NAME, $hoja );
		$pcl->add( array( array( PCLZIP_ATT_FILE_NAME => $hoja, PCLZIP_ATT_FILE_CONTENT => $xml ) ) );
		return $ruta;
	}

	/**
	 * Ruta interna de la hoja «Actividades».
	 *
	 * @param callable(string):?string $parte
	 */
	public static function ruta_hoja( callable $parte ): string {
		$libro = simplexml_load_string( (string) $parte( 'xl/workbook.xml' ), \SimpleXMLElement::class, LIBXML_NONET );
		$rels  = simplexml_load_string( (string) $parte( 'xl/_rels/workbook.xml.rels' ), \SimpleXMLElement::class, LIBXML_NONET );
		$rid   = '';
		foreach ( $libro->sheets->sheet as $hoja ) {
			if ( 'actividades' === mb_strtolower( (string) $hoja['name'] ) ) {
				$rid = (string) $hoja->attributes( 'http://schemas.openxmlformats.org/officeDocument/2006/relationships' )['id'];
			}
		}
		foreach ( $rels->Relationship as $rel ) {
			if ( (string) $rel['Id'] === $rid ) {
				$destino = (string) $rel['Target'];
				return str_starts_with( $destino, '/' ) ? ltrim( $destino, '/' ) : 'xl/' . $destino;
			}
		}
		throw new \RuntimeException( 'La plantilla no tiene la hoja «Actividades».' );
	}

	/**
	 * Sustituye las filas de datos de la hoja manteniendo la cabecera, el estilo de cada columna
	 * y filas vacías con formato para seguir escribiendo.
	 *
	 * @param array<int,array<int,string|float>> $filas
	 */
	public static function rellenar( string $xml, array $filas ): string {
		if ( ! preg_match( '#<sheetData>(.*?)</sheetData>|<sheetData/>#s', $xml, $m ) ) {
			throw new \RuntimeException( 'La hoja de la plantilla no es válida.' );
		}
		$datos    = $m[1] ?? '';
		$cabecera = preg_match( '#<row r="1"[ >].*?</row>#s', $datos, $c ) ? $c[0] : '';

		$estilos = array();
		if ( preg_match( '#<row r="2"[ >].*?</row>#s', $datos, $f ) ) {
			preg_match_all( '#<c r="([A-Z]+)2"(?: [^>]*?)?(?: s="(\d+)")?[^>]*?/?>#', $f[0], $celdas, PREG_SET_ORDER );
			foreach ( $celdas as $celda ) {
				if ( preg_match( '#s="(\d+)"#', $celda[0], $s ) ) {
					$estilos[ LectorHoja::columna( $celda[1] ) ] = $s[1];
				}
			}
		}
		$columnas = $estilos ? max( array_keys( $estilos ) ) + 1 : 11;

		$salida = $cabecera;
		$total  = max( count( $filas ), 0 ) + self::FILAS_LIBRES;
		$filas  = array_values( $filas );
		for ( $i = 0; $i < $total; $i++ ) {
			$r       = $i + 2;
			$salida .= '<row r="' . $r . '">';
			for ( $col = 0; $col < $columnas; $col++ ) {
				$ref    = self::letra( $col ) . $r;
				$estilo = isset( $estilos[ $col ] ) ? ' s="' . $estilos[ $col ] . '"' : '';
				$valor  = $filas[ $i ][ $col ] ?? '';
				if ( is_float( $valor ) || is_int( $valor ) ) {
					$salida .= '<c r="' . $ref . '"' . $estilo . '><v>' . self::numero( (float) $valor ) . '</v></c>';
				} elseif ( '' !== $valor ) {
					$salida .= '<c r="' . $ref . '"' . $estilo . ' t="inlineStr"><is><t xml:space="preserve">' . htmlspecialchars( $valor, ENT_XML1 | ENT_QUOTES, 'UTF-8' ) . '</t></is></c>';
				} else {
					$salida .= '<c r="' . $ref . '"' . $estilo . '/>';
				}
			}
			$salida .= '</row>';
		}

		$xml = str_replace( $m[0], '<sheetData>' . $salida . '</sheetData>', $xml );
		return (string) preg_replace( '#<dimension ref="[^"]*"/>#', '<dimension ref="A1:' . self::letra( $columnas - 1 ) . ( $total + 1 ) . '"/>', $xml );
	}

	/**
	 * Número con toda su precisión (como lo guarda Excel), para que 18:30 no se vea como 18:29.
	 */
	private static function numero( float $valor ): string {
		$anterior = ini_set( 'serialize_precision', '-1' );
		$texto    = var_export( $valor, true );
		ini_set( 'serialize_precision', (string) $anterior );
		return str_ends_with( $texto, '.0' ) ? substr( $texto, 0, -2 ) : $texto;
	}

	/**
	 * 0 → «A», 26 → «AA».
	 */
	public static function letra( int $columna ): string {
		$letras = '';
		for ( $n = $columna + 1; $n > 0; $n = intdiv( $n - 1, 26 ) ) {
			$letras = chr( 65 + ( ( $n - 1 ) % 26 ) ) . $letras;
		}
		return $letras;
	}
}
