<?php
/**
 * Al desinstalar se borran todas las palancas, los ajustes, la caché y la tarea programada.
 *
 * @package DeColores\Mundo
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$palancas = get_posts(
	array(
		'post_type'        => 'decolores_palanca',
		'post_status'      => 'any',
		'posts_per_page'   => -1,
		'fields'           => 'ids',
		'suppress_filters' => true,
	)
);
foreach ( $palancas as $id ) {
	wp_delete_post( (int) $id, true );
}
delete_option( 'decolores_mundo' );
delete_transient( 'decolores_mundo_resumen' );
wp_clear_scheduled_hook( 'decolores_mundo_borrar' );

global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_decolores\_mundo\_%' OR option_name LIKE '\_transient\_timeout\_decolores\_mundo\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
