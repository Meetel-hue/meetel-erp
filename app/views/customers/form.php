<?php $isEdit = !empty($customer); ?>
<h3 class="mb-3"><?= $isEdit ? 'Edit Customer' : 'Add Customer' ?></h3>

<form method="POST" action="<?= $isEdit ? url('/customers/' . $customer['id']) : url('/customers') ?>">
    <?= csrf_field() ?>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-bold">Customer Type</div>
        <div class="card-body">
            <div class="btn-group" role="group">
                <?php $type = $customer['customer_type'] ?? 'retail'; ?>
                <input type="radio" class="btn-check" name="customer_type" id="type_corporate" value="corporate" <?= $type === 'corporate' ? 'checked' : '' ?>>
                <label class="btn btn-outline-primary" for="type_corporate">Corporate</label>

                <input type="radio" class="btn-check" name="customer_type" id="type_retail" value="retail" <?= $type === 'retail' ? 'checked' : '' ?>>
                <label class="btn btn-outline-primary" for="type_retail">Retail</label>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-bold">Customer Information</div>
        <div class="card-body row g-3">
            <?php if ($isEdit): ?>
            <div class="col-md-3">
                <label class="form-label">Customer Code</label>
                <input type="text" class="form-control" value="<?= e($customer['customer_code'] ?? '') ?>" readonly>
            </div>
            <?php endif; ?>
            <div class="col-md-<?= $isEdit ? '4' : '6' ?>">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" value="<?= e($customer['company_name'] ?? '') ?>">
            </div>
            <div class="col-md-<?= $isEdit ? '5' : '6' ?>">
                <label class="form-label">Outlet Name</label>
                <input type="text" name="outlet_name" class="form-control" value="<?= e($customer['outlet_name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                <input type="text" name="customer_name" class="form-control" value="<?= e($customer['customer_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Owner Name</label>
                <input type="text" name="owner_name" class="form-control" value="<?= e($customer['owner_name'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">GST</label>
                <input type="text" name="gst" class="form-control" value="<?= e($customer['gst'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">PAN</label>
                <input type="text" name="pan" class="form-control" value="<?= e($customer['pan'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Business Category</label>
                <input type="text" name="business_category" class="form-control" value="<?= e($customer['business_category'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= e($customer['phone'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Mobile</label>
                <input type="text" name="mobile" class="form-control" value="<?= e($customer['mobile'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Alternate Mobile</label>
                <input type="text" name="alternate_mobile" class="form-control" value="<?= e($customer['alternate_mobile'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control" value="<?= e($customer['whatsapp'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($customer['email'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Territory</label>
                <input type="text" name="territory" class="form-control" value="<?= e($customer['territory'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?= e($customer['address'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Area</label>
                <input type="text" name="area" class="form-control" value="<?= e($customer['area'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?= e($customer['city'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">District</label>
                <input type="text" name="district" class="form-control" value="<?= e($customer['district'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" value="<?= e($customer['state'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Pincode</label>
                <input type="text" name="pincode" class="form-control" value="<?= e($customer['pincode'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Source</label>
                <input type="text" name="source" class="form-control" placeholder="Referral, Website, Cold Call..." value="<?= e($customer['source'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Latitude</label>
                <input type="text" name="latitude" id="latitude" class="form-control" value="<?= e($customer['latitude'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Longitude</label>
                <input type="text" name="longitude" id="longitude" class="form-control" value="<?= e($customer['longitude'] ?? '') ?>">
            </div>
            <div class="col-12">
                <button type="button" id="useMyLocationBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-location-crosshairs"></i> Use My Current Location
                </button>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Customer</button>
    <a href="<?= url('/customers') ?>" class="btn btn-outline-secondary">Cancel</a>
</form>

<?php $inlineScript = "
document.getElementById('useMyLocationBtn').addEventListener('click', function () {
    if (!navigator.geolocation) { alert('Geolocation is not supported by this browser.'); return; }
    navigator.geolocation.getCurrentPosition(function (pos) {
        document.getElementById('latitude').value = pos.coords.latitude;
        document.getElementById('longitude').value = pos.coords.longitude;
    }, function () { alert('Unable to fetch location.'); });
});
"; ?>
