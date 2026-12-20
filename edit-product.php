<?php
/**
 * Admin Edit Product — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

$productId = (int)($_GET['id'] ?? $_POST['product_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('error', 'Product not found.');
    redirect('products.php');
}

$categories = $pdo->query('SELECT category_id, name FROM categories ORDER BY category_id ASC')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token expired.';
    } else {
        $name        = trim((string)($_POST['name'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $price       = trim((string)($_POST['price'] ?? ''));
        $stock       = trim((string)($_POST['stock'] ?? '0'));
        $categoryId  = (int)($_POST['category_id'] ?? 0);
        $featured    = isset($_POST['featured']) ? 1 : 0;

        if ($name === '') $errors['name'] = 'Product name is required.';
        if ($description === '') $errors['description'] = 'Description is required.';
        if (!is_numeric($price) || (float)$price <= 0) $errors['price'] = 'Enter a valid price.';
        if (!is_numeric($stock) || (int)$stock < 0) $errors['stock'] = 'Stock cannot be negative.';
        if ($categoryId <= 0) $errors['category_id'] = 'Select a category.';

        $imagePath = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            [$ok, $res] = upload_product_image($_FILES['image']);
            if ($ok) {
                $imagePath = $res;
            } else {
                $errors['image'] = $res;
            }
        }

        if (empty($errors)) {
            $up = $pdo->prepare(
                'UPDATE products
                 SET name = ?, description = ?, price = ?, stock = ?, image = ?, category_id = ?, featured = ?
                 WHERE product_id = ?'
            );
            $up->execute([
                $name,
                $description,
                (float)$price,
                (int)$stock,
                $imagePath,
                $categoryId,
                $featured,
                $productId,
            ]);

            set_flash('success', 'Product "' . $name . '" updated successfully.');
            redirect('products.php');
        }

        // Preserve posted edits on validation failure
        $product['name']        = $name;
        $product['description'] = $description;
        $product['price']       = $price;
        $product['stock']       = $stock;
        $product['category_id'] = $categoryId;
        $product['featured']    = $featured;
    }
}

$pageTitle  = 'Edit Product — Admin';
$activePage = 'admin';
$adminTab   = 'products';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Admin Panel</span>
        <h1>Edit: <?php echo e($product['name']); ?></h1>
    </div>
</section>

<section class="section" style="padding-top: 34px;">
    <div class="container" style="max-width: 780px;">
        <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

        <div class="surface-card">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" style="margin-bottom: 16px;"><?php echo e($errors['general']); ?></div>
            <?php endif; ?>

            <form action="edit-product.php?id=<?php echo (int)$product['product_id']; ?>" method="post" enctype="multipart/form-data" novalidate>
                <?php echo csrf_field(); ?>
                <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">

                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo e($product['name']); ?>" required>
                    <?php if (!empty($errors['name'])): ?><span class="field-error"><?php echo e($errors['name']); ?></span><?php endif; ?>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo (int)$cat['category_id']; ?>" <?php echo (int)$product['category_id'] === (int)$cat['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo e($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (PKR) *</label>
                        <input type="number" id="price" name="price" step="1" min="1" class="form-control" value="<?php echo e((int)$product['price']); ?>" required>
                        <?php if (!empty($errors['price'])): ?><span class="field-error"><?php echo e($errors['price']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" min="0" class="form-control" value="<?php echo e((int)$product['stock']); ?>" required>
                        <?php if (!empty($errors['stock'])): ?><span class="field-error"><?php echo e($errors['stock']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="image">Replace Photo (Optional)</label>
                        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <?php if (!empty($errors['image'])): ?><span class="field-error"><?php echo e($errors['image']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 14px;">
                    <img src="../<?php echo e($product['image']); ?>" alt="Current photo" class="admin-thumb" style="width: 72px; height: 72px;">
                    <span style="font-size: 0.86rem; color: var(--text-muted);">Current image: <code><?php echo e($product['image']); ?></code></span>
                </div>

                <div class="form-group">
                    <label for="description">Handmade Description *</label>
                    <textarea id="description" name="description" class="form-control" required><?php echo e($product['description']); ?></textarea>
                    <?php if (!empty($errors['description'])): ?><span class="field-error"><?php echo e($errors['description']); ?></span><?php endif; ?>
                </div>

                <div class="form-group">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="featured" value="1" <?php echo (int)$product['featured'] === 1 ? 'checked' : ''; ?>>
                        Feature this product on the homepage
                    </label>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
