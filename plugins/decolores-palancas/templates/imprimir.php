<?php
/**
 * Hoja para imprimir las cartas de un Cursillo: una página por participante.
 *
 * @package DeColores\Palancas
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$carta = static function ( array $c ): void {
	echo '<article class="carta">' . wp_kses( nl2br( esc_html( $c['texto'] ) ), array( 'br' => array() ) ) . '</article>';
};
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( sprintf( /* translators: %s: título del Cursillo */ __( 'Cartas de palanca · %s', 'decolores' ), $datos['titulo'] ) ); ?></title>
<style>
	body { margin: 0; font: 13pt/1.6 Georgia, "Times New Roman", serif; color: #1f2a37; background: #f3f4f6; }
	.barra { position: sticky; top: 0; padding: 12px 24px; background: #1e3663; color: #fff; font: 14px/1.4 system-ui, sans-serif; }
	.barra a, .barra button { margin-left: 12px; color: #fff; font: inherit; }
	.barra button { padding: 6px 14px; border: 0; border-radius: 999px; background: #c88a28; color: #1f2a37; font-weight: 600; cursor: pointer; }
	.hoja { max-width: 18cm; margin: 24px auto; padding: 1.6cm; background: #fff; }
	h1 { margin: 0 0 .2em; font-size: 22pt; color: #1e3663; }
	.sub { margin: 0 0 1.2em; color: #5b6675; font-size: 11pt; font-family: system-ui, sans-serif; }
	.carta { margin: 0 0 1em; padding: .9em 1.1em; border-left: 3px solid #c88a28; background: #fbf8ef; break-inside: avoid; }
	.vacia { color: #5b6675; font-style: italic; }
	@media print {
		body { background: #fff; }
		.barra { display: none; }
		.hoja { margin: 0; padding: 0; max-width: none; break-after: page; }
		.carta { background: none; }
	}
</style>
</head>
<body>
	<div class="barra">
		<?php echo esc_html( $datos['titulo'] ); ?>
		<button type="button" onclick="window.print()"><?php esc_html_e( 'Imprimir', 'decolores' ); ?></button>
		<a href="<?php echo esc_url( $datos['otra_forma'] ); ?>"><?php echo esc_html( $datos['repetir'] ? __( 'Poner las cartas para todos en una hoja aparte', 'decolores' ) : __( 'Repetir las cartas para todos en la hoja de cada participante', 'decolores' ) ); ?></a>
	</div>

	<?php if ( ! $datos['repetir'] && $datos['para_todos'] ) : ?>
		<section class="hoja">
			<h1><?php esc_html_e( 'Para todos los participantes', 'decolores' ); ?></h1>
			<p class="sub"><?php echo esc_html( $datos['titulo'] ); ?></p>
			<?php array_map( $carta, $datos['para_todos'] ); ?>
		</section>
	<?php endif; ?>

	<?php for ( $n = 1; $n <= $datos['participantes']; $n++ ) : ?>
		<?php $suyas = array_merge( $datos['por_numero'][ $n ] ?? array(), $datos['repetir'] ? $datos['para_todos'] : array() ); ?>
		<section class="hoja">
			<h1><?php echo esc_html( sprintf( /* translators: %d: número del participante */ __( 'Participante nº %d', 'decolores' ), $n ) ); ?></h1>
			<p class="sub"><?php echo esc_html( $datos['titulo'] ); ?></p>
			<?php if ( $suyas ) : ?>
				<?php array_map( $carta, $suyas ); ?>
			<?php else : ?>
				<p class="vacia"><?php esc_html_e( 'Sin cartas.', 'decolores' ); ?></p>
			<?php endif; ?>
		</section>
	<?php endfor; ?>
</body>
</html>
