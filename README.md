# SAS Connect — OMSU Lubang Campus

A PHP/MySQL campus announcements CMS starter implementation using XAMPP, PHP 8+, MySQL/MariaDB, HTML5, CSS3, Bootstrap 5 and vanilla JavaScript.

## Installation (XAMPP)
1. Copy the `sas_cms` folder into `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux).
2. Start Apache and MySQL in the XAMPP control panel.
3. Open phpMyAdmin and import `database/sas_cms.sql`.
4. Visit `http://localhost/sas_cms/setup.php` once to seed demo accounts.
5. Sign in at `http://localhost/sas_cms/login.php`.
6. Delete or restrict `setup.php` after setup. Change demo passwords before real use.

Default local DB config is `root` with an empty password. Update `includes/database.php` if your XAMPP MySQL credentials differ.

## Demo accounts
All initially use `ChangeMe123!`:
- `admin` — administrator
- `approver` — approver
- `registrar.manager` — unit manager assigned to Registrar

The seeded manager is only a demonstration. Create separate accounts for the remaining 10 units from User Management.

## Features implemented
- Public portal, announcement list/search/filter, unit pages, detail pages, calendar and archive.
- Role-based staff login: administrator, unit manager and approver.
- Unit manager unit scoping for create/list/edit.
- Announcement drafts and submission for approval.
- Approve, return, reject decisions with review history and user notification.
- Separate approved-content publishing/scheduling queue and CLI scheduler for scheduled publication/expiration.
- Inline image/video/audio upload and rendering.
- Separate downloadable PDF/Office/text/ZIP attachments.
- User, unit and category creation.
- Reports and audit log.
- PDO prepared statements, password hashing, CSRF tokens, escaped output and server-side MIME checks.

## Important production hardening still required
This is a complete classroom-project foundation, not a production-certified university deployment. Before hosting publicly:
- Add account edit/deactivate and password-change/reset flows.
- Configure `run_scheduled.php` to run every minute/hour using cron or Windows Task Scheduler for scheduled publication and automatic expiration.
- Add robust role/permission configuration and formally approve administrator publication authority.
- Add pagination, stronger rate limiting, upload quotas, malware scanning, and content moderation.
- Store uploads outside the web root (or deny direct access at the web server level); serve through controlled endpoints.
- Add database backup/restore tooling and automated scheduled publication/expiration (cron/Windows Task Scheduler).
- Add edit/delete management for units/categories and attachment removal.
- Add stronger event management (currently event entries are created by linking announcements with event dates; extend as needed).
- Enforce HTTPS, secure deployment config, least-privilege DB credentials, and a production error log.

## Upload limits
The PHP helper accepts files up to 50 MB each. Ensure `upload_max_filesize` and `post_max_size` in `php.ini` are configured accordingly. Accepted inline formats: JPEG, PNG, WebP, GIF, MP4, WebM, MP3, WAV and OGG. Attachments: PDF, DOC/DOCX, XLS/XLSX, TXT and ZIP.
