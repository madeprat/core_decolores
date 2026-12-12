<?php
/**
 * Punto de entrada que The Events Calendar incluye en lugar de su plantilla de evento único.
 * Un tema puede sustituirlo con decolores/pagina-cursillo.php.
 *
 * @package DeColores\Actividades
 */

defined( 'ABSPATH' ) || exit;

$presentacion = \DeColores\Actividades\Presentacion::instancia();
if ( $presentacion ) {
	echo $presentacion->pagina( (int) get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput -- la plantilla escapa cada dato.
}
