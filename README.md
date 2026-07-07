# Kaydka — Inventory & Product Management (Student Project)

Kaydka ("keep it" in Somali) is a small Laravel inventory management app: a
dashboard, a full CRUD for items, category grouping, a low-stock report, and a
settings page. It reuses the same idea as a typical product-manager demo
(dashboard + CRUD + categories + reports) but with its own design system —
a dark navy/emerald theme built with plain CSS instead of Tailwind, so there
is no frontend build step required.

## Requirements

- PHP 8.3+
- Composer
- SQLite (bundled with PHP) — no separate database server needed

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Then open http://127.0.0.1:8000

## Features

- **Dashboard** — total items, active items, low-stock count, total inventory
  value, recent items, and top categories.
- **Inventory (`/items`)** — searchable, filterable, paginated list with
  create / edit / show / delete, image upload, and per-item reorder level.
- **Categories (`/categories`)** — items, stock, and value grouped by category.
- **Reports (`/reports`)** — value by category and a restock list.
- **Settings (`/settings`)** — placeholder settings page to extend.

## Project structure

Standard Laravel layout: `app/Models/Item.php`, `app/Http/Controllers`,
`database/migrations`, `database/seeders/ItemSeeder.php`, and Blade views
under `resources/views`. Styling lives in `public/css/app.css`.

## Notes for the demo / viva

- The `items` table uses an auto-generated `sku` and a per-item
  `reorder_level` so "low stock" is a real column comparison
  (`quantity <= reorder_level`) instead of a hard-coded number.
- No JS build tooling is required — the whole UI is server-rendered Blade
  with a single hand-written stylesheet, which keeps the project easy to run
  and easy to explain line-by-line.
