<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();

$token = $_POST['token'] ?? '';
$new = $_POST['password'] ?? '';
if ($token === '' || $new === '') {
    flash('error', 'Invalid request.');
    redirect('../public/reset.php?token=' . urlencode($token));
}

$stmt = $pdo->prepare('SELECT pr.user_id FROM password_resets pr WHERE pr.token = ? AND pr.expires_at > NOW()');
$stmt->execute([$token]);
$row = $stmt->fetch();
if (!$row) {
    flash('error', 'Invalid or expired token.');
    redirect('../public/forgot.php');
}

$config = get_config();
$hash = password_hash($new, $config['security']['password_algo'], ['cost' => $config['security']['password_cost']]);
$pdo->beginTransaction();
$upd = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
$upd->execute([$hash, (int)$row['user_id']]);
$del = $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?');
$del->execute([(int)$row['user_id']]);
$pdo->commit();

flash('success', 'Password updated. Please log in.');
redirect('../public/login.php');
