<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm login-card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-building fa-2x text-primary"></i>
                    <h4 class="fw-bold mt-2 mb-0"><?= e($config['app_name']) ?></h4>
                    <p class="text-muted small">CRM + Sales</p>
                </div>

                <?php require __DIR__ . '/../partials/alerts.php'; ?>

                <form method="POST" action="<?= url('/login') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Username or Email</label>
                        <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </button>
                </form>
                <p class="text-muted small text-center mt-3 mb-0">
                    Demo: <code>admin</code> / <code>password</code>
                </p>
            </div>
        </div>
    </div>
</div>
