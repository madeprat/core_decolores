#!/usr/bin/env python3
"""Traducciones del dominio 'decolores' sin gettext ni WP-CLI.

Uso:
  tools/traducciones.py pot        <componente>   genera languages/decolores.pot con los textos del código
                                                  y pone al día cada .po (conserva lo traducido, añade
                                                  lo nuevo sin traducir y quita lo que ya no existe)
  tools/traducciones.py mo         <componente>   compila cada languages/*.po en su .mo
  tools/traducciones.py comprobar  [componente…]  (CI) .pot y .mo al día, sin textos sin traducir
                                                  y con los mismos %s y {marcadores} que el original

<componente> es plugins/<slug> o themes/<slug>. Se traducen los .po con cualquier editor
(Poedit, Loco Translate…) y después se ejecuta «mo». En los plugins los archivos se llaman
decolores-<locale>.po; en los temas, <locale>.po, como espera WordPress.
"""
import json
import os
import re
import struct
import sys

DOMINIO = 'decolores'
FUNCS = {'__': 's', '_e': 's', 'esc_html__': 's', 'esc_html_e': 's', 'esc_attr__': 's', 'esc_attr_e': 's',
         '_x': 'x', 'esc_html_x': 'x', 'esc_attr_x': 'x', '_ex': 'x', '_n': 'n', '_nx': 'nx'}
CADENA = re.compile(r"\s*'((?:[^'\\]|\\.)*)'\s*,?")
LLAMADA = re.compile(r"\b(" + '|'.join(map(re.escape, FUNCS)) + r")\s*\(\s*")
NUM_ARGS = {'s': 1, 'x': 2, 'n': 2, 'nx': 3}
PLURALES = 'nplurals=2; plural=(n != 1);'
MARCAS = re.compile(r"%(?:\d+\$)?[sdf]|\{[a-z_]+\}")


def desescapar(s):
    return s.replace("\\'", "'").replace('\\\\', '\\')


def extraer(raiz):
    """Devuelve {(contexto, msgid, plural): [referencias]} de los PHP y block.json del componente."""
    entradas = {}
    for d, carpetas, archivos in os.walk(raiz):
        carpetas[:] = sorted(c for c in carpetas if c not in ('tests', 'languages', 'node_modules', 'vendor'))
        for f in sorted(archivos):
            ruta = os.path.join(d, f)
            rel = os.path.relpath(ruta, raiz)
            if f.endswith('.php'):
                src = open(ruta, encoding='utf-8').read()
                for m in LLAMADA.finditer(src):
                    tipo = FUNCS[m.group(1)]
                    pos, args = m.end(), []
                    for _ in range(NUM_ARGS[tipo]):
                        mm = CADENA.match(src, pos)
                        if not mm:
                            break
                        args.append(desescapar(mm.group(1)))
                        pos = mm.end()
                    # En _n y _nx, entre los textos y el dominio va el número (una variable o expresión).
                    dominio = r"\s*(?:[^;]*?,\s*)?'" if tipo in ('n', 'nx') else r"\s*'"
                    if len(args) < NUM_ARGS[tipo] or not re.match(dominio + DOMINIO + "'", src[pos:pos + 80]):
                        continue
                    if tipo == 's':
                        clave = (None, args[0], None)
                    elif tipo == 'x':
                        clave = (args[1], args[0], None)
                    elif tipo == 'n':
                        clave = (None, args[0], args[1])
                    else:
                        clave = (args[2], args[0], args[1])
                    entradas.setdefault(clave, []).append(f"{rel}:{src.count(chr(10), 0, m.start()) + 1}")
            elif f == 'block.json':
                datos = json.load(open(ruta, encoding='utf-8'))
                if datos.get('textdomain') != DOMINIO:
                    continue
                for campo, contexto in (('title', 'block title'), ('description', 'block description')):
                    if datos.get(campo):
                        entradas.setdefault((contexto, datos[campo], None), []).append(rel)
    return entradas


# ── Formato PO ──────────────────────────────────────────────────────────────

def po_cadena(s):
    s = s.replace('\\', '\\\\').replace('"', '\\"').replace('\n', '\\n').replace('\t', '\\t')
    return '"' + s + '"'


def leer_po(ruta):
    """Devuelve (cabecera, {(ctx, msgid, plural): [msgstr…]})."""
    entradas, actual, campo = {}, {}, None
    cabecera = ''

    def cerrar():
        nonlocal actual, cabecera
        if 'msgid' in actual:
            if actual['msgid'] == '' and actual.get('ctx') is None:
                cabecera = actual.get('msgstr', [''])[0]
            else:
                entradas[(actual.get('ctx'), actual['msgid'], actual.get('plural'))] = actual.get('msgstr', [''])
        actual = {}

    for linea in open(ruta, encoding='utf-8').read().splitlines() + ['']:
        linea = linea.strip()
        if not linea or linea.startswith('#'):
            if not linea and actual:
                cerrar()
            continue
        m = re.match(r'(msgctxt|msgid_plural|msgid|msgstr(?:\[(\d+)\])?)\s+(".*")$', linea)
        if m:
            if m.group(1) in ('msgctxt', 'msgid') and 'msgid' in actual:
                cerrar()
            valor = _po_valor(m.group(3))
            if m.group(1) == 'msgctxt':
                campo = ('ctx', None)
                actual['ctx'] = valor
            elif m.group(1) == 'msgid':
                campo = ('msgid', None)
                actual['msgid'] = valor
            elif m.group(1) == 'msgid_plural':
                campo = ('plural', None)
                actual['plural'] = valor
            else:
                i = int(m.group(2) or 0)
                actual.setdefault('msgstr', [])
                while len(actual['msgstr']) <= i:
                    actual['msgstr'].append('')
                actual['msgstr'][i] = valor
                campo = ('msgstr', i)
        elif linea.startswith('"') and campo:
            extra = _po_valor(linea)
            if campo[0] == 'msgstr':
                actual['msgstr'][campo[1]] += extra
            else:
                actual[campo[0]] += extra
    return cabecera, entradas


def _po_valor(literal):
    cuerpo = literal[1:-1]
    salida, i = [], 0
    while i < len(cuerpo):
        c = cuerpo[i]
        if c == '\\' and i + 1 < len(cuerpo):
            salida.append({'n': '\n', 't': '\t', '"': '"', '\\': '\\'}.get(cuerpo[i + 1], cuerpo[i + 1]))
            i += 2
        else:
            salida.append(c)
            i += 1
    return ''.join(salida)


def escribir_po(ruta, cabecera, entradas, referencias=None):
    partes = ['msgid ""', 'msgstr ' + po_cadena(cabecera), '']
    for (ctx, msgid, plural), traducciones in entradas.items():
        for ref in (referencias or {}).get((ctx, msgid, plural), []):
            partes.append('#: ' + ref)
        if ctx is not None:
            partes.append('msgctxt ' + po_cadena(ctx))
        partes.append('msgid ' + po_cadena(msgid))
        if plural is not None:
            partes.append('msgid_plural ' + po_cadena(plural))
            for i, t in enumerate(traducciones):
                partes.append(f'msgstr[{i}] ' + po_cadena(t))
        else:
            partes.append('msgstr ' + po_cadena(traducciones[0] if traducciones else ''))
        partes.append('')
    open(ruta, 'w', encoding='utf-8').write('\n'.join(partes))


def cabecera_po(idioma=None):
    lineas = [f'Project-Id-Version: {DOMINIO}', 'MIME-Version: 1.0', 'Content-Type: text/plain; charset=UTF-8',
              'Content-Transfer-Encoding: 8bit', 'X-Domain: ' + DOMINIO, 'Plural-Forms: ' + PLURALES]
    if idioma:
        lineas.insert(1, 'Language: ' + idioma)
    return '\n'.join(lineas) + '\n'


# ── Formato MO ──────────────────────────────────────────────────────────────

def mo_bytes(cabecera, entradas):
    mensajes = {'': cabecera}
    for (ctx, msgid, plural), traducciones in entradas.items():
        if not any(traducciones):
            continue
        clave = (ctx + '\x04' if ctx is not None else '') + msgid + ('\x00' + plural if plural is not None else '')
        mensajes[clave] = '\x00'.join(traducciones) if plural is not None else traducciones[0]
    claves = sorted(mensajes)
    ids = [k.encode('utf-8') for k in claves]
    strs = [mensajes[k].encode('utf-8') for k in claves]
    n = len(claves)
    inicio_ids = 7 * 4
    inicio_strs = inicio_ids + n * 8
    datos = inicio_strs + n * 8
    tabla_ids, tabla_strs, cuerpo = [], [], b''
    for b in ids:
        tabla_ids.append((len(b), datos + len(cuerpo)))
        cuerpo += b + b'\x00'
    for b in strs:
        tabla_strs.append((len(b), datos + len(cuerpo)))
        cuerpo += b + b'\x00'
    salida = struct.pack('<7I', 0x950412de, 0, n, inicio_ids, inicio_strs, 0, datos)
    for longitud, desplazamiento in tabla_ids + tabla_strs:
        salida += struct.pack('<2I', longitud, desplazamiento)
    return salida + cuerpo


# ── Órdenes ─────────────────────────────────────────────────────────────────

def archivos_po(componente):
    carpeta = os.path.join(componente, 'languages')
    if not os.path.isdir(carpeta):
        return []
    return sorted(os.path.join(carpeta, f) for f in os.listdir(carpeta) if f.endswith('.po'))


def ruta_pot(componente):
    return os.path.join(componente, 'languages', DOMINIO + '.pot')


def pot(componente):
    refs = extraer(componente)
    os.makedirs(os.path.join(componente, 'languages'), exist_ok=True)
    entradas = {k: ([''] * 2 if k[2] is not None else ['']) for k in refs}
    escribir_po(ruta_pot(componente), cabecera_po(), entradas, refs)
    print(f'{ruta_pot(componente)}: {len(entradas)} textos')
    for po in archivos_po(componente):
        cabecera, anteriores = leer_po(po)
        nuevas = {k: anteriores.get(k, v) for k, v in entradas.items()}
        escribir_po(po, cabecera, nuevas, refs)
        faltan = sum(1 for t in nuevas.values() if not any(t))
        print(f'{po}: {len(nuevas)} textos, {faltan} sin traducir')


def mo(componente):
    for po in archivos_po(componente):
        cabecera, entradas = leer_po(po)
        open(po[:-3] + '.mo', 'wb').write(mo_bytes(cabecera, entradas))
        print(f'{po[:-3]}.mo: {sum(1 for t in entradas.values() if any(t))} textos traducidos')


def comprobar(componentes):
    fallos = []
    for componente in componentes:
        refs = extraer(componente)
        if not refs:
            continue
        pot_ruta = ruta_pot(componente)
        if not os.path.exists(pot_ruta):
            fallos.append(f'falta {pot_ruta}: ejecuta tools/traducciones.py pot {componente}')
            continue
        _, en_pot = leer_po(pot_ruta)
        if set(en_pot) != set(refs):
            nuevos = [k[1] for k in set(refs) - set(en_pot)][:5]
            fallos.append(f'{pot_ruta} no está al día (p. ej. {nuevos}): ejecuta tools/traducciones.py pot {componente}')
        for po in archivos_po(componente):
            cabecera, entradas = leer_po(po)
            faltan = [k[1] for k in refs if not any(entradas.get(k, ['']))]
            if faltan:
                fallos.append(f'{po}: {len(faltan)} textos sin traducir (p. ej. «{faltan[0]}»)')
            for (ctx, msgid, plural), traducciones in entradas.items():
                for t in traducciones:
                    if t and sorted(MARCAS.findall(t)) != sorted(MARCAS.findall(msgid)):
                        fallos.append(f'{po}: «{t}» no tiene los mismos marcadores que «{msgid}»')
            mo_ruta = po[:-3] + '.mo'
            if not os.path.exists(mo_ruta) or open(mo_ruta, 'rb').read() != mo_bytes(cabecera, entradas):
                fallos.append(f'{mo_ruta} no coincide con su .po: ejecuta tools/traducciones.py mo {componente}')
    for f in fallos:
        print('ERROR: ' + f)
    if not fallos:
        print('Traducciones al día.')
    return 1 if fallos else 0


if __name__ == '__main__':
    raiz = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    os.chdir(raiz)
    orden = sys.argv[1] if len(sys.argv) > 1 else ''
    args = [a.rstrip('/') for a in sys.argv[2:]]
    if orden == 'pot' and args:
        for a in args:
            pot(a)
    elif orden == 'mo' and args:
        for a in args:
            mo(a)
    elif orden == 'comprobar':
        todos = args or [os.path.join(t, c) for t in ('plugins', 'themes') if os.path.isdir(t) for c in sorted(os.listdir(t))]
        sys.exit(comprobar(todos))
    else:
        print(__doc__)
        sys.exit(2)
