<?php
/**
 * Cursillos de la diócesis: los que tiene en sus eventos (The Events Calendar), sincronizados o creados a mano.
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Son los eventos publicados de la categoría de Cursillos de De Colores · Actividades (opción
 * decolores_actividades, clave categoria; «Cursillo» si no hay), no anulados. Así el globo muestra lo mismo que
 * la web, sincronice la diócesis con el servicio nacional o no. Solo lee.
 */
final class Eventos {

	private const TAXONOMIA = 'tribe_events_cat';

	/**
	 * @return array<int, array<string, mixed>> id, titulo, inicio, fin, numero, tipo, lat, lng.
	 */
	public static function cursillos( string $desde ): array {
		if ( ! post_type_exists( 'tribe_events' ) ) {
			return array();
		}
		$ajustes   = get_option( 'decolores_actividades' );
		$categoria = is_array( $ajustes ) && ! empty( $ajustes['categoria'] ) ? (string) $ajustes['categoria'] : 'Cursillo';

		$ids = get_posts(
			array(
				'post_type'        => 'tribe_events',
				'post_status'      => 'publish',
				'fields'           => 'ids',
				'posts_per_page'   => 100,
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'lang'             => '',
				'tax_query'        => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => self::TAXONOMIA,
						'field'    => 'name',
						'terms'    => $categoria,
					),
				),
				'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_EventEndDate',
						'value'   => $desde . ' 00:00:00',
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
			)
		);

		$vistos  = array();
		$eventos = array();
		foreach ( $ids as $id ) {
			$id = self::original( (int) $id );
			if ( isset( $vistos[ $id ] ) || 'publish' !== get_post_status( $id ) ) {
				continue;
			}
			$vistos[ $id ] = true;
			$recinto       = (int) get_post_meta( $id, '_EventVenueID', true );
			$eventos[]     = array(
				'id'     => $id,
				'titulo' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
				'inicio' => (string) get_post_meta( $id, '_EventStartDate', true ),
				'fin'    => (string) get_post_meta( $id, '_EventEndDate', true ),
				'numero' => (string) get_post_meta( $id, '_decolores_numero', true ),
				'tipo'   => (string) get_post_meta( $id, '_decolores_tipo', true ),
				// Solo si el recinto tiene coordenadas (las guarda The Events Calendar Pro); si no, las de la diócesis.
				'lat'    => $recinto ? get_post_meta( $recinto, '_VenueLat', true ) : '',
				'lng'    => $recinto ? get_post_meta( $recinto, '_VenueLng', true ) : '',
			);
		}
		return $eventos;
	}

	/**
	 * Con Polylang, cada idioma tiene su copia del evento: se cuenta una vez, la del idioma principal,
	 * para que las palancas de un Cursillo sean las mismas en todos los idiomas.
	 */
	private static function original( int $id ): int {
		if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
			$original = (int) pll_get_post( $id, (string) pll_default_language() );
			return $original > 0 ? $original : $id;
		}
		return $id;
	}
}
