<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Announcement Archive';
$items = db()->query("SELECT a.*,s.unit_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id WHERE a.status='archived' OR (a.status='published' AND a.expiry_date<NOW()) ORDER BY a.expiry_date DESC,a.publish_date DESC")->fetchAll();
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="eyebrow">Past campus updates</div>
        <h1 class="display-5 fw-bold mb-4">Announcement archive</h1>
        <div class="row g-3"><?php foreach ($items as $a): ?>
                <div class="col-md-6">
                    <div class="announcement-card card-body p-4">
                        <div class="muted small"><?= e($a['unit_name']) ?></div>
                        <h2 class="h5 mt-2"><?= e($a['title']) ?></h2>
                        <p class="muted"><?= e(mb_strimwidth(strip_tags($a['content']), 0, 130, '…')) ?></p><span
                            class="status status-archived">Archived</span>
                    </div>
                </div><?php endforeach; ?><?php if (!$items): ?>
                <div class="empty">The archive is currently empty.</div><?php endif; ?>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>