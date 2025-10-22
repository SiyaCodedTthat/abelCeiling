<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1>Welcome to <?php echo e(APP_NAME); ?></h1>
  <p>A simple, secure social platform built with PHP/MySQL.</p>
  <div class="actions">
    <a class="btn" href="register.php">Create Account</a>
    <a class="btn secondary" href="login.php">Login</a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
