<?php

namespace App\Repositories;

use App\Framework\Database;

class UserRepository
{
    public function getAll(): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->query('
            SELECT id, name, email, role, created_at
            FROM users
            ORDER BY created_at DESC
        ');
        return $stmt->fetchAll();
    }

    public function findByEmail(string $email): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('
            SELECT id, name, email, password_hash, role
            FROM users
            WHERE email = :email
        ');
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $name, string $email, string $hash, string $role = 'customer'): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('
            INSERT INTO users (name, email, password_hash, role)
            VALUES (:name, :email, :password_hash, :role)
        ');
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $hash,
            'role' => $role
        ]);

        return (int)$pdo->lastInsertId();
    }

    public function updateRole(int $id, string $role): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        $stmt->execute(['role' => $role, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}