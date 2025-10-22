<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$token = $_GET['token'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $reset = find_password_reset($token);
        if (!$reset) {
            $errors[] = 'Invalid or expired reset token.';
        } else {
            $user_id = (int)$reset['user_id'];
            update_user_password($user_id, password_hash($password, PASSWORD_DEFAULT));
            consume_password_reset($token);
            session_flash_set('success', 'Password updated. You may now login.');
            redirect('login.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<h2>Reset Password</h2>
<?php if (!empty($errors)): ?><div class="form-errors"><ul><?php foreach ($errors as $e): ?><li><?php echo e($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card" id="resetForm">
  <?php echo csrf_input(); ?>
  <input type="hidden" name="token" value="<?php echo e($token); ?>">
  <label>New password
    <input type="password" name="password" required minlength="6">
  </label>
  <label>Confirm new password
    <input type="password" name="confirm_password" required minlength="6">
  </label>
  <button class="btn" type="submit">Reset Password</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
