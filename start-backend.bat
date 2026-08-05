@echo off
chcp 65001 >nul
echo ========================================
echo   Iniciando Backend PHP (puerto 8000)
echo ========================================
echo.
echo Asegurate de tener PHP instalado y en el PATH.
echo.
cd backend
php -S 0.0.0.0:8000
pause
