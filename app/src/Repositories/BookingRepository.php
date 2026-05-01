<?php

namespace App\Repositories;

use App\Framework\Database;

class BookingRepository
{
    public function hasOverlap(int $carId, string $start, string $end): bool
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            SELECT COUNT(*)
            FROM bookings
            WHERE car_id = :car_id
              AND status = "confirmed"
              AND NOT (end_date < :start OR start_date > :end)
        ');

        $stmt->execute([
            'car_id' => $carId,
            'start' => $start,
            'end' => $end,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(int $carId, int $userId, string $start, string $end, float $totalPrice): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            INSERT INTO bookings (car_id, user_id, start_date, end_date, total_price, status)
            VALUES (:car_id, :user_id, :start_date, :end_date, :total_price, "confirmed")
        ');

        $stmt->execute([
            'car_id' => $carId,
            'user_id' => $userId,
            'start_date' => $start,
            'end_date' => $end,
            'total_price' => $totalPrice,
        ]);
    }

    public function getByUserId(int $userId): array
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            SELECT
                b.id,
                b.start_date,
                b.end_date,
                b.total_price,
                b.status,
                c.id AS car_id,
                c.brand,
                c.model
            FROM bookings b
            JOIN cars c ON c.id = b.car_id
            WHERE b.user_id = :user_id
            ORDER BY b.created_at DESC
        ');

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function cancel(int $bookingId, int $userId): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            UPDATE bookings
            SET status = "cancelled"
            WHERE id = :id AND user_id = :user_id
        ');

        $stmt->execute([
            'id' => $bookingId,
            'user_id' => $userId,
        ]);
    }
}