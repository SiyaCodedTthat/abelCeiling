<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$to_id = isset($_GET['to']) ? (int)$_GET['to'] : 0;
$contacts = list_message_contacts(current_user_id());
$active_user = null;
$conversation = [];
$errors = [];

if ($to_id) {
    $active_user = find_user_by_id($to_id);
    if (!$active_user) {
        session_flash_set('error', 'User not found.');
        redirect('messages.php');
    }
    $conversation = get_conversation(current_user_id(), $to_id, 200);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }
    $body = trim($_POST['body'] ?? '');
    $receiver_id = (int)($_POST['receiver_id'] ?? 0);
    if ($receiver_id <= 0 || $body === '') {
        $errors[] = 'Message cannot be empty.';
    }
    if (empty($errors)) {
        send_message(current_user_id(), $receiver_id, $body);
        redirect('messages.php?to=' . $receiver_id);
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="messages">
  <aside class="sidebar card">
    <h3>Conversations</h3>
    <?php if (empty($contacts)): ?>
      <p>No conversations yet.</p>
    <?php else: ?>
      <ul class="contact-list">
      <?php foreach ($contacts as $c): ?>
        <li class="contact <?php echo ($to_id === (int)$c['id']) ? 'active' : ''; ?>">
          <a href="messages.php?to=<?php echo (int)$c['id']; ?>">
            <img class="avatar" src="<?php echo $c['profile_image'] ? ('uploads/profiles/' . e($c['profile_image'])) : 'css/avatar.png'; ?>" alt="avatar">
            <span><?php echo e($c['full_name']); ?></span>
          </a>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </aside>

  <section class="conversation card">
    <?php if (!$active_user): ?>
      <p>Select a conversation or <a href="search.php">find users</a> to message.</p>
    <?php else: ?>
      <header class="conv-header">
        <img class="avatar" src="<?php echo $active_user['profile_image'] ? ('uploads/profiles/' . e($active_user['profile_image'])) : 'css/avatar.png'; ?>" alt="avatar">
        <h3><?php echo e($active_user['full_name']); ?></h3>
      </header>

      <div class="thread" id="messageThread">
        <?php foreach ($conversation as $m): ?>
          <div class="bubble <?php echo ((int)$m['sender_id'] === current_user_id()) ? 'me' : 'them'; ?>">
            <div class="body"><?php echo nl2br(e($m['body'])); ?></div>
            <div class="time"><?php echo e(date('M d, Y H:i', strtotime($m['created_at']))); ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <form method="post" class="message-form" id="messageForm">
        <?php echo csrf_input(); ?>
        <input type="hidden" name="receiver_id" value="<?php echo (int)$active_user['id']; ?>">
        <textarea name="body" rows="2" placeholder="Write a message..."></textarea>
        <button class="btn" type="submit">Send</button>
      </form>
    <?php endif; ?>
  </section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
