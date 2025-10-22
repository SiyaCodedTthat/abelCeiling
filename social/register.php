<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$full_name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || strlen($full_name) < 2) {
        $errors[] = 'Full name is required.';
    }
    if (!validate_email($email)) {
        $errors[] = 'A valid email is required.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // Profile image optional
    $profile_image_filename = null;
    try {
        if (!empty($_FILES['profile_image'])) {
            $profile_image_filename = move_uploaded_image(
                $_FILES['profile_image'],
                path_join('uploads/profiles'),
                MAX_PROFILE_IMAGE_BYTES,
                ALLOWED_IMAGE_MIME_TYPES
            );
        }
    } catch (Throwable $e) {
        $errors[] = 'Profile image: ' . $e->getMessage();
    }

    if (empty($errors)) {
        if (find_user_by_email($email)) {
            $errors[] = 'An account with that email already exists.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $user_id = create_user($full_name, $email, $password_hash, $profile_image_filename);
            $_SESSION['user_id'] = $user_id;
            session_flash_set('success', 'Welcome, your account has been created.');
            redirect('dashboard.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<h2>Create your account</h2>
<?php if (!empty($errors)): ?>
  <div class="form-errors">
    <ul>
      <?php foreach ($errors as $e): ?><li><?php echo e($e); ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card" id="registerForm">
  <?php echo csrf_input(); ?>
  <label>Full name
    <input type="text" name="full_name" value="<?php echo e($full_name); ?>" required>
  </label>
  <label>Email
    <input type="email" name="email" value="<?php echo e($email); ?>" required>
  </label>
  <label>Password
    <input type="password" name="password" required minlength="6">
  </label>
  <label>Confirm password
    <input type="password" name="confirm_password" required minlength="6">
  </label>
  <label>Profile picture (optional)
    <input type="file" name="profile_image" accept="image/*" id="profileImageInput">
  </label>
  <div class="image-preview" id="profileImagePreview" style="display:none;"></div>
  <button class="btn" type="submit">Register</button>
  <p>Already have an account? <a href="login.php">Login</a></p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
