<?php
/**
 * Lee la primera hoja (o la llamada «Actividades») de un .xlsx, o un .csv separado por comas o punto y coma.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress ni librerías externas. Devuelve las filas no vacías indexadas por su número
 * de fila (1, 2, 3…), con textos como cadenas y números (también fechas y horas de Excel) como float.
 */
final class LectorHoja {

	public const MAX_FILAS = 2000;

	private const NS_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

	/**
	 * @return array<int,array<int,string|float>>
	 * @throws \RuntimeException Si el archivo no se puede leer.
	 */
	public static function leer( string $ruta, string $nombre_original ): array {
		$extension = strtolower( pathinfo( $nombre_original, PATHINFO_EXTENSION ) );
		if ( 'csv' === $extension ) {
			return self::csv( (string) file_get_contents( $ruta ) );
		}
		if ( 'xlsx' === $extension ) {
			return self::xlsx( $ruta );
		}
		throw new \RuntimeException( 'El archivo tiene que ser un Excel (.xlsx) o un .csv.' );
	}

	/**
	 * @return array<int,array<int,string|float>>
	 */
	public static function csv( string $contenido ): array {
		$contenido = (string) preg_replace( '/^\xEF\xBB\xBF/', '', $contenido );
		if ( ! mb_check_encoding( $contenido, 'UTF-8' ) ) {
			// Excel en Windows guarda los CSV en Windows-1252.
			$contenido = (string) mb_convert_encoding( $contenido, 'UTF-8', 'Windows-1252' );
		}
		$primera     = strtok( $contenido, "\n" );
		$separadores = array( ';' => substr_count( (string) $primera, ';' ), ',' => substr_count( (string) $primera, ',' ), "\t" => substr_count( (string) $primera, "\t" ) );
		arsort( $separadores );
		$separador = (string) array_key_first( $separadores );

		$flujo = fopen( 'php://temp', 'r+' );
		fwrite( $flujo, $contenido );
		rewind( $flujo );
		$filas  = array();
		$numero = 0;
		while ( false !== ( $celdas = fgetcsv( $flujo, 0, $separador, '"', '' ) ) ) {
			++$numero;
			if ( $numero > self::MAX_FILAS ) {
				break;
			}
			$celdas = array_map( fn( $c ) => trim( (string) $c ), $celdas );
			if ( implode( '', $celdas ) !== '' ) {
				$filas[ $numero ] = $celdas;
			}
		}
		fclose( $flujo );
		return $filas;
	}

	/**
	 * @return array<int,array<int,string|float>>
	 * @throws \RuntimeException Si no es un Excel válido.
	 */
	public static function xlsx( string $ruta ): array {
		if ( class_exists( \ZipArchive::class ) ) {
			$zip = new \ZipArchive();
			if ( true !== $zip->open( $ruta ) ) {
				throw new \RuntimeException( 'No se puede abrir el Excel.' );
			}
			try {
				return self::xlsx_desde_partes( fn( string $parte ) => false === ( $x = $zip->getFromName( $parte ) ) ? null : $x );
			} finally {
				$zip->close();
			}
		}

		// Sin la extensión zip de PHP se usa la copia de PclZip que trae WordPress.
		require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';
		$pcl = new \PclZip( $ruta );
		return self::xlsx_desde_partes(
			function ( string $parte ) use ( $pcl ) {
				$r = $pcl->extract( PCLZIP_OPT_BY_NAME, $parte, PCLZIP_OPT_EXTRACT_AS_STRING );
				return is_array( $r ) && isset( $r[0]['content'] ) ? (string) $r[0]['content'] : null;
			}
		);
	}

	/**
	 * @param callable(string):?string $parte Devuelve el contenido de un archivo interno del .xlsx.
	 * @return array<int,array<int,string|float>>
	 * @throws \RuntimeException Si no es un Excel válido.
	 */
	public static function xlsx_desde_partes( callable $parte ): array {
		$libro = self::xml( $parte( 'xl/workbook.xml' ) );
		$rels  = self::xml( $parte( 'xl/_rels/workbook.xml.rels' ) );
		if ( ! $libro || ! $rels || ! isset( $libro->sheets->sheet ) ) {
			throw new \RuntimeException( 'El archivo no parece un Excel válido.' );
		}

		$elegida = null;
		foreach ( $libro->sheets->sheet as $hoja ) {
			$elegida ??= $hoja;
			if ( 'actividades' === mb_strtolower( trim( (string) $hoja['name'] ) ) ) {
				$elegida = $hoja;
				break;
			}
		}
		$rid    = (string) $elegida->attributes( self::NS_REL )['id'];
		$destino = '';
		foreach ( $rels->Relationship as $rel ) {
			if ( (string) $rel['Id'] === $rid ) {
				$destino = (string) $rel['Target'];
			}
		}
		$destino = str_starts_with( $destino, '/' ) ? ltrim( $destino, '/' ) : 'xl/' . $destino;

		$compartidos = array();
		$sst         = self::xml( $parte( 'xl/sharedStrings.xml' ) );
		if ( $sst ) {
			foreach ( $sst->si as $si ) {
				$compartidos[] = self::texto_rico( $si );
			}
		}

		$hoja = self::xml( $parte( $destino ) );
		if ( ! $hoja || ! isset( $hoja->sheetData ) ) {
			throw new \RuntimeException( 'No se encuentra la hoja de actividades en el Excel.' );
		}

		$filas = array();
		foreach ( $hoja->sheetData->row as $fila ) {
			$numero = (int) $fila['r'];
			if ( $numero > self::MAX_FILAS ) {
				break;
			}
			$celdas = array();
			foreach ( $fila->c as $c ) {
				$columna = self::columna( (string) $c['r'] );
				$tipo    = (string) $c['t'];
				if ( 's' === $tipo ) {
					$valor = $compartidos[ (int) $c->v ] ?? '';
				} elseif ( 'inlineStr' === $tipo ) {
					$valor = self::texto_rico( $c->is );
				} elseif ( 'str' === $tipo || 'e' === $tipo ) {
					$valor = (string) $c->v;
				} elseif ( 'b' === $tipo ) {
					$valor = '1' === (string) $c->v ? 'sí' : 'no';
				} else {
					$valor = '' === (string) $c->v ? '' : (float) $c->v;
				}
				$celdas[ $columna ] = is_string( $valor ) ? trim( $valor ) : $valor;
			}
			if ( ! $celdas || implode( '', array_map( 'strval', $celdas ) ) === '' ) {
				continue;
			}
			$completa = array_fill( 0, max( array_keys( $celdas ) ) + 1, '' );
			$filas[ $numero ] = array_replace( $completa, $celdas );
		}
		return $filas;
	}

	/**
	 * «C7» → 2 (columnas desde 0).
	 */
	public static function columna( string $referencia ): int {
		$letras = preg_replace( '/[^A-Z]/', '', strtoupper( $referencia ) );
		$n      = 0;
		foreach ( str_split( (string) $letras ) as $l ) {
			$n = $n * 26 + ( ord( $l ) - 64 );
		}
		return $n - 1;
	}

	private static function texto_rico( ?\SimpleXMLElement $nodo ): string {
		if ( null === $nodo ) {
			return '';
		}
		if ( ! isset( $nodo->r ) ) {
			return (string) $nodo->t;
		}
		$texto = '';
		foreach ( $nodo->r as $r ) {
			$texto .= (string) $r->t;
		}
		return $texto;
	}

	private static function xml( ?string $contenido ): ?\SimpleXMLElement {
		if ( null === $contenido || '' === $contenido ) {
			return null;
		}
		$anterior = libxml_use_internal_errors( true );
		$xml      = simplexml_load_string( $contenido, \SimpleXMLElement::class, LIBXML_NONET );
		libxml_clear_errors();
		libxml_use_internal_errors( $anterior );
		return false === $xml ? null : $xml;
	}
}
