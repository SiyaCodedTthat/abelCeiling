<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!validate_email($email)) {
        $errors[] = 'Valid email required.';
    }

    if (empty($errors)) {
        $user = find_user_by_email($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Invalid email or password.';
        } else {
            $_SESSION['user_id'] = (int)$user['id'];
            session_flash_set('success', 'Logged in successfully.');
            redirect('dashboard.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<h2>Login</h2>
<?php if (!empty($errors)): ?>
  <div class="form-errors"><ul><?php foreach ($errors as $e): ?><li><?php echo e($e); ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form method="post" class="card" id="loginForm">
  <?php echo csrf_input(); ?>
  <label>Email
    <input type="email" name="email" value="<?php echo e($email); ?>" required>
  </label>
  <label>Password
    <input type="password" name="password" required>
  </label>
  <button class="btn" type="submit">Login</button>
  <p><a href="forgot_password.php">Forgot Password?</a></p>
  <p>New here? <a href="register.php">Create an account</a></p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
