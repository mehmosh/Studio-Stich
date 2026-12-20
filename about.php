<?php
/**
 * About Us — Studio Stitched
 * Brand story, Mission & Vision, Yarn Care, and Mandatory 7-Member Team Grid.
 */
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'About Us — Studio Stitched';
$activePage = 'about';

$teamMembers = [
    [
        'name' => 'Mehmoosh',
        'role' => 'Project Lead and DevOps',
        'bio'  => 'Led the project, managed the GitHub repository and XAMPP deployment, and coordinated team integration.',
    ],
    [
        'name' => 'Harum',
        'role' => 'UI/UX Designer',
        'bio'  => 'Designed the Studio Stitched visual identity, pastel palette system, and layout.',
    ],
    [
        'name' => 'Shaiza',
        'role' => 'Front-end Developer',
        'bio'  => 'Built the responsive page layouts and CSS styling for the home, shop, product, gallery, and about pages.',
    ],
    [
        'name' => 'Fatima Farhat',
        'role' => 'JavaScript Developer',
        'bio'  => 'Wrote the JavaScript for mobile navigation, quantity controls, the gallery lightbox, and form validation checks.',
    ],
    [
        'name' => 'Meeram',
        'role' => 'Back-end Developer (PHP)',
        'bio'  => 'Implemented session authentication, password hashing, CSRF tokens, and admin guards.',
    ],
    [
        'name' => 'Abeera',
        'role' => 'Database Administrator',
        'bio'  => 'Structured the relational MySQL schema, foreign keys, ER diagram, and seed data.',
    ],
    [
        'name' => 'Sameer',
        'role' => 'Content and QA Lead',
        'bio'  => 'Curated the product and gallery content, tested cart and order flows across screen sizes, and prepared the XAMPP setup guide.',
    ],
];

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container hero-grid" style="gap: 36px;">
        <div>
            <span class="eyebrow">Our Craft &amp; Story</span>
            <h1>Crafted slowly, <span class="hero-highlight">stitch by stitch.</span></h1>
            <p class="hero-lead">
                Studio Stitched started around a simple idea: everyday things—like the keychain on your bag, the bookmark in your novel, or the flowers on your desk—deserve the warmth of human hands.
            </p>
            <a href="shop.php" class="btn btn-primary">Explore Handmade Collection</a>
        </div>
        <div class="hero-card hero-card-blush">
            <img src="images/products/product-13.jpeg" alt="Handcrafted crochet tulips" style="height: 340px;">
        </div>
    </div>
</section>

<!-- Brand Story -->
<section class="section">
    <div class="container two-col-layout" style="align-items: center;">
        <div>
            <span class="eyebrow">How It Started</span>
            <h2 class="section-title">From a ball of yarn to a boutique storefront</h2>
            <p>
                What began as late-evening crochet sessions making thoughtful gifts for friends soon grew into Studio Stitched—a small independent creative studio dedicated to personalisation, soft textures, and cheerful colour palettes.
            </p>
            <p>
                Unlike mass-produced accessories, every crochet tulip, scalloped coaster, granny-square pouch, and amigurumi plushie is shaped hook by hook. We pay close attention to stitch tension, neat seam finishing, and durable clasps so your keepsake stays lovely for years.
            </p>
        </div>
        <div class="surface-card" style="background-color: var(--cream);">
            <h3 style="margin-bottom: 14px;">What Makes Us Different</h3>
            <ul style="margin: 0; padding-left: 20px; display: grid; gap: 10px; color: var(--chocolate-soft);">
                <li><strong>Personalisation first:</strong> Leave colour and gift notes right inside checkout.</li>
                <li><strong>Quality yarn:</strong> Soft cotton and velvety chenille selected for lasting colour.</li>
                <li><strong>Small-batch care:</strong> Each order is inspected and wrapped individually before dispatch.</li>
                <li><strong>Built by Group 3:</strong> Combining artisan craft with clean full-stack engineering.</li>
            </ul>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section" style="padding-top: 0;">
    <div class="container mission-grid">
        <div class="mission-card mission-card-blush">
            <span class="eyebrow">Our Mission</span>
            <h2>Warmth in everyday life</h2>
            <p style="margin: 0;">
                To create beautiful, high-quality handmade crochet products that bring creativity, softness, and heartfelt warmth into everyday life.
            </p>
        </div>
        <div class="mission-card mission-card-mint">
            <span class="eyebrow">Our Vision</span>
            <h2>Celebrating traditional craft</h2>
            <p style="margin: 0;">
                To grow into a recognised handmade brand that celebrates creativity, individuality, and traditional crochet craftsmanship across Pakistan.
            </p>
        </div>
    </div>
</section>

<!-- Mandatory 7 Team Members -->
<section class="section" style="background-color: var(--cream); border-top: 1px solid var(--border-soft); border-bottom: 1px solid var(--border-soft);">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">The People Behind Group 3</span>
                <h2 class="section-title">Meet our team (7 members)</h2>
                <p class="section-subtitle">
                    Our seven-member student team worked together across project leadership and DevOps, UI/UX design, front-end and JavaScript development, PHP back-end development, database administration, and content and QA.
                </p>
            </div>
        </div>

        <div class="team-grid">
            <?php foreach ($teamMembers as $member): ?>
                <article class="team-card" style="padding: 26px 22px;">
                    <span class="team-role"><?php echo e($member['role']); ?></span>
                    <h3><?php echo e($member['name']); ?></h3>
                    <p><?php echo e($member['bio']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Yarn Care & Privacy -->
<section class="section" id="care">
    <div class="container">
        <div class="dark-craft-box">
            <span class="eyebrow eyebrow-rose">Care &amp; Privacy</span>
            <h2 class="section-title">Caring for your crochet keepsakes</h2>
            <div class="steps-grid">
                <div class="craft-step">
                    <span class="craft-step-num">01</span>
                    <h3>Gentle Hand Wash</h3>
                    <p>Spot clean or soak softly in cool water with mild detergent. Never wring or machine tumble.</p>
                </div>
                <div class="craft-step">
                    <span class="craft-step-num">02</span>
                    <h3>Flat Air Dry</h3>
                    <p>Reshape petals, bows, or pouches with your fingers and dry flat away from direct harsh sunlight.</p>
                </div>
                <div class="craft-step">
                    <span class="craft-step-num">03</span>
                    <h3>Customer Privacy</h3>
                    <p>Your phone and address are used solely to confirm custom shades and deliver your order safely.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
