<?php
/**
 * Shared Footer
 * Studio Stitched - Group 3 Crochet E-Commerce Store
 */
$prefix = base_prefix();
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-brand">
                <a href="<?php echo e($prefix); ?>index.php" class="footer-logo-wrap">
                    <img src="<?php echo e($prefix); ?>images/logo/logo.jpeg" alt="Studio Stitched" class="footer-logo">
                    <div>
                        <strong class="footer-brand-name">Studio Stitched</strong>
                        <span class="footer-brand-sub">Group 3 Handmade Boutique</span>
                    </div>
                </a>
                <p class="footer-desc">
                    Thoughtfully crocheted bags, floral bouquets, keychains, plushies and desk keepsakes — crafted stitch by stitch in Pakistan with soft yarn and lasting care.
                </p>
                <div class="footer-socials" aria-label="Social Media">
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" class="social-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1"></circle></svg>
                    </a>
                    <a href="https://wa.me/923000000000" target="_blank" rel="noopener" aria-label="WhatsApp" class="social-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    </a>
                    <a href="mailto:hello@studiostitched.pk" aria-label="Email" class="social-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"></rect><polyline points="22,6 12,13 2,6"></polyline></svg>
                    </a>
                </div>
            </div>

            <!-- Shop Column -->
            <div class="footer-col">
                <h3 class="footer-heading">Shop</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo e($prefix); ?>shop.php">Shop All</a></li>
                    <li><a href="<?php echo e($prefix); ?>shop.php?category=1">Keychains &amp; Charms</a></li>
                    <li><a href="<?php echo e($prefix); ?>shop.php?category=2">Bags &amp; Pouches</a></li>
                    <li><a href="<?php echo e($prefix); ?>shop.php?category=3">Home &amp; Desk Decor</a></li>
                    <li><a href="<?php echo e($prefix); ?>shop.php?featured=1">Best Sellers</a></li>
                </ul>
            </div>

            <!-- Help Column -->
            <div class="footer-col">
                <h3 class="footer-heading">Help</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo e($prefix); ?>about.php#care">Yarn Care &amp; Privacy</a></li>
                    <li><a href="<?php echo e($prefix); ?>account.php">My Account</a></li>
                    <li><a href="<?php echo e($prefix); ?>account.php#orders">Track Order</a></li>
                    <li><a href="<?php echo e($prefix); ?>cart.php">Shopping Bag</a></li>
                    <li><a href="<?php echo e($prefix); ?>contact.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="footer-col">
                <h3 class="footer-heading">Contact</h3>
                <ul class="footer-contact">
                    <li><span>WhatsApp:</span> +92 300 0000000</li>
                    <li><span>Email:</span> hello@studiostitched.pk</li>
                    <li><span>Instagram:</span> @studiostitched.pk</li>
                    <li><span>Studio:</span> Islamabad, Pakistan</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">&copy; <?php echo date('Y'); ?> Studio Stitched &middot; Fatima Farhat &middot; Handmade with love (Group 3 ICT Project)</p>
            <div class="payment-labels" aria-label="Supported payment options">
                <span>Cash on Delivery</span>
                <span>Bank Transfer</span>
                <span>JazzCash</span>
                <span>Easypaisa</span>
            </div>
        </div>
    </div>
</footer>

<script src="<?php echo e($prefix); ?>assets/js/script.js"></script>
</body>
</html>
