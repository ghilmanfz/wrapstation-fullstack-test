<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Purchases</h3>
    <a href="<?= site_url('purchases/new') ?>" class="btn btn-primary">+ New Purchase</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped align-middle table-datatable" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>Transaction</th><th>Customer</th>
                    <th class="text-end">Items</th><th class="text-end">Total</th>
                    <th>Payment</th><th>Date</th><th class="text-end no-sort">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($purchases as $t): ?>
                <?php $code = 'TRX-' . str_pad($t['transaction_id'], 6, '0', STR_PAD_LEFT); ?>
                <tr>
                    <td data-order="<?= esc($t['transaction_id']) ?>">
                        <a href="<?= site_url('purchases/' . $t['transaction_id']) ?>" class="fw-semibold text-brand text-decoration-none"><?= $code ?></a>
                    </td>
                    <td><?= esc($t['user_name']) ?></td>
                    <td class="text-end"><?= esc($t['item_count']) ?></td>
                    <td class="text-end" data-order="<?= esc($t['total']) ?>">Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-secondary"><?= esc($t['payment_method']) ?></span></td>
                    <td><small class="text-muted"><?= esc($t['created_at']) ?></small></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= site_url('purchases/' . $t['transaction_id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="<?= site_url('purchases/' . $t['transaction_id'] . '/delete') ?>" class="d-inline"
                              data-confirm="Cancel purchase <?= $code ?> and restore its stock?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Cancel</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
