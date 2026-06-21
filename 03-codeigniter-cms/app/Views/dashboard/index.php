<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-brand"><div class="card-body">
            <div class="fs-6">Customers</div><div class="display-6"><?= esc($totalUsers) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-brand-green"><div class="card-body">
            <div class="fs-6">Products</div><div class="display-6"><?= esc($totalProducts) ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-brand-dark"><div class="card-body">
            <div class="fs-6">Purchases</div><div class="display-6"><?= esc($totalSales) ?></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Recent Purchases</div>
            <table class="table mb-0 align-middle">
                <thead><tr><th>Customer</th><th class="text-end">Items</th><th class="text-end">Total</th><th>Payment</th></tr></thead>
                <tbody>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No purchases yet.</td></tr>
                <?php else: foreach ($recent as $t): ?>
                    <tr>
                        <td><?= esc($t['user_name']) ?></td>
                        <td class="text-end"><?= esc($t['item_count']) ?></td>
                        <td class="text-end">Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-secondary"><?= esc($t['payment_method']) ?></span></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Low Stock (&le; 5)</div>
            <ul class="list-group list-group-flush">
                <?php if (empty($lowStock)): ?>
                    <li class="list-group-item text-muted">All products well stocked.</li>
                <?php else: foreach ($lowStock as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= esc($p['product_name']) ?></span>
                        <span class="badge bg-danger rounded-pill"><?= esc($p['qty_in_stock']) ?></span>
                    </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
