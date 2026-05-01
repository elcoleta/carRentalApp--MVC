<?php

namespace App\Controllers;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Auth;
use App\Framework\View;
use App\Services\BookingService;
use App\Services\CarService;

class BookingController
{
    public function createBooking(array $vars): void
    {
        if (!Auth::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $carId = (int)($vars['id'] ?? 0);
        $start = (string)($_POST['start_date'] ?? '');
        $end = (string)($_POST['end_date'] ?? '');

        try {
            $car = (new CarService())->getById($carId);
        } catch (NotFoundException $e) {
            http_response_code(404);
            View::render('cars/details', [
                'title' => 'Car details',
                'car' => null,
                'canManage' => false,
                'error' => $e->getMessage(),
                'old' => ['start_date' => $start, 'end_date' => $end],
            ]);
            return;
        } catch (ValidationException $e) {
            http_response_code(400);
            View::render('cars/details', [
                'title' => 'Car details',
                'car' => null,
                'canManage' => false,
                'error' => $e->getMessage(),
                'old' => ['start_date' => $start, 'end_date' => $end],
            ]);
            return;
        }

        try {
            (new BookingService())->createBooking((int)Auth::user()['id'], $carId, $start, $end);
            header('Location: /myBookings');
            exit;
        } catch (NotFoundException $e) {
            http_response_code(404);
            View::render('cars/details', [
                'title' => 'Car details',
                'car' => $car,
                'canManage' => false,
                'error' => $e->getMessage(),
                'old' => ['start_date' => $start, 'end_date' => $end],
            ]);
            return;
        } catch (ValidationException $e) {
            View::render('cars/details', [
                'title' => 'Car details',
                'car' => $car,
                'canManage' => false,
                'error' => $e->getMessage(),
                'old' => ['start_date' => $start, 'end_date' => $end],
            ]);
            return;
        }
    }

    public function showMyBookings(): void
    {
        if (!Auth::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $bookings = (new BookingService())->getByUserId((int)Auth::user()['id']);

        View::render('bookings/myBookings', [
            'title' => 'My bookings',
            'bookings' => $bookings,
        ]);
    }

    public function cancelBooking(array $vars): void
    {
        if (!Auth::isLoggedIn()) {
            header('Location: /login');
            exit;
        }

        $bookingId = (int)($vars['id'] ?? 0);

        (new BookingService())->cancel($bookingId, (int)Auth::user()['id']);

        header('Location: /myBookings');
        exit;
    }
}