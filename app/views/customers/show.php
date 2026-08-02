<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <?php if (!empty($customer['customer_code'])): ?><div class="text-muted small"><?= e($customer['customer_code']) ?></div><?php endif; ?>
        <h3 class="mb-0"><?= e($customer['company_name'] ?: $customer['customer_name']) ?></h3>
        <?php if ($customer['company_name']): ?><div class="text-muted"><?= e($customer['customer_name']) ?><?= $customer['owner_name'] ? ' (Owner: ' . e($customer['owner_name']) . ')' : '' ?></div><?php endif; ?>
        <span class="badge <?= status_badge_class($customer['status']) ?>"><?= status_label($customer['status']) ?></span>
        <span class="badge <?= flag_badge_class($customer['flag']) ?>"><?= ucfirst($customer['flag']) ?></span>
        <span class="badge bg-light text-dark border"><?= e(ucfirst($customer['customer_type'])) ?></span>
    </div>
    <div>
        <?php if (has_role(['super_admin', 'admin', 'sales_manager', 'crm_manager'])): ?>
        <a href="<?= url('/customers/' . $customer['id'] . '/edit') ?>" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-pen"></i> Edit</a>
        <a href="<?= url('/customers/' . $customer['id'] . '/assign') ?>" class="btn btn-outline-info btn-sm"><i class="fa-solid fa-user-plus"></i> Assign</a>
        <?php endif; ?>
        <a href="<?= url('/orders/create?customer_id=' . $customer['id']) ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-plus"></i> New Order</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Contact & Details</div>
            <div class="card-body small">
                <p class="mb-1"><i class="fa-solid fa-phone text-muted"></i> <?= e($customer['phone'] ?: '-') ?></p>
                <p class="mb-1"><i class="fa-solid fa-mobile-screen text-muted"></i> <?= e($customer['mobile'] ?: '-') ?></p>
                <p class="mb-1"><i class="fa-brands fa-whatsapp text-muted"></i> <?= e($customer['whatsapp'] ?: '-') ?></p>
                <p class="mb-1"><i class="fa-solid fa-envelope text-muted"></i> <?= e($customer['email'] ?: '-') ?></p>
                <p class="mb-1"><i class="fa-solid fa-mobile-screen text-muted"></i> <?= e($customer['alternate_mobile'] ?: '-') ?> <span class="text-muted">(alternate)</span></p>
                <p class="mb-1"><i class="fa-solid fa-location-dot text-muted"></i> <?= e($customer['address']) ?>, <?= e($customer['area']) ?>, <?= e($customer['city']) ?>, <?= e($customer['district']) ?>, <?= e($customer['state']) ?> <?= e($customer['pincode']) ?></p>
                <hr>
                <p class="mb-1"><strong>GST:</strong> <?= e($customer['gst'] ?: '-') ?></p>
                <p class="mb-1"><strong>PAN:</strong> <?= e($customer['pan'] ?: '-') ?></p>
                <p class="mb-1"><strong>Category:</strong> <?= e($customer['business_category'] ?: '-') ?></p>
                <p class="mb-1"><strong>Source:</strong> <?= e($customer['source'] ?: '-') ?></p>
                <p class="mb-1"><strong>Territory:</strong> <?= e($customer['territory'] ?: '-') ?></p>
                <p class="mb-1"><strong>Avg Order Cycle:</strong> <?= $customer['avg_order_cycle_days'] ? $customer['avg_order_cycle_days'] . ' days' : '-' ?></p>
                <p class="mb-1"><strong>Last Order:</strong> <?= format_date($customer['last_order_date']) ?><?= $customer['last_order_amount'] ? ' — &#8377;' . number_format((float) $customer['last_order_amount'], 2) : '' ?></p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                Sales &amp; CRM Team
                <?php if (has_role(['super_admin', 'admin', 'sales_manager', 'crm_manager'])): ?>
                <a href="<?= url('/customers/' . $customer['id'] . '/assign') ?>" class="small">Manage</a>
                <?php endif; ?>
            </div>
            <div class="card-body small">
                <p class="mb-1 text-primary fw-bold">Sales</p>
                <p class="mb-1">Primary: <?= e($customer['sales_executive_name'] ?? 'Unassigned') ?></p>
                <p class="mb-1">Secondary: <?= e($customer['sales_secondary_name'] ?? '-') ?></p>
                <p class="mb-1">Support: <?= e($customer['sales_support_name'] ?? '-') ?></p>
                <hr>
                <p class="mb-1 text-primary fw-bold">CRM</p>
                <p class="mb-1">Primary: <?= e($customer['crm_executive_name'] ?? 'Unassigned') ?></p>
                <p class="mb-1">Secondary: <?= e($customer['crm_secondary_name'] ?? '-') ?></p>
                <p class="mb-1">Backup: <?= e($customer['crm_backup_name'] ?? '-') ?></p>
            </div>
        </div>

        <?php if ($customer['latitude'] && $customer['longitude']): ?>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Location</div>
            <div id="customerMap" style="height:220px;"></div>
        </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Update Status</div>
            <div class="card-body">
                <form method="POST" action="<?= url('/customers/' . $customer['id'] . '/status') ?>">
                    <?= csrf_field() ?>
                    <select name="status" class="form-select mb-2">
                        <?php foreach (\App\Models\Customer::STATUSES as $s): ?>
                            <option value="<?= $s ?>" <?= $customer['status'] === $s ? 'selected' : '' ?>><?= status_label($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <textarea name="remarks" class="form-control mb-2" placeholder="Remarks" rows="2"></textarea>
                    <button type="submit" class="btn btn-sm btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <ul class="nav nav-tabs" id="customerTabs">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-history">History</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-followups">Follow-ups</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-visits">Visits</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-orders">Orders</button></li>
        </ul>
        <div class="tab-content card border-0 border-top-0 shadow-sm p-3">
            <div class="tab-pane fade show active" id="tab-history">
                <ul class="list-group list-group-flush">
                    <?php foreach ($history as $h): ?>
                        <li class="list-group-item">
                            <span class="badge bg-light text-dark border"><?= e($h['event_type']) ?></span>
                            <?= e($h['description']) ?>
                            <div class="small text-muted"><?= e($h['created_by_name'] ?? 'System') ?> &middot; <?= format_date($h['created_at'], 'd-M-Y H:i') ?></div>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($history)): ?><li class="list-group-item text-muted">No history yet.</li><?php endif; ?>
                </ul>
            </div>
            <div class="tab-pane fade" id="tab-followups">
                <table class="table table-sm">
                    <thead><tr><th>Date</th><th>Channel</th><th>Status</th><th>Assigned To</th><th>Remarks</th></tr></thead>
                    <tbody>
                    <?php foreach ($followups as $f): ?>
                        <tr>
                            <td><?= format_date($f['followup_date']) ?></td>
                            <td><?= e(ucfirst($f['channel'])) ?></td>
                            <td><span class="badge bg-secondary"><?= e(ucfirst($f['status'])) ?></span></td>
                            <td><?= e($f['assigned_to_name'] ?? '-') ?></td>
                            <td><?= e($f['remarks']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($followups)): ?><tr><td colspan="5" class="text-muted">No follow-ups yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="tab-visits">
                <table class="table table-sm">
                    <thead><tr><th>Date</th><th>Executive</th><th>Status</th><th>Notes</th></tr></thead>
                    <tbody>
                    <?php foreach ($visits as $v): ?>
                        <tr>
                            <td><?= format_date($v['visit_date']) ?></td>
                            <td><?= e($v['executive_name']) ?></td>
                            <td><span class="badge <?= status_badge_class($v['visit_status']) ?>"><?= status_label($v['visit_status']) ?></span></td>
                            <td><?= e($v['meeting_notes']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($visits)): ?><tr><td colspan="4" class="text-muted">No visits yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="tab-orders">
                <table class="table table-sm">
                    <thead><tr><th>Order No</th><th>Date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><a href="<?= url('/orders/' . $o['id']) ?>"><?= e($o['order_no']) ?></a></td>
                            <td><?= format_date($o['order_date']) ?></td>
                            <td class="text-end">&#8377;<?= number_format((float) $o['total_amount'], 2) ?></td>
                            <td><span class="badge bg-success"><?= e(ucfirst($o['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?><tr><td colspan="4" class="text-muted">No orders yet.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if ($customer['latitude'] && $customer['longitude']): ?>
<?php $inlineScript = "
var map = L.map('customerMap').setView([" . (float) $customer['latitude'] . ", " . (float) $customer['longitude'] . "], 15);
L.tileLayer(window.MAP_TILE_URL, { attribution: window.MAP_ATTRIBUTION, maxZoom: 19 }).addTo(map);
L.marker([" . (float) $customer['latitude'] . ", " . (float) $customer['longitude'] . "]).addTo(map).bindPopup(" . json_encode($customer['company_name'] ?: $customer['customer_name']) . ");
"; ?>
<?php endif; ?>
