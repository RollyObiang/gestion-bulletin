// assets/js/script.js - interactions simples
document.addEventListener('DOMContentLoaded', function() {
  // exemple : focus effect sur inputs
  document.querySelectorAll('input, select, textarea').forEach(el => {
    el.addEventListener('focus', () => el.style.outline = '2px solid rgba(43,124,255,0.15)');
    el.addEventListener('blur', () => el.style.outline = '');
  });
});
