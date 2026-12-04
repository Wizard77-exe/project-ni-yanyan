<?php
require_once __DIR__ . '/includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);

$q = db()->prepare("SELECT a.*,s.unit_name,c.category_name,u.full_name 
                    FROM announcements a 
                    JOIN sas_units s ON s.unit_id=a.unit_id 
                    LEFT JOIN announcement_categories c ON c.category_id=a.category_id 
                    JOIN users u ON u.user_id=a.user_id 
                    WHERE a.announcement_id=? 
                    AND a.status='published' 
                    AND (a.expiry_date IS NULL OR a.expiry_date>=NOW())"
);

$q->execute([$id]);
$a = $q->fetch();

if (!$a) {
    http_response_code(404);
    exit('Announcement not found.');
}

$m = db()->prepare('SELECT * FROM announcement_media WHERE announcement_id=? ORDER BY sort_order,media_id');
$m->execute([$id]);
$media = $m->fetchAll();

$f = db()->prepare('SELECT * FROM announcement_attachments WHERE announcement_id=?');
$f->execute([$id]);
$files = $f->fetchAll();

$page_title = $a['title'];

require __DIR__ . '/includes/header.php'; ?>

<section class="section">
    <div class="container" style="max-width:900px">
        <a href="announcements.php">← All announcements</a>
        <article class="surface p-3 p-md-5 mt-3">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <span class="eyebrow"><?= e($a['unit_name']) ?> ·
                    <?= e($a['category_name'] ?? 'Announcement') ?>
                </span>
                <span class="priority priority-<?= e($a['priority']) ?>">
                    <?= e($a['priority']) ?> priority
                </span>
            </div>

            <h1 class="display-6 fw-bold mt-3">
                <?= e($a['title']) ?>
            </h1>

            <div class="muted small mb-4">
                Posted <?= e(format_date($a['publish_date'])) ?> · <?= e($a['full_name']) ?>
            </div>

            <div class="content-copy">
                <?= nl2br(e($a['content'])) ?>
            </div>

            <?php foreach ($media as $x): ?>

                <div class="media-frame my-4">
                    <?php if ($x['media_kind'] === 'image'): ?>
                        <img src="media.php?id=<?= $x['media_id'] ?>" alt="<?= e($x['file_name']) ?>"
                            class="w-100"><?php elseif ($x['media_kind'] === 'video'): ?><video controls class="w-100">
                            <source src="media.php?id=<?= $x['media_id'] ?>" type="<?= e($x['mime_type']) ?>">
                        </video><?php else: ?>
                        <div class="p-3">
                            <div class="small muted mb-2"><?= e($x['file_name']) ?></div><audio controls>
                                <source src="media.php?id=<?= $x['media_id'] ?>" type="<?= e($x['mime_type']) ?>">
                            </audio>
                        </div><?php endif; ?>
                </div><?php endforeach; ?>
            <?php if ($a['event_date'] || $a['deadline'] || $a['location']): ?>
                <div class="surface p-3 mt-4">
                    <h3 class="h6">Important details</h3><?php if ($a['event_date']): ?>
                        <p class="mb-1">Event: <?= e(format_date($a['event_date'])) ?></p>
                    <?php endif; ?>    <?php if ($a['deadline']): ?>
                        <p class="mb-1">Deadline: <?= e(format_date($a['deadline'])) ?></p>
                    <?php endif; ?>    <?php if ($a['location']): ?>
                        <p class="mb-0">Location: <?= e($a['location']) ?></p><?php endif; ?>
                </div><?php endif; ?>
            <?php if ($files): ?>
                <div class="mt-4">
                    <h3 class="h5">Downloadable attachments</h3><?php foreach ($files as $f): ?><a
                            class="d-flex justify-content-between surface p-3 mb-2"
                            href="download.php?id=<?= $f['attachment_id'] ?>"><span><?= e($f['file_name']) ?></span><span>Download
                                ↓</span></a><?php endforeach; ?>
                </div><?php endif; ?>
        </article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>