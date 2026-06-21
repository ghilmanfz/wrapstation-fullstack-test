<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $editing = ! empty($product); ?>
<h3 class="mb-3"><?= $editing ? 'Edit Product' : 'New Product' ?></h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $editing ? site_url('products/' . $product['product_id']) : site_url('products') ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name" class="form-control"
                       value="<?= esc(old('product_name', $editing ? $product['product_name'] : '')) ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="qty_in_stock" class="form-control"
                           value="<?= esc(old('qty_in_stock', $editing ? $product['qty_in_stock'] : '0')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Price (Rp)</label>
                    <input type="number" step="0.01" name="price" class="form-control"
                           value="<?= esc(old('price', $editing ? $product['price'] : '0')) ?>">
                </div>
            </div>

            <button class="btn btn-primary"><?= $editing ? 'Update' : 'Save' ?></button>
            <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
