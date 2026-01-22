@echo off
cd /d C:\laragon\www\tenantBook
php artisan schedule:run >> NUL 2>&1
