<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

function admin_session_key(): string
{
    global $config;
    return $config['app']['admin_session_key'];
}

function admin_id(): ?int
{
    $key = admin_session_key();
    return isset($_SESSION[$key]) ? (int) $_SESSION[$key] : null;
}

function require_admin(): void
{
    if (admin_id() === null) {
        redirect('/admin/login.php');
    }
}

function login_admin(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT id, password_hash FROM admins WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        return false;
    }

    $_SESSION[admin_session_key()] = (int) $admin['id'];
    return true;
}

function logout_admin(): void
{
    unset($_SESSION[admin_session_key()]);
}
