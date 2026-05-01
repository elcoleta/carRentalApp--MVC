<?php use App\Framework\Auth; ?>

<?php $old = $old ?? []; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (!$car): ?>
    <div class="card border-0 shadow-soft">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 fw-bold page-title mb-2">Car not found</h1>
            <p class="text-secondary mb-4">This car may have been removed.</p>
            <a class="btn btn-outline-secondary" href="/cars">Back to cars</a>
        </div>
    </div>
<?php else: ?>

    <?php $today = date('Y-m-d'); ?>
    <?php $ownerName = trim((string)($car->ownerName ?? '')); ?>

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold page-title mb-1">
                <?= htmlspecialchars($car->brand) ?> <?= htmlspecialchars($car->model) ?>
            </h1>

            <?php if ($ownerName !== ''): ?>
                <div class="text-secondary">Owner: <?= htmlspecialchars($ownerName) ?></div>
            <?php endif; ?>
        </div>

        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="/cars">Back</a>

            <?php if (!empty($canManage)): ?>
                <a class="btn btn-outline-primary" href="/cars/<?= htmlspecialchars((string)$car->id) ?>/edit">Edit</a>

                <form method="POST" action="/cars/<?= htmlspecialchars((string)$car->id) ?>/delete" class="d-inline">
                    <button class="btn btn-outline-danger" type="submit">Delete</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-7">

            <div class="card border-0 shadow-soft overflow-hidden mb-3">
                <?php if (!empty($car->imageUrl)): ?>
                    <img
                        src="<?= htmlspecialchars($car->imageUrl) ?>"
                        alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                        class="w-100"
                        style="height: 340px; object-fit: cover;"
                        loading="lazy"
                        referrerpolicy="no-referrer"
                        onerror="this.style.display='none'; this.closest('.card').querySelector('.img-fallback').classList.remove('d-none');"
                    >
                    <div class="img-fallback d-none p-4 bg-light">
                        <div class="text-secondary">Image unavailable</div>
                    </div>
                <?php else: ?>
                    <div class="p-4 bg-light">
                        <div class="text-secondary">No image</div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card border-0 shadow-soft">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Price per day</div>
                            <div class="fs-4 fw-bold">€<?= number_format((float)$car->pricePerDay, 2) ?></div>
                        </div>

                        <span class="badge text-bg-light border rounded-pill px-3 py-2">
                            Select dates to check
                        </span>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge text-bg-light border rounded-pill px-3 py-2">Free cancellation</span>
                        <span class="badge text-bg-light border rounded-pill px-3 py-2">Instant pickup</span>
                        <span class="badge text-bg-light border rounded-pill px-3 py-2">Simple booking</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-soft">
                <div class="card-body p-4 p-md-5">
                    <h2 class="h5 fw-bold mb-3">Book this car</h2>

                    <?php if (!Auth::isLoggedIn()): ?>
                        <div class="alert alert-info mb-3">
                            Please login to book.
                        </div>
                        <a class="btn btn-primary w-100" href="/login">Login</a>
                    <?php else: ?>
                        <form method="POST"
                              action="/cars/<?= htmlspecialchars((string)$car->id) ?>/book"
                              data-booking-form
                              data-car-id="<?= htmlspecialchars((string)$car->id) ?>"
                              data-price-per-day="<?= htmlspecialchars((string)$car->pricePerDay) ?>">

                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label" for="start_date">Start date</label>
                                    <input class="form-control" id="start_date" type="date" name="start_date"
                                           min="<?= htmlspecialchars($today) ?>"
                                           value="<?= htmlspecialchars($old['start_date'] ?? '') ?>" required>
                                </div>

                                <div class="col-6">
                                    <label class="form-label" for="end_date">End date</label>
                                    <input class="form-control" id="end_date" type="date" name="end_date"
                                           min="<?= htmlspecialchars($today) ?>"
                                           value="<?= htmlspecialchars($old['end_date'] ?? '') ?>" required>
                                </div>
                            </div>

                            <div class="mt-3" aria-live="polite">
                                <div data-availability-status></div>
                                <div data-total-price class="fw-semibold"></div>
                            </div>

                            <button class="btn btn-primary w-100 mt-3" type="submit" disabled>
                                Confirm booking
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>
