# Decisiones

## Decisiones vigentes

| ID | Decisión | Motivo |
|---|---|---|
| D-01 | Se trabaja con el **Método MADE para WordPress** (`docs/METODO_MADE_WORDPRESS.md`), derivado de MADE v1.5, perfil Plugin | Ritmo sostenido, gestión mínima y continuidad sin depender de quien escribió el código |
| D-02 | Un único repositorio, `madeprat/core_decolores`, con todos los componentes propios. Instalación desde los ZIP de las versiones publicadas en GitHub | Un solo sitio para código, documentación y versiones |
| D-03 | **Entornos:** pruebas en la réplica `cursillosvalencia.es/wp3`, oculta a los buscadores; producción en `cursillosvalencia.es` | En la réplica se puede hacer y deshacer sin afectar a la web real |
| D-04 | **Se abandona Elementor.** Las páginas se construyen con el editor de bloques de WordPress y un tema propio de bloques | Elementor dificulta la gestión y mezcla contenido y diseño |
| D-05 | **No se suben imágenes por actividad.** Cada actividad se muestra con un diseño corporativo común generado a partir de sus datos (incluida una cuenta atrás); las creatividades especiales se preparan fuera de la web | Cargar una imagen por actividad multiplica el trabajo; el equipo ya prepara creatividades para redes por su cuenta |
| D-06 | **Los Cursillos se leen del servicio nacional del MCC España** (`https://cursillosdecristiandad.es/datos/diocesis/get-cursillos.php`, diócesis 46). Un **Excel** queda para las demás actividades (Ultreyas, Escuela, retiros, convivencias) y para los datos locales de cada Cursillo (casa, horario); cada fila lleva un código fijo y volver a cargarlo actualiza sin duplicar | Cada diócesis ya da de alta y anula sus Cursillos en ese servicio: un dato, un sitio. El 12/12/2026 el servicio daba como anulado el Cursillo del 4 al 7 de diciembre y la portada de la réplica seguía anunciándolo |
| D-07 | Prefijo común `decolores` en funciones, clases, opciones, tipos de contenido, shortcodes y bloques; espacio de nombres PHP `DeColores`; dominio de traducción `decolores` | Evita choques con otros plugins y coincide con el nombre del repositorio |
| D-08 | **PHP:** mínimo 8.2; la CI comprueba 8.2 y 8.4 | Producción usa 8.2, que deja de tener soporte de seguridad el 31/12/2026; se recomienda pasar a 8.4 |
| D-09 | Licencia **GPL-2.0-or-later** | Compatible con WordPress y permite que otros Secretariados reutilicen el trabajo |
| D-10 | **The Events Calendar** (gratuito) es la base de eventos. El plugin propio no crea un motor de eventos: sincroniza los Cursillos del servicio nacional, carga el resto de actividades y añade el diseño corporativo y las funciones del movimiento sobre los eventos de The Events Calendar | No invertir en desarrollar lo que ya existe y está probado: calendario, lugares, estado del evento, suscripción iCal, API REST e importación CSV |
| D-11 | **Event Espresso descartado** | Licencia anual de pago, sustituye a The Events Calendar en lugar de complementarlo y recoge datos de salud que el Secretariado no necesita custodiar |
| D-12 | **Cartas de palanca:** hoy se recogen en papel o como PDF por WhatsApp para imprimirlas. Al llegar a la E3 se estudia el plugin DFX Cartas de retiros parroquiales; si conviene, se replica lo que aporta (respetando su licencia GPL) y se adapta al tema y a la integración con los demás plugins | Es la única pieza estudiada que resuelve las cartas privadas por participante con buenas garantías de privacidad, pero hoy tiene muy pocas instalaciones y no está probado con WordPress 7 |
| D-13 | La web estará en **castellano, valenciano e inglés**. El sistema de traducción se decide en la E2; los plugins propios tienen todos sus textos traducibles y se les preparan las traducciones | Comunitat Valenciana bilingüe y visitantes de fuera, sobre todo para buscar Cursillos |
| D-14 | Nueva subentrega **E1.4 · Cursillos en otras diócesis**: página con los próximos Cursillos de toda España leídos del servicio nacional, filtrable por mes, diócesis y tipo, con el contacto de cada Secretariado. No se guardan como eventos de Valencia; se leen y se guardan en caché. Incluye un texto configurable que recuerda pasar por el propio Secretariado o el padrino | Hay quien prefiere asistir a un Cursillo de otra diócesis por fechas; el servicio nacional ya ofrece el dato. Es el primer paso hacia «El mundo está de Cursillo» (E3) |
| D-15 | De la propuesta de plantilla común de Gemini se aprovecha: el **mapa del sitio** (Inicio / El Movimiento / Precursillo / Postcursillo / Palancas / Actualidad) como base de la navegación de la E2; **Kadence como alternativa** al tema propio, a comparar en la E2; y la **zona privada de dirigentes**, más adelante junto a la Escuela. Se descartan la réplica por copia (All-in-One WP Migration) y Multisite | Replicar copiando deja webs que divergen; cada diócesis tiene su propio hosting. El plugin ya sirve a otras diócesis cambiando su número en los ajustes |

## Registro

- 12/12/2026 · Entrega 0 · Se adopta el Método MADE para WordPress v1.0 · D-01 · Made
- 12/12/2026 · Entrega 0 · Repositorio `madeprat/core_decolores`; el primer commit (README, licencia, .gitignore) va directo a `main` porque el repositorio estaba vacío; desde el segundo, todo entra por pull request · D-02 · Claude
- 12/12/2026 · Entrega 0 · La réplica `/wp3` es el entorno de pruebas · D-03 · Made
- 12/12/2026 · Entrega 0 · Se abandona Elementor · D-04 · Made
- 12/12/2026 · Entrega 0 · Sin imágenes por actividad; diseño corporativo generado con cuenta atrás · D-05 · Made
- 12/12/2026 · Entrega 0 · Programación anual desde Excel · D-06 · Made
- 12/12/2026 · Entrega 0 · Prefijo `decolores`, espacio de nombres `DeColores` · D-07 · Claude
- 12/12/2026 · Entrega 0 · PHP mínimo 8.2, CI con 8.2 y 8.4 · D-08 · Claude
- 12/12/2026 · Entrega 0 · Licencia GPL-2.0-or-later · D-09 · Claude
- 12/12/2026 · Entrega 1 · D-06 revisada: Cursillos desde el servicio nacional; Excel solo para el resto de actividades y datos locales. Usar la dirección `cursillosdecristiandad.es/datos/...` indicada por Paco (hoy redirige a `info.cursillosdecristiandad.es`) · D-06 · Made
- 12/12/2026 · Entrega 1 · The Events Calendar como base de eventos; el plugin propio actúa de conector · D-10 · Made
- 12/12/2026 · Entrega 1 · Event Espresso descartado · D-11 · Made
- 12/12/2026 · Entrega 3 · DFX Cartas: estudiar en la E3 y replicar o adaptar lo que convenga · D-12 · Made
- 12/12/2026 · E1.1 · Eventos de los Cursillos con dirección legible y estable: `/cursillo-171/` o, sin número, `/cursillo-AAAA-MM-DD/`; se fija al crear y no cambia después · — · Claude
- 12/12/2026 · E1.1 · La categoría del evento se asigna aparte de la creación: `wp_insert_post` ignora las taxonomías sin un usuario con permisos, como en la sincronización automática · — · Claude
- 12/12/2026 · E1.1 · Un evento enviado a la papelera no se vuelve a crear ni se actualiza: se respeta la decisión de quien lo quitó · — · Claude
- 12/12/2026 · E1.1 · Un Cursillo anulado por el servicio que deja de estarlo vuelve a «Programado» solo si lo anuló la sincronización; un estado puesto a mano (p. ej. «Aplazado») se respeta · — · Claude
- 12/12/2026 · E1.1 · Los Cursillos futuros que desaparecen del servicio no se borran; se anotan en el registro para revisarlos · — · Claude
- 12/12/2026 · E1.1 · Tests sin dependencias externas (`tests/run.php`): el entorno de trabajo no puede descargar PHPUnit; la CI los ejecuta con PHP 8.2 y 8.4 · D-08 · Claude
- 12/12/2026 · E1.1 · Prueba local en WordPress 7.3 con un sustituto de The Events Calendar que reproduce su API según su código fuente (6.18.6); la prueba con The Events Calendar real se hace en la réplica · — · Claude
- 12/12/2026 · E2 · Web en castellano, valenciano e inglés · D-13 · Made
- 12/12/2026 · E1.4 · Cursillos en otras diócesis · D-14 · Made
- 12/12/2026 · E2 · Mapa del sitio, Kadence como alternativa y zona privada de dirigentes; descartadas la réplica por copia y Multisite · D-15 · Made
- 12/12/2026 · E1.1 · v0.1.1: organizador, casa habitual e imagen destacada se asignan solos a los Cursillos futuros que no los tienen; lo puesto a mano no se cambia · D-05 · Made
- 12/12/2026 · E1.1 · Imágenes: grupo elegido en los ajustes o, si no hay, las de la biblioteca cuyo nombre empieza por «decolores-cursillo»; cada Cursillo recibe siempre la misma (elección estable por su clave) · D-05 · Made
- 12/12/2026 · E1.1 · Etiquetas Open Graph propias en las páginas de Cursillo cuando no hay plugin de SEO activo, para que el enlace se comparta con imagen sin depender de Yoast · — · Claude
- 12/12/2026 · E1.1 · No se instala «Event Countdown for The Events Calendar»: la cuenta atrás propia ya cubre cada Cursillo y el próximo; se toman de él ideas de diseño para la E2 · D-10 · Made
- 12/12/2026 · E5 · Event Tickets se desinstala de la réplica hasta la E5 · — · Made
- 12/12/2026 · E1.1 · v0.1.2: la diócesis del servicio se muestra en la tarjeta; no se usa como «recinto» porque el mapa marcaría el centro de la ciudad como lugar del Cursillo · — · Claude
- 12/12/2026 · E1.1 · Extracto automático con plantilla configurable; se regenera si cambian los datos y deja de tocarse si alguien lo edita. El texto pastoral que se quiera añadir a la plantilla lo aprueba el Secretariado · — · Made
- 12/12/2026 · E1.1 · v0.1.3: el organizador de cada Cursillo es el Secretariado de su diócesis, creado a partir de la ficha `get-diocesis.php` del servicio nacional (correo, teléfono, web, redes). No hace falta carga inicial de diócesis; sirve también para la E1.4 · D-06 · Made
- 12/12/2026 · E1.1 · v0.2.0: el plugin sustituye la plantilla de evento único de The Events Calendar en los Cursillos por una página propia (filtro `tribe_events_template`), inspirada en el ejemplo de Events Calendar Addons que propuso Made; se adelanta el compartir de la E1.3 · D-05 · Made
- 12/12/2026 · E1.1 · CSS en px y con `!important` en lo que los temas suelen pisar: OceanWP fija la raíz en 62,5 % y reducía todo lo medido en rem. Ajustes específicos de OceanWP (ancho completo, ocultar su banda de título) solo en la página del Cursillo; se revisarán al cambiar de tema en la E2 · — · Claude
- 12/12/2026 · E1.4 · v0.3.0: la lista nacional sale de la misma consulta de la sincronización diaria; se guarda 12 horas y se conserva la última copia buena para cuando el servicio falle. Al pintar la página nunca se consultan las fichas de diócesis (solo la caché); se descargan como mucho 10 por sincronización · D-14 · Claude
- 12/12/2026 · E1.4 · Se muestran también los Cursillos propios (marcados «Nuestra diócesis» y enlazados a su página) y los anulados (atenuados), para que la lista sea completa · D-14 · Claude
- 12/12/2026 · E1.4 · Los filtros funcionan en el navegador sobre la lista ya pintada; sin JavaScript se ve la lista completa · D-14 · Claude
- 12/12/2026 · E1.3 · v0.4.0: calendario de suscripción propio en lugar del iCal de listados de The Events Calendar: incluye todos los Cursillos futuros y los 3 meses anteriores sin depender de la paginación, publica los anulados como cancelados y usa como identificador la clave diócesis-fecha del servicio, estable aunque cambie el título · D-10 · Claude
- 12/12/2026 · E1.3 · Caché de próximos Cursillos y del calendario en transitorios; se invalidan con cualquier cambio de evento, la sincronización y los ajustes, sin depender del plugin de caché del sitio · — · Claude
- 12/12/2026 · E1.2 · Primer paso sin código: plantilla de Excel con las columnas del importador CSV de The Events Calendar (gratuito). Limitaciones conocidas: CSV con comas (Excel en español usa punto y coma; se exporta desde Google Hojas de cálculo), una fila solo actualiza su evento si coinciden título y fechas (y horas), y borrar una fila no borra el evento. Sustituido por la entrada siguiente · D-08 · Claude
- 12/12/2026 · E1.2 · v0.5.0: importador propio en lugar del CSV de The Events Calendar (Made delega la decisión en Claude). Motivo: mínima gestión para un gestor no técnico; sin pasar por CSV ni Google, y el Excel manda (corrige y retira). Reglas: clave = título normalizado + fecha de inicio; vista previa obligatoria; no se retira nada si hay errores o el archivo no trae actividades; solo se retiran actividades futuras y de origen `excel`; las de la papelera se recuperan si vuelven al archivo; las celdas vacías de lugar, resumen, descripción y enlace no borran lo escrito en la web · D-08 · Made → Claude
- 12/12/2026 · E1.2 · Lector de .xlsx propio (SimpleXML sobre ZipArchive o PclZip de WordPress) en lugar de PhpSpreadsheet: cabe en el límite de 2 MB y no añade dependencias · — · Claude
- 12/12/2026 · E1.2 · v0.6.0: descarga de la programación actual en la plantilla para no depender de que el gestor conserve el Excel. Solo actividades de origen `excel` de hoy en adelante (las pasadas no se retiran aunque falten, y las creadas a mano no se gestionan desde el Excel). Se exporta lo que hay en la web, salvo la descripción, que se devuelve tal como vino del Excel; el organizador propio se exporta vacío. Así, subir sin tocar no cambia nada · D-08 · Claude
- 12/12/2026 · E1.2 · v0.7.0: la página propia se aplica a todos los eventos (Cursillos, actividades del Excel y eventos creados a mano), con textos adaptados; se adelanta de la E2 porque es presentación del plugin y no depende del tema · D-05 · Claude
