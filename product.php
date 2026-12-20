<?php
/**
 * Product Detail Page — Studio Stitched
 * Displays full details, live stock, quantity selector, Add to Bag, and related items.
 */
require_once __DIR__ . '/includes/auth.php';

$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    set_flash('warning', 'Please select a product to view.');
    redirect('shop.php');
}

$stmt = $pdo->prepare(
    'SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.category_id
     WHERE p.product_id = ?'
);
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    set_flash('error', 'That crochet item could not be found.');
    redirect('shop.php');
}

// Related products
$relStmt = $pdo->prepare(
    'SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.category_id
     WHERE p.product_id != ?
     ORDER BY (p.category_id = ?) DESC, p.featured DESC
     LIMIT 4'
);
$relStmt->execute([$productId, (int)$product['category_id']]);
$relatedProducts = $relStmt->fetchAll();

$pageTitle  = $product['name'] . ' — Studio Stitched';
$activePage = 'shop';
$stock      = (int)$product['stock'];
$inStock    = $stock > 0;

include __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: 38px;">
    <div class="container">
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 24px;">
            <a href="index.php">Home</a> /
            <a href="shop.php">Shop</a> /
            <a href="shop.php?category=<?php echo (int)$product['category_id']; ?>"><?php echo e($product['category_name']); ?></a> /
            <span><?php echo e($product['name']); ?></span>
        </p>

        <div class="product-detail-grid">
            <div class="product-detail-photo">
                <img src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>">
            </div>

            <div>
                <span class="eyebrow"><?php echo e($product['category_name']); ?></span>
                <h1 style="font-size: clamp(1.85rem, 3vw, 2.5rem);"><?php echo e($product['name']); ?></h1>
                <div class="detail-price"><?php echo e(format_pkr($product['price'])); ?></div>

                <p style="margin-bottom: 18px;">
                    <span class="badge <?php echo $inStock ? 'badge-delivered' : 'badge-cancelled'; ?>">
                        <?php echo $inStock ? ('In Stock &middot; ' . $stock . ' available') : 'Currently Out of Stock'; ?>
                    </span>
                    <?php if ((int)$product['featured'] === 1): ?>
                        <span class="badge badge-processing" style="margin-left: 6px;">Best Seller</span>
                    <?php endif; ?>
                </p>

                <p style="color: var(--chocolate-soft); font-size: 1.02rem; line-height: 1.75; margin-bottom: 26px;">
                    <?php echo nl2br(e($product['description'])); ?>
                </p>

                <?php if ($inStock): ?>
                    <form action="cart.php" method="post" style="display: flex; flex-wrap: wrap; align-items: center; gap: 14px;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
                        <input type="hidden" name="redirect_to" value="product.php?id=<?php echo (int)$product['product_id']; ?>">

                        <div class="qty-control" data-qty-control>
                            <button type="button" class="qty-btn" data-qty-dec aria-label="Decrease quantity">&minus;</button>
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $stock; ?>" class="qty-input" aria-label="Quantity">
                            <button type="button" class="qty-btn" data-qty-inc aria-label="Increase quantity">+</button>
                        </div>

                        <button type="submit" class="btn btn-primary">Add to Shopping Bag</button>
                        <a href="cart.php" class="btn btn-outline">View Bag</a>
                    </form>
                <?php else: ?>
                    <button type="button" class="btn btn-primary" disabled>Out of Stock</button>
                <?php endif; ?>

                <div class="detail-care-box">
                    <h3 style="font-size: 0.98rem; margin-bottom: 8px;">Handmade Details &amp; Delivery</h3>
                    <ul style="margin: 0; padding-left: 18px; font-size: 0.9rem; color: var(--text-muted); display: grid; gap: 6px;">
                        <li>Crafted by hand with soft, durable yarn.</li>
                        <li>Free delivery across Pakistan on orders over Rs 3,500 (otherwise Rs 250 flat).</li>
                        <li>Want custom colours? Mention your palette in the order notes at checkout.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 20px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">You Might Also Love</span>
                <h2 class="section-title">More handmade pieces</h2>
            </div>
            <a href="shop.php" class="text-link">Browse all</a>
        </div>
        <div class="product-grid">
            <?php foreach ($relatedProducts as $product): ?>
                <?php include __DIR__ . '/includes/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
