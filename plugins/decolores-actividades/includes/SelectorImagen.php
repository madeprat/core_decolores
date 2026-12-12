<?php
/**
 * Elección estable de una imagen del grupo para cada actividad.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress, para poder probarlo.
 */
final class SelectorImagen {

	/**
	 * Devuelve siempre la misma imagen para la misma clave, repartiendo entre todas.
	 *
	 * @param string $clave    Clave de la actividad.
	 * @param int[]  $imagenes Identificadores de las imágenes del grupo.
	 */
	public static function elegir( string $clave, array $imagenes ): ?int {
		$imagenes = array_values( array_filter( array_map( 'intval', $imagenes ) ) );
		if ( ! $imagenes ) {
			return null;
		}
		return $imagenes[ crc32( $clave ) % count( $imagenes ) ];
	}
}
