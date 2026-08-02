<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Today's Visits</h3>
    <a href="<?= url('/sales/visits/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Plan Visit</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Customer</th><th>City</th><th>Check-in</th><th>Check-out</th><th>Distance</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($visits as $v): ?>
                <tr>
                    <td><?= e($v['company_name'] ?: $v['customer_name']) ?></td>
                    <td><?= e($v['city']) ?></td>
                    <td><?= $v['checkin_time'] ? format_date($v['checkin_time'], 'H:i') : '-' ?></td>
                    <td><?= $v['checkout_time'] ? format_date($v['checkout_time'], 'H:i') : '-' ?></td>
                    <td><?= $v['distance_km'] !== null ? $v['distance_km'] . ' km' : '-' ?></td>
                    <td><span class="badge <?= status_badge_class($v['visit_status']) ?>"><?= status_label($v['visit_status']) ?></span></td>
                    <td><a href="<?= url('/sales/visits/' . $v['id']) ?>" class="btn btn-sm btn-outline-secondary">Open</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($visits)): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">No visits today</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
