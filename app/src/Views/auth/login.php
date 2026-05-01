<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="card border-0 shadow-soft">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 fw-bold page-title mb-1">Login</h1>
                <div class="text-secondary mb-4">Sign in to continue.</div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger mb-4"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="/login" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input
                            class="form-control"
                            type="email"
                            id="email"
                            name="email"
                            value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input
                            class="form-control"
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button class="btn btn-primary btn-lg w-100" type="submit">Login</button>

                    <div class="text-center mt-3">
                        <span class="text-secondary">No account?</span>
                        <a href="/register" class="text-decoration-none">Create one</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>