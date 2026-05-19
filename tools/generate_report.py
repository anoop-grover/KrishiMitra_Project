from pathlib import Path
from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.shared import Inches, Pt, RGBColor

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "Crop_Advisory_Project_Report.docx"

BLUE = RGBColor(46, 116, 181)
DARK = RGBColor(31, 77, 120)


def set_font(run, size=11, bold=False, color=None):
    run.font.name = "Calibri"
    run.font.size = Pt(size)
    run.bold = bold
    if color:
        run.font.color.rgb = color


def para(doc, text="", style=None, align=None, bold=False):
    p = doc.add_paragraph(style=style)
    if align:
        p.alignment = align
    r = p.add_run(text)
    set_font(r, 11, bold)
    return p


def bullet(doc, text):
    p = doc.add_paragraph(style="List Bullet")
    r = p.add_run(text)
    set_font(r, 11)
    return p


def numbered(doc, text):
    p = doc.add_paragraph(style="List Number")
    r = p.add_run(text)
    set_font(r, 11)
    return p


def heading(doc, text, level=1):
    p = doc.add_heading(text, level=level)
    for run in p.runs:
        set_font(run, 16 if level == 1 else 13 if level == 2 else 12, True, BLUE if level < 3 else DARK)
    return p


def table(doc, headers, rows, widths=None):
    t = doc.add_table(rows=1, cols=len(headers))
    t.style = "Table Grid"
    t.alignment = WD_TABLE_ALIGNMENT.CENTER
    hdr = t.rows[0].cells
    for i, h in enumerate(headers):
        hdr[i].text = h
        hdr[i].vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        for p in hdr[i].paragraphs:
            for r in p.runs:
                set_font(r, 10, True)
    for row in rows:
        cells = t.add_row().cells
        for i, value in enumerate(row):
            cells[i].text = str(value)
            cells[i].vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
            for p in cells[i].paragraphs:
                for r in p.runs:
                    set_font(r, 10)
    if widths:
        for row in t.rows:
            for idx, width in enumerate(widths):
                row.cells[idx].width = Inches(width)
    doc.add_paragraph()
    return t


def build():
    doc = Document()
    section = doc.sections[0]
    section.top_margin = section.bottom_margin = Inches(1)
    section.left_margin = section.right_margin = Inches(1)

    styles = doc.styles
    styles["Normal"].font.name = "Calibri"
    styles["Normal"].font.size = Pt(11)
    for name in ["Heading 1", "Heading 2", "Heading 3"]:
        styles[name].font.name = "Calibri"
    styles["Heading 1"].font.color.rgb = BLUE
    styles["Heading 2"].font.color.rgb = BLUE
    styles["Heading 3"].font.color.rgb = DARK

    # Cover page
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run("Crop Advisory and Farmer's Companion")
    set_font(r, 22, True, BLUE)
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = p.add_run("Precision Guidance for Sustainable Agriculture")
    set_font(r, 14, True, DARK)
    doc.add_paragraph()
    for line in [
        "Software Requirements Specification",
        "Course Code: MVC Laravel Framework",
        "Course Name: Web Application Development using Laravel",
        "Student Names: Student 1, Student 2, Student 3",
        "Student Registration Numbers: Reg. No. 1, Reg. No. 2, Reg. No. 3",
        "Prepared for: Continuous Assessment 3",
        "Academic Session: Spring 2026",
    ]:
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        r = p.add_run(line)
        set_font(r, 12, line.startswith("Software"))
    doc.add_page_break()

    heading(doc, "Table of Contents", 1)
    toc = [
        "Revision History",
        "1. Introduction",
        "1.1 Purpose",
        "1.2 Scope",
        "1.3 Definitions, Acronyms, and Abbreviations",
        "1.4 References",
        "1.5 Overview",
        "2. General Description",
        "2.1 Product Perspective",
        "2.2 Product Functions",
        "2.3 User Characteristics",
        "2.4 General Constraints",
        "2.5 Assumptions and Dependencies",
        "3. Specific Requirements",
        "3.1 External Interface Requirements",
        "3.2 Functional Requirements",
        "3.5 Non-Functional Requirements",
        "3.7 Design Constraints",
        "3.9 Other Requirements",
        "4. Analysis Models",
        "5. GitHub Link",
        "6. Deployed Link",
        "A. Appendices",
    ]
    for item in toc:
        para(doc, item)
    doc.add_page_break()

    heading(doc, "Revision History", 1)
    table(doc, ["Version", "Date", "Description", "Author"], [
        ["1.0", "19 May 2026", "Initial SRS and project report prepared for MVC Laravel submission.", "Project Team"],
        ["1.1", "19 May 2026", "Added rubric alignment, API summary, and implementation evidence.", "Project Team"],
    ], [0.8, 1.2, 3.6, 1.0])

    heading(doc, "1. Introduction", 1)
    para(doc, "This Software Requirements Specification describes KrishiMitra, a Laravel MVC web application for crop advisory and farmer support. The system helps farmers and agriculture officers manage crop information, weather warnings, pest risks, advisory messages, reports, and farmer profiles in one structured platform.")
    heading(doc, "1.1 Purpose", 2)
    para(doc, "The purpose of this report is to document the functionality, interface, implementation quality, and presentation readiness of the Crop Advisory and Farmer's Companion project. The report is written for academic evaluation under the MVC Laravel framework syllabus and the assignment rubric of Functionality, User Interface, and Code Quality.")
    heading(doc, "1.2 Scope", 2)
    para(doc, "The project covers user authentication, crop CRUD, crop recommendations, weather advisory management, pest alerts, farmer profile management, advisory publishing, notifications, reports, and REST API endpoints. It focuses on syllabus-supported Laravel topics such as routing, controllers, Blade, validation, sessions, models, migrations, seeders, Eloquent ORM, email classes, file uploads, and JSON responses.")
    heading(doc, "1.3 Definitions, Acronyms, and Abbreviations", 2)
    table(doc, ["Term", "Meaning"], [
        ["MVC", "Model View Controller architecture used by Laravel."],
        ["CRUD", "Create, Read, Update, Delete database operations."],
        ["SRS", "Software Requirements Specification."],
        ["API", "Application Programming Interface for JSON data access."],
        ["DFD", "Data Flow Diagram showing movement of data through the system."],
    ], [1.4, 5.1])
    heading(doc, "1.4 References", 2)
    bullet(doc, "Laravel framework documentation and syllabus topics from MVC Laravel units.")
    bullet(doc, "Problem statement: Crop Advisory and Farmer's Companion for sustainable agriculture.")
    bullet(doc, "Local project implementation in the Laravel workspace.")
    heading(doc, "1.5 Overview", 2)
    para(doc, "The report is organized into introduction, general description, specific requirements, analysis models, links/proofs, and appendices. The content is concise but complete enough to support the 30-mark assignment evaluation.")

    heading(doc, "2. General Description", 1)
    heading(doc, "2.1 Product Perspective", 2)
    para(doc, "KrishiMitra is a standalone Laravel MVC application. It uses Blade for the interface, controllers for request handling, Eloquent models for database interaction, migrations and seeders for database setup, and named/resource routes for navigation.")
    heading(doc, "2.2 Product Functions", 2)
    for item in [
        "Register, login, logout, and reset passwords.",
        "Create, view, edit, delete, analyze, and recommend crops.",
        "Maintain farmer profiles including land, soil, irrigation, and uploaded soil reports.",
        "Manage weather forecasts, warnings, weather logs, pest alerts, and pest reports.",
        "Publish advisories, create alerts, view reports, and access JSON API endpoints.",
    ]:
        bullet(doc, item)
    heading(doc, "2.3 User Characteristics", 2)
    para(doc, "Primary users are farmers, agriculture students, and agriculture officers. Farmers need simple advisory information, while officers and evaluators need structured CRUD screens, reports, and evidence of correct Laravel MVC implementation.")
    heading(doc, "2.4 General Constraints", 2)
    bullet(doc, "The application is built using Laravel MVC topics from the syllabus only.")
    bullet(doc, "The database uses SQLite for simple local setup and evaluation.")
    bullet(doc, "Weather and pest data are handled as seeded/manual advisory data, not live external API data.")
    heading(doc, "2.5 Assumptions and Dependencies", 2)
    para(doc, "It is assumed that PHP, Composer, and Laravel dependencies are available in the local environment. The seeded account and sample data are used for demonstration. The application can run locally through php artisan serve.")

    heading(doc, "3. Specific Requirements", 1)
    heading(doc, "3.1 External Interface Requirements", 2)
    heading(doc, "3.1.1 User Interfaces", 3)
    para(doc, "The interface uses a master Blade layout with a sidebar navigation menu. Screens are available for dashboard, crops, recommendations, calendar, farmers, weather, pest reports, advisories, alerts, profile, reports, support, login, and registration.")
    heading(doc, "3.1.2 Hardware Interfaces", 3)
    para(doc, "No special hardware interface is required. The project runs on a standard laptop or desktop capable of running PHP and a browser.")
    heading(doc, "3.1.3 Software Interfaces", 3)
    para(doc, "The system uses Laravel, PHP, SQLite, Blade templates, Eloquent ORM, and REST-style API routes.")
    heading(doc, "3.1.4 Communications Interfaces", 3)
    para(doc, "The application communicates through HTTP routes and JSON API endpoints. Email workflows are represented using Laravel mail classes and log mail configuration.")

    heading(doc, "3.2 Functional Requirements", 2)
    requirements = [
        ["FR-01 Authentication", "User can register, login, logout, and request password reset using Laravel authentication flow."],
        ["FR-02 Crop Management", "User can create, view all, view details, edit, delete, analyze, and recommend crops."],
        ["FR-03 Weather Module", "User can add and manage weather advisories and logs with warning levels."],
        ["FR-04 Pest Module", "User can manage pest alerts and submit pest reports with symptoms and optional image upload."],
        ["FR-05 Advisory and Alerts", "User can publish advisories, create alerts, mark alerts as read, and view reports."],
        ["FR-06 API", "System provides JSON endpoints for crops, district weather, and crop recommendation request data."],
    ]
    table(doc, ["Requirement", "Description"], requirements, [2.1, 4.4])

    heading(doc, "3.5 Non-Functional Requirements", 2)
    table(doc, ["Area", "Requirement"], [
        ["Performance", "CRUD and dashboard pages should load quickly using local SQLite and paginated listings."],
        ["Reliability", "Migrations and seeders create repeatable database setup for evaluation."],
        ["Availability", "Application is available locally through Laravel development server."],
        ["Security", "CSRF fields, validation, password hashing, and session handling are used."],
        ["Maintainability", "Controllers, services, requests, models, views, and routes are separated clearly."],
        ["Portability", "Project can be moved and run on another PHP/Laravel environment after composer install."],
    ], [1.5, 5.0])

    heading(doc, "3.7 Design Constraints", 2)
    para(doc, "The implementation follows the allowed MVC Laravel syllabus topics. The project avoids external live weather APIs and advanced packages beyond the Laravel ecosystem so it remains suitable for academic evaluation.")
    heading(doc, "3.9 Other Requirements", 2)
    para(doc, "The project includes a README, seeded demo data, named routes, database migrations, API routes, and test verification. These support code quality and presentation marks.")

    heading(doc, "4. Analysis Models", 1)
    heading(doc, "4.1 Data Flow Diagrams (DFD)", 2)
    para(doc, "Level 0 DFD: User interacts with KrishiMitra through the browser. The Laravel routes send requests to controllers. Controllers validate request data, call services when needed, and use Eloquent models to read/write database records. Blade views return HTML responses and API routes return JSON responses.")
    heading(doc, "4.2 MVC Architecture", 2)
    table(doc, ["Layer", "Project Components"], [
        ["Model", "User, Farmer, Crop, FarmerProfile, WeatherAdvisory, PestAlert, Advisory, Alert, PestReport, WeatherLog."],
        ["View", "Blade folders for dashboard, auth, crops, weather, pests, advisory, alerts, profile, reports, emails."],
        ["Controller", "AuthController, CropController, DashboardController, WeatherController, PestController, AdvisoryController, AlertController, ProfileController, ReportController."],
        ["Service", "CropRecommendationService, WeatherRiskService, AlertService, AnalyticsService."],
    ], [1.4, 5.1])
    heading(doc, "4.3 Database Entities", 2)
    para(doc, "Important entities include users, crops, farmer_profiles, weather_advisories, pest_alerts, advisory_requests, advisories, alerts, pest_reports, and weather_logs. These tables are created through migrations and populated using DatabaseSeeder.")
    heading(doc, "4.4 Rubric Alignment", 2)
    table(doc, ["Rubric Area", "Evidence in Project"], [
        ["Functionality (10)", "Authentication, crop CRUD, recommendations, weather, pests, advisories, alerts, reports, API, seed data."],
        ["User Interface (10)", "Sidebar layout, dashboard counters, CRUD forms, tables, validation errors, flash messages, responsive styling."],
        ["Code Quality and Presentation (10)", "MVC separation, request validation, services, models, migrations, seeders, README, tests, named routes."],
    ], [2.0, 4.5])

    heading(doc, "5. GitHub Link", 1)
    para(doc, "GitHub Repository Link: To be added after pushing the project repository.")
    heading(doc, "6. Deployed Link", 1)
    para(doc, "Local Run Link: http://127.0.0.1:8000. Deployment link can be added if the project is hosted on a server.")
    heading(doc, "7. Client Approval Proof", 1)
    para(doc, "Not applicable for this academic MVC Laravel assignment. Approval can be represented by faculty evaluation.")
    heading(doc, "8. Client Location Proof", 1)
    para(doc, "Not applicable for this academic assignment.")
    heading(doc, "9. Transaction ID Proof", 1)
    para(doc, "Not applicable for this academic assignment.")
    heading(doc, "10. Email Acknowledgement", 1)
    para(doc, "Laravel mail classes are included for advisory, weather alert, and pest report email templates. Mail is configured for log output in local development.")
    heading(doc, "11. GST No", 1)
    para(doc, "Not applicable for this academic assignment.")

    heading(doc, "A. Appendices", 1)
    heading(doc, "A.1 Setup Commands", 2)
    numbered(doc, "composer install")
    numbered(doc, "php artisan migrate:fresh --seed")
    numbered(doc, "php artisan serve")
    heading(doc, "A.2 Verification", 2)
    bullet(doc, "php artisan route:list shows 71 routes.")
    bullet(doc, "php artisan test passed with 2 tests.")
    bullet(doc, "Dashboard, crops, advisory, pest report, reports, and API pages were smoke tested.")

    for section in doc.sections:
        section.footer.paragraphs[0].text = "Crop Advisory and Farmer's Companion - SRS Report"
    doc.save(OUT)
    print(OUT)


if __name__ == "__main__":
    build()
