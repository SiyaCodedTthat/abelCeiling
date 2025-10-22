<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$info_link = null;
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }
    $email = trim($_POST['email'] ?? '');
    if (!validate_email($email)) {
        $errors[] = 'Valid email required.';
    }
    if (empty($errors)) {
        $user = find_user_by_email($email);
        if ($user) {
            $token = random_string(48);
            $expires = time() + PASSWORD_RESET_TTL;
            create_password_reset((int)$user['id'], $token, $expires);
            // In real app we'd email. For assignment, show the link to proceed.
            $info_link = 'reset_password.php?token=' . urlencode($token);
        }
        session_flash_set('success', 'If the email exists, a reset link has been generated below.');
    }
}

include __DIR__ . '/includes/header.php';
?>
<h2>Forgot Password</h2>
<?php if (!empty($errors)): ?><div class="form-errors"><ul><?php foreach ($errors as $e): ?><li><?php echo e($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card" id="forgotForm">
  <?php echo csrf_input(); ?>
  <label>Email
    <input type="email" name="email" value="<?php echo e($email); ?>" required>
  </label>
  <button class="btn" type="submit">Generate Reset Link</button>
</form>
<?php if ($info_link): ?>
  <div class="card info">
    <p>Reset link (for demo): <a href="<?php echo e($info_link); ?>"><?php echo e($info_link); ?></a></p>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
