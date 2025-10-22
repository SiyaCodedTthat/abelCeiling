<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();
require_login();

$content = trim($_POST['content'] ?? '');
if ($content === '') {
    flash('error', 'Post content is required.');
    redirect('../public/dashboard.php');
}

$config = get_config();
$imageFilename = null;
if (!empty($_FILES['image']['name'])) {
    [$ok, $res] = save_uploaded_image(
        $_FILES['image'],
        __DIR__ . '/../uploads/post_images',
        $config['security']['allowed_image_types'],
        $config['security']['max_image_bytes']
    );
    if (!$ok && $res !== 'No file uploaded') {
        flash('error', $res);
        redirect('../public/dashboard.php');
    }
    if ($ok) { $imageFilename = $res; }
}

$stmt = $pdo->prepare('INSERT INTO posts (user_id, content, image_filename) VALUES (?, ?, ?)');
$stmt->execute([current_user_id(), $content, $imageFilename]);

flash('success', 'Posted!');
redirect('../public/dashboard.php');
