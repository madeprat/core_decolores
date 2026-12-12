<?php
/**
 * Cuenta atrás hasta el inicio del Cursillo. Sin JavaScript muestra solo las fechas.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="decolores-cuenta" data-inicio="<?php echo esc_attr( $datos['inicio_iso'] ); ?>" data-fin="<?php echo esc_attr( $datos['fin_iso'] ); ?>" hidden>
	<p class="decolores-cuenta__titulo" data-texto-curso="<?php esc_attr_e( 'Está en marcha. ¡Reza por quienes lo viven!', 'decolores' ); ?>" data-texto-fin="<?php esc_attr_e( 'Ya se ha celebrado.', 'decolores' ); ?>"><?php esc_html_e( 'Faltan', 'decolores' ); ?></p>
	<div class="decolores-cuenta__cifras">
		<span><b data-u="d">0</b> <?php esc_html_e( 'días', 'decolores' ); ?></span>
		<span><b data-u="h">0</b> <?php esc_html_e( 'horas', 'decolores' ); ?></span>
		<span><b data-u="m">0</b> <?php esc_html_e( 'min', 'decolores' ); ?></span>
		<span><b data-u="s">0</b> <?php esc_html_e( 's', 'decolores' ); ?></span>
	</div>
</div>
