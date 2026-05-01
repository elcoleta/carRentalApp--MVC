<?php

namespace App\Controllers;

use App\Exceptions\ValidationException;
use App\Framework\Auth;
use App\Framework\View;
use App\Framework\Roles;
use App\Services\UserService;

class AuthController
{
    public function showRegister(): void
    {
        View::render('auth/register', ['title' => 'Register']);
    }

    public function register(): void
    {
        $name = (string)($_POST['name'] ?? '');
        $email = (string)($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $role = (string)($_POST['role'] ?? Roles::CUSTOMER);

        try {
            $user = (new UserService())->register($name, $email, $password, $role);
            Auth::login($user);
            header('Location: /');
            exit;
        } catch (ValidationException $e) {
            View::render('auth/register', [
                'title' => 'Register',
                'error' => $e->getMessage(),
                'old' => ['name' => $name, 'email' => $email, 'role' => $role],
            ]);
        }
    }

    public function showLogin(): void
    {
        View::render('auth/login', ['title' => 'Login']);
    }

    public function login(): void
    {
        $email = (string)($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        try {
            $user = (new UserService())->login($email, $password);
            Auth::login($user);
            header('Location: /');
            exit;
        } catch (ValidationException $e) {
            View::render('auth/login', [
                'title' => 'Login',
                'error' => $e->getMessage(),
                'old' => ['email' => $email],
            ]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /');
        exit;
    }
}