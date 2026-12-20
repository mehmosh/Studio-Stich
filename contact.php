<?php
/**
 * Contact Us Page — Studio Stitched
 * Validates & saves visitor enquiries into the MySQL messages table.
 */
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Contact Us — Studio Stitched';
$activePage = 'contact';

$errors = [];
$formData = [
    'name'    => is_logged_in() ? current_user_name() : '',
    'email'   => '',
    'phone'   => '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token expired. Please refresh and try again.';
    } else {
        $formData['name']    = trim((string)($_POST['name'] ?? ''));
        $formData['email']   = trim((string)($_POST['email'] ?? ''));
        $formData['phone']   = trim((string)($_POST['phone'] ?? ''));
        $formData['subject'] = trim((string)($_POST['subject'] ?? ''));
        $formData['message'] = trim((string)($_POST['message'] ?? ''));

        if ($formData['name'] === '' || mb_strlen($formData['name']) < 2) {
            $errors['name'] = 'Please enter your full name.';
        }
        if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($formData['phone'] === '' || mb_strlen($formData['phone']) < 7) {
            $errors['phone'] = 'Please enter a valid phone or WhatsApp number.';
        }
        if ($formData['subject'] === '') {
            $errors['subject'] = 'Please enter a message subject.';
        }
        if ($formData['message'] === '' || mb_strlen($formData['message']) < 10) {
            $errors['message'] = 'Please write at least 10 characters in your message.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO messages (name, email, phone, subject, message, sent_at)
                 VALUES (?, ?, ?, ?, ?, NOW())'
            );
            $stmt->execute([
                $formData['name'],
                $formData['email'],
                $formData['phone'],
                $formData['subject'],
                $formData['message'],
            ]);

            set_flash('success', 'Thank you! Your message has been received and our team will reply soon.');
            redirect('contact.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Get In Touch</span>
        <h1>We&rsquo;d love to hear from you</h1>
        <p class="section-subtitle">
            Have a custom colour request, event favour enquiry, or order question? Send us a note below or reach us on WhatsApp.
        </p>
    </div>
</section>

<section class="section">
    <div class="container two-col-layout">
        <!-- Contact Form -->
        <div class="surface-card">
            <h2 style="font-size: 1.5rem; margin-bottom: 6px;">Send us a message</h2>
            <p style="color: var(--text-muted); margin-bottom: 22px;">We usually respond within 24 hours.</p>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" style="margin-bottom: 18px;"><?php echo e($errors['general']); ?></div>
            <?php endif; ?>

            <form action="contact.php" method="post" data-validate-form novalidate>
                <?php echo csrf_field(); ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?php echo e($formData['name']); ?>" required>
                        <?php if (!empty($errors['name'])): ?><span class="field-error"><?php echo e($errors['name']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo e($formData['email']); ?>" required>
                        <?php if (!empty($errors['email'])): ?><span class="field-error"><?php echo e($errors['email']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="phone">Phone / WhatsApp *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="+92 300 0000000" value="<?php echo e($formData['phone']); ?>" required>
                        <?php if (!empty($errors['phone'])): ?><span class="field-error"><?php echo e($errors['phone']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="Custom bouquet, order inquiry..." value="<?php echo e($formData['subject']); ?>" required>
                        <?php if (!empty($errors['subject'])): ?><span class="field-error"><?php echo e($errors['subject']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Tell us what crochet piece or colour palette you have in mind..." required><?php echo e($formData['message']); ?></textarea>
                    <?php if (!empty($errors['message'])): ?><span class="field-error"><?php echo e($errors['message']); ?></span><?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>

        <!-- Studio Contact Info & Map -->
        <div>
            <div class="surface-card" style="background-color: var(--cream);">
                <span class="eyebrow">Studio Details</span>
                <h2 style="font-size: 1.35rem; margin-bottom: 18px;">Reach Studio Stitched</h2>
                <div style="display: grid; gap: 14px; font-size: 0.94rem;">
                    <div><strong>Address (Placeholder):</strong><br>Studio 3, Craft Lane, Islamabad, Pakistan</div>
                    <div><strong>Phone &amp; WhatsApp:</strong><br>+92 300 0000000</div>
                    <div><strong>Email:</strong><br>hello@studiostitched.pk</div>
                    <div><strong>Instagram:</strong><br>@studiostitched.pk</div>
                    <div><strong>Business Hours:</strong><br>Mon &ndash; Sat, 10:00 AM &ndash; 7:00 PM PKT</div>
                </div>
            </div>

            <!-- Editable Google Map Placeholder -->
            <div class="map-frame-wrap">
                <iframe
                    title="Studio Stitched Location Map — Islamabad, Pakistan"
                    src="https://maps.google.com/maps?q=Islamabad%20Pakistan&t=&z=12&ie=UTF8&iwloc=&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
