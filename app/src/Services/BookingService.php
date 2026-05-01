<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Repositories\BookingRepository;
use App\Repositories\CarRepository;

class BookingService
{
    private BookingRepository $bookings;
    private CarRepository $cars;

    public function __construct()
    {
        $this->bookings = new BookingRepository();
        $this->cars = new CarRepository();
    }

    public function createBooking(int $userId, int $carId, string $start, string $end): void
    {
        if ($userId <= 0) {
            throw new ValidationException('Invalid user.');
        }

        if ($carId <= 0) {
            throw new ValidationException('Invalid car.');
        }

        $car = $this->cars->getById($carId);
        if (!$car) {
            throw new NotFoundException('Car not found.');
        }

        [$start, $end] = $this->validateDateRange($start, $end);

        if ($this->bookings->hasOverlap($carId, $start, $end)) {
            throw new ValidationException('This car is not available for these dates.');
        }

        $days = $this->daysInclusive($start, $end);
        $total = $car->pricePerDay * $days;

        $this->bookings->create($carId, $userId, $start, $end, $total);
    }

    public function checkAvailability(int $carId, string $start, string $end): bool
    {
        if ($carId <= 0) {
            throw new ValidationException('Invalid car.');
        }

        if (!$this->cars->getById($carId)) {
            throw new NotFoundException('Car not found.');
        }

        [$start, $end] = $this->validateDateRange($start, $end);

        return !$this->bookings->hasOverlap($carId, $start, $end);
    }

    public function getByUserId(int $userId): array
    {
        if ($userId <= 0) {
            throw new ValidationException('Invalid user.');
        }

        return $this->bookings->getByUserId($userId);
    }

    public function cancel(int $bookingId, int $userId): void
    {
        if ($bookingId <= 0) {
            throw new ValidationException('Invalid booking.');
        }

        if ($userId <= 0) {
            throw new ValidationException('Invalid user.');
        }

        $this->bookings->cancel($bookingId, $userId);
    }

    private function validateDateRange(string $start, string $end): array
    {
        $start = trim($start);
        $end = trim($end);

        if ($start === '' || $end === '') {
            throw new ValidationException('Choose start and end dates.');
        }

        $startDt = \DateTime::createFromFormat('Y-m-d', $start);
        $endDt = \DateTime::createFromFormat('Y-m-d', $end);

        if (!$startDt || !$endDt || $startDt->format('Y-m-d') !== $start || $endDt->format('Y-m-d') !== $end) {
            throw new ValidationException('Invalid date format.');
        }

        if ($start > $end) {
            throw new ValidationException('Start date must be before end date.');
        }

        $today = date('Y-m-d');
        if ($start < $today) {
            throw new ValidationException('Start date cannot be in the past.');
        }

        return [$start, $end];
    }

    private function daysInclusive(string $start, string $end): int
    {
        $s = new \DateTime($start);
        $e = new \DateTime($end);
        return (int)$s->diff($e)->days + 1;
    }
}