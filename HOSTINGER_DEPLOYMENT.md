# Hostinger Shared Hosting Deployment Guide

## 1. Directory Isolation (Outside `public_html`)
Never upload `.env`, `app/`, `database/`, or `storage/` inside `public_html/`.
Place the Laravel codebase in:
```text
/home/<user>/domains/<domain>/toolnest/
```
Point the domain document root in hPanel to `toolnest/public/`, **or** symlink `public_html` to `toolnest/public`.

### Safe Fallback Entry Point (Only if Document Root Cannot Be Changed)
If Hostinger requires serving directly from `public_html/`, move only the contents of `public/` into `public_html/` and update `public_html/index.php` paths to `require __DIR__ . '/../toolnest/vendor/autoload.php';` and `require_once __DIR__ . '/../toolnest/bootstrap/app.php';`. Keep `storage/` and `.env` strictly inside `toolnest/` outside `public_html/`.

## 2. Production `.env` Hardening
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Set `APP_URL=https://yourdomain.in`.
- Configure Hostinger MySQL credentials (`DB_HOST=127.0.0.1`).
- Keep `QUEUE_CONNECTION=database`, `SESSION_DRIVER=database`, `CACHE_STORE=database` (no Redis or Supervisor worker needed).

## 3. Cron Job for Cleanup & Scheduled Tasks
Add a single Hostinger Cron Job running every minute (or every 5 minutes):
```bash
* * * * * cd /home/<user>/domains/<domain>/toolnest && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```
This automatically executes:
- `toolnest:cleanup-temp-files` (every 15 minutes — deletes expired uploads/outputs from `storage/app/temporary` and `storage/app/processed`)
- `toolnest:check-preset-expiry` (daily at 02:30 IST)
- `toolnest:content-review-reminders` (daily at 08:00 IST)

## 4. SSL & PHP 8.3
- Enable Force HTTPS in Hostinger hPanel; `public/.htaccess` also enforces 301 HTTPS redirects.
- Select **PHP 8.3** in hPanel → PHP Configuration and enable `gd`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, and `imagick`.
