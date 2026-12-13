# Changelog · De Colores · Palancas

## 0.3.1 · 13/12/2026

- El bloque lleva título («Cartas de palanca») y una explicación de a quién llegan. El aviso cuando no hay ninguno abierto aclara que las cartas son para los Cursillos de nuestra diócesis: ya no parece contradecir a los Cursillos «en curso» de otras diócesis del globo. Letra algo mayor.

## 0.3.0 · 13/12/2026

- **Página «Palancas» desde el panel.** Botón «Crear la página», abajo en el panel del plugin: crea la página «Palancas» con los bloques «El mundo está de Cursillo» y «Cartas de palanca» de los plugins que estén activos, en cada idioma de Polylang (con su título traducido y enlazadas como traducciones). Si la página ya existe, el botón pasa a «Añadir los bloques» y pone al final los que falten, sin tocar lo demás. El mismo código está en `decolores-mundo` y `decolores-palancas`: cada uno funciona solo y, si están los dos, comparten la página.

## 0.2.0 · 13/12/2026

- Los Cursillos con cartas son los eventos publicados de la categoría de Cursillos de De Colores · Actividades, no anulados, **sincronizados con el servicio nacional o creados a mano**; antes solo los sincronizados. Así sirve a las diócesis que no están en el servicio nacional o no quieren sincronizar, igual que «El mundo está de Cursillo». Con Polylang, las cartas van al evento del idioma principal.

## 0.1.0 · 13/12/2026

- Primera versión (E3, D-21). Cartas de palanca anónimas: cada participante es un número y quien escribe necesita el código del Cursillo, que el Secretariado anuncia en la Ultreya con la lista de números.
- Bloque «Cartas de palanca» y shortcode `[decolores_cartas_palanca]`: Cursillo, código, destinatario (un número o todos) y carta, con el aviso de privacidad.
- Eventos → Cartas de palanca (solo administradores): participantes, abrir o cerrar, código (se crea al abrir; se puede cambiar), número de cartas, hoja para imprimir con una página por participante (las cartas para todos se repiten en cada hoja o van aparte) y borrado inmediato.
- No se guarda el nombre, el correo ni la IP de quien escribe; el límite de envíos usa una huella cifrada de la conexión que caduca en una hora.
- Borrado automático diario de las cartas 7 días después de terminar el Cursillo (configurable de 1 a 90), y de las cartas de un Cursillo que se borra. Texto sugerido para la política de privacidad.
