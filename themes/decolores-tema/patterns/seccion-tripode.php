<?php
/**
 * Title: El Trípode
 * Slug: decolores/seccion-tripode
 * Categories: decolores
 * Post Types: page
 * Description: «El trípode que sustenta la fe»: oración, formación y acción.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\enlace_pagina;

defined( 'ABSPATH' ) || exit;

$dc_iconos = array(
	'oracion'   => '<path d="M12 3v6M9 6h6"/><path d="M7 21v-6a5 5 0 0 1 10 0v6"/><path d="M5 21h14"/>',
	'formacion' => '<path d="M3 5h7a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H3z"/><path d="M21 5h-7a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h7z"/>',
	'accion'    => '<path d="M7 11V6a2 2 0 0 1 4 0v4"/><path d="M11 10V5a2 2 0 0 1 4 0v5"/><path d="M15 10V7a2 2 0 0 1 4 0v6a7 7 0 0 1-7 7h-1a6 6 0 0 1-5-3l-2.5-4a2 2 0 0 1 3.4-2L7 13"/>',
);
$dc_tarjeta = static function ( string $clave, string $titulo, string $texto ) use ( $dc_iconos ): void {
	?>
<!-- wp:group {"className":"dc-tarjeta","layout":{"type":"default"}} -->
<div class="wp-block-group dc-tarjeta"><!-- wp:html -->
<div class="dc-icono" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?php echo $dc_iconos[ $clave ]; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo del tema. ?></svg></div>
<!-- /wp:html -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( enlace_pagina( $clave ) ); ?>"><?php echo esc_html( $titulo ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $texto ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
};
?>
<!-- wp:group {"anchor":"tripode","align":"full","className":"dc-seccion dc-celeste dc-tripode dc-centrado","layout":{"type":"default"}} -->
<div id="tripode" class="wp-block-group alignfull dc-seccion dc-celeste dc-tripode dc-centrado"><!-- wp:group {"className":"dc-contenedor","layout":{"type":"default"}} -->
<div class="wp-block-group dc-contenedor"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'El trípode que sustenta la fe', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"dc-serif"} -->
<p class="dc-serif"><?php esc_html_e( 'Si la fe no se alimenta se va apagando poco a poco.', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"dc-tarjetas"} -->
<div class="wp-block-columns dc-tarjetas"><!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'oracion', __( 'Oración', 'decolores' ), __( 'Cultiva tu relación personal con Dios.', 'decolores' ) ); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'formacion', __( 'Formación', 'decolores' ), __( 'Profundiza en tu fe.', 'decolores' ) ); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'accion', __( 'Acción', 'decolores' ), __( 'Lleva el Evangelio a tus ambientes.', 'decolores' ) ); ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
