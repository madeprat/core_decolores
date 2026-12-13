<?php
/**
 * Formas de inscribirse o de contactar que ofrece cada diócesis: formulario de la web, teléfono, WhatsApp,
 * correo y una indicación en persona (dirección y horario). Se eligen en Eventos → Inscripciones → Ajustes; el
 * teléfono, el WhatsApp y el correo son los de Eventos → De Colores. Sin enlace de WhatsApp, se usa el teléfono.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Cada canal es un botón o un texto. El teléfono llama en el móvil y en el ordenador copia el número
 * (assets/js/telefono.js); WhatsApp abre la aplicación en el móvil y WhatsApp Web en el ordenador.
 */
final class Canales {

	/**
	 * Canales activos con datos, por orden.
	 *
	 * @param string $asunto Texto para el mensaje de WhatsApp y el asunto del correo.
	 * @return array<int, array{tipo:string, texto:string, enlace:string}>
	 */
	public static function lista( string $asunto = '' ): array {
		$a     = Inscripciones::ajustes();
		$s     = Inscripciones::sitio();
		$lista = array();
		if ( $a['canal_telefono'] && '' !== $s['telefono'] && '' !== $s['tel_href'] ) {
			$lista[] = array(
				'tipo'   => 'telefono',
				'texto'  => '' !== $s['contacto_nombre']
					/* translators: 1: persona de contacto, 2: teléfono */
					? sprintf( __( 'Llamar a %1$s · %2$s', 'decolores' ), $s['contacto_nombre'], $s['telefono'] )
					/* translators: %s: teléfono */
					: sprintf( __( 'Llamar al %s', 'decolores' ), $s['telefono'] ),
				'enlace' => $s['tel_href'],
			);
		}
		$whatsapp = '' !== $s['whatsapp'] ? $s['whatsapp'] : Reglas::whatsapp_de_telefono( $s['telefono'], $a['prefijo'] );
		if ( $a['canal_whatsapp'] && '' !== $whatsapp ) {
			$enlace = $whatsapp;
			if ( '' !== $asunto && ! str_contains( $enlace, 'text=' ) ) {
				/* translators: %s: Cursillo */
				$enlace = add_query_arg( 'text', rawurlencode( sprintf( __( 'Hola, quiero información para inscribirme en el %s.', 'decolores' ), $asunto ) ), $enlace );
			}
			$lista[] = array( 'tipo' => 'whatsapp', 'texto' => __( 'Escribir por WhatsApp', 'decolores' ), 'enlace' => $enlace );
		}
		if ( $a['canal_correo'] && is_email( $s['email'] ) ) {
			/* translators: %s: Cursillo */
			$tema    = '' !== $asunto ? sprintf( __( 'Inscripción: %s', 'decolores' ), $asunto ) : __( 'Inscripción en un Cursillo', 'decolores' );
			$lista[] = array( 'tipo' => 'correo', 'texto' => __( 'Escribir un correo', 'decolores' ), 'enlace' => 'mailto:' . antispambot( $s['email'] ) . '?subject=' . rawurlencode( $tema ) );
		}
		if ( '' !== trim( $a['presencial'] ) ) {
			$lista[] = array( 'tipo' => 'presencial', 'texto' => $a['presencial'], 'enlace' => '' );
		}
		return $lista;
	}

	/**
	 * Botones y textos de los canales. $principal: el primer botón va relleno.
	 *
	 * @param array<int, array{tipo:string, texto:string, enlace:string}> $canales Canales.
	 */
	public static function html( array $canales, bool $principal = false ): string {
		wp_enqueue_script( 'decolores-telefono' );
		$html = '';
		foreach ( $canales as $i => $c ) {
			if ( 'presencial' === $c['tipo'] ) {
				$html .= '<p class="di-canal di-canal--presencial"><strong>' . esc_html__( 'En persona:', 'decolores' ) . '</strong> ' . nl2br( esc_html( $c['texto'] ) ) . '</p>';
				continue;
			}
			$clase = 'di-canal di-canal--' . $c['tipo'] . ( $principal && 0 === $i ? ' is-principal' : '' );
			$extra = 'whatsapp' === $c['tipo'] ? ' target="_blank" rel="noopener"' : '';
			$titulo = 'telefono' === $c['tipo'] ? ' data-copiar="' . esc_attr__( 'En el ordenador, copia el número', 'decolores' ) . '"' : '';
			$html .= '<a class="' . esc_attr( $clase ) . '" href="' . esc_url( $c['enlace'], array( 'tel', 'mailto', 'https', 'http' ) ) . '"' . $extra . $titulo . '>' . esc_html( $c['texto'] ) . '</a>';
		}
		return $html;
	}
}
