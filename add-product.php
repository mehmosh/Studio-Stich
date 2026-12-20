<?php
/**
 * Admin Add Product — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

$categories = $pdo->query('SELECT category_id, name FROM categories ORDER BY category_id ASC')->fetchAll();

$errors = [];
$form = [
    'name'        => '',
    'description' => '',
    'price'       => '',
    'stock'       => '10',
    'category_id' => $categories[0]['category_id'] ?? 1,
    'featured'    => 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token expired. Please try again.';
    } else {
        $form['name']        = trim((string)($_POST['name'] ?? ''));
        $form['description'] = trim((string)($_POST['description'] ?? ''));
        $form['price']       = trim((string)($_POST['price'] ?? ''));
        $form['stock']       = trim((string)($_POST['stock'] ?? '0'));
        $form['category_id'] = (int)($_POST['category_id'] ?? 0);
        $form['featured']    = isset($_POST['featured']) ? 1 : 0;

        if ($form['name'] === '') $errors['name'] = 'Product name is required.';
        if ($form['description'] === '') $errors['description'] = 'Product description is required.';
        if (!is_numeric($form['price']) || (float)$form['price'] <= 0) $errors['price'] = 'Enter a valid price in PKR.';
        if (!ctype_digit($form['stock']) && !(is_numeric($form['stock']) && (int)$form['stock'] >= 0)) {
            $errors['stock'] = 'Stock must be 0 or greater.';
        }
        if ($form['category_id'] <= 0) $errors['category_id'] = 'Select a category.';

        $imagePath = '';
        if (!empty($_FILES['image']['name'])) {
            [$ok, $res] = upload_product_image($_FILES['image']);
            if ($ok) {
                $imagePath = $res;
            } else {
                $errors['image'] = $res;
            }
        } else {
            $errors['image'] = 'Please upload a product image (JPG, PNG, or WEBP).';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO products (name, description, price, stock, image, category_id, featured)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $form['name'],
                $form['description'],
                (float)$form['price'],
                (int)$form['stock'],
                $imagePath,
                $form['category_id'],
                $form['featured'],
            ]);

            set_flash('success', 'Product "' . $form['name'] . '" was added to the catalogue.');
            redirect('products.php');
        }
    }
}

$pageTitle  = 'Add Product — Admin';
$activePage = 'admin';
$adminTab   = 'add-product';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Admin Panel</span>
        <h1>Add New Crochet Product</h1>
    </div>
</section>

<section class="section" style="padding-top: 34px;">
    <div class="container" style="max-width: 780px;">
        <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

        <div class="surface-card">
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" style="margin-bottom: 16px;"><?php echo e($errors['general']); ?></div>
            <?php endif; ?>

            <form action="add-product.php" method="post" enctype="multipart/form-data" novalidate>
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo e($form['name']); ?>" required>
                    <?php if (!empty($errors['name'])): ?><span class="field-error"><?php echo e($errors['name']); ?></span><?php endif; ?>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo (int)$cat['category_id']; ?>" <?php echo (int)$form['category_id'] === (int)$cat['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo e($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!empty($errors['category_id'])): ?><span class="field-error"><?php echo e($errors['category_id']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (PKR) *</label>
                        <input type="number" id="price" name="price" step="1" min="1" class="form-control" value="<?php echo e($form['price']); ?>" required>
                        <?php if (!empty($errors['price'])): ?><span class="field-error"><?php echo e($errors['price']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" min="0" class="form-control" value="<?php echo e($form['stock']); ?>" required>
                        <?php if (!empty($errors['stock'])): ?><span class="field-error"><?php echo e($errors['stock']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="image">Product Photo (JPG / PNG / WEBP, max 3 MB) *</label>
                        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                        <?php if (!empty($errors['image'])): ?><span class="field-error"><?php echo e($errors['image']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Handmade Description *</label>
                    <textarea id="description" name="description" class="form-control" required><?php echo e($form['description']); ?></textarea>
                    <?php if (!empty($errors['description'])): ?><span class="field-error"><?php echo e($errors['description']); ?></span><?php endif; ?>
                </div>

                <div class="form-group">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="featured" value="1" <?php echo $form['featured'] ? 'checked' : ''; ?>>
                        Feature this product on the homepage
                    </label>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
