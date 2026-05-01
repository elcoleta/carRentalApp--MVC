<?php use App\Framework\Auth; ?>
<?php use App\Framework\Roles; ?>

<div class="card border-0 shadow-soft overflow-hidden">
    <div class="row g-0 align-items-stretch">
        <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center">
            <div class="mb-3">
                <span class="badge text-bg-primary rounded-pill px-3 py-2">VroomRoom</span>
            </div>

            <h1 class="display-6 fw-bold page-title mb-3">Rent a car. Simple and fast.</h1>
            <p class="text-secondary fs-5 mb-4">
                Browse trusted listings, pick your dates, and confirm your booking in minutes.
            </p>

            <div class="d-flex gap-2 flex-wrap">
                <a href="/cars" class="btn btn-primary btn-lg px-4">Browse cars</a>

                <?php if (Auth::isLoggedIn()): ?>
                    <a href="/myBookings" class="btn btn-outline-secondary btn-lg px-4">My bookings</a>
                <?php endif; ?>

                <?php if (Auth::hasRole([Roles::OWNER, Roles::ADMIN])): ?>
                    <a href="/cars/create" class="btn btn-dark btn-lg px-4">
                        List a car
                    </a>
                <?php endif; ?>
            </div>

            <div class="mt-4 text-secondary small">
                Choose a car → pick dates → confirm.
            </div>
        </div>

        <div class="col-lg-6 position-relative" style="min-height: 320px;">
            <div
                class="w-100 h-100"
                style="
                    background-image:
                      linear-gradient(90deg, rgba(246,247,251,1) 0%, rgba(246,247,251,0.55) 45%, rgba(0,0,0,0.15) 100%),
                      url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=80');
                    background-size: cover;
                    background-position: center;
                ">
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-3">

    <div class="col-md-4">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body p-4">
                <div class="fw-semibold mb-1">Trusted community</div>
                <div class="text-secondary">Over 200,000 people have already used VroomRoom</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body p-4">
                <div class="fw-semibold mb-1">Fast booking</div>
                <div class="text-secondary">Instant booking and ready to go.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body p-4">
                <div class="fw-semibold mb-1">Transparent pricing</div>
                <div class="text-secondary">Over 10,000 cars on our platform.</div>
            </div>
        </div>
    </div>
</div>