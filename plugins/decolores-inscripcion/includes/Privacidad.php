<?php
/**
 * Protección de datos: el texto que acepta quien se inscribe, el texto para la política de privacidad y las
 * herramientas de WordPress para exportar o borrar los datos de una persona por su correo.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Apuntarse a un Cursillo dice algo de las creencias de quien lo hace (categoría especial de datos, art. 9 del
 * RGPD): por eso la base es el consentimiento expreso, con casilla sin marcar, y la información básica va junto
 * al formulario.
 */
final class Privacidad {

	public static function registrar(): void {
		add_action( 'admin_init', array( self::class, 'texto_politica' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( self::class, 'exportadores' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( self::class, 'borradores' ) );
	}

	/**
	 * Responsable del tratamiento, con los datos de la diócesis.
	 */
	public static function responsable(): string {
		$propio = Inscripciones::ajustes()['responsable'];
		if ( '' !== $propio ) {
			return $propio;
		}
		/* translators: %s: nombre de la diócesis */
		return sprintf( __( 'Secretariado de Cursillos de Cristiandad · Diócesis de %s', 'decolores' ), Inscripciones::sitio()['diocesis'] );
	}

	/**
	 * Información básica que se enseña junto al formulario (primera capa).
	 *
	 * @return array<int, array{0:string, 1:string}> Título y texto de cada línea.
	 */
	public static function informacion(): array {
		$a      = Inscripciones::ajustes();
		$correo = Inscripciones::correo_aviso();
		return array(
			array( __( 'Responsable', 'decolores' ), self::responsable() ),
			array( __( 'Para qué', 'decolores' ), __( 'Ponernos en contacto contigo y gestionar tu inscripción en el Cursillo. Nada más: no enviamos publicidad.', 'decolores' ) ),
			array( __( 'Por qué podemos', 'decolores' ), __( 'Porque nos das tu consentimiento. Puedes retirarlo cuando quieras.', 'decolores' ) ),
			array( __( 'Quién lo ve', 'decolores' ), __( 'Solo el Secretariado. No se cede a nadie.', 'decolores' ) ),
			/* translators: 1: días, 2: meses */
			array( __( 'Hasta cuándo', 'decolores' ), sprintf( __( 'Se borra solo %1$d días después del Cursillo, o a los %2$d meses si no eliges fecha.', 'decolores' ), $a['dias'], $a['meses'] ) ),
			/* translators: %s: correo del Secretariado */
			array( __( 'Tus derechos', 'decolores' ), sprintf( __( 'Ver, corregir o borrar tus datos, o retirar el consentimiento: escribe a %s.', 'decolores' ), $correo ) ),
		);
	}

	/**
	 * Texto de la casilla. Su huella se guarda con cada inscripción como prueba del consentimiento.
	 */
	public static function texto_consentimiento(): string {
		return __( 'He leído la información sobre protección de datos y doy mi consentimiento para que el Secretariado use estos datos para ponerse en contacto conmigo y gestionar mi inscripción.', 'decolores' );
	}

	public static function texto_politica(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		$a = Inscripciones::ajustes();
		wp_add_privacy_policy_content(
			__( 'De Colores · Inscripción', 'decolores' ),
			'<p>' . esc_html__( 'Cuando alguien se inscribe en un Cursillo se guardan su nombre, su teléfono, su correo si lo escribe, cómo y cuándo prefiere que le llamemos, cómo nos ha conocido y su comentario si lo escribe. No se guarda su dirección IP. La base es su consentimiento expreso, porque la inscripción revela sus creencias religiosas.', 'decolores' ) . '</p>'
			/* translators: 1: días, 2: meses */
			. '<p>' . esc_html( sprintf( __( 'Solo los administradores de la web lo ven. Se borra solo %1$d días después del Cursillo, o a los %2$d meses si no se eligió fecha. Al recibir una inscripción se avisa al Secretariado por correo y, si la persona dio su correo, se le envía un acuse.', 'decolores' ), $a['dias'], $a['meses'] ) ) . '</p>'
		);
	}

	/**
	 * @param array<string,mixed> $lista Exportadores.
	 * @return array<string,mixed>
	 */
	public static function exportadores( array $lista ): array {
		$lista['decolores-inscripcion'] = array(
			'exporter_friendly_name' => __( 'Inscripciones a los Cursillos', 'decolores' ),
			'callback'               => array( self::class, 'exportar' ),
		);
		return $lista;
	}

	/**
	 * @param array<string,mixed> $lista Borradores.
	 * @return array<string,mixed>
	 */
	public static function borradores( array $lista ): array {
		$lista['decolores-inscripcion'] = array(
			'eraser_friendly_name' => __( 'Inscripciones a los Cursillos', 'decolores' ),
			'callback'             => array( self::class, 'borrar' ),
		);
		return $lista;
	}

	/**
	 * @return int[]
	 */
	private static function de_correo( string $correo ): array {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => Inscripciones::TIPO,
					'post_status'      => 'any',
					'posts_per_page'   => 100,
					'fields'           => 'ids',
					'suppress_filters' => true,
					'meta_key'         => Inscripciones::META_CORREO, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'       => strtolower( trim( $correo ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				)
			)
		);
	}

	/**
	 * @return array{data: array<int,mixed>, done: bool}
	 */
	public static function exportar( string $correo, int $pagina = 1 ): array {
		$datos = array();
		foreach ( self::de_correo( $correo ) as $id ) {
			$p       = get_post( $id );
			$datos[] = array(
				'group_id'    => 'decolores-inscripcion',
				'group_label' => __( 'Inscripciones a los Cursillos', 'decolores' ),
				'item_id'     => 'inscripcion-' . $id,
				'data'        => array(
					array( 'name' => __( 'Cursillo', 'decolores' ), 'value' => Inscripciones::nombre_cursillo( (int) ( $p->post_parent ?? 0 ) ) ),
					array( 'name' => __( 'Nombre', 'decolores' ), 'value' => (string) ( $p->post_title ?? '' ) ),
					array( 'name' => __( 'Teléfono', 'decolores' ), 'value' => (string) get_post_meta( $id, Inscripciones::META_TELEFONO, true ) ),
					array( 'name' => __( 'Correo', 'decolores' ), 'value' => (string) get_post_meta( $id, Inscripciones::META_CORREO, true ) ),
					array( 'name' => __( 'Comentario', 'decolores' ), 'value' => (string) ( $p->post_content ?? '' ) ),
					array( 'name' => __( 'Fecha', 'decolores' ), 'value' => (string) ( $p->post_date ?? '' ) ),
				),
			);
		}
		return array( 'data' => $datos, 'done' => true );
	}

	/**
	 * @return array{items_removed: bool, items_retained: bool, messages: string[], done: bool}
	 */
	public static function borrar( string $correo, int $pagina = 1 ): array {
		$ids = self::de_correo( $correo );
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
		return array( 'items_removed' => (bool) $ids, 'items_retained' => false, 'messages' => array(), 'done' => true );
	}
}
