<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isActive = fn(string $path) => str_starts_with($currentPath, url($path)) || str_starts_with($currentPath, $path) ? 'active' : '';
?>
<aside class="app-sidebar" id="appSidebar">
    <nav class="nav flex-column p-2">
        <a class="nav-link <?= $isActive('/dashboard') ?>" href="<?= url('/dashboard') ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a class="nav-link <?= $isActive('/customers') ?>" href="<?= url('/customers') ?>">
            <i class="fa-solid fa-users"></i> Customers
        </a>
        <?php if (has_role(['super_admin', 'admin', 'sales_manager', 'sales_executive'])): ?>
        <a class="nav-link <?= $isActive('/sales') ?>" href="<?= url('/sales') ?>">
            <i class="fa-solid fa-route"></i> Sales
        </a>
        <?php endif; ?>
        <?php if (has_role(['super_admin', 'admin', 'crm_manager', 'crm_executive'])): ?>
        <a class="nav-link <?= $isActive('/crm') ?>" href="<?= url('/crm') ?>">
            <i class="fa-solid fa-headset"></i> CRM
        </a>
        <?php endif; ?>
        <a class="nav-link <?= $isActive('/orders') ?>" href="<?= url('/orders') ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i> Orders
        </a>
        <a class="nav-link <?= $isActive('/reports') ?>" href="<?= url('/reports') ?>">
            <i class="fa-solid fa-chart-column"></i> Reports
        </a>
        <?php if (has_role(['super_admin', 'admin'])): ?>
        <a class="nav-link <?= $isActive('/users') ?>" href="<?= url('/users') ?>">
            <i class="fa-solid fa-user-gear"></i> Users
        </a>
        <?php endif; ?>
    </nav>
</aside>
