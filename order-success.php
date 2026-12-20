<?php
/**
 * Order Confirmation Page — Studio Stitched
 * Displays verified order summary belonging strictly to the logged-in user.
 */
require_once __DIR__ . '/includes/auth.php';

require_login();

$orderId = (int)($_GET['order_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = ? AND user_id = ?');
$stmt->execute([$orderId, current_user_id()]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('warning', 'Order record not found.');
    redirect('account.php');
}

$itemsStmt = $pdo->prepare(
    'SELECT oi.*, p.name, p.image
     FROM order_items oi
     JOIN products p ON oi.product_id = p.product_id
     WHERE oi.order_id = ?'
);
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

$pageTitle  = 'Order Confirmed #' . $orderId . ' — Studio Stitched';
$activePage = 'account';

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width: 780px;">
        <div class="surface-card" style="text-align: center; background-color: var(--mint); border-color: var(--sage); margin-bottom: 28px;">
            <span class="eyebrow">Order Confirmed</span>
            <h1 style="font-size: 2.1rem;">Thank you for your handmade order!</h1>
            <p style="margin: 0 auto 14px; max-width: 520px; color: var(--chocolate-soft);">
                Order <strong>#<?php echo (int)$order['order_id']; ?></strong> has been received and saved. We&rsquo;ll prepare your crochet pieces with care.
            </p>
            <span class="badge <?php echo e(status_badge_class($order['status'])); ?>"><?php echo e($order['status']); ?></span>
        </div>

        <div class="surface-card">
            <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Order Summary</h2>
            <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 18px;">
                <strong>Deliver to:</strong> <?php echo e($order['customer_name'] ?? current_user_name()); ?> &mdash; <?php echo e($order['address']); ?><br>
                <strong>Payment:</strong> <?php echo e($order['payment_method'] ?? 'Cash on Delivery'); ?>
                <?php if (!empty($order['notes'])): ?>
                    <br><strong>Notes:</strong> <?php echo e($order['notes']); ?>
                <?php endif; ?>
            </p>

            <?php foreach ($items as $it): ?>
                <div class="summary-row" style="border-bottom: 1px solid var(--border-soft);">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="<?php echo e($it['image']); ?>" alt="<?php echo e($it['name']); ?>" class="admin-thumb">
                        <div>
                            <strong><?php echo e($it['name']); ?></strong><br>
                            <small style="color: var(--text-muted);">Qty: <?php echo (int)$it['quantity']; ?> &times; <?php echo e(format_pkr($it['price'])); ?></small>
                        </div>
                    </div>
                    <strong><?php echo e(format_pkr((float)$it['price'] * (int)$it['quantity'])); ?></strong>
                </div>
            <?php endforeach; ?>

            <div class="summary-row summary-total">
                <span>Total Paid / Payable</span>
                <span><?php echo e(format_pkr($order['total_amount'])); ?></span>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="account.php#orders" class="btn btn-primary">View My Orders</a>
                <a href="shop.php" class="btn btn-outline">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
