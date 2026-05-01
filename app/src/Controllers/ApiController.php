<?php

namespace App\Controllers;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Services\BookingService;
use App\Services\CarService;

class ApiController
{
    public function cars(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $cars = (new CarService())->getAll();

        $payload = [];
        foreach ($cars as $car) {
            $payload[] = [
                'id' => $car->id,
                'brand' => $car->brand,
                'model' => $car->model,
                'price_per_day' => $car->pricePerDay,
                'image_url' => $car->imageUrl,
                'owner_name' => $car->ownerName,
            ];
        }

        echo json_encode(
            ['status' => 'success', 'data' => $payload],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
        exit;
    }

    public function availability(array $vars): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $carId = (int)($vars['id'] ?? 0);
        $start = trim((string)($_GET['start'] ?? ''));
        $end = trim((string)($_GET['end'] ?? ''));

        try {
            $available = (new BookingService())->checkAvailability($carId, $start, $end);

            echo json_encode(
                ['status' => 'success', 'data' => ['available' => $available]],
                JSON_UNESCAPED_UNICODE
            );
        } catch (ValidationException $e) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        } catch (NotFoundException $e) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }

        exit;
    }
}