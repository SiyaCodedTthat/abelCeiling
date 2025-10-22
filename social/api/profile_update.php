<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();
require_login();

$display_name = trim($_POST['display_name'] ?? '');
$config = get_config();
$profilePic = null;

if (!empty($_FILES['profile_pic']['name'])) {
    [$ok, $res] = save_uploaded_image(
        $_FILES['profile_pic'],
        __DIR__ . '/../uploads/profile_pics',
        $config['security']['allowed_image_types'],
        $config['security']['max_image_bytes']
    );
    if (!$ok && $res !== 'No file uploaded') {
        flash('error', $res);
        redirect('../public/profile.php');
    }
    if ($ok) { $profilePic = $res; }
}

if ($profilePic) {
    $stmt = $pdo->prepare("UPDATE users SET display_name = NULLIF(?, ''), profile_pic = ? WHERE id = ?");
    $stmt->execute([$display_name, $profilePic, current_user_id()]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET display_name = NULLIF(?, '') WHERE id = ?");
    $stmt->execute([$display_name, current_user_id()]);
}

flash('success', 'Profile updated.');
redirect('../public/profile.php');
