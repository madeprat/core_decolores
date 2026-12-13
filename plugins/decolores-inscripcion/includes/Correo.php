<?php
/**
 * Los dos correos de una inscripción: el aviso al Secretariado y el acuse a la persona.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * El aviso al Secretariado no lleva datos personales (salvo que se pida en los ajustes): un correo se queda
 * en los buzones y no se borra con la inscripción. Lleva el enlace al panel, donde están el teléfono y los
 * botones para llamar o escribir.
 */
final class Correo {

	public static function aviso( int $id ): void {
		$p        = get_post( $id );
		$cursillo = (int) ( $p->post_parent ?? 0 );
		$nombre   = Inscripciones::nombre_cursillo( $cursillo );
		$enlace   = admin_url( 'edit.php?post_type=tribe_events&page=' . Panel::PAGINA );
		/* translators: %s: Cursillo */
		$asunto = sprintf( __( 'Nueva inscripción: %s', 'decolores' ), $nombre );
		$lineas = array(
			/* translators: %s: Cursillo */
			sprintf( __( 'Alguien se ha inscrito en: %s.', 'decolores' ), $nombre ),
			'',
		);
		if ( Inscripciones::ajustes()['datos_en_aviso'] ) {
			$lineas[] = __( 'Nombre:', 'decolores' ) . ' ' . (string) ( $p->post_title ?? '' );
			$lineas[] = __( 'Teléfono:', 'decolores' ) . ' ' . (string) get_post_meta( $id, Inscripciones::META_TELEFONO, true );
			$lineas[] = '';
		}
		$lineas[] = __( 'Cuanto antes se le llame, mejor. Sus datos y los botones para llamar o escribir por WhatsApp están en:', 'decolores' );
		$lineas[] = $enlace;
		wp_mail( Inscripciones::correo_aviso(), $asunto, implode( "\n", $lineas ) );
	}

	/**
	 * Acuse a la persona, solo si dejó su correo. Sin publicidad ni enlaces de seguimiento.
	 */
	public static function acuse( int $id ): void {
		$correo = (string) get_post_meta( $id, Inscripciones::META_CORREO, true );
		if ( ! is_email( $correo ) ) {
			return;
		}
		$p        = get_post( $id );
		$cursillo = (int) ( $p->post_parent ?? 0 );
		$sitio    = Inscripciones::sitio();
		$como     = array(
			'llamada'  => __( 'por teléfono', 'decolores' ),
			'whatsapp' => __( 'por WhatsApp', 'decolores' ),
			'correo'   => __( 'por correo', 'decolores' ),
		);
		$contacto = (string) get_post_meta( $id, Inscripciones::META_CONTACTO, true );
		$lineas   = array(
			/* translators: %s: nombre de la persona */
			sprintf( __( 'Hola, %s:', 'decolores' ), (string) ( $p->post_title ?? '' ) ),
			'',
			$cursillo
				/* translators: %s: Cursillo */
				? sprintf( __( 'Hemos recibido tu inscripción para el %s. ¡Gracias!', 'decolores' ), Inscripciones::nombre_cursillo( $cursillo ) )
				: __( 'Hemos recibido tu petición de información sobre los próximos Cursillos. ¡Gracias!', 'decolores' ),
			/* translators: %s: «por teléfono», «por WhatsApp» o «por correo» */
			sprintf( __( 'En los próximos días nos pondremos en contacto contigo %s para resolver tus dudas y confirmar tu plaza.', 'decolores' ), $como[ $contacto ] ?? $como['llamada'] ),
		);
		if ( '' !== $sitio['telefono'] && Inscripciones::ajustes()['canal_telefono'] ) {
			$lineas[] = '';
			/* translators: %s: teléfono */
			$lineas[] = sprintf( __( 'Si prefieres adelantarte, puedes llamarnos al %s.', 'decolores' ), $sitio['telefono'] );
		}
		$lineas[] = '';
		$lineas[] = __( 'Si no has sido tú o quieres que borremos tus datos, responde a este correo.', 'decolores' );
		$lineas[] = '';
		$lineas[] = Privacidad::responsable();
		$lineas[] = __( 'De Colores', 'decolores' );

		$cabeceras = array();
		$responder = Inscripciones::correo_aviso();
		if ( is_email( $responder ) ) {
			$cabeceras[] = 'Reply-To: ' . $responder;
		}
		/* translators: %s: nombre de la diócesis */
		wp_mail( $correo, sprintf( __( 'Tu inscripción en los Cursillos de %s', 'decolores' ), $sitio['diocesis'] ), implode( "\n", $lineas ), $cabeceras );
	}
}
