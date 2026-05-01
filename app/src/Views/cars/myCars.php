<?php use App\Framework\Auth; ?>
<?php use App\Framework\Roles; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold page-title mb-1"><?= htmlspecialchars($title ?? 'Car listings') ?></h1>
        <div class="text-secondary">
            <?= (Auth::user()['role'] ?? '') === Roles::ADMIN ? '' : 'Your listed cars.' ?>
        </div>
    </div>

    <?php if (Auth::hasRole([Roles::OWNER, Roles::ADMIN])): ?>
        <a class="btn btn-primary" href="/cars/create">Add car</a>
    <?php endif; ?>
</div>

<?php if (empty($cars)): ?>
    <div class="alert alert-info">
        <?= (Auth::user()['role'] ?? '') === Roles::ADMIN ? 'No cars found.' : 'You have not listed any cars yet.' ?>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($cars as $car): ?>
            <?php
                $img = trim((string)($car->imageUrl ?? ''));
                $imgOk = $img !== '';
                $ownerName = trim((string)($car->ownerName ?? ''));
            ?>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="/cars/<?= htmlspecialchars((string)$car->id) ?>" class="text-decoration-none text-dark">
                    <div class="card border-0 shadow-soft h-100 overflow-hidden">

                        <?php if ($imgOk): ?>
                            <img
                                src="<?= htmlspecialchars($img) ?>"
                                alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                                class="w-100"
                                style="height: 180px; object-fit: cover;"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                onerror="this.style.display='none'; this.closest('.card').querySelector('.img-fallback').classList.remove('d-none');"
                            >
                            <div class="img-fallback d-none p-3 bg-light">
                                <div class="text-secondary small">Image unavailable</div>
                            </div>
                        <?php else: ?>
                            <div class="w-100 bg-light" style="height: 180px;"></div>
                        <?php endif; ?>

                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="fw-semibold fs-5">
                                        <?= htmlspecialchars($car->brand) ?> <?= htmlspecialchars($car->model) ?>
                                    </div>

                                    <?php if ((Auth::user()['role'] ?? '') === Roles::ADMIN && $ownerName !== ''): ?>
                                        <div class="text-secondary small">
                                            Owner: <?= htmlspecialchars($ownerName) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <span class="badge text-bg-primary rounded-pill px-3 py-2">
                                    €<?= htmlspecialchars(number_format((float)$car->pricePerDay, 2)) ?>/day
                                </span>
                            </div>

                            <div class="mt-3 d-flex flex-wrap gap-2">
                                <span class="badge text-bg-light border rounded-pill px-3 py-2">Free cancellation</span>
                                <span class="badge text-bg-light border rounded-pill px-3 py-2">Instant pickup</span>
                            </div>

                            <div class="mt-4 d-flex justify-content-end">
                                <span class="btn btn-sm btn-outline-primary">
                                    View details →
                                </span>
                            </div>
                        </div>

                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>