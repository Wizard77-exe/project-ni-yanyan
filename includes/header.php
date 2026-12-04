<?php require_once __DIR__ . '/functions.php';

$user = current_user();
$flash = get_flash(); ?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? APP_NAME) ?> · SAS Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark topbar">
        <div class="container-fluid px-lg-5">
            <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">
                <span class="brand-mark">S</span> SAS
                <span class="brand-accent">CONNECT</span>
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/announcements.php">Announcements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/calendar.php">Calendar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/archive.php">Archive</a>
                    </li>
                    <?php if ($user): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/logout.php">Sign out</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-cyan" href="<?= BASE_URL ?>/login.php">Staff login</a>
                        </li><?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <?php if ($flash): ?>
        <div class="container mt-3">
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        </div><?php endif; ?>
    <main>