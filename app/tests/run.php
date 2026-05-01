<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$testFiles = [
    __DIR__ . '/AuthServiceTest.php',
    __DIR__ . '/AuthorizationTest.php',
    __DIR__ . '/BookingServiceTest.php',
];

foreach ($testFiles as $file) {
    require_once $file;
}

$tests = [
    \App\Tests\AuthServiceTest::class,
    \App\Tests\AuthorizationTest::class,
    \App\Tests\BookingServiceTest::class,
];

$passed = 0;
$failed = 0;

foreach ($tests as $className) {
    $test = new $className();
    $methods = array_filter(get_class_methods($test), static fn(string $method): bool => str_starts_with($method, 'test'));

    foreach ($methods as $method) {
        try {
            $_SESSION = [];
            $test->$method();
            echo "[PASS] {$className}::{$method}\n";
            $passed++;
        } catch (\Throwable $e) {
            echo "[FAIL] {$className}::{$method} - {$e->getMessage()}\n";
            $failed++;
        }
    }
}

echo "\nPassed: {$passed}\n";
echo "Failed: {$failed}\n";

exit($failed > 0 ? 1 : 0);
