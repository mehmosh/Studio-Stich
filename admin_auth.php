<?php
/**
 * Admin Role Authorization Guard
 * Must be included at the top of every admin/* PHP page.
 */

require_once __DIR__ . '/auth.php';

function require_admin(): void
{
    if (!is_logged_in()) {
        $_SESSION['redirect_after_login'] = 'admin/index.php';
        set_flash('warning', 'Please sign in with an administrator account to access the dashboard.');
        redirect(url_for('login.php'));
    }

    if (current_user_role() !== 'admin') {
        http_response_code(403);
        set_flash('error', 'Access denied. Administrator privileges are required.');
        redirect(url_for('index.php'));
    }
}

require_admin();
