<?php
/**
 * Session & User Authentication Helpers
 * Studio Stitched - Group 3 Crochet E-Commerce Store
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['user_role']);
}

function current_user_id(): int
{
    return (int)($_SESSION['user_id'] ?? 0);
}

function current_user_name(): string
{
    return (string)($_SESSION['user_name'] ?? 'Guest');
}

function current_user_role(): string
{
    return (string)($_SESSION['user_role'] ?? '');
}

function is_admin(): bool
{
    return is_logged_in() && current_user_role() === 'admin';
}

/**
 * Ensure user is authenticated before accessing protected pages (like checkout or account).
 */
function require_login(string $returnTo = ''): void
{
    if (is_logged_in()) {
        return;
    }

    if ($returnTo !== '' && strpos($returnTo, '://') === false && $returnTo[0] !== '/') {
        $_SESSION['redirect_after_login'] = $returnTo;
    }

    set_flash('warning', 'Please log in to continue.');
    redirect(url_for('login.php'));
}

/**
 * Populate session safely after verifying login credentials.
 */
function login_user_session(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']   = (int)$user['user_id'];
    $_SESSION['user_name'] = (string)$user['name'];
    $_SESSION['user_role'] = (string)$user['role'];
}
