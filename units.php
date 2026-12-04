<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $_POST['unit_name']), '-'));
        db()->prepare("INSERT INTO sas_units(unit_name,slug,description,contact_details,office_hours) VALUES(?,?,?,?,?)")->execute([trim($_POST['unit_name']), $slug, trim($_POST['description']), trim($_POST['contact_details']), trim($_POST['office_hours'])]);
        flash('SAS unit added.', 'success');
        redirect('units.php');
    } catch (Throwable $e) {
        $error = 'Could not add unit. Unit name may already exist.';
    }
}
$units = db()->query('SELECT * FROM sas_units ORDER BY unit_name')->fetchAll();
$page_title = 'SAS units';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-4">SAS unit management</h1><?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-panel mb-4"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <div class="row g-2">
                <div class="col-md-4"><input class="form-control" name="unit_name" placeholder="Unit name" required>
                </div>
                <div class="col-md-8"><input class="form-control" name="description" placeholder="Unit description">
                </div>
                <div class="col-md-5"><input class="form-control" name="contact_details" placeholder="Contact details">
                </div>
                <div class="col-md-5"><input class="form-control" name="office_hours" placeholder="Office hours"></div>
                <div class="col-md-2"><button class="btn btn-cyan w-100">Add unit</button></div>
            </div>
        </form>
        <div class="row g-3"><?php foreach ($units as $x): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="surface p-3">
                        <h2 class="h5"><?= e($x['unit_name']) ?></h2>
                        <p class="muted small"><?= e($x['description']) ?></p><span class="status"><?= e($x['status']) ?></span>
                    </div>
                </div><?php endforeach; ?>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>