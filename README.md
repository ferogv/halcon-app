# 🏗️ Halcón — Construction Materials Order Management System

A full-stack web application for managing material delivery orders in a construction supply context. Built as the capstone deliverable for the **Web Application Design** course at Universidad Tecmilenio, implementing a complete order lifecycle with role-based access control, status tracking, and photo evidence management.

---

## Overview

Halcón allows internal staff to create and manage material orders from placement through delivery, while giving customers a public-facing invoice lookup with real-time status and delivery evidence. The system enforces role separation between administrative, sales, and route personnel through a custom RBAC implementation.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 7 / PHP 7.2+ |
| Frontend | Blade, Bootstrap 4 |
| Database | MySQL 5.7+ |
| Auth | Laravel built-in + session |
| Storage | Laravel Storage (local disk) |
| Build | Laravel Mix (Webpack + Sass) |

---

## Features

**Public**
- Invoice lookup by number — returns order status and delivery photo when applicable

**Authenticated (role-protected)**
- Full CRUD for orders and users
- Order lifecycle management: `Ordered → In process → In route → Delivered`
- Timestamped status history log per order
- Photo upload for load and delivery evidence (up to 5 MB, images only)
- Soft delete with archive/restore workflow
- Permanent deletion with cascading photo cleanup from disk
- Paginated order and user lists
- Dashboard with navigation by role

**Data layer**
- Eloquent relationships: `Order → Photos`, `Order → StatusHistory`, `User → Role`
- Composite indexes on lookup-heavy columns
- JSON column for fiscal data (`fiscal_data`)
- Deterministic seeders for reproducible test environments

---

## Database Schema

```
roles           — Admin, Sales, Purchasing, Warehouse, Route
users           — FK: roles
orders          — FK: users (created_by), soft deletes, JSON fiscal_data
order_status_history — FK: orders, users
photos          — FK: orders, users (uploaded_by), type: load | delivery
```

---

## Project Structure

```
halcon-app/
├── backend/
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── OrderController.php
│   │   │   ├── UserController.php
│   │   │   └── PublicController.php
│   │   └── Models: Order, User, Role, Photo, OrderStatusHistory
│   ├── database/
│   │   ├── migrations/          # 5 migrations with FK constraints and indexes
│   │   └── seeders/             # RoleSeeder, UserSeeder, OrderSeeder
│   ├── resources/views/
│   │   ├── orders/              # index, show, create, edit, trash
│   │   ├── users/               # index, create, edit
│   │   ├── public/              # search
│   │   └── layouts/app.blade.php
│   └── routes/web.php
└── db/
    ├── schema.sql
    └── seed.sql
```

---

## Local Setup

```bash
git clone https://github.com/ferogv/halcon-app.git
cd halcon-app/backend

composer install
npm install && npm run dev

cp .env.example .env
php artisan key:generate
# Configure DB credentials in .env

mysql -u root -p -e "CREATE DATABASE halcon_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`

---

## Test Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@halcon.local | Password123! |
| Sales | alice.sales@halcon.local | Password123! |
| Route | diana.route@halcon.local | Password123! |

> For local development only. Do not use in production.

---

## Key Implementation Notes

- **Soft deletes** use Laravel's `SoftDeletes` trait with a dedicated trash view and restore/force-delete endpoints
- **Photo cleanup** on force delete iterates `$order->photos` and removes files from the public disk before destroying the record
- **Status transitions** are wrapped in a DB transaction and write to `order_status_history` with the authenticated user's ID and a timestamp
- **Public search** is unauthenticated and scoped to invoice number only — no internal data is exposed

---

## Author

**Fernando Gorostieta Vargas**  
Universidad Tecmilenio — Web Application Design  
[linkedin.com/in/ferogv](https://linkedin.com/in/ferogv) · [github.com/ferogv](https://github.com/ferogv)

---

## License

MIT
