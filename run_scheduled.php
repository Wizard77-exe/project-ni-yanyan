<?php
// Run this script from cron or Windows Task Scheduler (CLI only).
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}
require_once __DIR__ . '/includes/functions.php';
$due = db()->query("SELECT announcement_id,event_date,location FROM announcements WHERE status='scheduled' AND publish_date<=NOW() AND (expiry_date IS NULL OR expiry_date>NOW())")->fetchAll();
foreach ($due as $a) {
    db()->prepare("UPDATE announcements SET status='published' WHERE announcement_id=?")->execute([$a['announcement_id']]);
    if ($a['event_date'])
        db()->prepare("INSERT INTO events(announcement_id,start_date,location) VALUES(?,?,?) ON DUPLICATE KEY UPDATE start_date=VALUES(start_date),location=VALUES(location)")->execute([$a['announcement_id'], $a['event_date'], $a['location']]);
}
db()->exec("UPDATE announcements SET status='archived' WHERE status='published' AND expiry_date IS NOT NULL AND expiry_date<NOW()");
echo count($due) . " scheduled announcements published.\\n";
