<?php
/**
 * Ajustes del plugin y su pantalla en el panel.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Ajustes {

	public const OPCION = 'decolores_actividades';
	public const PAGINA = 'decolores-actividades';

	/**
	 * Valores por defecto. Todos se pueden cambiar en la pantalla de ajustes.
	 *
	 * @return array<string,string>
	 */
	public static function por_defecto(): array {
		return array(
			'servicio_url'      => 'https://cursillosdecristiandad.es/datos/diocesis/get-cursillos.php',
			'diocesis_id'       => '46',
			'categoria'         => 'Cursillo',
			'sincronizacion'    => '1',
			'motivo_anulacion'  => 'Este Cursillo se ha anulado.',
			'contacto_nombre'   => '',
			'contacto_telefono' => '',
			'contacto_email'    => '',
			'organizador_nombre' => 'Secretariado de Cursillos de Cristiandad de {diocesis}',
			'recinto_id'        => '0',
			'imagenes'          => '',
			'contacto_whatsapp' => '',
			'texto_inscripcion' => 'Para inscribirte o resolver cualquier duda, ponte en contacto con el Secretariado.',
			'texto_sin_proximo' => 'Muy pronto anunciaremos el próximo Cursillo.',
			'extracto'          => 'Cursillo de Cristiandad {tipo} de la diócesis de {diocesis}. {fechas}.',
			'texto_otras_diocesis' => 'Si te viene mejor otra fecha, estos son los próximos Cursillos de toda España. Antes de inscribirte en otra diócesis, habla con tu padrino o con nuestro Secretariado: te ayudarán con la inscripción.',
			'texto_redes_cursillo'  => "{titulo} · Cursillo de Cristiandad {tipo}\nFechas: {fechas}\nLugar: {lugar}\n\n¿Te animas a vivir tu Cursillo? Toda la información y la inscripción, aquí:\n{enlace}\n\n#DeColores #CursillosDeCristiandad",
			'texto_redes_actividad' => "{tipo}: {titulo}\nFecha: {fechas}\nHorario: {horario}\nLugar: {lugar}\n\n{resumen}\n\nMás información: {enlace}\n\n#DeColores",
			'texto_redes_en_marcha' => "Hoy empieza el {titulo}. Acompaña con tu oración a quienes lo viven y envíales tu palanca:\n{palancas}\n\n#DeColores #CursillosDeCristiandad",
			'facebook'          => '',
			'instagram'         => '',
			'canal_whatsapp'    => '',
			'aviso_redes'       => '',
			'color_principal'   => '#1E3663',
			'color_acento'      => '#C88A28',
		);
	}

	public function get( string $clave ): string {
		$valores = wp_parse_args( (array) get_option( self::OPCION, array() ), self::por_defecto() );
		return (string) ( $valores[ $clave ] ?? '' );
	}

	/**
	 * Textos de los ajustes que se ven en la web y cambian de idioma con Polylang
	 * (Idiomas → Traducciones de cadenas, grupo «De Colores»).
	 */
	public const TRADUCIBLES = array( 'texto_inscripcion', 'texto_sin_proximo', 'texto_otras_diocesis', 'contacto_nombre' );

	/**
	 * Valor de un texto de los ajustes en el idioma de la página o, si se indica, en el idioma de Polylang
	 * con ese código (por ejemplo, «va»). Sin Polylang, el valor tal cual.
	 */
	public function texto( string $clave, string $idioma = '' ): string {
		$valor = $this->get( $clave );
		if ( '' === $valor ) {
			return $valor;
		}
		if ( '' !== $idioma && function_exists( 'pll_translate_string' ) ) {
			return (string) pll_translate_string( $valor, $idioma );
		}
		return function_exists( 'pll__' ) ? (string) pll__( $valor ) : $valor;
	}

	/**
	 * Da a conocer a Polylang los textos traducibles para que aparezcan en «Traducciones de cadenas».
	 */
	public function registrar_cadenas(): void {
		if ( ! function_exists( 'pll_register_string' ) ) {
			return;
		}
		foreach ( self::TRADUCIBLES as $clave ) {
			$valor = $this->get( $clave );
			if ( '' !== $valor ) {
				pll_register_string( 'decolores_' . $clave, $valor, 'De Colores', str_contains( $valor, "\n" ) || strlen( $valor ) > 80 );
			}
		}
	}

	public function registrar(): void {
		register_setting(
			self::PAGINA,
			self::OPCION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanear' ),
				'default'           => self::por_defecto(),
			)
		);
	}

	/**
	 * @param mixed $entrada Valores enviados desde el formulario.
	 * @return array<string,string>
	 */
	public function sanear( mixed $entrada ): array {
		$entrada = is_array( $entrada ) ? $entrada : array();
		$base    = self::por_defecto();
		$salida  = array();

		$url                    = esc_url_raw( trim( (string) ( $entrada['servicio_url'] ?? '' ) ), array( 'https' ) );
		$salida['servicio_url'] = $url ? $url : $base['servicio_url'];

		$salida['diocesis_id'] = preg_replace( '/\D/', '', (string) ( $entrada['diocesis_id'] ?? '' ) );
		if ( '' === $salida['diocesis_id'] ) {
			add_settings_error( self::OPCION, 'diocesis', __( 'Indica el número de la diócesis en el servicio nacional.', 'decolores' ) );
			$salida['diocesis_id'] = $this->get( 'diocesis_id' );
		}

		$salida['contacto_email'] = sanitize_email( (string) ( $entrada['contacto_email'] ?? '' ) );

		$recinto              = absint( $entrada['recinto_id'] ?? 0 );
		$salida['recinto_id'] = (string) ( $recinto && 'tribe_venue' === get_post_type( $recinto ) ? $recinto : 0 );

		$imagenes           = array_filter( array_map( 'absint', explode( ',', (string) ( $entrada['imagenes'] ?? '' ) ) ) );
		$salida['imagenes'] = implode( ',', array_filter( $imagenes, 'wp_attachment_is_image' ) );

		foreach ( array( 'categoria', 'contacto_nombre', 'organizador_nombre', 'motivo_anulacion', 'texto_sin_proximo' ) as $clave ) {
			$salida[ $clave ] = sanitize_text_field( (string) ( $entrada[ $clave ] ?? '' ) );
		}
		if ( '' === $salida['categoria'] ) {
			$salida['categoria'] = $base['categoria'];
		}

		$salida['texto_inscripcion'] = sanitize_textarea_field( (string) ( $entrada['texto_inscripcion'] ?? '' ) );
		$salida['extracto']          = sanitize_textarea_field( (string) ( $entrada['extracto'] ?? '' ) );
		$salida['texto_otras_diocesis'] = sanitize_textarea_field( (string) ( $entrada['texto_otras_diocesis'] ?? '' ) );
		$salida['texto_redes_cursillo']  = sanitize_textarea_field( (string) ( $entrada['texto_redes_cursillo'] ?? '' ) );
		$salida['texto_redes_actividad'] = sanitize_textarea_field( (string) ( $entrada['texto_redes_actividad'] ?? '' ) );
		$salida['texto_redes_en_marcha'] = sanitize_textarea_field( (string) ( $entrada['texto_redes_en_marcha'] ?? '' ) );
		foreach ( array( 'facebook', 'instagram', 'canal_whatsapp' ) as $clave ) {
			$salida[ $clave ] = esc_url_raw( trim( (string) ( $entrada[ $clave ] ?? '' ) ), array( 'https' ) );
		}
		$salida['aviso_redes'] = sanitize_email( (string) ( $entrada['aviso_redes'] ?? '' ) );
		$salida['contacto_telefono'] = preg_replace( '/[^\d+ ]/', '', (string) ( $entrada['contacto_telefono'] ?? '' ) );
		$salida['contacto_whatsapp'] = preg_replace( '/[^\d+ ]/', '', (string) ( $entrada['contacto_whatsapp'] ?? '' ) );
		$salida['sincronizacion']    = empty( $entrada['sincronizacion'] ) ? '0' : '1';

		foreach ( array( 'color_principal', 'color_acento' ) as $clave ) {
			$color            = sanitize_hex_color( (string) ( $entrada[ $clave ] ?? '' ) );
			$salida[ $clave ] = $color ? $color : $base[ $clave ];
		}

		return $salida;
	}

	public function menu(): void {
		add_submenu_page(
			'edit.php?post_type=' . AlmacenTec::POST_TYPE,
			__( 'De Colores · Actividades', 'decolores' ),
			__( 'De Colores', 'decolores' ),
			'manage_options',
			self::PAGINA,
			array( $this, 'pantalla' )
		);
	}

	public function pantalla(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$registro = new Registro();
		$ultima   = (int) get_option( Plugin::OPCION_ULTIMA_SYNC, 0 );
		$proxima  = wp_next_scheduled( Cron::HOOK );
		$o        = self::OPCION;
		?>
		<div class="wrap decolores-ajustes">
			<h1><?php esc_html_e( 'De Colores · Actividades', 'decolores' ); ?></h1>

			<?php if ( isset( $_GET['decolores_sync'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<?php $ok = 'ok' === sanitize_key( wp_unslash( $_GET['decolores_sync'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-<?php echo $ok ? 'success' : 'error'; ?> is-dismissible">
					<p><?php echo $ok ? esc_html__( 'Sincronización terminada. El resultado está en el registro.', 'decolores' ) : esc_html__( 'La sincronización no se ha podido completar. El motivo está en el registro.', 'decolores' ); ?></p>
				</div>
			<?php endif; ?>

			<h2><?php esc_html_e( 'Sincronización con el servicio nacional', 'decolores' ); ?></h2>
			<p>
				<?php
				echo $ultima
					/* translators: %s: fecha y hora */
					? esc_html( sprintf( __( 'Última sincronización: %s.', 'decolores' ), wp_date( 'j/m/Y H:i', $ultima ) ) )
					: esc_html__( 'Todavía no se ha sincronizado.', 'decolores' );
				if ( $proxima ) {
					echo ' ';
					/* translators: %s: fecha y hora */
					echo esc_html( sprintf( __( 'Próxima automática: %s.', 'decolores' ), wp_date( 'j/m/Y H:i', $proxima ) ) );
				}
				?>
			</p>
			<?php if ( $proxima && $proxima < time() - HOUR_IN_SECONDS ) : ?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'La sincronización automática no se está ejecutando: las tareas programadas de WordPress están paradas. Mira en Herramientas → Salud del sitio si falla la «petición loopback» y, si falla, pide al hosting que llame a wp-cron.php cada 15 minutos. Mientras tanto, puedes sincronizar a mano.', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( Plugin::ACCION_SYNC ); ?>">
				<?php wp_nonce_field( Plugin::ACCION_SYNC ); ?>
				<?php submit_button( __( 'Sincronizar ahora', 'decolores' ), 'primary', 'decolores-sincronizar', false ); ?>
			</form>

			<?php do_action( 'decolores_actividades_pantalla' ); ?>

			<h2><?php esc_html_e( 'Registro', 'decolores' ); ?></h2>
			<?php $entradas = $registro->entradas(); ?>
			<?php if ( ! $entradas ) : ?>
				<p><?php esc_html_e( 'Sin entradas.', 'decolores' ); ?></p>
			<?php else : ?>
				<table class="widefat striped">
					<thead><tr><th><?php esc_html_e( 'Fecha', 'decolores' ); ?></th><th><?php esc_html_e( 'Resultado', 'decolores' ); ?></th><th><?php esc_html_e( 'Detalle', 'decolores' ); ?></th></tr></thead>
					<tbody>
					<?php foreach ( $entradas as $e ) : ?>
						<tr>
							<td><?php echo esc_html( wp_date( 'j/m/Y H:i', (int) $e['fecha'] ) ); ?></td>
							<td><?php echo esc_html( Registro::etiqueta( (string) $e['tipo'] ) ); ?></td>
							<td><?php echo nl2br( esc_html( (string) $e['mensaje'] ) ); ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>

			<h2><?php esc_html_e( 'Ajustes', 'decolores' ); ?></h2>
			<form method="post" action="options.php">
				<?php settings_fields( self::PAGINA ); ?>
				<table class="form-table" role="presentation">
					<?php
					$this->campo( 'servicio_url', __( 'Dirección del servicio nacional', 'decolores' ), 'url', __( 'Servicio del MCC España del que se leen los Cursillos.', 'decolores' ) );
					$this->campo( 'diocesis_id', __( 'Número de la diócesis', 'decolores' ), 'text', __( 'Identificador de la diócesis en el servicio nacional (por ejemplo, Valencia es el 46).', 'decolores' ) );
					$this->campo( 'categoria', __( 'Categoría de los Cursillos', 'decolores' ), 'text', __( 'Categoría de The Events Calendar en la que se guardan. Se crea si no existe.', 'decolores' ) );
					?>
					<tr>
						<th scope="row"><?php esc_html_e( 'Sincronización automática', 'decolores' ); ?></th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( $o ); ?>[sincronizacion]" value="1" <?php checked( '1', $this->get( 'sincronizacion' ) ); ?>> <?php esc_html_e( 'Sincronizar una vez al día', 'decolores' ); ?></label></td>
					</tr>
					<?php
					$this->campo( 'motivo_anulacion', __( 'Texto para un Cursillo anulado', 'decolores' ), 'text' );
					$this->campo( 'contacto_nombre', __( 'Persona de contacto', 'decolores' ), 'text' );
					$this->campo( 'contacto_telefono', __( 'Teléfono de contacto', 'decolores' ), 'tel' );
					$this->campo( 'contacto_whatsapp', __( 'WhatsApp de contacto', 'decolores' ), 'tel', __( 'Con prefijo de país, por ejemplo +34 600 000 000. Si se deja vacío, no se muestra el botón de WhatsApp.', 'decolores' ) );
					$this->campo( 'contacto_email', __( 'Correo de contacto', 'decolores' ), 'email' );
					$this->campo( 'organizador_nombre', __( 'Nombre del organizador', 'decolores' ), 'text', __( 'Cada Cursillo tiene como organizador el Secretariado de su diócesis, con el correo, el teléfono y la web de la ficha de la diócesis en el servicio nacional. Aquí se elige cómo se llama; {diocesis} se sustituye por el nombre de la diócesis. Déjalo vacío para no asignar organizador.', 'decolores' ) );
					$this->campo_recinto();
					$this->campo_imagenes();
					?>
					<tr>
						<th scope="row"><label for="decolores-texto_inscripcion"><?php esc_html_e( 'Texto de inscripción', 'decolores' ); ?></label></th>
						<td><textarea id="decolores-texto_inscripcion" class="large-text" rows="3" name="<?php echo esc_attr( $o ); ?>[texto_inscripcion]"><?php echo esc_textarea( $this->get( 'texto_inscripcion' ) ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="decolores-extracto"><?php esc_html_e( 'Extracto de cada Cursillo', 'decolores' ); ?></label></th>
						<td>
							<textarea id="decolores-extracto" class="large-text" rows="3" name="<?php echo esc_attr( $o ); ?>[extracto]"><?php echo esc_textarea( $this->get( 'extracto' ) ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Resumen que se pone a cada Cursillo y que aparece en los listados y al compartir el enlace. Puedes usar {tipo}, {diocesis}, {numero} y {fechas}. Si editas el extracto de un Cursillo a mano, ya no se cambia. Déjalo vacío para no generar extractos.', 'decolores' ); ?></p>
						</td>
					</tr>
					<?php
					$this->campo( 'texto_sin_proximo', __( 'Texto cuando no hay próximo Cursillo', 'decolores' ), 'text' );
					?>
					<tr>
						<th scope="row"><label for="decolores-texto-otras"><?php esc_html_e( 'Texto de «Cursillos en otras diócesis»', 'decolores' ); ?></label></th>
						<td>
							<textarea id="decolores-texto-otras" class="large-text" rows="3" name="<?php echo esc_attr( $o ); ?>[texto_otras_diocesis]"><?php echo esc_textarea( $this->get( 'texto_otras_diocesis' ) ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Aparece encima de la lista de Cursillos de toda España (bloque «Cursillos en otras diócesis» o shortcode [decolores_cursillos_espana]).', 'decolores' ); ?></p>
						</td>
					</tr>
					<?php
					$this->campo( 'facebook', __( 'Página de Facebook', 'decolores' ), 'url', __( 'Dirección completa. Vacío: la de la ficha de la diócesis en el servicio nacional, si la tiene.', 'decolores' ) );
					$this->campo( 'instagram', __( 'Perfil de Instagram', 'decolores' ), 'url', __( 'Dirección completa. Vacío: la de la ficha de la diócesis en el servicio nacional, si la tiene.', 'decolores' ) );
					$this->campo( 'canal_whatsapp', __( 'Canal de WhatsApp', 'decolores' ), 'url', __( 'Enlace de invitación al canal (en WhatsApp: el canal → Compartir → Copiar enlace). Sale en el pie de la web para que la gente lo siga.', 'decolores' ) );
					$this->campo( 'aviso_redes', __( 'Correo para avisos de redes', 'decolores' ), 'email', __( 'Quien publica en las redes. Recibe un correo los días que toca publicar algo, con el enlace al kit. Vacío: sin avisos.', 'decolores' ) );
					?>
					<?php foreach ( array( 'texto_redes_cursillo' => __( 'Texto para redes: Cursillos', 'decolores' ), 'texto_redes_actividad' => __( 'Texto para redes: actividades', 'decolores' ) ) as $clave => $etiqueta ) : ?>
						<tr>
							<th scope="row"><label for="decolores-<?php echo esc_attr( $clave ); ?>"><?php echo esc_html( $etiqueta ); ?></label></th>
							<td>
								<textarea id="decolores-<?php echo esc_attr( $clave ); ?>" class="large-text" rows="7" name="<?php echo esc_attr( $o ); ?>[<?php echo esc_attr( $clave ); ?>]"><?php echo esc_textarea( $this->get( $clave ) ); ?></textarea>
								<p class="description"><?php esc_html_e( 'Se usa en Eventos → Kit para redes. Marcadores: {titulo}, {tipo}, {fechas}, {horario}, {lugar}, {resumen} y {enlace}. Las líneas cuyos marcadores queden vacíos no aparecen. Sin emojis: la base de datos de la web no los guarda.', 'decolores' ); ?></p>
							</td>
						</tr>
					<?php endforeach; ?>
					<tr>
						<th scope="row"><label for="decolores-texto_redes_en_marcha"><?php esc_html_e( 'Texto para redes: Cursillo en marcha', 'decolores' ); ?></label></th>
						<td>
							<textarea id="decolores-texto_redes_en_marcha" class="large-text" rows="5" name="<?php echo esc_attr( $o ); ?>[texto_redes_en_marcha]"><?php echo esc_textarea( $this->get( 'texto_redes_en_marcha' ) ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Para publicar mientras se celebra el Cursillo. Marcadores: {titulo}, {fechas}, {enlace} y {palancas} (la página «Palancas»; si no existe, la del Cursillo).', 'decolores' ); ?></p>
						</td>
					</tr>
					<?php
					$this->campo( 'color_principal', __( 'Color principal', 'decolores' ), 'color' );
					$this->campo( 'color_acento', __( 'Color de acento', 'decolores' ), 'color' );
					?>
				</table>
				<?php submit_button(); ?>
			</form>

			<h2><?php esc_html_e( 'Cómo mostrar el próximo Cursillo', 'decolores' ); ?></h2>
			<p><?php esc_html_e( 'En el editor de bloques, añade el bloque «Próximo Cursillo». En cualquier otro sitio, usa el código', 'decolores' ); ?> <code>[decolores_proximo_cursillo]</code>.</p>
		</div>
		<?php
	}

	private function campo_recinto(): void {
		$recintos = get_posts(
			array(
				'post_type'      => 'tribe_venue',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		$actual   = (int) $this->get( 'recinto_id' );
		?>
		<tr>
			<th scope="row"><label for="decolores-recinto_id"><?php esc_html_e( 'Casa habitual', 'decolores' ); ?></label></th>
			<td>
				<select id="decolores-recinto_id" name="<?php echo esc_attr( self::OPCION ); ?>[recinto_id]">
					<option value="0"><?php esc_html_e( '— Ninguna —', 'decolores' ); ?></option>
					<?php foreach ( $recintos as $r ) : ?>
						<option value="<?php echo esc_attr( (string) $r->ID ); ?>" <?php selected( $actual, $r->ID ); ?>><?php echo esc_html( get_the_title( $r ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Se asigna a los Cursillos que no tienen lugar. Las casas se crean en Eventos → Recintos.', 'decolores' ); ?></p>
			</td>
		</tr>
		<?php
	}

	private function campo_imagenes(): void {
		$ids = array_filter( array_map( 'intval', explode( ',', $this->get( 'imagenes' ) ) ) );
		?>
		<tr>
			<th scope="row"><?php esc_html_e( 'Imágenes de los Cursillos', 'decolores' ); ?></th>
			<td>
				<input type="hidden" id="decolores-imagenes" name="<?php echo esc_attr( self::OPCION ); ?>[imagenes]" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
				<div id="decolores-imagenes-vista" class="decolores-imagenes-vista">
					<?php foreach ( $ids as $id ) : ?>
						<?php echo wp_get_attachment_image( $id, 'thumbnail' ); ?>
					<?php endforeach; ?>
				</div>
				<p>
					<button type="button" class="button" id="decolores-imagenes-elegir"><?php esc_html_e( 'Elegir imágenes', 'decolores' ); ?></button>
					<button type="button" class="button-link" id="decolores-imagenes-quitar"><?php esc_html_e( 'Quitar todas', 'decolores' ); ?></button>
				</p>
				<p class="description">
					<?php esc_html_e( 'A cada Cursillo sin imagen destacada se le asigna una de estas, siempre la misma para el mismo Cursillo. Si no eliges ninguna, se usan las imágenes de la biblioteca cuyo nombre empieza por «decolores-cursillo».', 'decolores' ); ?>
				</p>
			</td>
		</tr>
		<?php
	}

	public function recursos( string $pantalla ): void {
		if ( ! str_ends_with( $pantalla, '_page_' . self::PAGINA ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'decolores-ajustes', DECOLORES_ACTIVIDADES_URL . 'assets/js/ajustes.js', array( 'jquery' ), DECOLORES_ACTIVIDADES_VERSION, true );
		wp_localize_script(
			'decolores-ajustes',
			'decoloresAjustes',
			array(
				'titulo' => __( 'Imágenes de los Cursillos', 'decolores' ),
				'boton'  => __( 'Usar estas imágenes', 'decolores' ),
			)
		);
		wp_add_inline_style( 'common', '.decolores-imagenes-vista{display:flex;gap:8px;flex-wrap:wrap}.decolores-imagenes-vista img{width:96px;height:96px;object-fit:cover;border-radius:4px}' );
	}

	private function campo( string $clave, string $etiqueta, string $tipo, string $ayuda = '' ): void {
		$id = 'decolores-' . $clave;
		?>
		<tr>
			<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $etiqueta ); ?></label></th>
			<td>
				<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $tipo ); ?>" class="<?php echo 'color' === $tipo ? '' : 'regular-text'; ?>" name="<?php echo esc_attr( self::OPCION . '[' . $clave . ']' ); ?>" value="<?php echo esc_attr( $this->get( $clave ) ); ?>">
				<?php if ( $ayuda ) : ?>
					<p class="description"><?php echo esc_html( $ayuda ); ?></p>
				<?php endif; ?>
			</td>
		</tr>
		<?php
	}
}
