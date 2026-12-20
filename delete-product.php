<?php
/**
 * Admin Delete Product — POST + CSRF Protected
 */
require_once __DIR__ . '/../includes/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('products.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Security token expired.');
    redirect('products.php');
}

$productId = (int)($_POST['product_id'] ?? 0);
if ($productId <= 0) {
    set_flash('error', 'Invalid product specified.');
    redirect('products.php');
}

// Check if product is linked to existing orders
$checkStmt = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
$checkStmt->execute([$productId]);
if ((int)$checkStmt->fetchColumn() > 0) {
    set_flash('warning', 'This product appears in past customer orders and cannot be deleted. You can set its stock to 0 instead.');
    redirect('products.php');
}

$delStmt = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
$delStmt->execute([$productId]);

set_flash('success', 'Product deleted from catalogue.');
redirect('products.php');
