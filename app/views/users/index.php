<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Users</h3>
    <a href="<?= url('/users/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add User</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge bg-secondary"><?= status_label($u['role_name']) ?></span></td>
                    <td><span class="badge <?= $u['status'] === 'active' ? 'bg-success' : 'bg-dark' ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                    <td><a href="<?= url('/users/' . $u['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
