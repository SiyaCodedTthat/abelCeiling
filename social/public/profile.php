<?php
require_once __DIR__ . '/../includes/header.php';
require_login();
$me = get_current_user($pdo);
?>
<h1>My Profile</h1>
<section class="profile card">
  <img class="avatar large" src="<?= e($me['profile_pic'] ? ('../uploads/profile_pics/'.$me['profile_pic']) : '../assets/default-avatar.svg') ?>" alt="avatar">
  <form method="post" action="../api/profile_update.php" enctype="multipart/form-data">
    <?= csrf_input() ?>
    <label>Display name
      <input type="text" name="display_name" maxlength="100" value="<?= e($me['display_name'] ?? '') ?>">
    </label>
    <label>Update profile picture
      <input type="file" name="profile_pic" accept="image/*">
    </label>
    <button type="submit">Save</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
