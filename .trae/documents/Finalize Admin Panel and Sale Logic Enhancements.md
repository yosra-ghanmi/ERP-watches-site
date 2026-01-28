## Goal
Configure a MySQL database in XAMPP and hook it up to your Laravel app so migrations and Filament work.

## Create Database (XAMPP)
- Open phpMyAdmin at http://localhost/phpmyadmin.
- Click Databases → Create a new database named `club_erp` (utf8mb4, collation utf8mb4_unicode_ci).
- Note your MySQL credentials (default: user `root`, empty password unless you set one).

## Configure Laravel .env
- Edit [.env](file:///c:/xampp/htdocs/club_erp/.env):
  - DB_CONNECTION=mysql
  - DB_HOST=127.0.0.1
  - DB_PORT=3306
  - DB_DATABASE=club_erp
  - DB_USERNAME=root
  - DB_PASSWORD= (leave empty or your password)
- Save the file.

## Apply Schema
- From the project directory, run migrations to create tables:
  - php artisan migrate
- If you changed .env, clear config cache first: php artisan config:clear.

## Verify
- In phpMyAdmin, confirm `products`, `sales`, and `sale_items` tables exist.
- Visit /admin, log in, and create a product and a sale to ensure records save.

## Next
If approved, I’ll verify the connection locally (read-only checks), then proceed to implement the remaining sale total/validation enhancements from the previous plan.