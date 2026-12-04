<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user())
    redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (login_user(trim($_POST['username'] ?? ''), $_POST['password'] ?? ''))
        redirect('dashboard.php');
    $error = 'Invalid username or password.';
}
$page_title = 'Staff Login';
require __DIR__ . '/includes/header.php'; ?>
<div class="container">
    <div class="login-wrap form-panel">
        <div class="eyebrow mb-2">Authorized personnel</div>
        <h1 class="h2 fw-bold">Welcome back.</h1>
        <p class="muted mb-4">Sign in to manage official campus announcements.</p><?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label
                class="form-label">Username</label><input class="form-control mb-3" name="username" required
                autocomplete="username"><label class="form-label">Password</label><input class="form-control mb-4"
                type="password" name="password" required autocomplete="current-password"><button
                class="btn btn-cyan w-100 py-2">Sign in</button></form>
        <p class="small muted mt-3 mb-0">Public visitors can browse announcements without an account.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>