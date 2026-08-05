<?php
require_once __DIR__ . '/backend/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/backend');
$dotenv->load();

try {
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $dbname = $_ENV['DB_NAME'] ?? 'album_db';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    echo "OK: Conexion a la base de datos exitosa\n";
    
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('usuarios', $tables)) {
        echo "OK: Tabla usuarios existe\n";
        
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM usuarios");
        $result = $stmt->fetch();
        echo "OK: Usuarios en tabla: " . $result['count'] . "\n";
        
        $stmt = $pdo->query("SELECT id, nombre, email FROM usuarios");
        $users = $stmt->fetchAll();
        foreach ($users as $user) {
            echo "  - ID: {$user['id']}, Nombre: {$user['nombre']}, Email: {$user['email']}\n";
        }
    } else {
        echo "ERROR: Tabla usuarios no existe. Ejecuta album.sql en phpMyAdmin.\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
