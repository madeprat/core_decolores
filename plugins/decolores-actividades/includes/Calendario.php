<?php
/**
 * Calendario de todos los Cursillos para suscribirse (Google Calendar, iPhone, Outlook)
 * y caché de las consultas de próximos Cursillos.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Calendario {

	public const PARAMETRO = 'decolores-calendario';
	private const CACHE_ICAL      = 'decolores_actividades_ical';
	private const CACHE_PROXIMOS  = 'decolores_actividades_proximos';
	private const MAX_PROXIMOS    = 10;

	public function __construct( private Ajustes $ajustes ) {}

	public function registrar(): void {
		add_action( 'parse_request', array( $this, 'servir' ) );
		foreach ( array( 'save_post_' . AlmacenTec::POST_TYPE, 'deleted_post', 'trashed_post', 'untrashed_post' ) as $gancho ) {
			add_action( $gancho, array( self::class, 'vaciar' ) );
		}
		add_action( 'update_option_' . Ajustes::OPCION, array( self::class, 'vaciar' ) );
	}

	/**
	 * Borra las cachés. Se llama al cambiar un evento, al sincronizar y al guardar los ajustes.
	 */
	public static function vaciar(): void {
		delete_transient( self::CACHE_ICAL );
		delete_transient( self::CACHE_PROXIMOS );
	}

	/**
	 * Dirección del calendario (https) y sus variantes para suscribirse.
	 *
	 * @return array{url: string, webcal: string, google: string}
	 */
	public static function enlaces(): array {
		$url    = add_query_arg( self::PARAMETRO, 'cursillos', home_url( '/' ) );
		$webcal = (string) preg_replace( '#^https?://#', 'webcal://', $url );
		return array(
			'url'    => $url,
			'webcal' => $webcal,
			'google' => 'https://calendar.google.com/calendar/render?cid=' . rawurlencode( $webcal ),
		);
	}

	/**
	 * Responde con el calendario cuando se pide ?decolores-calendario=cursillos.
	 */
	public function servir(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Lectura pública, sin efectos.
		if ( 'cursillos' !== sanitize_key( wp_unslash( $_GET[ self::PARAMETRO ] ?? '' ) ) ) {
			return;
		}

		$ics = get_transient( self::CACHE_ICAL );
		if ( ! is_string( $ics ) ) {
			$ics = Ical::generar( $this->eventos(), $this->nombre(), gmdate( 'Y-m-d H:i:s' ) );
			set_transient( self::CACHE_ICAL, $ics, 6 * HOUR_IN_SECONDS );
		}

		header( 'Content-Type: text/calendar; charset=utf-8' );
		header( 'Content-Disposition: inline; filename="cursillos.ics"' );
		header( 'Cache-Control: public, max-age=3600' );
		echo $ics; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Calendario iCal ya escapado por Ical.
		exit;
	}

	/**
	 * Identificadores de los próximos Cursillos publicados y no anulados, guardados en caché
	 * hasta que empieza el primero (como mucho 6 horas) o cambia algún evento.
	 *
	 * @return int[]
	 */
	public function proximos( int $cuantos, int $excluir = 0 ): array {
		if ( $cuantos + 1 > self::MAX_PROXIMOS ) {
			return array_slice( array_values( array_diff( $this->consultar_proximos( $cuantos + 1 ), array( $excluir ) ) ), 0, $cuantos );
		}
		$ids = get_transient( self::CACHE_PROXIMOS );
		if ( ! is_array( $ids ) ) {
			$ids      = $this->consultar_proximos( self::MAX_PROXIMOS );
			$duracion = 6 * HOUR_IN_SECONDS;
			if ( $ids ) {
				$inicio = strtotime( get_post_meta( $ids[0], '_EventStartDateUTC', true ) . ' UTC' );
				if ( $inicio ) {
					$duracion = max( MINUTE_IN_SECONDS, min( $duracion, $inicio - time() ) );
				}
			}
			set_transient( self::CACHE_PROXIMOS, $ids, $duracion );
		}
		return array_slice( array_values( array_diff( array_map( 'intval', $ids ), array( $excluir ) ) ), 0, $cuantos );
	}

	/**
	 * Próximas actividades publicadas y no anuladas que no son Cursillos.
	 *
	 * @return int[]
	 */
	public function proximas_actividades( int $cuantos, int $excluir = 0 ): array {
		$tax              = $this->tax_query();
		$tax[0]['operator'] = 'NOT IN';
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => AlmacenTec::POST_TYPE,
					'post_status'      => 'publish',
					'fields'           => 'ids',
					'posts_per_page'   => $cuantos,
					'post__not_in'     => $excluir ? array( $excluir ) : array(),
					'no_found_rows'    => true,
					'suppress_filters' => true,
					'tax_query'        => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						'inicio' => array(
							'key'     => '_EventStartDateUTC',
							'value'   => gmdate( 'Y-m-d H:i:s' ),
							'compare' => '>=',
							'type'    => 'DATETIME',
						),
						array(
							'relation' => 'OR',
							array(
								'key'     => '_tribe_events_status',
								'compare' => 'NOT EXISTS',
							),
							array(
								'key'     => '_tribe_events_status',
								'value'   => 'canceled',
								'compare' => '!=',
							),
						),
					),
					'orderby'          => 'inicio',
					'order'            => 'ASC',
				)
			)
		);
	}

	/**
	 * @return int[]
	 */
	private function consultar_proximos( int $cuantos ): array {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => AlmacenTec::POST_TYPE,
					'post_status'      => 'publish',
					'fields'           => 'ids',
					'posts_per_page'   => $cuantos,
					'no_found_rows'    => true,
					'suppress_filters' => true,
					'tax_query'        => $this->tax_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						'inicio' => array(
							'key'     => '_EventStartDateUTC',
							'value'   => gmdate( 'Y-m-d H:i:s' ),
							'compare' => '>=',
							'type'    => 'DATETIME',
						),
						array(
							'relation' => 'OR',
							array(
								'key'     => '_tribe_events_status',
								'compare' => 'NOT EXISTS',
							),
							array(
								'key'     => '_tribe_events_status',
								'value'   => 'canceled',
								'compare' => '!=',
							),
						),
					),
					'orderby'          => 'inicio',
					'order'            => 'ASC',
				)
			)
		);
	}

	/**
	 * Cursillos publicados desde hace 3 meses, anulados incluidos (se publican como cancelados).
	 *
	 * @return array<int,array<string,mixed>>
	 */
	private function eventos(): array {
		$ids = get_posts(
			array(
				'post_type'        => AlmacenTec::POST_TYPE,
				'post_status'      => 'publish',
				'fields'           => 'ids',
				'posts_per_page'   => 200,
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'tax_query'        => $this->tax_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					'inicio' => array(
						'key'     => '_EventStartDateUTC',
						'value'   => gmdate( 'Y-m-d H:i:s', strtotime( '-3 months' ) ),
						'compare' => '>=',
						'type'    => 'DATETIME',
					),
				),
				'orderby'          => 'inicio',
				'order'            => 'ASC',
			)
		);

		$host    = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$eventos = array();
		foreach ( $ids as $id ) {
			$id        = (int) $id;
			$clave     = (string) get_post_meta( $id, AlmacenTec::META_CLAVE, true );
			$lugar     = function_exists( 'tribe_get_venue' ) ? (string) tribe_get_venue( $id ) : '';
			$direccion = function_exists( 'tribe_get_full_address' ) && get_post_meta( $id, '_EventVenueID', true ) ? trim( wp_strip_all_tags( (string) tribe_get_full_address( $id ) ) ) : '';
			$eventos[] = array(
				'uid'         => ( $clave ? $clave : 'evento-' . $id ) . '@' . $host,
				'inicio'      => (string) get_post_meta( $id, '_EventStartDate', true ),
				'fin'         => (string) get_post_meta( $id, '_EventEndDate', true ),
				'inicio_utc'  => (string) get_post_meta( $id, '_EventStartDateUTC', true ),
				'fin_utc'     => (string) get_post_meta( $id, '_EventEndDateUTC', true ),
				'todo_dia'    => in_array( get_post_meta( $id, '_EventAllDay', true ), array( 'yes', '1', 1, true ), true ),
				'titulo'      => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
				'descripcion' => trim( wp_strip_all_tags( get_the_excerpt( $id ) ) . "\n" . get_permalink( $id ) ),
				'url'         => (string) get_permalink( $id ),
				'lugar'       => trim( $lugar . ( $direccion && $direccion !== $lugar ? ', ' . $direccion : '' ) ),
				'anulado'     => 'canceled' === get_post_meta( $id, '_tribe_events_status', true ),
			);
		}
		return $eventos;
	}

	private function nombre(): string {
		/* translators: %s: nombre del sitio */
		return sprintf( __( 'Cursillos · %s', 'decolores' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	}

	/**
	 * @return array<int,array<string,string>>
	 */
	private function tax_query(): array {
		return array(
			array(
				'taxonomy' => AlmacenTec::TAXONOMIA,
				'field'    => 'name',
				'terms'    => $this->ajustes->get( 'categoria' ),
			),
		);
	}
}
