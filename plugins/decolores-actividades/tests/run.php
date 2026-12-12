<?php
/**
 * Tests sin dependencias. Uso: php tests/run.php
 *
 * @package DeColores\Actividades
 */

declare( strict_types=1 );

namespace DeColores\Actividades\Tests;

use DeColores\Actividades\Agenda;
use DeColores\Actividades\Cursillo;
use DeColores\Actividades\Fechas;
use DeColores\Actividades\Ical;
use DeColores\Actividades\SelectorImagen;
use DeColores\Actividades\Textos;
use DeColores\Actividades\Parser;
use DeColores\Actividades\ServicioException;
use DeColores\Actividades\Sincronizador;

$base = dirname( __DIR__ ) . '/includes/';
foreach ( array( 'Cursillo', 'ServicioException', 'Parser', 'AlmacenEventos', 'Sincronizador', 'Fechas', 'SelectorImagen', 'Textos', 'Agenda', 'Ical' ) as $clase ) {
	require $base . $clase . '.php';
}
require __DIR__ . '/AlmacenMemoria.php';

$fallos = 0;
$total  = 0;

function prueba( string $nombre, callable $fn ): void {
	global $fallos, $total;
	++$total;
	try {
		$fn();
		echo "  ✓ {$nombre}\n";
	} catch ( \Throwable $e ) {
		++$fallos;
		echo "  ✗ {$nombre}\n      " . $e->getMessage() . "\n";
	}
}

function igual( mixed $esperado, mixed $real, string $que = '' ): void {
	if ( $esperado !== $real ) {
		throw new \RuntimeException( ( $que ? "{$que}: " : '' ) . 'esperado ' . var_export( $esperado, true ) . ', obtenido ' . var_export( $real, true ) );
	}
}

$json = (string) file_get_contents( __DIR__ . '/fixtures/servicio.json' );

echo "Parser\n";

prueba( 'filtra por diócesis y descarta registros no válidos', function () use ( $json ) {
	$p = new Parser();
	$c = $p->parse( $json, '46' );
	igual( 2, count( $c ), 'cursillos' );
	igual( 2, count( $p->avisos ), 'avisos (fecha imposible y registro no válido)' );
} );

prueba( 'interpreta número, tipo y anulación', function () use ( $json ) {
	[ $dic, $feb ] = ( new Parser() )->parse( $json, '46' );
	igual( null, $dic->numero );
	igual( true, $dic->anulado );
	igual( 'Cursillo', $dic->titulo() );
	igual( 171, $feb->numero );
	igual( false, $feb->anulado );
	igual( 'Mixto', $feb->tipo );
	igual( 'Cursillo nº 171', $feb->titulo() );
	igual( '46-2027-02-18', $feb->clave() );
	igual( 'Valencia', $feb->diocesis );
} );

prueba( 'otra diócesis no recibe los de Valencia', function () use ( $json ) {
	$c = ( new Parser() )->parse( $json, '28' );
	igual( 1, count( $c ) );
	igual( 300, $c[0]->numero );
} );

prueba( 'sin diócesis lee los Cursillos de todas', function () use ( $json ) {
	$c = ( new Parser() )->parse( $json, '' );
	igual( array( '46', '28' ), array_values( array_unique( array_map( fn( $x ) => $x->diocesis_id, $c ) ) ) );
	igual( 'Getafe', $c[2]->diocesis );
} );

prueba( 'un JSON no válido lanza error', function () {
	try {
		( new Parser() )->parse( '<html>Error 500</html>', '46' );
	} catch ( ServicioException $e ) {
		return;
	}
	throw new \RuntimeException( 'no lanzó ServicioException' );
} );

prueba( 'una respuesta sin lista de cursillos lanza error', function () {
	try {
		( new Parser() )->parse( '{"total":0}', '46' );
	} catch ( ServicioException $e ) {
		return;
	}
	throw new \RuntimeException( 'no lanzó ServicioException' );
} );

prueba( 'un Cursillo repetido no se duplica', function () {
	$r = '{"cursillos":[{"fecha_inicio":"2027-02-18","fecha_final":"2027-02-21","numero":"171","tipo":"Mixto","anulado":false,"diocesis_id":"46"},{"fecha_inicio":"2027-02-18","fecha_final":"2027-02-21","numero":"171","tipo":"Mixto","anulado":true,"diocesis_id":"46"}]}';
	$c = ( new Parser() )->parse( $r, '46' );
	igual( 1, count( $c ) );
	igual( true, $c[0]->anulado, 'prevalece el último' );
} );

prueba( 'interpreta la ficha de una diócesis', function () {
	$f = ( new Parser() )->parse_diocesis( (string) file_get_contents( __DIR__ . '/fixtures/diocesis-46.json' ) );
	igual( 'Valencia', $f['nombre'] );
	igual( 'informacion@cursillosvalencia.es', $f['email'] );
	igual( '644 433 596', $f['telefono'] );
	igual( 'http://www.cursillosvalencia.es', $f['web'] );
	igual( 'http://www.instagram.com/cursilloscristiandadvalencia', $f['instagram'] );
} );

prueba( 'una ficha de diócesis sin nombre lanza error', function () {
	try {
		( new Parser() )->parse_diocesis( '{"error":"no existe"}' );
	} catch ( ServicioException $e ) {
		return;
	}
	throw new \RuntimeException( 'no lanzó ServicioException' );
} );

echo "Cursillo\n";

prueba( 'la huella cambia si cambia un dato del servicio', function () {
	$a = new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, 'p@e.es' );
	$b = new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', true, 'p@e.es' );
	$c = new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, 'p@e.es' );
	igual( true, $a->huella() !== $b->huella() );
	igual( $a->huella(), $c->huella() );
} );

echo "Fechas\n";

prueba( 'mismo mes', fn() => igual( 'Del 18 al 21 de febrero de 2027', Fechas::intervalo( '2027-02-18', '2027-02-21' ) ) );
prueba( 'meses distintos', fn() => igual( 'Del 29 de octubre al 1 de noviembre de 2027', Fechas::intervalo( '2027-10-29', '2027-11-01' ) ) );
prueba( 'años distintos', fn() => igual( 'Del 30 de diciembre de 2026 al 2 de enero de 2027', Fechas::intervalo( '2026-12-30', '2027-01-02' ) ) );
prueba( 'un solo día', fn() => igual( '5 de marzo de 2027', Fechas::intervalo( '2027-03-05', '2027-03-05' ) ) );
prueba( 'fecha larga con día de la semana', function () {
	igual( 'jueves, 18 de febrero de 2027', Fechas::larga( '2027-02-18' ) );
	igual( 'domingo, 21 de febrero de 2027', Fechas::larga( '2027-02-21 23:59:59' ) );
} );

echo "Sincronizador\n";

$hoy = '2026-12-12';

prueba( 'la primera sincronización crea los eventos', function () use ( $json, $hoy ) {
	$almacen = new AlmacenMemoria();
	$r       = ( new Sincronizador( $almacen ) )->sincronizar( ( new Parser() )->parse( $json, '46' ), $hoy );
	igual( 2, $r['creados'] );
	igual( 1, $r['anulados'] );
	igual( 2, count( $almacen->eventos ) );
} );

prueba( 'sincronizar dos veces no duplica', function () use ( $json, $hoy ) {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar( ( new Parser() )->parse( $json, '46' ), $hoy );
	$r = $s->sincronizar( ( new Parser() )->parse( $json, '46' ), $hoy );
	igual( 0, $r['creados'] );
	igual( 2, $r['sin_cambios'] );
	igual( 2, count( $almacen->eventos ) );
} );

prueba( 'una anulación posterior actualiza el evento', function () use ( $hoy ) {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ) ), $hoy );
	$r = $s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', true, '' ) ), $hoy );
	igual( 1, $r['actualizados'] );
	igual( true, $almacen->eventos['46-2027-02-18']['anulado'] );
} );

prueba( 'lo completado a mano no se pierde al actualizar', function () use ( $hoy ) {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ) ), $hoy );
	$almacen->eventos['46-2027-02-18']['lugar'] = 'Casa de Espiritualidad';
	$s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-22', 171, 'Mixto', false, '' ) ), $hoy );
	igual( 'Casa de Espiritualidad', $almacen->eventos['46-2027-02-18']['lugar'] );
	igual( '2027-02-22', $almacen->eventos['46-2027-02-18']['fin'] );
} );

prueba( 'un evento en la papelera no se recrea ni se actualiza', function () use ( $hoy ) {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ) ), $hoy );
	$almacen->eventos['46-2027-02-18']['papelera'] = true;
	$r = $s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', true, '' ) ), $hoy );
	igual( 1, $r['descartados'] );
	igual( 0, $r['creados'] );
	igual( false, $almacen->eventos['46-2027-02-18']['anulado'] );
} );

prueba( 'un Cursillo futuro que desaparece se informa y no se borra', function () use ( $hoy ) {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar(
		array(
			new Cursillo( '46', '2027-01-10', '2027-01-13', 170, 'Mixto', false, '' ),
			new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ),
		),
		$hoy
	);
	$r = $s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ) ), $hoy );
	igual( array( '46-2027-01-10' ), $r['desaparecidos'] );
	igual( 2, count( $almacen->eventos ) );
} );

prueba( 'los Cursillos ya pasados que dejan de venir no se informan', function () {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar( array( new Cursillo( '46', '2026-12-04', '2026-12-07', null, 'Mixto', false, '' ) ), '2026-12-01' );
	$r = $s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ) ), '2026-12-12' );
	igual( array(), $r['desaparecidos'] );
} );

prueba( 'los Cursillos posteriores al periodo de la respuesta no se informan', function () use ( $hoy ) {
	$almacen = new AlmacenMemoria();
	$s       = new Sincronizador( $almacen );
	$s->sincronizar( array( new Cursillo( '46', '2027-06-03', '2027-06-06', 173, 'Mixto', false, '' ) ), $hoy );
	$r = $s->sincronizar( array( new Cursillo( '46', '2027-02-18', '2027-02-21', 171, 'Mixto', false, '' ) ), $hoy );
	igual( array(), $r['desaparecidos'] );
} );

echo "Textos\n";

prueba( 'nombres de diócesis', function () {
	igual( 'Valencia', Textos::nombre_propio( 'VALENCIA' ) );
	igual( 'Santiago de Compostela', Textos::nombre_propio( 'SANTIAGO DE COMPOSTELA' ) );
	igual( 'Orihuela-Alicante', Textos::nombre_propio( 'ORIHUELA-ALICANTE' ) );
	igual( 'Segorbe-Castellón', Textos::nombre_propio( 'segorbe-castellón' ) );
	igual( 'Ciudad Rodrigo', Textos::nombre_propio( 'CIUDAD  RODRIGO' ) );
} );

prueba( 'plantilla del extracto', function () {
	$p = 'Cursillo de Cristiandad {tipo} de la diócesis de {diocesis}. {fechas}.';
	igual( 'Cursillo de Cristiandad mixto de la diócesis de Valencia. Del 18 al 21 de febrero de 2027.', Textos::rellenar( $p, array( 'tipo' => 'mixto', 'diocesis' => 'Valencia', 'fechas' => 'Del 18 al 21 de febrero de 2027' ) ) );
	igual( 'Cursillo de Cristiandad de la diócesis de Valencia.', Textos::rellenar( $p, array( 'tipo' => '', 'diocesis' => 'Valencia', 'fechas' => '' ) ) );
} );

echo "SelectorImagen\n";

prueba( 'sin imágenes no elige ninguna', fn() => igual( null, SelectorImagen::elegir( '46-2027-02-18', array() ) ) );
prueba( 'la misma clave da siempre la misma imagen', fn() => igual( SelectorImagen::elegir( '46-2027-02-18', array( 7, 8, 9 ) ), SelectorImagen::elegir( '46-2027-02-18', array( 7, 8, 9 ) ) ) );
prueba( 'reparte entre todas las imágenes', function () {
	$usadas = array();
	foreach ( range( 1, 40 ) as $n ) {
		$usadas[ SelectorImagen::elegir( '46-2027-' . $n, array( 7, 8, 9 ) ) ] = true;
	}
	igual( 3, count( $usadas ) );
} );

echo "\nAgenda de otras diócesis\n";

$agenda = static function ( string $diocesis, string $inicio, string $final, string $tipo = 'Mixto', bool $anulado = false ): Cursillo {
	return new Cursillo( substr( md5( $diocesis ), 0, 4 ), $inicio, $final, null, $tipo, $anulado, '', $diocesis );
};

prueba( 'quita los terminados y ordena por fecha y diócesis', function () use ( $agenda ) {
	$lista = Agenda::proximos(
		array(
			$agenda( 'Valencia', '2027-03-04', '2027-03-07' ),
			$agenda( 'Getafe', '2026-12-10', '2026-12-13' ),
			$agenda( 'Bilbao', '2026-11-01', '2026-11-04' ),
			$agenda( 'Almería', '2027-03-04', '2027-03-07' ),
		),
		'2026-12-12'
	);
	igual( array( 'Getafe', 'Almería', 'Valencia' ), array_map( fn( $c ) => $c->diocesis, $lista ) );
} );

prueba( 'un Cursillo que se está celebrando sigue en la lista y se marca en curso', function () use ( $agenda ) {
	$c = $agenda( 'Getafe', '2026-12-10', '2026-12-13' );
	igual( 1, count( Agenda::proximos( array( $c ), '2026-12-13' ) ) );
	igual( true, Agenda::en_curso( $c, '2026-12-12' ) );
	igual( false, Agenda::en_curso( $c, '2026-12-09' ) );
} );

prueba( 'opciones de los filtros sin repetir', function () use ( $agenda ) {
	$f = Agenda::filtros(
		array(
			$agenda( 'Valencia', '2027-02-18', '2027-02-21', 'Mixto' ),
			$agenda( 'Getafe', '2027-02-25', '2027-02-28', 'mixto' ),
			$agenda( 'Almería', '2027-01-14', '2027-01-17', 'Jóvenes' ),
			$agenda( 'Ávila', '2027-01-21', '2027-01-24', 'Mixto' ),
		)
	);
	igual( array( '2027-01' => 'Enero de 2027', '2027-02' => 'Febrero de 2027' ), $f['meses'] );
	igual( array( 'Almería', 'Ávila', 'Getafe', 'Valencia' ), array_values( $f['diocesis'] ) );
	igual( 2, count( $f['tipos'] ) );
} );

prueba( 'día y mes abreviado', fn() => igual( array( 'dia' => '4', 'mes' => 'mar' ), Agenda::dia_y_mes( '2027-03-04' ) ) );

echo "\nCalendario de suscripción\n";

$evento_ical = array(
	'uid'         => '46-2027-02-18@cursillosvalencia.es',
	'inicio'      => '2027-02-18 00:00:00',
	'fin'         => '2027-02-21 23:59:59',
	'inicio_utc'  => '2027-02-17 23:00:00',
	'fin_utc'     => '2027-02-21 22:59:59',
	'todo_dia'    => true,
	'titulo'      => 'Cursillo nº 171',
	'descripcion' => "Cursillo Mixto, diócesis de Valencia.\nMás información en la web.",
	'url'         => 'https://www.cursillosvalencia.es/evento/cursillo-171/',
	'lugar'       => 'Casa de Espiritualidad; Godella',
	'anulado'     => false,
);

prueba( 'un Cursillo de varios días ocupa hasta el último día incluido', function () use ( $evento_ical ) {
	$ics = Ical::generar( array( $evento_ical ), 'Cursillos', '2026-12-12 10:00:00' );
	igual( true, str_contains( $ics, "DTSTART;VALUE=DATE:20270218\r\n" ), 'inicio' );
	igual( true, str_contains( $ics, "DTEND;VALUE=DATE:20270222\r\n" ), 'fin exclusivo' );
	igual( true, str_contains( $ics, "STATUS:CONFIRMED" ), 'estado' );
	igual( true, str_starts_with( $ics, "BEGIN:VCALENDAR\r\n" ) && str_ends_with( $ics, "END:VCALENDAR\r\n" ), 'envoltura' );
} );

prueba( 'un Cursillo anulado se publica como cancelado', function () use ( $evento_ical ) {
	$ics = Ical::generar( array( array( 'anulado' => true ) + $evento_ical ), 'Cursillos', '2026-12-12 10:00:00' );
	igual( true, str_contains( $ics, 'STATUS:CANCELLED' ) );
} );

prueba( 'escapa comas, puntos y coma y saltos de línea', function () {
	igual( 'Casa\\; Godella\\, Valencia\\nSegunda', Ical::texto( "Casa; Godella, Valencia\nSegunda" ) );
} );

prueba( 'parte las líneas largas sin romper letras acentuadas', function () {
	$linea = 'DESCRIPTION:' . str_repeat( 'á', 60 );
	$plegada = Ical::plegar( $linea );
	foreach ( explode( "\r\n", $plegada ) as $parte ) {
		if ( strlen( $parte ) > 75 || ! mb_check_encoding( $parte, 'UTF-8' ) ) {
			throw new \RuntimeException( 'línea no válida: ' . strlen( $parte ) );
		}
	}
	igual( $linea, str_replace( "\r\n ", '', $plegada ) );
} );

echo "\n" . ( $total - $fallos ) . "/{$total} pruebas correctas\n";
exit( $fallos ? 1 : 0 );
