<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$uid = current_user()['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    db()->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$uid]);
}
$q = db()->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100');
$q->execute([$uid]);
$items = $q->fetchAll();
$page_title = 'Notifications';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between">
            <h1 class="display-6 fw-bold">Notifications</h1>
            <form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><button
                    class="btn btn-outline-light">Mark all read</button></form>
        </div><?php foreach ($items as $n): ?>
            <div class="surface p-3 my-2">
                <div><?= e($n['message']) ?></div><small
                    class="muted"><?= e(format_date($n['created_at'])) ?></small><?php if ($n['link']): ?><a class="ms-2"
                        href="<?= e($n['link']) ?>">Open</a><?php endif; ?>
            </div><?php endforeach; ?><?php if (!$items): ?>
            <div class="empty mt-4">No notifications yet.</div><?php endif; ?>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>