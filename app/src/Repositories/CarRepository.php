<?php

namespace App\Repositories;

use App\Framework\Database;
use App\Models\Car;

class CarRepository
{
    public function getAll(): array
    {
        $pdo = Database::connection();

        $stmt = $pdo->query('
            SELECT
                c.id,
                c.owner_id,
                COALESCE(u.name, "") AS owner_name,
                c.brand,
                c.model,
                c.price_per_day,
                c.image_url
            FROM cars c
            LEFT JOIN users u ON u.id = c.owner_id
            ORDER BY c.brand, c.model
        ');

        $rows = $stmt->fetchAll();
        $cars = [];

        foreach ($rows as $row) {
            $cars[] = new Car(
                (int)$row['id'],
                (int)$row['owner_id'],
                (string)$row['owner_name'],
                (string)$row['brand'],
                (string)$row['model'],
                (float)$row['price_per_day'],
                $row['image_url'] !== null ? (string)$row['image_url'] : null
            );
        }

        return $cars;
    }

    public function getById(int $id): ?Car
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            SELECT
                c.id,
                c.owner_id,
                COALESCE(u.name, "") AS owner_name,
                c.brand,
                c.model,
                c.price_per_day,
                c.image_url
            FROM cars c
            LEFT JOIN users u ON u.id = c.owner_id
            WHERE c.id = :id
        ');

        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return new Car(
            (int)$row['id'],
            (int)$row['owner_id'],
            (string)$row['owner_name'],
            (string)$row['brand'],
            (string)$row['model'],
            (float)$row['price_per_day'],
            $row['image_url'] !== null ? (string)$row['image_url'] : null
        );
    }

    public function create(int $ownerId, string $brand, string $model, float $pricePerDay, ?string $imageUrl): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            INSERT INTO cars (owner_id, brand, model, price_per_day, image_url)
            VALUES (:owner_id, :brand, :model, :price_per_day, :image_url)
        ');

        $stmt->execute([
            'owner_id' => $ownerId,
            'brand' => $brand,
            'model' => $model,
            'price_per_day' => $pricePerDay,
            'image_url' => $imageUrl,
        ]);
    }

    public function update(int $id, string $brand, string $model, float $pricePerDay, ?string $imageUrl): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            UPDATE cars
            SET brand = :brand,
                model = :model,
                price_per_day = :price_per_day,
                image_url = :image_url
            WHERE id = :id
        ');

        $stmt->execute([
            'id' => $id,
            'brand' => $brand,
            'model' => $model,
            'price_per_day' => $pricePerDay,
            'image_url' => $imageUrl,
        ]);
    }

    public function delete(int $id): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('DELETE FROM cars WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function getByOwnerId(int $ownerId): array
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare('
            SELECT
                c.id,
                c.owner_id,
                COALESCE(u.name, "") AS owner_name,
                c.brand,
                c.model,
                c.price_per_day,
                c.image_url
            FROM cars c
            LEFT JOIN users u ON u.id = c.owner_id
            WHERE c.owner_id = :owner_id
            ORDER BY c.brand, c.model
        ');

        $stmt->execute(['owner_id' => $ownerId]);

        $rows = $stmt->fetchAll();
        $cars = [];

        foreach ($rows as $row) {
            $cars[] = new Car(
                (int)$row['id'],
                (int)$row['owner_id'],
                (string)$row['owner_name'],
                (string)$row['brand'],
                (string)$row['model'],
                (float)$row['price_per_day'],
                $row['image_url'] !== null ? (string)$row['image_url'] : null
            );
        }

        return $cars;
    }
}