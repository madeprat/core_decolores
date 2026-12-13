<?php
/**
 * Al desinstalar se borran todas las cartas, los ajustes de cada Cursillo y la tarea programada.
 *
 * @package DeColores\Palancas
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$cartas = get_posts(
	array(
		'post_type'        => 'decolores_carta',
		'post_status'      => 'any',
		'posts_per_page'   => -1,
		'fields'           => 'ids',
		'suppress_filters' => true,
	)
);
foreach ( $cartas as $id ) {
	wp_delete_post( (int) $id, true );
}
foreach ( array( '_decolores_palancas_participantes', '_decolores_palancas_codigo', '_decolores_palancas_abiertas' ) as $clave ) {
	delete_post_meta_by_key( $clave );
}
delete_option( 'decolores_palancas' );
wp_clear_scheduled_hook( 'decolores_palancas_borrar' );

global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_decolores\_palancas\_%' OR option_name LIKE '\_transient\_timeout\_decolores\_palancas\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
