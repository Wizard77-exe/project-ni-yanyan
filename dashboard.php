<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$u = current_user();
$page_title = 'Dashboard';
$base = "SELECT COUNT(*) FROM announcements";
$params = [];
if ($u['role'] === 'manager') {
    $base .= " WHERE unit_id=?";
    $params[] = $u['unit_id'];
}
$q = db()->prepare($base);
$q->execute($params);
$total = (int) $q->fetchColumn();
$counts = [];
foreach (['draft', 'pending', 'returned', 'published'] as $s) {
    $sql = "SELECT COUNT(*) FROM announcements WHERE status=?";
    $p = [$s];
    if ($u['role'] === 'manager') {
        $sql .= " AND unit_id=?";
        $p[] = $u['unit_id'];
    }
    $q = db()->prepare($sql);
    $q->execute($p);
    $counts[$s] = (int) $q->fetchColumn();
}
$pending = (int) db()->query("SELECT COUNT(*) FROM announcements WHERE status='pending'")->fetchColumn();
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center mb-4">
            <div>
                <div class="eyebrow"><?= e(ucfirst($u['role'])) ?> workspace</div>
                <h1 class="display-6 fw-bold">Good day, <?= e($u['full_name']) ?>.</h1>
                <p class="muted mb-0"><?= e($u['unit_name'] ?? 'System-wide access') ?></p>
            </div><?php if (in_array($u['role'], ['admin', 'manager'])): ?><a href="create_announcement.php"
                    class="btn btn-cyan">＋ Create announcement</a><?php endif; ?>
        </div>
        <div class="row g-3 mb-4">
            <?php foreach (['Total' => $total, 'Drafts' => $counts['draft'], 'Pending' => $counts['pending'], 'Returned' => $counts['returned'], 'Published' => $counts['published']] as $label => $n): ?>
                <div class="col-6 col-lg">
                    <div class="stat-card">
                        <div class="stat-number"><?= number_format($n) ?></div>
                        <div class="stat-label"><?= e($label) ?></div>
                    </div>
                </div><?php endforeach; ?>
        </div>
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="surface p-4 h-100">
                    <h2 class="h5 fw-bold mb-3">Workspace</h2>
                    <div class="row g-2">
                        <?php if ($u['role'] === 'admin'): ?>    <?php foreach ([['users.php', 'User management'], ['units.php', 'SAS units'], ['categories.php', 'Categories'], ['manage_announcements.php', 'All announcements'], ['pending_approvals.php', 'Pending approvals'], ['publishing.php', 'Publishing & scheduling'], ['reports.php', 'Reports'], ['audit_logs.php', 'Audit trail']] as $l): ?>
                                <div class="col-md-6"><a class="unit-pill" href="<?= $l[0] ?>"><?= e($l[1]) ?> →</a></div>
                            <?php endforeach; ?><?php elseif ($u['role'] === 'approver'): ?>
                            <div class="col-md-6"><a class="unit-pill" href="pending_approvals.php">Review pending
                                    announcements →</a></div>
                            <div class="col-md-6"><a class="unit-pill" href="publishing.php">Publishing & scheduling →</a>
                            </div>
                        <?php else: ?>    <?php foreach ([['create_announcement.php', 'Create announcement'], ['my_announcements.php', 'My unit announcements']] as $l): ?>
                                <div class="col-md-6"><a class="unit-pill" href="<?= $l[0] ?>"><?= e($l[1]) ?> →</a></div>
                            <?php endforeach; ?><?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="surface p-4">
                    <h2 class="h5 fw-bold">Workflow reminder</h2>
                    <p class="muted small">Draft → Pending approval → Approved → Published. Returned submissions can be
                        revised and resubmitted.</p><?php if ($u['role'] === 'admin' || $u['role'] === 'approver'): ?>
                        <div class="stat-number"><?= number_format($pending) ?></div>
                        <div class="stat-label">Awaiting review</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>