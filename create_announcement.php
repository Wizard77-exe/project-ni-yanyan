<?php
require_once __DIR__ . '/includes/functions.php';
require_role(['admin', 'manager']);
$u = current_user();
$cats = db()->query("SELECT * FROM announcement_categories WHERE status='active' ORDER BY category_name")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $unitId = $u['role'] === 'manager' ? (int) $u['unit_id'] : (int) ($_POST['unit_id'] ?? 0);
        if (!$unitId)
            throw new RuntimeException('Select a SAS unit.');
        $status = ($_POST['action'] ?? 'draft') === 'submit' ? 'pending' : 'draft';
        $q = db()->prepare("INSERT INTO announcements(unit_id,category_id,user_id,title,content,priority,status,event_date,deadline,location,publish_date,expiry_date,featured) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $q->execute([$unitId, (int) ($_POST['category_id'] ?? 0) ?: null, $u['user_id'], trim($_POST['title']), trim($_POST['content']), $_POST['priority'], $status, $_POST['event_date'] ?: null, $_POST['deadline'] ?: null, trim($_POST['location']), $_POST['publish_date'] ?: null, $_POST['expiry_date'] ?: null, 0]);
        $id = (int) db()->lastInsertId();
        upload_files($_FILES['media'] ?? [], $id, 'media');
        upload_files($_FILES['attachments'] ?? [], $id, 'attachments');
        audit('announcement_created', "Created announcement #$id");
        if ($status === 'pending') {
            foreach (db()->query("SELECT user_id FROM users WHERE role IN ('admin','approver') AND status='active'")->fetchAll() as $r)
                notify_user((int) $r['user_id'], 'A new announcement is awaiting review.', 'pending_approvals.php');
        }
        flash($status === 'pending' ? 'Announcement submitted for approval.' : 'Draft saved.', 'success');
        redirect('my_announcements.php');
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
$units = $u['role'] === 'admin' ? db()->query("SELECT * FROM sas_units WHERE status='active' ORDER BY unit_name")->fetchAll() : [];
$page_title = 'Create announcement';
require __DIR__ . '/includes/header.php'; ?>
<section class="section">
    <div class="container" style="max-width:1000px"><a href="dashboard.php">← Dashboard</a>
        <div class="eyebrow mt-4">Content studio</div>
        <h1 class="display-6 fw-bold">Create announcement</h1>
        <p class="muted">Compose an official update. Add inline media and separate downloadable files.</p>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="form-panel"><input type="hidden" name="csrf"
                value="<?= csrf_token() ?>">
            <div class="row g-3">
                <?php if ($u['role'] === 'admin'): ?>
                    <div class="col-md-6"><label class="form-label">SAS Unit</label><select class="form-select"
                            name="unit_id" required>
                            <option value="">Choose unit</option><?php foreach ($units as $x): ?>
                                <option value="<?= $x['unit_id'] ?>"><?= e($x['unit_name']) ?></option><?php endforeach; ?>
                        </select></div><?php else: ?>
                    <div class="col-md-6"><label class="form-label">SAS Unit</label><input class="form-control"
                            value="<?= e($u['unit_name']) ?>" disabled>
                        <div class="form-text text-secondary">Assigned automatically from your account.</div>
                    </div><?php endif; ?>
                <div class="col-md-6"><label class="form-label">Category</label><select class="form-select"
                        name="category_id">
                        <option value="">Select category</option><?php foreach ($cats as $c): ?>
                            <option value="<?= $c['category_id'] ?>"><?= e($c['category_name']) ?></option><?php endforeach; ?>
                    </select></div>
                <div class="col-12"><label class="form-label">Announcement title</label><input class="form-control"
                        name="title" maxlength="220" required placeholder="A clear, descriptive headline"></div>
                <div class="col-12"><label class="form-label">Announcement content</label><textarea class="form-control"
                        name="content" rows="8" required
                        placeholder="Write the full announcement details..."></textarea>
                    <div class="form-text text-secondary">Plain text is stored and safely rendered. Use line breaks to
                        structure the post.</div>
                </div>
                <div class="col-md-4"><label class="form-label">Priority</label><select class="form-select"
                        name="priority">
                        <option value="normal">Normal</option>
                        <option value="important">Important</option>
                        <option value="urgent">Urgent</option>
                    </select></div>
                <div class="col-md-4"><label class="form-label">Event date and time</label><input class="form-control"
                        type="datetime-local" name="event_date"></div>
                <div class="col-md-4"><label class="form-label">Deadline</label><input class="form-control"
                        type="datetime-local" name="deadline"></div>
                <div class="col-md-6"><label class="form-label">Location</label><input class="form-control"
                        name="location" placeholder="Venue or office"></div>
                <div class="col-md-3"><label class="form-label">Publish date</label><input class="form-control"
                        type="datetime-local" name="publish_date"></div>
                <div class="col-md-3"><label class="form-label">Expiration date</label><input class="form-control"
                        type="datetime-local" name="expiry_date"></div>
                <div class="col-12">
                    <div class="composer-tools">
                        <h2 class="h6 fw-bold">Inline media</h2>
                        <p class="muted small">Images, MP4/WebM video, and common audio formats. These appear inside the
                            public announcement.</p><input class="form-control" type="file" name="media[]" multiple
                            accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,audio/mpeg,audio/wav,audio/ogg"
                            data-file-preview="#media-list">
                        <div id="media-list" class="mt-2"></div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="composer-tools">
                        <h2 class="h6 fw-bold">Downloadable attachments</h2>
                        <p class="muted small">PDF, Word, Excel, text, and ZIP files. These appear as download links.
                        </p><input class="form-control" type="file" name="attachments[]" multiple
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.zip" data-file-preview="#attachment-list">
                        <div id="attachment-list" class="mt-2"></div>
                    </div>
                </div>
                <div class="col-12 d-flex flex-wrap gap-2 justify-content-end"><button class="btn btn-outline-light"
                        name="action" value="draft">Save draft</button><button class="btn btn-cyan" name="action"
                        value="submit">Submit for approval →</button></div>
            </div>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>