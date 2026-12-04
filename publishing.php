<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'approver']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $mode = $_POST['mode'] ?? 'publish';
    $q = db()->prepare("SELECT * FROM announcements WHERE announcement_id=? AND status='approved'");
    $q->execute([$id]);
    $a = $q->fetch();
    if (!$a) {
        flash('Only approved announcements can be scheduled or published.', 'danger');
        redirect('publishing.php');
    }
    if ($mode === 'schedule') {
        $date = $_POST['publish_date'] ?? '';
        if (!$date) {
            flash('Choose a publication date.', 'danger');
            redirect('publishing.php');
        }
        db()->prepare("UPDATE announcements SET status='scheduled',publish_date=? WHERE announcement_id=?")->execute([str_replace('T', ' ', $date) . (strlen($date) === 16 ? ':00' : ''), $id]);
        flash('Announcement scheduled.', 'success');
    } else {
        db()->prepare("UPDATE announcements SET status='published',publish_date=NOW() WHERE announcement_id=?")->execute([$id]);
        if ($a['event_date']) {
            db()->prepare("INSERT INTO events(announcement_id,start_date,location) VALUES(?,?,?) ON DUPLICATE KEY UPDATE start_date=VALUES(start_date),location=VALUES(location)")->execute([$id, $a['event_date'], $a['location']]);
        }
        audit('announcement_published', "Published announcement #$id");
        flash('Announcement published.', 'success');
    }
    redirect('publishing.php');
}
$items = db()->query("SELECT a.*,s.unit_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id WHERE a.status IN ('approved','scheduled') ORDER BY a.publish_date")->fetchAll();
$page_title = 'Publishing and scheduling';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container">
        <div class="eyebrow">Publication control</div>
        <h1 class="display-6 fw-bold mb-4">Publishing & scheduling</h1>
        <div class="surface p-3 table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Announcement</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Publish date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($items as $a): ?>
                        <tr>
                            <td><?= e($a['title']) ?></td>
                            <td><?= e($a['unit_name']) ?></td>
                            <td><?= status_badge($a['status']) ?></td>
                            <td><?= e(format_date($a['publish_date'])) ?></td>
                            <td><?php if ($a['status'] === 'approved'): ?>
                                    <form method="post" class="d-flex flex-wrap gap-2"><input type="hidden" name="csrf"
                                            value="<?= csrf_token() ?>"><input type="hidden" name="id"
                                            value="<?= $a['announcement_id'] ?>"><button class="btn btn-sm btn-cyan" name="mode"
                                            value="publish">Publish now</button><input class="form-control form-control-sm"
                                            style="max-width:190px" type="datetime-local" name="publish_date" required><button
                                            class="btn btn-sm btn-outline-light" name="mode" value="schedule">Schedule</button>
                                    </form><?php else: ?><span class="muted small">Scheduled · scheduler
                                        required</span><?php endif; ?>
                            </td>
                        </tr><?php endforeach; ?><?php if (!$items): ?>
                        <tr>
                            <td colspan="5" class="text-center muted py-4">No approved announcements waiting for
                                publication.</td>
                        </tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>