# Changelog · De Colores (tema hijo de Kadence)

## 0.5.0 · 13/12/2026

- El asistente deja elegir, para cada sección, una página que ya exista (por ejemplo, «Presentación» para El Movimiento) o crear una nueva con su patrón. La elección se guarda en el tema y los enlaces de los patrones apuntan a la página elegida.
- Menú de la cabecera a elegir: no tocar los menús, crear uno nuevo «Principal» o completar uno existente. Solo se añaden al final las secciones que falten; lo demás no se toca.
- Si la página elegida como Inicio era la página de entradas, deja de serlo al ponerla como portada.

## 0.4.0 · 13/12/2026

- Nuevo asistente en **Apariencia → Configurar De Colores**. Muestra qué páginas de las secciones existen y, con un botón, crea las que faltan (Inicio, El Movimiento, Precursillo, Postcursillo y Actualidad) con el patrón de su sección, pone Inicio como portada si se marca, y crea el menú «Principal» con esas páginas y lo coloca en la cabecera de escritorio y de móvil.
- No borra ni cambia nada que ya exista: una página con la misma dirección se respeta, el menú anterior se conserva y se puede usar tantas veces como se quiera.
- Aviso en el Escritorio y en Temas mientras falte alguna página. Solo para quien puede editar el tema y publicar páginas; el formulario va protegido con nonce.

## 0.3.0 · 13/12/2026

- Traducciones al valenciano (`ca`) y al inglés (`en_GB`) de los títulos y marcadores de los patrones, en `languages/`. Al insertar un patrón en una página en valenciano o en inglés, sale ya traducido si el panel está en ese idioma.

## 0.2.0 · 13/12/2026

- Inicio: nueva sección «Próximas actividades» con el bloque del plugin (necesita `decolores-actividades` 0.9.0).
- Postcursillo: la sección del calendario muestra las próximas actividades además del botón al calendario.

## 0.1.0 · 13/12/2026

- Primera versión: tema hijo de Kadence.
- Patrones de página en la categoría «De Colores»: Inicio, El Movimiento, Precursillo, Postcursillo y Actualidad. Los textos son marcadores que solo se ven en el editor; los enlaces apuntan a las páginas de cada sección y al calendario de The Events Calendar.
- Hoja de estilos mínima para los patrones; colores, tipografía, cabecera y pie se configuran en el Personalizador de Kadence.
