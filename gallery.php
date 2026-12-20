<?php
/**
 * Visual Gallery / Studio Lookbook — Studio Stitched
 * Dynamically fetches entries from the MySQL posts table with JS lightbox.
 */
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Gallery — Studio Stitched';
$activePage = 'gallery';

$posts = $pdo->query(
    'SELECT post_id, title, description, image, post_date
     FROM posts
     ORDER BY post_date DESC'
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Handmade Lookbook</span>
        <h1>Gallery &amp; craft journal</h1>
        <p class="section-subtitle">
            Explore close-up stitches, custom bouquet palettes, and finished pieces from our crochet table. Click any piece to view it up close.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($posts)): ?>
            <div class="surface-card" style="text-align: center;">
                <h3>Gallery coming soon</h3>
                <p>Check back soon for new handmade crochet showcases.</p>
            </div>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($posts as $post): ?>
                    <?php $formattedDate = date('F j, Y', strtotime($post['post_date'])); ?>
                    <article class="gallery-card">
                        <button
                            type="button"
                            class="gallery-thumb"
                            data-lightbox-trigger
                            data-img="<?php echo e($post['image']); ?>"
                            data-title="<?php echo e($post['title']); ?>"
                            data-date="<?php echo e($formattedDate); ?>"
                            data-desc="<?php echo e($post['description']); ?>"
                            aria-label="Enlarge <?php echo e($post['title']); ?>"
                        >
                            <img src="<?php echo e($post['image']); ?>" alt="<?php echo e($post['title']); ?>" loading="lazy">
                            <span class="gallery-zoom-chip">Inspect</span>
                        </button>
                        <div class="gallery-body">
                            <span class="gallery-date"><?php echo e($formattedDate); ?></span>
                            <h3><?php echo e($post['title']); ?></h3>
                            <p><?php echo e($post['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Gallery Lightbox Modal -->
<div class="lightbox-modal" id="galleryLightbox" hidden role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
    <div class="lightbox-dialog">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close lightbox">&times;</button>
        <div class="lightbox-img-wrap">
            <img src="" alt="" id="lightboxImg">
        </div>
        <div class="lightbox-info">
            <span class="gallery-date" id="lightboxDate"></span>
            <h2 id="lightboxTitle" style="font-size: 1.5rem; margin-bottom: 12px;"></h2>
            <p id="lightboxDesc" style="color: var(--chocolate-soft); line-height: 1.7;"></p>
            <div style="margin-top: 20px;">
                <a href="shop.php" class="btn btn-primary btn-sm">Shop Similar Pieces</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
