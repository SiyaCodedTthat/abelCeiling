<?php
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Login</h1>
<form method="post" action="../api/login.php" class="card" id="login-form">
  <?= csrf_input() ?>
  <label>Email
    <input type="email" name="email" required maxlength="255">
  </label>
  <label>Password
    <input type="password" name="password" required minlength="6">
  </label>
  <div class="flex-between">
    <button type="submit">Login</button>
    <a href="forgot.php">Forgot Password?</a>
  </div>
  <p>New here? <a href="register.php">Create an account</a></p>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
