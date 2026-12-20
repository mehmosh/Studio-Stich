<?php
/**
 * Admin Dashboard — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalOrders   = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalUsers    = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalMessages = (int)$pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();

$recentOrders = $pdo->query(
    'SELECT o.order_id, o.order_date, o.total_amount, o.status,
            COALESCE(o.customer_name, u.name) AS customer_name
     FROM orders o
     LEFT JOIN users u ON o.user_id = u.user_id
     ORDER BY o.order_date DESC
     LIMIT 6'
)->fetchAll();

$pageTitle  = 'Admin Dashboard — Studio Stitched';
$activePage = 'admin';
$adminTab   = 'dashboard';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Admin Panel</span>
        <h1>Studio Stitched Dashboard</h1>
        <p class="section-subtitle">Manage handmade crochet products, customer orders, and studio enquiries.</p>
    </div>
</section>

<section class="section" style="padding-top: 34px;">
    <div class="container">
        <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

        <div class="admin-stats-grid">
            <div class="stat-card stat-card-accent-1">
                <div class="stat-label">Total Products</div>
                <div class="stat-value"><?php echo $totalProducts; ?></div>
            </div>
            <div class="stat-card stat-card-accent-2">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value"><?php echo $totalOrders; ?></div>
            </div>
            <div class="stat-card stat-card-accent-3">
                <div class="stat-label">Registered Users</div>
                <div class="stat-value"><?php echo $totalUsers; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Contact Messages</div>
                <div class="stat-value"><?php echo $totalMessages; ?></div>
            </div>
        </div>

        <div class="surface-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="font-size: 1.25rem; margin: 0;">Recent Orders</h2>
                <a href="orders.php" class="text-link">View all orders</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                            <tr><td colspan="6">No orders placed yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $ord): ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$ord['order_id']; ?></strong></td>
                                    <td><?php echo e($ord['customer_name']); ?></td>
                                    <td><?php echo e(date('M d, Y', strtotime($ord['order_date']))); ?></td>
                                    <td><?php echo e(format_pkr($ord['total_amount'])); ?></td>
                                    <td><span class="badge <?php echo e(status_badge_class($ord['status'])); ?>"><?php echo e($ord['status']); ?></span></td>
                                    <td><a href="order-details.php?id=<?php echo (int)$ord['order_id']; ?>" class="btn btn-soft btn-sm">Inspect</a></td>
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
