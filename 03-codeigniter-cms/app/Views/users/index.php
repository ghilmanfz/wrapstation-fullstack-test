<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Customers</h3>
    <a href="<?= site_url('users/new') ?>" class="btn btn-primary">+ Add Customer</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped align-middle table-datatable" style="width:100%">
            <thead class="table-dark"><tr><th>#</th><th>Name</th><th class="text-end no-sort">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= esc($u['user_id']) ?></td>
                    <td><?= esc($u['name']) ?></td>
                    <td class="text-end">
                        <a href="<?= site_url('users/' . $u['user_id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="<?= site_url('users/' . $u['user_id'] . '/delete') ?>" class="d-inline" data-confirm="Delete customer &quot;<?= esc($u['name']) ?>&quot;?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
