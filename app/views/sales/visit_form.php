<h3 class="mb-3">Plan Visit</h3>

<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="<?= url('/sales/visits') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= e($c['company_name'] ?: $c['customer_name']) ?> — <?= e($c['city']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Visit</button>
            <a href="<?= url('/sales/visits') ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
