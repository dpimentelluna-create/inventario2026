#!/usr/bin/env python3
"""Genera el DOCX y el PDF del Manual del Usuario a partir de resources/manual/manual.json.

Uso:  python3 build_docx.py [salida.docx]
      python3 build_docx.py --sin-capturas [salida.pdf]   (versión de demostración, solo texto)
El PDF se obtiene convirtiendo este mismo DOCX con LibreOffice (ver build_todo.sh),
de modo que DOCX y PDF siempre tienen el mismo contenido.

#DEMO  Con --sin-capturas se omiten por completo los bloques «captura» (imagen, recuadro
#DEMO  «Captura pendiente», pie «Figura N.»). El resto del contenido es idéntico. Esta versión
#DEMO  no sobrescribe el DOCX oficial ni docs/manual/Capturas_pendientes.md.
"""
import json, re, subprocess, sys, os, tempfile
from docx import Document
from docx.shared import Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT, WD_TAB_LEADER
from docx.enum.section import WD_SECTION
from docx.enum.style import WD_STYLE_TYPE
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

BASE = os.path.dirname(os.path.abspath(__file__))
RAIZ = os.path.abspath(os.path.join(BASE, '..', '..'))   # raíz del proyecto Laravel
JSON_PATH = os.environ.get('MANUAL_JSON') or os.path.join(RAIZ, 'resources', 'manual', 'manual.json')
SRC = json.load(open(JSON_PATH, encoding='utf-8'))
ESCUDO = os.path.join(RAIZ, 'public', 'logo', 'escudo.png')
FONT = 'Calibri'
CAPTURAS = []  # (n.º, pantalla, descripción) de las capturas reales que faltan
SIN_CAPTURAS = '--sin-capturas' in sys.argv  # #DEMO modo demostración: PDF solo con texto

# Paleta institucional (misma de public/css/tema-institucional.css)
B950, B900, B800, B700, B600 = '0F1E4D', '14275F', '1B3A8A', '2347A8', '2B54C4'
B300, B200, B100, B50 = '9DB5EC', 'C3D2F3', 'E1E9FA', 'F1F5FD'
GOLD600, GOLD500, GOLD100 = 'D99A0B', 'F5B82E', 'FFF3D3'
INK, MUTED = '1F2A44', '5B6785'
TEXT_W = 16.4  # cm


def rgb(h):
    return RGBColor.from_string(h)


# ---------- utilidades XML ----------
def shade(cell, color):
    tcPr = cell._tc.get_or_add_tcPr()
    for e in tcPr.findall(qn('w:shd')):
        tcPr.remove(e)
    shd = OxmlElement('w:shd')
    shd.set(qn('w:val'), 'clear'); shd.set(qn('w:color'), 'auto'); shd.set(qn('w:fill'), color)
    tcPr.append(shd)


def borders(cell, **kw):
    """kw: top/left/bottom/right = (grosor_octavos_pt, color, estilo) o None para quitar."""
    tcPr = cell._tc.get_or_add_tcPr()
    b = tcPr.find(qn('w:tcBorders'))
    if b is None:
        b = OxmlElement('w:tcBorders'); tcPr.append(b)
    for side in ('top', 'left', 'bottom', 'right'):
        v = kw.get(side, 'nada')
        if v == 'nada':
            continue
        el = OxmlElement('w:' + side)
        if v is None:
            el.set(qn('w:val'), 'nil')
        else:
            el.set(qn('w:val'), v[2] if len(v) > 2 else 'single')
            el.set(qn('w:sz'), str(v[0])); el.set(qn('w:space'), '0'); el.set(qn('w:color'), v[1])
        b.append(el)


def cell_margins(cell, top=80, bottom=80, left=140, right=140):
    tcPr = cell._tc.get_or_add_tcPr()
    m = OxmlElement('w:tcMar')
    for k, v in (('top', top), ('left', left), ('bottom', bottom), ('right', right)):
        e = OxmlElement('w:' + k); e.set(qn('w:w'), str(v)); e.set(qn('w:type'), 'dxa'); m.append(e)
    tcPr.append(m)


def no_table_borders(table):
    tblPr = table._tbl.tblPr
    b = OxmlElement('w:tblBorders')
    for s in ('top', 'left', 'bottom', 'right', 'insideH', 'insideV'):
        e = OxmlElement('w:' + s); e.set(qn('w:val'), 'nil'); b.append(e)
    tblPr.append(b)


def fixed_widths(table, widths_cm):
    table.autofit = False
    tblPr = table._tbl.tblPr
    lay = OxmlElement('w:tblLayout'); lay.set(qn('w:type'), 'fixed'); tblPr.append(lay)
    ind = OxmlElement('w:tblInd'); ind.set(qn('w:w'), '120'); ind.set(qn('w:type'), 'dxa'); tblPr.append(ind)
    for row in table.rows:
        for c, w in zip(row.cells, widths_cm):
            c.width = Cm(w)


def para_border(p, side='bottom', color=B200, sz=6, space=2):
    pPr = p._p.get_or_add_pPr()
    pb = pPr.find(qn('w:pBdr'))
    if pb is None:
        pb = OxmlElement('w:pBdr'); pPr.append(pb)
    e = OxmlElement('w:' + side)
    e.set(qn('w:val'), 'single'); e.set(qn('w:sz'), str(sz)); e.set(qn('w:space'), str(space)); e.set(qn('w:color'), color)
    pb.append(e)


def set_font(style_or_run_font, name=FONT):
    style_or_run_font.name = name


def style_fonts(style, size, color, bold=False, italic=False):
    f = style.font
    f.name = FONT; f.size = Pt(size); f.bold = bold; f.italic = italic; f.color.rgb = rgb(color)
    rPr = style.element.get_or_add_rPr()
    rf = rPr.find(qn('w:rFonts'))
    if rf is None:
        rf = OxmlElement('w:rFonts'); rPr.insert(0, rf)
    for a in ('ascii', 'hAnsi', 'eastAsia', 'cs'):
        rf.set(qn('w:' + a), FONT)
    for a in ('asciiTheme', 'hAnsiTheme', 'eastAsiaTheme', 'cstheme'):
        if rf.get(qn('w:' + a)) is not None:
            del rf.attrib[qn('w:' + a)]


def add_runs(p, text, size=None, color=INK, bold=False, italic=False):
    """Texto con **negrita** en línea."""
    parts = re.split(r'(\*\*.+?\*\*)', text)
    for part in parts:
        if not part:
            continue
        b = bold
        if part.startswith('**') and part.endswith('**'):
            part = part[2:-2]; b = True
        r = p.add_run(part)
        r.bold = b; r.italic = italic
        r.font.name = FONT
        if size: r.font.size = Pt(size)
        r.font.color.rgb = rgb(color)
    return p


def field(p, instr, size=9, color=MUTED, texto='1'):
    def fc(t):
        r = p.add_run(); r.font.size = Pt(size); r.font.color.rgb = rgb(color); r.font.name = FONT
        e = OxmlElement('w:fldChar'); e.set(qn('w:fldCharType'), t); r._r.append(e); return r
    fc('begin')
    r = p.add_run(); r.font.size = Pt(size)
    it = OxmlElement('w:instrText'); it.set(qn('xml:space'), 'preserve'); it.text = ' %s ' % instr; r._r.append(it)
    fc('separate')
    r = p.add_run(texto); r.font.size = Pt(size); r.font.color.rgb = rgb(color); r.font.name = FONT
    fc('end')


def spacing(p, before=0, after=0, line=None, keep_next=False):
    pf = p.paragraph_format
    pf.space_before = Pt(before); pf.space_after = Pt(after)
    if line: pf.line_spacing = line
    if keep_next: pf.keep_with_next = True


# ---------- construcción ----------
def estilos(doc):
    st = doc.styles
    style_fonts(st['Normal'], 11, INK)
    st['Normal'].paragraph_format.space_after = Pt(6)
    st['Normal'].paragraph_format.line_spacing = 1.2
    h1, h2, h3 = st['Heading 1'], st['Heading 2'], st['Heading 3']
    style_fonts(h1, 22, B900, bold=True)
    h1.paragraph_format.space_before = Pt(0); h1.paragraph_format.space_after = Pt(14)
    h1.paragraph_format.page_break_before = True; h1.paragraph_format.keep_with_next = True
    style_fonts(h2, 15, B800, bold=True)
    h2.paragraph_format.space_before = Pt(14); h2.paragraph_format.space_after = Pt(4)
    h2.paragraph_format.keep_with_next = True
    style_fonts(h3, 12.5, B800, bold=True)
    h3.paragraph_format.space_before = Pt(8); h3.paragraph_format.space_after = Pt(3)
    h3.paragraph_format.keep_with_next = True
    for n, ind in (('toc 1', 0), ('toc 2', 0.8)):
        s = st.add_style(n, WD_STYLE_TYPE.PARAGRAPH)
        s.element.set(qn('w:styleId'), 'TOC' + n[-1])
        s.base_style = st['Normal']
        style_fonts(s, 11 if n == 'toc 2' else 11.5, INK if n == 'toc 2' else B900, bold=(n == 'toc 1'))
        s.paragraph_format.left_indent = Cm(ind)
        s.paragraph_format.space_before = Pt(7 if n == 'toc 1' else 0)
        s.paragraph_format.space_after = Pt(2)
        s.paragraph_format.tab_stops.add_tab_stop(Cm(TEXT_W), WD_TAB_ALIGNMENT.RIGHT, WD_TAB_LEADER.DOTS)


def portada(doc, m):
    sec = doc.sections[0]
    sec.page_width, sec.page_height = Cm(21), Cm(29.7)
    sec.left_margin = sec.right_margin = Cm(2.3); sec.top_margin = Cm(2.0); sec.bottom_margin = Cm(2.0)
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 40, 14)
    p.add_run().add_picture(ESCUDO, width=Cm(5.2))
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 6, 2)
    add_runs(p, m['institucion'].upper(), 21, B900, bold=True)
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 0, 26)
    add_runs(p, 'INSTITUCIÓN EDUCATIVA', 10.5, MUTED, bold=True)
    para_border(p, 'bottom', GOLD500, 18, 10)
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 18, 40)
    add_runs(p, m['sistema'], 17, B600, bold=True)
    # bloque del título
    t = doc.add_table(rows=1, cols=1); t.alignment = WD_TABLE_ALIGNMENT.CENTER; no_table_borders(t)
    fixed_widths(t, [TEXT_W])
    c = t.rows[0].cells[0]; shade(c, B900); cell_margins(c, 380, 380, 300, 300)
    borders(c, bottom=(36, GOLD500))
    p = c.paragraphs[0]; p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 0, 0)
    add_runs(p, m['titulo'], 34, 'FFFFFF', bold=True)
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 26, 0)
    add_runs(p, m['area'], 14, B800, bold=True)
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 150, 0)
    para_border(p, 'top', B200, 6, 10)
    add_runs(p, 'Versión %s' % m['version'], 12, INK, bold=True)
    add_runs(p, '   ·   ', 12, B300)
    add_runs(p, m['fecha'], 12, INK)


def encabezado_pie(doc, m):
    sec = doc.add_section(WD_SECTION.NEW_PAGE)
    sec.left_margin = sec.right_margin = Cm(2.3); sec.top_margin = Cm(2.5); sec.bottom_margin = Cm(2.2)
    sec.header_distance = Cm(1.0); sec.footer_distance = Cm(1.0)
    sec.header.is_linked_to_previous = False; sec.footer.is_linked_to_previous = False
    hp = sec.header.paragraphs[0]; hp.style = doc.styles['Normal']; spacing(hp, 0, 0)
    hp.paragraph_format.tab_stops.add_tab_stop(Cm(TEXT_W), WD_TAB_ALIGNMENT.RIGHT)
    hp.add_run().add_picture(ESCUDO, height=Cm(0.95))
    add_runs(hp, '  ' + m['institucion'], 9.5, B900, bold=True)
    add_runs(hp, '\t' + m['titulo'].title().replace('Del', 'del') + ' · ' + m['sistema'], 9, MUTED)
    para_border(hp, 'bottom', GOLD500, 8, 6)
    fp = sec.footer.paragraphs[0]; fp.style = doc.styles['Normal']; spacing(fp, 0, 0)
    fp.paragraph_format.tab_stops.add_tab_stop(Cm(TEXT_W), WD_TAB_ALIGNMENT.RIGHT)
    para_border(fp, 'top', B200, 6, 6)
    add_runs(fp, '%s · Versión %s · %s' % (m['area'], m['version'], m['fecha']), 8.5, MUTED)
    add_runs(fp, '\tPágina ', 9, MUTED, bold=True)
    field(fp, 'PAGE', 9, B800)


def entradas_indice():
    """Lista (nivel, texto) de lo que aparece en el índice."""
    e = []
    for c in SRC['capitulos']:
        e.append((1, '%s. %s' % (c['id'], c['titulo'])))
        for i, sec in enumerate(c.get('secciones', []), 1):
            e.append((2, '%s.%d  %s' % (c['id'], i, sec['titulo'])))
        for mod in c.get('modulos', []):
            e.append((2, '%s  %s' % (mod['id'], mod['nombre'])))
    return e


def indice(doc, paginas):
    p = doc.add_paragraph(); spacing(p, 0, 4)
    add_runs(p, 'ÍNDICE', 22, B900, bold=True)
    p = doc.add_paragraph(); spacing(p, 0, 10); para_border(p, 'bottom', GOLD500, 12, 6)
    ent = entradas_indice()
    for n, (nivel, texto) in enumerate(ent):
        p = doc.add_paragraph(style='toc %d' % nivel)
        pg = str(paginas.get(texto, '·'))
        if n == 0:
            for t in ('begin',):
                r = p.add_run(); e = OxmlElement('w:fldChar'); e.set(qn('w:fldCharType'), t); r._r.append(e)
            r = p.add_run(); it = OxmlElement('w:instrText'); it.set(qn('xml:space'), 'preserve')
            it.text = ' TOC \\o "1-2" \\h \\z \\u '; r._r.append(it)
            r = p.add_run(); e = OxmlElement('w:fldChar'); e.set(qn('w:fldCharType'), 'separate'); r._r.append(e)
        p.add_run(texto + '\t' + pg)
        if n == len(ent) - 1:
            r = p.add_run(); e = OxmlElement('w:fldChar'); e.set(qn('w:fldCharType'), 'end'); r._r.append(e)


def bloque_pendiente(doc, texto):
    t = doc.add_table(rows=1, cols=1); no_table_borders(t); fixed_widths(t, [TEXT_W])
    c = t.rows[0].cells[0]; shade(c, B50); cell_margins(c, 120, 120, 200, 200)
    borders(c, left=(18, B300))
    p = c.paragraphs[0]; spacing(p, 0, 0)
    add_runs(p, texto, 10.5, MUTED, italic=True)
    sp = doc.add_paragraph(); spacing(sp, 0, 0); sp.paragraph_format.line_spacing = 0.5


def nota(doc, tipo, texto):
    col = (GOLD500, GOLD100, 'Importante') if tipo == 'importante' else (B600, B50, 'Consejo')
    t = doc.add_table(rows=1, cols=1); no_table_borders(t); fixed_widths(t, [TEXT_W])
    c = t.rows[0].cells[0]; shade(c, col[1]); cell_margins(c, 110, 110, 200, 200)
    borders(c, left=(30, col[0]))
    p = c.paragraphs[0]; spacing(p, 0, 0)
    add_runs(p, col[2] + ': ', 10.5, B900 if tipo != 'importante' else '7A4B00', bold=True)
    add_runs(p, texto, 10.5, INK)
    sp = doc.add_paragraph(); spacing(sp, 0, 2)


def sub(doc, texto):
    p = doc.add_paragraph(); spacing(p, 8, 3, keep_next=True)
    add_runs(p, texto, 11.5, B700, bold=True)


def captura(doc, pie, n, pantalla=None, archivo=None):
    # Si hay una imagen real en public/manual/img, se inserta; si no, se deja el recuadro «Captura pendiente».
    ruta = os.path.join(RAIZ, 'public', 'manual', 'img', archivo) if archivo else None
    if ruta and os.path.isfile(ruta):
        p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 4, 2)
        p.add_run().add_picture(ruta, width=Cm(TEXT_W - 1))
        p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 3, 6)
        add_runs(p, 'Figura %d. ' % n, 9.5, B800, bold=True); add_runs(p, pie, 9.5, MUTED)
        return True
    t = doc.add_table(rows=1, cols=1); no_table_borders(t); fixed_widths(t, [TEXT_W])
    c = t.rows[0].cells[0]; shade(c, 'FAFBFE'); cell_margins(c, 330, 330, 200, 200)
    d = (6, B300, 'dashed'); borders(c, top=d, bottom=d, left=d, right=d)
    p = c.paragraphs[0]; p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 0, 0)
    add_runs(p, '[ Captura pendiente ]', 10.5, MUTED, bold=True, italic=True)
    if pantalla:
        q = c.add_paragraph(); q.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(q, 3, 0)
        add_runs(q, 'Pantalla a capturar: ' + pantalla, 10, MUTED, italic=True)
    p = doc.add_paragraph(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER; spacing(p, 3, 6)
    add_runs(p, 'Figura %d. ' % n, 9.5, B800, bold=True); add_runs(p, pie, 9.5, MUTED)
    return False


def lista(doc, items, ordenada):
    for i, it in enumerate(items, 1):
        p = doc.add_paragraph(); pf = p.paragraph_format
        pf.left_indent = Cm(0.9); pf.first_line_indent = Cm(-0.6); spacing(p, 0, 3)
        pf.tab_stops.add_tab_stop(Cm(0.9))
        add_runs(p, ('%d.' % i) if ordenada else '•', 11, B600, bold=True)
        add_runs(p, '\t' + it, 11)


def tabla(doc, cab, filas, anchos=None):
    t = doc.add_table(rows=1 + len(filas), cols=len(cab)); no_table_borders(t)
    w = anchos or ([5.2, TEXT_W - 5.2] if len(cab) == 2 else [TEXT_W / len(cab)] * len(cab))
    fixed_widths(t, w)
    for j, h in enumerate(cab):
        c = t.rows[0].cells[j]; shade(c, B800); cell_margins(c, 70, 70, 140, 140)
        p = c.paragraphs[0]; spacing(p, 0, 0); add_runs(p, h, 10.5, 'FFFFFF', bold=True)
    for i, fila in enumerate(filas, 1):
        for j, v in enumerate(fila):
            c = t.rows[i].cells[j]; cell_margins(c, 60, 60, 140, 140)
            if i % 2 == 0: shade(c, B50)
            borders(c, bottom=(4, B200))
            p = c.paragraphs[0]; spacing(p, 0, 0); add_runs(p, v, 10.5, INK, bold=(j == 0))
    if SIN_CAPTURAS:  # #DEMO paginación: una fila no se parte entre dos páginas y la cabecera se repite
        for i, row in enumerate(t.rows):
            trPr = row._tr.get_or_add_trPr()
            trPr.append(OxmlElement('w:cantSplit'))
            if i == 0:
                trPr.append(OxmlElement('w:tblHeader'))
    sp = doc.add_paragraph(); spacing(sp, 0, 2)


def render_bloque(doc, b, cnt):
    t = b['t']
    if t == 'p':
        p = doc.add_paragraph(); add_runs(p, b['x'], 11)
    elif t in ('ul', 'ol'):
        lista(doc, b['items'], t == 'ol')
    elif t == 'sub':
        sub(doc, b['x'])
    elif t == 'tabla':
        tabla(doc, b['cab'], b['filas'], b.get('anchos'))
    elif t == 'nota':
        nota(doc, b['tipo'], b['x'])
    elif t == 'captura':
        if SIN_CAPTURAS:  # #DEMO no se dibuja nada: ni imagen, ni recuadro, ni pie de figura
            return
        cnt[0] += 1
        if not captura(doc, b['pie'], cnt[0], b.get('pantalla'), b.get('archivo')):
            CAPTURAS.append((cnt[0], b.get('pantalla', ''), b['pie']))


def banda_modulo(doc, mod):
    t = doc.add_table(rows=1, cols=1); no_table_borders(t); fixed_widths(t, [TEXT_W])
    c = t.rows[0].cells[0]; shade(c, B900); cell_margins(c, 150, 150, 320, 320)
    borders(c, left=(60, GOLD500))
    p = c.paragraphs[0]; p.style = doc.styles['Heading 2']
    p.paragraph_format.page_break_before = True
    spacing(p, 0, 0, keep_next=True)
    r = p.add_run(mod['id'] + '  '); r.font.size = Pt(24); r.font.color.rgb = rgb(GOLD500); r.bold = True; r.font.name = FONT
    r = p.add_run(mod['nombre']); r.font.size = Pt(24); r.font.color.rgb = rgb('FFFFFF'); r.bold = True; r.font.name = FONT
    r.font.all_caps = True
    p2 = c.add_paragraph(); spacing(p2, 2, 0)
    add_runs(p2, 'Módulo del sistema · ' + SRC['meta']['sistema'], 10, B200)
    sp = doc.add_paragraph(); spacing(sp, 0, 0)


def modulo(doc, mod, cnt):
    banda_modulo(doc, mod)
    for i, nombre in enumerate(SRC['apartados_modulo']):
        p = doc.add_paragraph(style='Heading 3')
        para_border(p, 'bottom', B200, 6, 2)
        p.paragraph_format.tab_stops.add_tab_stop(Cm(0.8))
        add_runs(p, str(i + 1), 12.5, GOLD600, bold=True); add_runs(p, '\t' + nombre, 12.5, B800, bold=True)
        for b in mod['apartados'][i]:
            render_bloque(doc, b, cnt)


def capitulo(doc, c, cnt):
    p = doc.add_paragraph(style='Heading 1'); add_runs(p, '%s. %s' % (c['id'], c['titulo']), 22, B900, bold=True)
    para_border(p, 'bottom', GOLD500, 12, 6)
    if c.get('intro'):
        q = doc.add_paragraph(); add_runs(q, c['intro'], 11)
    if c.get('modulos'):
        tabla(doc, ['N.º', 'Módulo (nombre del menú)'], [[m['id'], m['nombre']] for m in c['modulos']])
    for b in c.get('bloques', []):
        render_bloque(doc, b, cnt)
    for i, sec in enumerate(c.get('secciones', []), 1):
        h = doc.add_paragraph(style='Heading 2')
        add_runs(h, '%s.%d  %s' % (c['id'], i, sec['titulo']), 15, B800, bold=True)
        for b in sec['bloques']:
            render_bloque(doc, b, cnt)
    for mod in c.get('modulos', []):
        modulo(doc, mod, cnt)


def construir(salida, paginas):
    doc = Document()
    estilos(doc)
    cp = doc.core_properties
    cp.title = '%s - %s' % (SRC['meta']['titulo'].title(), SRC['meta']['sistema'])
    cp.comments = 'Generado desde manual.json (archivo maestro). Los cambios hechos directamente en este DOCX no actualizan el manual: edite manual.json y regenere.'
    cp.author = SRC['meta']['area']; cp.subject = SRC['meta']['institucion']
    portada(doc, SRC['meta'])
    encabezado_pie(doc, SRC['meta'])
    indice(doc, paginas)
    cnt = [0]
    CAPTURAS.clear()
    for c in SRC['capitulos']:
        capitulo(doc, c, cnt)
    doc.save(salida)


def paginas_desde_pdf(pdf):
    """Segunda pasada: detecta en qué página cae cada entrada del índice (usa pypdf)."""
    from pypdf import PdfReader
    rd = PdfReader(pdf)
    n = len(rd.pages)
    textos = [re.sub(r'\s+', ' ', pg.extract_text() or '').lower() for pg in rd.pages]
    res = {}
    ini = next(i for i, t in enumerate(textos) if 'índice' in t and 'presentación' in t) + 1
    prev = ini - 1
    for nivel, texto in entradas_indice():
        clave = re.sub(r'\s+', ' ', texto).lower()
        es_modulo = bool(re.match(r'^4\.\d+\s', texto))
        desde = prev + 1 if (nivel == 1 or es_modulo) else prev
        for i in range(max(desde, ini), n):
            if clave in textos[i]:
                res[texto] = i + 1; prev = i; break
    return res


def buscar_soffice():
    import shutil
    for n in ('soffice', 'soffice.exe', 'libreoffice'):
        p = shutil.which(n)
        if p: return p
    for p in (r'C:\Program Files\LibreOffice\program\soffice.exe',
              r'C:\Program Files (x86)\LibreOffice\program\soffice.exe',
              '/Applications/LibreOffice.app/Contents/MacOS/soffice'):
        if os.path.exists(p): return p
    raise SystemExit('No se encontró LibreOffice (soffice). Instálelo o defina la variable SOFFICE.')


def a_pdf(docx, carpeta):
    exe = os.environ.get('SOFFICE') or buscar_soffice()
    subprocess.run([exe, '--headless', '--convert-to', 'pdf', '--outdir', carpeta, docx],
                   capture_output=True, check=True)
    return os.path.join(carpeta, os.path.splitext(os.path.basename(docx))[0] + '.pdf')


def generar_demo(pdf_final):
    """#DEMO Genera solo el PDF de demostración (sin capturas). El DOCX intermedio va a una carpeta temporal."""
    import shutil
    tmp = tempfile.mkdtemp()
    docx = os.path.join(tmp, 'Manual_Usuario_Inventario2026_V1.0_demo.docx')
    construir(docx, {})                         # pasada 1: sin números de página
    pag = paginas_desde_pdf(a_pdf(docx, tmp))   # se mide en qué página cae cada título
    construir(docx, pag)                        # pasada 2: índice con números reales
    os.makedirs(os.path.dirname(os.path.abspath(pdf_final)), exist_ok=True)
    shutil.move(a_pdf(docx, tmp), pdf_final)
    shutil.rmtree(tmp, ignore_errors=True)
    print('PDF de demostración (sin capturas):', pdf_final)
    print('Entradas del índice con página: %d de %d' % (len(pag), len(entradas_indice())))


if __name__ == '__main__':
    if SIN_CAPTURAS:  # #DEMO
        args = [a for a in sys.argv[1:] if a != '--sin-capturas']
        generar_demo(args[0] if args else os.path.join(
            RAIZ, 'resources', 'manual', 'Manual_Usuario_Inventario2026_V1.0_demo.pdf'))
        sys.exit(0)
    salida = sys.argv[1] if len(sys.argv) > 1 else os.path.join(RAIZ, 'docs', 'manual', 'Manual_Usuario_Inventario2026_V1.0.docx')
    os.makedirs(os.path.dirname(os.path.abspath(salida)), exist_ok=True)
    construir(salida, {})                       # pasada 1: sin números de página
    tmp = tempfile.mkdtemp()
    pag = paginas_desde_pdf(a_pdf(salida, tmp))  # se mide en qué página cae cada título
    construir(salida, pag)                      # pasada 2: índice con números reales
    pdf = a_pdf(salida, os.path.dirname(os.path.abspath(salida)))
    ruta_cap = os.path.join(os.path.dirname(os.path.abspath(salida)), 'Capturas_pendientes.md')
    with open(ruta_cap, 'w', encoding='utf-8') as f:
        f.write('# Capturas reales pendientes del manual\n\n| Figura | Pantalla a capturar | Uso en el manual |\n|---|---|---|\n')
        for n, pant, pie in CAPTURAS:
            f.write('| %d | %s | %s |\n' % (n, pant, pie))
    print('DOCX:', salida); print('PDF :', pdf); print('Capturas pendientes:', len(CAPTURAS))
    print('Entradas del índice con página: %d de %d' % (len(pag), len(entradas_indice())))
