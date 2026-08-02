<h3 class="mb-3">Follow-ups Due</h3>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Customer</th><th>Channel</th><th>Due Date</th><th>Remarks</th><th style="width:280px;"></th></tr></thead>
            <tbody>
            <?php foreach ($followups as $f): ?>
                <tr>
                    <td><a href="<?= url('/customers/' . $f['customer_id']) ?>"><?= e($f['company_name'] ?: $f['customer_name']) ?></a></td>
                    <td><?= e(ucfirst($f['channel'])) ?></td>
                    <td><?= format_date($f['followup_date']) ?></td>
                    <td class="small text-muted"><?= e($f['remarks']) ?></td>
                    <td>
                        <form method="POST" action="<?= url('/crm/followups/' . $f['id'] . '/complete') ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="remarks" value="Completed">
                            <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i> Complete</button>
                        </form>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#reschedule-<?= $f['id'] ?>">
                            <i class="fa-solid fa-calendar"></i> Reschedule
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="reschedule-<?= $f['id'] ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="<?= url('/crm/followups/' . $f['id'] . '/reschedule') ?>">
                                <?= csrf_field() ?>
                                <div class="modal-header"><h5 class="modal-title">Reschedule Follow-up</h5></div>
                                <div class="modal-body">
                                    <label class="form-label">New Date</label>
                                    <input type="date" name="followup_date" class="form-control mb-2" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                                    <label class="form-label">Remarks</label>
                                    <textarea name="remarks" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($followups)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No follow-ups due</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
