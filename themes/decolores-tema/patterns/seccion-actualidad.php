<?php
/**
 * Title: Actualidad
 * Slug: decolores/seccion-actualidad
 * Categories: decolores
 * Post Types: page
 * Description: Próximas actividades del calendario y últimas noticias.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\enlace_pagina;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"actualidad","align":"full","className":"dc-seccion dc-crema","layout":{"type":"default"}} -->
<div id="actualidad" class="wp-block-group alignfull dc-seccion dc-crema"><!-- wp:group {"className":"dc-contenedor","layout":{"type":"default"}} -->
<div class="wp-block-group dc-contenedor"><!-- wp:paragraph {"className":"dc-etiqueta"} -->
<p class="dc-etiqueta"><?php esc_html_e( 'Actualidad', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Próximas actividades', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:decolores/proximas-actividades {"cantidad":3} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Últimas noticias', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":3,"displayPostContent":true,"excerptLength":22,"displayPostDate":true,"postLayout":"grid","columns":3,"displayFeaturedImage":true,"featuredImageSizeSlug":"medium_large","className":"dc-noticias"} /-->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( enlace_pagina( 'actualidad' ) ); ?>"><strong><?php esc_html_e( 'Todas las noticias →', 'decolores' ); ?></strong></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
