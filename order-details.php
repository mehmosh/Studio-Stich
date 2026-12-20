<?php
/**
 * Admin Order Details & Status Update — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

$orderId = (int)($_GET['id'] ?? $_POST['order_id'] ?? 0);
$allowedStatuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Security token expired.');
        redirect('order-details.php?id=' . $orderId);
    }

    $newStatus = trim((string)($_POST['status'] ?? ''));
    if (in_array($newStatus, $allowedStatuses, true) && $orderId > 0) {
        $up = $pdo->prepare('UPDATE orders SET status = ? WHERE order_id = ?');
        $up->execute([$newStatus, $orderId]);
        set_flash('success', 'Order #' . $orderId . ' status updated to ' . $newStatus . '.');
    } else {
        set_flash('error', 'Invalid status selected.');
    }
    redirect('order-details.php?id=' . $orderId);
}

$stmt = $pdo->prepare(
    'SELECT o.*, u.name AS account_name, u.email AS account_email, u.phone AS account_phone
     FROM orders o
     LEFT JOIN users u ON o.user_id = u.user_id
     WHERE o.order_id = ?'
);
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('orders.php');
}

$itemsStmt = $pdo->prepare(
    'SELECT oi.*, p.name, p.image
     FROM order_items oi
     JOIN products p ON oi.product_id = p.product_id
     WHERE oi.order_id = ?'
);
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

$pageTitle  = 'Order #' . $orderId . ' Details — Admin';
$activePage = 'admin';
$adminTab   = 'orders';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div>
            <span class="eyebrow">Order #<?php echo (int)$order['order_id']; ?></span>
            <h1>Order Details</h1>
        </div>
        <a href="orders.php" class="btn btn-outline btn-sm">&larr; All Orders</a>
    </div>
</section>

<section class="section" style="padding-top: 34px;">
    <div class="container">
        <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

        <div class="two-col-layout">
            <div class="surface-card">
                <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Ordered Items</h2>
                <?php foreach ($items as $item): ?>
                    <div class="summary-row" style="border-bottom: 1px solid var(--border-soft);">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <img src="../<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" class="admin-thumb">
                            <div>
                                <strong><?php echo e($item['name']); ?></strong><br>
                                <small style="color: var(--text-muted);">Qty: <?php echo (int)$item['quantity']; ?> &times; <?php echo e(format_pkr($item['price'])); ?></small>
                            </div>
                        </div>
                        <strong><?php echo e(format_pkr((float)$item['price'] * (int)$item['quantity'])); ?></strong>
                    </div>
                <?php endforeach; ?>
                <div class="summary-row summary-total">
                    <span>Order Total</span>
                    <span><?php echo e(format_pkr($order['total_amount'])); ?></span>
                </div>
            </div>

            <div class="surface-card" style="background-color: var(--cream);">
                <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Customer &amp; Status</h2>
                <div style="display: grid; gap: 10px; font-size: 0.92rem; margin-bottom: 20px;">
                    <div><strong>Customer:</strong> <?php echo e($order['customer_name'] ?: $order['account_name']); ?></div>
                    <div><strong>Email:</strong> <?php echo e($order['email'] ?: $order['account_email']); ?></div>
                    <div><strong>Phone:</strong> <?php echo e($order['phone'] ?: $order['account_phone']); ?></div>
                    <div><strong>Address:</strong> <?php echo e($order['address']); ?></div>
                    <div><strong>Payment:</strong> <?php echo e($order['payment_method'] ?? 'Cash on Delivery'); ?></div>
                    <?php if (!empty($order['notes'])): ?>
                        <div><strong>Custom Notes:</strong> <?php echo e($order['notes']); ?></div>
                    <?php endif; ?>
                    <div><strong>Placed on:</strong> <?php echo e(date('M d, Y g:i A', strtotime($order['order_date']))); ?></div>
                </div>

                <form action="order-details.php?id=<?php echo (int)$order['order_id']; ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="order_id" value="<?php echo (int)$order['order_id']; ?>">
                    <div class="form-group">
                        <label for="status">Update Order Status</label>
                        <select id="status" name="status" class="form-control">
                            <?php foreach ($allowedStatuses as $st): ?>
                                <option value="<?php echo e($st); ?>" <?php echo $order['status'] === $st ? 'selected' : ''; ?>>
                                    <?php echo e($st); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
