<h3 class="mb-3">Call History</h3>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Log a Call</div>
            <div class="card-body">
                <form method="POST" action="<?= url('/crm/calls') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">-- Select --</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= e($c['company_name'] ?: $c['customer_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Next Follow-up Date (optional)</label>
                        <input type="date" name="next_followup_date" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-phone"></i> Log Call</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Customer</th><th>Remarks</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($calls as $c): ?>
                        <tr>
                            <td><a href="<?= url('/customers/' . $c['customer_id']) ?>"><?= e($c['company_name'] ?: $c['customer_name']) ?></a></td>
                            <td><?= e($c['description']) ?></td>
                            <td><?= format_date($c['created_at'], 'd-M-Y H:i') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($calls)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">No calls logged yet</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
