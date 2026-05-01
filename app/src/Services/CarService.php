<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Car;
use App\Repositories\CarRepository;

class CarService
{
    private CarRepository $cars;

    public function __construct()
    {
        $this->cars = new CarRepository();
    }

    public function getAll(): array
    {
        return $this->cars->getAll();
    }

    public function getByOwnerId(int $ownerId): array
    {
        if ($ownerId <= 0) {
            throw new ValidationException('Invalid owner.');
        }

        return $this->cars->getByOwnerId($ownerId);
    }

    public function getById(int $id): Car
    {
        if ($id <= 0) {
            throw new ValidationException('Invalid car id.');
        }

        $car = $this->cars->getById($id);
        if (!$car) {
            throw new NotFoundException('Car not found.');
        }

        return $car;
    }

    public function create(int $ownerId, array $post, array $files): void
    {
        if ($ownerId <= 0) {
            throw new ValidationException('Invalid owner.');
        }

        $brand = trim((string)($post['brand'] ?? ''));
        $model = trim((string)($post['model'] ?? ''));
        $price = trim((string)($post['price_per_day'] ?? ''));

        $this->validateCarInput($brand, $model, $price);

        $imageUrl = $this->handleImageUpload($files, 'image');

        $this->cars->create($ownerId, $brand, $model, (float)$price, $imageUrl);
    }

    public function update(int $carId, array $post, array $files, ?string $currentImageUrl): void
    {
        if ($carId <= 0) {
            throw new ValidationException('Invalid car.');
        }

        $brand = trim((string)($post['brand'] ?? ''));
        $model = trim((string)($post['model'] ?? ''));
        $price = trim((string)($post['price_per_day'] ?? ''));

        $this->validateCarInput($brand, $model, $price);

        $newImageUrl = $this->handleImageUpload($files, 'image');
        $finalImageUrl = $newImageUrl ?: $currentImageUrl;

        $this->cars->update($carId, $brand, $model, (float)$price, $finalImageUrl);
    }

    public function delete(int $carId): void
    {
        if ($carId <= 0) {
            throw new ValidationException('Invalid car.');
        }

        $this->cars->delete($carId);
    }

    private function validateCarInput(string $brand, string $model, string $price): void
    {
        if ($brand === '' || $model === '' || $price === '') {
            throw new ValidationException('Fill all fields correctly.');
        }

        if (mb_strlen($brand) > 60 || mb_strlen($model) > 60) {
            throw new ValidationException('Brand and model must be max 60 characters.');
        }

        if (!is_numeric($price) || (float)$price <= 0) {
            throw new ValidationException('Price must be a valid number.');
        }
    }

    private function handleImageUpload(array $files, string $field): ?string
    {
        if (!isset($files[$field]) || !is_array($files[$field])) {
            return null;
        }

        $file = $files[$field];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new ValidationException('Image upload failed.');
        }

        $tmpPath = (string)($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new ValidationException('Invalid uploaded file.');
        }

        $size = (int)($file['size'] ?? 0);
        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            throw new ValidationException('Image must be max 5MB.');
        }

        $mime = mime_content_type($tmpPath) ?: '';
        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extMap[$mime])) {
            throw new ValidationException('Only JPG, PNG or WEBP images are allowed.');
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = bin2hex(random_bytes(10)) . '.' . $extMap[$mime];
        $targetPath = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $targetPath)) {
            throw new ValidationException('Could not save uploaded image.');
        }

        return '/uploads/' . $fileName;
    }
}