<?php use App\Framework\Auth; ?>
<?php use App\Framework\Roles; ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'VroomRoom') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body class="app-shell">

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container py-2">
        <a class="navbar-brand fw-bold" href="/">
            <span class="brand-dot"></span> VroomRoom
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-2">
                <a class="nav-link px-3 nav-pill" href="/cars">Cars</a>

                <?php if (Auth::isLoggedIn()): ?>
                    <a class="nav-link px-3 nav-pill" href="/myBookings">My bookings</a>
                <?php endif; ?>

                <?php if (Auth::hasRole([Roles::OWNER])): ?>
                    <a class="nav-link px-3 nav-pill" href="/my-cars">My cars</a>
                <?php endif; ?>

                <?php if (Auth::hasRole([Roles::ADMIN])): ?>
                    <a class="nav-link px-3 nav-pill" href="/my-cars">Car listings</a>
                    <a class="nav-link px-3 nav-pill" href="/admin/users">Manage users</a>
                <?php endif; ?>

                <?php if (!Auth::isLoggedIn()): ?>
                    <a class="btn btn-outline-primary ms-lg-2" href="/login">Login</a>
                    <a class="btn btn-primary" href="/register">Register</a>
                <?php else: ?>
                    <span class="badge text-bg-light border rounded-pill px-3 py-2 me-lg-2">
                        <?= htmlspecialchars(Auth::user()['name']) ?> · <?= htmlspecialchars(Auth::user()['role']) ?>
                    </span>

                    <form method="POST" action="/logout" class="d-inline">
                        <button class="btn btn-outline-danger" type="submit">Logout</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/app.js"></script>
</body>
</html>