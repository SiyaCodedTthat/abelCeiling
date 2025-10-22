<?php
require_once __DIR__ . '/../includes/header.php';
require_login();
?>
<h1>Search Users</h1>
<div class="card">
  <input type="text" id="search-input" placeholder="Search by name or email">
  <ul id="results"></ul>
</div>
<script>
const input = document.getElementById('search-input');
const ul = document.getElementById('results');
let ctrl;
input.addEventListener('input', async (e) => {
  const q = e.target.value.trim();
  if (ctrl) ctrl.abort();
  ctrl = new AbortController();
  if (!q) { ul.innerHTML=''; return; }
  const res = await fetch('../api/search_users.php?q=' + encodeURIComponent(q), {headers:{'X-CSRF-Token': window.CSRF_TOKEN}, signal: ctrl.signal});
  const data = await res.json();
  ul.innerHTML = data.results.map(u => `<li><a href="user.php?id=${u.id}">${u.display_name || u.full_name} (${u.email})</a></li>`).join('');
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
