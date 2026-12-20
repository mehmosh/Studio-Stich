<?php
/**
 * Admin Product Management — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

$products = $pdo->query(
    'SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.category_id
     ORDER BY p.product_id DESC'
)->fetchAll();

$pageTitle  = 'Manage Products — Admin';
$activePage = 'admin';
$adminTab   = 'products';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <span class="eyebrow">Admin Panel</span>
            <h1>Products Catalogue (<?php echo count($products); ?>)</h1>
        </div>
        <a href="add-product.php" class="btn btn-primary">+ Add New Product</a>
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
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $prod): ?>
                            <tr>
                                <td><img src="../<?php echo e($prod['image']); ?>" alt="<?php echo e($prod['name']); ?>" class="admin-thumb"></td>
                                <td><strong><?php echo e($prod['name']); ?></strong></td>
                                <td><?php echo e($prod['category_name'] ?? 'Uncategorized'); ?></td>
                                <td><?php echo e(format_pkr($prod['price'])); ?></td>
                                <td><?php echo (int)$prod['stock']; ?></td>
                                <td>
                                    <?php if ((int)$prod['featured'] === 1): ?>
                                        <span class="badge badge-processing">Featured</span>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.84rem;">Standard</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="edit-product.php?id=<?php echo (int)$prod['product_id']; ?>" class="btn btn-soft btn-sm">Edit</a>
                                        <form action="delete-product.php" method="post" onsubmit="return confirm('Delete this product?');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="product_id" value="<?php echo (int)$prod['product_id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
