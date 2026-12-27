# Backup and Restore Guide

## MySQL Database Backup (Hostinger / XAMPP)
```bash
mysqldump -u <db_user> -p --single-transaction --routines --triggers toolnest_india > backup_$(date +%F).sql
```
Retain encrypted backups of `.env` (`APP_KEY`) alongside MySQL dumps—encrypted `payment_gateways.encrypted_credentials` cannot be decrypted without the matching `APP_KEY`.

## Restore Procedure
```bash
mysql -u <db_user> -p toolnest_india < backup_YYYY-MM-DD.sql
php artisan cache:clear
php artisan config:cache
```
Temporary uploaded files in `storage/app/temporary` are ephemeral by design and do not require backup.
