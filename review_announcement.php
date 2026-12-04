<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'approver']);
$id = (int) ($_GET['id'] ?? 0);
$q = db()->prepare("SELECT a.*,s.unit_name,u.full_name FROM announcements a JOIN sas_units s ON s.unit_id=a.unit_id JOIN users u ON u.user_id=a.user_id WHERE a.announcement_id=? AND a.status='pending'");
$q->execute([$id]);
$a = $q->fetch();
if (!$a) {
    http_response_code(404);
    exit('Pending announcement not found.');
}
$m = db()->prepare('SELECT * FROM announcement_media WHERE announcement_id=?');
$m->execute([$id]);
$media = $m->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $decision = $_POST['decision'] ?? '';
    if (!in_array($decision, ['approved', 'returned', 'rejected'], true))
        $error = 'Invalid decision.';
    else {
        db()->beginTransaction();
        try {
            db()->prepare('INSERT INTO announcement_reviews(announcement_id,reviewer_id,decision,comments) VALUES(?,?,?,?)')->execute([$id, current_user()['user_id'], $decision, trim($_POST['comments'])]);
            db()->prepare('UPDATE announcements SET status=? WHERE announcement_id=?')->execute([$decision, $id]);
            notify_user((int) $a['user_id'], 'Your announcement "' . $a['title'] . '" was ' . $decision . '.', 'my_announcements.php');
            audit('announcement_' . $decision, "Announcement #$id $decision");
            db()->commit();
            flash('Review decision recorded.', 'success');
            redirect('pending_approvals.php');
        } catch (Throwable $e) {
            db()->rollBack();
            $error = $e->getMessage();
        }
    }
}
$page_title = 'Review announcement';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container" style="max-width:950px"><a href="pending_approvals.php">← Review queue</a>
        <div class="surface p-4 p-md-5 mt-3">
            <div class="eyebrow"><?= e($a['unit_name']) ?> · Submitted by <?= e($a['full_name']) ?></div>
            <h1 class="display-6 fw-bold mt-2"><?= e($a['title']) ?></h1>
            <p class="content-copy"><?= nl2br(e($a['content'])) ?></p><?php foreach ($media as $x): ?>
                <div class="media-frame my-3"><?php if ($x['media_kind'] === 'image'): ?><img class="w-100"
                            src="media.php?id=<?= $x['media_id'] ?>" alt=""><?php elseif ($x['media_kind'] === 'video'): ?><video
                            controls class="w-100" src="media.php?id=<?= $x['media_id'] ?>"></video><?php else: ?><audio controls
                            src="media.php?id=<?= $x['media_id'] ?>"></audio><?php endif; ?></div><?php endforeach; ?>
        </div><?php if ($error): ?>
            <div class="alert alert-danger mt-3"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-panel mt-3"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label
                class="form-label">Review comments (required when returning or rejecting)</label><textarea
                class="form-control mb-3" name="comments" rows="3"></textarea>
            <div class="d-flex flex-wrap gap-2 justify-content-end"><button class="btn btn-outline-danger"
                    name="decision" value="rejected">Reject</button><button class="btn btn-outline-light"
                    name="decision" value="returned">Return for revision</button><button class="btn btn-cyan"
                    name="decision" value="approved">Approve</button></div>
        </form>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>