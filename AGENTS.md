# Raja Ampat Dive Booking — Agent Guide

## Stack
Laravel 13 + Livewire 4 + TailwindCSS 4 + Vite + SQLite (dev default) / MySQL (current .env). PHP ^8.3, Node for Vite.

## Setup
```bash
composer setup
```
This runs: `composer install`, copies `.env`, generates key, migrates, `npm install --ignore-scripts`, `npm run build`.

## Development
```bash
composer dev
```
Runs concurrently: `php artisan serve`, `queue:listen`, `pail` (log watcher), `npm run dev` (Vite HMR).

Shortcut to just serve:
```bash
php artisan serve --host=127.0.0.1 --port=8001
```

## Testing
```bash
composer test
```
Clears config first, then runs PHPUnit. Tests use in-memory SQLite. Feature tests at `tests/Feature/`, unit at `tests/Unit/`.

## Architecture
- Routes are full-page Livewire components (no controllers for admin pages)
- `routes/web.php` — all routes, middleware: auth, `active` (is_active check), `admin` (super_admin role)
- Middleware aliases registered in `bootstrap/app.php`: `admin`, `active`
- User roles: `super_admin`, `boat`, `landbase` (stored in `users.role` column)
- User `is_active` boolean gates all authenticated access

## Domain Model
```
Area → Cluster (max_ships=5) → DiveSpot → DiveSpotSession (hourly, max_divers=10)
Booking → BookingCluster → BookingDiveSession
```
- Clusters enforce 72h overlap window between bookings
- Booking wizard (Livewire) at `/areas/{area:slug}/book` — 2 steps: step 1 = cluster + docs, step 2 = pick dive spot sessions

## Key Services
- `ClusterAvailabilityService` — checks ship capacity & 72h cooldown
- `DiveSpotAvailabilityService` — checks per-session diver capacity
- `BookingService` — orchestrates booking creation, sends `BookingConfirmationMail` (PDF via dompdf)

## Exports
- `Mail\BookingConfirmationMail` — PDF receipt (barryvdh/laravel-dompdf)
- `Exports\BookingExport` + `ReportsExport` — Excel exports (maatwebsite/laravel-excel)

## Config Notes
- Timezone: `Asia/Jayapura` (WIT) — all date handling uses this
- Locale: `id` (Indonesian UI)
- Queue: `QUEUE_CONNECTION=database` — run `php artisan queue:listen` for mail
- Session: `file` driver in current `.env`, cache: `file`
- Database: SQLite by default (`database/database.sqlite`), but current `.env` uses MySQL (`r4divebooking`)

## Demo Credentials (from seeder)
| Role | Email | Password |
|------|-------|----------|
| Super Admin | `admin@rajaampat.local` | `password` |
| Kapal (LOB) | `kapal@demo.local` | `password` |

## Code Style
- Spaces, 4-space indent (`.editorconfig`)
- PHP type hints, no docblock annotations
- No Laravel Pint config — uses defaults
