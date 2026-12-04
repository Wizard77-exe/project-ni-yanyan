<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'manager']);
$u = current_user();
$id = (int) ($_GET['id'] ?? 0);
$sql = "SELECT * FROM announcements WHERE announcement_id=?";
$p = [$id];
if ($u['role'] === 'manager') {
    $sql .= " AND unit_id=?";
    $p[] = $u['unit_id'];
}
$q = db()->prepare($sql);
$q->execute($p);
$a = $q->fetch();
if (!$a) {
    http_response_code(404);
    exit('Announcement not found or access denied.');
}
if (!in_array($a['status'], ['draft', 'returned'], true) && $u['role'] !== 'admin') {
    http_response_code(403);
    exit('Only drafts and returned announcements can be edited.');
}
$cats = db()->query("SELECT * FROM announcement_categories WHERE status='active'")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $status = ($_POST['action'] ?? 'draft') === 'submit' ? 'pending' : 'draft';
        db()->prepare("UPDATE announcements SET category_id=?,title=?,content=?,priority=?,status=?,event_date=?,deadline=?,location=?,publish_date=?,expiry_date=? WHERE announcement_id=?")
            ->execute([(int) $_POST['category_id'] ?: null, trim($_POST['title']), trim($_POST['content']), $_POST['priority'], $status, $_POST['event_date'] ?: null, $_POST['deadline'] ?: null, trim($_POST['location']), $_POST['publish_date'] ?: null, $_POST['expiry_date'] ?: null, $id]);
        upload_files($_FILES['media'] ?? [], $id, 'media');
        upload_files($_FILES['attachments'] ?? [], $id, 'attachments');
        audit('announcement_updated', "Updated announcement #$id");
        flash('Announcement updated.', 'success');
        redirect('my_announcements.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
$page_title = 'Edit announcement';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container" style="max-width:950px">
        <h1 class="display-6 fw-bold">Edit announcement</h1><?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="form-panel"><input type="hidden" name="csrf"
                value="<?= csrf_token() ?>">
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Title</label><input class="form-control" name="title"
                        required value="<?= e($a['title']) ?>"></div>
                <div class="col-md-6"><label class="form-label">Category</label><select class="form-select"
                        name="category_id"><?php foreach ($cats as $c): ?>
                            <option value="<?= $c['category_id'] ?>"
                                <?= ($a['category_id'] == $c['category_id'] ? 'selected' : '') ?>><?= e($c['category_name']) ?>
                            </option><?php endforeach; ?>
                    </select></div>
                <div class="col-md-6"><label class="form-label">Priority</label><select class="form-select"
                        name="priority"><?php foreach (['normal', 'important', 'urgent'] as $v): ?>
                            <option <?= ($a['priority'] === $v ? 'selected' : '') ?> value="<?= $v ?>"><?= ucfirst($v) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="col-12"><label class="form-label">Content</label><textarea class="form-control"
                        name="content" rows="8" required><?= e($a['content']) ?></textarea></div>
                <div class="col-md-4"><label class="form-label">Event date</label><input class="form-control"
                        type="datetime-local" name="event_date"
                        value="<?= e($a['event_date'] ? date('Y-m-d\TH:i', strtotime($a['event_date'])) : '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Deadline</label><input class="form-control"
                        type="datetime-local" name="deadline"
                        value="<?= e($a['deadline'] ? date('Y-m-d\TH:i', strtotime($a['deadline'])) : '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Location</label><input class="form-control"
                        name="location" value="<?= e($a['location']) ?>"></div>
                <div class="col-md-6"><label class="form-label">Publish date</label><input class="form-control"
                        type="datetime-local" name="publish_date"
                        value="<?= e($a['publish_date'] ? date('Y-m-d\TH:i', strtotime($a['publish_date'])) : '') ?>"></div>
                <div class="col-md-6"><label class="form-label">Expiration date</label><input class="form-control"
                        type="datetime-local" name="expiry_date"
                        value="<?= e($a['expiry_date'] ? date('Y-m-d\TH:i', strtotime($a['expiry_date'])) : '') ?>"></div>
                <div class="col-12"><label class="form-label">Add inline media</label><input class="form-control"
                        type="file" name="media[]" multiple></div>
                <div class="col-12"><label class="form-label">Add attachments</label><input class="form-control"
                        type="file" name="attachments[]" multiple></div>
                <div class="col-12 d-flex justify-content-end gap-2"><button class="btn btn-outline-light" name="action"
                        value="draft">Save draft</button><button class="btn btn-cyan" name="action"
                        value="submit">Submit for approval</button></div>
            </div>
        </form>
    </div>
</section><?php require __DIR__ . '/includes/footer.php'; ?>