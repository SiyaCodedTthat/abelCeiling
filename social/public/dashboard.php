<?php
require_once __DIR__ . '/../includes/header.php';
require_login();
?>
<h1>Dashboard</h1>
<section class="composer card">
  <form method="post" action="../api/post_create.php" enctype="multipart/form-data" id="post-form">
    <?= csrf_input() ?>
    <textarea name="content" required maxlength="2000" placeholder="What's happening?"></textarea>
    <div class="flex-between">
      <input type="file" name="image" accept="image/*" id="post-image-input">
      <button type="submit">Post</button>
    </div>
    <div id="image-preview" class="image-preview" hidden></div>
  </form>
</section>
<section id="feed">
  <?php require __DIR__ . '/../public/feed.php'; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
