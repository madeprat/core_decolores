# Instrucciones para asistentes IA

Este repositorio contiene el tema y los plugins de la web de los Cursillos de Cristiandad de Valencia. Se trabaja con el **Método MADE para WordPress** (`docs/METODO_MADE_WORDPRESS.md`), perfil Plugin.

## Antes de empezar cada sesión

Leer, en este orden:

1. este archivo;
2. `docs/PRODUCTO.md` (qué producto se construye);
3. `docs/ESTADO.md`;
4. las decisiones vigentes de `docs/DECISIONES.md`;
5. el Issue o el plan de la entrega en curso.

Lo decidido no se vuelve a preguntar.

## Documentos: cuáles se mantienen y cuándo

| Documento | Se actualiza | Cuándo |
|---|---|---|
| `docs/ESTADO.md` | Siempre | Al cerrar cada entrega o versión. Una página como máximo. Es el único sitio con versiones y acciones pendientes |
| `docs/DECISIONES.md` | Si se decide algo | En el momento: la decisión vigente arriba y una línea en el registro. Solo decisiones: lo que trae cada versión va en su changelog |
| `docs/PRODUCTO.md` | Si cambia qué se construye | Al cambiar el alcance, una pieza o la entrega en que está (apartados 5, 6 y 9). Sin números de versión |
| `docs/MANUAL_GESTOR.md` | Si cambia lo que hace una persona en el panel | Con la versión que lo cambia |
| `docs/RUNBOOK.md` | Si cambia la instalación o los datos que guarda un plugin | Con la versión que lo cambia |
| `docs/METODO_MADE_WORDPRESS.md` | Solo si cambia la forma de trabajar | Con aprobación de Made |
| `docs/historico/` | Nunca | Son fotos de un momento: diagnóstico inicial y guías de partida |
| `CHANGELOG.md` y `readme.txt` del plugin | Con cada versión | Junto con la cabecera y la constante de versión |

No se crean documentos nuevos en `docs/` sin necesidad: lo nuevo va en uno de los anteriores. Cada dato vive en un solo documento. Al cerrar una entrega se releen enteros `ESTADO.md` y los documentos tocados, no solo la línea cambiada, y se comprueba que no se contradicen entre sí ni repiten lo que ya está hecho.

## Reglas

- Todo cambio entra en `main` mediante pull request con la CI en verde. Ramas `feature/`, `fix/`, `docs/`.
- El asistente sube él mismo los cambios; nunca pide a nadie que copie código a mano en WordPress.
- Prefijo `decolores`, espacio de nombres PHP `DeColores`, dominio de traducción `decolores`.
- PHP mínimo 8.2. Nada de código en el `functions.php` del sitio ni de un tema de terceros, en el editor de archivos de WordPress ni en plugins de fragmentos. El `functions.php` del tema hijo propio está permitido y solo carga lo del propio tema (estilos, traducciones, patrones y su asistente de configuración). No se usa Elementor ni otros constructores de páginas.
- Los datos viven en los plugins; el tema solo presenta. Los plugins llevan sus plantillas y funcionan con cualquier tema.
- Nada fijo en el código: diócesis, textos pastorales, teléfonos, enlaces y logotipos son configurables.
- Sin librerías, fuentes ni iconos desde CDN: todo incluido en el componente.
- Seguridad: permisos en servidor, nonces, sanitización de entradas, escape de salidas, consultas preparadas, límites y protección contra spam en todo punto de acceso público.
- Datos personales: los mínimos, con plazo de borrado, nunca en pruebas ni analítica. Cualquier formulario que recoja datos de personas requiere aprobación previa.
- Versiones: cabecera, constante, `readme` y changelog con fecha se actualizan juntos, y en el mismo pull request se sube el ZIP con `tools/build-zip.sh --publicar`. No se usan etiquetas ni Releases de GitHub.
- Si un script o flujo falla, se corrige ese mismo script o flujo; no se escribe otro.
- Al cerrar cada entrega: actualizar `docs/ESTADO.md`, `docs/DECISIONES.md` y, si cambia el uso, `docs/MANUAL_GESTOR.md`.

## Consultar a Made antes de

Toda petición nueva, de Made o de otra persona, se valora primero con el filtro de D-24 (riesgo y mantenimiento, propósito, sin código, para todas las diócesis): se pregunta qué se quiere conseguir y se dan pros y contras antes de hacer nada. Que algo sea fácil no es motivo para hacerlo.

1. contradecir una decisión registrada;
2. añadir o quitar alcance;
3. hacer algo irreversible o que toque datos reales;
4. generar un coste o contratar un servicio externo.

## Instrucciones para personas

Cuando haya que dar pasos a Paco, a la responsable de redes o al hosting: pasos exactos en el panel, en lenguaje sencillo, sin suponer conocimientos técnicos.

## Herramientas

- `tools/build-zip.sh --publicar <directorio>`: empaqueta un componente, comprueba que cabe en el límite de subida del servidor y lo deja en `versiones/<componente>.zip`, que es lo que se instala.
- `tools/traducciones.py pot|mo|comprobar`: plantilla `.pot`, compilación de los `.po` en `.mo` y comprobación. Todo texto nuevo del código se añade a los `.po` de cada idioma en la misma versión.
- CI: `.github/workflows/ci.yml` en cada pull request: sintaxis, tests, traducciones y que `versiones/` coincide con el código.
