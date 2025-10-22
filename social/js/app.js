// Basic interactivity: image preview, simple form validation helpers
(function(){
  const imgInput = document.getElementById('post-image-input');
  const preview = document.getElementById('image-preview');
  if (imgInput && preview) {
    imgInput.addEventListener('change', () => {
      const file = imgInput.files && imgInput.files[0];
      if (!file) { preview.hidden = true; preview.innerHTML=''; return; }
      const reader = new FileReader();
      reader.onload = () => {
        preview.innerHTML = `<img src="${reader.result}" alt="preview">`;
        preview.hidden = false;
      };
      reader.readAsDataURL(file);
    });
  }
})();
