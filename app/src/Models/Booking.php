<?php

namespace App\Models;

class Booking
{
    public int $id;
    public int $carId;
    public int $userId;
    public string $startDate;
    public string $endDate;
    public float $totalPrice;
    public string $status;

    public function __construct(
        int $id,
        int $carId,
        int $userId,
        string $startDate,
        string $endDate,
        float $totalPrice,
        string $status
    ) {
        $this->id = $id;
        $this->carId = $carId;
        $this->userId = $userId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->totalPrice = $totalPrice;
        $this->status = $status;
    }
}