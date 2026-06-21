<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Wrapstation CMS') ?> · Wrapstation CMS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root { --brand:#16386e; --brand-dark:#0f274f; --brand-green:#2f9e4f; }
        body { font-family:'Poppins',system-ui,Arial,sans-serif; background:#eef2f7; color:#1f2d3d; }
        h1,h2,h3,h4,h5,h6 { font-weight:600; color:var(--brand); }
        .navbar.bg-brand { background:var(--brand)!important; }
        .navbar .navbar-brand { font-weight:700; color:#fff; }
        .navbar .nav-link { color:rgba(255,255,255,.85); font-weight:500; }
        .navbar .nav-link:hover { color:#fff; }
        a { color:var(--brand); }
        .card { border:none; border-radius:.6rem; box-shadow:0 2px 12px rgba(20,40,80,.06); }
        .table-dark { --bs-table-bg:var(--brand); }
        .badge.bg-secondary { background:var(--brand)!important; }
        .bg-brand { background:var(--brand)!important; }
        .bg-brand-dark { background:var(--brand-dark)!important; }
        .bg-brand-green { background:var(--brand-green)!important; }
        .text-brand { color:var(--brand)!important; }
        .btn-primary { --bs-btn-bg:var(--brand); --bs-btn-border-color:var(--brand);
            --bs-btn-hover-bg:var(--brand-dark); --bs-btn-hover-border-color:var(--brand-dark);
            --bs-btn-active-bg:var(--brand-dark); --bs-btn-active-border-color:var(--brand-dark); }
        .btn-success { --bs-btn-bg:var(--brand-green); --bs-btn-border-color:var(--brand-green);
            --bs-btn-hover-bg:#268542; --bs-btn-hover-border-color:#268542; }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-brand mb-2">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">Wrapstation CMS</a>
        <div class="navbar-nav">
            <a class="nav-link" href="<?= site_url('products') ?>">Products</a>
            <a class="nav-link" href="<?= site_url('users') ?>">Customers</a>
            <a class="nav-link" href="<?= site_url('purchases') ?>">Purchases</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session('message')): ?>
        <div class="alert alert-success"><?= esc(session('message')) ?></div>
    <?php endif; ?>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ((array) session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Please confirm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="confirmModalBody">Are you sure?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, cancel</button>
                <button type="button" class="btn btn-danger" id="confirmModalOk">Yes, continue</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        $('.table-datatable').DataTable({
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'All']],
            order: [],
            columnDefs: [{ orderable: false, searchable: false, targets: 'no-sort' }]
        });
    });

    (function () {
        var modalEl = document.getElementById('confirmModal');
        var modal   = new bootstrap.Modal(modalEl);
        var pending = null;
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form.hasAttribute && form.hasAttribute('data-confirm')) {
                e.preventDefault();
                pending = form;
                document.getElementById('confirmModalBody').textContent = form.getAttribute('data-confirm');
                modal.show();
            }
        }, true);
        document.getElementById('confirmModalOk').addEventListener('click', function () {
            if (pending) { var f = pending; pending = null; modal.hide(); f.submit(); }
        });
    })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
