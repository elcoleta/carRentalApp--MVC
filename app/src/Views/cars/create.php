<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold page-title mb-1">Add car</h1>
        <div class="text-secondary">Create a new car listing.</div>
    </div>
    <a class="btn btn-outline-secondary" href="/cars">Back</a>
</div>

<?php $old = $old ?? []; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/cars/create" enctype="multipart/form-data" class="card border-0 shadow-soft">
    <div class="card-body p-4 p-md-5">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="brand">Brand</label>
                <input class="form-control" id="brand" name="brand" value="<?= htmlspecialchars($old['brand'] ?? '') ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="model">Model</label>
                <input class="form-control" id="model" name="model" value="<?= htmlspecialchars($old['model'] ?? '') ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="price_per_day">Price per day (€)</label>
                <input class="form-control" id="price_per_day" name="price_per_day" type="number" step="0.01" min="0.01"
                       value="<?= htmlspecialchars($old['price_per_day'] ?? '') ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="image">Image (optional)</label>
                <input class="form-control" id="image" type="file" name="image" accept="image/*">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-outline-secondary" href="/cars">Cancel</a>
        </div>
    </div>
</form>
