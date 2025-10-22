<?php
require_once __DIR__ . '/db.php';

function find_user_by_email(string $email): ?array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function find_user_by_id(int $id): ?array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function create_user(string $full_name, string $email, string $password_hash, ?string $profile_image): int {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, profile_image) VALUES (?, ?, ?, ?)');
    $stmt->execute([$full_name, $email, $password_hash, $profile_image]);
    return (int)$pdo->lastInsertId();
}

function update_user_profile(int $user_id, string $full_name, ?string $profile_image = null): void {
    $pdo = get_pdo();
    if ($profile_image !== null) {
        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, profile_image = ? WHERE id = ?');
        $stmt->execute([$full_name, $profile_image, $user_id]);
    } else {
        $stmt = $pdo->prepare('UPDATE users SET full_name = ? WHERE id = ?');
        $stmt->execute([$full_name, $user_id]);
    }
}

function create_password_reset(int $user_id, string $token, int $expires_at): void {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, FROM_UNIXTIME(?))');
    $stmt->execute([$user_id, $token, $expires_at]);
}

function find_password_reset(string $token): ?array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() LIMIT 1');
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function consume_password_reset(string $token): void {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('DELETE FROM password_resets WHERE token = ?');
    $stmt->execute([$token]);
}

function update_user_password(int $user_id, string $password_hash): void {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $stmt->execute([$password_hash, $user_id]);
}

function create_post(int $user_id, string $content, ?string $image_name): int {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO posts (user_id, content, image_name) VALUES (?, ?, ?)');
    $stmt->execute([$user_id, $content, $image_name]);
    return (int)$pdo->lastInsertId();
}

function get_user_timeline(int $user_id, int $limit = 50): array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT p.*, u.full_name, u.profile_image FROM posts p JOIN users u ON p.user_id = u.id WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT ?');
    $stmt->bindValue(1, $user_id, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_dashboard_feed(int $user_id, int $limit = 50): array {
    // For now, show own posts; can be extended to friends/following
    return get_user_timeline($user_id, $limit);
}

function search_users(string $query, int $limit = 20): array {
    $pdo = get_pdo();
    $like = '%' . $query . '%';
    $stmt = $pdo->prepare('SELECT id, full_name, email, profile_image FROM users WHERE full_name LIKE ? OR email LIKE ? ORDER BY full_name LIMIT ?');
    $stmt->bindValue(1, $like, PDO::PARAM_STR);
    $stmt->bindValue(2, $like, PDO::PARAM_STR);
    $stmt->bindValue(3, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function send_message(int $from_user_id, int $to_user_id, string $body): int {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, body) VALUES (?, ?, ?)');
    $stmt->execute([$from_user_id, $to_user_id, $body]);
    return (int)$pdo->lastInsertId();
}

function get_conversation(int $user_a, int $user_b, int $limit = 100): array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY created_at ASC LIMIT ?');
    $stmt->bindValue(1, $user_a, PDO::PARAM_INT);
    $stmt->bindValue(2, $user_b, PDO::PARAM_INT);
    $stmt->bindValue(3, $user_b, PDO::PARAM_INT);
    $stmt->bindValue(4, $user_a, PDO::PARAM_INT);
    $stmt->bindValue(5, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function list_message_contacts(int $user_id): array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT u.id, u.full_name, u.email, u.profile_image, MAX(m.created_at) AS last_message_at
        FROM users u
        JOIN messages m ON (u.id = m.sender_id AND m.receiver_id = ?) OR (u.id = m.receiver_id AND m.sender_id = ?)
        WHERE u.id <> ?
        GROUP BY u.id, u.full_name, u.email, u.profile_image
        ORDER BY last_message_at DESC');
    $stmt->execute([$user_id, $user_id, $user_id]);
    return $stmt->fetchAll();
}
