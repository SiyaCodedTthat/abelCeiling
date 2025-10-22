<?php
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Create your account</h1>
<form method="post" action="../api/register.php" enctype="multipart/form-data" class="card">
  <?= csrf_input() ?>
  <label>Full name
    <input type="text" name="full_name" required maxlength="100">
  </label>
  <label>Email
    <input type="email" name="email" required maxlength="255">
  </label>
  <label>Password
    <input type="password" name="password" required minlength="6">
  </label>
  <label>Profile picture (optional)
    <input type="file" name="profile_pic" accept="image/*">
  </label>
  <button type="submit">Register</button>
  <p>Already have an account? <a href="login.php">Login</a></p>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
