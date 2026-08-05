@echo off
chcp 65001 >nul
echo ========================================
echo   Iniciando Frontend Vue (puerto 5173)
echo ========================================
echo.
echo Asegurate de tener Node.js instalado.
echo.
cd frontend
npm run dev
pause
