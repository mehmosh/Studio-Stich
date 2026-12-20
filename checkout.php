<?php
/**
 * Checkout Page — Studio Stitched
 * Requires authenticated user. Uses MySQL transaction + row locks to create order and deduct stock atomically.
 */
require_once __DIR__ . '/includes/auth.php';

// Guests must log in first and then return to checkout
require_login('checkout.php');

$cart = get_cart_details($pdo);
if (empty($cart['items'])) {
    set_flash('warning', 'Your shopping bag is empty. Add items before checking out.');
    redirect('shop.php');
}

// Fetch logged-in user's saved profile details
$userStmt = $pdo->prepare('SELECT name, email, phone, address FROM users WHERE user_id = ?');
$userStmt->execute([current_user_id()]);
$user = $userStmt->fetch() ?: [];

$errors = [];
$form = [
    'customer_name'  => $user['name'] ?? current_user_name(),
    'email'          => $user['email'] ?? '',
    'phone'          => $user['phone'] ?? '',
    'address'        => $user['address'] ?? '',
    'payment_method' => 'Cash on Delivery',
    'notes'          => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token expired. Please try again.';
    } else {
        $form['customer_name']  = trim((string)($_POST['customer_name'] ?? ''));
        $form['email']          = trim((string)($_POST['email'] ?? ''));
        $form['phone']          = trim((string)($_POST['phone'] ?? ''));
        $form['address']        = trim((string)($_POST['address'] ?? ''));
        $form['payment_method'] = trim((string)($_POST['payment_method'] ?? 'Cash on Delivery'));
        $form['notes']          = trim((string)($_POST['notes'] ?? ''));

        $allowedMethods = ['Cash on Delivery', 'Bank Transfer', 'JazzCash / Easypaisa'];
        if (!in_array($form['payment_method'], $allowedMethods, true)) {
            $form['payment_method'] = 'Cash on Delivery';
        }

        if ($form['customer_name'] === '') {
            $errors['customer_name'] = 'Customer name is required.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required.';
        }
        if ($form['phone'] === '' || mb_strlen($form['phone']) < 7) {
            $errors['phone'] = 'A valid phone number is required.';
        }
        if ($form['address'] === '' || mb_strlen($form['address']) < 8) {
            $errors['address'] = 'Please provide your full delivery address.';
        }

        if (empty($errors)) {
            try {
                $pdo->beginTransaction();

                $sessionCart = $_SESSION['cart'] ?? [];
                if (empty($sessionCart)) {
                    throw new RuntimeException('Your bag is empty.');
                }

                $subtotal = 0.0;
                $verifiedItems = [];
                $lockStmt = $pdo->prepare('SELECT product_id, name, price, stock FROM products WHERE product_id = ? FOR UPDATE');

                foreach ($sessionCart as $pid => $qty) {
                    $pid = (int)$pid;
                    $qty = (int)$qty;
                    if ($pid <= 0 || $qty <= 0) {
                        continue;
                    }

                    $lockStmt->execute([$pid]);
                    $prod = $lockStmt->fetch();
                    if (!$prod) {
                        throw new RuntimeException('One of the items in your bag is no longer available.');
                    }
                    if ((int)$prod['stock'] < $qty) {
                        throw new RuntimeException(
                            'Insufficient stock for "' . $prod['name'] . '" (' . (int)$prod['stock'] . ' remaining).'
                        );
                    }

                    $price = (float)$prod['price'];
                    $subtotal += $price * $qty;
                    $verifiedItems[] = [
                        'product_id' => $pid,
                        'quantity'   => $qty,
                        'price'      => $price,
                    ];
                }

                if (empty($verifiedItems)) {
                    throw new RuntimeException('No valid items to order.');
                }

                $shipping = ($subtotal > 0 && $subtotal < 3500) ? 250.0 : 0.0;
                $grandTotal = $subtotal + $shipping;

                // Insert order
                $orderStmt = $pdo->prepare(
                    'INSERT INTO orders (user_id, order_date, total_amount, address, status, customer_name, email, phone, notes, payment_method)
                     VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $orderStmt->execute([
                    current_user_id(),
                    $grandTotal,
                    $form['address'],
                    'Pending',
                    $form['customer_name'],
                    $form['email'],
                    $form['phone'],
                    $form['notes'],
                    $form['payment_method'],
                ]);
                $orderId = (int)$pdo->lastInsertId();

                // Insert order items & deduct stock
                $itemStmt = $pdo->prepare(
                    'INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)'
                );
                $stockStmt = $pdo->prepare(
                    'UPDATE products SET stock = stock - ? WHERE product_id = ?'
                );

                foreach ($verifiedItems as $vi) {
                    $itemStmt->execute([$orderId, $vi['product_id'], $vi['quantity'], $vi['price']]);
                    $stockStmt->execute([$vi['quantity'], $vi['product_id']]);
                }

                $pdo->commit();

                // Clear shopping cart and send to confirmation
                $_SESSION['cart'] = [];
                redirect('order-success.php?order_id=' . $orderId);
            } catch (Throwable $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors['general'] = $ex instanceof RuntimeException
                    ? $ex->getMessage()
                    : 'Could not place your order right now. Please try again.';
            }
        }
    }
}

$pageTitle  = 'Checkout — Studio Stitched';
$activePage = 'cart';

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Checkout</span>
        <h1>Complete your handmade order</h1>
        <p class="section-subtitle">Confirm your delivery details and leave any custom yarn colour notes below.</p>
    </div>
</section>

<section class="section">
    <div class="container two-col-layout">
        <div class="surface-card">
            <h2 style="font-size: 1.35rem; margin-bottom: 18px;">Delivery &amp; Payment Details</h2>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" style="margin-bottom: 18px;"><?php echo e($errors['general']); ?></div>
            <?php endif; ?>

            <form action="checkout.php" method="post" data-validate-form novalidate>
                <?php echo csrf_field(); ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" class="form-control" value="<?php echo e($form['customer_name']); ?>" required>
                        <?php if (!empty($errors['customer_name'])): ?><span class="field-error"><?php echo e($errors['customer_name']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo e($form['email']); ?>" required>
                        <?php if (!empty($errors['email'])): ?><span class="field-error"><?php echo e($errors['email']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="phone">Phone / WhatsApp *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo e($form['phone']); ?>" required>
                        <?php if (!empty($errors['phone'])): ?><span class="field-error"><?php echo e($errors['phone']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" class="form-control">
                            <option value="Cash on Delivery" <?php echo $form['payment_method'] === 'Cash on Delivery' ? 'selected' : ''; ?>>Cash on Delivery</option>
                            <option value="Bank Transfer" <?php echo $form['payment_method'] === 'Bank Transfer' ? 'selected' : ''; ?>>Bank Transfer (Manual Confirmation)</option>
                            <option value="JazzCash / Easypaisa" <?php echo $form['payment_method'] === 'JazzCash / Easypaisa' ? 'selected' : ''; ?>>JazzCash / Easypaisa (Manual Confirmation)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" class="form-control" required><?php echo e($form['address']); ?></textarea>
                    <?php if (!empty($errors['address'])): ?><span class="field-error"><?php echo e($errors['address']); ?></span><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="notes">Order Notes &amp; Custom Colour Preferences (Optional)</label>
                    <textarea id="notes" name="notes" class="form-control" placeholder="e.g., Please make the bow pastel sage, or include a birthday note."><?php echo e($form['notes']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Place Handmade Order (<?php echo e(format_pkr($cart['grand_total'])); ?>)</button>
            </form>
        </div>

        <div class="surface-card" style="background-color: var(--cream);">
            <h2 style="font-size: 1.3rem; margin-bottom: 16px;">Your Bag Summary</h2>
            <?php foreach ($cart['items'] as $item): ?>
                <div class="summary-row" style="border-bottom: 1px solid var(--border-soft);">
                    <div>
                        <strong><?php echo e($item['name']); ?></strong><br>
                        <small style="color: var(--text-muted);">Qty: <?php echo (int)$item['quantity']; ?> &times; <?php echo e(format_pkr($item['price'])); ?></small>
                    </div>
                    <strong><?php echo e(format_pkr($item['line_total'])); ?></strong>
                </div>
            <?php endforeach; ?>

            <div class="summary-row" style="margin-top: 8px;">
                <span>Subtotal</span>
                <span><?php echo e(format_pkr($cart['subtotal'])); ?></span>
            </div>
            <div class="summary-row">
                <span>Delivery</span>
                <span><?php echo $cart['shipping'] > 0 ? e(format_pkr($cart['shipping'])) : 'Free'; ?></span>
            </div>
            <div class="summary-row summary-total">
                <span>Total Amount</span>
                <span><?php echo e(format_pkr($cart['grand_total'])); ?></span>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
