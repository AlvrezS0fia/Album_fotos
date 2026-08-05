@echo off
chcp 65001 >nul
echo ========================================
echo   Iniciando Aplicacion Completa
echo ========================================
echo.

echo [1/2] Iniciando Backend PHP...
cd backend
start "Backend PHP" cmd /c "php -S 0.0.0.0:8000"
cd ..
timeout /t 2 /nobreak >nul

echo [2/2] Iniciando Frontend Vue...
cd frontend
npm run dev
pause
