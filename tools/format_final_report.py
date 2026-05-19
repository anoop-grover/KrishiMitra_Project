from pathlib import Path
from shutil import copyfile

from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor

SOURCE = Path(r"F:\Crop_Advisory_Final_Report.docx")
OUTPUT = Path(r"C:\Users\iamgr\OneDrive\Documents\New project\Crop_Advisory_Final_Report_Formatted.docx")

BODY = RGBColor(31, 42, 34)
BLUE = RGBColor(46, 116, 181)
DARK_BLUE = RGBColor(31, 77, 120)
MUTED = RGBColor(101, 115, 106)
HEADER_FILL = "E8EEF5"


def shade_cell(cell, fill):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = tc_pr.find(qn("w:shd"))
    if shd is None:
        shd = OxmlElement("w:shd")
        tc_pr.append(shd)
    shd.set(qn("w:fill"), fill)


def set_cell_margins(cell, top=80, start=120, bottom=80, end=120):
    tc = cell._tc
    tc_pr = tc.get_or_add_tcPr()
    tc_mar = tc_pr.first_child_found_in("w:tcMar")
    if tc_mar is None:
        tc_mar = OxmlElement("w:tcMar")
        tc_pr.append(tc_mar)
    for m, v in {"top": top, "start": start, "bottom": bottom, "end": end}.items():
        node = tc_mar.find(qn(f"w:{m}"))
        if node is None:
            node = OxmlElement(f"w:{m}")
            tc_mar.append(node)
        node.set(qn("w:w"), str(v))
        node.set(qn("w:type"), "dxa")


def style_run(run, size=11, bold=False, color=BODY):
    run.font.name = "Calibri"
    run._element.rPr.rFonts.set(qn("w:eastAsia"), "Calibri")
    run.font.size = Pt(size)
    run.bold = bold
    run.font.color.rgb = color


def normalize_paragraph(paragraph, size=11, color=BODY):
    paragraph.paragraph_format.space_after = Pt(6)
    paragraph.paragraph_format.line_spacing = 1.12
    for run in paragraph.runs:
        style_run(run, size=size, color=color)


def looks_like_heading(text):
    stripped = text.strip()
    if not stripped:
        return 0
    if stripped in {"Table of Contents", "Revision History", "A. Appendices"}:
        return 1
    if stripped[0].isdigit() and ". " in stripped[:6]:
        return 1
    if stripped[:4].count(".") >= 1 and stripped[0].isdigit():
        return 2 if stripped.count(".") <= 2 else 3
    return 0


def apply_document_style(doc):
    for section in doc.sections:
        section.top_margin = Inches(1)
        section.bottom_margin = Inches(1)
        section.left_margin = Inches(1)
        section.right_margin = Inches(1)
        section.footer_distance = Inches(0.45)

    styles = doc.styles
    styles["Normal"].font.name = "Calibri"
    styles["Normal"].font.size = Pt(11)
    styles["Normal"].font.color.rgb = BODY

    for name, size, color in [
        ("Title", 22, BLUE),
        ("Heading 1", 16, BLUE),
        ("Heading 2", 13, BLUE),
        ("Heading 3", 12, DARK_BLUE),
    ]:
        styles[name].font.name = "Calibri"
        styles[name].font.size = Pt(size)
        styles[name].font.bold = True
        styles[name].font.color.rgb = color

    for i, paragraph in enumerate(doc.paragraphs):
        text = paragraph.text.strip()
        normalize_paragraph(paragraph)

        if i <= 10 and text:
            paragraph.alignment = WD_ALIGN_PARAGRAPH.CENTER
            if "Crop Advisory" in text:
                paragraph.style = "Title"
                for run in paragraph.runs:
                    style_run(run, 22, True, BLUE)
            elif "Precision Guidance" in text:
                for run in paragraph.runs:
                    style_run(run, 14, True, DARK_BLUE)
            elif "Software Requirements" in text:
                for run in paragraph.runs:
                    style_run(run, 13, True, BODY)
            else:
                for run in paragraph.runs:
                    style_run(run, 11, False, BODY)
            continue

        level = looks_like_heading(text)
        if level:
            paragraph.style = f"Heading {min(level, 3)}"
            paragraph.paragraph_format.space_before = Pt(12 if level == 1 else 8)
            paragraph.paragraph_format.space_after = Pt(6)
            for run in paragraph.runs:
                style_run(run, 16 if level == 1 else 13 if level == 2 else 12, True, BLUE if level < 3 else DARK_BLUE)
        elif text.startswith(("FR-", "GET /", "POST /", "Email:", "Password:")):
            for run in paragraph.runs:
                style_run(run, 11, True, DARK_BLUE)

    for table in doc.tables:
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        try:
            table.style = "Table Grid"
        except KeyError:
            try:
                table.style = "TableGrid"
            except KeyError:
                pass
        for row_idx, row in enumerate(table.rows):
            for cell in row.cells:
                cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
                set_cell_margins(cell)
                if row_idx == 0:
                    shade_cell(cell, HEADER_FILL)
                for paragraph in cell.paragraphs:
                    paragraph.paragraph_format.space_after = Pt(2)
                    paragraph.paragraph_format.line_spacing = 1.05
                    for run in paragraph.runs:
                        style_run(run, 10, row_idx == 0, BODY if row_idx else DARK_BLUE)

    for section in doc.sections:
        footer = section.footer.paragraphs[0]
        footer.text = "Crop Advisory and Farmer's Companion - Final Project Report"
        footer.alignment = WD_ALIGN_PARAGRAPH.CENTER
        for run in footer.runs:
            style_run(run, 9, False, MUTED)


def main():
    if not SOURCE.exists():
        raise FileNotFoundError(SOURCE)
    copyfile(SOURCE, OUTPUT)
    doc = Document(OUTPUT)
    apply_document_style(doc)
    doc.save(OUTPUT)
    print(OUTPUT)


if __name__ == "__main__":
    main()
