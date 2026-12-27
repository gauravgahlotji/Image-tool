# Local Installation Guide (Windows + XAMPP)

## Prerequisites
- Windows 10/11 with **XAMPP** (PHP 8.3+, MySQL 8 / MariaDB 10.6+)
- **Composer** 2.7+
- PHP extensions enabled in `php.ini`: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `curl` (optional: `imagick` for PDF-to-Image).

## Step-by-Step Setup
1. Clone the repository into `C:\xampp\htdocs\toolnest`.
2. Copy `.env.example` to `.env` and configure MySQL:
   ```ini
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=toolnest_india
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Create the MySQL database `toolnest_india` in phpMyAdmin.
4. Install PHP dependencies and generate application key:
   ```bash
   composer install
   php artisan key:generate
   ```
5. Run MySQL migrations and seed roles, exam categories, 25 tools, and payment gateways:
   ```bash
   php artisan migrate --seed
   ```
6. Ensure private storage directories exist outside `public/`:
   - `storage/app/private`
   - `storage/app/temporary`
   - `storage/app/processed`
   - `storage/app/exam-notifications`
7. Start the local PHP server:
   ```bash
   php artisan serve
   ```
8. Run automated PHPUnit verification:
   ```bash
   php artisan test
   ```
