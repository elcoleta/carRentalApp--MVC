<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Framework\Roles;
use App\Framework\View;
use App\Repositories\UserRepository;

class AdminController
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    private function deny(): void
    {
        http_response_code(403);
        View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
    }

    private function requireAdmin(): bool
    {
        if (!Auth::hasRole([Roles::ADMIN])) {
            $this->deny();
            return false;
        }
        return true;
    }

    public function users(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        View::render('admin/users', [
            'title' => 'Users',
            'users' => $this->users->getAll()
        ]);
    }

    public function updateUserRole(array $vars): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $id = (int)($vars['id'] ?? 0);
        $role = $_POST['role'] ?? Roles::CUSTOMER;

        if (!in_array($role, [Roles::CUSTOMER, Roles::OWNER, Roles::ADMIN], true)) {
            $role = Roles::CUSTOMER;
        }

        $this->users->updateRole($id, $role);

        header('Location: /admin/users');
        exit;
    }

    public function deleteUser(array $vars): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $id = (int)($vars['id'] ?? 0);

        // block deleting yourself
        if (Auth::isLoggedIn() && (int)Auth::user()['id'] === $id) {
            header('Location: /admin/users');
            exit;
        }

        $this->users->delete($id);

        header('Location: /admin/users');
        exit;
    }
    
}