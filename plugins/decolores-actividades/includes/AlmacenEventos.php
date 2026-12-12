<?php
/**
 * Contrato del almacén de eventos donde se guardan los Cursillos.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * La implementación real usa The Events Calendar; los tests usan una en memoria.
 */
interface AlmacenEventos {

	/**
	 * Identificador del evento creado a partir de una clave de origen, o null.
	 */
	public function buscar( string $clave ): ?int;

	/**
	 * Indica si el evento se ha descartado a mano (por ejemplo, enviado a la papelera).
	 * Un evento descartado no se vuelve a crear ni se actualiza.
	 */
	public function descartado( int $evento_id ): bool;

	/**
	 * Huella guardada del evento, para detectar cambios.
	 */
	public function huella( int $evento_id ): string;

	/**
	 * Crea el evento y devuelve su identificador.
	 */
	public function crear( Cursillo $cursillo ): int;

	/**
	 * Actualiza solo los datos que vienen del servicio: título, fechas y estado.
	 */
	public function actualizar( int $evento_id, Cursillo $cursillo ): void;

	/**
	 * Eventos sincronizados que empiezan entre dos fechas (Y-m-d), como clave => id.
	 *
	 * @return array<string,int>
	 */
	public function sincronizados_entre( string $desde, string $hasta ): array;
}
