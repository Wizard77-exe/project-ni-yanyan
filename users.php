<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        db()->prepare("INSERT INTO users(unit_id,full_name,username,email,password,role) VALUES(?,?,?,?,?,?)")->execute([(int) $_POST['unit_id'] ?: null, trim($_POST['full_name']), trim($_POST['username']), trim($_POST['email']), $hash, $_POST['role']]);
        audit('user_created', 'Created account ' . $_POST['username']);
        flash('Account created.', 'success');
        redirect('users.php');
    } catch (Throwable $e) {
        $error = 'Could not create account. Check that the username is unique.';
    }
}
$users = db()->query("SELECT u.*,s.unit_name FROM users u LEFT JOIN sas_units s ON s.unit_id=u.unit_id ORDER BY u.created_at DESC")->fetchAll();
$units = db()->query("SELECT * FROM sas_units ORDER BY unit_name")->fetchAll();
$page_title = 'User management';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-4">User management</h1><?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-panel mb-4"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <h2 class="h5">Create authorized account</h2>
            <div class="row g-2">
                <div class="col-md-4"><input class="form-control" name="full_name" placeholder="Full name" required>
                </div>
                <div class="col-md-3"><input class="form-control" name="username" placeholder="Username" required></div>
                <div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="Email"></div>
                <div class="col-md-2"><input class="form-control" type="password" name="password"
                        placeholder="Temporary password" required minlength="10"></div>
                <div class="col-md-4"><select class="form-select" name="role">
                        <option value="manager">Unit manager</option>
                        <option value="approver">Approver</option>
                        <option value="admin">Administrator</option>
                    </select></div>
                <div class="col-md-4"><select class="form-select" name="unit_id">
                        <option value="">No unit assignment</option><?php foreach ($units as $x): ?>
                            <option value="<?= $x['unit_id'] ?>"><?= e($x['unit_name']) ?></option><?php endforeach; ?>
                    </select></div>
                <div class="col-md-4"><button class="btn btn-cyan w-100">Create account</button></div>
            </div>
        </form>
        <div class="surface p-3 table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Unit</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($users as $x): ?>
                        <tr>
                            <td><?= e($x['full_name']) ?></td>
                            <td><?= e($x['username']) ?></td>
                            <td><?= e($x['role']) ?></td>
                            <td><?= e($x['unit_name'] ?? '—') ?></td>
                            <td><?= e($x['status']) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>