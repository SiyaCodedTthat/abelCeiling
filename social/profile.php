<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$view_user_id = isset($_GET['id']) ? (int)$_GET['id'] : current_user_id();
$user = find_user_by_id($view_user_id);
if (!$user) {
    session_flash_set('error', 'User not found.');
    redirect('dashboard.php');
}

$is_own_profile = ($view_user_id === current_user_id());
$errors = [];

if ($is_own_profile && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }
    $full_name = trim($_POST['full_name'] ?? $user['full_name']);
    $new_image = null;
    try {
        if (!empty($_FILES['profile_image'])) {
            $new_image = move_uploaded_image(
                $_FILES['profile_image'],
                path_join('uploads/profiles'),
                MAX_PROFILE_IMAGE_BYTES,
                ALLOWED_IMAGE_MIME_TYPES
            );
        }
    } catch (Throwable $e) {
        $errors[] = 'Image upload: ' . $e->getMessage();
    }

    if (empty($errors)) {
        update_user_profile(current_user_id(), $full_name, $new_image);
        session_flash_set('success', 'Profile updated.');
        redirect('profile.php');
    }
}

$posts = get_user_timeline($view_user_id);

include __DIR__ . '/includes/header.php';
?>
<div class="profile">
  <div class="profile-header card">
    <img class="avatar large" src="<?php echo $user['profile_image'] ? ('uploads/profiles/' . e($user['profile_image'])) : 'css/avatar.png'; ?>" alt="avatar">
    <div>
      <h2><?php echo e($user['full_name']); ?></h2>
      <p class="muted"><?php echo e($user['email']); ?></p>
    </div>
  </div>

  <?php if ($is_own_profile): ?>
  <section class="card">
    <h3>Edit Profile</h3>
    <?php if (!empty($errors)): ?><div class="form-errors"><ul><?php foreach ($errors as $e): ?><li><?php echo e($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" id="profileForm">
      <?php echo csrf_input(); ?>
      <label>Display name
        <input type="text" name="full_name" value="<?php echo e($user['full_name']); ?>" required>
      </label>
      <label>Profile picture
        <input type="file" name="profile_image" accept="image/*" id="editProfileImageInput">
      </label>
      <div class="image-preview" id="editProfileImagePreview" style="display:none;"></div>
      <button class="btn" type="submit">Save Changes</button>
    </form>
  </section>
  <?php endif; ?>

  <section>
    <h3><?php echo $is_own_profile ? 'Your Posts' : 'Posts'; ?></h3>
    <div class="feed">
      <?php if (empty($posts)): ?>
        <p>No posts yet.</p>
      <?php else: ?>
        <?php foreach ($posts as $post): ?>
          <article class="post card">
            <div class="post-header">
              <img class="avatar" src="<?php echo $user['profile_image'] ? ('uploads/profiles/' . e($user['profile_image'])) : 'css/avatar.png'; ?>" alt="avatar">
              <div>
                <div class="name"><?php echo e($user['full_name']); ?></div>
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
  </section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
