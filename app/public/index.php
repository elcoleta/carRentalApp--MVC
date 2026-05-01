<?php

/**
 * This is the central route handler of the application.
 * It uses FastRoute to map URLs to controller methods.
 *
 * See the documentation for FastRoute for more information: https://github.com/nikic/FastRoute
 */

require __DIR__ . '/../vendor/autoload.php';

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

session_start();

/**
 * Define the routes for the application.
 */
$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('GET', '/', ['App\Controllers\HomeController', 'home']);
    
    // Cars
    $r->addRoute('GET', '/cars', ['App\Controllers\CarController', 'showCarList']);
    $r->addRoute('GET', '/cars/{id:\d+}', ['App\Controllers\CarController', 'showCarDetails']);
    $r->addRoute('GET', '/cars/create', ['App\Controllers\CarController', 'showCreateCarForm']);
    $r->addRoute('POST', '/cars/create', ['App\Controllers\CarController', 'createCar']);
    $r->addRoute('GET', '/cars/{id:\d+}/edit', ['App\Controllers\CarController', 'showEditCarForm']);
    $r->addRoute('POST', '/cars/{id:\d+}/edit', ['App\Controllers\CarController', 'updateCar']);
    $r->addRoute('POST', '/cars/{id:\d+}/delete', ['App\Controllers\CarController', 'deleteCar']);

    // Auth
    $r->addRoute('GET', '/register', ['App\Controllers\AuthController', 'showRegister']);
    $r->addRoute('POST', '/register', ['App\Controllers\AuthController', 'register']);
    $r->addRoute('GET', '/login', ['App\Controllers\AuthController', 'showLogin']);
    $r->addRoute('POST', '/login', ['App\Controllers\AuthController', 'login']);
    $r->addRoute('POST', '/logout', ['App\Controllers\AuthController', 'logout']);

    // Bookings
    $r->addRoute('POST', '/cars/{id:\d+}/book', ['App\Controllers\BookingController', 'createBooking']);
    $r->addRoute('GET', '/myBookings', ['App\Controllers\BookingController', 'showMyBookings']);
    $r->addRoute('POST', '/bookings/{id:\d+}/cancel', ['App\Controllers\BookingController', 'cancelBooking']);

    // Host
    $r->addRoute('GET', '/host', ['App\Controllers\HostController', 'show']);
    $r->addRoute('POST', '/host', ['App\Controllers\HostController', 'becomeHost']);

    // My cars / owners cars
    $r->addRoute('GET', '/my-cars', ['App\Controllers\CarController', 'showMyCars']);

    // API
    $r->addRoute('GET', '/api/cars', ['App\Controllers\ApiController', 'cars']);
    $r->addRoute('GET', '/api/cars/{id:\d+}/availability', ['App\Controllers\ApiController', 'availability']);

    // Admin (users)
    $r->addRoute('GET',  '/admin/users', ['App\Controllers\AdminController', 'users']);
    $r->addRoute('POST', '/admin/users/{id:\d+}/role', ['App\Controllers\AdminController', 'updateUserRole']);
    $r->addRoute('POST', '/admin/users/{id:\d+}/delete', ['App\Controllers\AdminController', 'deleteUser']);
});

/**
 * Get the request method and URI and dispatch.
 */
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

/**
 * Handle the route result.
 */
switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo 'Not Found';
        break;

    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo 'Method Not Allowed';
        break;

    case FastRoute\Dispatcher::FOUND:
        [$controllerClass, $methodName] = $routeInfo[1];
        $routeParams = $routeInfo[2];

        $controller = new $controllerClass();

        // Only pass params when the route actually has params
        if (!empty($routeParams)) {
            $controller->$methodName($routeParams);
        } else {
            $controller->$methodName();
        }
        break;
}