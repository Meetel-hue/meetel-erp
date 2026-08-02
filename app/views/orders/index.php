<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Orders</h3>
    <a href="<?= url('/orders/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New Order</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Order No</th><th>Customer</th><th>Date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><a href="<?= url('/orders/' . $o['id']) ?>"><?= e($o['order_no']) ?></a></td>
                    <td><?= e($o['company_name'] ?: $o['customer_name']) ?></td>
                    <td><?= format_date($o['order_date']) ?></td>
                    <td class="text-end">&#8377;<?= number_format((float) $o['total_amount'], 2) ?></td>
                    <td><span class="badge bg-success"><?= e(ucfirst($o['status'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No orders yet</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
