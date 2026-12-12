<?php
/**
 * Cursillo tal como lo publica el servicio nacional.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Objeto de valor inmutable. No depende de WordPress.
 */
final class Cursillo {

	public function __construct(
		public readonly string $diocesis_id,
		public readonly string $fecha_inicio,
		public readonly string $fecha_final,
		public readonly ?int $numero,
		public readonly string $tipo,
		public readonly bool $anulado,
		public readonly string $email,
		public readonly string $diocesis = ''
	) {}

	/**
	 * Clave estable: diócesis + fecha de inicio. No depende del número, que puede faltar.
	 */
	public function clave(): string {
		return $this->diocesis_id . '-' . $this->fecha_inicio;
	}

	/**
	 * Título del evento.
	 */
	public function titulo(): string {
		return null === $this->numero ? 'Cursillo' : sprintf( 'Cursillo nº %d', $this->numero );
	}

	/**
	 * Huella de los datos que vienen del servicio, para saber si algo ha cambiado.
	 */
	public function huella(): string {
		return md5(
			implode(
				'|',
				array( $this->fecha_inicio, $this->fecha_final, (string) $this->numero, $this->tipo, $this->anulado ? '1' : '0', $this->email, $this->diocesis )
			)
		);
	}
}
