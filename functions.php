<?php
/**
 * Shared Helper Functions
 * Studio Stitched - Group 3 Crochet E-Commerce Store
 */

/**
 * Escape HTML entities safely for output.
 */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Format numeric amount in Pakistani Rupees (PKR).
 */
function format_pkr($amount): string
{
    return 'Rs ' . number_format((float)$amount, 0);
}

/**
 * Determine relative base path prefix ('./' or '../') depending on whether current script is inside /admin/.
 */
function base_prefix(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    return (strpos($scriptName, '/admin/') !== false) ? '../' : '';
}

/**
 * Build a safe relative URL from the current page to a project path.
 */
function url_for(string $path): string
{
    return base_prefix() . ltrim($path, '/');
}

/**
 * Redirect helper and exit cleanly.
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Generate or return the session CSRF token.
 */
function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate submitted CSRF token using timing-safe comparison.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Render hidden CSRF input field.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(generate_csrf_token()) . '">';
}

/**
 * Store a flash notification in the session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and clear the flash notification.
 */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Return total number of items currently in the shopping cart.
 */
function get_cart_count(): int
{
    if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }
    $count = 0;
    foreach ($_SESSION['cart'] as $qty) {
        $count += max(0, (int)$qty);
    }
    return $count;
}

/**
 * Fetch detailed cart items joined against live product data in MySQL.
 * Automatically trims quantities that exceed current stock or removes unavailable products.
 */
function get_cart_details(PDO $pdo): array
{
    $sessionCart = $_SESSION['cart'] ?? [];
    if (empty($sessionCart) || !is_array($sessionCart)) {
        return [
            'items'       => [],
            'total_qty'   => 0,
            'subtotal'    => 0.0,
            'shipping'    => 0.0,
            'grand_total' => 0.0,
        ];
    }

    $ids = array_values(array_filter(array_map('intval', array_keys($sessionCart)), static fn($id) => $id > 0));
    if (empty($ids)) {
        $_SESSION['cart'] = [];
        return [
            'items'       => [],
            'total_qty'   => 0,
            'subtotal'    => 0.0,
            'shipping'    => 0.0,
            'grand_total' => 0.0,
        ];
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare(
        "SELECT p.product_id, p.name, p.price, p.stock, p.image, c.name AS category_name
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.category_id
         WHERE p.product_id IN ($placeholders)"
    );
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    $productMap = [];
    foreach ($products as $prod) {
        $productMap[(int)$prod['product_id']] = $prod;
    }

    $items = [];
    $subtotal = 0.0;
    $totalQty = 0;
    $updatedCart = [];

    foreach ($ids as $pid) {
        if (!isset($productMap[$pid])) {
            continue;
        }
        $prod = $productMap[$pid];
        $stock = (int)$prod['stock'];
        $requestedQty = (int)($sessionCart[$pid] ?? 0);

        if ($stock <= 0 || $requestedQty <= 0) {
            continue;
        }

        $qty = min($requestedQty, $stock);
        $lineTotal = (float)$prod['price'] * $qty;
        $updatedCart[$pid] = $qty;

        $items[] = [
            'product_id'    => $pid,
            'name'          => $prod['name'],
            'price'         => (float)$prod['price'],
            'stock'         => $stock,
            'image'         => $prod['image'],
            'category_name' => $prod['category_name'] ?? 'Handmade Crochet',
            'quantity'      => $qty,
            'line_total'    => $lineTotal,
        ];

        $subtotal += $lineTotal;
        $totalQty += $qty;
    }

    $_SESSION['cart'] = $updatedCart;

    // Flat delivery fee across Pakistan (free over Rs 3,500)
    $shipping = ($subtotal > 0 && $subtotal < 3500) ? 250.0 : 0.0;
    $grandTotal = $subtotal + $shipping;

    return [
        'items'       => $items,
        'total_qty'   => $totalQty,
        'subtotal'    => $subtotal,
        'shipping'    => $shipping,
        'grand_total' => $grandTotal,
    ];
}

/**
 * Add a product to the session cart while respecting available database stock.
 * Returns [bool $ok, string $message].
 */
function add_to_cart(PDO $pdo, int $productId, int $qty = 1): array
{
    if ($productId <= 0 || $qty <= 0) {
        return [false, 'Invalid product or quantity selected.'];
    }

    $stmt = $pdo->prepare('SELECT product_id, name, stock FROM products WHERE product_id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        return [false, 'This product could not be found.'];
    }

    $stock = (int)$product['stock'];
    if ($stock <= 0) {
        return [false, 'Sorry, "' . $product['name'] . '" is currently out of stock.'];
    }

    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $currentQty = (int)($_SESSION['cart'][$productId] ?? 0);
    $newQty = $currentQty + $qty;

    if ($newQty > $stock) {
        $_SESSION['cart'][$productId] = $stock;
        return [false, 'Maximum available stock (' . $stock . ') for "' . $product['name'] . '" is already in your bag.'];
    }

    $_SESSION['cart'][$productId] = $newQty;
    return [true, '"' . $product['name'] . '" was added to your shopping bag.'];
}

/**
 * Update quantity of a cart item while respecting stock limits.
 */
function update_cart_item(PDO $pdo, int $productId, int $qty): array
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if ($qty <= 0) {
        unset($_SESSION['cart'][$productId]);
        return [true, 'Item removed from your shopping bag.'];
    }

    $stmt = $pdo->prepare('SELECT name, stock FROM products WHERE product_id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        unset($_SESSION['cart'][$productId]);
        return [false, 'Product is no longer available.'];
    }

    $stock = (int)$product['stock'];
    if ($stock <= 0) {
        unset($_SESSION['cart'][$productId]);
        return [false, '"' . $product['name'] . '" is out of stock and was removed.'];
    }

    if ($qty > $stock) {
        $_SESSION['cart'][$productId] = $stock;
        return [false, 'Only ' . $stock . ' available for "' . $product['name'] . '". Quantity adjusted.'];
    }

    $_SESSION['cart'][$productId] = $qty;
    return [true, 'Shopping bag updated.'];
}

/**
 * Validate and store an uploaded product image into uploads/.
 * Returns [bool $ok, string $pathOrError].
 */
function upload_product_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [false, 'No image file was uploaded.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'File upload failed with error code ' . (int)$file['error'] . '.'];
    }

    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        return [false, 'Image size must be 3 MB or smaller.'];
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowedMime[$mime])) {
        return [false, 'Only JPG, PNG, and WEBP images are allowed.'];
    }

    $ext = $allowedMime[$mime];
    $safeName = 'prod_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadRoot = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($uploadRoot)) {
        mkdir($uploadRoot, 0755, true);
    }

    $destPath = $uploadRoot . DIRECTORY_SEPARATOR . $safeName;
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return [false, 'Could not save the uploaded image.'];
    }

    return [true, 'uploads/' . $safeName];
}

/**
 * Return formatted order status badge class.
 */
function status_badge_class(string $status): string
{
    return match (strtolower(trim($status))) {
        'pending'    => 'badge-pending',
        'processing' => 'badge-processing',
        'shipped'    => 'badge-shipped',
        'delivered'  => 'badge-delivered',
        'cancelled'  => 'badge-cancelled',
        default      => 'badge-pending',
    };
}
