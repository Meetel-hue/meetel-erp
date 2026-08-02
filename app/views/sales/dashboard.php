<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Sales Dashboard</h3>
    <a href="<?= url('/sales/visits/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Plan Visit</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h4><?= count($assignedCustomers) ?></h4>
                <small class="text-muted">Assigned Customers</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h4><?= count($todaysVisits) ?></h4>
                <small class="text-muted">Today's Visits</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <a href="<?= url('/sales/visits') ?>">View all visits <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white fw-bold">Today's Route / Visits</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Customer</th><th>City</th><th>Check-in</th><th>Check-out</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($todaysVisits as $v): ?>
                <tr>
                    <td><?= e($v['company_name'] ?: $v['customer_name']) ?></td>
                    <td><?= e($v['city']) ?></td>
                    <td><?= $v['checkin_time'] ? format_date($v['checkin_time'], 'H:i') : '-' ?></td>
                    <td><?= $v['checkout_time'] ? format_date($v['checkout_time'], 'H:i') : '-' ?></td>
                    <td><span class="badge <?= status_badge_class($v['visit_status']) ?>"><?= status_label($v['visit_status']) ?></span></td>
                    <td><a href="<?= url('/sales/visits/' . $v['id']) ?>" class="btn btn-sm btn-outline-secondary">Open</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($todaysVisits)): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">No visits planned today</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Assigned Customers</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Customer</th><th>City</th><th>Status</th><th>Flag</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($assignedCustomers as $c): ?>
                <tr>
                    <td><?= e($c['company_name'] ?: $c['customer_name']) ?></td>
                    <td><?= e($c['city']) ?></td>
                    <td><span class="badge <?= status_badge_class($c['status']) ?>"><?= status_label($c['status']) ?></span></td>
                    <td><span class="badge <?= flag_badge_class($c['flag']) ?>"><?= ucfirst($c['flag']) ?></span></td>
                    <td><a href="<?= url('/customers/' . $c['id']) ?>" class="btn btn-sm btn-outline-secondary">View</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($assignedCustomers)): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">No customers assigned yet</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
