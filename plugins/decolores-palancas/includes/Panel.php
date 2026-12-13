<?php
/**
 * Panel de la Intendencia: abrir las cartas de cada Cursillo, el código, imprimir y borrar.
 *
 * @package DeColores\Palancas
 */

namespace DeColores\Palancas;

/**
 * Eventos → Cartas de palanca. Solo para administradores (manage_options).
 */
final class Panel {

	public const PAGINA = 'decolores-palancas';
	private const CAPACIDAD = 'manage_options';

	public function registrar(): void {
		add_action( 'admin_menu', array( $this, 'menu' ), 30 );
		add_action( 'admin_post_decolores_palancas_guardar', array( $this, 'guardar' ) );
		add_action( 'admin_post_decolores_palancas_borrar', array( $this, 'borrar' ) );
		add_action( 'admin_post_decolores_palancas_imprimir', array( $this, 'imprimir' ) );
		add_action( 'admin_post_decolores_palancas_pagina', array( $this, 'pagina' ) );
	}

	public function pagina(): void {
		if ( ! current_user_can( self::CAPACIDAD ) || ! current_user_can( 'publish_pages' ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( 'decolores_palancas_pagina' );
		set_transient( 'decolores_palancas_pagina_' . get_current_user_id(), Pagina::hacer(), MINUTE_IN_SECONDS * 5 );
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGINA ), admin_url( 'edit.php?post_type=tribe_events' ) ) );
		exit;
	}

	public function menu(): void {
		add_submenu_page(
			'edit.php?post_type=tribe_events',
			__( 'Cartas de palanca', 'decolores' ),
			__( 'Cartas de palanca', 'decolores' ),
			self::CAPACIDAD,
			self::PAGINA,
			array( $this, 'pantalla' )
		);
	}

	private function volver( string $aviso ): void {
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGINA, 'aviso' => $aviso ), admin_url( 'edit.php?post_type=tribe_events' ) ) );
		exit;
	}

	public function guardar(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( 'decolores_palancas_guardar' );

		$dias = isset( $_POST['dias'] ) ? max( 1, min( 90, absint( $_POST['dias'] ) ) ) : Cartas::dias();
		update_option( Cartas::OPCION, array( 'dias' => $dias ), false );

		$filas = isset( $_POST['cursillo'] ) && is_array( $_POST['cursillo'] ) ? wp_unslash( $_POST['cursillo'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- se sanea campo a campo.
		foreach ( $filas as $id => $fila ) {
			$id = absint( $id );
			if ( ! $id || ! Cartas::es_cursillo( $id ) || ! is_array( $fila ) ) {
				continue;
			}
			update_post_meta( $id, Cartas::META_NUMEROS, max( 0, min( Reglas::MAX_PARTICIPANTES, absint( $fila['participantes'] ?? 0 ) ) ) );
			update_post_meta( $id, Cartas::META_ABIERTAS, empty( $fila['abiertas'] ) ? '0' : '1' );
			if ( ! empty( $fila['nuevo_codigo'] ) || ( ! empty( $fila['abiertas'] ) && '' === (string) get_post_meta( $id, Cartas::META_CODIGO, true ) ) ) {
				update_post_meta( $id, Cartas::META_CODIGO, Reglas::generar_codigo( 'random_int' ) );
			}
		}
		$this->volver( 'guardado' );
	}

	public function borrar(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		$id = isset( $_POST['cursillo'] ) ? absint( $_POST['cursillo'] ) : 0;
		check_admin_referer( 'decolores_palancas_borrar_' . $id );
		if ( $id && Cartas::es_cursillo( $id ) ) {
			Cartas::borrar_de( $id );
		}
		$this->volver( 'borradas' );
	}

	/**
	 * Página para imprimir las cartas de un Cursillo: una hoja por participante.
	 */
	public function imprimir(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		$id = isset( $_GET['cursillo'] ) ? absint( $_GET['cursillo'] ) : 0;
		check_admin_referer( 'decolores_palancas_imprimir_' . $id );
		if ( ! $id || ! Cartas::es_cursillo( $id ) ) {
			wp_die( esc_html__( 'Ese Cursillo no existe.', 'decolores' ), 404 );
		}
		$repetir = ! isset( $_GET['repetir'] ) || '1' === $_GET['repetir'];
		$cartas  = Cartas::de( $id );
		$datos   = array(
			'titulo'        => get_the_title( $id ),
			'participantes' => Cartas::participantes( $id ),
			'repetir'       => $repetir,
			'para_todos'    => array_values( array_filter( $cartas, static fn( array $c ): bool => 0 === $c['destino'] ) ),
			'por_numero'    => array(),
			'otra_forma'    => add_query_arg( 'repetir', $repetir ? '0' : '1' ),
		);
		foreach ( $cartas as $c ) {
			if ( $c['destino'] > 0 ) {
				$datos['por_numero'][ $c['destino'] ][] = $c;
			}
		}
		if ( $datos['por_numero'] ) {
			$datos['participantes'] = max( $datos['participantes'], (int) max( array_keys( $datos['por_numero'] ) ) );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		include DECOLORES_PALANCAS_DIR . 'templates/imprimir.php';
		exit;
	}

	public function pantalla(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			return;
		}
		$aviso     = isset( $_GET['aviso'] ) ? sanitize_key( $_GET['aviso'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$cursillos = Cartas::cursillos();
		$hoy       = current_datetime()->format( 'Y-m-d' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Cartas de palanca', 'decolores' ); ?></h1>
			<?php if ( 'guardado' === $aviso ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Cambios guardados.', 'decolores' ); ?></p></div>
			<?php elseif ( 'borradas' === $aviso ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Cartas borradas.', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<?php
			$lineas = get_transient( 'decolores_palancas_pagina_' . get_current_user_id() );
			if ( is_array( $lineas ) ) {
				delete_transient( 'decolores_palancas_pagina_' . get_current_user_id() );
				echo '<div class="notice notice-success is-dismissible"><p>' . implode( '<br>', array_map( 'esc_html', $lineas ) ) . '</p></div>';
			}
			?>

			<p><?php esc_html_e( 'Para cada Cursillo: indica cuántos participantes hay, marca «Abiertas» y guarda. La web genera un código; anúncialo en la Ultreya junto con la lista de números. La lista con los nombres no se sube a la web. Las cartas se escriben desde la página que tenga el bloque «Cartas de palanca».', 'decolores' ); ?></p>

			<?php if ( ! $cursillos ) : ?>
				<p><em><?php esc_html_e( 'No hay Cursillos próximos de la diócesis. Aparecen aquí los que se publican en Eventos con la categoría de Cursillos, sincronizados con el servicio nacional o creados a mano.', 'decolores' ); ?></em></p>
			<?php else : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="decolores_palancas_guardar">
					<?php wp_nonce_field( 'decolores_palancas_guardar' ); ?>
					<table class="widefat striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Cursillo', 'decolores' ); ?></th>
								<th><?php esc_html_e( 'Participantes', 'decolores' ); ?></th>
								<th><?php esc_html_e( 'Abiertas', 'decolores' ); ?></th>
								<th><?php esc_html_e( 'Código', 'decolores' ); ?></th>
								<th><?php esc_html_e( 'Cartas', 'decolores' ); ?></th>
								<th><?php esc_html_e( 'Se borran el', 'decolores' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $cursillos as $c ) : ?>
								<?php
								$id     = $c->ID;
								$codigo = (string) get_post_meta( $id, Cartas::META_CODIGO, true );
								$n      = Cartas::cuantas( $id );
								$fin    = Cartas::fin( $id );
								$campo  = 'cursillo[' . $id . ']';
								?>
								<tr>
									<td>
										<strong><?php echo esc_html( get_the_title( $c ) ); ?></strong><br>
										<span class="description"><?php echo esc_html( wp_date( get_option( 'date_format' ), strtotime( Cartas::inicio( $id ) . ' 12:00' ) ) . ' – ' . wp_date( get_option( 'date_format' ), strtotime( $fin . ' 12:00' ) ) ); ?></span>
										<?php if ( $hoy > $fin ) : ?>
											<br><span class="description"><?php esc_html_e( 'Terminado: ya no se pueden escribir cartas.', 'decolores' ); ?></span>
										<?php endif; ?>
									</td>
									<td><input type="number" min="0" max="<?php echo esc_attr( (string) Reglas::MAX_PARTICIPANTES ); ?>" class="small-text" name="<?php echo esc_attr( $campo ); ?>[participantes]" value="<?php echo esc_attr( (string) Cartas::participantes( $id ) ); ?>"></td>
									<td><input type="checkbox" name="<?php echo esc_attr( $campo ); ?>[abiertas]" value="1" <?php checked( '1' === get_post_meta( $id, Cartas::META_ABIERTAS, true ) ); ?> aria-label="<?php esc_attr_e( 'Abiertas', 'decolores' ); ?>"></td>
									<td>
										<?php if ( $codigo ) : ?>
											<code style="font-size:16px;letter-spacing:.12em"><?php echo esc_html( $codigo ); ?></code><br>
											<label><input type="checkbox" name="<?php echo esc_attr( $campo ); ?>[nuevo_codigo]" value="1"> <?php esc_html_e( 'Cambiar', 'decolores' ); ?></label>
										<?php else : ?>
											<span class="description"><?php esc_html_e( 'Se crea al abrir', 'decolores' ); ?></span>
										<?php endif; ?>
									</td>
									<td>
										<?php echo esc_html( (string) $n ); ?>
										<?php if ( $n ) : ?>
											<br><a href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'decolores_palancas_imprimir', 'cursillo' => $id ), admin_url( 'admin-post.php' ) ), 'decolores_palancas_imprimir_' . $id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Imprimir', 'decolores' ); ?></a>
										<?php endif; ?>
									</td>
									<td><?php echo esc_html( wp_date( get_option( 'date_format' ), strtotime( Reglas::fecha_borrado( $fin, Cartas::dias() ) . ' 12:00' ) ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>

					<h2><?php esc_html_e( 'Borrado', 'decolores' ); ?></h2>
					<p>
						<label>
							<?php esc_html_e( 'Borrar las cartas', 'decolores' ); ?>
							<input type="number" min="1" max="90" class="small-text" name="dias" value="<?php echo esc_attr( (string) Cartas::dias() ); ?>">
							<?php esc_html_e( 'días después de terminar cada Cursillo.', 'decolores' ); ?>
						</label>
					</p>
					<?php submit_button( __( 'Guardar', 'decolores' ) ); ?>
				</form>

				<h2><?php esc_html_e( 'Borrar ahora', 'decolores' ); ?></h2>
				<p><?php esc_html_e( 'Si ya se han entregado, puedes borrar las cartas de un Cursillo sin esperar al plazo. No se pueden recuperar.', 'decolores' ); ?></p>
				<?php foreach ( $cursillos as $c ) : ?>
					<?php if ( Cartas::cuantas( $c->ID ) ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:0 8px 8px 0" onsubmit="return window.confirm( <?php echo esc_attr( wp_json_encode( __( '¿Borrar todas las cartas de este Cursillo? No se pueden recuperar.', 'decolores' ) ) ); ?> );">
							<input type="hidden" name="action" value="decolores_palancas_borrar">
							<input type="hidden" name="cursillo" value="<?php echo esc_attr( (string) $c->ID ); ?>">
							<?php wp_nonce_field( 'decolores_palancas_borrar_' . $c->ID ); ?>
							<?php
							/* translators: %s: título del Cursillo */
							submit_button( sprintf( __( 'Borrar las cartas de %s', 'decolores' ), get_the_title( $c ) ), 'delete small', 'submit', false );
							?>
						</form>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php Pagina::recuadro( 'decolores_palancas_pagina' ); ?>
		</div>
		<?php
	}
}
