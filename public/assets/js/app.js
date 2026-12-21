const toggle =
document.getElementById('toggleSidebar');

const sidebar =
document.getElementById('sidebar');

toggle.addEventListener('click', ()=>{

sidebar.classList.toggle('hide');

document.querySelector('.content')
.classList.toggle('full');

});