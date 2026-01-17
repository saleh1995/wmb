# Food Delivery Backend (Laravel 12)

Backend REST API for a Flutter food delivery app. This project provides authentication, restaurant and menu browsing, checkout, order tracking, reviews, and a dev simulator for tracking changes.

## Stack

- PHP 8.2+, Laravel 12
- MySQL (or compatible)
- Sanctum for token-based auth

## Setup

1) Install dependencies

```bash
composer install
```

2) Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

3) Set database credentials in `.env`

4) Migrate and seed

```bash
php artisan migrate:fresh --seed
```

5) Run the server

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Authentication

- Uses Laravel Sanctum personal access tokens.
- Login accepts `username` or `email` plus `password`.
- All protected endpoints require:
  - `Authorization: Bearer <token>`
  - `Accept: application/json`

## API Endpoints

Auth:
- `POST /api/login`
- `GET /api/me`
- `POST /api/logout`

Restaurants / Menus:
- `GET /api/restaurants`
- `GET /api/restaurants/{restaurant}/menus`

Orders:
- `GET /api/orders` (list current user orders)
- `POST /api/orders`
- `GET /api/orders/{order}`
- `GET /api/orders/{order}/tracking`

Reviews:
- `POST /api/reviews`

Dev Simulator:
- `POST /api/dev/orders/{order}/advance`
  - Enabled in `APP_ENV=local` or when header `X-DEV-KEY` matches `.env` `DEV_KEY`.

Full request/response examples live in `docs/api.md`.

## Response Format

Success responses are wrapped:

```json
{"data": ...}
```

Errors:

```json
{
  "message": "...",
  "errors": { "field": ["..."] },
  "code": "SOME_CODE"
}
```

## Core Data Model

Users:
- `username`, `email`, `phone`, `address`, `password` (hashed by Laravel)

Restaurants:
- `name`, `image_url`, `address`, `phone`, `rating`, `cuisine_type`

Menus:
- `restaurant_id`, `name`, `description`, `price`, `image_url`
- `customization_options` (JSON)
- `availability_status` (`available|unavailable`)
- `is_available` (bool)

Orders:
- `status` (`pending|confirmed|delivered|canceled`)
- `total_amount`, `address`

Order Items:
- `menu_id`, `quantity`, `unit_price`, `customization_selected` (JSON)

Payments:
- `payment_method` (`card|paypal|cash`)
- `payment_status` (`pending|paid|failed`)
- `transaction_id`, `amount`, `paid_at`

Deliveries:
- `delivery_status` (`assigned|on_the_way|delivered`)
- `eta_minutes`, `estimated_time`, `actual_time`
- `driver_lat`, `driver_lng`

Drivers:
- `name`, `phone`, `vehicle_type`
- `availability_status` (`available|unavailable`)
- `is_available` (bool)

Reviews:
- One review per order
- Order must be delivered

## Seeds

`database/seeders/DatabaseSeeder.php` seeds:
- Test user: `testuser` / `test@test.com` / password `password`
- Saudi-focused halal restaurants and menus with images and customization options
- 3 drivers with initial locations

## Notes

- API routes live in `routes/api.php`.
- Resources format responses in `app/Http/Resources`.
- Validation uses Form Requests in `app/Http/Requests`.
- Global API error formatting is in `bootstrap/app.php`.

## Quick Test

```bash
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000
```

Login:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","password":"password"}'
```
