<?php

namespace App\Services;

use App\Exceptions\ValidationException;
use App\Framework\Roles;
use App\Repositories\UserRepository;

class UserService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function register(string $name, string $email, string $password, string $role): array
    {
        $name = trim($name);
        $email = trim($email);
        $role = $role ?: Roles::CUSTOMER;

        if ($name === '' || $email === '' || $password === '') {
            throw new ValidationException('Fill all fields.');
        }

        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            throw new ValidationException('Name must be between 2 and 60 characters.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Enter a valid email address.');
        }

        if (strlen($password) < 6) {
            throw new ValidationException('Password must be at least 6 characters.');
        }

        if (!in_array($role, [Roles::CUSTOMER, Roles::OWNER], true)) {
            $role = Roles::CUSTOMER;
        }

        if ($this->users->findByEmail($email)) {
            throw new ValidationException('Email already used.');
        }

        $id = $this->users->create(
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role
        );

        return ['id' => $id, 'name' => $name, 'email' => $email, 'role' => $role];
    }

    public function login(string $email, string $password): array
    {
        $email = trim($email);

        if ($email === '' || $password === '') {
            throw new ValidationException('Fill all fields.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Enter a valid email address.');
        }

        $user = $this->users->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            throw new ValidationException('Wrong email or password.');
        }

        return $user;
    }
}