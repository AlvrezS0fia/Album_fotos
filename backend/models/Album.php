<?php

namespace Models;

use Config\Database;

class Album
{
    // ===== ÁLBUMES =====
    public static function getAll($usuarioId)
    {
        return Database::fetchAll(
            "SELECT * FROM albumes WHERE usuario_id = ? ORDER BY created_at DESC",
            [$usuarioId]
        );
    }

    public static function find($id, $usuarioId)
    {
        return Database::fetch(
            "SELECT * FROM albumes WHERE id = ? AND usuario_id = ?",
            [$id, $usuarioId]
        );
    }

    public static function create($usuarioId, $nombre, $color, $emoji)
    {
        return Database::insert(
            "INSERT INTO albumes (usuario_id, nombre, color, emoji) VALUES (?, ?, ?, ?)",
            [$usuarioId, $nombre, $color, $emoji]
        );
    }

    public static function update($id, $usuarioId, $nombre, $color, $emoji)
    {
        return Database::query(
            "UPDATE albumes SET nombre = ?, color = ?, emoji = ? WHERE id = ? AND usuario_id = ?",
            [$nombre, $color, $emoji, $id, $usuarioId]
        );
    }

    public static function delete($id, $usuarioId)
    {
        return Database::query(
            "DELETE FROM albumes WHERE id = ? AND usuario_id = ?",
            [$id, $usuarioId]
        );
    }

    // ===== FOTOS =====
    public static function getFotos($albumId, $usuarioId)
    {
        return Database::fetchAll(
            "SELECT f.* FROM fotos f 
             JOIN albumes a ON f.album_id = a.id 
             WHERE f.album_id = ? AND a.usuario_id = ? 
             ORDER BY f.fecha DESC",
            [$albumId, $usuarioId]
        );
    }

    public static function addFoto($albumId, $url, $nombre)
    {
        return Database::insert(
            "INSERT INTO fotos (album_id, url, nombre) VALUES (?, ?, ?)",
            [$albumId, $url, $nombre]
        );
    }

    public static function deleteFoto($fotoId, $usuarioId)
    {
        return Database::query(
            "DELETE f FROM fotos f 
             JOIN albumes a ON f.album_id = a.id 
             WHERE f.id = ? AND a.usuario_id = ?",
            [$fotoId, $usuarioId]
        );
    }

    public static function toggleFavorita($fotoId, $usuarioId)
    {
        return Database::query(
            "UPDATE fotos f 
             JOIN albumes a ON f.album_id = a.id 
             SET f.favorita = NOT f.favorita 
             WHERE f.id = ? AND a.usuario_id = ?",
            [$fotoId, $usuarioId]
        );
    }
}