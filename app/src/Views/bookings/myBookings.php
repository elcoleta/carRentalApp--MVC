<?php use App\Framework\Auth; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold page-title mb-1">My bookings</h1>
        <div class="text-secondary">View and manage your bookings.</div>
    </div>
    <a class="btn btn-outline-secondary" href="/cars">Browse cars</a>
</div>

<?php if (empty($bookings)): ?>
    <div class="card border-0 shadow-soft">
        <div class="card-body p-4 p-md-5">
            <div class="fw-semibold mb-1">No bookings yet</div>
            <div class="text-secondary mb-3">Choose a car and book a date range.</div>
            <a class="btn btn-primary" href="/cars">Browse cars</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($bookings as $b): ?>
            <?php
                $bookingId = (int)($b['id'] ?? 0);

                $status = (string)($b['status'] ?? 'confirmed');
                $isConfirmed = ($status === 'confirmed');

                $brand = (string)($b['brand'] ?? '');
                $model = (string)($b['model'] ?? '');
                $startDate = (string)($b['start_date'] ?? '');
                $endDate = (string)($b['end_date'] ?? '');
                $totalPrice = isset($b['total_price']) ? (float)$b['total_price'] : 0.0;

                $carLabel = trim($brand . ' ' . $model);
            ?>

            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-soft h-100">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-semibold">
                                    <?= htmlspecialchars($carLabel) ?>
                                </div>

                                <div class="text-secondary small">
                                    <?= htmlspecialchars($startDate) ?> → <?= htmlspecialchars($endDate) ?>
                                </div>
                            </div>

                            <div class="text-end">
                                <span class="badge text-bg-primary rounded-pill px-3 py-2">
                                    €<?= htmlspecialchars(number_format($totalPrice, 2)) ?>
                                </span>

                                <div class="mt-2">
                                    <?php if ($isConfirmed): ?>
                                        <span class="badge text-bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                            Confirmed
                                        </span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary rounded-pill px-3 py-2">
                                            Cancelled
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($isConfirmed && $bookingId > 0): ?>
                            <form method="POST"
                                  action="/bookings/<?= htmlspecialchars((string)$bookingId) ?>/cancel"
                                  class="mt-3">
                                <button class="btn btn-outline-danger btn-sm"
                                        type="submit"
                                        onclick="return confirm('Cancel this booking?');">
                                    Cancel booking
                                </button>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>