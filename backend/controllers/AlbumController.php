<?php

namespace Controllers;

use Models\Album;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AlbumController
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

    public function getAlbumes()
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $albumes = Album::getAll($this->usuarioId);
        
        foreach ($albumes as &$album) {
            $album['fotos'] = Album::getFotos($album['id'], $this->usuarioId);
        }

        return $this->json(['success' => true, 'albumes' => $albumes]);
    }

    public function crearAlbum()
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['nombre'])) {
            return $this->json(['error' => 'Nombre del álbum requerido'], 400);
        }

        $id = Album::create(
            $this->usuarioId,
            $data['nombre'],
            $data['color'] ?? '#ede4ff',
            $data['emoji'] ?? '📓'
        );

        return $this->json([
            'success' => true,
            'message' => 'Álbum creado',
            'album' => [
                'id' => $id,
                'nombre' => $data['nombre'],
                'color' => $data['color'] ?? '#ede4ff',
                'emoji' => $data['emoji'] ?? '📓',
                'fotos' => []
            ]
        ]);
    }

    public function editarAlbum($id)
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['nombre'])) {
            return $this->json(['error' => 'Nombre del álbum requerido'], 400);
        }

        $album = Album::find($id, $this->usuarioId);
        if (!$album) {
            return $this->json(['error' => 'Álbum no encontrado'], 404);
        }

        Album::update(
            $id,
            $this->usuarioId,
            $data['nombre'],
            $data['color'] ?? $album['color'],
            $data['emoji'] ?? $album['emoji']
        );

        return $this->json([
            'success' => true,
            'message' => 'Álbum actualizado'
        ]);
    }

    public function eliminarAlbum($id)
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $album = Album::find($id, $this->usuarioId);
        if (!$album) {
            return $this->json(['error' => 'Álbum no encontrado'], 404);
        }

        Album::delete($id, $this->usuarioId);

        return $this->json([
            'success' => true,
            'message' => 'Álbum eliminado'
        ]);
    }

    public function subirFoto($albumId)
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        $album = Album::find($albumId, $this->usuarioId);
        if (!$album) {
            return $this->json(['error' => 'Álbum no encontrado'], 404);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['url'], $data['nombre'])) {
            return $this->json(['error' => 'URL y nombre de foto requeridos'], 400);
        }

        if (!preg_match('/^data:image\/(jpeg|png|gif|webp);base64,/', $data['url'])) {
            return $this->json(['error' => 'Formato de imagen no válido'], 400);
        }

        $fotoId = Album::addFoto($albumId, $data['url'], $data['nombre']);

        return $this->json([
            'success' => true,
            'message' => 'Foto subida',
            'foto' => [
                'id' => $fotoId,
                'url' => $data['url'],
                'nombre' => $data['nombre'],
                'fecha' => date('Y-m-d H:i:s'),
                'favorita' => false
            ]
        ]);
    }

    public function eliminarFoto($fotoId)
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        Album::deleteFoto($fotoId, $this->usuarioId);

        return $this->json([
            'success' => true,
            'message' => 'Foto eliminada'
        ]);
    }

    public function toggleFavorita($fotoId)
    {
        if (!$this->usuarioId) {
            return $this->json(['error' => 'No autorizado'], 401);
        }

        Album::toggleFavorita($fotoId, $this->usuarioId);

        return $this->json([
            'success' => true,
            'message' => 'Estado de favorito actualizado'
        ]);
    }
}