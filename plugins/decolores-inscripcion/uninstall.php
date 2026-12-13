<?php
/**
 * Al desinstalar se borran todas las inscripciones, los ajustes y la tarea programada.
 *
 * @package DeColores\Inscripcion
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$inscripciones = get_posts(
	array(
		'post_type'        => 'decolores_inscripcion',
		'post_status'      => 'any',
		'posts_per_page'   => -1,
		'fields'           => 'ids',
		'suppress_filters' => true,
	)
);
foreach ( $inscripciones as $id ) {
	wp_delete_post( (int) $id, true );
}
delete_option( 'decolores_inscripcion' );
wp_clear_scheduled_hook( 'decolores_inscripcion_borrar' );

global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_decolores\_inscripcion\_%' OR option_name LIKE '\_transient\_timeout\_decolores\_inscripcion\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
