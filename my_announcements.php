<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'manager']);
$u = current_user();
$sql = "SELECT a.*,s.unit_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id";
$p = [];
if ($u['role'] === 'manager') {
    $sql .= " WHERE a.unit_id=?";
    $p[] = $u['unit_id'];
}
$sql .= " ORDER BY a.updated_at DESC";
$q = db()->prepare($sql);
$q->execute($p);
$items = $q->fetchAll();
$page_title = 'My announcements';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="eyebrow">Content management</div>
                <h1 class="display-6 fw-bold">My announcements</h1>
            </div><a href="create_announcement.php" class="btn btn-cyan">＋ Create</a>
        </div>
        <div class="surface p-3">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Unit</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($items as $a): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($a['title']) ?></td>
                                <td><?= e($a['unit_name']) ?></td>
                                <td><?= status_badge($a['status']) ?></td>
                                <td><?= e(format_date($a['updated_at'])) ?></td>
                                <td><a href="edit_announcement.php?id=<?= $a['announcement_id'] ?>">Edit</a></td>
                            </tr><?php endforeach; ?><?php if (!$items): ?>
                            <tr>
                                <td colspan="5" class="text-center muted py-4">No announcements yet.</td>
                            </tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>