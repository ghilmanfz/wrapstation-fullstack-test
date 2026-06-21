<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $editing = ! empty($user); ?>
<h3 class="mb-3"><?= $editing ? 'Edit Customer' : 'New Customer' ?></h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $editing ? site_url('users/' . $user['user_id']) : site_url('users') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?= esc(old('name', $editing ? $user['name'] : '')) ?>">
            </div>
            <button class="btn btn-primary"><?= $editing ? 'Update' : 'Save' ?></button>
            <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
