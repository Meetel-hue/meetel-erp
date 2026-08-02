<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Customers</h3>
    <?php if (has_role(['super_admin', 'admin', 'sales_manager', 'crm_manager'])): ?>
    <div>
        <a href="<?= url('/customers/import') ?>" class="btn btn-outline-primary">
            <i class="fa-solid fa-file-import"></i> Import
        </a>
        <a href="<?= url('/customers/create') ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add Customer
        </a>
    </div>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="<?= url('/customers') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Search</label>
                <input type="text" name="q" class="form-control" placeholder="Name, company, mobile, email" value="<?= e($filters['q']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <?php foreach (\App\Models\Customer::STATUSES as $s): ?>
                        <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= status_label($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Flag</label>
                <select name="flag" class="form-select">
                    <option value="">All</option>
                    <?php foreach (\App\Models\Customer::FLAGS as $f): ?>
                        <option value="<?= $f ?>" <?= $filters['flag'] === $f ? 'selected' : '' ?>><?= ucfirst($f) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Type</label>
                <select name="customer_type" class="form-select">
                    <option value="">All</option>
                    <option value="corporate" <?= $filters['customer_type'] === 'corporate' ? 'selected' : '' ?>>Corporate</option>
                    <option value="retail" <?= $filters['customer_type'] === 'retail' ? 'selected' : '' ?>>Retail</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">City</label>
                <input type="text" name="city" class="form-control" value="<?= e($filters['city']) ?>">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Customer</th>
                <th>Type</th>
                <th>Mobile</th>
                <th>City</th>
                <th>Status</th>
                <th>Flag</th>
                <th>Sales Exec</th>
                <th>CRM Exec</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td>
                        <a href="<?= url('/customers/' . $c['id']) ?>" class="fw-semibold text-decoration-none">
                            <?= e($c['company_name'] ?: $c['customer_name']) ?>
                        </a>
                        <?php if ($c['company_name']): ?><div class="small text-muted"><?= e($c['customer_name']) ?></div><?php endif; ?>
                    </td>
                    <td><?= e(ucfirst($c['customer_type'])) ?></td>
                    <td><?= e($c['mobile']) ?></td>
                    <td><?= e($c['city']) ?></td>
                    <td><span class="badge <?= status_badge_class($c['status']) ?>"><?= status_label($c['status']) ?></span></td>
                    <td><span class="badge <?= flag_badge_class($c['flag']) ?>"><?= ucfirst($c['flag']) ?></span></td>
                    <td><?= e($c['sales_executive_name'] ?? '-') ?></td>
                    <td><?= e($c['crm_executive_name'] ?? '-') ?></td>
                    <td class="text-end">
                        <a href="<?= url('/customers/' . $c['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
                        <?php if (has_role(['super_admin', 'admin', 'sales_manager', 'crm_manager'])): ?>
                        <a href="<?= url('/customers/' . $c['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                        <a href="<?= url('/customers/' . $c['id'] . '/assign') ?>" class="btn btn-sm btn-outline-info"><i class="fa-solid fa-user-plus"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($customers)): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No customers found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$totalPages = (int) ceil($total / $perPage);
if ($totalPages > 1):
    $qs = $_GET;
?>
<nav class="mt-3">
    <ul class="pagination justify-content-center">
        <?php for ($p = 1; $p <= $totalPages; $p++): $qs['page'] = $p; ?>
            <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query($qs) ?>"><?= $p ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
