<?php
require_once __DIR__ . '/../includes/header.php';
require_login();
$uid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($uid <= 0) { flash('error', 'User not found'); redirect('search.php'); }
$stmt = $pdo->prepare('SELECT id, full_name, display_name, profile_pic FROM users WHERE id = ?');
$stmt->execute([$uid]);
$user = $stmt->fetch();
if (!$user) { flash('error','User not found'); redirect('search.php'); }
?>
<h1><?= e($user['display_name'] ?: $user['full_name']) ?></h1>
<section class="profile card">
  <img class="avatar large" src="<?= e($user['profile_pic'] ? ('../uploads/profile_pics/'.$user['profile_pic']) : '../assets/default-avatar.svg') ?>" alt="avatar">
</section>
<section>
  <h2>Posts</h2>
  <?php
  $ps = $pdo->prepare('SELECT content, image_filename, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC');
  $ps->execute([$uid]);
  ?>
  <div class="posts">
  <?php foreach ($ps as $post): ?>
    <article class="post card">
      <header class="post-header">
        <time datetime="<?= e($post['created_at']) ?>"><?= e($post['created_at']) ?></time>
      </header>
      <div class="content"><?= nl2br(e($post['content'])) ?></div>
      <?php if ($post['image_filename']): ?>
        <img class="post-image" src="<?= e('../uploads/post_images/'.$post['image_filename']) ?>" alt="post image">
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
