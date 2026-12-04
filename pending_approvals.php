<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'approver']);
$items = db()->query("SELECT a.*,s.unit_name,u.full_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id JOIN users u ON u.user_id=a.user_id WHERE a.status='pending' ORDER BY a.created_at")->fetchAll();
$page_title = 'Pending approvals';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="eyebrow">Review queue</div>
        <h1 class="display-6 fw-bold mb-4">Pending approvals</h1>
        <div class="surface p-3">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Announcement</th>
                            <th>Unit</th>
                            <th>Submitted by</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($items as $a): ?>
                            <tr>
                                <td><?= e($a['title']) ?></td>
                                <td><?= e($a['unit_name']) ?></td>
                                <td><?= e($a['full_name']) ?></td>
                                <td><?= e(format_date($a['created_at'])) ?></td>
                                <td><a href="review_announcement.php?id=<?= $a['announcement_id'] ?>">Review →</a></td>
                            </tr><?php endforeach; ?><?php if (!$items): ?>
                            <tr>
                                <td colspan="5" class="text-center muted py-4">No pending submissions.</td>
                            </tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>