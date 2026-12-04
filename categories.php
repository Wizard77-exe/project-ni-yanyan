<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        db()->prepare('INSERT INTO announcement_categories(category_name,description) VALUES(?,?)')->execute([trim($_POST['category_name']), trim($_POST['description'])]);
        flash('Category added.', 'success');
        redirect('categories.php');
    } catch (Throwable $e) {
        $error = 'Category already exists or could not be saved.';
    }
}
$items = db()->query('SELECT * FROM announcement_categories ORDER BY category_name')->fetchAll();
$page_title = 'Categories';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-4">Announcement categories</h1><?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-panel mb-4"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <div class="row g-2">
                <div class="col-md-4"><input class="form-control" name="category_name" placeholder="Category name"
                        required></div>
                <div class="col-md-6"><input class="form-control" name="description" placeholder="Description"></div>
                <div class="col-md-2"><button class="btn btn-cyan w-100">Add</button></div>
            </div>
        </form>
        <div class="row g-3"><?php foreach ($items as $x): ?>
                <div class="col-md-4">
                    <div class="surface p-3"><b><?= e($x['category_name']) ?></b>
                        <p class="muted small mb-0"><?= e($x['description']) ?></p>
                    </div>
                </div><?php endforeach; ?>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>