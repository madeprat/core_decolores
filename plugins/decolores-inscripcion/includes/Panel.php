<?php
/**
 * Eventos → Inscripciones: seguimiento de cada persona hasta confirmar su plaza, descarga para la Intendencia
 * y ajustes.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Solo para administradores (capacidad cambiable con el filtro decolores_inscripcion_capacidad). Cada acción
 * lleva su nonce.
 */
final class Panel {

	public const PAGINA = 'decolores-inscripcion';

	public function registrar(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'wp_dashboard_setup', array( $this, 'escritorio' ) );
		foreach ( array( 'estado', 'borrar', 'csv', 'ajustes', 'pagina' ) as $accion ) {
			add_action( 'admin_post_decolores_inscripcion_' . $accion, array( $this, $accion ) );
		}
	}

	public static function capacidad(): string {
		return (string) apply_filters( 'decolores_inscripcion_capacidad', 'manage_options' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}

	public function menu(): void {
		$nuevas = current_user_can( self::capacidad() ) ? Inscripciones::nuevas() : 0;
		$burbuja = $nuevas ? ' <span class="awaiting-mod">' . (int) $nuevas . '</span>' : '';
		add_submenu_page( 'edit.php?post_type=tribe_events', __( 'Inscripciones', 'decolores' ), __( 'Inscripciones', 'decolores' ) . $burbuja, self::capacidad(), self::PAGINA, array( $this, 'pantalla' ) );
	}

	public function escritorio(): void {
		if ( ! current_user_can( self::capacidad() ) ) {
			return;
		}
		wp_add_dashboard_widget(
			'decolores_inscripcion',
			__( 'Inscripciones a los Cursillos', 'decolores' ),
			static function (): void {
				$nuevas = Inscripciones::nuevas();
				echo '<p>' . esc_html(
					$nuevas
						/* translators: %d: número de inscripciones */
						? sprintf( _n( '%d inscripción nueva sin atender. Cuanto antes se llame, mejor.', '%d inscripciones nuevas sin atender. Cuanto antes se llame, mejor.', $nuevas, 'decolores' ), $nuevas )
						: __( 'No hay inscripciones nuevas sin atender.', 'decolores' )
				) . '</p>';
				echo '<p><a class="button button-primary" href="' . esc_url( self::url() ) . '">' . esc_html__( 'Ver las inscripciones', 'decolores' ) . '</a></p>';
			}
		);
	}

	private static function url( array $args = array() ): string {
		return add_query_arg( array_merge( array( 'post_type' => 'tribe_events', 'page' => self::PAGINA ), $args ), admin_url( 'edit.php' ) );
	}

	private function permiso( string $accion ): void {
		if ( ! current_user_can( self::capacidad() ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( 'decolores_inscripcion_' . $accion );
	}

	private function volver( string $aviso, array $args = array() ): void {
		wp_safe_redirect( self::url( array_merge( $args, array( 'aviso' => $aviso ) ) ) );
		exit;
	}

	public function estado(): void {
		$this->permiso( 'estado' );
		$id     = absint( $_POST['id'] ?? 0 );
		$estado = sanitize_key( wp_unslash( (string) ( $_POST['estado'] ?? '' ) ) );
		if ( $id && Inscripciones::es_inscripcion( $id ) && in_array( $estado, Reglas::ESTADOS, true ) ) {
			update_post_meta( $id, Inscripciones::META_ESTADO, $estado );
		}
		$this->volver( 'estado', array( 'cursillo' => sanitize_text_field( wp_unslash( (string) ( $_POST['filtro'] ?? '' ) ) ) ) );
	}

	public function borrar(): void {
		$this->permiso( 'borrar' );
		$id = absint( $_POST['id'] ?? 0 );
		if ( $id && Inscripciones::es_inscripcion( $id ) ) {
			wp_delete_post( $id, true );
		}
		$this->volver( 'borrada', array( 'cursillo' => sanitize_text_field( wp_unslash( (string) ( $_POST['filtro'] ?? '' ) ) ) ) );
	}

	public function ajustes(): void {
		$this->permiso( 'ajustes' );
		$aviso = sanitize_email( wp_unslash( (string) ( $_POST['aviso'] ?? '' ) ) );
		update_option(
			Inscripciones::OPCION,
			array(
				'aviso'          => is_email( $aviso ) ? $aviso : '',
				'datos_en_aviso' => ! empty( $_POST['datos_en_aviso'] ),
				'dias'           => max( 1, min( 365, absint( $_POST['dias'] ?? 30 ) ) ),
				'meses'          => max( 1, min( 24, absint( $_POST['meses'] ?? 6 ) ) ),
				'prefijo'        => substr( (string) preg_replace( '/\D/', '', wp_unslash( (string) ( $_POST['prefijo'] ?? '34' ) ) ), 0, 4 ),
				'responsable'    => mb_substr( sanitize_text_field( wp_unslash( (string) ( $_POST['responsable'] ?? '' ) ) ), 0, 160 ),
				'canal_formulario' => ! empty( $_POST['canal_formulario'] ),
				'canal_telefono'   => ! empty( $_POST['canal_telefono'] ),
				'canal_whatsapp'   => ! empty( $_POST['canal_whatsapp'] ),
				'canal_correo'     => ! empty( $_POST['canal_correo'] ),
				'presencial'       => mb_substr( sanitize_textarea_field( wp_unslash( (string) ( $_POST['presencial'] ?? '' ) ) ), 0, 300 ),
			),
			false
		);
		$this->volver( 'ajustes' );
	}

	public function pagina(): void {
		$this->permiso( 'pagina' );
		set_transient( 'decolores_inscripcion_pagina_' . get_current_user_id(), Pagina::hacer(), 5 * MINUTE_IN_SECONDS );
		$this->volver( 'pagina' );
	}

	/**
	 * Inscripciones del filtro: '' todas, '0' sin fecha, o el id de un Cursillo.
	 *
	 * @return \WP_Post[]
	 */
	private static function filtradas( string $filtro ): array {
		return '' === $filtro ? Inscripciones::todas() : Inscripciones::todas( (int) $filtro );
	}

	/**
	 * Descarga para preparar el Cursillo (Intendencia). Solo las que tienen la plaza confirmada, si se pide.
	 */
	public function csv(): void {
		$this->permiso( 'csv' );
		$filtro     = sanitize_text_field( wp_unslash( (string) ( $_POST['filtro'] ?? '' ) ) );
		$confirmada = ! empty( $_POST['confirmadas'] );
		$t          = Formulario::textos_opciones();
		$filas      = array( array( __( 'Cursillo', 'decolores' ), __( 'Nombre', 'decolores' ), __( 'Teléfono', 'decolores' ), __( 'Correo', 'decolores' ), __( 'Estado', 'decolores' ), __( 'Comentario', 'decolores' ), __( 'Fecha', 'decolores' ) ) );
		foreach ( self::filtradas( $filtro ) as $p ) {
			$estado = (string) get_post_meta( $p->ID, Inscripciones::META_ESTADO, true );
			if ( $confirmada && 'confirmada' !== $estado ) {
				continue;
			}
			$filas[] = array(
				Inscripciones::nombre_cursillo( (int) $p->post_parent ),
				$p->post_title,
				(string) get_post_meta( $p->ID, Inscripciones::META_TELEFONO, true ),
				(string) get_post_meta( $p->ID, Inscripciones::META_CORREO, true ),
				$t['estado'][ $estado ] ?? $estado,
				$p->post_content,
				$p->post_date,
			);
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="inscripciones-' . gmdate( 'Y-m-d' ) . '.csv"' );
		echo "\xEF\xBB\xBF"; // phpcs:ignore WordPress.Security.EscapeOutput -- marca UTF-8 para Excel.
		foreach ( $filas as $f ) {
			echo implode( ';', array_map( array( Reglas::class, 'celda_csv' ), array_map( 'strval', $f ) ) ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- CSV, cada celda entrecomillada.
		}
		exit;
	}

	private static function campo_oculto( string $accion, string $filtro, int $id = 0 ): void {
		echo '<input type="hidden" name="action" value="decolores_inscripcion_' . esc_attr( $accion ) . '">';
		echo '<input type="hidden" name="filtro" value="' . esc_attr( $filtro ) . '">';
		if ( $id ) {
			echo '<input type="hidden" name="id" value="' . (int) $id . '">';
		}
		wp_nonce_field( 'decolores_inscripcion_' . $accion );
	}

	public function pantalla(): void {
		if ( ! current_user_can( self::capacidad() ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ) );
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$filtro = isset( $_GET['cursillo'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['cursillo'] ) ) : '';
		$aviso  = isset( $_GET['aviso'] ) ? sanitize_key( wp_unslash( (string) $_GET['aviso'] ) ) : '';
		// phpcs:enable
		$t        = Formulario::textos_opciones();
		$lista    = self::filtradas( $filtro );
		$embudo   = Reglas::embudo( array_map( static fn( \WP_Post $p ): string => (string) get_post_meta( $p->ID, Inscripciones::META_ESTADO, true ), $lista ) );
		$ajustes  = Inscripciones::ajustes();
		$cursillos = array();
		foreach ( Inscripciones::cursillos() as $c ) {
			$cursillos[ (string) $c->ID ] = Inscripciones::nombre_cursillo( $c->ID );
		}
		foreach ( Inscripciones::todas() as $p ) {
			if ( $p->post_parent && ! isset( $cursillos[ (string) $p->post_parent ] ) ) {
				$cursillos[ (string) $p->post_parent ] = Inscripciones::nombre_cursillo( (int) $p->post_parent );
			}
		}
		$origenes = array();
		foreach ( $lista as $p ) {
			$o = (string) get_post_meta( $p->ID, Inscripciones::META_ORIGEN, true );
			if ( '' !== $o ) {
				$origenes[ $o ] = ( $origenes[ $o ] ?? 0 ) + 1;
			}
		}
		arsort( $origenes );
		$avisos = array(
			'estado'  => __( 'Estado guardado.', 'decolores' ),
			'borrada' => __( 'Inscripción borrada.', 'decolores' ),
			'ajustes' => __( 'Ajustes guardados.', 'decolores' ),
		);
		?>
		<div class="wrap decolores-inscripcion-panel">
			<h1><?php esc_html_e( 'Inscripciones a los Cursillos', 'decolores' ); ?></h1>
			<?php if ( isset( $avisos[ $aviso ] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $avisos[ $aviso ] ); ?></p></div>
			<?php endif; ?>
			<?php
			$lineas = get_transient( 'decolores_inscripcion_pagina_' . get_current_user_id() );
			if ( 'pagina' === $aviso && is_array( $lineas ) ) {
				delete_transient( 'decolores_inscripcion_pagina_' . get_current_user_id() );
				echo '<div class="notice notice-success is-dismissible"><p>' . implode( '<br>', array_map( 'esc_html', $lineas ) ) . '</p></div>';
			}
			?>
			<p><?php esc_html_e( 'Cada persona que se inscribe espera una llamada. Llama o escribe por el medio que prefiere, cambia el estado a «Contactada» y, cuando reserve su plaza, a «Plaza confirmada». Los datos se borran solos al terminar el plazo.', 'decolores' ); ?></p>

			<style>
				.decolores-inscripcion-panel .di-embudo { display: flex; flex-wrap: wrap; gap: 12px; margin: 16px 0; }
				.decolores-inscripcion-panel .di-embudo div { min-width: 150px; padding: 12px 16px; border: 1px solid #dcdcde; border-left: 4px solid #1e3663; border-radius: 6px; background: #fff; }
				.decolores-inscripcion-panel .di-embudo strong { display: block; font-size: 26px; line-height: 1.2; }
				.decolores-inscripcion-panel .di-embudo .is-nueva { border-left-color: #c88a28; }
				.decolores-inscripcion-panel .di-embudo .is-confirmada { border-left-color: #327a4e; }
				.decolores-inscripcion-panel .di-embudo .is-no_sigue { border-left-color: #8c8f94; }
				.decolores-inscripcion-panel td form { display: inline-flex; gap: 4px; align-items: center; margin: 0; }
				.decolores-inscripcion-panel .di-fila-nueva { background: #fff8e8; }
				.decolores-inscripcion-panel .di-acciones a { margin-right: 6px; }
			</style>

			<form method="get" style="margin:12px 0">
				<input type="hidden" name="post_type" value="tribe_events">
				<input type="hidden" name="page" value="<?php echo esc_attr( self::PAGINA ); ?>">
				<label for="di-filtro"><strong><?php esc_html_e( 'Cursillo:', 'decolores' ); ?></strong></label>
				<select id="di-filtro" name="cursillo" onchange="this.form.submit()">
					<option value=""><?php esc_html_e( 'Todos', 'decolores' ); ?></option>
					<?php foreach ( $cursillos as $id => $nombre ) : ?>
						<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $filtro, $id ); ?>><?php echo esc_html( $nombre ); ?></option>
					<?php endforeach; ?>
					<option value="0" <?php selected( $filtro, '0' ); ?>><?php esc_html_e( 'Sin fecha elegida', 'decolores' ); ?></option>
				</select>
				<noscript><?php submit_button( __( 'Ver', 'decolores' ), 'secondary', '', false ); ?></noscript>
			</form>

			<div class="di-embudo">
				<?php foreach ( $embudo as $estado => $n ) : ?>
					<div class="is-<?php echo esc_attr( $estado ); ?>"><strong><?php echo (int) $n; ?></strong><?php echo esc_html( $t['estado'][ $estado ] ); ?></div>
				<?php endforeach; ?>
			</div>

			<?php if ( ! $lista ) : ?>
				<p><?php esc_html_e( 'Todavía no hay inscripciones.', 'decolores' ); ?></p>
			<?php else : ?>
				<table class="widefat striped">
					<thead><tr>
						<th><?php esc_html_e( 'Recibida', 'decolores' ); ?></th>
						<th><?php esc_html_e( 'Persona', 'decolores' ); ?></th>
						<th><?php esc_html_e( 'Prefiere', 'decolores' ); ?></th>
						<th><?php esc_html_e( 'Cursillo', 'decolores' ); ?></th>
						<th><?php esc_html_e( 'Comentario', 'decolores' ); ?></th>
						<th><?php esc_html_e( 'Estado', 'decolores' ); ?></th>
						<th></th>
					</tr></thead>
					<tbody>
					<?php foreach ( $lista as $p ) : ?>
						<?php
						$telefono = (string) get_post_meta( $p->ID, Inscripciones::META_TELEFONO, true );
						$correo   = (string) get_post_meta( $p->ID, Inscripciones::META_CORREO, true );
						$estado   = (string) get_post_meta( $p->ID, Inscripciones::META_ESTADO, true );
						$contacto = (string) get_post_meta( $p->ID, Inscripciones::META_CONTACTO, true );
						$franja   = (string) get_post_meta( $p->ID, Inscripciones::META_FRANJA, true );
						$origen   = (string) get_post_meta( $p->ID, Inscripciones::META_ORIGEN, true );
						?>
						<tr class="<?php echo 'nueva' === $estado ? 'di-fila-nueva' : ''; ?>">
							<td><?php /* translators: %s: tiempo */ echo esc_html( sprintf( __( 'hace %s', 'decolores' ), human_time_diff( (int) get_post_time( 'U', true, $p ) ) ) ); ?></td>
							<td>
								<strong><?php echo esc_html( $p->post_title ); ?></strong><br>
								<span class="di-acciones">
									<a href="<?php echo esc_url( 'tel:' . $telefono ); ?>"><?php echo esc_html( $telefono ); ?></a>
									<a href="<?php echo esc_url( 'https://wa.me/' . Reglas::telefono_internacional( $telefono, $ajustes['prefijo'] ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'decolores' ); ?></a>
									<?php if ( '' !== $correo ) : ?>
										<br><a href="<?php echo esc_url( 'mailto:' . $correo ); ?>"><?php echo esc_html( $correo ); ?></a>
									<?php endif; ?>
								</span>
							</td>
							<td><?php echo esc_html( ( $t['contacto'][ $contacto ] ?? '' ) . ' · ' . ( $t['franja'][ $franja ] ?? '' ) ); ?>
								<?php if ( '' !== $origen ) : ?>
									<br><small><?php echo esc_html( $t['origen'][ $origen ] ?? '' ); ?></small>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( Inscripciones::nombre_cursillo( (int) $p->post_parent ) ); ?></td>
							<td><?php echo nl2br( esc_html( $p->post_content ) ); ?></td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<?php self::campo_oculto( 'estado', $filtro, $p->ID ); ?>
									<select name="estado" aria-label="<?php esc_attr_e( 'Estado', 'decolores' ); ?>">
										<?php foreach ( $t['estado'] as $clave => $texto ) : ?>
											<option value="<?php echo esc_attr( $clave ); ?>" <?php selected( $estado, $clave ); ?>><?php echo esc_html( $texto ); ?></option>
										<?php endforeach; ?>
									</select>
									<?php submit_button( __( 'Guardar', 'decolores' ), 'small', '', false ); ?>
								</form>
							</td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return window.confirm(<?php echo esc_attr( (string) wp_json_encode( __( '¿Borrar esta inscripción? No se puede deshacer.', 'decolores' ) ) ); ?>);">
									<?php self::campo_oculto( 'borrar', $filtro, $p->ID ); ?>
									<?php submit_button( __( 'Borrar', 'decolores' ), 'small delete', '', false ); ?>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px">
					<?php self::campo_oculto( 'csv', $filtro ); ?>
					<label><input type="checkbox" name="confirmadas" value="1" checked> <?php esc_html_e( 'Solo las de plaza confirmada', 'decolores' ); ?></label>
					<?php submit_button( __( 'Descargar para la Intendencia (CSV)', 'decolores' ), 'secondary', '', false ); ?>
				</form>
			<?php endif; ?>

			<?php if ( $origenes ) : ?>
				<h2><?php esc_html_e( 'Cómo nos han conocido', 'decolores' ); ?></h2>
				<ul>
					<?php foreach ( $origenes as $o => $n ) : ?>
						<li><?php echo esc_html( ( $t['origen'][ $o ] ?? $o ) . ': ' . $n ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php Pagina::recuadro( 'decolores_inscripcion_pagina' ); ?>

			<h2><?php esc_html_e( 'Ajustes', 'decolores' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php self::campo_oculto( 'ajustes', '' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Cómo se inscribe la gente', 'decolores' ); ?></th>
						<td>
							<fieldset>
								<label><input type="checkbox" name="canal_formulario" value="1" <?php checked( $ajustes['canal_formulario'] ); ?>> <?php esc_html_e( 'Formulario en la web (en la página de cada Cursillo y en la página «Inscripción»)', 'decolores' ); ?></label><br>
								<label><input type="checkbox" name="canal_telefono" value="1" <?php checked( $ajustes['canal_telefono'] ); ?>> <?php esc_html_e( 'Teléfono (en el móvil llama; en el ordenador copia el número)', 'decolores' ); ?></label><br>
								<label><input type="checkbox" name="canal_whatsapp" value="1" <?php checked( $ajustes['canal_whatsapp'] ); ?>> <?php esc_html_e( 'WhatsApp', 'decolores' ); ?></label><br>
								<label><input type="checkbox" name="canal_correo" value="1" <?php checked( $ajustes['canal_correo'] ); ?>> <?php esc_html_e( 'Correo', 'decolores' ); ?></label>
							</fieldset>
							<p class="description"><?php esc_html_e( 'El teléfono, el WhatsApp y el correo son los de Eventos → De Colores → Ajustes; si alguno está vacío, no sale.', 'decolores' ); ?></p>
							<p><label for="di-presencial"><strong><?php esc_html_e( 'En persona', 'decolores' ); ?></strong></label><br>
							<textarea id="di-presencial" name="presencial" rows="2" class="large-text" maxlength="300" placeholder="<?php esc_attr_e( 'Por ejemplo: en la sede del Secretariado, calle…, los martes de 18 a 20 h', 'decolores' ); ?>"><?php echo esc_textarea( $ajustes['presencial'] ); ?></textarea></p>
							<p class="description"><?php esc_html_e( 'Si se inscriben también en persona, escribe dónde y cuándo. Vacío: no sale.', 'decolores' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="di-aviso"><?php esc_html_e( 'Correo de aviso', 'decolores' ); ?></label></th>
						<td>
							<input id="di-aviso" type="email" class="regular-text" name="aviso" value="<?php echo esc_attr( $ajustes['aviso'] ); ?>" placeholder="<?php echo esc_attr( Inscripciones::correo_aviso() ); ?>">
							<p class="description"><?php esc_html_e( 'Adónde llega el aviso de cada inscripción. Vacío: el correo de contacto de Eventos → De Colores.', 'decolores' ); ?></p>
							<p><label><input type="checkbox" name="datos_en_aviso" value="1" <?php checked( $ajustes['datos_en_aviso'] ); ?>> <?php esc_html_e( 'Poner el nombre y el teléfono en el aviso', 'decolores' ); ?></label></p>
							<p class="description"><?php esc_html_e( 'Sin marcar, el aviso solo lleva el enlace a esta pantalla. Si se marca, borrad los avisos del buzón cuando estén atendidos: los correos no se borran solos.', 'decolores' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="di-responsable"><?php esc_html_e( 'Responsable de los datos', 'decolores' ); ?></label></th>
						<td>
							<input id="di-responsable" type="text" class="large-text" name="responsable" maxlength="160" value="<?php echo esc_attr( $ajustes['responsable'] ); ?>" placeholder="<?php echo esc_attr( Privacidad::responsable() ); ?>">
							<p class="description"><?php esc_html_e( 'Quién responde de los datos ante la ley, tal como sale junto al formulario. Vacío: el Secretariado de la diócesis. Si lo es el Arzobispado, escríbelo aquí y pon arriba el correo para ejercer los derechos.', 'decolores' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="di-dias"><?php esc_html_e( 'Borrado', 'decolores' ); ?></label></th>
						<td>
							<?php
							printf(
								/* translators: 1: campo de días, 2: campo de meses */
								esc_html__( '%1$s días después del Cursillo; %2$s meses si no eligió fecha.', 'decolores' ),
								'<input id="di-dias" type="number" min="1" max="365" class="small-text" name="dias" value="' . (int) $ajustes['dias'] . '">',
								'<input type="number" min="1" max="24" class="small-text" name="meses" value="' . (int) $ajustes['meses'] . '" aria-label="' . esc_attr__( 'Meses', 'decolores' ) . '">'
							);
							?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="di-prefijo"><?php esc_html_e( 'Prefijo del país', 'decolores' ); ?></label></th>
						<td>
							<input id="di-prefijo" type="text" class="small-text" name="prefijo" value="<?php echo esc_attr( $ajustes['prefijo'] ); ?>">
							<p class="description"><?php esc_html_e( 'Para el botón de WhatsApp cuando el teléfono se escribe sin prefijo (34 en España, 502 en Guatemala).', 'decolores' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Guardar ajustes', 'decolores' ) ); ?>
			</form>
		</div>
		<?php
	}
}
