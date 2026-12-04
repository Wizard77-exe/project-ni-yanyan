<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'approver']);
$byUnit = db()->query("SELECT s.unit_name,COUNT(a.announcement_id) total,SUM(a.status='published') published,SUM(a.status='pending') pending FROM sas_units s LEFT JOIN announcements a ON a.unit_id=s.unit_id GROUP BY s.unit_id ORDER BY s.unit_name")->fetchAll();
$monthly = db()->query("SELECT DATE_FORMAT(publish_date,'%Y-%m') month,COUNT(*) total FROM announcements WHERE status='published' AND publish_date IS NOT NULL GROUP BY month ORDER BY month DESC LIMIT 12")->fetchAll();
$page_title = 'Reports';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-4">Announcement reports</h1>
        <div class="surface p-3 table-responsive">
            <h2 class="h5">By SAS unit</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Total</th>
                        <th>Published</th>
                        <th>Pending</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($byUnit as $x): ?>
                        <tr>
                            <td><?= e($x['unit_name']) ?></td>
                            <td><?= $x['total'] ?></td>
                            <td><?= $x['published'] ?></td>
                            <td><?= $x['pending'] ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="surface p-3 mt-3">
            <h2 class="h5">Published per month</h2><?php foreach ($monthly as $x): ?>
                <div class="d-flex justify-content-between border-bottom py-2" style="border-color:var(--line)!important">
                    <span><?= e($x['month']) ?></span><b><?= $x['total'] ?></b></div><?php endforeach; ?>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>