<?php
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$q = db()->prepare("SELECT * FROM sas_units WHERE slug=? AND status='active'");
$q->execute([$slug]);
$unit = $q->fetch();
if (!$unit) {
    http_response_code(404);
    exit('Unit not found.');
}
$q = db()->prepare("SELECT * FROM announcements WHERE unit_id=? AND status='published' AND (expiry_date IS NULL OR expiry_date>=NOW()) ORDER BY publish_date DESC");
$q->execute([$unit['unit_id']]);
$items = $q->fetchAll();
$page_title = $unit['unit_name'];
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="eyebrow">SAS unit</div>
        <h1 class="display-5 fw-bold"><?= e($unit['unit_name']) ?></h1>
        <p class="lead"><?= e($unit['description']) ?></p><?php if ($unit['contact_details']): ?>
            <p class="muted"><?= e($unit['contact_details']) ?></p><?php endif; ?>
        <div class="row g-3 mt-3"><?php foreach ($items as $a): ?>
                <div class="col-md-6">
                    <div class="announcement-card card-body p-4">
                        <h2 class="h5"><?= e($a['title']) ?></h2>
                        <p class="muted"><?= e(mb_strimwidth(strip_tags($a['content']), 0, 150, '…')) ?></p><a
                            href="announcement_details.php?id=<?= $a['announcement_id'] ?>">Read announcement →</a>
                    </div>
                </div><?php endforeach; ?><?php if (!$items): ?>
                <div class="empty">No published announcements from this unit yet.</div><?php endif; ?>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>