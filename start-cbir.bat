@echo off
title CBIR - Laravel dan Python Server

set "BASE_DIR=%~dp0"

echo ========================================
echo       MENJALANKAN SISTEM CBIR
echo ========================================
echo.

REM Menjalankan Python Flask
echo [1/2] Menjalankan Python Flask...
start "Python Flask CBIR" cmd /k "cd /d ""%BASE_DIR%python-cbir"" && call venv\Scripts\activate.bat && python app.py"

REM Menunggu Python Flask berjalan
timeout /t 3 /nobreak >nul

REM Menjalankan Laravel
echo [2/2] Menjalankan Laravel...
start "Laravel Server" cmd /k "cd /d ""%BASE_DIR%laravel-cbir"" && php artisan serve"

echo.
echo ========================================
echo       SEMUA SERVER DIJALANKAN
echo ========================================
echo.
echo Laravel : http://127.0.0.1:8000
echo Python  : http://127.0.0.1:5000
echo.
echo Silakan buka browser kamu.
pause
