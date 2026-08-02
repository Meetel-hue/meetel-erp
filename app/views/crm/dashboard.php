<h3 class="mb-3">CRM Dashboard</h3>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body"><h4><?= count($newOrders) ?></h4><small class="text-muted">New Orders</small></div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body"><h4><?= count($todaysFollowups) ?></h4><small class="text-muted">Today's Follow-ups</small></div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body"><h4><?= count($todaysCalls) ?></h4><small class="text-muted">Today's Calls</small></div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                Today's Follow-ups <a href="<?= url('/crm/followups') ?>" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Customer</th><th>Channel</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($todaysFollowups, 0, 8) as $f): ?>
                        <tr>
                            <td><a href="<?= url('/customers/' . $f['customer_id']) ?>"><?= e($f['company_name'] ?: $f['customer_name']) ?></a></td>
                            <td><?= e(ucfirst($f['channel'])) ?></td>
                            <td><?= format_date($f['followup_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($todaysFollowups)): ?><tr><td colspan="3" class="text-muted text-center py-3">None due today</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                New Orders <a href="<?= url('/orders') ?>" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Order No</th><th>Customer</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                    <?php foreach ($newOrders as $o): ?>
                        <tr>
                            <td><a href="<?= url('/orders/' . $o['id']) ?>"><?= e($o['order_no']) ?></a></td>
                            <td><?= e($o['company_name'] ?: $o['customer_name']) ?></td>
                            <td class="text-end">&#8377;<?= number_format((float) $o['total_amount'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($newOrders)): ?><tr><td colspan="3" class="text-muted text-center py-3">No orders yet</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
