// Basic JS for interactivity (no frameworks)
(function(){
  // Image preview for profile and post forms
  function setupImagePreview(inputId, previewId) {
    var input = document.getElementById(inputId);
    var preview = document.getElementById(previewId);
    if (!input || !preview) return;
    input.addEventListener('change', function() {
      var file = input.files && input.files[0];
      if (!file) { preview.style.display = 'none'; preview.innerHTML = ''; return; }
      var reader = new FileReader();
      reader.onload = function(e){
        preview.innerHTML = '<img src="' + e.target.result + '" alt="preview">';
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  }

  setupImagePreview('profileImageInput', 'profileImagePreview');
  setupImagePreview('postImageInput', 'postImagePreview');
  setupImagePreview('editProfileImageInput', 'editProfileImagePreview');

  // Simple client-side validation hints
  var registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', function(e){
      var pw = registerForm.querySelector('input[name="password"]').value;
      var cpw = registerForm.querySelector('input[name="confirm_password"]').value;
      if (pw !== cpw) {
        e.preventDefault();
        alert('Passwords do not match');
      }
    });
  }

  // Auto-scroll messages to bottom
  var thread = document.getElementById('messageThread');
  if (thread) {
    thread.scrollTop = thread.scrollHeight;
  }

  // Optional: live search suggestions (progressive enhancement)
  var searchInput = document.querySelector('#searchForm input[name="q"]');
  if (searchInput) {
    var timeout;
    searchInput.addEventListener('input', function(){
      clearTimeout(timeout);
      timeout = setTimeout(function(){
        // Submit form on pause
        searchInput.form.submit();
      }, 400);
    });
  }
})();
