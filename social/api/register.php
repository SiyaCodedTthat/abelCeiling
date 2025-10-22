<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($full_name === '' || $email === '' || $password === '') {
    flash('error', 'All fields except profile picture are required.');
    redirect('../public/register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Invalid email address.');
    redirect('../public/register.php');
}

try {
    $pdo->beginTransaction();

    // Check unique email
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $pdo->rollBack();
        flash('error', 'Email already registered.');
        redirect('../public/register.php');
    }

    $config = get_config();
    $hash = password_hash($password, $config['security']['password_algo'], ['cost' => $config['security']['password_cost']]);

    $profilePic = null;
    if (!empty($_FILES['profile_pic']['name'])) {
        [$ok, $res] = save_uploaded_image(
            $_FILES['profile_pic'],
            __DIR__ . '/../uploads/profile_pics',
            $config['security']['allowed_image_types'],
            $config['security']['max_image_bytes']
        );
        if (!$ok && $res !== 'No file uploaded') {
            $pdo->rollBack();
            flash('error', $res);
            redirect('../public/register.php');
        }
        if ($ok) { $profilePic = $res; }
    }

    $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, profile_pic) VALUES (?, ?, ?, ?)');
    $stmt->execute([$full_name, $email, $hash, $profilePic]);
    $userId = (int)$pdo->lastInsertId();

    $pdo->commit();

    login_user($userId);
    flash('success', 'Welcome!');
    redirect('../public/dashboard.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Registration failed.');
    redirect('../public/register.php');
}
