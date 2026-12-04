<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Announcements';
$units = db()->query("SELECT unit_id,unit_name FROM sas_units WHERE status='active' ORDER BY unit_name")->fetchAll();
$where = ["a.status='published'", "(a.expiry_date IS NULL OR a.expiry_date>=NOW())"];
$params = [];
if (!empty($_GET['unit'])) {
    $where[] = 'a.unit_id=?';
    $params[] = (int) $_GET['unit'];
}
if (!empty($_GET['q'])) {
    $where[] = '(a.title LIKE ? OR a.content LIKE ?)';
    $params[] = '%' . $_GET['q'] . '%';
    $params[] = '%' . $_GET['q'] . '%';
}
$sql = "SELECT a.*,s.unit_name,c.category_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id LEFT JOIN announcement_categories c ON c.category_id=a.category_id WHERE " . implode(' AND ', $where) . " ORDER BY a.featured DESC,a.publish_date DESC";
$q = db()->prepare($sql);
$q->execute($params);
$items = $q->fetchAll();
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="eyebrow">Official campus information</div>
        <h1 class="section-title display-5 mb-4">Announcements</h1>
        <form class="surface p-3 mb-4 row g-2">
            <div class="col-md-7"><input class="form-control" name="q" placeholder="Search announcements..."
                    value="<?= e($_GET['q'] ?? '') ?>"></div>
            <div class="col-md-3"><select class="form-select" name="unit">
                    <option value="">All SAS units</option><?php foreach ($units as $u): ?>
                        <option value="<?= $u['unit_id'] ?>" <?= ((int) ($_GET['unit'] ?? 0) == $u['unit_id'] ? 'selected' : '') ?>>
                            <?= e($u['unit_name']) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-2"><button class="btn btn-cyan w-100">Search</button></div>
        </form>
        <div class="row g-3"><?php foreach ($items as $a): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="announcement-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between"><small
                                    class="muted"><?= e($a['unit_name']) ?></small><span
                                    class="priority priority-<?= e($a['priority']) ?>"><?= e($a['priority']) ?></span></div>
                            <h2 class="h5 fw-bold mt-3"><?= e($a['title']) ?></h2>
                            <p class="muted"><?= e(mb_strimwidth(strip_tags($a['content']), 0, 155, '…')) ?></p>
                            <div class="d-flex justify-content-between mt-4"><small
                                    class="muted"><?= e(format_date($a['publish_date'])) ?></small><a
                                    href="announcement_details.php?id=<?= $a['announcement_id'] ?>">Open →</a></div>
                        </div>
                    </article>
                </div><?php endforeach; ?><?php if (!$items): ?>
                <div class="col-12">
                    <div class="empty">No matching published announcements found.</div>
                </div><?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>