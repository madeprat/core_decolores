<?php
/**
 * Dónde está cada diócesis de España y cada país desde el que se puede rezar. Sin dependencias de WordPress.
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Coordenadas de la sede de cada diócesis (aproximadas, para el globo) y de cada país (su centro).
 */
final class Lugares {

	/** Diócesis de España: nombre normalizado → [latitud, longitud, nombre para mostrar]. */
	private const DIOCESIS = array(
		'ALBACETE'                       => array( 38.99, -1.86, 'Albacete' ),
		'ALCALA DE HENARES'              => array( 40.48, -3.36, 'Alcalá de Henares' ),
		'ALMERIA'                        => array( 36.84, -2.46, 'Almería' ),
		'ASTORGA'                        => array( 42.46, -6.06, 'Astorga' ),
		'AVILA'                          => array( 40.66, -4.70, 'Ávila' ),
		'BARBASTRO-MONZON'               => array( 42.04, 0.13, 'Barbastro-Monzón' ),
		'BARCELONA'                      => array( 41.39, 2.17, 'Barcelona' ),
		'BILBAO'                         => array( 43.26, -2.93, 'Bilbao' ),
		'BURGOS'                         => array( 42.34, -3.70, 'Burgos' ),
		'CADIZ Y CEUTA'                  => array( 36.53, -6.29, 'Cádiz y Ceuta' ),
		'CALAHORRA Y LA CALZADA-LOGRONO' => array( 42.47, -2.45, 'Calahorra y La Calzada-Logroño' ),
		'CANARIAS'                       => array( 28.12, -15.43, 'Canarias' ),
		'CARTAGENA'                      => array( 37.99, -1.13, 'Cartagena' ),
		'CIUDAD REAL'                    => array( 38.99, -3.93, 'Ciudad Real' ),
		'CIUDAD RODRIGO'                 => array( 40.60, -6.53, 'Ciudad Rodrigo' ),
		'CORIA-CACERES'                  => array( 39.47, -6.37, 'Coria-Cáceres' ),
		'CORDOBA'                        => array( 37.89, -4.78, 'Córdoba' ),
		'CUENCA'                         => array( 40.07, -2.14, 'Cuenca' ),
		'GETAFE'                         => array( 40.31, -3.73, 'Getafe' ),
		'GIRONA'                         => array( 41.98, 2.82, 'Girona' ),
		'GRANADA'                        => array( 37.18, -3.60, 'Granada' ),
		'GUADIX'                         => array( 37.30, -3.14, 'Guadix' ),
		'HUELVA'                         => array( 37.26, -6.95, 'Huelva' ),
		'HUESCA'                         => array( 42.14, -0.41, 'Huesca' ),
		'IBIZA'                          => array( 38.91, 1.43, 'Ibiza' ),
		'JACA'                           => array( 42.57, -0.55, 'Jaca' ),
		'JAEN'                           => array( 37.78, -3.79, 'Jaén' ),
		'JEREZ'                          => array( 36.69, -6.14, 'Jerez' ),
		'LEON'                           => array( 42.60, -5.57, 'León' ),
		'LLEIDA'                         => array( 41.62, 0.62, 'Lleida' ),
		'LUGO'                           => array( 43.01, -7.56, 'Lugo' ),
		'MADRID'                         => array( 40.42, -3.70, 'Madrid' ),
		'MALAGA'                         => array( 36.72, -4.42, 'Málaga' ),
		'MALLORCA'                       => array( 39.57, 2.65, 'Mallorca' ),
		'MENORCA'                        => array( 40.00, 3.84, 'Menorca' ),
		'MERIDA-BADAJOZ'                 => array( 38.88, -6.97, 'Mérida-Badajoz' ),
		'MONDONEDO-FERROL'               => array( 43.48, -8.23, 'Mondoñedo-Ferrol' ),
		'ORENSE'                         => array( 42.34, -7.86, 'Ourense' ),
		'ORIHUELA-ALICANTE'              => array( 38.35, -0.48, 'Orihuela-Alicante' ),
		'OSMA-SORIA'                     => array( 41.76, -2.46, 'Osma-Soria' ),
		'OVIEDO'                         => array( 43.36, -5.85, 'Oviedo' ),
		'PALENCIA'                       => array( 42.01, -4.53, 'Palencia' ),
		'PAMPLONA Y TUDELA'              => array( 42.81, -1.64, 'Pamplona y Tudela' ),
		'PLASENCIA'                      => array( 40.03, -6.09, 'Plasencia' ),
		'SALAMANCA'                      => array( 40.97, -5.66, 'Salamanca' ),
		'SAN SEBASTIAN'                  => array( 43.32, -1.98, 'San Sebastián' ),
		'SANT FELIU DE LLOBREGAT'        => array( 41.38, 2.04, 'Sant Feliu de Llobregat' ),
		'SANTANDER'                      => array( 43.46, -3.80, 'Santander' ),
		'SANTIAGO DE COMPOSTELA'         => array( 42.88, -8.54, 'Santiago de Compostela' ),
		'SEGORBE-CASTELLON'              => array( 39.99, -0.05, 'Segorbe-Castellón' ),
		'SEGOVIA'                        => array( 40.95, -4.12, 'Segovia' ),
		'SEVILLA'                        => array( 37.39, -5.98, 'Sevilla' ),
		'SIGUENZA-GUADALAJARA'           => array( 40.63, -3.17, 'Sigüenza-Guadalajara' ),
		'SOLSONA'                        => array( 41.99, 1.52, 'Solsona' ),
		'TARAZONA'                       => array( 41.90, -1.72, 'Tarazona' ),
		'TARRAGONA'                      => array( 41.12, 1.25, 'Tarragona' ),
		'TENERIFE'                       => array( 28.47, -16.25, 'Tenerife' ),
		'TERRASSA'                       => array( 41.56, 2.01, 'Terrassa' ),
		'TERUEL Y ALBARRACIN'            => array( 40.34, -1.11, 'Teruel y Albarracín' ),
		'TOLEDO'                         => array( 39.86, -4.03, 'Toledo' ),
		'TORTOSA'                        => array( 40.81, 0.52, 'Tortosa' ),
		'TUI-VIGO'                       => array( 42.24, -8.72, 'Tui-Vigo' ),
		'URGELL'                         => array( 42.36, 1.46, 'Urgell' ),
		'VALENCIA'                       => array( 39.47, -0.38, 'Valencia' ),
		'VALLADOLID'                     => array( 41.65, -4.72, 'Valladolid' ),
		'VIC'                            => array( 41.93, 2.25, 'Vic' ),
		'VITORIA'                        => array( 42.85, -2.67, 'Vitoria' ),
		'ZAMORA'                         => array( 41.50, -5.75, 'Zamora' ),
		'ZARAGOZA'                       => array( 41.65, -0.88, 'Zaragoza' ),
	);

	/** Otras formas de escribir una diócesis → su nombre normalizado. */
	private const ALIAS = array(
		'CADIZ'                      => 'CADIZ Y CEUTA',
		'LOGRONO'                    => 'CALAHORRA Y LA CALZADA-LOGRONO',
		'LAS PALMAS'                 => 'CANARIAS',
		'MURCIA'                     => 'CARTAGENA',
		'IBIZA Y FORMENTERA'         => 'IBIZA',
		'JEREZ DE LA FRONTERA'       => 'JEREZ',
		'OURENSE'                    => 'ORENSE',
		'PAMPLONA'                   => 'PAMPLONA Y TUDELA',
		'SAN CRISTOBAL DE LA LAGUNA' => 'TENERIFE',
		'TERUEL'                     => 'TERUEL Y ALBARRACIN',
	);

	/** Países desde los que se puede rezar: código ISO → [latitud, longitud]. El nombre lo pone el navegador en cada idioma. */
	public const PAISES = array(
		'ES' => array( 40.2, -3.7 ),
		'AR' => array( -34.6, -64.0 ),
		'BO' => array( -16.5, -64.7 ),
		'BR' => array( -10.8, -52.9 ),
		'CL' => array( -33.4, -70.6 ),
		'CO' => array( 4.6, -74.1 ),
		'CR' => array( 9.9, -84.1 ),
		'CU' => array( 21.5, -79.4 ),
		'DO' => array( 18.7, -70.2 ),
		'EC' => array( -1.8, -78.2 ),
		'SV' => array( 13.7, -88.9 ),
		'GT' => array( 15.5, -90.3 ),
		'HN' => array( 14.8, -86.6 ),
		'MX' => array( 23.6, -102.6 ),
		'NI' => array( 12.9, -85.2 ),
		'PA' => array( 8.5, -80.1 ),
		'PY' => array( -23.4, -58.4 ),
		'PE' => array( -9.2, -75.0 ),
		'PR' => array( 18.2, -66.5 ),
		'UY' => array( -32.5, -55.8 ),
		'VE' => array( 7.1, -66.2 ),
		'US' => array( 39.8, -98.6 ),
		'CA' => array( 56.1, -106.3 ),
		'PT' => array( 39.6, -8.0 ),
		'FR' => array( 46.6, 2.4 ),
		'IT' => array( 42.8, 12.6 ),
		'DE' => array( 51.2, 10.4 ),
		'GB' => array( 54.0, -2.5 ),
		'IE' => array( 53.4, -8.2 ),
		'BE' => array( 50.6, 4.6 ),
		'NL' => array( 52.2, 5.5 ),
		'CH' => array( 46.8, 8.2 ),
		'AT' => array( 47.6, 14.1 ),
		'PL' => array( 52.1, 19.4 ),
		'HU' => array( 47.2, 19.4 ),
		'HR' => array( 45.1, 15.2 ),
		'MT' => array( 35.9, 14.4 ),
		'AD' => array( 42.5, 1.6 ),
		'MA' => array( 31.8, -7.1 ),
		'GQ' => array( 1.6, 10.3 ),
		'NG' => array( 9.1, 8.7 ),
		'KE' => array( -0.0, 37.9 ),
		'ZA' => array( -30.6, 22.9 ),
		'PH' => array( 12.9, 121.8 ),
		'KR' => array( 35.9, 127.8 ),
		'JP' => array( 36.2, 138.3 ),
		'IN' => array( 20.6, 79.0 ),
		'AU' => array( -25.3, 133.8 ),
	);

	/**
	 * «MÉRIDA - BADAJOZ» → «MERIDA-BADAJOZ»; «CARTAGENA (Murcia)» → «CARTAGENA».
	 */
	public static function normalizar( string $nombre ): string {
		$nombre = (string) preg_replace( '/\s*\(.*?\)\s*/u', ' ', $nombre );
		$nombre = strtr(
			mb_strtoupper( $nombre, 'UTF-8' ),
			array( 'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N', 'À' => 'A', 'È' => 'E', 'Ò' => 'O', 'Ï' => 'I', 'Ç' => 'C' )
		);
		$nombre = (string) preg_replace( '/\s*-\s*/', '-', $nombre );
		return trim( (string) preg_replace( '/\s+/', ' ', $nombre ) );
	}

	/**
	 * @return array{0: float, 1: float}|null
	 */
	public static function diocesis( string $nombre ): ?array {
		$clave = self::clave( $nombre );
		return $clave ? array( self::DIOCESIS[ $clave ][0], self::DIOCESIS[ $clave ][1] ) : null;
	}

	/**
	 * Nombre normalizado canónico de una diócesis, o '' si no se conoce.
	 */
	public static function clave( string $nombre ): string {
		$n = self::normalizar( $nombre );
		$n = self::ALIAS[ $n ] ?? $n;
		return isset( self::DIOCESIS[ $n ] ) ? $n : '';
	}

	/**
	 * Origen de una palanca: «d:VALENCIA» (una diócesis de España) o «p:GT» (un país).
	 *
	 * @return array{0: float, 1: float}|null
	 */
	public static function origen( string $codigo ): ?array {
		if ( str_starts_with( $codigo, 'p:' ) ) {
			return self::PAISES[ substr( $codigo, 2 ) ] ?? null;
		}
		if ( str_starts_with( $codigo, 'd:' ) && isset( self::DIOCESIS[ substr( $codigo, 2 ) ] ) ) {
			$d = self::DIOCESIS[ substr( $codigo, 2 ) ];
			return array( $d[0], $d[1] );
		}
		return null;
	}

	/**
	 * Diócesis para la lista de orígenes.
	 *
	 * @return array<string, string> Nombre normalizado → nombre para mostrar, por orden alfabético.
	 */
	public static function lista_diocesis(): array {
		$lista = array_map( static fn( array $d ): string => $d[2], self::DIOCESIS );
		asort( $lista );
		return $lista;
	}
}
