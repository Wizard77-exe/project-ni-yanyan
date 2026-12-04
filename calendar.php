<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Campus Calendar';
$events = db()->query("SELECT e.*,a.announcement_id,a.title,s.unit_name FROM events e JOIN announcements a ON a.announcement_id=e.announcement_id JOIN sas_units s ON s.unit_id=a.unit_id WHERE a.status='published' ORDER BY e.start_date")->fetchAll();
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="eyebrow">Plan ahead</div>
        <h1 class="display-5 fw-bold mb-4">Campus calendar</h1>
        <div class="surface p-3 p-md-4"><?php foreach ($events as $ev): ?>
                <div class="d-flex gap-3 py-3 border-bottom" style="border-color:var(--line)!important">
                    <div class="text-center surface p-3" style="min-width:75px">
                        <div class="eyebrow"><?= date('M', strtotime($ev['start_date'])) ?></div>
                        <div class="h3 mb-0"><?= date('d', strtotime($ev['start_date'])) ?></div>
                    </div>
                    <div>
                        <div class="muted small"><?= e($ev['unit_name']) ?> · <?= e(format_date($ev['start_date'])) ?></div><a
                            class="h5 fw-bold"
                            href="announcement_details.php?id=<?= $ev['announcement_id'] ?>"><?= e($ev['title']) ?></a>
                        <div class="muted small"><?= e($ev['location'] ?? '') ?></div>
                    </div>
                </div><?php endforeach; ?><?php if (!$events): ?>
                <div class="empty">No upcoming events have been published.</div><?php endif; ?>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>