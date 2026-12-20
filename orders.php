<?php
/**
 * Admin Orders List — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

$orders = $pdo->query(
    'SELECT o.*, COALESCE(o.customer_name, u.name) AS customer_name, COALESCE(o.email, u.email) AS customer_email
     FROM orders o
     LEFT JOIN users u ON o.user_id = u.user_id
     ORDER BY o.order_date DESC'
)->fetchAll();

$pageTitle  = 'Manage Orders — Admin';
$activePage = 'admin';
$adminTab   = 'orders';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Admin Panel</span>
        <h1>Customer Orders (<?php echo count($orders); ?>)</h1>
    </div>
</section>

<section class="section" style="padding-top: 34px;">
    <div class="container">
        <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

        <div class="surface-card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr><td colspan="7">No orders found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $ord): ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$ord['order_id']; ?></strong></td>
                                    <td>
                                        <?php echo e($ord['customer_name']); ?><br>
                                        <small style="color: var(--text-muted);"><?php echo e($ord['customer_email']); ?></small>
                                    </td>
                                    <td><?php echo e(date('M d, Y g:i A', strtotime($ord['order_date']))); ?></td>
                                    <td><strong><?php echo e(format_pkr($ord['total_amount'])); ?></strong></td>
                                    <td><?php echo e($ord['payment_method'] ?? 'Cash on Delivery'); ?></td>
                                    <td><span class="badge <?php echo e(status_badge_class($ord['status'])); ?>"><?php echo e($ord['status']); ?></span></td>
                                    <td><a href="order-details.php?id=<?php echo (int)$ord['order_id']; ?>" class="btn btn-soft btn-sm">View &amp; Update</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
