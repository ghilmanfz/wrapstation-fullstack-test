<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $grandTotal = 0; foreach ($items as $it) { $grandTotal += $it['qty'] * $it['price']; } ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><?= esc($code) ?></h3>
    <div>
        <a href="<?= site_url('purchases/' . $transaction['transaction_id'] . '/edit') ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
        <a href="<?= site_url('purchases') ?>" class="btn btn-outline-secondary btn-sm">Back to list</a>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="text-muted small">Customer</div><div class="fw-semibold"><?= esc($transaction['user_name']) ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Payment</div><div class="fw-semibold"><?= esc($transaction['payment_method']) ?></div></div>
            <div class="col-md-4"><div class="text-muted small">Date</div><div class="fw-semibold"><?= esc($transaction['created_at']) ?></div></div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr><th>Code</th><th>Product</th><th class="text-end">Price</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr>
            </thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td class="fw-semibold text-brand">PRD-<?= str_pad((string) $it['product_id'], 6, '0', STR_PAD_LEFT) ?></td>
                    <td><?= esc($it['product_name']) ?></td>
                    <td class="text-end">Rp <?= number_format($it['price'], 0, ',', '.') ?></td>
                    <td class="text-end"><?= esc($it['qty']) ?></td>
                    <td class="text-end">Rp <?= number_format($it['price'] * $it['qty'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold border-top">
                    <td colspan="4" class="text-end">Grand Total</td>
                    <td class="text-end">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
