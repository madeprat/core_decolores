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
