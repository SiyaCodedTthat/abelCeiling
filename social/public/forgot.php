<?php
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Forgot Password</h1>
<form method="post" action="../api/forgot.php" class="card">
  <?= csrf_input() ?>
  <label>Enter your registered email
    <input type="email" name="email" required maxlength="255">
  </label>
  <button type="submit">Send Reset Link</button>
  <p>We will display the reset link here for demo purposes.</p>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
