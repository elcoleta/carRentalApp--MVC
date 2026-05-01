<?php

namespace App\Tests;

use App\Exceptions\ValidationException;
use App\Models\Car;
use App\Repositories\BookingRepository;
use App\Repositories\CarRepository;
use App\Services\BookingService;

class BookingServiceTest extends TestCase
{
    public function testCreateBookingRejectsOverlappingDates(): void
    {
        $service = new BookingService();
        $bookings = new FakeBookingRepository();
        $cars = new FakeCarRepository();
        $cars->car = new Car(3, 5, 'Salma', 'Audi', 'A3', 60.0, null);
        $bookings->overlap = true;

        $this->inject($service, 'bookings', $bookings);
        $this->inject($service, 'cars', $cars);

        $this->assertThrows(
            ValidationException::class,
            fn() => $service->createBooking(2, 3, '2030-04-10', '2030-04-12'),
            'not available'
        );
    }

    public function testCreateBookingStoresInclusiveTotalPrice(): void
    {
        $service = new BookingService();
        $bookings = new FakeBookingRepository();
        $cars = new FakeCarRepository();
        $cars->car = new Car(8, 6, 'Zoro', 'Ford', 'Fiesta', 39.0, null);

        $this->inject($service, 'bookings', $bookings);
        $this->inject($service, 'cars', $cars);

        $service->createBooking(5, 8, '2030-05-01', '2030-05-03');

        $this->assertSame(8, $bookings->createdBooking['car_id'], 'Booking should use the selected car.');
        $this->assertSame(5, $bookings->createdBooking['user_id'], 'Booking should use the logged in user.');
        $this->assertSame(117.0, $bookings->createdBooking['total_price'], 'Total should cover all selected days.');
    }

    private function inject(object $object, string $property, mixed $value): void
    {
        $reflection = new \ReflectionProperty($object, $property);
        $reflection->setAccessible(true);
        $reflection->setValue($object, $value);
    }
}

class FakeBookingRepository extends BookingRepository
{
    public bool $overlap = false;
    public array $createdBooking = [];

    public function hasOverlap(int $carId, string $start, string $end): bool
    {
        return $this->overlap;
    }

    public function create(int $carId, int $userId, string $start, string $end, float $totalPrice): void
    {
        $this->createdBooking = [
            'car_id' => $carId,
            'user_id' => $userId,
            'start_date' => $start,
            'end_date' => $end,
            'total_price' => $totalPrice,
        ];
    }
}

class FakeCarRepository extends CarRepository
{
    public ?Car $car = null;

    public function getById(int $id): ?Car
    {
        return $this->car;
    }
}
