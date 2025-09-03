document.addEventListener('DOMContentLoaded', ()=>{
  // Basic client-side required fields validation marker
  document.querySelectorAll('form[novalidate] input[required], form[novalidate] select[required]').forEach(el=>{
    el.addEventListener('invalid', ()=>{
      el.classList.add('is-invalid');
    });
    el.addEventListener('input', ()=>{
      el.classList.remove('is-invalid');
    });
  });
});