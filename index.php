<?php
/**
 * Homepage — Studio Stitched
 * Group 3 Handmade Crochet E-Commerce Store
 */
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Studio Stitched — Handmade Crochet Boutique';
$activePage = 'home';

// Fetch categories
$categories = $pdo->query('SELECT category_id, name, image, description FROM categories ORDER BY category_id ASC')->fetchAll();

// Fetch featured products (at least 4)
$featuredStmt = $pdo->query(
    'SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.category_id
     WHERE p.featured = 1
     ORDER BY p.product_id DESC
     LIMIT 8'
);
$featuredProducts = $featuredStmt->fetchAll();

// Fetch latest 4 gallery posts
$galleryPreview = $pdo->query(
    'SELECT post_id, title, description, image, post_date
     FROM posts
     ORDER BY post_date DESC
     LIMIT 4'
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- A. Hero Section -->
<section class="hero-section">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">Handmade with Love &middot; Pakistan</span>
            <h1 class="hero-title">
                Little crochet pieces, made <span class="hero-highlight">just for you.</span>
            </h1>
            <p class="hero-lead">
                Discover thoughtfully handcrafted crochet bouquets, keychains, granny-square pouches, cozy coasters, and amigurumi keepsakes. Every piece is stitched by hand with patience and care.
            </p>
            <div class="hero-cta-row">
                <a href="shop.php" class="btn btn-primary">Shop the Collection</a>
                <a href="about.php" class="btn btn-outline">Discover Our Story</a>
            </div>
            <div class="hero-trust-notes">
                <span>&#10022; 100% Handcrafted</span>
                <span>&#10022; Soft Cotton &amp; Plush Yarn</span>
                <span>&#10022; Nationwide Delivery</span>
            </div>
        </div>

        <div class="hero-collage">
            <div class="hero-card hero-card-mint">
                <img src="images/products/product-13.jpeg" alt="Blush and dusty rose crochet tulip bouquet">
                <span class="hero-pill-tag">Everlasting Tulips</span>
            </div>
            <div class="hero-side-stack">
                <div class="hero-card hero-card-blush">
                    <img src="images/products/product-7.jpeg" alt="Floral and granny square crochet pouches">
                </div>
                <div class="hero-card hero-card-cream">
                    <img src="images/products/product-1.jpeg" alt="Sage and cream crochet bookmarks">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- B. Store Benefits Section -->
<section class="benefits-band" aria-label="Store Benefits">
    <div class="container benefits-grid">
        <div class="benefit-item">
            <div class="benefit-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
            </div>
            <div>
                <h3>Handmade with Love</h3>
                <p>Every loop and stitch is crafted by hand—never factory-made.</p>
            </div>
        </div>
        <div class="benefit-item">
            <div class="benefit-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r="2.5"></circle><circle cx="17.5" cy="15.5" r="2.5"></circle><circle cx="8.5" cy="15.5" r="2.5"></circle><path d="M12 2a10 10 0 1 0 10 10"></path></svg>
            </div>
            <div>
                <h3>Custom Colours &amp; Sizes</h3>
                <p>Add your shade notes at checkout for tailored gift pieces.</p>
            </div>
        </div>
        <div class="benefit-item">
            <div class="benefit-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            </div>
            <div>
                <h3>Secure Payment</h3>
                <p>Pay comfortably via Cash on Delivery, Bank Transfer, or JazzCash.</p>
            </div>
        </div>
        <div class="benefit-item">
            <div class="benefit-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
            </div>
            <div>
                <h3>WhatsApp Order Updates</h3>
                <p>Stay updated from yarn prep to doorstep dispatch across Pakistan.</p>
            </div>
        </div>
    </div>
</section>

<!-- C. Shop by Category -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Browse Collections</span>
                <h2 class="section-title">Shop by category</h2>
            </div>
            <a href="shop.php" class="text-link">See everything</a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="shop.php?category=<?php echo (int)$cat['category_id']; ?>" class="category-card">
                    <div class="category-circle">
                        <img src="<?php echo e($cat['image'] ?: 'images/products/product-1.jpeg'); ?>" alt="<?php echo e($cat['name']); ?>" loading="lazy">
                    </div>
                    <h3 class="category-name"><?php echo e($cat['name']); ?></h3>
                    <?php if (!empty($cat['description'])): ?>
                        <p class="category-caption"><?php echo e($cat['description']); ?></p>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- D. Best Sellers / Featured Products -->
<section class="section" style="padding-top: 12px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Customer Favourites</span>
                <h2 class="section-title">Best sellers</h2>
                <p class="section-subtitle">Thoughtfully stitched best-selling pieces ready to wrap and ship.</p>
            </div>
            <a href="shop.php" class="text-link">Shop all</a>
        </div>

        <div class="product-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <?php include __DIR__ . '/includes/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- E. How Your Order Gets Made (Dark Chocolate Section) -->
<section class="section" style="padding-top: 24px;">
    <div class="container">
        <div class="dark-craft-box">
            <span class="eyebrow eyebrow-rose">Slow Craft, Made Simple</span>
            <h2 class="section-title">How your handmade piece comes to life</h2>
            <div class="steps-grid">
                <div class="craft-step">
                    <span class="craft-step-num">01</span>
                    <h3>Choose Your Design</h3>
                    <p>Browse our collection of bouquets, keychains, bookmarks, pouches, and plush companions.</p>
                </div>
                <div class="craft-step">
                    <span class="craft-step-num">02</span>
                    <h3>Customise Your Order</h3>
                    <p>Select your quantities and include custom colour preferences or gift notes during checkout.</p>
                </div>
                <div class="craft-step">
                    <span class="craft-step-num">03</span>
                    <h3>We Create &amp; Deliver</h3>
                    <p>We carefully prepare, steam-finish, and wrap your order with updates all the way to your door.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- F. About / Brand Introduction (Mint/Sage Banner) -->
<section class="section" style="padding-top: 16px;">
    <div class="container">
        <div class="story-banner">
            <div>
                <span class="eyebrow">About Studio Stitched</span>
                <h2 class="section-title">Soft stitches for everyday joy</h2>
                <p class="hero-lead" style="margin-bottom: 22px;">
                    Born from a shared love of yarn, patience, and playful design, Studio Stitched is an independent handmade crochet studio created by Group 3. Every piece celebrates slow craftsmanship over mass production.
                </p>
                <a href="about.php" class="btn btn-primary">Meet Our 7-Member Team</a>
            </div>
            <div class="story-banner-img">
                <img src="images/products/product-12.jpeg" alt="Mini crochet flower bouquet keychains">
            </div>
        </div>
    </div>
</section>

<!-- G. Gallery Preview -->
<section class="section" style="padding-top: 16px;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">Studio Lookbook</span>
                <h2 class="section-title">Fresh from our craft table</h2>
            </div>
            <a href="gallery.php" class="text-link">Explore full gallery</a>
        </div>

        <div class="gallery-grid">
            <?php foreach ($galleryPreview as $post): ?>
                <article class="gallery-card">
                    <a href="gallery.php" class="gallery-thumb">
                        <img src="<?php echo e($post['image']); ?>" alt="<?php echo e($post['title']); ?>" loading="lazy">
                        <span class="gallery-zoom-chip">View Lookbook</span>
                    </a>
                    <div class="gallery-body">
                        <span class="gallery-date"><?php echo e(date('M d, Y', strtotime($post['post_date']))); ?></span>
                        <h3><?php echo e($post['title']); ?></h3>
                        <p><?php echo e(mb_strimwidth($post['description'], 0, 95, '...')); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- H. Blush Newsletter Section -->
<section class="newsletter-band">
    <div class="container newsletter-inner">
        <div>
            <h2 class="section-title" style="font-size: 1.65rem;">First look at new drops</h2>
            <p class="section-subtitle">Seasonal crochet bouquets, restocks, and custom gift sets — once or twice a month.</p>
        </div>
        <form class="newsletter-form" id="newsletterForm" novalidate>
            <input type="email" name="newsletter_email" placeholder="Your email address" required aria-label="Email address">
            <button type="submit" class="btn btn-primary">Subscribe</button>
            <div class="newsletter-msg" id="newsletterMsg" aria-live="polite"></div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
