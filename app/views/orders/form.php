<h3 class="mb-3">New Order</h3>

<form method="POST" action="<?= url('/orders') ?>">
    <?= csrf_field() ?>
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Customer <span class="text-danger">*</span></label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $preselectedCustomerId === (int) $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['company_name'] ?: $c['customer_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Order Date</label>
                <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Remarks</label>
                <input type="text" name="remarks" class="form-control">
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
            Order Items
            <button type="button" id="addItemRow" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-plus"></i> Add Item</button>
        </div>
        <div class="card-body">
            <table class="table" id="itemsTable">
                <thead><tr><th>Item Name</th><th style="width:120px;">Qty</th><th style="width:150px;">Rate</th><th style="width:40px;"></th></tr></thead>
                <tbody>
                    <tr>
                        <td><input type="text" name="item_name[]" class="form-control"></td>
                        <td><input type="number" step="0.01" name="quantity[]" class="form-control" value="1"></td>
                        <td><input type="number" step="0.01" name="rate[]" class="form-control" value="0"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger removeItemRow"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Place Order</button>
    <a href="<?= url('/orders') ?>" class="btn btn-outline-secondary">Cancel</a>
</form>

<?php $inlineScript = "
document.getElementById('addItemRow').addEventListener('click', function () {
    var tbody = document.querySelector('#itemsTable tbody');
    var row = tbody.rows[0].cloneNode(true);
    row.querySelectorAll('input').forEach(function (i) { i.value = i.type === 'number' ? (i.name === 'quantity[]' ? 1 : 0) : ''; });
    tbody.appendChild(row);
});
document.querySelector('#itemsTable tbody').addEventListener('click', function (e) {
    var btn = e.target.closest('.removeItemRow');
    if (!btn) return;
    var tbody = document.querySelector('#itemsTable tbody');
    if (tbody.rows.length > 1) btn.closest('tr').remove();
});
"; ?>
