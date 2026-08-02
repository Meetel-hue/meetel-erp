<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Import Customers</h3>
    <a href="<?= url('/customers') ?>" class="btn btn-outline-secondary btn-sm">Back to Customers</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Upload File</div>
            <div class="card-body">
                <form method="POST" action="<?= url('/customers/import') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Excel (.xlsx) or CSV file</label>
                        <input type="file" name="file" accept=".xlsx,.csv" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">If a row matches an existing customer (by Customer Code or Mobile)</label>
                        <select name="duplicate_strategy" class="form-select">
                            <option value="update">Update the existing customer</option>
                            <option value="skip">Skip the row</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-file-import"></i> Import</button>
                    <a href="<?= url('/customers/import/template') ?>" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-download"></i> Download Sample Template
                    </a>
                </form>
                <p class="text-muted small mt-3 mb-0">
                    Expected columns: Customer Code, Company Name, Outlet Name, Owner Name, Mobile Number,
                    Alternate Mobile, WhatsApp Number, Email, GST Number, Address, Area, City, District,
                    State, Pincode, Customer Type, Sales Territory, Last Order Date, Last Order Amount,
                    Average Order Cycle, Customer Status. Column order doesn't matter — headers are matched
                    by name (case-insensitive).
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Recent Imports</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>File</th><th>Total</th><th>Imported</th><th>Updated</th><th>Skipped</th><th>Failed</th><th>By</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentImports as $log): ?>
                        <tr>
                            <td class="small"><?= e($log['filename']) ?></td>
                            <td><?= (int) $log['total_rows'] ?></td>
                            <td class="text-success"><?= (int) $log['imported_count'] ?></td>
                            <td class="text-primary"><?= (int) $log['updated_count'] ?></td>
                            <td class="text-secondary"><?= (int) $log['skipped_count'] ?></td>
                            <td class="text-danger"><?= (int) $log['failed_count'] ?></td>
                            <td class="small"><?= e($log['imported_by_name'] ?? '-') ?></td>
                            <td class="small"><?= format_date($log['created_at'], 'd-M-Y H:i') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentImports)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-3">No imports yet</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
