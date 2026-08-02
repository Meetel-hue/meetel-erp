<h3 class="mb-3">Import Summary — <?= e($filename) ?></h3>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body"><h4><?= (int) $summary['total'] ?></h4><small class="text-muted">Total Rows</small></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success"><div class="card-body"><h4><?= (int) $summary['imported'] ?></h4><small class="text-muted">Imported (New)</small></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary"><div class="card-body"><h4><?= (int) $summary['updated'] ?></h4><small class="text-muted">Updated</small></div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-secondary"><div class="card-body"><h4><?= (int) $summary['skipped'] ?></h4><small class="text-muted">Skipped</small></div></div>
    </div>
</div>

<?php if (!empty($summary['failed'])): ?>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white fw-bold text-danger">Failed Records (<?= count($summary['failed']) ?>)</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Row</th><th>Reason</th></tr></thead>
            <tbody>
            <?php foreach ($summary['failed'] as $f): ?>
                <tr><td><?= (int) $f['row'] ?></td><td class="text-danger"><?= e($f['reason']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <div class="alert alert-success">All rows processed successfully — no failures.</div>
<?php endif; ?>

<a href="<?= url('/customers/import') ?>" class="btn btn-outline-secondary">Import Another File</a>
<a href="<?= url('/customers') ?>" class="btn btn-primary">View Customers</a>
