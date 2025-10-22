<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }
    $content = trim($_POST['content'] ?? '');
    if ($content === '' && empty($_FILES['image']['name'])) {
        $errors[] = 'Write something or attach an image.';
    }

    $image_name = null;
    try {
        if (!empty($_FILES['image'])) {
            $image_name = move_uploaded_image(
                $_FILES['image'],
                path_join('uploads/posts'),
                MAX_POST_IMAGE_BYTES,
                ALLOWED_IMAGE_MIME_TYPES
            );
        }
    } catch (Throwable $e) {
        $errors[] = 'Image upload: ' . $e->getMessage();
    }

    if (empty($errors)) {
        create_post(current_user_id(), $content, $image_name);
        session_flash_set('success', 'Posted successfully.');
        redirect('dashboard.php');
    }
}

$feed = get_dashboard_feed(current_user_id());

include __DIR__ . '/includes/header.php';
?>
<h2>Your Timeline</h2>
<?php if (!empty($errors)): ?><div class="form-errors"><ul><?php foreach ($errors as $e): ?><li><?php echo e($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card post-form" id="postForm">
  <?php echo csrf_input(); ?>
  <textarea name="content" rows="3" placeholder="What's happening?"></textarea>
  <div class="row">
    <input type="file" name="image" accept="image/*" id="postImageInput">
    <button class="btn" type="submit">Post</button>
  </div>
  <div class="image-preview" id="postImagePreview" style="display:none;"></div>
</form>

<div class="feed">
  <?php if (empty($feed)): ?>
    <p>No posts yet. Be the first to share!</p>
  <?php else: ?>
    <?php foreach ($feed as $post): ?>
      <article class="post card">
        <div class="post-header">
          <img class="avatar" src="<?php echo $post['profile_image'] ? ('uploads/profiles/' . e($post['profile_image'])) : 'css/avatar.png'; ?>" alt="avatar">
          <div>
            <div class="name"><a href="profile.php?id=<?php echo (int)$post['user_id']; ?>"><?php echo e($post['full_name']); ?></a></div>
            <div class="time"><?php echo e(date('M d, Y H:i', strtotime($post['created_at']))); ?></div>
          </div>
        </div>
        <?php if ($post['content'] !== ''): ?><p class="content"><?php echo nl2br(e($post['content'])); ?></p><?php endif; ?>
        <?php if (!empty($post['image_name'])): ?>
          <img class="post-image" src="<?php echo 'uploads/posts/' . e($post['image_name']); ?>" alt="post image">
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
