<?php
/**
 * Customer Registration — Studio Stitched
 */
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('account.php');
}

$errors = [];
$form = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token expired. Please refresh and try again.';
    } else {
        $form['name']    = trim((string)($_POST['name'] ?? ''));
        $form['email']   = strtolower(trim((string)($_POST['email'] ?? '')));
        $form['phone']   = trim((string)($_POST['phone'] ?? ''));
        $form['address'] = trim((string)($_POST['address'] ?? ''));
        $password        = (string)($_POST['password'] ?? '');
        $confirm         = (string)($_POST['confirm_password'] ?? '');

        if ($form['name'] === '' || mb_strlen($form['name']) < 2) {
            $errors['name'] = 'Please enter your full name.';
        }
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($form['phone'] === '' || mb_strlen($form['phone']) < 7) {
            $errors['phone'] = 'Please enter a valid phone number.';
        }
        if ($form['address'] === '' || mb_strlen($form['address']) < 8) {
            $errors['address'] = 'Please enter your delivery address.';
        }
        if (mb_strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters long.';
        }
        if ($password !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
            $check->execute([$form['email']]);
            if ($check->fetch()) {
                $errors['email'] = 'An account with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    'INSERT INTO users (name, email, password, phone, address, role, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, NOW())'
                );
                $stmt->execute([
                    $form['name'],
                    $form['email'],
                    $hash,
                    $form['phone'],
                    $form['address'],
                    'customer',
                ]);

                $newUserId = (int)$pdo->lastInsertId();
                login_user_session([
                    'user_id' => $newUserId,
                    'name'    => $form['name'],
                    'role'    => 'customer',
                ]);

                $next = $_SESSION['redirect_after_login'] ?? 'account.php';
                unset($_SESSION['redirect_after_login']);
                set_flash('success', 'Welcome to Studio Stitched! Your account has been created.');
                redirect($next);
            }
        }
    }
}

$pageTitle  = 'Create Account — Studio Stitched';
$activePage = 'account';

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container auth-wrapper">
        <div class="surface-card">
            <span class="eyebrow">Join Studio Stitched</span>
            <h1 style="font-size: 1.9rem;">Create your account</h1>
            <p style="color: var(--text-muted); margin-bottom: 22px;">Save your delivery details and track all your handmade orders.</p>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" style="margin-bottom: 18px;"><?php echo e($errors['general']); ?></div>
            <?php endif; ?>

            <form action="register.php" method="post" id="registerForm" novalidate>
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo e($form['name']); ?>" required>
                    <?php if (!empty($errors['name'])): ?><span class="field-error"><?php echo e($errors['name']); ?></span><?php endif; ?>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo e($form['email']); ?>" required>
                        <?php if (!empty($errors['email'])): ?><span class="field-error"><?php echo e($errors['email']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone / WhatsApp *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="+92 300 0000000" value="<?php echo e($form['phone']); ?>" required>
                        <?php if (!empty($errors['phone'])): ?><span class="field-error"><?php echo e($errors['phone']); ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" class="form-control" style="min-height: 82px;" required><?php echo e($form['address']); ?></textarea>
                    <?php if (!empty($errors['address'])): ?><span class="field-error"><?php echo e($errors['address']); ?></span><?php endif; ?>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                        <?php if (!empty($errors['password'])): ?><span class="field-error"><?php echo e($errors['password']); ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
                        <span class="field-error" id="confirmPasswordError"><?php echo !empty($errors['confirm_password']) ? e($errors['confirm_password']) : ''; ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <p style="text-align: center; margin: 18px 0 0; font-size: 0.92rem; color: var(--text-muted);">
                Already have an account? <a href="login.php" class="text-link">Sign in here</a>
            </p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
