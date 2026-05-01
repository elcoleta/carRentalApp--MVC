<?php

namespace App\Models;

class Car
{
    public int $id;
    public int $ownerId;
    public string $ownerName;
    public string $brand;
    public string $model;
    public float $pricePerDay;
    public ?string $imageUrl;

    public function __construct(
        int $id,
        int $ownerId,
        string $ownerName,
        string $brand,
        string $model,
        float $pricePerDay,
        ?string $imageUrl
    ) {
        $this->id = $id;
        $this->ownerId = $ownerId;
        $this->ownerName = $ownerName;
        $this->brand = $brand;
        $this->model = $model;
        $this->pricePerDay = $pricePerDay;
        $this->imageUrl = $imageUrl;
    }
}