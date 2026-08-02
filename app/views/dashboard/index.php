<h3 class="mb-3">Dashboard</h3>

<div class="row g-3 mb-3">
    <?php
    $cards = [
        ['label' => "Today's Orders", 'value' => $stats['today_orders'], 'icon' => 'fa-file-invoice-dollar', 'color' => 'primary'],
        ['label' => 'Pending Orders', 'value' => $stats['pending_orders'], 'icon' => 'fa-hourglass-half', 'color' => 'warning'],
        ['label' => "Today's Follow-ups", 'value' => $stats['today_followups'], 'icon' => 'fa-bell', 'color' => 'info'],
        ['label' => "Today's Visits", 'value' => $stats['today_visits'], 'icon' => 'fa-route', 'color' => 'success'],
        ['label' => "Today's Calls", 'value' => $stats['today_calls'], 'icon' => 'fa-phone', 'color' => 'secondary'],
        ['label' => "Today's Meetings", 'value' => $stats['today_meetings'], 'icon' => 'fa-people-arrows', 'color' => 'dark'],
    ];
    foreach ($cards as $c): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fa-solid <?= $c['icon'] ?> text-<?= $c['color'] ?>"></i>
                    <h4 class="mb-0 mt-2"><?= (int) $c['value'] ?></h4>
                    <small class="text-muted"><?= e($c['label']) ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <?php
    $ccards = [
        ['label' => 'Total Customers', 'value' => $customerCounts['total'], 'color' => 'primary'],
        ['label' => 'Corporate', 'value' => $customerCounts['corporate'], 'color' => 'info'],
        ['label' => 'Retail', 'value' => $customerCounts['retail'], 'color' => 'secondary'],
        ['label' => 'Assigned', 'value' => $customerCounts['assigned'], 'color' => 'success'],
        ['label' => 'Unassigned', 'value' => $customerCounts['unassigned'], 'color' => 'warning'],
        ['label' => 'Not Ordering', 'value' => $customerCounts['not_ordering_count'], 'color' => 'danger'],
    ];
    foreach ($ccards as $c): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-<?= $c['color'] ?>">
                <div class="card-body">
                    <h4 class="mb-0"><?= (int) $c['value'] ?></h4>
                    <small class="text-muted"><?= e($c['label']) ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Status Wise Customers</div>
            <div class="card-body"><canvas id="statusChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Flag Wise Customers (Gold / Green / Blue / Red)</div>
            <div class="card-body"><canvas id="flagChart" height="220"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Recent Orders</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Order No</th><th>Customer</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td><a href="<?= url('/orders/' . $o['id']) ?>"><?= e($o['order_no']) ?></a></td>
                            <td><?= e($o['company_name'] ?: $o['customer_name']) ?></td>
                            <td><?= format_date($o['order_date']) ?></td>
                            <td class="text-end">&#8377;<?= number_format((float) $o['total_amount'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No orders yet</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Today's Follow-ups</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Customer</th><th>Channel</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($dueFollowups as $f): ?>
                        <tr>
                            <td><a href="<?= url('/customers/' . $f['customer_id']) ?>"><?= e($f['company_name'] ?: $f['customer_name']) ?></a></td>
                            <td><?= e(ucfirst($f['channel'])) ?></td>
                            <td><?= format_date($f['followup_date']) ?></td>
                            <td><span class="badge <?= status_badge_class($f['customer_status']) ?>"><?= status_label($f['customer_status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($dueFollowups)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No follow-ups due today</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$statusLabels = array_map(fn($r) => status_label($r['status']), $statusCounts);
$statusData = array_map(fn($r) => (int) $r['total'], $statusCounts);
$flagLabels = array_map(fn($r) => ucfirst($r['flag']), $flagCounts);
$flagData = array_map(fn($r) => (int) $r['total'], $flagCounts);
$flagColorMap = ['Gold' => '#ffc107', 'Green' => '#198754', 'Blue' => '#0d6efd', 'Red' => '#dc3545'];
$flagColors = array_map(fn($l) => $flagColorMap[$l] ?? '#6c757d', $flagLabels);
$inlineScript = "
const statusCtx = document.getElementById('statusChart');
new Chart(statusCtx, { type: 'bar', data: { labels: " . json_encode($statusLabels) . ", datasets: [{ label: 'Customers', data: " . json_encode($statusData) . ", backgroundColor: '#0d6efd' }] }, options: { plugins: { legend: { display: false } } } });

const flagCtx = document.getElementById('flagChart');
new Chart(flagCtx, { type: 'doughnut', data: { labels: " . json_encode($flagLabels) . ", datasets: [{ data: " . json_encode($flagData) . ", backgroundColor: " . json_encode($flagColors) . " }] } });
";
?>
