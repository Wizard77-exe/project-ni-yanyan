<?php
require_once __DIR__ . '/functions.php';

function login_user(string $username, string $password): bool # returns a boolean
{
    $q = db()->prepare("SELECT u.*,s.unit_name 
                        FROM users u 
                        LEFT JOIN sas_units s ON s.unit_id=u.unit_id 
                        WHERE username=? AND u.status='active' 
                        LIMIT 1"
    );

    $q->execute([$username]);
    $u = $q->fetch();

    if (!$u || !password_verify($password, $u['password']))
        return false;

    session_regenerate_id(true);
    unset($u['password']);

    $_SESSION['user'] = $u;

    audit('login', 'User signed in');
    return true;
}

function logout_user(): void
{
    if (current_user())
        audit('logout', 'User signed out');

    $_SESSION = [];
    session_destroy();
}
