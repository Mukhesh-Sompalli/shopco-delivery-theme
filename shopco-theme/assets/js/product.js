// simple qty behavior
document.addEventListener('click', function(e){
  if(e.target.matches('.qty-minus') || e.target.closest('.qty-minus')){
    const box = e.target.closest('.qty') || document.querySelector('.qty');
    if(!box) return;
    const input = box.querySelector('input[type="number"]');
    input.value = Math.max(1, parseInt(input.value || 1) - 1);
  }
  if(e.target.matches('.qty-plus') || e.target.closest('.qty-plus')){
    const box = e.target.closest('.qty') || document.querySelector('.qty');
    if(!box) return;
    const input = box.querySelector('input[type="number"]');
    input.value = parseInt(input.value || 1) + 1;
  }
});
