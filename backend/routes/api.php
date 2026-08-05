<?php

$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$path = preg_replace('/^\/api/', '', $request);
$path = strtok($path, '?');
$path = rtrim($path, '/');

// ===== RUTAS PÚBLICAS =====
if ($path === '/auth/register' && $method === 'POST') {
    require_once __DIR__ . '/../controllers/AuthController.php';
    $controller = new Controllers\AuthController();
    $controller->register();
    exit;
}

if ($path === '/auth/login' && $method === 'POST') {
    require_once __DIR__ . '/../controllers/AuthController.php';
    $controller = new Controllers\AuthController();
    $controller->login();
    exit;
}

if ($path === '/auth/verify' && $method === 'GET') {
    require_once __DIR__ . '/../controllers/AuthController.php';
    $controller = new Controllers\AuthController();
    $controller->verify();
    exit;
}

if ($path === '/auth/logout' && $method === 'POST') {
    echo json_encode(['success' => true, 'message' => 'Sesión cerrada']);
    exit;
}

// ===== RUTAS DE PERFIL =====
if ($path === '/user/profile' && $method === 'GET') {
    require_once __DIR__ . '/../controllers/UserController.php';
    $controller = new Controllers\UserController();
    $controller->getProfile();
    exit;
}

if ($path === '/user/profile' && $method === 'PUT') {
    require_once __DIR__ . '/../controllers/UserController.php';
    $controller = new Controllers\UserController();
    $controller->updateProfile();
    exit;
}

if ($path === '/user/password' && $method === 'PUT') {
    require_once __DIR__ . '/../controllers/UserController.php';
    $controller = new Controllers\UserController();
    $controller->changePassword();
    exit;
}

// ===== RUTAS DE ÁLBUMES =====
if ($path === '/albumes' && $method === 'GET') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->getAlbumes();
    exit;
}

if ($path === '/albumes' && $method === 'POST') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->crearAlbum();
    exit;
}

if (preg_match('/^\/albumes\/(\d+)$/', $path, $matches) && $method === 'PUT') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->editarAlbum($matches[1]);
    exit;
}

if (preg_match('/^\/albumes\/(\d+)$/', $path, $matches) && $method === 'DELETE') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->eliminarAlbum($matches[1]);
    exit;
}

if (preg_match('/^\/albumes\/(\d+)\/fotos$/', $path, $matches) && $method === 'POST') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->subirFoto($matches[1]);
    exit;
}

if (preg_match('/^\/fotos\/(\d+)$/', $path, $matches) && $method === 'DELETE') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->eliminarFoto($matches[1]);
    exit;
}

if (preg_match('/^\/fotos\/(\d+)\/favorita$/', $path, $matches) && $method === 'PUT') {
    require_once __DIR__ . '/../controllers/AlbumController.php';
    $controller = new Controllers\AlbumController();
    $controller->toggleFavorita($matches[1]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Ruta no encontrada', 'path' => $path]);