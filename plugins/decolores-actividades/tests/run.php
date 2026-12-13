<?php
/**
 * Tests sin dependencias. Uso: php tests/run.php
 *
 * @package DeColores\Actividades
 */

declare( strict_types=1 );

namespace DeColores\Actividades\Tests;

use DeColores\Actividades\Actividad;
use DeColores\Actividades\Agenda;
use DeColores\Actividades\LectorHoja;
use DeColores\Actividades\PlanCarga;
use DeColores\Actividades\Programacion;
use DeColores\Actividades\Cursillo;
use DeColores\Actividades\EscritorHoja;
use DeColores\Actividades\Fechas;
use DeColores\Actividades\Ical;
use DeColores\Actividades\ImagenEvento;
use DeColores\Actividades\SelectorImagen;
use DeColores\Actividades\Textos;
use DeColores\Actividades\Parser;
use DeColores\Actividades\Publicaciones;
use DeColores\Actividades\ServicioException;
use DeColores\Actividades\Sincronizador;

require __DIR__ . '/stubs.php';

$base = dirname( __DIR__ ) . '/includes/';
foreach ( array( 'Cursillo', 'ServicioException', 'Parser', 'AlmacenEventos', 'Sincronizador', 'Fechas', 'SelectorImagen', 'Textos', 'Agenda', 'Ical', 'Actividad', 'LectorHoja', 'Programacion', 'PlanCarga', 'EscritorHoja', 'ImagenEvento', 'Publicaciones' ) as $clase ) {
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

prueba( 'tipo de Cursillo conocido y desconocido', fn() => igual( array( 'Mixto', 'Jóvenes', 'Otro' ), array( Textos::tipo_cursillo( 'MIXTO' ), Textos::tipo_cursillo( 'jovenes' ), Textos::tipo_cursillo( 'Otro' ) ) ) );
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

echo "\nProgramación desde Excel\n";

$xlsx = LectorHoja::xlsx( __DIR__ . '/fixtures/actividades.xlsx' );
$prog = ( new Programacion( 'Cursillo' ) )->interpretar( $xlsx );

prueba( 'lee la hoja «Actividades» aunque no sea la primera y salta filas vacías', function () use ( $xlsx ) {
	igual( 'Título', $xlsx[1][0] );
	igual( false, isset( $xlsx[4] ) );
	igual( 'Peregrinación', $xlsx[20][0] );
} );

prueba( 'entiende fechas y horas de Excel y escritas a mano', function () use ( $prog ) {
	$a = $prog['actividades'];
	igual( array( '2027-01-23', '18:30', '2027-01-23', '20:00' ), array( $a[0]->fecha_inicio, $a[0]->hora_inicio, $a[0]->fecha_fin, $a[0]->hora_fin ) );
	igual( array( '2027-11-27', '2027-11-28', true ), array( $a[1]->fecha_inicio, $a[1]->fecha_fin, $a[1]->todo_dia() ) );
	igual( array( '20:00', '21:00' ), array( $a[2]->hora_inicio, $a[2]->hora_fin ), 'sin hora de fin, una hora' );
	igual( 'https://cursillosvalencia.es', $a[2]->enlace );
	igual( array( '2027-04-10', '09:00' ), array( $a[3]->fecha_inicio, $a[3]->hora_inicio ) );
	igual( 4, count( $a ) );
} );

prueba( 'explica cada fila con error y rechaza los Cursillos y las repetidas', function () use ( $prog ) {
	igual( 4, count( $prog['errores'] ), implode( ' / ', $prog['errores'] ) );
	igual( true, str_starts_with( $prog['errores'][0], 'Fila 6: falta el título' ) );
	igual( true, str_contains( $prog['errores'][1], '«31/02/2027» no es válida' ) );
	igual( true, str_contains( $prog['errores'][2], 'los Cursillos llegan solos' ) );
	igual( true, str_contains( $prog['errores'][3], 'repetida (igual que la fila 2)' ) );
} );

prueba( 'lee CSV con punto y coma en Windows-1252 y con comas en UTF-8', function () {
	$excel  = mb_convert_encoding( "Título;Fecha\r\nRetiro de Adviento;27/11/2027\r\n", 'Windows-1252', 'UTF-8' );
	$google = "\xEF\xBB\xBFTítulo,Fecha,Descripción\nUltreya,2027-01-23,\"Texto, con coma\"\n";
	igual( array( 1 => array( 'Título', 'Fecha' ), 2 => array( 'Retiro de Adviento', '27/11/2027' ) ), LectorHoja::csv( $excel ) );
	igual( 'Texto, con coma', LectorHoja::csv( $google )[2][2] );
	igual( '2027-01-23', ( new Programacion() )->interpretar( LectorHoja::csv( $google ) )['actividades'][0]->fecha_inicio );
} );

prueba( 'acepta las columnas en inglés de la plantilla de The Events Calendar', function () {
	$filas = array( 1 => array( 'Event Name', 'Event Start Date', 'Event Start Time' ), 2 => array( 'Ultreya', '2027-01-23', '18:30' ) );
	igual( '18:30', ( new Programacion() )->interpretar( $filas )['actividades'][0]->hora_inicio );
} );

prueba( 'sin las columnas mínimas lo dice claramente', function () {
	$r = ( new Programacion() )->interpretar( array( 1 => array( 'Nombre del cura', 'Teléfono' ), 2 => array( 'Juan', '600' ) ) );
	igual( 0, count( $r['actividades'] ) );
	igual( true, str_contains( $r['errores'][0], 'Fecha de inicio' ) );
} );

prueba( 'la clave ignora mayúsculas y acentos del título', fn() => igual(
	( new Actividad( 'Ultreya Diocesana', '2027-01-23', '', '2027-01-23', '' ) )->clave(),
	( new Actividad( 'ultreya diocesána', '2027-01-23', '18:00', '2027-01-23', '19:00' ) )->clave()
) );

$act = fn( string $t, string $f, string $h = '' ) => new Actividad( $t, $f, $h, $f, $h ? '23:00' : '' );
$existe = fn( Actividad $a, int $id, ?string $huella = null ) => array( 'id' => $id, 'huella' => $huella ?? $a->huella(), 'inicio' => $a->fecha_inicio, 'titulo' => $a->titulo );

prueba( 'plan: crea, actualiza, deja igual y retira las futuras que faltan', function () use ( $act, $existe ) {
	$igual    = $act( 'Ultreya', '2027-01-23', '18:00' );
	$cambia   = $act( 'Retiro', '2027-03-06', '10:00' );
	$falta    = $act( 'Convivencia', '2027-05-01' );
	$pasada   = $act( 'Clausura', '2026-06-20' );
	$nueva    = $act( 'Escuela', '2027-02-08', '20:00' );
	$existentes = array(
		$igual->clave()  => $existe( $igual, 1 ),
		$cambia->clave() => $existe( $cambia, 2, 'otra' ),
		$falta->clave()  => $existe( $falta, 3 ),
		$pasada->clave() => $existe( $pasada, 4 ),
	);
	$plan = PlanCarga::calcular( array( $igual, $cambia, $nueva ), $existentes, '2026-12-12', false );
	igual( array( 'Escuela' ), array_map( fn( $a ) => $a->titulo, $plan['crear'] ) );
	igual( array( 2 ), array_keys( $plan['actualizar'] ) );
	igual( 1, $plan['sin_cambios'] );
	igual( array( 3 ), array_keys( $plan['retirar'] ), 'la pasada se conserva' );
} );

prueba( 'plan: con errores en el archivo no se retira nada', function () use ( $act, $existe ) {
	$falta = $act( 'Convivencia', '2027-05-01' );
	$plan  = PlanCarga::calcular( array( $act( 'Ultreya', '2027-01-23' ) ), array( $falta->clave() => $existe( $falta, 3 ) ), '2026-12-12', true );
	igual( array(), $plan['retirar'] );
} );

prueba( 'plan: una actividad de la papelera que vuelve al archivo se recupera, no se duplica', function () use ( $act, $existe ) {
	$retiro = $act( 'Retiro', '2027-11-27' );
	$falta  = $act( 'Convivencia', '2027-05-01' );
	$plan   = PlanCarga::calcular(
		array( $retiro, $act( 'Ultreya', '2027-01-23' ) ),
		array(
			$retiro->clave() => array( 'papelera' => true ) + $existe( $retiro, 7 ),
			$falta->clave()  => array( 'papelera' => true ) + $existe( $falta, 8 ),
		),
		'2026-12-12',
		false
	);
	igual( array( 7 ), array_keys( $plan['actualizar'] ), 'se recupera aunque no haya cambiado' );
	igual( 1, count( $plan['crear'] ) );
	igual( array(), $plan['retirar'], 'lo que ya está en la papelera no se vuelve a retirar' );
} );

prueba( 'la programación descargada, subida sin tocar, no cambia nada', function () {
	$originales = array(
		new Actividad( 'Ultreya diocesana', '2027-01-23', '18:30', '2027-01-23', '20:00', 'Ultreya', 'Parroquia San Juan', '', 'Encuentro mensual.', "Línea 1\nLínea 2 & <más>", 'https://cursillosvalencia.es' ),
		new Actividad( 'Retiro de Adviento', '2027-11-27', '', '2027-11-28', '', 'Retiro' ),
	);
	$ruta  = EscritorHoja::xlsx( dirname( __DIR__ ) . '/assets/plantilla-actividades.xlsx', array_map( array( EscritorHoja::class, 'fila' ), $originales ) );
	$leido = ( new Programacion() )->interpretar( LectorHoja::xlsx( $ruta ) );
	unlink( $ruta );
	igual( array(), $leido['errores'] );
	igual( array_map( fn( $a ) => $a->huella(), $originales ), array_map( fn( $a ) => $a->huella(), $leido['actividades'] ) );
} );

prueba( 'letras de columna', fn() => igual( array( 'A', 'K', 'Z', 'AA', 'AB' ), array_map( array( EscritorHoja::class, 'letra' ), array( 0, 10, 25, 26, 27 ) ) ) );

echo "\nKit para redes\n";

prueba( 'el texto quita las líneas con marcadores vacíos y no deja huecos dobles', function () {
	$plantilla = "{tipo}: {titulo}\nFecha: {fechas} {horario}\nLugar: {lugar}\n\n{resumen}\n\nMás información: {enlace}";
	igual(
		"Ultreya: Ultreya diocesana\nFecha: 23 de enero de 2027 18:30 – 20:00\n\nMás información: https://ejemplo.es/u/",
		Textos::rellenar_lineas( $plantilla, array( 'tipo' => 'Ultreya', 'titulo' => 'Ultreya diocesana', 'fechas' => '23 de enero de 2027', 'horario' => '18:30 – 20:00', 'lugar' => '', 'resumen' => '', 'enlace' => 'https://ejemplo.es/u/' ) )
	);
} );

$fuentes = dirname( __DIR__ ) . '/assets/fuentes';
if ( ImagenEvento::disponible() ) {
	$base_imagen = array( 'antetitulo' => 'Ultreya', 'titulo' => 'Trobada de joves a la Vall d’Uixó', 'fechas' => 'Dissabte, 23 de gener de 2027', 'horario' => '18:30 – 20:00', 'lugar' => 'Parròquia de Sant Joan', 'pie' => 'Cursillos de Cristiandad · Diócesis de Valencia', 'web' => 'cursillosvalencia.es', 'principal' => '#23364D', 'acento' => '#E8A33D', 'anulado' => false, 'foto' => '' );

	prueba( 'genera las imágenes en sus dos tamaños', function () use ( $fuentes, $base_imagen ) {
		$g = new ImagenEvento( $fuentes );
		igual( true, $g->fuentes_presentes() );
		foreach ( ImagenEvento::FORMATOS as $formato => [ $ancho, $alto ] ) {
			$info = getimagesizefromstring( $g->jpeg( $base_imagen, $formato ) );
			igual( array( $ancho, $alto, 'image/jpeg' ), array( $info[0], $info[1], $info['mime'] ), $formato );
		}
		$anulada = getimagesizefromstring( $g->jpeg( array( 'anulado' => true, 'foto' => '/no/existe.jpg' ) + $base_imagen, 'publicacion' ) );
		igual( 1350, $anulada[1], 'anulada y con foto que no existe' );
	} );

	prueba( 'parte los títulos largos sin pasarse del ancho', function () use ( $fuentes ) {
		$g      = new ImagenEvento( $fuentes );
		$lineas = $g->partir( 'Retiro de Adviento para matrimonios y dirigentes de la diócesis de Valencia', 'ExtraBold', 60, 912 );
		igual( true, count( $lineas ) >= 2 );
		foreach ( $lineas as $l ) {
			igual( true, $g->medir( $l, 'ExtraBold', 60 ) <= 912, $l );
		}
		igual( 'Retiro de Adviento para matrimonios y dirigentes de la diócesis de Valencia', implode( ' ', $lineas ) );
	} );
} else {
	echo "  (sin GD con FreeType: se omiten las pruebas de imagen)\n";
}

echo "\nPublicaciones en redes\n";
prueba( 'un Cursillo tiene anuncio, semana, víspera y en marcha', function () {
	$m = Publicaciones::momentos( '2027-02-18', '2027-02-21', true, false );
	igual( array( 'anuncio', 'semana', 'vispera', 'en_marcha' ), array_keys( $m ) );
	igual( array( 'desde' => '2026-12-20', 'hasta' => '2027-02-10' ), $m['anuncio'] );
	igual( array( 'desde' => '2027-02-11', 'hasta' => '2027-02-16' ), $m['semana'] );
	igual( array( 'desde' => '2027-02-17', 'hasta' => '2027-02-17' ), $m['vispera'] );
	igual( array( 'desde' => '2027-02-18', 'hasta' => '2027-02-21' ), $m['en_marcha'] );
} );
prueba( 'toca el momento de hoy, salvo si ya está publicado', function () {
	igual( '', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2026-12-13' ) );
	igual( 'anuncio', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2026-12-20' ) );
	igual( '', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2027-01-05', array( 'anuncio' ) ) );
	igual( 'semana', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2027-02-12', array( 'anuncio' ) ) );
	igual( 'semana', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2027-02-12' ), 'el anuncio sin hacer se salta' );
	igual( 'vispera', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2027-02-17' ) );
	igual( 'en_marcha', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2027-02-20' ) );
	igual( '', Publicaciones::toca( '2027-02-18', '2027-02-21', true, false, '2027-02-22' ) );
} );
prueba( 'una actividad tiene anuncio y víspera', function () {
	igual( array( 'anuncio', 'vispera' ), array_keys( Publicaciones::momentos( '2027-01-23', '2027-01-23', false, false ) ) );
	igual( 'anuncio', Publicaciones::toca( '2027-01-23', '', false, false, '2027-01-01' ) );
	igual( '', Publicaciones::toca( '2027-01-23', '', false, false, '2027-01-23' ) );
} );
prueba( 'un evento anulado tiene un único aviso hasta su fecha', function () {
	igual( 'anulado', Publicaciones::toca( '2027-02-18', '2027-02-21', true, true, '2026-12-13' ) );
	igual( '', Publicaciones::toca( '2027-02-18', '2027-02-21', true, true, '2026-12-13', array( 'anulado' ) ) );
	igual( '', Publicaciones::toca( '2027-02-18', '2027-02-21', true, true, '2027-02-22' ) );
} );
prueba( 'días que faltan', function () {
	igual( 7, Publicaciones::dias_hasta( '2027-02-18', '2027-02-11' ) );
	igual( 0, Publicaciones::dias_hasta( '2027-03-28', '2027-03-28' ) );
	igual( array(), Publicaciones::momentos( '', '', true, false ) );
} );

echo "\n" . ( $total - $fallos ) . "/{$total} pruebas correctas\n";
exit( $fallos ? 1 : 0 );
