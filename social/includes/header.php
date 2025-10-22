<?php require_once __DIR__ . '/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="<?php echo url('css/styles.css'); ?>">
</head>
<body>
<header class="site-header">
  <div class="container">
    <div class="brand"><a href="index.php"><?php echo e(APP_NAME); ?></a></div>
    <nav>
      <ul>
        <?php if (is_logged_in()): ?>
          <li><a href="dashboard.php">Home</a></li>
          <li><a href="profile.php">My Profile</a></li>
          <li><a href="messages.php">Messages</a></li>
          <li><a href="search.php">Search</a></li>
          <li><a href="logout.php" onclick="return confirm('Logout?');">Logout</a></li>
        <?php else: ?>
          <li><a href="register.php">Register</a></li>
          <li><a href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>
<main class="container">
  <?php if ($msg = session_flash_get('success')): ?><div class="flash success"><?php echo e($msg); ?></div><?php endif; ?>
  <?php if ($msg = session_flash_get('error')): ?><div class="flash error"><?php echo e($msg); ?></div><?php endif; ?>
