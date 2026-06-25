document.addEventListener('DOMContentLoaded', function(){
  // Toggle user menu
  document.querySelectorAll('.topbar .avatar, .topbar .avatar-btn').forEach(function(el){
    el.addEventListener('click', function(){
      var menu = document.querySelector('.topbar .user-menu');
      if(menu) menu.classList.toggle('open');
    });
  });
  // sidebar toggle
  var btn = document.querySelector('.topbar .sidebar-toggle');
  if(btn){
    btn.addEventListener('click', function(){
      document.documentElement.classList.toggle('sidebar-collapsed');
    });
  }
});
