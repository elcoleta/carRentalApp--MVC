<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold page-title mb-1">Edit car</h1>
        <div class="text-secondary">Update car information.</div>
    </div>
    <a class="btn btn-outline-secondary" href="/cars/<?= htmlspecialchars((string)$car->id) ?>">Back</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST"
      action="/cars/<?= htmlspecialchars((string)$car->id) ?>/edit"
      enctype="multipart/form-data"
      class="card border-0 shadow-soft">
    <div class="card-body p-4 p-md-5">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="brand">Brand</label>
                <input class="form-control" id="brand" name="brand" value="<?= htmlspecialchars($car->brand) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="model">Model</label>
                <input class="form-control" id="model" name="model" value="<?= htmlspecialchars($car->model) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="price_per_day">Price per day (€)</label>
                <input class="form-control" id="price_per_day" name="price_per_day" type="number" step="0.01" min="0.01"
                       value="<?= htmlspecialchars((string)$car->pricePerDay) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="image">Replace image (optional)</label>
                <input class="form-control" id="image" type="file" name="image" accept="image/*">
            </div>
        </div>

        <?php if (!empty($car->imageUrl)): ?>
            <div class="mt-4">
                <div class="text-secondary small mb-2">Current image</div>
                <img
                    src="<?= htmlspecialchars($car->imageUrl) ?>"
                    alt="Current car image"
                    style="width: 100%; max-width: 420px; height: 240px; object-fit: cover; border-radius: 16px;"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                >
            </div>
        <?php endif; ?>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save changes</button>
            <a class="btn btn-outline-secondary" href="/cars/<?= htmlspecialchars((string)$car->id) ?>">Cancel</a>
        </div>
    </div>
</form>
