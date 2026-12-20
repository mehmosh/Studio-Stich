<?php
/**
 * Login Page — Studio Stitched
 * Authenticates customers and administrators via password_verify().
 */
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'admin/index.php' : 'account.php');
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Security token expired. Please refresh and try again.';
    } else {
        $email    = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $errors['general'] = 'Please enter a valid email and password.';
        } else {
            $stmt = $pdo->prepare('SELECT user_id, name, email, password, role FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                login_user_session($user);

                $next = $_SESSION['redirect_after_login'] ?? '';
                unset($_SESSION['redirect_after_login']);

                if ($next !== '' && strpos($next, '://') === false && $next[0] !== '/') {
                    set_flash('success', 'Welcome back, ' . $user['name'] . '!');
                    redirect($next);
                }

                set_flash('success', 'Welcome back, ' . $user['name'] . '!');
                redirect($user['role'] === 'admin' ? 'admin/index.php' : 'account.php');
            } else {
                $errors['general'] = 'Invalid email or password. Please try again.';
            }
        }
    }
}

$pageTitle  = 'Sign In — Studio Stitched';
$activePage = 'account';

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container auth-wrapper">
        <div class="surface-card">
            <span class="eyebrow">Welcome Back</span>
            <h1 style="font-size: 1.9rem;">Sign in to your account</h1>
            <p style="color: var(--text-muted); margin-bottom: 22px;">Access your saved delivery details, past orders, or admin dashboard.</p>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error" style="margin-bottom: 18px;"><?php echo e($errors['general']); ?></div>
            <?php endif; ?>

            <form action="login.php" method="post" novalidate>
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo e($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <p style="text-align: center; margin: 18px 0 0; font-size: 0.92rem; color: var(--text-muted);">
                New to Studio Stitched? <a href="register.php" class="text-link">Create a customer account</a>
            </p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
