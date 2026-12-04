<?php
require_once __DIR__ . '/database.php';

function e(?string $v): string
{
  return htmlspecialchars($v ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  # ?? operator returns the value on the right operand if the left operand is null.
}

function redirect(string $path): never
{
  header('Location: ' . BASE_URL . '/' . $path);
  exit;
}

function flash(string $message, string $type = 'info'): void
{
  $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash(): ?array
{
  $f = $_SESSION['flash'] ?? null;  # assigning $f the value of the environmental variable $_SESSION or null if $_SESSION is null.
  unset($_SESSION['flash']);
  return $f;
}

function csrf_token(): string
{
  if (empty($_SESSION['csrf']))
    $_SESSION['csrf'] = bin2hex(random_bytes(32));

  return $_SESSION['csrf'];
}
function verify_csrf(): void
{
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(419);
    exit('Invalid request token. Please go back and retry.');
  }
}

function current_user(): ?array
{
  return $_SESSION['user'] ?? null;
}

function require_login(): void
{
  if (!current_user())
    redirect('login.php');
}

function require_role(array $roles): void
{
  require_login();

  if (!in_array(current_user()['role'], $roles, true)) {
    http_response_code(403);
    exit('Access denied.');
  }
}

function audit(string $action, string $description): void
{
  $u = current_user();
  $q = db()->prepare('INSERT INTO audit_logs(user_id,action,description) VALUES(?,?,?)');
  $q->execute([$u['user_id'] ?? null, $action, $description]);
}

function notify_user(?int $uid, string $message, string $link = ''): void
{
  db()->prepare('INSERT INTO notifications(user_id,message,link) VALUES(?,?,?)')->execute([$uid, $message, $link]);
}

function status_badge(string $s): string
{
  return '<span class="status status-' . e($s) . '">' . e(ucfirst($s)) . '</span>';
}

function upload_files(array $items, int $announcementId, string $bucket): void
{
  if (empty($items['name'][0]))
    return;

  $allowed = $bucket === 'media'
    ? ['image/jpeg' => 'image', 'image/png' => 'image', 'image/webp' => 'image', 'image/gif' => 'image', 'video/mp4' => 'video', 'video/webm' => 'video', 'audio/mpeg' => 'audio', 'audio/mp3' => 'audio', 'audio/wav' => 'audio', 'audio/ogg' => 'audio']
    : ['application/pdf' => 'document', 'application/msword' => 'document', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'document', 'application/vnd.ms-excel' => 'document', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'document', 'text/plain' => 'document', 'application/zip' => 'document'];
  
  $dir = UPLOAD_DIR . '/' . $bucket;

  if (!is_dir($dir))
    mkdir($dir, 0750, true);

  $finfo = new finfo(FILEINFO_MIME_TYPE);

  foreach ($items['name'] as $i => $original) {
    if ($items['error'][$i] === UPLOAD_ERR_NO_FILE)
      continue;

    if ($items['error'][$i] !== UPLOAD_ERR_OK)
      throw new RuntimeException('A file upload failed.');

    if ($items['size'][$i] > MAX_UPLOAD_BYTES)
      throw new RuntimeException('Each file must be 50 MB or smaller.');

    $tmp = $items['tmp_name'][$i];
    $mime = $finfo->file($tmp);

    if (!isset($allowed[$mime]))
      throw new RuntimeException('Unsupported file type: ' . e($original));

    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $stored = bin2hex(random_bytes(18)) . ($ext ? '.' . $ext : '');

    if (!move_uploaded_file($tmp, $dir . '/' . $stored))
      throw new RuntimeException('Could not save uploaded file.');

    $table = $bucket === 'media' ? 'announcement_media' : 'announcement_attachments';

    if ($bucket === 'media') {
      db()->prepare("INSERT INTO $table(announcement_id,media_kind,file_name,stored_name,mime_type,file_size) VALUES(?,?,?,?,?,?)")
        ->execute([$announcementId, $allowed[$mime], basename($original), $stored, $mime, $items['size'][$i]]);
    } else {
      db()->prepare("INSERT INTO $table(announcement_id,file_name,stored_name,mime_type,file_size) VALUES(?,?,?,?,?)")
        ->execute([$announcementId, basename($original), $stored, $mime, $items['size'][$i]]);
    }
  }
}

function format_date(?string $date): string
{
  return $date ? date('M j, Y · g:i A', strtotime($date)) : '—';
}
