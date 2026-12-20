<?php
/**
 * Shared Header & Navigation
 * Studio Stitched - Group 3 Crochet E-Commerce Store
 */
require_once __DIR__ . '/auth.php';

$pageTitle  = $pageTitle ?? 'Studio Stitched — Handmade Crochet Boutique';
$activePage = $activePage ?? '';
$cartCount  = get_cart_count();
$flash      = get_flash();
$prefix     = base_prefix();
$searchVal  = trim((string)($_GET['q'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="Studio Stitched — Handmade crochet bags, floral bouquets, keychains, plushies and home keepsakes crafted in Pakistan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e($prefix); ?>assets/css/style.css">
</head>
<body class="<?php echo e($extraBodyClass ?? ''); ?>">

<!-- Slim Dark Announcement Bar -->
<div class="announcement-bar">
    <div class="container announcement-inner">
        <span>Every piece is handmade with love &middot; Custom colours available &middot; Delivery across Pakistan</span>
    </div>
</div>

<!-- Main Site Header -->
<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="<?php echo e($prefix); ?>index.php" class="brand-link" aria-label="Studio Stitched Home">
            <img src="<?php echo e($prefix); ?>images/logo/logo.jpeg" alt="Studio Stitched Logo" class="brand-logo">
            <div class="brand-text-wrap">
                <span class="brand-name">Studio Stitched</span>
                <span class="brand-tagline">Handmade Crochet</span>
            </div>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="Main Navigation">
            <a href="<?php echo e($prefix); ?>index.php" class="nav-link <?php echo $activePage === 'home' ? 'is-active' : ''; ?>">Home</a>
            <a href="<?php echo e($prefix); ?>shop.php" class="nav-link <?php echo $activePage === 'shop' ? 'is-active' : ''; ?>">Shop All</a>
            <a href="<?php echo e($prefix); ?>about.php" class="nav-link <?php echo $activePage === 'about' ? 'is-active' : ''; ?>">About Us</a>
            <a href="<?php echo e($prefix); ?>gallery.php" class="nav-link <?php echo $activePage === 'gallery' ? 'is-active' : ''; ?>">Gallery</a>
            <a href="<?php echo e($prefix); ?>contact.php" class="nav-link <?php echo $activePage === 'contact' ? 'is-active' : ''; ?>">Contact Us</a>
            <?php if (is_admin()): ?>
                <a href="<?php echo e($prefix); ?>admin/index.php" class="nav-link nav-admin-pill <?php echo $activePage === 'admin' ? 'is-active' : ''; ?>">Admin</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <button type="button" class="icon-btn" id="searchToggleBtn" aria-label="Search products" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>

            <a href="<?php echo e($prefix . (is_logged_in() ? 'account.php' : 'login.php')); ?>" class="icon-btn account-btn" title="<?php echo is_logged_in() ? e(current_user_name()) : 'Sign in / Register'; ?>" aria-label="<?php echo is_logged_in() ? 'My Account' : 'Sign in'; ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <?php if (is_logged_in()): ?>
                    <span class="user-dot" aria-hidden="true"></span>
                <?php endif; ?>
            </a>

            <a href="<?php echo e($prefix); ?>cart.php" class="icon-btn cart-btn" aria-label="Shopping Bag">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span class="cart-count-badge" id="headerCartCount"><?php echo (int)$cartCount; ?></span>
            </a>

            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- Collapsible Search Strip -->
    <div class="header-search-bar" id="headerSearchBar" hidden>
        <div class="container">
            <form action="<?php echo e($prefix); ?>shop.php" method="get" class="header-search-form">
                <input type="search" name="q" value="<?php echo e($searchVal); ?>" placeholder="Search crochet keychains, tulip bouquets, pouches, coasters..." aria-label="Search crochet products">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-nav-drawer" id="mobileNavDrawer" hidden>
        <nav class="mobile-nav-links" aria-label="Mobile Navigation">
            <a href="<?php echo e($prefix); ?>index.php" class="<?php echo $activePage === 'home' ? 'is-active' : ''; ?>">Home</a>
            <a href="<?php echo e($prefix); ?>shop.php" class="<?php echo $activePage === 'shop' ? 'is-active' : ''; ?>">Shop All</a>
            <a href="<?php echo e($prefix); ?>about.php" class="<?php echo $activePage === 'about' ? 'is-active' : ''; ?>">About Us</a>
            <a href="<?php echo e($prefix); ?>gallery.php" class="<?php echo $activePage === 'gallery' ? 'is-active' : ''; ?>">Gallery</a>
            <a href="<?php echo e($prefix); ?>contact.php" class="<?php echo $activePage === 'contact' ? 'is-active' : ''; ?>">Contact Us</a>
            <a href="<?php echo e($prefix); ?>cart.php">Shopping Bag (<?php echo (int)$cartCount; ?>)</a>
            <?php if (is_logged_in()): ?>
                <a href="<?php echo e($prefix); ?>account.php">My Account (<?php echo e(current_user_name()); ?>)</a>
                <?php if (is_admin()): ?>
                    <a href="<?php echo e($prefix); ?>admin/index.php">Admin Dashboard</a>
                <?php endif; ?>
                <a href="<?php echo e($prefix); ?>logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo e($prefix); ?>login.php">Sign In</a>
                <a href="<?php echo e($prefix); ?>register.php">Create Account</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($flash): ?>
<div class="container flash-container">
    <div class="alert alert-<?php echo e($flash['type']); ?>" role="status" data-auto-dismiss>
        <span><?php echo e($flash['message']); ?></span>
        <button type="button" class="alert-close" aria-label="Dismiss notice">&times;</button>
    </div>
</div>
<?php endif; ?>

<main class="site-main">
