<?php
/**
 * Shopping Bag / Cart — Studio Stitched
 * Session-backed cart with strict stock limits, quantity updates, and removal.
 */
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Security token expired. Please try again.');
        redirect('cart.php');
    }

    $action    = (string)($_POST['action'] ?? '');
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity  = (int)($_POST['quantity'] ?? 1);
    $redirectTo = trim((string)($_POST['redirect_to'] ?? 'cart.php'));

    // Keep redirect strictly local relative
    if ($redirectTo === '' || strpos($redirectTo, '://') !== false || $redirectTo[0] === '/') {
        $redirectTo = 'cart.php';
    }

    if ($action === 'add') {
        [$ok, $msg] = add_to_cart($pdo, $productId, $quantity);
        set_flash($ok ? 'success' : 'warning', $msg);
        redirect($redirectTo);
    } elseif ($action === 'update') {
        [$ok, $msg] = update_cart_item($pdo, $productId, $quantity);
        set_flash($ok ? 'success' : 'warning', $msg);
        redirect('cart.php');
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$productId]);
        set_flash('success', 'Item removed from your shopping bag.');
        redirect('cart.php');
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
        set_flash('success', 'Your shopping bag has been cleared.');
        redirect('cart.php');
    }
}

$cart = get_cart_details($pdo);
$pageTitle  = 'Your Shopping Bag — Studio Stitched';
$activePage = 'cart';

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Shopping Bag</span>
        <h1>Your handmade bag (<?php echo (int)$cart['total_qty']; ?>)</h1>
        <p class="section-subtitle">Free nationwide shipping on orders of Rs 3,500 or more.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cart['items'])): ?>
            <div class="surface-card" style="text-align: center; padding: 56px 24px;">
                <h2>Your shopping bag is empty</h2>
                <p class="section-subtitle" style="margin: 0 auto 24px;">
                    Explore our crochet keychains, pouches, coasters, and eternal tulip bouquets to add your first handmade piece.
                </p>
                <a href="shop.php" class="btn btn-primary">Browse the Shop</a>
            </div>
        <?php else: ?>
            <div class="two-col-layout">
                <!-- Cart Items List -->
                <div class="surface-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h2 style="font-size: 1.25rem; margin: 0;">Selected Pieces</h2>
                        <form action="cart.php" method="post">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn btn-soft btn-sm">Clear Bag</button>
                        </form>
                    </div>

                    <?php foreach ($cart['items'] as $item): ?>
                        <div class="cart-item-row">
                            <a href="product.php?id=<?php echo (int)$item['product_id']; ?>">
                                <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" class="cart-thumb">
                            </a>

                            <div>
                                <span class="product-cat" style="margin-bottom: 2px;"><?php echo e($item['category_name']); ?></span>
                                <h3 style="font-size: 1rem; margin-bottom: 4px;">
                                    <a href="product.php?id=<?php echo (int)$item['product_id']; ?>"><?php echo e($item['name']); ?></a>
                                </h3>
                                <span style="font-size: 0.88rem; color: var(--text-muted);">
                                    <?php echo e(format_pkr($item['price'])); ?> each &middot; <?php echo (int)$item['stock']; ?> available
                                </span>
                            </div>

                            <form action="cart.php" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?php echo (int)$item['product_id']; ?>">
                                <div class="qty-control" data-qty-control data-auto-submit="true">
                                    <button type="button" class="qty-btn" data-qty-dec aria-label="Decrease">&minus;</button>
                                    <input type="number" name="quantity" value="<?php echo (int)$item['quantity']; ?>" min="1" max="<?php echo (int)$item['stock']; ?>" class="qty-input" aria-label="Quantity">
                                    <button type="button" class="qty-btn" data-qty-inc aria-label="Increase">+</button>
                                </div>
                            </form>

                            <strong style="font-family: var(--font-heading); white-space: nowrap;">
                                <?php echo e(format_pkr($item['line_total'])); ?>
                            </strong>

                            <form action="cart.php" method="post">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo (int)$item['product_id']; ?>">
                                <button type="submit" class="btn btn-soft btn-sm" aria-label="Remove <?php echo e($item['name']); ?>">Remove</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Summary Card -->
                <div class="surface-card" style="background-color: var(--cream);">
                    <h2 style="font-size: 1.3rem; margin-bottom: 18px;">Order Summary</h2>
                    <div class="summary-row">
                        <span>Items (<?php echo (int)$cart['total_qty']; ?>)</span>
                        <span><?php echo e(format_pkr($cart['subtotal'])); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery (Pakistan)</span>
                        <span><?php echo $cart['shipping'] > 0 ? e(format_pkr($cart['shipping'])) : 'Free'; ?></span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Grand Total</span>
                        <span><?php echo e(format_pkr($cart['grand_total'])); ?></span>
                    </div>

                    <div style="margin-top: 22px; display: grid; gap: 10px;">
                        <a href="checkout.php" class="btn btn-primary btn-block">
                            <?php echo is_logged_in() ? 'Proceed to Checkout' : 'Sign In to Checkout'; ?>
                        </a>
                        <a href="shop.php" class="btn btn-outline btn-block">Continue Shopping</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
