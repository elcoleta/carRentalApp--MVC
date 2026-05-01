<?php

namespace App\Controllers;

use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Auth;
use App\Framework\Roles;
use App\Framework\View;
use App\Models\Car;
use App\Services\CarService;

class CarController
{
    public function showCarList(): void
    {
        $cars = (new CarService())->getAll();

        View::render('cars/list', [
            'title' => 'Cars',
            'cars' => $cars,
        ]);
    }

    public function showCarDetails(array $vars): void
    {
        $carId = (int)($vars['id'] ?? 0);

        try {
            $car = (new CarService())->getById($carId);
        } catch (NotFoundException $e) {
            http_response_code(404);
            View::render('cars/details', [
                'title' => 'Car details',
                'car' => null,
                'canManage' => false,
                'error' => $e->getMessage(),
                'old' => ['start_date' => '', 'end_date' => ''],
            ]);
            return;
        } catch (ValidationException $e) {
            http_response_code(400);
            View::render('cars/details', [
                'title' => 'Car details',
                'car' => null,
                'canManage' => false,
                'error' => $e->getMessage(),
                'old' => ['start_date' => '', 'end_date' => ''],
            ]);
            return;
        }

        View::render('cars/details', [
            'title' => 'Car details',
            'car' => $car,
            'canManage' => $this->canManageCar($car),
            'error' => null,
            'old' => ['start_date' => '', 'end_date' => ''],
        ]);
    }

    public function showCreateCarForm(): void
    {
        if (!Auth::hasRole([Roles::OWNER, Roles::ADMIN])) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        View::render('cars/create', ['title' => 'Add car']);
    }

    public function createCar(): void
    {
        if (!Auth::hasRole([Roles::OWNER, Roles::ADMIN])) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        $ownerId = (int)Auth::user()['id'];

        try {
            (new CarService())->create($ownerId, $_POST, $_FILES);
            header('Location: /cars');
            exit;
        } catch (ValidationException $e) {
            View::render('cars/create', [
                'title' => 'Add car',
                'error' => $e->getMessage(),
                'old' => [
                    'brand' => trim((string)($_POST['brand'] ?? '')),
                    'model' => trim((string)($_POST['model'] ?? '')),
                    'price_per_day' => trim((string)($_POST['price_per_day'] ?? '')),
                ],
            ]);
        }
    }

    public function showEditCarForm(array $vars): void
    {
        if (!Auth::hasRole([Roles::OWNER, Roles::ADMIN])) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        $carId = (int)($vars['id'] ?? 0);

        try {
            $car = (new CarService())->getById($carId);
        } catch (NotFoundException $e) {
            http_response_code(404);
            View::render('home/index', ['title' => 'Home', 'error' => $e->getMessage()]);
            return;
        } catch (ValidationException $e) {
            http_response_code(400);
            View::render('home/index', ['title' => 'Home', 'error' => $e->getMessage()]);
            return;
        }

        if (!$this->canManageCar($car)) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        View::render('cars/edit', [
            'title' => 'Edit car',
            'car' => $car,
        ]);
    }

    public function updateCar(array $vars): void
    {
        if (!Auth::hasRole([Roles::OWNER, Roles::ADMIN])) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        $carId = (int)($vars['id'] ?? 0);

        try {
            $car = (new CarService())->getById($carId);
        } catch (NotFoundException $e) {
            http_response_code(404);
            View::render('home/index', ['title' => 'Home', 'error' => $e->getMessage()]);
            return;
        } catch (ValidationException $e) {
            http_response_code(400);
            View::render('home/index', ['title' => 'Home', 'error' => $e->getMessage()]);
            return;
        }

        if (!$this->canManageCar($car)) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        try {
            (new CarService())->update($carId, $_POST, $_FILES, $car->imageUrl);
            header('Location: /cars/' . $carId);
            exit;
        } catch (ValidationException $e) {
            $car->brand = trim((string)($_POST['brand'] ?? $car->brand));
            $car->model = trim((string)($_POST['model'] ?? $car->model));
            $car->pricePerDay = (float)($_POST['price_per_day'] ?? $car->pricePerDay);

            View::render('cars/edit', [
                'title' => 'Edit car',
                'error' => $e->getMessage(),
                'car' => $car,
            ]);
        }
    }

    public function deleteCar(array $vars): void
    {
        if (!Auth::hasRole([Roles::OWNER, Roles::ADMIN])) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        $carId = (int)($vars['id'] ?? 0);

        try {
            $car = (new CarService())->getById($carId);
        } catch (NotFoundException $e) {
            http_response_code(404);
            View::render('home/index', ['title' => 'Home', 'error' => $e->getMessage()]);
            return;
        } catch (ValidationException $e) {
            http_response_code(400);
            View::render('home/index', ['title' => 'Home', 'error' => $e->getMessage()]);
            return;
        }

        if (!$this->canManageCar($car)) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        (new CarService())->delete($carId);

        header('Location: /cars');
        exit;
    }

    public function showMyCars(): void
    {
        if (!Auth::hasRole([Roles::OWNER, Roles::ADMIN])) {
            http_response_code(403);
            View::render('home/index', ['title' => 'Home', 'error' => 'Access denied.']);
            return;
        }

        $service = new CarService();

        if ((Auth::user()['role'] ?? '') === Roles::ADMIN) {
            $cars = $service->getAll();
            $title = "Owners' cars";
        } else {
            $cars = $service->getByOwnerId((int)Auth::user()['id']);
            $title = 'My cars';
        }

        View::render('cars/myCars', [
            'title' => $title,
            'cars' => $cars,
        ]);
    }

    private function canManageCar(Car $car): bool
    {
        if (!Auth::isLoggedIn()) {
            return false;
        }

        $role = Auth::user()['role'] ?? '';

        if ($role === Roles::ADMIN) {
            return true;
        }

        if ($role === Roles::OWNER) {
            return (int)$car->ownerId === (int)Auth::user()['id'];
        }

        return false;
    }
}