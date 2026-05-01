<?php

namespace App\Tests;

use App\Exceptions\ValidationException;
use App\Framework\Roles;
use App\Repositories\UserRepository;
use App\Services\UserService;

class AuthServiceTest extends TestCase
{
    public function testRegisterHashesPasswordAndKeepsAllowedRole(): void
    {
        $repo = new FakeUserRepository();
        $service = new UserService();
        $this->inject($service, 'users', $repo);

        $user = $service->register('Sara', 'sara@example.com', 'secret12', Roles::OWNER);

        $this->assertSame(Roles::OWNER, $user['role'], 'Registered role should stay owner.');
        $this->assertTrue($repo->lastHash !== null, 'Password hash should be stored.');
        $this->assertTrue(password_verify('secret12', $repo->lastHash), 'Stored hash should match the password.');
    }

    public function testRegisterFallsBackToCustomerForInvalidRole(): void
    {
        $repo = new FakeUserRepository();
        $service = new UserService();
        $this->inject($service, 'users', $repo);

        $user = $service->register('Nora', 'nora@example.com', 'secret12', 'admin');

        $this->assertSame(Roles::CUSTOMER, $user['role'], 'Invalid role should fall back to customer.');
        $this->assertSame(Roles::CUSTOMER, $repo->lastRole, 'Repository should receive customer role.');
    }

    public function testLoginRejectsWrongPassword(): void
    {
        $repo = new FakeUserRepository();
        $repo->storedUsers['sara@example.com'] = [
            'id' => 2,
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'password_hash' => password_hash('rightpass', PASSWORD_DEFAULT),
            'role' => Roles::CUSTOMER,
        ];

        $service = new UserService();
        $this->inject($service, 'users', $repo);

        $this->assertThrows(
            ValidationException::class,
            fn() => $service->login('sara@example.com', 'wrongpass'),
            'Wrong email or password.'
        );
    }

    private function inject(object $object, string $property, mixed $value): void
    {
        $reflection = new \ReflectionProperty($object, $property);
        $reflection->setAccessible(true);
        $reflection->setValue($object, $value);
    }
}

class FakeUserRepository extends UserRepository
{
    public array $storedUsers = [];
    public ?string $lastHash = null;
    public ?string $lastRole = null;

    public function findByEmail(string $email): ?array
    {
        return $this->storedUsers[$email] ?? null;
    }

    public function create(string $name, string $email, string $hash, string $role = 'customer'): int
    {
        $this->lastHash = $hash;
        $this->lastRole = $role;
        $this->storedUsers[$email] = [
            'id' => 99,
            'name' => $name,
            'email' => $email,
            'password_hash' => $hash,
            'role' => $role,
        ];

        return 99;
    }
}
