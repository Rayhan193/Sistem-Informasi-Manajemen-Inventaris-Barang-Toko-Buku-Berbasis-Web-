@echo off
cd /d "%~dp0"
echo ============================================================
echo   SIM-INVENTARIS TOKO BUKU PUSTAKA BORNEO
echo   Membuka server di http://127.0.0.1:8000
echo ============================================================
"C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" artisan serve --host=127.0.0.1 --port=8000
pause
