<?php
/**
 * Reusable Product Card Component
 * Expects $product array with product_id, name, description, price, stock, image, featured, category_name.
 */
$inStock = ((int)$product['stock']) > 0;
$cardPrefix = base_prefix();
$returnTarget = $_SERVER['REQUEST_URI'] ?? ($cardPrefix . 'shop.php');
?>
<article class="product-card">
    <a href="<?php echo e($cardPrefix); ?>product.php?id=<?php echo (int)$product['product_id']; ?>" class="product-media">
        <img src="<?php echo e($cardPrefix . $product['image']); ?>" alt="<?php echo e($product['name']); ?>" loading="lazy">
        <?php if (!$inStock): ?>
            <span class="product-badge product-badge-out">Sold Out</span>
        <?php elseif ((int)$product['featured'] === 1): ?>
            <span class="product-badge">Best Seller</span>
        <?php endif; ?>
    </a>
    <div class="product-body">
        <span class="product-cat"><?php echo e($product['category_name'] ?? 'Handmade Crochet'); ?></span>
        <h3 class="product-title">
            <a href="<?php echo e($cardPrefix); ?>product.php?id=<?php echo (int)$product['product_id']; ?>">
                <?php echo e($product['name']); ?>
            </a>
        </h3>
        <p class="product-excerpt"><?php echo e($product['description']); ?></p>
        <div class="product-meta-row">
            <span class="product-price"><?php echo e(format_pkr($product['price'])); ?></span>
            <span class="product-stock <?php echo $inStock ? '' : 'is-out'; ?>">
                <?php echo $inStock ? ((int)$product['stock'] . ' in stock') : 'Out of stock'; ?>
            </span>
        </div>
        <div class="product-actions">
            <form action="<?php echo e($cardPrefix); ?>cart.php" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="redirect_to" value="<?php echo e($returnTarget); ?>">
                <button type="submit" class="btn btn-outline btn-sm btn-block" <?php echo $inStock ? '' : 'disabled'; ?>>
                    <?php echo $inStock ? 'Add to Bag' : 'Out of Stock'; ?>
                </button>
            </form>
            <a href="<?php echo e($cardPrefix); ?>product.php?id=<?php echo (int)$product['product_id']; ?>" class="btn btn-soft btn-sm">View</a>
        </div>
    </div>
</article>
