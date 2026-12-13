<?php
/**
 * Contenedor de «El mundo está de Cursillo». Un tema puede sustituirla con decolores/mundo-de-cursillo.php.
 *
 * @package DeColores\Mundo
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="decolores-mundo" data-mundo="<?php echo esc_attr( (string) wp_json_encode( $datos ) ); ?>">
	<noscript><p class="dm-aviso"><?php esc_html_e( 'Activa JavaScript para ver el globo.', 'decolores' ); ?></p></noscript>
</section>
