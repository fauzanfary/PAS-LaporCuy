from pathlib import Path
from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT, WD_TAB_LEADER, WD_BREAK
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor

SOURCE = Path(r"C:\Users\FAUZAN\.t3\userdata\attachments\27205248-0af3-4413-89ce-514ebb24752f-6fb4ff5f-f55d-4a12-a7c7-4fdf2e13a8e9-docx.docx")
OUTPUT = Path(r"C:\laragon\www\laporwarga-tarakan\PAS_RPL_2440304012_AHMAD_FAUZAN_AL_GHIFARI\01_LAPORAN\Laporan_PAS_RPL_LaporCuy_Tarakan_FINAL.docx")


def remove(p):
    p._element.getparent().remove(p._element)


def font(run, size=11, bold=False):
    run.font.name = 'Times New Roman'
    run.font.size = Pt(size)
    run.font.color.rgb = RGBColor(0, 0, 0)
    run.bold = bold


def bookmark(p, name, ident):
    start = OxmlElement('w:bookmarkStart')
    start.set(qn('w:id'), str(ident))
    start.set(qn('w:name'), name)
    end = OxmlElement('w:bookmarkEnd')
    end.set(qn('w:id'), str(ident))
    p._p.insert(0, start)
    p._p.append(end)


def page_ref(p, name):
    r = p.add_run()
    begin = OxmlElement('w:fldChar'); begin.set(qn('w:fldCharType'), 'begin')
    instr = OxmlElement('w:instrText'); instr.set(qn('xml:space'), 'preserve'); instr.text = f' PAGEREF {name} \\h '
    sep = OxmlElement('w:fldChar'); sep.set(qn('w:fldCharType'), 'separate')
    value = OxmlElement('w:t'); value.text = '1'
    end = OxmlElement('w:fldChar'); end.set(qn('w:fldCharType'), 'end')
    r._r.extend([begin, instr, sep, value, end]); font(r)


def list_entry(anchor, label, target):
    p = anchor.insert_paragraph_before()
    p.paragraph_format.line_spacing = 1.0
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.tab_stops.add_tab_stop(Cm(14), WD_TAB_ALIGNMENT.RIGHT, WD_TAB_LEADER.DOTS)
    r = p.add_run(label); font(r)
    p.add_run('\t')
    page_ref(p, target)


doc = Document(str(SOURCE))
figures = []
tables = []
ident = 100
for p in doc.paragraphs:
    text = p.text.strip()
    if text.startswith('Gambar '):
        name = f'Gambar{len(figures)+1}'
        bookmark(p, name, ident); ident += 1
        figures.append((text, name))
ident = 200
for p in doc.paragraphs:
    text = p.text.strip()
    if text.startswith('Tabel '):
        name = f'Tabel{len(tables)+1}'
        bookmark(p, name, ident); ident += 1
        tables.append((text, name))

paragraphs = doc.paragraphs
toc_i = next(i for i, p in enumerate(paragraphs) if p.text.strip() == 'DAFTAR ISI')
bab_i = next(i for i, p in enumerate(paragraphs) if p.style.name == 'Heading 1' and p.text.strip().startswith('BAB I'))
# Hapus judul/hasil daftar gambar dan tabel lama, tetapi pertahankan daftar isi.
for p in list(paragraphs[toc_i + 2:bab_i]):
    remove(p)
anchor = doc.paragraphs[toc_i + 2]

def title(text):
    p = anchor.insert_paragraph_before(); p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_after = Pt(10)
    r = p.add_run(text); font(r, 12, True)

def break_page():
    p = anchor.insert_paragraph_before(); p.add_run().add_break(WD_BREAK.PAGE)

title('DAFTAR GAMBAR')
for label, target in figures:
    list_entry(anchor, label, target)
break_page()
title('DAFTAR TABEL')
for label, target in tables:
    list_entry(anchor, label, target)
break_page()

settings = doc.settings._element
update = settings.find(qn('w:updateFields'))
if update is None:
    update = OxmlElement('w:updateFields'); settings.append(update)
update.set(qn('w:val'), 'true')

OUTPUT.parent.mkdir(parents=True, exist_ok=True)
doc.save(str(OUTPUT))
print(OUTPUT)
print('figures=', len(figures), 'tables=', len(tables))
