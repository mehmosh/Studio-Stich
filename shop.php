<?php
/**
 * Shop Page — Dynamic Product Listing, Category Filter & Search
 * Studio Stitched - Group 3 Crochet E-Commerce Store
 */
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Shop All Handmade Crochet — Studio Stitched';
$activePage = 'shop';

$selectedCat  = (int)($_GET['category'] ?? 0);
$onlyFeatured = (int)($_GET['featured'] ?? 0);
$searchQuery  = trim((string)($_GET['q'] ?? ''));
$sort         = (string)($_GET['sort'] ?? 'default');

// Fetch all categories
$categories = $pdo->query('SELECT category_id, name FROM categories ORDER BY category_id ASC')->fetchAll();

// Build prepared query safely
$where  = [];
$params = [];

if ($selectedCat > 0) {
    $where[]  = 'p.category_id = ?';
    $params[] = $selectedCat;
}

if ($onlyFeatured === 1) {
    $where[] = 'p.featured = 1';
}

if ($searchQuery !== '') {
    $where[]  = '(p.name LIKE ? OR p.description LIKE ?)';
    $like     = '%' . $searchQuery . '%';
    $params[] = $like;
    $params[] = $like;
}

$orderBy = match ($sort) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'newest'     => 'p.product_id DESC',
    default      => 'p.featured DESC, p.product_id ASC',
};

$sql = 'SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id';

if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY ' . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Handmade Catalogue</span>
        <h1>Shop all crochet pieces</h1>
        <p class="section-subtitle">
            Browse our full collection of keychains, bags &amp; pouches, home decor, and eternal crochet flowers. Prices in PKR.
        </p>
    </div>
</section>

<section class="section" style="padding-top: 38px;">
    <div class="container">
        <!-- Category Pills + Search + Sort Toolbar -->
        <div class="shop-toolbar">
            <div class="filter-pills" role="navigation" aria-label="Category Filters">
                <a href="shop.php" class="filter-pill <?php echo ($selectedCat === 0 && $onlyFeatured === 0 && $searchQuery === '') ? 'is-active' : ''; ?>">
                    All Pieces
                </a>
                <a href="shop.php?featured=1" class="filter-pill <?php echo $onlyFeatured === 1 ? 'is-active' : ''; ?>">
                    Best Sellers
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="shop.php?category=<?php echo (int)$cat['category_id']; ?>" class="filter-pill <?php echo $selectedCat === (int)$cat['category_id'] ? 'is-active' : ''; ?>">
                        <?php echo e($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form action="shop.php" method="get" class="shop-search-inline">
                <?php if ($selectedCat > 0): ?>
                    <input type="hidden" name="category" value="<?php echo $selectedCat; ?>">
                <?php endif; ?>
                <input type="search" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search by name...">
                <select name="sort" class="form-control" style="width: auto; border-radius: 999px; padding: 8px 14px;" onchange="this.form.submit()" aria-label="Sort products">
                    <option value="default" <?php echo $sort === 'default' ? 'selected' : ''; ?>>Featured</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Go</button>
            </form>
        </div>

        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 22px;">
            Showing <strong><?php echo count($products); ?></strong> handmade <?php echo count($products) === 1 ? 'item' : 'items'; ?>
            <?php if ($searchQuery !== ''): ?>
                for &ldquo;<?php echo e($searchQuery); ?>&rdquo; (<a href="shop.php" class="text-link">clear search</a>)
            <?php endif; ?>
        </p>

        <?php if (empty($products)): ?>
            <div class="surface-card" style="text-align: center; padding: 52px 24px;">
                <h3>No matching crochet pieces found</h3>
                <p class="section-subtitle" style="margin: 0 auto 20px;">Try clearing your filters or searching another keyword like &ldquo;tulip&rdquo;, &ldquo;bow&rdquo;, or &ldquo;coaster&rdquo;.</p>
                <a href="shop.php" class="btn btn-primary">View All Products</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php include __DIR__ . '/includes/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
