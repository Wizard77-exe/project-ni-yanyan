<?php
require_once __DIR__ . '/includes/functions.php';
$created = false;
$error = '';
try {
  $count = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
  if ($count === 0) {
    $units = db()->query('SELECT unit_id,slug FROM sas_units')->fetchAll(PDO::FETCH_KEY_PAIR);
    $hash = password_hash('ChangeMe123!', PASSWORD_DEFAULT);
    $q = db()->prepare('INSERT INTO users(unit_id,full_name,username,email,password,role) VALUES(?,?,?,?,?,?)');
    $q->execute([null, 'System Administrator', 'admin', 'admin@example.local', $hash, 'admin']);
    $q->execute([$units['registrar'], 'Registrar Manager', 'registrar.manager', 'registrar@example.local', $hash, 'manager']);
    $q->execute([null, 'SAS Approver', 'approver', 'approver@example.local', $hash, 'approver']);
    $created = true;
  }
} catch (Throwable $e) {
  $error = $e->getMessage();
}
?><!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>SAS CMS Setup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">
  <div class="container py-5">
    <div class="card bg-secondary text-light p-4">
      <h1> SAS Connect setup</h1><?php if ($error): ?>
        <p><?= e($error) ?></p><?php else: ?>
        <p>Database seed completed.
          <?= $created ? 'Demo accounts created.' : 'Existing users detected; no accounts changed.' ?></p>
        <p><b>Initial password:</b> ChangeMe123!</p>
        <ul>
          <li>admin</li>
          <li>approver</li>
          <li>registrar.manager</li>
        </ul>
        <p>Import database/sas_cms.sql first. Sign in and change the demo passwords immediately. Delete or restrict
          setup.php after installation.</p><a href="login.php" class="btn btn-info">Go to login</a><?php endif; ?>
    </div>
  </div>
</body>

</html>