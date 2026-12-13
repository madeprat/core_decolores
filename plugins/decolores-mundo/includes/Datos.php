<?php
/**
 * Cursillos para el globo, a partir de la lista del servicio nacional que guarda De Colores · Actividades.
 * Sin dependencias de WordPress, salvo leer() (se prueba en tests/run.php).
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Lee la copia de la lista nacional (opción decolores_actividades_nacional_copia) y la diócesis de los ajustes
 * de De Colores · Actividades (opción decolores_actividades, clave diocesis_id). Solo lee: no cambia nada de ese plugin.
 */
final class Datos {

	/** Días antes del Cursillo desde los que se pueden enviar palancas desde la web. */
	public const DIAS_ANTES = 30;

	/**
	 * @return array{json: string, propia: string}
	 */
	public static function leer(): array {
		$copia   = get_option( 'decolores_actividades_nacional_copia' );
		$json    = get_transient( 'decolores_actividades_nacional' );
		$json    = is_string( $json ) ? $json : (string) ( is_array( $copia ) ? ( $copia['json'] ?? '' ) : '' );
		$ajustes = get_option( 'decolores_actividades' );
		$propia  = is_array( $ajustes ) && isset( $ajustes['diocesis_id'] ) ? (string) $ajustes['diocesis_id'] : '46';
		return array( 'json' => $json, 'propia' => $propia );
	}

	/**
	 * Cursillos que aún no han terminado, con su lugar en el globo, ordenados por fecha.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function cursillos( string $json, string $hoy, string $propia ): array {
		$datos     = json_decode( $json, true );
		$registros = is_array( $datos ) && isset( $datos['cursillos'] ) && is_array( $datos['cursillos'] ) ? $datos['cursillos'] : array();
		$lista     = array();
		foreach ( $registros as $r ) {
			if ( ! is_array( $r ) ) {
				continue;
			}
			$inicio = substr( (string) ( $r['fecha_inicio'] ?? '' ), 0, 10 );
			$fin    = substr( (string) ( $r['fecha_final'] ?? '' ), 0, 10 );
			$id     = (string) ( $r['diocesis_id'] ?? '' );
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $inicio ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $fin ) || '' === $id || $fin < $hoy || ! empty( $r['anulado'] ) ) {
				continue;
			}
			$nombre  = (string) ( $r['diocesis'] ?? '' );
			$punto   = Lugares::diocesis( $nombre );
			$numero  = isset( $r['numero'] ) && is_numeric( $r['numero'] ) ? (int) $r['numero'] : null;
			$propio  = $id === $propia;
			$lista[] = array(
				'clave'    => $id . '-' . $inicio,
				'diocesis' => self::nombre( $nombre, $id ),
				'numero'   => $numero,
				'tipo'     => (string) ( $r['tipo'] ?? '' ),
				'inicio'   => $inicio,
				'fin'      => $fin,
				'ahora'    => $inicio <= $hoy,
				'propio'   => $propio,
				'lat'      => $punto ? $punto[0] : null,
				'lng'      => $punto ? $punto[1] : null,
				'correo'   => filter_var( (string) ( $r['email'] ?? '' ), FILTER_VALIDATE_EMAIL ) ? (string) $r['email'] : '',
				'abierto'  => $propio && self::abierto( $inicio, $fin, $hoy ),
			);
		}
		usort( $lista, static fn( array $a, array $b ): int => array( $a['inicio'], $a['diocesis'] ) <=> array( $b['inicio'], $b['diocesis'] ) );
		return $lista;
	}

	/**
	 * Se pueden enviar palancas desde la web: desde 30 días antes hasta el último día.
	 */
	public static function abierto( string $inicio, string $fin, string $hoy ): bool {
		$desde = gmdate( 'Y-m-d', strtotime( $inicio . ' 12:00:00 UTC' ) - self::DIAS_ANTES * 86400 );
		return $desde <= $hoy && $hoy <= $fin;
	}

	/**
	 * «MÉRIDA - BADAJOZ» → «Mérida-Badajoz» si se conoce; si no, en minúsculas con iniciales.
	 */
	private static function nombre( string $nombre, string $id ): string {
		$clave = Lugares::clave( $nombre );
		if ( $clave ) {
			return Lugares::lista_diocesis()[ $clave ];
		}
		$nombre = trim( $nombre );
		return '' === $nombre ? $id : mb_convert_case( mb_strtolower( $nombre, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' );
	}
}
