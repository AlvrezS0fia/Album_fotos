<?php

namespace Models;

use Config\Database;

class User
{
    public static function find($id)
    {
        return Database::fetch("SELECT * FROM usuarios WHERE id = ?", [$id]);
    }

    public static function findByEmail($email)
    {
        return Database::fetch("SELECT * FROM usuarios WHERE email = ?", [$email]);
    }

    public static function create($nombre, $email, $password)
    {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        return Database::insert(
            "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)",
            [$nombre, $email, $hashed]
        );
    }

    public static function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }
}