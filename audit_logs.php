<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin']);
$items = db()->query("SELECT l.*,u.full_name FROM audit_logs l LEFT JOIN users u ON u.user_id=l.user_id ORDER BY l.created_at DESC LIMIT 300")->fetchAll();
$page_title = 'Audit logs';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-4">Audit trail</h1>
        <div class="surface p-3 table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($items as $x): ?>
                        <tr>
                            <td><?= e(format_date($x['created_at'])) ?></td>
                            <td><?= e($x['full_name'] ?? 'System') ?></td>
                            <td><?= e($x['action']) ?></td>
                            <td><?= e($x['description']) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>