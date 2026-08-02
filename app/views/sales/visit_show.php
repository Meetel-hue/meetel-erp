<h3 class="mb-3">Visit — <?= e($visit['company_name'] ?: $visit['customer_name']) ?></h3>
<p class="text-muted"><?= e($visit['address']) ?>, <?= e($visit['city']) ?></p>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">GPS Check-in / Check-out</div>
            <div class="card-body">
                <?php if (!$visit['checkin_time']): ?>
                    <form method="POST" action="<?= url('/sales/visits/' . $visit['id'] . '/checkin') ?>" id="checkinForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="latitude" id="checkin_lat">
                        <input type="hidden" name="longitude" id="checkin_lng">
                        <button type="button" id="checkinBtn" class="btn btn-success w-100">
                            <i class="fa-solid fa-location-dot"></i> Check-in Now
                        </button>
                        <div id="checkinStatus" class="small text-muted mt-2"></div>
                    </form>
                <?php else: ?>
                    <p class="mb-1"><strong>Checked in:</strong> <?= format_date($visit['checkin_time'], 'd-M-Y H:i') ?></p>
                    <p class="mb-1 small text-muted">Lat/Lng: <?= e($visit['checkin_lat']) ?>, <?= e($visit['checkin_lng']) ?></p>
                <?php endif; ?>

                <?php if ($visit['checkin_time'] && !$visit['checkout_time']): ?>
                    <hr>
                    <form method="POST" action="<?= url('/sales/visits/' . $visit['id'] . '/checkout') ?>" enctype="multipart/form-data" id="checkoutForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="latitude" id="checkout_lat">
                        <input type="hidden" name="longitude" id="checkout_lng">

                        <div class="mb-2">
                            <label class="form-label">Visit Status</label>
                            <select name="visit_status" class="form-select" required>
                                <option value="visited">Visited</option>
                                <option value="follow_up">Follow Up</option>
                                <option value="ordered">Ordered</option>
                                <option value="difficult_client">Difficult Client</option>
                                <option value="dormant">Dormant</option>
                                <option value="na">NA</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Meeting Notes</label>
                            <textarea name="meeting_notes" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Customer Photo</label>
                            <input type="file" name="customer_photo" accept="image/*" capture="environment" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Shop Photo</label>
                            <input type="file" name="shop_photo" accept="image/*" capture="environment" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Business Card</label>
                            <input type="file" name="business_card" accept="image/*" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Document Upload</label>
                            <input type="file" name="document_upload" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Voice Note</label>
                            <input type="file" name="voice_note" accept="audio/*" class="form-control form-control-sm">
                        </div>
                        <button type="button" id="checkoutBtn" class="btn btn-danger w-100">
                            <i class="fa-solid fa-location-dot"></i> Check-out Now
                        </button>
                        <div id="checkoutStatus" class="small text-muted mt-2"></div>
                    </form>
                <?php endif; ?>

                <?php if ($visit['checkout_time']): ?>
                    <p class="mb-1"><strong>Checked out:</strong> <?= format_date($visit['checkout_time'], 'd-M-Y H:i') ?></p>
                    <p class="mb-1 small text-muted">Distance travelled: <?= $visit['distance_km'] !== null ? $visit['distance_km'] . ' km' : '-' ?></p>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge <?= status_badge_class($visit['visit_status']) ?>"><?= status_label($visit['visit_status']) ?></span></p>
                    <?php if ($visit['meeting_notes']): ?><p class="mb-0"><strong>Notes:</strong> <?= e($visit['meeting_notes']) ?></p><?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Map</div>
            <div id="visitMap" style="height:320px;"></div>
        </div>
    </div>
</div>

<?php
$custLat = $visit['customer_lat'] ?: 20.5937;
$custLng = $visit['customer_lng'] ?: 78.9629;
$inlineScript = "
var map = L.map('visitMap').setView([" . (float) $custLat . ", " . (float) $custLng . "], " . ($visit['customer_lat'] ? 14 : 5) . ");
L.tileLayer(window.MAP_TILE_URL, { attribution: window.MAP_ATTRIBUTION, maxZoom: 19 }).addTo(map);
" . ($visit['customer_lat'] ? "L.marker([" . (float) $custLat . ", " . (float) $custLng . "]).addTo(map).bindPopup('Customer location');" : "") . "
" . ($visit['checkin_lat'] ? "L.marker([" . (float) $visit['checkin_lat'] . ", " . (float) $visit['checkin_lng'] . "], {opacity:0.8}).addTo(map).bindPopup('Check-in point');" : "") . "

function captureLocation(latField, lngField, statusEl, formEl) {
    if (!navigator.geolocation) { document.getElementById(statusEl).textContent = 'Geolocation not supported.'; return; }
    document.getElementById(statusEl).textContent = 'Fetching GPS location...';
    navigator.geolocation.getCurrentPosition(function (pos) {
        document.getElementById(latField).value = pos.coords.latitude;
        document.getElementById(lngField).value = pos.coords.longitude;
        document.getElementById(statusEl).textContent = 'Location captured. Submitting...';
        document.getElementById(formEl).submit();
    }, function () {
        document.getElementById(statusEl).textContent = 'Unable to fetch GPS location. Please allow location access.';
    }, { enableHighAccuracy: true, timeout: 10000 });
}

var checkinBtn = document.getElementById('checkinBtn');
if (checkinBtn) checkinBtn.addEventListener('click', function () { captureLocation('checkin_lat', 'checkin_lng', 'checkinStatus', 'checkinForm'); });

var checkoutBtn = document.getElementById('checkoutBtn');
if (checkoutBtn) checkoutBtn.addEventListener('click', function () { captureLocation('checkout_lat', 'checkout_lng', 'checkoutStatus', 'checkoutForm'); });
";
?>
