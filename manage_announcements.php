<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin']);
$items = db()->query("SELECT a.*,s.unit_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id ORDER BY a.updated_at DESC")->fetchAll();
$page_title = 'All announcements';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-4">All announcements</h1>
        <div class="surface p-3 table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($items as $a): ?>
                        <tr>
                            <td><?= e($a['title']) ?></td>
                            <td><?= e($a['unit_name']) ?></td>
                            <td><?= status_badge($a['status']) ?></td>
                            <td><?= e(format_date($a['created_at'])) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>