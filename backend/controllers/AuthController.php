<?php

namespace Controllers;

use Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController
{
    public function register()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['nombre'], $data['email'], $data['password'])) {
            return $this->json(['error' => 'Datos incompletos'], 400);
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->json(['error' => 'Email inválido'], 400);
        }

        if (strlen($data['password']) < 6) {
            return $this->json(['error' => 'La contraseña debe tener al menos 6 caracteres'], 400);
        }

        if (User::findByEmail($data['email'])) {
            return $this->json(['error' => 'El email ya está registrado'], 409);
        }

        $userId = User::create($data['nombre'], $data['email'], $data['password']);

        if ($userId) {
            return $this->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'user' => [
                    'id' => $userId,
                    'nombre' => $data['nombre'],
                    'email' => $data['email']
                ]
            ]);
        }

        return $this->json(['error' => 'Error al registrar usuario'], 500);
    }

    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['email'], $data['password'])) {
            return $this->json(['error' => 'Email y contraseña requeridos'], 400);
        }

        $user = User::findByEmail($data['email']);

        if (!$user || !User::verifyPassword($data['password'], $user['password'])) {
            return $this->json(['error' => 'Credenciales incorrectas'], 401);
        }

        $payload = [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'nombre' => $user['nombre'],
            'exp' => time() + (int)$_ENV['JWT_EXPIRATION']
        ];

        $token = JWT::encode($payload, $_ENV['JWT_SECRET'], 'HS256');

        return $this->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email']
            ]
        ]);
    }

    public function verify()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (!$authHeader || !preg_match('/Bearer\s+(.*)/', $authHeader, $matches)) {
            return $this->json(['error' => 'Token no proporcionado'], 401);
        }

        try {
            $decoded = JWT::decode($matches[1], new Key($_ENV['JWT_SECRET'], 'HS256'));
            $user = User::find($decoded->user_id);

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
        } catch (\Exception $e) {
            return $this->json(['error' => 'Token inválido o expirado'], 401);
        }
    }

    private function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}