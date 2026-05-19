from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
from xml.sax.saxutils import escape

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "Crop_Advisory_Presentation.pptx"
EMU = 914400
W, H = int(13.333 * EMU), int(7.5 * EMU)
C = {"leaf": "256D3B", "field": "D99B2B", "ink": "1B2A22", "muted": "65736A", "soft": "F6FAF5", "sky": "E9F4FF", "line": "D9E2DC", "white": "FFFFFF"}


def emu(v):
    return int(v * EMU)


def tx_box(idx, x, y, w, h, text, size=18, color="1B2A22", bold=False, name="Text"):
    paras = []
    for line in text.split("\n"):
        paras.append(f"""<a:p><a:r><a:rPr lang="en-US" sz="{int(size*100)}" b="{1 if bold else 0}"><a:solidFill><a:srgbClr val="{color}"/></a:solidFill><a:latin typeface="Aptos"/></a:rPr><a:t>{escape(line)}</a:t></a:r><a:endParaRPr lang="en-US" sz="{int(size*100)}"/></a:p>""")
    return f"""<p:sp><p:nvSpPr><p:cNvPr id="{idx}" name="{name} {idx}"/><p:cNvSpPr txBox="1"/><p:nvPr/></p:nvSpPr><p:spPr><a:xfrm><a:off x="{emu(x)}" y="{emu(y)}"/><a:ext cx="{emu(w)}" cy="{emu(h)}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln></p:spPr><p:txBody><a:bodyPr wrap="square" anchor="t"/><a:lstStyle/>{''.join(paras)}</p:txBody></p:sp>"""


def rect(idx, x, y, w, h, fill="FFFFFF", line="D9E2DC"):
    return f"""<p:sp><p:nvSpPr><p:cNvPr id="{idx}" name="Card {idx}"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr><p:spPr><a:xfrm><a:off x="{emu(x)}" y="{emu(y)}"/><a:ext cx="{emu(w)}" cy="{emu(h)}"/></a:xfrm><a:prstGeom prst="roundRect"><a:avLst/></a:prstGeom><a:solidFill><a:srgbClr val="{fill}"/></a:solidFill><a:ln w="9525"><a:solidFill><a:srgbClr val="{line}"/></a:solidFill></a:ln></p:spPr><p:txBody><a:bodyPr/><a:lstStyle/><a:p/></p:txBody></p:sp>"""


def card(idx, x, y, w, h, head, body, fill="FFFFFF"):
    return rect(idx, x, y, w, h, fill) + tx_box(idx+100, x+0.18, y+0.16, w-0.36, 0.32, head, 13, C["ink"], True) + tx_box(idx+200, x+0.18, y+0.55, w-0.36, h-0.65, body, 10, C["muted"])


def base_slide(title, kicker, body_shapes, n):
    parts = [
        f"""<p:bg><p:bgPr><a:solidFill><a:srgbClr val="FBFDF9"/></a:solidFill></p:bgPr></p:bg>""",
        tx_box(2, 0.55, 0.35, 3.2, 0.3, kicker.upper(), 9, C["leaf"], True, "Kicker"),
        rect(3, 0.55, 0.68, 11.2, 0.01, C["line"], C["line"]),
        tx_box(4, 0.55, 0.82, 10.9, 0.75, title, 24, C["ink"], True, "Title"),
        *body_shapes,
        tx_box(900, 0.55, 6.95, 10.5, 0.2, f"KrishiMitra | MVC Laravel Project | {n}", 7.5, C["muted"], False, "Footer"),
    ]
    return slide_xml(parts)


def slide_xml(shapes):
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
<p:cSld><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>{''.join(shapes)}</p:spTree></p:cSld><p:clrMapOvr><a:masterClrMapping/></p:clrMapOvr></p:sld>"""


def cover():
    shapes = [
        rect(2, 0, 0, 13.333, 7.5, C["soft"], C["soft"]),
        tx_box(3, 0.7, 1.05, 7.2, 0.95, "Crop Advisory and Farmer's Companion", 32, C["ink"], True),
        tx_box(4, 0.72, 2.02, 6.2, 0.4, "Precision Guidance for Sustainable Agriculture", 15, C["leaf"], True),
        tx_box(5, 0.72, 2.55, 6.0, 0.9, "MVC Laravel project covering authentication, crop CRUD, weather advisories, pest reports, alerts, analytics, reports and APIs.", 13, C["muted"]),
        rect(6, 8.0, 1.0, 3.7, 3.2, C["sky"], C["leaf"]),
        rect(7, 8.0, 4.55, 3.8, 0.22, C["field"], C["field"]),
        rect(8, 8.0, 4.9, 3.8, 0.22, C["leaf"], C["leaf"]),
        tx_box(9, 0.72, 5.7, 5.0, 0.3, "Prepared for Continuous Assessment 3", 11, C["ink"], True),
        tx_box(900, 0.55, 6.95, 10.5, 0.2, "KrishiMitra | MVC Laravel Project | 1", 7.5, C["muted"]),
    ]
    return slide_xml(shapes)


slides = [
    cover(),
    base_slide("Farm decisions need timely crop, weather, and pest guidance.", "Problem", [
        card(10, 0.75, 1.8, 3.35, 2.1, "Farmer pain point", "Crop choice depends on soil, season, rainfall and temperature, but advice is often scattered."),
        card(20, 4.5, 1.8, 3.35, 2.1, "Risk exposure", "Rainfall warnings, heat stress and pest attacks can reduce yield if precautions arrive late.", C["sky"]),
        card(30, 8.25, 1.8, 3.35, 2.1, "Project response", "KrishiMitra centralizes crop recommendations, advisories, alerts and reports in one MVC system."),
    ], 2),
    base_slide("The project is built directly against the 30-mark assignment rubric.", "Rubric Fit", [
        card(10, 0.8, 1.7, 3.2, 2.7, "Functionality / 10", "Authentication, crop CRUD, recommendations, weather, pests, advisories, alerts, reports and API."),
        card(20, 4.35, 1.7, 3.2, 2.7, "User Interface / 10", "Sidebar master layout, dashboard counters, forms, tables, validation feedback and responsive pages.", C["sky"]),
        card(30, 7.9, 1.7, 3.2, 2.7, "Code Quality / 10", "MVC separation, services, form requests, models, migrations, seeders and documentation."),
    ], 3),
    base_slide("Laravel MVC keeps request handling, business logic and UI clearly separated.", "Architecture", [
        card(10, 0.8, 2.1, 1.75, 1.0, "Browser / Blade UI", ""),
        card(20, 3.0, 2.1, 1.75, 1.0, "Routes", ""),
        card(30, 5.0, 2.1, 1.75, 1.0, "Controllers", ""),
        card(40, 7.25, 2.1, 1.75, 1.0, "Services", ""),
        card(50, 9.45, 2.1, 1.75, 1.0, "Models + SQLite", "", C["sky"]),
        tx_box(70, 1.0, 4.15, 10.3, 0.8, "Named routes and resource routes connect the modules. Controllers validate input, call services, then return Blade or JSON responses.", 13, C["muted"]),
    ], 4),
    base_slide("The implemented system covers the major screens expected from a three-student project.", "Working Features", [
        card(10, 0.75, 1.65, 3.25, 1.35, "Auth", "Register, login, logout, password reset"),
        card(20, 4.45, 1.65, 3.25, 1.35, "Crops", "CRUD, details, recommendations, analytics, calendar", C["sky"]),
        card(30, 8.15, 1.65, 3.25, 1.35, "Weather", "Forecast advisories, warning levels, logs"),
        card(40, 0.75, 3.65, 3.25, 1.35, "Pests", "Pest alerts and report submission", C["sky"]),
        card(50, 4.45, 3.65, 3.25, 1.35, "Advisory", "Publish advisories and create alerts"),
        card(60, 8.15, 3.65, 3.25, 1.35, "Reports", "Summary reports and seeded demo data", C["sky"]),
    ], 5),
    base_slide("Migrations and seeders make the project repeatable and demo-ready.", "Database And API", [
        card(10, 0.8, 1.7, 4.8, 3.5, "Main database entities", "users, crops, farmer_profiles, weather_advisories, pest_alerts, advisory_requests, advisories, alerts, pest_reports, weather_logs", C["sky"]),
        card(20, 6.2, 1.7, 4.8, 3.5, "REST endpoints", "GET /api/v1/crops\nGET /api/v1/weather/{district}\nPOST /api/v1/recommend\n\nResponses use JSON and project headers where relevant."),
    ], 6),
    base_slide("The UI is simple, readable and presentation-friendly.", "Interface", [
        card(10, 0.8, 1.55, 3.2, 3.3, "Master layout", "One sidebar connects all modules and makes navigation clear during evaluation."),
        card(20, 4.35, 1.55, 3.2, 3.3, "Dashboard", "Counters and latest warnings show the project state immediately after seeding.", C["sky"]),
        card(30, 7.9, 1.55, 3.2, 3.3, "Forms", "CSRF, method fields, validation errors and old input are visible in CRUD flows."),
    ], 7),
    base_slide("The codebase demonstrates syllabus topics without unnecessary complexity.", "Implementation Quality", [
        card(10, 1.0, 1.45, 10.2, 0.85, "Controllers", "AuthController, CropController, WeatherController, PestController, AdvisoryController"),
        card(20, 1.0, 2.6, 10.2, 0.85, "Services", "CropRecommendationService, WeatherRiskService, AlertService, AnalyticsService", C["sky"]),
        card(30, 1.0, 3.75, 10.2, 0.85, "Validation", "FormRequest classes and validation support files"),
        card(40, 1.0, 4.9, 10.2, 0.85, "Database", "Migrations, seeders, Eloquent relationships and SQLite", C["sky"]),
    ], 8),
    base_slide("Setup and testing are complete, so the evaluator can run the project immediately.", "Verification", [
        card(10, 0.8, 1.7, 3.3, 2.5, "Database", "php artisan migrate:fresh --seed passed and creates all demo records."),
        card(20, 4.45, 1.7, 3.3, 2.5, "Routes", "php artisan route:list shows 71 web and API routes.", C["sky"]),
        card(30, 8.1, 1.7, 3.3, 2.5, "Tests", "php artisan test passed. Key pages were smoke tested with HTTP 200 responses."),
    ], 9),
    base_slide("KrishiMitra is ready for report submission and classroom presentation.", "Conclusion", [
        tx_box(10, 0.9, 1.8, 9.8, 1.0, "The project demonstrates a complete Laravel MVC application with meaningful agriculture-domain functionality, structured UI, database-backed modules, API support and clean implementation evidence.", 18, C["ink"], True),
        card(20, 1.0, 3.35, 3.0, 1.35, "Best scoring angle", "Show crop CRUD, recommendation result, dashboard and API."),
        card(30, 4.6, 3.35, 3.0, 1.35, "Demo login", "officer@krishimitra.test\npassword", C["sky"]),
        card(40, 8.2, 3.35, 3.0, 1.35, "Run link", "http://127.0.0.1:8000"),
    ], 10),
]


def presentation_xml():
    ids = "\n".join([f'<p:sldId id="{256+i}" r:id="rId{i}"/>' for i in range(1, len(slides)+1)])
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:presentation xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main"><p:sldMasterIdLst><p:sldMasterId id="2147483648" r:id="rId{len(slides)+1}"/></p:sldMasterIdLst><p:sldIdLst>{ids}</p:sldIdLst><p:sldSz cx="{W}" cy="{H}" type="wide"/><p:notesSz cx="6858000" cy="9144000"/><p:defaultTextStyle/></p:presentation>"""


def presentation_rels():
    rels = [f'<Relationship Id="rId{i}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide" Target="slides/slide{i}.xml"/>' for i in range(1, len(slides)+1)]
    rels.append(f'<Relationship Id="rId{len(slides)+1}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="slideMasters/slideMaster1.xml"/>')
    rels.append(f'<Relationship Id="rId{len(slides)+2}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>')
    return f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">{''.join(rels)}</Relationships>"""


content_types = f"""<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/ppt/presentation.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml"/><Override PartName="/ppt/slideMasters/slideMaster1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideMaster+xml"/><Override PartName="/ppt/slideLayouts/slideLayout1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideLayout+xml"/><Override PartName="/ppt/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>{''.join([f'<Override PartName="/ppt/slides/slide{i}.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slide+xml"/>' for i in range(1, len(slides)+1)])}<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/><Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/></Types>"""

root_rels = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="ppt/presentation.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/><Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/></Relationships>"""
core = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><dc:title>Crop Advisory and Farmer's Companion</dc:title><dc:creator>Project Team</dc:creator><cp:lastModifiedBy>Project Team</cp:lastModifiedBy></cp:coreProperties>"""
app = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes"><Application>Microsoft PowerPoint</Application><Slides>10</Slides></Properties>"""
theme = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="KrishiMitra"><a:themeElements><a:clrScheme name="Office"><a:dk1><a:srgbClr val="000000"/></a:dk1><a:lt1><a:srgbClr val="FFFFFF"/></a:lt1><a:dk2><a:srgbClr val="1B2A22"/></a:dk2><a:lt2><a:srgbClr val="F6FAF5"/></a:lt2><a:accent1><a:srgbClr val="256D3B"/></a:accent1><a:accent2><a:srgbClr val="D99B2B"/></a:accent2><a:accent3><a:srgbClr val="E9F4FF"/></a:accent3><a:accent4><a:srgbClr val="65736A"/></a:accent4><a:accent5><a:srgbClr val="D9E2DC"/></a:accent5><a:accent6><a:srgbClr val="A33A2F"/></a:accent6><a:hlink><a:srgbClr val="0563C1"/></a:hlink><a:folHlink><a:srgbClr val="954F72"/></a:folHlink></a:clrScheme><a:fontScheme name="Office"><a:majorFont><a:latin typeface="Aptos Display"/></a:majorFont><a:minorFont><a:latin typeface="Aptos"/></a:minorFont></a:fontScheme><a:fmtScheme name="Office"><a:fillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:fillStyleLst><a:lnStyleLst><a:ln w="9525"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln></a:lnStyleLst><a:effectStyleLst><a:effectStyle><a:effectLst/></a:effectStyle></a:effectStyleLst><a:bgFillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:bgFillStyleLst></a:fmtScheme></a:themeElements></a:theme>"""
layout = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><p:sldLayout xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main" type="blank"><p:cSld name="Blank"><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr/></p:spTree></p:cSld><p:clrMapOvr><a:masterClrMapping/></p:clrMapOvr></p:sldLayout>"""
master = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><p:sldMaster xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main"><p:cSld><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr/></p:spTree></p:cSld><p:clrMap bg1="lt1" tx1="dk1" bg2="lt2" tx2="dk2" accent1="accent1" accent2="accent2" accent3="accent3" accent4="accent4" accent5="accent5" accent6="accent6" hlink="hlink" folHlink="folHlink"/><p:sldLayoutIdLst><p:sldLayoutId id="2147483649" r:id="rId1"/></p:sldLayoutIdLst><p:txStyles><p:titleStyle/><p:bodyStyle/><p:otherStyle/></p:txStyles></p:sldMaster>"""
master_rels = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout" Target="../slideLayouts/slideLayout1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="../theme/theme1.xml"/></Relationships>"""
empty_rels = """<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"/>"""

with ZipFile(OUT, "w", ZIP_DEFLATED) as z:
    z.writestr("[Content_Types].xml", content_types)
    z.writestr("_rels/.rels", root_rels)
    z.writestr("docProps/core.xml", core)
    z.writestr("docProps/app.xml", app)
    z.writestr("ppt/presentation.xml", presentation_xml())
    z.writestr("ppt/_rels/presentation.xml.rels", presentation_rels())
    z.writestr("ppt/theme/theme1.xml", theme)
    z.writestr("ppt/slideMasters/slideMaster1.xml", master)
    z.writestr("ppt/slideMasters/_rels/slideMaster1.xml.rels", master_rels)
    z.writestr("ppt/slideLayouts/slideLayout1.xml", layout)
    z.writestr("ppt/slideLayouts/_rels/slideLayout1.xml.rels", empty_rels)
    for i, s in enumerate(slides, 1):
        z.writestr(f"ppt/slides/slide{i}.xml", s)
        z.writestr(f"ppt/slides/_rels/slide{i}.xml.rels", empty_rels)

print(OUT)
