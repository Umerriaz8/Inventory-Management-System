document.addEventListener('click', function(e){
 const target=e.target.closest('[data-confirm]');
 if(target && !confirm(target.dataset.confirm)) e.preventDefault();
});
