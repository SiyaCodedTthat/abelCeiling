<?php
require_once __DIR__ . '/../includes/header.php';
$token = $_GET['token'] ?? '';
?>
<h1>Reset Password</h1>
<form method="post" action="../api/reset.php" class="card">
  <?= csrf_input() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <label>New Password
    <input type="password" name="password" required minlength="6">
  </label>
  <button type="submit">Update Password</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
