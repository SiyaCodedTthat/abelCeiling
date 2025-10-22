<?php
require_once __DIR__ . '/../includes/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
if (empty($_SERVER['HTTP_X_CSRF_TOKEN']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_SERVER['HTTP_X_CSRF_TOKEN'])) {
  http_response_code(400); echo json_encode(['error' => 'bad token']); exit;
}
require_login();
$other = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
if ($other <= 0) { json_response(['messages' => []]); }
$uid = current_user_id();
$stmt = $pdo->prepare('SELECT id, sender_id, recipient_id, content, created_at FROM messages WHERE (sender_id = ? AND recipient_id = ?) OR (sender_id = ? AND recipient_id = ?) ORDER BY created_at ASC');
$stmt->execute([$uid, $other, $other, $uid]);
$rows = $stmt->fetchAll();
$messages = array_map(function($r) use ($uid) {
  return [
    'id' => (int)$r['id'],
    'mine' => (int)$r['sender_id'] === $uid,
    'content' => $r['content'],
    'created_at' => $r['created_at'],
  ];
}, $rows);
json_response(['messages' => $messages]);
