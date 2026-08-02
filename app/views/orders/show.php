<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Order <?= e($order['order_no']) ?></h3>
    <span class="badge bg-success fs-6"><?= e(ucfirst($order['status'])) ?></span>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <p class="mb-1"><strong>Customer:</strong> <a href="<?= url('/customers/' . $order['customer_id']) ?>"><?= e($order['company_name'] ?: $order['customer_name']) ?></a></p>
        <p class="mb-1"><strong>Order Date:</strong> <?= format_date($order['order_date']) ?></p>
        <p class="mb-1"><strong>Remarks:</strong> <?= e($order['remarks'] ?: '-') ?></p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Items</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Item</th><th class="text-end">Qty</th><th class="text-end">Rate</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
            <?php foreach ($items as $i): ?>
                <tr>
                    <td><?= e($i['item_name']) ?></td>
                    <td class="text-end"><?= rtrim(rtrim(number_format((float) $i['quantity'], 2), '0'), '.') ?></td>
                    <td class="text-end">&#8377;<?= number_format((float) $i['rate'], 2) ?></td>
                    <td class="text-end">&#8377;<?= number_format((float) $i['amount'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th colspan="3" class="text-end">Total</th><th class="text-end">&#8377;<?= number_format((float) $order['total_amount'], 2) ?></th></tr>
            </tfoot>
        </table>
    </div>
</div>
