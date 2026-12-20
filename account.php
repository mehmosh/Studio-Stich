<?php
/**
 * Customer Account & Order History — Studio Stitched
 * Displays only the authenticated user's profile and own orders.
 */
require_once __DIR__ . '/includes/auth.php';

require_login('account.php');

$userStmt = $pdo->prepare('SELECT user_id, name, email, phone, address, role, created_at FROM users WHERE user_id = ?');
$userStmt->execute([current_user_id()]);
$user = $userStmt->fetch();

if (!$user) {
    redirect('logout.php');
}

// Fetch ONLY this user's orders
$ordersStmt = $pdo->prepare(
    'SELECT order_id, order_date, total_amount, address, status, payment_method, notes
     FROM orders
     WHERE user_id = ?
     ORDER BY order_date DESC'
);
$ordersStmt->execute([current_user_id()]);
$orders = $ordersStmt->fetchAll();

// Fetch items per order securely
$orderItemsMap = [];
if (!empty($orders)) {
    $orderIds = array_map(static fn($o) => (int)$o['order_id'], $orders);
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $itemsStmt = $pdo->prepare(
        "SELECT oi.order_id, oi.quantity, oi.price, p.name, p.image
         FROM order_items oi
         JOIN products p ON oi.product_id = p.product_id
         WHERE oi.order_id IN ($placeholders)"
    );
    $itemsStmt->execute($orderIds);
    foreach ($itemsStmt->fetchAll() as $row) {
        $orderItemsMap[(int)$row['order_id']][] = $row;
    }
}

$pageTitle  = 'My Account — Studio Stitched';
$activePage = 'account';

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div>
            <span class="eyebrow">Customer Account</span>
            <h1>Hello, <?php echo e($user['name']); ?></h1>
            <p class="section-subtitle">View your saved details and track your handmade crochet orders.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <?php if (is_admin()): ?>
                <a href="admin/index.php" class="btn btn-rose btn-sm">Open Admin Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-outline btn-sm">Sign Out</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container two-col-layout" style="grid-template-columns: 0.75fr 1.45fr;">
        <!-- Profile Card -->
        <div class="surface-card" style="background-color: var(--cream);">
            <h2 style="font-size: 1.25rem; margin-bottom: 16px;">Profile Details</h2>
            <div style="display: grid; gap: 12px; font-size: 0.94rem;">
                <div><strong>Name:</strong><br><?php echo e($user['name']); ?></div>
                <div><strong>Email:</strong><br><?php echo e($user['email']); ?></div>
                <div><strong>Phone:</strong><br><?php echo e($user['phone']); ?></div>
                <div><strong>Default Address:</strong><br><?php echo e($user['address']); ?></div>
                <div><strong>Member Since:</strong><br><?php echo e(date('M d, Y', strtotime($user['created_at']))); ?></div>
            </div>
        </div>

        <!-- Order History -->
        <div class="surface-card" id="orders">
            <h2 style="font-size: 1.25rem; margin-bottom: 16px;">My Orders (<?php echo count($orders); ?>)</h2>

            <?php if (empty($orders)): ?>
                <p style="color: var(--text-muted); margin-bottom: 18px;">You haven&rsquo;t placed any orders yet.</p>
                <a href="shop.php" class="btn btn-primary btn-sm">Explore Handmade Shop</a>
            <?php else: ?>
                <div style="display: grid; gap: 18px;">
                    <?php foreach ($orders as $ord): ?>
                        <?php $oid = (int)$ord['order_id']; ?>
                        <div style="border: 1px solid var(--border-soft); border-radius: 16px; padding: 18px; background: var(--ivory);">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                                <div>
                                    <strong>Order #<?php echo $oid; ?></strong>
                                    <span style="color: var(--text-muted); font-size: 0.86rem; margin-left: 8px;">
                                        <?php echo e(date('M d, Y g:i A', strtotime($ord['order_date']))); ?>
                                    </span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="badge <?php echo e(status_badge_class($ord['status'])); ?>">
                                        <?php echo e($ord['status']); ?>
                                    </span>
                                    <strong><?php echo e(format_pkr($ord['total_amount'])); ?></strong>
                                </div>
                            </div>

                            <p style="font-size: 0.86rem; color: var(--text-muted); margin-bottom: 10px;">
                                <strong>Delivery to:</strong> <?php echo e($ord['address']); ?> &middot;
                                <strong>Payment:</strong> <?php echo e($ord['payment_method'] ?? 'Cash on Delivery'); ?>
                            </p>

                            <?php if (!empty($orderItemsMap[$oid])): ?>
                                <div style="display: grid; gap: 8px; border-top: 1px solid var(--border-soft); padding-top: 10px;">
                                    <?php foreach ($orderItemsMap[$oid] as $item): ?>
                                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.9rem;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover;">
                                                <span><?php echo e($item['name']); ?> &times; <?php echo (int)$item['quantity']; ?></span>
                                            </div>
                                            <span><?php echo e(format_pkr((float)$item['price'] * (int)$item['quantity'])); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
