<?php

namespace App\Tests;

abstract class TestCase
{
    protected function assertTrue(bool $condition, string $message = 'Assertion failed.'): void
    {
        if (!$condition) {
            throw new \RuntimeException($message);
        }
    }

    protected function assertSame(mixed $expected, mixed $actual, string $message = 'Values do not match.'): void
    {
        if ($expected !== $actual) {
            throw new \RuntimeException($message);
        }
    }

    protected function assertNull(mixed $value, string $message = 'Expected null.'): void
    {
        if ($value !== null) {
            throw new \RuntimeException($message);
        }
    }

    protected function assertThrows(string $exceptionClass, callable $callback, ?string $messageContains = null): void
    {
        try {
            $callback();
        } catch (\Throwable $e) {
            if (!$e instanceof $exceptionClass) {
                throw new \RuntimeException("Expected {$exceptionClass}, got " . $e::class . '.');
            }

            if ($messageContains !== null && !str_contains($e->getMessage(), $messageContains)) {
                throw new \RuntimeException("Exception message did not contain '{$messageContains}'.");
            }

            return;
        }

        throw new \RuntimeException("Expected {$exceptionClass} to be thrown.");
    }
}
