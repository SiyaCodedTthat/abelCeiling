<?php
require_once __DIR__ . '/../includes/header.php';
require_login();
?>
<h1>Messages</h1>
<div class="messages-grid">
  <div class="card">
    <h3>Start a conversation</h3>
    <input type="text" id="msg-search" placeholder="Search users by name/email">
    <ul id="msg-suggest"></ul>
  </div>
  <div class="card">
    <h3>Conversation</h3>
    <div id="conversation" class="conversation"></div>
    <form id="send-form">
      <input type="hidden" name="recipient_id" id="recipient_id">
      <input type="text" name="content" id="msg-input" placeholder="Type a message" required maxlength="2000">
      <button type="submit">Send</button>
    </form>
  </div>
</div>
<script>
let selectedId = null;
const msgInput = document.getElementById('msg-input');
const convo = document.getElementById('conversation');
const form = document.getElementById('send-form');
const suggest = document.getElementById('msg-suggest');
const search = document.getElementById('msg-search');

async function loadConversation() {
  if (!selectedId) return;
  const res = await fetch('../api/messages_list.php?user_id=' + selectedId, {headers:{'X-CSRF-Token': window.CSRF_TOKEN}});
  const data = await res.json();
  convo.innerHTML = data.messages.map(m => `<div class=\"bubble ${m.mine ? 'mine' : ''}\"><div class=\"meta\">${m.created_at}</div><div>${m.content}</div></div>`).join('');
  convo.scrollTop = convo.scrollHeight;
}

search.addEventListener('input', async (e) => {
  const q = e.target.value.trim();
  if (!q) { suggest.innerHTML=''; return; }
  const res = await fetch('../api/search_users.php?q=' + encodeURIComponent(q), {headers:{'X-CSRF-Token': window.CSRF_TOKEN}});
  const data = await res.json();
  suggest.innerHTML = data.results.map(u => `<li><button type=\"button\" data-id=\"${u.id}\">${u.display_name || u.full_name} (${u.email})</button></li>`).join('');
  suggest.querySelectorAll('button').forEach(b => b.addEventListener('click', () => {
    selectedId = b.dataset.id;
    document.getElementById('recipient_id').value = selectedId;
    loadConversation();
  }));
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  if (!selectedId) return;
  const body = new URLSearchParams(new FormData(form));
  const res = await fetch('../api/messages_send.php', {method:'POST', headers:{'X-CSRF-Token': window.CSRF_TOKEN}, body});
  if (res.ok) { msgInput.value=''; loadConversation(); }
});

setInterval(loadConversation, 4000);
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
