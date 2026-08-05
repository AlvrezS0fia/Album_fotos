@echo off
chcp 65001 >nul
echo ========================================
echo   Diagnostico del Backend
echo ========================================
echo.

echo [1] Verificando PHP...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP no esta instalado o no esta en el PATH.
    echo Descargalo desde https://windows.php.net/
    pause
    exit /b 1
)
echo OK: PHP instalado
echo.

echo [2] Verificando puerto 8000...
netstat -ano | findstr :8000 >nul 2>&1
if %errorlevel% equ 0 (
    echo ADVERTENCIA: El puerto 8000 esta en uso.
    echo Puedes cambiar el puerto en el archivo .env o usar otro puerto.
) else (
    echo OK: Puerto 8000 disponible
)
echo.

echo [3] Verificando base de datos...
echo Intentando conectar a la base de datos...
cd backend
php -r "require_once 'vendor/autoload.php'; \$dotenv = Dotenv\Dotenv::createImmutable(__DIR__); \$dotenv->load(); try { \$pdo = new PDO('mysql:host=' . (\$_ENV['DB_HOST'] ?? 'localhost') . ';dbname=' . (\$_ENV['DB_NAME'] ?? 'album_db'), \$_ENV['DB_USER'] ?? 'root', \$_ENV['DB_PASS'] ?? ''); echo 'OK: Conexion a la base de datos exitosa\n'; \$stmt = \$pdo->query('SHOW TABLES'); \$tables = \$stmt->fetchAll(PDO::FETCH_COLUMN); if (in_array('usuarios', \$tables)) { echo 'OK: Tabla usuarios existe\n'; } else { echo 'ERROR: Tabla usuarios no existe. Ejecuta album.sql en phpMyAdmin.\n'; } } catch (Exception \$e) { echo 'ERROR: ' . \$e->getMessage() . '\n'; }"
cd ..
echo.

echo ========================================
echo   Diagnostico completado
echo ========================================
echo.
echo Para iniciar el backend: start-backend.bat
echo Para iniciar el frontend: start-frontend.bat
echo.
pause
