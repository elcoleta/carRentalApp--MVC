<?php

namespace App\Tests;

use App\Framework\Auth;
use App\Framework\Roles;

class AuthorizationTest extends TestCase
{
    public function testGuestHasNoRoleAccess(): void
    {
        $_SESSION = [];

        $this->assertTrue(!Auth::isLoggedIn(), 'Guest should not be logged in.');
        $this->assertTrue(!Auth::hasRole([Roles::ADMIN]), 'Guest should not have admin access.');
    }

    public function testLoggedInOwnerHasOwnerAccess(): void
    {
        $_SESSION = [];

        Auth::login([
            'id' => 6,
            'name' => 'Zoro',
            'email' => 'zoro@owner.com',
            'role' => Roles::OWNER,
        ]);

        $this->assertTrue(Auth::isLoggedIn(), 'User should be logged in.');
        $this->assertTrue(Auth::hasRole([Roles::OWNER]), 'Owner should have owner access.');
        $this->assertTrue(!Auth::hasRole([Roles::ADMIN]), 'Owner should not have admin access.');
    }

    public function testLogoutClearsSessionUser(): void
    {
        $_SESSION = [];

        Auth::login([
            'id' => 4,
            'name' => 'Aziz',
            'email' => 'aziz@admin.com',
            'role' => Roles::ADMIN,
        ]);

        Auth::logout();

        $this->assertNull(Auth::user(), 'Logout should clear the user from session.');
        $this->assertTrue(!Auth::isLoggedIn(), 'User should no longer be logged in.');
    }
}
