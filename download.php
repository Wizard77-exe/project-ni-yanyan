<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int) ($_GET['id'] ?? 0);
$q = db()->prepare("SELECT f.*,a.status FROM announcement_attachments f JOIN announcements a ON a.announcement_id=f.announcement_id WHERE f.attachment_id=?");
$q->execute([$id]);
$f = $q->fetch();
if (!$f || ($f['status'] !== 'published' && !current_user())) {
    http_response_code(404);
    exit;
}
$path = UPLOAD_DIR . '/attachments/' . $f['stored_name'];
if (!is_file($path)) {
    http_response_code(404);
    exit;
}
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . str_replace('"', '', basename($f['file_name'])) . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
