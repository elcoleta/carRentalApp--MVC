# VroomRoom — Car Rental & Booking (PHP MVC)

VroomRoom is a PHP MVC web application where users can browse cars, book available dates, and manage listings based on their role.

## Use Case

I built this project around a car rental platform. Visitors can browse cars, users can book available dates, owners can list and manage their own cars, and admins can manage both users and listings.

## Features

- User registration and login
- Role-based access: `customer`, `owner`, and `admin`
- Car listing CRUD for owners and admins
- Booking system with overlap prevention
- Booking cancellation
- Host upgrade flow from customer to owner
- JSON API for cars and availability checking
- Image upload for car listings

## Assignment Requirement Mapping

This section maps the assignment requirements directly to the implementation files.

- Authentic use case:
  a car rental and booking platform with separate visitor, customer, owner, and admin flows
- PHP with MVC:
  `app/public/index.php`, `app/src/Controllers/`, `app/src/Models/`, `app/src/Views/`
- Reasonable functional complexity:
  registration/login, role-based authorization, owner car CRUD, admin user management, bookings, overlap checking, JSON API, AJAX availability checking
- Several related database tables:
  `vroomroomdb.sql` with `users`, `cars`, and `bookings`
- Consistent and user-friendly interface:
  Bootstrap layout in `app/src/Views/layout/main.php`, custom styling in `app/public/assets/css/app.css`
- Protection against common attacks:
  parameterized queries, output escaping, hashed passwords, and server-side validation in the repository/service/view files listed below
- JSON API:
  `app/src/Controllers/ApiController.php`
- JavaScript to improve UX:
  `app/public/assets/app.js` updates booking information without a page refresh
- Authentication and authorization:
  `app/src/Framework/Auth.php`, plus route/controller checks across the application

## User Roles

### Customer

- Register and log in
- Browse all cars
- View car details
- Book available cars
- Cancel their own bookings

### Owner

- Everything a customer can do
- Create car listings
- Edit their own listings
- Delete their own listings
- View their own cars

### Admin

- Manage all car listings
- Manage users and roles
- Delete users except their own account

## Project Structure

The project follows the MVC pattern and is organised into separate layers:

- Front controller and routing: `app/public/index.php`
- Controllers: `app/src/Controllers/`
- Views: `app/src/Views/`
- Models: `app/src/Models/`
- Repositories: `app/src/Repositories/`
- Services: `app/src/Services/`
- Shared framework classes: `app/src/Framework/`

Routing is handled in `app/public/index.php` using FastRoute.  
Views are rendered through `app/src/Framework/View.php`, and session-based authentication is handled in `app/src/Framework/Auth.php`.

## MVC / Data Access

Database access is handled through repository classes:

- `app/src/Repositories/UserRepository.php`
- `app/src/Repositories/CarRepository.php`
- `app/src/Repositories/BookingRepository.php`

Business logic is grouped into service classes:

- `app/src/Services/UserService.php`
- `app/src/Services/CarService.php`
- `app/src/Services/BookingService.php`

For example:

- User registration and login validation: `app/src/Services/UserService.php`
- Car creation and image upload validation: `app/src/Services/CarService.php`
- Booking date validation and overlap prevention: `app/src/Services/BookingService.php`

## Database

The application works with three related database tables:

- `users`
- `cars`
- `bookings`

These are defined in `vroomroomdb.sql`.

The main relationships are:

- A user can own multiple cars
- A user can create multiple bookings
- A booking belongs to one user and one car

## Test Accounts

- Customer: `sara@customer.com` / `12345678`
- Admin: `aziz@admin.com` / `123456`
- Owner: `salma@owner.com` / `123456`
- Owner: `zoro@owner.com` / `123456`
- Admin: `test@admin.com` / `123456`

You can also create your own account with any email and password.

## Tech Stack

- PHP
- MariaDB
- Nginx
- Docker Compose
- Composer
- FastRoute
- Bootstrap 5
- Vanilla JavaScript

## Required Functionality Checklist

- CSS framework:
  Bootstrap 5 is loaded in `app/src/Views/layout/main.php`
- Sessions:
  `session_start()` is called in `app/public/index.php`, and login state is stored in `app/src/Framework/Auth.php`
- Security:
  parameterized queries are used in the repository classes, passwords are hashed in `app/src/Services/UserService.php`, and output is escaped throughout the view files
- MVC:
  front controller, routing, controllers, repositories, services, models, and views are separated into their own folders
- API:
  JSON endpoints are implemented in `app/src/Controllers/ApiController.php`
- JavaScript:
  booking availability and total price are updated using `fetch()` in `app/public/assets/app.js`
- Legal/accessibility documentation:
  see the GDPR and WCAG sections below

## Security

Security was one of the main points I focused on in this project. The most important measures are:

- Parameterized PDO queries in:
  - `app/src/Repositories/UserRepository.php`
  - `app/src/Repositories/CarRepository.php`
  - `app/src/Repositories/BookingRepository.php`
- Password hashing with `password_hash()` in:
  - `app/src/Services/UserService.php`
- Password verification with `password_verify()` in:
  - `app/src/Services/UserService.php`
- Server-side input validation in:
  - `app/src/Services/UserService.php`
  - `app/src/Services/CarService.php`
  - `app/src/Services/BookingService.php`
- Authentication and authorization checks in:
  - `app/src/Framework/Auth.php`
  - `app/src/Controllers/CarController.php`
  - `app/src/Controllers/BookingController.php`
  - `app/src/Controllers/AdminController.php`
- Escaped output with `htmlspecialchars()` throughout the view files in:
  - `app/src/Views/`
- File upload validation in:
  - `app/src/Services/CarService.php`
  - allowed MIME types are restricted to JPG, PNG, and WEBP
  - uploads are limited to 5 MB

## API

The project exposes two JSON API endpoints in `app/src/Controllers/ApiController.php`:

- `GET /api/cars`
- `GET /api/cars/{id}/availability`

These endpoints are used by the frontend for live availability checks.

The API returns JSON with an explicit status field and proper HTTP error codes for invalid input or missing cars.

## JavaScript / AJAX

JavaScript is used to improve the booking flow without refreshing the page.

Relevant files:

- `app/public/assets/app.js`
- `app/src/Views/cars/details.php`
- `app/src/Controllers/ApiController.php`

In the car details page, the booking form sends an AJAX request to the availability API and updates:

- availability status
- total booking price
- submit button state

This happens in:

- `app/public/assets/app.js`
- `app/src/Views/cars/details.php`
- `app/src/Controllers/ApiController.php`

## GDPR Compliance

GDPR was considered in a basic practical way for this assignment:

- Only necessary user and booking data is stored in `vroomroomdb.sql`
- Passwords are hashed using `password_hash()` in `app/src/Services/UserService.php`
- Admins can delete users and related data through:
  - `app/src/Controllers/AdminController.php`
  - `app/src/Repositories/UserRepository.php`
- Real payment information is not stored
- Deleting a user also removes related bookings because of foreign keys with `ON DELETE CASCADE` in `vroomroomdb.sql`
- Uploaded car images are limited to listing images only and are stored separately from user account data

## WCAG Compliance

For accessibility, I paid attention to the basics that were covered in class:

- Semantic HTML is used in the view files in `app/src/Views/`
- Forms include visible labels in:
  - `app/src/Views/auth/login.php`
  - `app/src/Views/auth/register.php`
  - `app/src/Views/cars/create.php`
  - `app/src/Views/cars/edit.php`
  - `app/src/Views/cars/details.php`
- Car images include alt text in:
  - `app/src/Views/cars/list.php`
  - `app/src/Views/cars/myCars.php`
  - `app/src/Views/cars/details.php`
  - `app/src/Views/cars/edit.php`
- Bootstrap styling and visible focus styles are used in:
  - `app/src/Views/layout/main.php`
  - `app/public/assets/css/app.css`
- Responsive layout is implemented with Bootstrap grid classes in:
  - `app/src/Views/home/index.php`
  - `app/src/Views/cars/list.php`
  - `app/src/Views/cars/details.php`
  - `app/src/Views/bookings/myBookings.php`
- Live booking feedback is announced in the booking form area in:
  - `app/src/Views/cars/details.php`

## Run the Project

```bash
docker compose up --build
```

If you previously started the project with an older MySQL configuration, reset the containers and database volume first:

```bash
docker compose down -v
docker compose up --build
```

Then open:

- App: [http://localhost](http://localhost)
- phpMyAdmin: [http://localhost:8080](http://localhost:8080)

phpMyAdmin login:

- Username: `root`
- Password: `secret123`

On first startup, the database schema and seed data are imported automatically from `vroomroomdb.sql`.

## Manual Testing

I manually tested the main user flows in the browser:

- Registration:
  creating a new account redirects the user to the homepage and starts a logged-in session
- Login:
  valid credentials log the user in, invalid credentials show an error message
- Role-based access:
  guests cannot book cars, owners can create and manage their own cars, admins can access `/admin/users`
- Car CRUD:
  owners can create a car, edit it, view the updated details, and delete it again
- Booking flow:
  a logged-in user can select dates and create a booking from the car details page
- Booking overlap prevention:
  selecting dates that overlap an existing confirmed booking shows that the car is not available
- Booking cancellation:
  a user can cancel their own booking from `/myBookings`
- API:
  `/api/cars` returns JSON and `/api/cars/{id}/availability` returns availability data for the selected dates

## Automated Testing

The project also includes lightweight automated tests for key business rules and session behavior:

- `app/tests/AuthServiceTest.php`
- `app/tests/AuthorizationTest.php`
- `app/tests/BookingServiceTest.php`

Run them with:

```bash
cd app
composer test
```

These tests cover:

- password hashing during registration
- invalid role fallback during registration
- login rejection for incorrect passwords
- session login/logout behavior
- role checks for guest and owner users
- booking overlap validation
- inclusive booking price calculation
