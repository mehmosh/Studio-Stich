<?php
/**
 * Shared Admin Sub-Navigation
 */
$adminTab = $adminTab ?? 'dashboard';
?>
<div class="admin-nav-bar" role="navigation" aria-label="Admin Navigation">
    <a href="index.php" class="filter-pill <?php echo $adminTab === 'dashboard' ? 'is-active' : ''; ?>">Dashboard</a>
    <a href="products.php" class="filter-pill <?php echo $adminTab === 'products' ? 'is-active' : ''; ?>">Products</a>
    <a href="add-product.php" class="filter-pill <?php echo $adminTab === 'add-product' ? 'is-active' : ''; ?>">+ Add Product</a>
    <a href="orders.php" class="filter-pill <?php echo $adminTab === 'orders' ? 'is-active' : ''; ?>">Orders</a>
    <a href="messages.php" class="filter-pill <?php echo $adminTab === 'messages' ? 'is-active' : ''; ?>">Messages</a>
    <a href="../index.php" class="filter-pill">View Storefront &rarr;</a>
</div>
