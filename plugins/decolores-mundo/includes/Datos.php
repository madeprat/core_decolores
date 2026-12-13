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
 * Los Cursillos de la propia diócesis salen siempre de los eventos de la web (Eventos.php), sincronizados o creados
 * a mano; del servicio nacional solo se toman los de las demás diócesis.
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
	 * Todos los Cursillos para el globo: los del servicio nacional y los de los eventos de esta web.
	 * $desde: se descartan los que terminaron antes de esa fecha (el panel pide también los ya terminados).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function todos( string $hoy, string $desde = '' ): array {
		$fuente     = self::leer();
		$desde      = '' === $desde ? $hoy : $desde;
		$nacionales = self::cursillos( $fuente['json'], $desde, $fuente['propia'] );
		$nombre     = '';
		foreach ( $nacionales as $c ) {
			if ( $c['propio'] ) {
				$nombre = $c['diocesis'];
				break;
			}
		}
		$ajustes = Palancas::ajustes();
		$nombre  = '' !== $ajustes['nombre'] ? $ajustes['nombre'] : ( '' !== $nombre ? $nombre : wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ) );
		$punto   = Reglas::coordenadas( $ajustes['coordenadas'] ) ?? Lugares::diocesis( $nombre );
		$locales = self::locales( Eventos::cursillos( $desde ), $hoy, $nombre, $punto );
		$lista   = self::combinar( $nacionales, $locales );
		if ( $desde !== $hoy ) {
			foreach ( $lista as &$c ) {
				$c['ahora']   = $c['inicio'] <= $hoy && $hoy <= $c['fin'];
				$c['abierto'] = $c['propio'] && self::abierto( $c['inicio'], $c['fin'], $hoy );
			}
			unset( $c );
		}
		return $lista;
	}

	/**
	 * Cursillos de los eventos de esta web: siempre de la diócesis propia, sincronizados o creados a mano.
	 *
	 * @param array<int, array<string, mixed>> $eventos  id, titulo, inicio, fin, numero, tipo, lat, lng.
	 * @param array{0: float, 1: float}|null   $punto    Lugar de la diócesis en el globo.
	 * @return array<int, array<string, mixed>>
	 */
	public static function locales( array $eventos, string $hoy, string $diocesis, ?array $punto ): array {
		$lista = array();
		foreach ( $eventos as $e ) {
			$inicio = substr( (string) ( $e['inicio'] ?? '' ), 0, 10 );
			$fin    = substr( (string) ( $e['fin'] ?? '' ), 0, 10 );
			if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $inicio ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $fin ) ) {
				continue;
			}
			$numero = isset( $e['numero'] ) && is_numeric( $e['numero'] ) ? (int) $e['numero'] : null;
			if ( null === $numero && preg_match( '/n\s*[º°o\.]\s*(\d{1,4})/iu', (string) ( $e['titulo'] ?? '' ), $m ) ) {
				$numero = (int) $m[1];
			}
			$lugar   = isset( $e['lat'], $e['lng'] ) && is_numeric( $e['lat'] ) && is_numeric( $e['lng'] ) ? array( (float) $e['lat'], (float) $e['lng'] ) : $punto;
			$lista[] = array(
				'clave'    => 'e' . (int) $e['id'] . '-' . $inicio,
				'diocesis' => $diocesis,
				'numero'   => $numero,
				'tipo'     => (string) ( $e['tipo'] ?? '' ),
				'inicio'   => $inicio,
				'fin'      => $fin,
				'ahora'    => $inicio <= $hoy,
				'propio'   => true,
				'lat'      => $lugar ? $lugar[0] : null,
				'lng'      => $lugar ? $lugar[1] : null,
				'correo'   => '',
				'abierto'  => self::abierto( $inicio, $fin, $hoy ),
			);
		}
		return $lista;
	}

	/**
	 * Los de otras diócesis, del servicio nacional; los propios, de los eventos de la web.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function combinar( array $nacionales, array $locales ): array {
		$lista = array_merge( array_values( array_filter( $nacionales, static fn( array $c ): bool => ! $c['propio'] ) ), $locales );
		usort( $lista, static fn( array $a, array $b ): int => array( $a['inicio'], $a['diocesis'] ) <=> array( $b['inicio'], $b['diocesis'] ) );
		return $lista;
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
