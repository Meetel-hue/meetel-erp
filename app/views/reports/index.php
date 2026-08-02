<h3 class="mb-3">Reports</h3>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="<?= url('/reports') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Report Type</label>
                <select name="type" class="form-select">
                    <?php foreach ($types as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $type === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">From</label>
                <input type="date" name="from" class="form-control" value="<?= e($from) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To</label>
                <input type="date" name="to" class="form-control" value="<?= e($to) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-filter"></i> Run Report</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <?= e($types[$type]) ?>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <?php if (!empty($rows)): ?>
                <thead class="table-light">
                    <tr>
                        <?php foreach (array_keys($rows[0]) as $col): ?>
                            <th><?= e(ucwords(str_replace('_', ' ', $col))) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($row as $val): ?>
                            <td><?= e($val ?? '-') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            <?php endif; ?>
        </table>
        <?php if (empty($rows)): ?>
            <p class="text-center text-muted py-4 mb-0">No data for the selected filters.</p>
        <?php endif; ?>
    </div>
</div>
