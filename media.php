<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int) ($_GET['id'] ?? 0);
$q = db()->prepare("SELECT m.*,a.status,a.expiry_date FROM announcement_media m JOIN announcements a ON a.announcement_id=m.announcement_id WHERE m.media_id=?");
$q->execute([$id]);
$m = $q->fetch();
if (!$m || ($m['status'] !== 'published' && (!current_user() || !in_array(current_user()['role'], ['admin', 'approver', 'manager'], true)))) {
    http_response_code(404);
    exit;
}
$path = UPLOAD_DIR . '/media/' . $m['stored_name'];
if (!is_file($path)) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $m['mime_type']);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
