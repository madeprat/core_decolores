# Método MADE para WordPress · v1.0

**Vigente desde el 12/12/2026.** Adaptación de la Metodología de Desarrollo MADE v1.5 (perfil Plugin) a la web del Secretariado de los Cursillos de Cristiandad de la Diócesis de Valencia. Donde este documento no diga nada, rige MADE v1.5.

## 1. Propósito

Construir y mantener una web que sea el **lugar de referencia común** del movimiento en la diócesis, con la **mínima intervención humana**: lo que se puede automatizar se automatiza y lo que se escribe se escribe una sola vez.

La web no sustituye a WhatsApp, a las redes sociales ni al encuentro personal. Les da algo estable a lo que enlazar.

## 2. Principios

- **Gestión mínima.** El trabajo habitual del equipo de la web se reduce a subir la programación anual, publicar crónicas y atender los avisos que la propia web envía. Si una tarea manual se repite, es un defecto del sistema.
- **Un dato, un sitio.** Cada fecha, lugar o convocatoria se registra una vez y la web la muestra donde haga falta: portada, calendario, página del Cursillo, redes, suscripción de calendario.
- **Diseño generado, no imágenes a mano.** La web compone la imagen y la página de cada actividad a partir de sus datos, con un diseño corporativo común. Las creatividades especiales se hacen fuera de la web, en los canales que las necesiten.
- **El contenido no depende del diseño.** Los datos viven en los plugins, no en el tema ni en páginas maquetadas a mano. Cambiar el tema no borra nada.
- **Nada fijo en el código.** Diócesis, fechas, textos pastorales, logotipos, teléfonos y enlaces son configurables. Así la misma base puede servir a otro Secretariado sin reescribirla.
- **Privacidad por defecto.** Los datos de participación pueden revelar creencias religiosas: se piden los mínimos, se conservan el tiempo justo y nunca se usan para otra finalidad.
- **Proporcionalidad.** Se desarrolla solo lo que no resuelve bien un plugin consolidado; se instala solo lo que alguien va a usar.
- **Continuidad.** Todo debe poder mantenerlo otra persona sin depender de quien escribió el código.

## 3. Roles

| Rol | Persona | Responsabilidad |
|---|---|---|
| **Responsable de producto y desarrollo** | Made | Prioriza, decide el alcance técnico, aprueba cada entrega, administra el repositorio y publica en producción |
| **Gestor de contenidos** | Paco Pastor | Sube la programación anual, publica crónicas y noticias, valida que lo construido es fácil de usar |
| **Responsable de redes** | Persona de redes del Secretariado | Gestiona Facebook, Instagram y el canal de WhatsApp; valida la conexión entre la web y las redes |
| **Referente pastoral** | Secretariado / consiliario | Aprueba textos pastorales, materiales, uso de logotipos y todo lo que afecte a datos personales de participantes |
| **Asistente IA** | Claude u otro asistente | Construye, prueba, documenta, mantiene la CI y el estado del proyecto, informa de sus decisiones y motivos |

Cada rol tiene un **suplente** nombrado en `docs/ESTADO.md`. Repositorio, administración de WordPress y panel del hosting tienen siempre al menos **dos personas con acceso**.

## 4. Arquitectura y fronteras

| Capa | Qué contiene | Qué no contiene |
|---|---|---|
| **WordPress** | Usuarios, páginas, entradas, medios | Lógica a medida |
| **Tema** | Presentación: plantillas, estilos, patrones | Datos, lógica de negocio, contenidos |
| **Plugins propios** | Lo que no existe hecho: actividades e importación, palancas, avisos de mantenimiento, conexión con redes | Estilos que dependan de un tema concreto |
| **Plugins de terceros** | Lo genérico: SEO, consentimiento de cookies, copias de seguridad, formularios, publicación en redes | Funciones duplicadas entre sí |

Reglas:

- Tipos de contenido y taxonomías de WordPress antes que tablas propias.
- Los plugins propios llevan sus propias plantillas y funcionan con cualquier tema.
- Desactivar un plugin no borra sus datos; desinstalarlo solo los borra con confirmación explícita.
- Nunca se modifica el núcleo de WordPress ni los archivos de un tema o plugin de terceros. Las personalizaciones van en un tema hijo o en un plugin propio.
- No se añade código en el `functions.php` del sitio ni de un tema de terceros, en el editor de archivos de WordPress ni mediante plugins de fragmentos. El `functions.php` de un tema hijo propio, versionado en el repositorio, solo carga lo del propio tema (estilos, traducciones, patrones y su asistente de configuración).
- Las páginas se construyen con el editor de bloques de WordPress. No se usan constructores de páginas de terceros.
- Librerías, fuentes e iconos se incluyen en el propio tema o plugin, sin CDN externos.
- Prefijo común en funciones, clases, opciones, tipos de contenido, shortcodes y bloques; espacio de nombres PHP propio; dominio de traducción propio.

## 5. Repositorio

Un único repositorio en GitHub con todos los componentes propios:

```
/plugins/<plugin>/        un directorio por plugin propio
/themes/<tema>/           tema hijo o tema propio, si lo hay
/docs/
   PRODUCTO.md            qué producto se construye, piezas y estado
   ESTADO.md              estado actual en una página
   DECISIONES.md          decisiones vigentes y registro fechado
   MANUAL_GESTOR.md       qué hace el gestor de contenidos, paso a paso
   RUNBOOK.md             instalación, actualización, copias y recuperación
   plantillas/            plantilla Excel de programación anual y otras
   historico/             documentos de partida que no se actualizan
/versiones/               ZIP instalable vigente de cada componente
/tools/                   scripts de empaquetado y comprobación
/.github/workflows/       CI
AGENTS.md                 reglas para asistentes IA
CLAUDE.md                 referencia a AGENTS.md
LICENSE                   GPL-2.0-or-later
```

- `main` solo recibe cambios mediante pull request con la CI en verde.
- Ramas cortas con prefijo `feature/`, `fix/`, `docs/`.
- El trabajo pendiente vive en **Issues**, con una etiqueta de tipo: `bloqueante`, `defecto`, `mejora`, `alcance`.
- Nunca se versionan contraseñas, claves de API, copias de la base de datos, exportaciones con datos personales ni archivos de configuración del servidor.

## 6. Entornos

| Entorno | Para qué | Quién lo usa |
|---|---|---|
| **Local** | Desarrollo y pruebas automáticas con una instalación de WordPress desechable | Asistente IA, Made |
| **Pruebas** | Réplica del sitio en `cursillosvalencia.es/wp3`, oculta a los buscadores, donde se instala cada versión antes de producción | Made, Paco, responsable de redes |
| **Producción** | La web pública, `cursillosvalencia.es` | Todos |

El entorno de pruebas debe tener las mismas versiones de WordPress, PHP y plugins que producción y debe seguir oculto a los buscadores. En pruebas se puede hacer y deshacer; en producción solo se instala lo que ya se ha validado en pruebas.

## 7. Ciclo de trabajo

1. **Necesidad.** Se abre o se elige un Issue.
2. **Plan breve** para las entregas nuevas: qué resuelve, cómo se verá, qué datos usa y las dudas que quedan, todas juntas. Made lo aprueba o lo corrige. Las correcciones y mejoras menores no necesitan plan.
3. **Construcción** en una rama con un único pull request por entrega.
4. **CI en verde** (§8). Sin CI en verde no se integra.
5. **Integración en `main`** por el asistente.
6. **Versión.** En el mismo pull request, el asistente genera el ZIP con `tools/build-zip.sh --publicar` y lo sube como `versiones/<componente>.zip`. La CI comprueba que ese ZIP tiene exactamente el código del pull request.
7. **Instalación en pruebas** y validación por quien vaya a usarlo.
8. **Instalación en producción**, con copia de seguridad previa (§9).
9. **Informe**: qué cambia, qué decidió el asistente y por qué, qué hay que comprobar. Se actualizan `ESTADO.md`, `DECISIONES.md` y, si cambia el uso, `MANUAL_GESTOR.md`.

## 8. Calidad y CI

En cada pull request:

- comprobación de sintaxis PHP con la versión mínima declarada (8.2) y con la versión actual recomendada (8.4);
- estándares de código de WordPress, incluidas las reglas de seguridad (escape, sanitización, nonces, consultas preparadas);
- tests automáticos de la lógica que puede romperse sin que se note: importación del Excel, fechas, estados de las actividades, generación del calendario;
- empaquetado del ZIP con el nombre de carpeta correcto y comprobación de que su tamaño cabe en el límite de subida del servidor;
- prueba de instalación y activación en un WordPress limpio.

Todo defecto corregido incorpora un test que lo habría detectado.

## 9. Instalación y actualización

- **Primera instalación y actualizaciones:** el ZIP de `versiones/<componente>.zip` de la rama `main` en GitHub, subido desde *Plugins → Añadir nuevo → Subir plugin* (en una actualización, *Reemplazar actual con la subida*). Nunca se instala desde otra rama ni desde un archivo sin versión.
- **Antes de actualizar producción:** copia de seguridad completa (archivos y base de datos) y comprobación de que la copia se puede restaurar al menos una vez al trimestre.
- **Vuelta atrás:** reinstalar el ZIP de la versión anterior, que está en el historial de `versiones/<componente>.zip` en GitHub. Los cambios de datos de cada versión son compatibles con la anterior o incluyen su forma de revertirlos.
- **Plugins y temas de terceros:** actualizaciones automáticas para los de seguridad y mantenimiento; los que afectan al diseño (constructor de páginas, tema) se actualizan primero en pruebas.

## 10. Versionado

- Cada componente propio sigue **MAYOR.MENOR.PARCHE**. La versión instalable vigente es siempre `versiones/<componente>.zip`; las anteriores quedan en su historial.
- En cada versión se actualizan **juntos** la cabecera del plugin, su constante de versión, el `readme` y el **changelog con fecha**, breve y ejecutivo.
- El parche sube con correcciones; la versión menor, con funciones nuevas compatibles; la mayor, con cambios que obligan a revisar contenidos o configuración.

## 11. Datos personales

- Antes de construir cualquier formulario que recoja datos de personas: qué datos, para qué, quién los ve, cuánto tiempo se guardan y cómo se borran. Lo aprueba el referente pastoral.
- Se prefiere enviar la información al Secretariado por correo a guardarla en la web. Si se guarda, se borra automáticamente al terminar su finalidad.
- No se almacenan peticiones íntimas, contenidos de conversaciones espirituales ni datos de menores sin una evaluación específica.
- Los datos de participantes no se usan en pruebas, analítica ni sistemas de IA.
- La analítica de visitas, si se usa, es agregada y sin cookies.

## 12. Seguridad

- Comprobación de permisos en servidor en toda acción; nonces en formularios y peticiones; sanitización de entradas y escape de salidas; consultas preparadas.
- Todo punto de acceso público (formularios, AJAX, REST) valida, limita la frecuencia de uso y tiene protección contra spam.
- Las claves de servicios externos se guardan en la configuración del servidor o en ajustes protegidos, nunca en el repositorio.
- Edición de archivos desde el panel desactivada; doble factor para administradores; mínimo número de administradores; el gestor de contenidos trabaja con rol de Editor.
- Se eliminan los temas y plugins que no se usan.

## 13. Rendimiento, accesibilidad e idioma

- La caché de páginas excluye las páginas con contenido dinámico (palancas, formularios).
- Imágenes optimizadas al subirlas; nada de recursos de terceros que ralenticen la carga.
- Objetivo de accesibilidad WCAG 2.2 AA: teclado, contraste, foco visible, textos alternativos.
- Todo texto de los componentes propios es traducible; el idioma del sitio es español.

## 14. Plugins de terceros

Antes de instalar uno se comprueba: que resuelve una necesidad real, que no duplica otro, que está mantenido y actualizado, que funciona sin pagar, qué datos envía fuera y cómo se quita. El inventario de plugins activos y su motivo está en `ESTADO.md`.

## 15. Estado y decisiones

- **`docs/ESTADO.md`**, una página como máximo: versión instalada de cada componente en pruebas y producción, entrega en curso, siguiente paso, acciones pendientes de cada persona, riesgos y fechas comprometidas. Se actualiza en cada pull request que cambia algo de esto.
- **`docs/DECISIONES.md`**: arriba, las decisiones vigentes; debajo, el registro fechado con el formato fecha · entrega · decisión · motivo · quién. Lo decidido no se vuelve a preguntar salvo que alguien lo pida o un hecho nuevo lo invalide.

## 16. Cuándo se consulta

El asistente decide por sí mismo cómo implementar y los detalles de experiencia de uso, y lo explica en el informe. **Consulta a Made** antes de:

1. contradecir una decisión registrada;
2. añadir o quitar alcance;
3. hacer algo irreversible o que toque datos reales: borrados, importaciones en producción, cambios en la base de datos;
4. generar un coste o contratar un servicio externo.

**Made consulta al referente pastoral** antes de publicar textos pastorales o materiales nuevos, usar logotipos o símbolos, recoger datos de personas o conectar la web con cuentas del Secretariado.

## 17. Definition of Done de una entrega

- [ ] Resuelve el Issue o el plan aprobado y funciona de principio a fin sin editar código ni pasos ocultos.
- [ ] CI en verde, integrada en `main` y con versión publicada en GitHub.
- [ ] Probada en el entorno de pruebas por quien la va a usar.
- [ ] Instalada en producción con copia de seguridad previa.
- [ ] `ESTADO.md`, `DECISIONES.md`, `MANUAL_GESTOR.md` y changelog actualizados.
- [ ] Informe enviado con decisiones y motivos.

## 18. Instrucciones para asistentes IA

Al empezar cada sesión se leen los documentos que indica `AGENTS.md`, en su orden; allí está también qué documento se actualiza y cuándo. El asistente:

- trabaja en el repositorio y sube él mismo los cambios mediante pull request;
- no pide a nadie que copie código a mano en WordPress;
- cuando entrega instrucciones para una persona, da los pasos exactos en el panel, sin suponer conocimientos técnicos;
- si un script o un flujo falla, corrige ese mismo script o flujo en lugar de escribir otro.
