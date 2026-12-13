<?php
/**
 * Title: Inicio (portada completa)
 * Slug: decolores/inicio
 * Categories: decolores
 * Post Types: page
 * Description: Portada de una sola página con todas las secciones: bienvenida, próximo Cursillo, El Movimiento, El Cursillo, Después del Cursillo, el Trípode y actualidad. El contacto va en el pie de la web.
 *
 * @package DeColores\Tema
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'bienvenida', 'proximo', 'movimiento', 'precursillo', 'postcursillo', 'tripode', 'actualidad' ) as $dc_seccion ) {
	include __DIR__ . '/seccion-' . $dc_seccion . '.php';
	echo "\n\n";
}
