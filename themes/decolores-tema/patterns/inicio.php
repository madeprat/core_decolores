<?php
/**
 * Title: Inicio (portada completa)
 * Slug: decolores/inicio
 * Categories: decolores
 * Post Types: page
 * Description: Portada de una sola página con todas las secciones: bienvenida, próximo Cursillo, actualidad, El Movimiento, Precursillo, Postcursillo, el Trípode y contacto.
 *
 * @package DeColores\Tema
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'bienvenida', 'proximo', 'actualidad', 'movimiento', 'precursillo', 'postcursillo', 'tripode', 'contacto' ) as $dc_seccion ) {
	include __DIR__ . '/seccion-' . $dc_seccion . '.php';
	echo "\n\n";
}
