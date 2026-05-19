# KrishiMitra: Crop Advisory and Farmer's Companion

Laravel MVC project for precision crop guidance and sustainable agriculture support.

## Core Features

- User authentication: register, login, logout, password reset.
- Crop management: create, view, details, edit, delete, recommendations, analytics, calendar.
- Farmer profiles with soil, irrigation, land and report upload data.
- Weather advisories and weather logs.
- Pest alerts and pest report submission with image upload support.
- Advisory publishing for crop, weather, pest, irrigation and market guidance.
- Alerts/notifications with read status.
- Reports dashboard for crop and weather summaries.
- REST API endpoints for crops, weather and recommendations.
- Mail classes and email templates for advisory, weather and pest report messages.

## MVC and Syllabus Coverage

- Routing: basic routes, named routes, resource routes, route parameters and constraints.
- Controllers: standard controllers, resource controllers and grouped feature controllers.
- Blade: master layout, sidebar, template inheritance and reusable partials.
- Requests and validation: CSRF, method fields, form requests, old input and error messages.
- Sessions: flash messages, authentication session handling and alert state.
- Database: models, migrations, seeders, Eloquent relationships and CRUD.
- Responses: Blade responses, redirects, JSON API responses and headers.
- Uploads and email: crop images, soil reports, pest photos and mail classes.

## Demo Login

Seeded user:

- Email: `officer@krishimitra.test`
- Password: `password`

## Run Project

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## API

- `GET /api/v1/crops`
- `GET /api/v1/weather/Solapur`
- `POST /api/v1/recommend`

Example recommendation body:

```json
{
  "soil_type": "Black",
  "season": "Kharif",
  "rainfall_mm": 700,
  "temperature_c": 30
}
```

## Main Files

- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/CropController.php`
- `app/Http/Controllers/WeatherController.php`
- `app/Http/Controllers/PestController.php`
- `app/Http/Controllers/AdvisoryController.php`
- `app/Http/Controllers/AlertController.php`
- `app/Http/Controllers/ProfileController.php`
- `app/Http/Controllers/ReportController.php`
- `app/Models/Farmer.php`
- `app/Models/Crop.php`
- `app/Models/Advisory.php`
- `app/Models/Alert.php`
- `app/Models/PestReport.php`
- `app/Models/WeatherLog.php`
- `resources/views/layouts/app.blade.php`
- `routes/web.php`
- `routes/api.php`
