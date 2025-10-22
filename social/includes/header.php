<?php
require_once __DIR__ . '/init.php';
$me = $pdo ? get_current_user($pdo) : null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(get_config()['app_name']) ?></title>
  <link rel="stylesheet" href="../css/styles.css">
  <script>
    window.CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
  </script>
</head>
<body>
  <nav class="nav">
    <div class="container nav-inner">
      <a class="brand" href="dashboard.php"><?= e(get_config()['app_name']) ?></a>
      <div class="spacer"></div>
      <?php if (is_logged_in()): ?>
        <a href="search.php">Search</a>
        <a href="messages.php">Messages</a>
        <a href="profile.php">Profile</a>
        <form class="inline" method="post" action="logout.php">
          <?= csrf_input() ?>
          <button type="submit" class="linklike">Logout</button>
        </form>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </nav>
  <main class="container">
    <?php if ($msg = flash('error')): ?>
      <div class="alert error"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><?= e($msg) ?></div>
    <?php endif; ?>
