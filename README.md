# Halcón Web Application — Learning Outcome 2 Deliverable

## Project summary
Halcón is a Laravel backend that implements the logical part of an order-tracking system for a construction-material distributor.  
This deliverable completes Learning Outcome 2: models, relationships, migrations, controllers, seeders/factories and minimal views required for evaluation.

## Learning Outcome 2 mapping (academic criteria)
- **Models**: Role, User, Order, OrderStatusHistory, Photo — with Eloquent relationships (hasMany / belongsTo).  
- **Migrations**: tables with primary keys, foreign keys, indexes and soft deletes.  
- **Controllers**: PublicController, OrderController, UserController, HomeController — covering CRUD, status changes, photo uploads, soft-delete/restore.  
- **Seeders / Factories**: deterministic seeders populate roles, users and sample orders/photos for testing.  
- **Views**: minimal Blade views (public search; protected dashboard, users, orders including trash/archive).  
- **Additional**: storage link and seeded placeholder images for evidence.

## Repository layout (relevant)
- `backend/` — Laravel application used for this deliverable  
  - `app/` — models and controllers  
  - `database/migrations/` — migrations for LO2  
  - `database/seeders/` — seeders to populate test data  
  - `resources/views/` — minimal views (public search, dashboard, users, orders)  
  - `storage/app/public/orders/` — seeded evidence images  
  - `public/storage/orders/` — storage link for browser access

## Local environment assumptions
- OS: Windows (PowerShell commands provided).  
- PHP: 7.2+ (Laravel 7 recommended).  
- Composer installed.  
- MySQL 5.7+ (if older, change `json` columns to `text` in migrations).  
- Project path used in this submission:
  `C:\Users\ferog\OneDrive - Universidad Tecmilenio\8 Semestre\Diseño de Aplicaciones Web\halcon-app\backend`

> Note: pause OneDrive sync during composer, migrations and file uploads to avoid file locks.

## Quick start (exact commands to run from the backend folder)

1. Change directory

    cd "C:\Users\ferog\OneDrive - Universidad Tecmilenio\8 Semestre\Diseño de Aplicaciones Web\halcon-app\backend"

2. Install dependencies (if needed)

    composer install
    npm install
    npm run dev

3. Environment file and app key

    cp .env.example .env
    php artisan key:generate
    # Edit .env to set DB_DATABASE, DB_USERNAME and DB_PASSWORD

4. Create database (example)

    mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS halcon_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    php artisan config:clear

5. Ensure folders and storage link

    New-Item -ItemType Directory -Path bootstrap\cache -Force
    New-Item -ItemType Directory -Path storage\app\public\orders -Force
    php artisan storage:link

6. Migrate and seed

    composer dump-autoload
    php artisan migrate:fresh --seed

7. (Optional) Create small placeholder images

    fsutil file createnew storage\app\public\orders\INV-1004-delivery.jpg 1024
    fsutil file createnew storage\app\public\orders\INV-1003-load.jpg 1024

8. Serve the app

    php artisan serve
    # Open http://127.0.0.1:8000

## Seeded test credentials (for evaluation)
- **Admin**: `admin@halcon.local` / `Password123!`  
- **Sales**: `alice.sales@halcon.local` / `Password123!`  
- **Route**: `diana.route@halcon.local` / `Password123!`

> Do not push production secrets. These credentials are for local testing only.

## Acceptance checklist (what the grader should verify)

### Public (no login)
- [ ] Visit root (`/`) and search by invoice number (e.g., `INV-1004`, `INV-1003`, `INV-1001`).  
- [ ] If an order is *Delivered*, a delivery photo is shown on the public result.  
- [ ] If an order is *In process*, the process name and date are shown.

### Protected (login required)
- [ ] Login with seeded Admin credential and land on Dashboard.  
- [ ] Users: list all users (active/inactive), create user with role assignment, edit user, toggle active status.  
- [ ] Orders: list (newest first), create order, update order, change status through lifecycle (Ordered → In process → In route → Delivered).  
- [ ] Photo evidence: when status is *In route* or *Delivered*, upload photo evidence; files saved to `storage/app/public/orders` and accessible via `/storage/orders/`.  
- [ ] Soft-delete an order and confirm it appears in Trash; restore archived orders.

### Database and files
- [ ] Confirm roles, users and sample orders exist (using tinker or DB client).  
- [ ] Confirm storage link exists and photos are accessible under `/storage/orders`.

## Implementation notes (grading rationale)
- Models implement required relationships (e.g., `Order->photos()`, `Order->statusHistory()`, `User->role()`).  
- Migrations include FK constraints, indexes and soft-deletes to meet the rubric.  
- Controllers implement CRUD, status flow and photo upload/archive/restore flows.  
- Views are minimal and functional — focus on behavior and business logic for assessment.  
- Seeders provide deterministic data so graders can reproduce scenarios.

## Troubleshooting (common issues and quick fixes)
- 404 after login: ensure `/home` route exists or set `LoginController::$redirectTo = '/dashboard'`. `HomeController` in the project returns the dashboard.  
- Seeder classes not found: run `composer dump-autoload` and verify `composer.json` PSR-4 mapping for `Database\Seeders`.  
- MySQL < 5.7: change `fiscal_data` column from `json()` to `text()` in migrations and adjust model casts.  
- OneDrive locks: pause sync or move project to a non‑synced folder during composer/migrations/uploads.

## Git notes
Generated and local files are excluded from version control (`.gitignore`): `node_modules/`, `vendor/`, `public/storage`, `storage/framework/views`, `storage/framework/sessions`, `storage/logs`, debug scripts and local seed output files.
