document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor){
    anchor.addEventListener('click', function(e){
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if(target){ target.scrollIntoView({behavior:'smooth', block:'start'}); }
    });
  });

  document.querySelectorAll('.tool, .nav .btn, .social').forEach(function(el){
    el.addEventListener('mouseenter', function(){ 
      this.style.transform = 'translateY(-4px)'; 
      this.style.transition='transform 120ms'; 
    });
    el.addEventListener('mouseleave', function(){ 
      this.style.transform = 'translateY(0)'; 
    });
  });
});
