<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    flash('error', 'Email and password are required.');
    redirect('../public/login.php');
}

try {
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($password, $row['password_hash'])) {
        flash('error', 'Invalid credentials.');
        redirect('../public/login.php');
    }
    login_user((int)$row['id']);
    flash('success', 'Logged in successfully');
    redirect('../public/dashboard.php');
} catch (Throwable $e) {
    flash('error', 'Login failed.');
    redirect('../public/login.php');
}
