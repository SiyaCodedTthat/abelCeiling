<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $results = search_users($q, 20);
}

include __DIR__ . '/includes/header.php';
?>
<h2>Search Users</h2>
<form method="get" class="card" id="searchForm">
  <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Search by name or email" autocomplete="off">
  <button class="btn" type="submit">Search</button>
</form>

<div class="results">
  <?php if ($q !== '' && empty($results)): ?>
    <p>No users found for "<?php echo e($q); ?>".</p>
  <?php endif; ?>
  <?php foreach ($results as $u): ?>
    <div class="user card">
      <img class="avatar" src="<?php echo $u['profile_image'] ? ('uploads/profiles/' . e($u['profile_image'])) : 'css/avatar.png'; ?>" alt="avatar">
      <div class="grow">
        <div class="name"><?php echo e($u['full_name']); ?></div>
        <div class="muted"><?php echo e($u['email']); ?></div>
      </div>
      <a class="btn" href="profile.php?id=<?php echo (int)$u['id']; ?>">View</a>
      <a class="btn secondary" href="messages.php?to=<?php echo (int)$u['id']; ?>">Message</a>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
