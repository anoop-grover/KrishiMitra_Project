const pptxgen = require("C:/Users/iamgr/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/pptxgenjs");
const path = require("path");

const pptx = new pptxgen();
pptx.layout = "LAYOUT_WIDE";
pptx.author = "Project Team";
pptx.subject = "Crop Advisory and Farmer's Companion";
pptx.title = "Crop Advisory and Farmer's Companion";
pptx.company = "Academic MVC Laravel Project";
pptx.lang = "en-US";
pptx.theme = {
  headFontFace: "Aptos Display",
  bodyFontFace: "Aptos",
  lang: "en-US",
};

const OUT = path.join(__dirname, "..", "Crop_Advisory_Presentation.pptx");
const C = { leaf: "256D3B", field: "D99B2B", ink: "1B2A22", muted: "65736A", soft: "F6FAF5", sky: "E9F4FF", white: "FFFFFF", line: "D9E2DC", red: "A33A2F" };

function title(slide, kicker, claim) {
  slide.addText(kicker.toUpperCase(), { x: 0.55, y: 0.35, w: 2.6, h: 0.25, fontFace: "Aptos", fontSize: 9, bold: true, color: C.leaf, charSpace: 1.2 });
  slide.addShape(pptx.ShapeType.line, { x: 0.55, y: 0.68, w: 11.2, h: 0, line: { color: C.line, width: 1 } });
  slide.addText(claim, { x: 0.55, y: 0.82, w: 10.9, h: 0.6, fontFace: "Aptos Display", fontSize: 24, bold: true, color: C.ink, fit: "shrink" });
}

function footer(slide, n) {
  slide.addText(`KrishiMitra | MVC Laravel Project | ${n}`, { x: 0.55, y: 6.95, w: 11.2, h: 0.2, fontSize: 7.5, color: C.muted });
}

function card(slide, x, y, w, h, head, body, fill = C.white) {
  slide.addShape(pptx.ShapeType.roundRect, { x, y, w, h, rectRadius: 0.08, fill: { color: fill }, line: { color: C.line, width: 1 } });
  slide.addText(head, { x: x + 0.18, y: y + 0.16, w: w - 0.36, h: 0.25, fontSize: 12, bold: true, color: C.ink });
  slide.addText(body, { x: x + 0.18, y: y + 0.52, w: w - 0.36, h: h - 0.68, fontSize: 9.5, color: C.muted, breakLine: false, fit: "shrink" });
}

function slide1() {
  const s = pptx.addSlide();
  s.background = { color: C.soft };
  s.addText("Crop Advisory and Farmer's Companion", { x: 0.7, y: 1.1, w: 7.2, h: 0.8, fontSize: 31, bold: true, color: C.ink, fit: "shrink" });
  s.addText("Precision Guidance for Sustainable Agriculture", { x: 0.72, y: 2.0, w: 5.9, h: 0.35, fontSize: 15, color: C.leaf, bold: true });
  s.addText("MVC Laravel project covering authentication, crop CRUD, weather advisories, pest reports, alerts, analytics, reports and APIs.", { x: 0.72, y: 2.55, w: 5.9, h: 0.75, fontSize: 13, color: C.muted });
  s.addShape(pptx.ShapeType.arc, { x: 8.15, y: 0.95, w: 3.5, h: 3.5, adjustPoint: 0.35, fill: { color: C.leaf, transparency: 5 }, line: { color: C.leaf } });
  s.addShape(pptx.ShapeType.rect, { x: 8.0, y: 4.55, w: 3.8, h: 0.22, fill: { color: C.field }, line: { transparency: 100 } });
  s.addShape(pptx.ShapeType.rect, { x: 8.0, y: 4.9, w: 3.8, h: 0.22, fill: { color: C.leaf }, line: { transparency: 100 } });
  s.addText("Prepared for Continuous Assessment 3", { x: 0.72, y: 5.7, w: 4.8, h: 0.3, fontSize: 11, color: C.ink, bold: true });
  footer(s, 1);
}

function slide2() {
  const s = pptx.addSlide(); title(s, "Problem", "Farm decisions need timely crop, weather, and pest guidance."); footer(s, 2);
  card(s, 0.75, 1.8, 3.35, 2.1, "Farmer pain point", "Crop choice depends on soil, season, rainfall and temperature, but advice is often scattered.");
  card(s, 4.5, 1.8, 3.35, 2.1, "Risk exposure", "Rainfall warnings, heat stress and pest attacks can reduce yield if precautions arrive late.");
  card(s, 8.25, 1.8, 3.35, 2.1, "Project response", "KrishiMitra centralizes crop recommendations, advisories, alerts and reports in one MVC system.");
}

function slide3() {
  const s = pptx.addSlide(); title(s, "Rubric Fit", "The project is built directly against the 30-mark assignment rubric."); footer(s, 3);
  card(s, 0.8, 1.7, 3.2, 2.7, "Functionality / 10", "Authentication, crop CRUD, recommendations, weather, pests, advisories, alerts, reports and API.");
  card(s, 4.35, 1.7, 3.2, 2.7, "User Interface / 10", "Sidebar master layout, dashboard counters, forms, tables, validation feedback and responsive pages.", C.sky);
  card(s, 7.9, 1.7, 3.2, 2.7, "Code Quality / 10", "MVC separation, service classes, form requests, models, migrations, seeders and documentation.");
}

function slide4() {
  const s = pptx.addSlide(); title(s, "Architecture", "Laravel MVC keeps request handling, business logic and UI clearly separated."); footer(s, 4);
  const boxes = [
    ["Browser / Blade UI", 0.8, 2.1], ["Routes", 3.0, 2.1], ["Controllers", 5.0, 2.1], ["Services", 7.25, 2.1], ["Models + SQLite", 9.45, 2.1],
  ];
  boxes.forEach(([text, x, y]) => card(s, x, y, 1.75, 1.0, text, "", x === 9.45 ? C.sky : C.white));
  for (let x of [2.57, 4.55, 6.85, 9.0]) s.addShape(pptx.ShapeType.rightArrow, { x, y: 2.42, w: 0.38, h: 0.28, fill: { color: C.field }, line: { transparency: 100 } });
  s.addText("Named routes and resource routes connect the modules. Controllers validate input, call services, then return Blade or JSON responses.", { x: 1.0, y: 4.15, w: 10.3, h: 0.6, fontSize: 13, color: C.muted });
}

function slide5() {
  const s = pptx.addSlide(); title(s, "Working Features", "The implemented system covers the major screens expected from a three-student project."); footer(s, 5);
  const items = [
    ["Auth", "Register, login, logout, password reset"],
    ["Crops", "CRUD, details, recommendations, analytics, calendar"],
    ["Weather", "Forecast advisories, warning levels, logs"],
    ["Pests", "Pest alerts and report submission"],
    ["Advisory", "Publish advisories and create alerts"],
    ["Reports", "Summary reports and seeded demo data"],
  ];
  items.forEach((it, i) => card(s, 0.75 + (i % 3) * 3.7, 1.65 + Math.floor(i / 3) * 2.0, 3.25, 1.35, it[0], it[1], i % 2 ? C.sky : C.white));
}

function slide6() {
  const s = pptx.addSlide(); title(s, "Database And API", "Migrations and seeders make the project repeatable and demo-ready."); footer(s, 6);
  card(s, 0.8, 1.7, 4.8, 3.5, "Main database entities", "users, crops, farmer_profiles, weather_advisories, pest_alerts, advisory_requests, advisories, alerts, pest_reports, weather_logs", C.sky);
  card(s, 6.2, 1.7, 4.8, 3.5, "REST endpoints", "GET /api/v1/crops\nGET /api/v1/weather/{district}\nPOST /api/v1/recommend\n\nResponses use JSON and project headers where relevant.");
}

function slide7() {
  const s = pptx.addSlide(); title(s, "Interface", "The UI is simple, readable and presentation-friendly."); footer(s, 7);
  card(s, 0.8, 1.55, 3.2, 3.3, "Master layout", "One sidebar connects all modules and makes navigation clear during evaluation.");
  card(s, 4.35, 1.55, 3.2, 3.3, "Dashboard", "Counters and latest warnings show the project state immediately after seeding.", C.sky);
  card(s, 7.9, 1.55, 3.2, 3.3, "Forms", "CSRF, method fields, validation errors and old input are visible in CRUD flows.");
}

function slide8() {
  const s = pptx.addSlide(); title(s, "Implementation Quality", "The codebase demonstrates syllabus topics without unnecessary complexity."); footer(s, 8);
  const rows = [
    ["Controllers", "AuthController, CropController, WeatherController, PestController, AdvisoryController"],
    ["Services", "CropRecommendationService, WeatherRiskService, AlertService, AnalyticsService"],
    ["Validation", "FormRequest classes and validation support files"],
    ["Database", "Migrations, seeders, Eloquent relationships and SQLite"],
  ];
  rows.forEach((r, i) => card(s, 1.0, 1.45 + i * 1.15, 10.2, 0.85, r[0], r[1], i % 2 ? C.sky : C.white));
}

function slide9() {
  const s = pptx.addSlide(); title(s, "Verification", "Setup and testing are complete, so the evaluator can run the project immediately."); footer(s, 9);
  card(s, 0.8, 1.7, 3.3, 2.5, "Database", "php artisan migrate:fresh --seed passed and creates all demo records.");
  card(s, 4.45, 1.7, 3.3, 2.5, "Routes", "php artisan route:list shows 71 web and API routes.", C.sky);
  card(s, 8.1, 1.7, 3.3, 2.5, "Tests", "php artisan test passed. Key pages were smoke tested with HTTP 200 responses.");
}

function slide10() {
  const s = pptx.addSlide(); title(s, "Conclusion", "KrishiMitra is ready for report submission and classroom presentation."); footer(s, 10);
  s.addText("The project demonstrates a complete Laravel MVC application with meaningful agriculture-domain functionality, structured UI, database-backed modules, API support and clean implementation evidence.", { x: 0.9, y: 1.8, w: 9.8, h: 1.0, fontSize: 18, bold: true, color: C.ink, fit: "shrink" });
  card(s, 1.0, 3.35, 3.0, 1.35, "Best scoring angle", "Show crop CRUD, recommendation result, dashboard and API.");
  card(s, 4.6, 3.35, 3.0, 1.35, "Demo login", "officer@krishimitra.test\npassword", C.sky);
  card(s, 8.2, 3.35, 3.0, 1.35, "Run link", "http://127.0.0.1:8000");
}

[slide1, slide2, slide3, slide4, slide5, slide6, slide7, slide8, slide9, slide10].forEach(fn => fn());
pptx.writeFile({ fileName: OUT });
console.log(OUT);
