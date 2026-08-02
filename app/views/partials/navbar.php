<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
    <div class="container-fluid">
        <button class="btn btn-link text-white d-lg-none" id="sidebarToggle" type="button">
            <i class="fa-solid fa-bars"></i>
        </button>
        <a class="navbar-brand fw-bold" href="<?= url('/dashboard') ?>">
            <i class="fa-solid fa-building"></i> Meetel ERP
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-link text-white position-relative" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-bell"></i>
                    <span id="notif-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end p-2" id="notif-list" style="min-width:280px;">
                    <li class="text-muted small px-2">No notifications</li>
                </ul>
            </div>
            <div class="dropdown">
                <button class="btn btn-link text-white dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user-circle"></i> <?= e(current_user()['name'] ?? '') ?>
                    <span class="badge bg-light text-dark ms-1"><?= e(status_label(current_user()['role_name'] ?? '')) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="POST" action="<?= url('/logout') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="dropdown-item">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
