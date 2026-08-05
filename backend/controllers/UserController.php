<?php

namespace Controllers;

use Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class UserController
{
    private $usuarioId;

    public function __construct()
    {
        $this->usuarioId = $this->getUsuarioId();
    }

    private function getUsuarioId()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (!$authHeader || !preg_match('/Bearer\s+(.*)/', $authHeader, $matches)) {
            return null;
        }

        try {
            $decoded = JWT::decode($matches[1], new Key($_ENV['JWT_SECRET'], 'HS256'));
            return $decoded->user_id;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function getProfile()
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $user = User::find($this->usuarioId);
        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        return $this->json([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email']
            ]
        ]);
    }

    public function updateProfile()
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            return $this->json(['error' => 'Datos incompletos'], 400);
        }

        $user = User::find($this->usuarioId);
        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        $nombre = $data['nombre'] ?? $user['nombre'];
        $email = $data['email'] ?? $user['email'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['error' => 'Email inválido'], 400);
        }

        if ($email !== $user['email']) {
            $existingUser = User::findByEmail($email);
            if ($existingUser && $existingUser['id'] !== $user['id']) {
                return $this->json(['error' => 'El email ya está registrado'], 409);
            }
        }

        \Config\Database::query(
            "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?",
            [$nombre, $email, $this->usuarioId]
        );

        return $this->json([
            'success' => true,
            'message' => 'Perfil actualizado',
            'user' => [
                'id' => $user['id'],
                'nombre' => $nombre,
                'email' => $email
            ]
        ]);
    }

    public function changePassword()
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['current_password'], $data['new_password'])) {
            return $this->json(['error' => 'Contraseña actual y nueva requeridas'], 400);
        }

        $user = User::find($this->usuarioId);
        if (!$user) {
            return $this->json(['error' => 'Usuario no encontrado'], 404);
        }

        if (!User::verifyPassword($data['current_password'], $user['password'])) {
            return $this->json(['error' => 'Contraseña actual incorrecta'], 401);
        }

        if (strlen($data['new_password']) < 6) {
            return $this->json(['error' => 'La nueva contraseña debe tener al menos 6 caracteres'], 400);
        }

        $newHash = password_hash($data['new_password'], PASSWORD_BCRYPT);
        \Config\Database::query(
            "UPDATE usuarios SET password = ? WHERE id = ?",
            [$newHash, $this->usuarioId]
        );

        return $this->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente'
        ]);
    }
}