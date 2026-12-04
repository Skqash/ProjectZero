# Brix POS — Setup Guide

## Requirements

- PHP 8.2+
- Composer 2.x
- Node.js 18+ (for frontend assets)
- Git

## Step 1 — Install PHP & Composer (Windows)

1. Download PHP 8.2: https://windows.php.net/download/ (VS16 x64 Non Thread Safe)
2. Extract to `C:\php`
3. Add `C:\php` to your PATH environment variable
4. Copy `php.ini-development` → `php.ini`
5. Enable these extensions in php.ini (remove the leading `;`):
   - `extension=pdo_sqlite`
   - `extension=pdo_mysql`
   - `extension=mbstring`
   - `extension=openssl`
   - `extension=fileinfo`
   - `extension=zip`
   - `extension=gd`
6. Download Composer: https://getcomposer.org/Composer-Setup.exe and install

## Step 2 — Create Laravel Project

```bash
cd C:\Users\Administrator\.kiro\crew\workspace\brix-pos
composer create-project laravel/laravel app
cd app
```

## Step 3 — Install Required Packages

```bash
# Authentication
composer require laravel/sanctum

# Activity logging
composer require spatie/laravel-activitylog

# Excel export
composer require maatwebsite/excel

# PDF generation
composer require barryvdh/laravel-dompdf

# Frontend
npm install
npm install alpinejs
```

## Step 4 — Configure Environment

Edit `app/.env`:
```
APP_NAME="Brix POS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# DB_DATABASE is auto-set to database/database.sqlite

# For MySQL (production):
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=brix_pos
# DB_USERNAME=root
# DB_PASSWORD=your_password

SESSION_DRIVER=file
CACHE_STORE=file
```

## Step 5 — Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

## Step 6 — Start Development Server

```bash
php artisan serve
# Open: http://localhost:8000
```

## Default Login

| Role | Username | Password |
|---|---|---|
| Admin | admin | password |
| Manager | manager | password |
| Cashier | cashier | password |

**Change all passwords immediately after first login.**

## Production (MySQL)

1. Create MySQL database: `brix_pos`
2. Update `.env` with MySQL credentials
3. Run: `php artisan migrate --seed`
4. Set `APP_ENV=production` and `APP_DEBUG=false`
5. Run: `php artisan config:cache && php artisan route:cache`
