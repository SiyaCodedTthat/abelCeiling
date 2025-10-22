<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();

$email = trim($_POST['email'] ?? '');
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Enter a valid email.');
    redirect('../public/forgot.php');
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if ($user) {
    $token = random_token(32);
    $expires = (new DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s');
    $ins = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)');
    $ins->execute([(int)$user['id'], $token, $expires]);
    flash('success', 'Reset link: reset.php?token=' . $token);
} else {
    // Do not reveal existence
    flash('success', 'If the email exists, a reset link is generated.');
}
redirect('../public/forgot.php');
