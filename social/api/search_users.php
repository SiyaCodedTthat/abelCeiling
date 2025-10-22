<?php
require_once __DIR__ . '/../includes/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
if (empty($_SERVER['HTTP_X_CSRF_TOKEN']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_SERVER['HTTP_X_CSRF_TOKEN'])) {
  http_response_code(400); echo json_encode(['error' => 'bad token']); exit;
}
require_login();
$q = trim($_GET['q'] ?? '');
if ($q === '') { json_response(['results' => []]); }
$like = '%' . $q . '%';
$stmt = $pdo->prepare('SELECT id, full_name, display_name, email FROM users WHERE (full_name LIKE ? OR email LIKE ? OR display_name LIKE ?) ORDER BY full_name LIMIT 10');
$stmt->execute([$like, $like, $like]);
json_response(['results' => $stmt->fetchAll()]);
