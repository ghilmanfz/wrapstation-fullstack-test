<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$editing = ! empty($transaction);
$action  = $editing ? site_url('purchases/' . $transaction['transaction_id']) : site_url('purchases');

$oldProducts = old('product_id');
$oldQtys     = old('qty');
if (is_array($oldProducts)) {
    $rowData = [];
    foreach ($oldProducts as $i => $pid) {
        $rowData[] = ['product_id' => $pid, 'qty' => $oldQtys[$i] ?? 1];
    }
} elseif ($editing && ! empty($items)) {
    $rowData = array_map(fn ($it) => ['product_id' => $it['product_id'], 'qty' => $it['qty']], $items);
} else {
    $rowData = [['product_id' => '', 'qty' => 1]];
}

$selectedUser    = old('user_id', $editing ? $transaction['user_id'] : '');
$selectedPayment = old('payment_method', $editing ? $transaction['payment_method'] : 'Cash');

$productOptions = function ($selectedId = '') use ($products) {
    foreach ($products as $p) {
        $code = 'PRD-' . str_pad((string) $p['product_id'], 6, '0', STR_PAD_LEFT);
        $sel  = ((string) $selectedId === (string) $p['product_id']) ? 'selected' : '';
        echo '<option value="' . esc($p['product_id']) . '" ' . $sel . '>'
            . $code . ' — ' . esc($p['product_name'])
            . ' (stock: ' . esc($p['qty_in_stock']) . ' · Rp ' . number_format($p['price'], 0, ',', '.') . ')'
            . '</option>';
    }
};
?>

<h3 class="mb-3"><?= $editing ? 'Edit Purchase' : 'New Purchase' ?></h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $action ?>">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label">Customer</label>
                    <select id="customer-select" name="user_id" class="form-select" autocomplete="off">
                        <option value="">— Select customer —</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= esc($u['user_id']) ?>" <?= $selectedUser == $u['user_id'] ? 'selected' : '' ?>>
                                <?= esc($u['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <?php foreach (['Cash', 'Transfer', 'QRIS', 'Debit', 'Credit Card'] as $pm): ?>
                            <option value="<?= $pm ?>" <?= $selectedPayment === $pm ? 'selected' : '' ?>><?= $pm ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label class="form-label">Items</label>
            <table class="table align-middle">
                <thead class="table-light">
                    <tr><th style="width:60%">Product</th><th style="width:30%">Quantity</th><th></th></tr>
                </thead>
                <tbody id="items-body">
                    <?php foreach ($rowData as $row): ?>
                        <tr class="item-row">
                            <td>
                                <select name="product_id[]" class="form-select item-product" autocomplete="off">
                                    <option value="">— Select product —</option>
                                    <?php $productOptions($row['product_id']); ?>
                                </select>
                            </td>
                            <td><input type="number" name="qty[]" value="<?= esc($row['qty']) ?>" class="form-control"></td>
                            <td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm item-remove">&times;</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button type="button" id="add-item" class="btn btn-success btn-sm mb-3">+ Add Item</button>

            <div>
                <button class="btn btn-primary"><?= $editing ? 'Update Purchase' : 'Record Purchase' ?></button>
                <a href="<?= site_url('purchases') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<template id="item-row-template">
    <tr class="item-row">
        <td>
            <select name="product_id[]" class="form-select item-product" autocomplete="off">
                <option value="">— Select product —</option>
                <?php $productOptions(); ?>
            </select>
        </td>
        <td><input type="number" name="qty[]" value="1" class="form-control"></td>
        <td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm item-remove">&times;</button></td>
    </tr>
</template>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    var tsOpts = { create: false };
    new TomSelect('#customer-select', tsOpts);

    function enhance(select) { new TomSelect(select, tsOpts); }
    document.querySelectorAll('.item-product').forEach(enhance);

    document.getElementById('add-item').addEventListener('click', function () {
        var tpl = document.getElementById('item-row-template');
        var row = tpl.content.firstElementChild.cloneNode(true);
        document.getElementById('items-body').appendChild(row);
        enhance(row.querySelector('.item-product'));
    });

    document.getElementById('items-body').addEventListener('click', function (e) {
        if (!e.target.classList.contains('item-remove')) return;
        if (document.querySelectorAll('#items-body .item-row').length <= 1) return;
        var row = e.target.closest('.item-row');
        var ts  = row.querySelector('.item-product').tomselect;
        if (ts) ts.destroy();
        row.remove();
    });
</script>
<?= $this->endSection() ?>
