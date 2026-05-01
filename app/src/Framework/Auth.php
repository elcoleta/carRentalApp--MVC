<?php

namespace App\Framework;

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isLoggedIn(): bool
    {
        return self::user() !== null;
    }

    public static function hasRole(array $roles): bool
    {
        if (!self::isLoggedIn()) {
            return false;
        }

        $role = self::user()['role'] ?? '';
        return in_array($role, $roles, true);
    }

    public static function requireRole(array $roles): bool
    {
        return self::hasRole($roles);
    }

    public static function login(array $user): void
    {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }
}