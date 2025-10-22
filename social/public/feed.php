<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$stmt = $pdo->prepare('SELECT p.id, p.content, p.image_filename, p.created_at, u.display_name, u.full_name, u.profile_pic FROM posts p JOIN users u ON u.id = p.user_id WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT 50');
$stmt->execute([current_user_id()]);
$posts = $stmt->fetchAll();
?>
<div class="posts">
<?php foreach ($posts as $post): ?>
  <article class="post card">
    <header class="post-header">
      <img class="avatar" src="<?= e($post['profile_pic'] ? ('../uploads/profile_pics/'.$post['profile_pic']) : '../assets/default-avatar.svg') ?>" alt="avatar">
      <div class="meta">
        <div class="name"><?= e($post['display_name'] ?: $post['full_name']) ?></div>
        <time datetime="<?= e($post['created_at']) ?>"><?= e($post['created_at']) ?></time>
      </div>
    </header>
    <div class="content"><?= nl2br(e($post['content'])) ?></div>
    <?php if ($post['image_filename']): ?>
      <img class="post-image" src="<?= e('../uploads/post_images/'.$post['image_filename']) ?>" alt="post image">
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
