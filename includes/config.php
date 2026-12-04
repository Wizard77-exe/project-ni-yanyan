<?php
declare(strict_types=1);

define('APP_NAME', 'OMSU Lubang | SAS Connect');
define('BASE_URL', '/sas_cms');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads');
define('MAX_UPLOAD_BYTES', 50 * 1024 * 1024);

date_default_timezone_set('Asia/Manila');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}
