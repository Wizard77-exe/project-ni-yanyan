<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Campus information, connected';
$latest = db()->query("SELECT a.*,s.unit_name,c.category_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id LEFT JOIN announcement_categories c ON c.category_id=a.category_id WHERE a.status='published' AND (a.expiry_date IS NULL OR a.expiry_date>=NOW()) ORDER BY a.featured DESC,a.publish_date DESC LIMIT 6")->fetchAll();
$units = db()->query("SELECT * FROM sas_units WHERE status='active' ORDER BY unit_name")->fetchAll();
$events = db()->query("SELECT e.*,a.title,s.unit_name FROM events e JOIN announcements a ON a.announcement_id=e.announcement_id JOIN sas_units s ON s.unit_id=a.unit_id WHERE a.status='published' AND e.start_date>=NOW() ORDER BY e.start_date LIMIT 4")->fetchAll();
require __DIR__ . '/includes/header.php'; ?>
<section class="hero">
    <div class="container">
        <div class="eyebrow mb-3">Occidental Mindoro State University · Lubang Campus</div>
        <h1>Campus updates.<br><span class="gradient-text">One trusted place.</span></h1>
        <p class="lead mt-4">Stay informed with official announcements, student services, important deadlines, and
            campus activities from all 11 SAS units.</p>
        <div class="d-flex flex-wrap gap-2 mt-4"><a class="btn btn-cyan px-4 py-2" href="announcements.php">Explore
                announcements</a><a class="btn btn-outline-light px-4 py-2" href="calendar.php">View campus calendar</a>
        </div>
        <div class="row g-3 mt-5">
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-number">11</div>
                    <div class="stat-label">SAS units</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-number">01</div>
                    <div class="stat-label">Campus portal</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Online access</div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="eyebrow">Stay updated</div>
                <h2 class="section-title">Latest announcements</h2>
            </div><a href="announcements.php">View all →</a>
        </div>
        <div class="row g-3"><?php foreach ($latest as $a): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="announcement-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3"><span
                                    class="muted small"><?= e($a['unit_name']) ?></span><span
                                    class="priority priority-<?= e($a['priority']) ?>"><?= e($a['priority']) ?></span></div>
                            <h3 class="h5 fw-bold"><?= e($a['title']) ?></h3>
                            <p class="muted small"><?= e(mb_strimwidth(strip_tags($a['content']), 0, 145, '…')) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-4"><small
                                    class="muted"><?= e(format_date($a['publish_date'])) ?></small><a
                                    href="announcement_details.php?id=<?= $a['announcement_id'] ?>">Read more →</a></div>
                        </div>
                    </article>
                </div><?php endforeach; ?><?php if (!$latest): ?>
                <div class="col-12">
                    <div class="empty">No announcements have been published yet.</div>
                </div><?php endif; ?>
        </div>
    </div>
</section>
<section class="section pt-0">
    <div class="container">
        <div class="eyebrow">Find your office</div>
        <h2 class="section-title mb-4">Explore SAS units</h2>
        <div class="row g-3"><?php foreach ($units as $u): ?>
                <div class="col-6 col-md-4 col-lg-3"><a class="unit-pill" href="unit_page.php?slug=<?= e($u['slug']) ?>">
                        <div class="fw-bold"><?= e($u['unit_name']) ?></div><small class="muted">View updates →</small>
                    </a></div><?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>