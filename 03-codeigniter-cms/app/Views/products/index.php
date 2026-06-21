<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Products</h3>
    <a href="<?= site_url('products/new') ?>" class="btn btn-primary">+ Add Product</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle table-datatable" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>Code</th><th>Name</th>
                    <th class="text-end">Stock</th><th class="text-end">Price</th>
                    <th class="text-end no-sort">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td data-order="<?= esc($p['product_id']) ?>"><span class="fw-semibold text-brand">PRD-<?= str_pad((string) $p['product_id'], 6, '0', STR_PAD_LEFT) ?></span></td>
                    <td><?= esc($p['product_name']) ?></td>
                    <td class="text-end"><?= esc($p['qty_in_stock']) ?></td>
                    <td class="text-end" data-order="<?= esc($p['price']) ?>">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                    <td class="text-end">
                        <a href="<?= site_url('products/' . $p['product_id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="<?= site_url('products/' . $p['product_id'] . '/delete') ?>" class="d-inline" data-confirm="Delete product &quot;<?= esc($p['product_name']) ?>&quot;?">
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
