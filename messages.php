<?php
/**
 * Admin Contact Messages — Studio Stitched
 */
require_once __DIR__ . '/../includes/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Security token expired.');
        redirect('messages.php');
    }
    $msgId = (int)($_POST['message_id'] ?? 0);
    if ($msgId > 0) {
        $del = $pdo->prepare('DELETE FROM messages WHERE message_id = ?');
        $del->execute([$msgId]);
        set_flash('success', 'Message deleted.');
    }
    redirect('messages.php');
}

$messages = $pdo->query('SELECT * FROM messages ORDER BY sent_at DESC')->fetchAll();

$pageTitle  = 'Contact Messages — Admin';
$activePage = 'admin';
$adminTab   = 'messages';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Admin Panel</span>
        <h1>Contact Messages (<?php echo count($messages); ?>)</h1>
    </div>
</section>

<section class="section" style="padding-top: 34px;">
    <div class="container">
        <?php include __DIR__ . '/../includes/admin_nav.php'; ?>

        <?php if (empty($messages)): ?>
            <div class="surface-card" style="text-align: center;">
                <h3>No contact messages yet</h3>
                <p style="color: var(--text-muted); margin: 0;">Visitor messages submitted on Contact Us will appear here.</p>
            </div>
        <?php else: ?>
            <div style="display: grid; gap: 18px;">
                <?php foreach ($messages as $msg): ?>
                    <article class="surface-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 10px;">
                            <div>
                                <h2 style="font-size: 1.15rem; margin-bottom: 4px;"><?php echo e($msg['subject']); ?></h2>
                                <span style="font-size: 0.88rem; color: var(--text-muted);">
                                    From <strong><?php echo e($msg['name']); ?></strong> &middot;
                                    <?php echo e($msg['email']); ?> &middot;
                                    <?php echo e($msg['phone']); ?> &middot;
                                    <?php echo e(date('M d, Y g:i A', strtotime($msg['sent_at']))); ?>
                                </span>
                            </div>
                            <form action="messages.php" method="post" onsubmit="return confirm('Delete this message?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="message_id" value="<?php echo (int)$msg['message_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                        <p style="margin: 0; color: var(--chocolate-soft); line-height: 1.65;">
                            <?php echo nl2br(e($msg['message'])); ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
