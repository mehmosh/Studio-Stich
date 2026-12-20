<?php
/**
 * Database Connection Configuration
 * Studio Stitched - Group 3 Crochet E-Commerce Store
 * Compatible with standard XAMPP MySQL / MariaDB installations.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'group3_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    DB_HOST,
    DB_NAME,
    DB_CHARSET
);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Log the real error internally without exposing credentials to visitors
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Connection Error</title>'
        . '<style>body{font-family:system-ui,sans-serif;background:#FCF9F5;color:#29201E;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;}'
        . '.box{max-width:520px;background:#fff;border:1px solid #E8DCD2;border-radius:20px;padding:32px;text-align:center;}'
        . 'h1{margin-top:0;font-size:1.5rem;}p{line-height:1.6;color:#5D4E4A;}code{background:#F5EEE4;padding:2px 6px;border-radius:6px;}</style></head>'
        . '<body><div class="box"><h1>Database Unavailable</h1>'
        . '<p>We could not connect to the <code>group3_store</code> database. Please ensure MySQL is running in XAMPP and <code>database.sql</code> has been imported.</p>'
        . '</div></body></html>');
}
