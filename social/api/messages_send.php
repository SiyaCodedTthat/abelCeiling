<?php
require_once __DIR__ . '/../includes/init.php';
require_post();
check_csrf();
require_login();

$recipient_id = isset($_POST['recipient_id']) ? (int)$_POST['recipient_id'] : 0;
$content = trim($_POST['content'] ?? '');
if ($recipient_id <= 0 || $content === '') { http_response_code(400); exit('Bad request'); }

// Ensure recipient exists
$u = $pdo->prepare('SELECT id FROM users WHERE id = ?');
$u->execute([$recipient_id]);
if (!$u->fetch()) { http_response_code(404); exit('User not found'); }

$stmt = $pdo->prepare('INSERT INTO messages (sender_id, recipient_id, content) VALUES (?, ?, ?)');
$stmt->execute([current_user_id(), $recipient_id, $content]);
json_response(['ok' => true]);
