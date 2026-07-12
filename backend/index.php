<?php

// Mostrar errores en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Cargar variables de entorno - CON MANEJO DE ERRORES
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
} catch (Exception $e) {
    // Si no encuentra .env, usar valores por defecto
    $_ENV['DB_HOST'] = 'localhost';
    $_ENV['DB_NAME'] = 'album_fotos_db';
    $_ENV['DB_USER'] = 'root';
    $_ENV['DB_PASS'] = '';
    $_ENV['JWT_SECRET'] = 'tu_jwt_secret_muy_seguro_123456789';
    $_ENV['JWT_EXPIRATION'] = '86400';
}

// CORS
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');

// Manejar OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Ruta de prueba para verificar que el backend funciona
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Si la ruta es / o /api, mostrar mensaje de bienvenida
if ($path === '/' || $path === '/api') {
    echo json_encode([
        'success' => true,
        'message' => 'API del Álbum de Fotos funcionando correctamente',
        'endpoints' => [
            'POST /api/auth/register' => 'Registrar usuario',
            'POST /api/auth/login' => 'Iniciar sesión',
            'GET /api/auth/verify' => 'Verificar token',
            'GET /api/albumes' => 'Obtener álbumes',
            'POST /api/albumes' => 'Crear álbum',
            'PUT /api/albumes/{id}' => 'Editar álbum',
            'DELETE /api/albumes/{id}' => 'Eliminar álbum',
            'POST /api/albumes/{id}/fotos' => 'Subir foto',
            'DELETE /api/fotos/{id}' => 'Eliminar foto',
            'PUT /api/fotos/{id}/favorita' => 'Marcar favorita'
        ]
    ]);
    exit;
}

// Si no coincide ninguna ruta, pasar a routes/api.php
require_once __DIR__ . '/routes/api.php';