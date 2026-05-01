<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Framework\View;
use App\Framework\Roles;
use App\Repositories\UserRepository;

class HostController
{
    public function show(): void
    {
        if (!Auth::isLoggedIn()) {
            header('Location: /register');
            exit;
        }

        $role = Auth::user()['role'];

        if ($role === Roles::OWNER || $role === Roles::ADMIN) {
            header('Location: /cars/create');
            exit;
        }

        View::render('host/index', ['title' => 'List your car']);
    }

    public function becomeHost(): void
    {
        if (!Auth::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $user = Auth::user();

        $repo = new UserRepository();
        $repo->updateRole((int)$user['id'], Roles::OWNER);

        $user['role'] = Roles::OWNER;
        Auth::login($user);

        header('Location: /cars/create');
        exit;
    }
}