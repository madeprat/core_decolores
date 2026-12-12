<?php
/**
 * Una actividad de la programación (Ultreya, retiro, Escuela…).
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

final class Actividad {

	public function __construct(
		public readonly string $titulo,
		public readonly string $fecha_inicio,
		public readonly string $hora_inicio,
		public readonly string $fecha_fin,
		public readonly string $hora_fin,
		public readonly string $tipo = '',
		public readonly string $lugar = '',
		public readonly string $organiza = '',
		public readonly string $resumen = '',
		public readonly string $descripcion = '',
		public readonly string $enlace = '',
		public readonly int $fila = 0,
	) {}

	/**
	 * @return array<string,string|int>
	 */
	public function a_array(): array {
		return get_object_vars( $this );
	}

	/**
	 * @param array<string,string|int> $datos
	 */
	public static function desde_array( array $datos ): self {
		return new self( ...$datos );
	}

	public function todo_dia(): bool {
		return '' === $this->hora_inicio;
	}

	/**
	 * Identifica la actividad entre cargas: título y fecha de inicio. Cambiar la hora, el lugar o el texto
	 * actualiza la misma actividad; cambiar el título o la fecha la sustituye por otra.
	 */
	public function clave(): string {
		return self::normalizar( $this->titulo ) . '|' . $this->fecha_inicio;
	}

	public function huella(): string {
		return md5( implode( "\x1f", array( $this->titulo, $this->fecha_inicio, $this->hora_inicio, $this->fecha_fin, $this->hora_fin, $this->tipo, $this->lugar, $this->organiza, $this->resumen, $this->descripcion, $this->enlace ) ) );
	}

	/**
	 * Minúsculas, sin acentos ni signos y con un solo espacio.
	 */
	public static function normalizar( string $texto ): string {
		$texto = mb_strtolower( trim( $texto ) );
		$texto = strtr( $texto, array( 'á' => 'a', 'à' => 'a', 'é' => 'e', 'è' => 'e', 'í' => 'i', 'ï' => 'i', 'ó' => 'o', 'ò' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', 'ç' => 'c', 'l·l' => 'll' ) );
		$texto = (string) preg_replace( '/[^a-z0-9]+/', ' ', $texto );
		return trim( $texto );
	}
}
