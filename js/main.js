// js/main.js
// small enhancements: disable double submit, simple UI feedback
document.addEventListener('submit', function(e){
  const form = e.target;
  const btn = form.querySelector('.btn[type="submit"], button.btn');
  if (btn){
    btn.disabled = true;
    btn.textContent = 'Please wait...';
  }
});
