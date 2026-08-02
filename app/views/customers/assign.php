<h3 class="mb-3">Assign Customer — <?= e($customer['company_name'] ?: $customer['customer_name']) ?></h3>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="<?= url('/customers/' . $customer['id'] . '/assign') ?>">
                    <?= csrf_field() ?>

                    <h6 class="fw-bold text-primary">Sales Team</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small">Primary Sales Executive</label>
                            <select name="sales_primary_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($salesExecutives as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (int) ($customer['sales_executive_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Secondary Sales Executive</label>
                            <select name="sales_secondary_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($salesExecutives as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (int) ($customer['sales_secondary_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Support Sales Executive</label>
                            <select name="sales_support_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($salesExecutives as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (int) ($customer['sales_support_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary">CRM Team</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small">Primary CRM Executive</label>
                            <select name="crm_primary_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($crmExecutives as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (int) ($customer['crm_executive_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Secondary CRM Executive</label>
                            <select name="crm_secondary_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($crmExecutives as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (int) ($customer['crm_secondary_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Backup CRM Executive</label>
                            <select name="crm_backup_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($crmExecutives as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= (int) ($customer['crm_backup_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reason for this assignment</label>
                        <input type="text" name="reason" class="form-control" placeholder="e.g. New Customer, Territory Change, Workload Balance">
                    </div>

                    <div class="alert alert-light border small">
                        Saving creates a new assignment record for both teams and keeps the
                        previous one in history below — nothing is overwritten or deleted.
                    </div>

                    <button type="submit" class="btn btn-primary">Save Assignment</button>
                    <a href="<?= url('/customers/' . $customer['id']) ?>" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Sales Assignment History</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Primary</th><th>Secondary</th><th>Support</th><th>By</th><th>Reason</th></tr></thead>
                    <tbody>
                    <?php foreach ($salesHistory as $h): ?>
                        <tr class="<?= $h['is_current'] ? 'table-success' : '' ?>">
                            <td><?= format_date($h['assigned_at'], 'd-M-Y') ?></td>
                            <td><?= e($h['primary_name'] ?? '-') ?></td>
                            <td><?= e($h['secondary_name'] ?? '-') ?></td>
                            <td><?= e($h['support_name'] ?? '-') ?></td>
                            <td><?= e($h['assigned_by_name'] ?? '-') ?></td>
                            <td class="small text-muted"><?= e($h['reason'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($salesHistory)): ?><tr><td colspan="6" class="text-muted text-center py-3">No sales assignment history yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">CRM Assignment History</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Primary</th><th>Secondary</th><th>Backup</th><th>By</th><th>Reason</th></tr></thead>
                    <tbody>
                    <?php foreach ($crmHistory as $h): ?>
                        <tr class="<?= $h['is_current'] ? 'table-success' : '' ?>">
                            <td><?= format_date($h['assigned_at'], 'd-M-Y') ?></td>
                            <td><?= e($h['primary_name'] ?? '-') ?></td>
                            <td><?= e($h['secondary_name'] ?? '-') ?></td>
                            <td><?= e($h['backup_name'] ?? '-') ?></td>
                            <td><?= e($h['assigned_by_name'] ?? '-') ?></td>
                            <td class="small text-muted"><?= e($h['reason'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($crmHistory)): ?><tr><td colspan="6" class="text-muted text-center py-3">No CRM assignment history yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
