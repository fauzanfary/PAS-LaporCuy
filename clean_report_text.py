import re
from pathlib import Path
from docx import Document

FILE = Path(r"C:\laragon\www\laporwarga-tarakan\PAS_RPL_2440304012_AHMAD_FAUZAN_AL_GHIFARI\01_LAPORAN\Laporan_PAS_RPL_LaporCuy_Tarakan_FINAL.docx")


def clean(value):
    value = re.sub(r"\[([^\]]+)\]\([^)]*\)", r"\1", value)
    value = value.replace("�", "-")
    return value


doc = Document(str(FILE))
for paragraph in doc.paragraphs:
    for run in paragraph.runs:
        run.text = clean(run.text)
for table in doc.tables:
    for row in table.rows:
        for cell in row.cells:
            if clean(cell.text) != cell.text:
                cell.text = clean(cell.text)
            for paragraph in cell.paragraphs:
                for run in paragraph.runs:
                    run.text = clean(run.text)
doc.save(str(FILE))
print(FILE)
