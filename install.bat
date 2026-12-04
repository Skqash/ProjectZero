@echo off
echo ============================================
echo  Brix POS - Laravel Project Setup
echo ============================================
echo.

cd /d "%~dp0"

echo [1/6] Creating Laravel project...
composer create-project laravel/laravel app --prefer-dist
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: composer create-project failed. Make sure PHP and Composer are installed.
    pause
    exit /b 1
)

echo.
echo [2/6] Installing packages...
cd app
composer require spatie/laravel-activitylog maatwebsite/excel barryvdh/laravel-dompdf

echo.
echo [3/6] Copying migration files...
xcopy /Y "..\migrations\*.php" "database\migrations\"
xcopy /Y "..\seeders\DatabaseSeeder.php" "database\seeders\"

echo.
echo [4/6] Configuring environment...
copy .env.example .env
php artisan key:generate

echo.
echo [5/6] Running migrations and seeders...
php artisan migrate --seed

echo.
echo [6/6] Done!
echo.
echo ============================================
echo  Default Login Credentials:
echo  Admin:   admin / password
echo  Manager: manager / password
echo  Cashier: cashier / password
echo.
echo  CHANGE PASSWORDS AFTER FIRST LOGIN!
echo ============================================
echo.
echo Starting development server...
echo Open: http://localhost:8000
echo.
php artisan serve
