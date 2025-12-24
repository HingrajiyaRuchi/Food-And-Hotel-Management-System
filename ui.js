// ui.js — tiny UX helpers: add entrance animations and reveal-on-scroll behavior
(function(){
  'use strict';

  function onReady(fn){
    if(document.readyState!='loading')fn();else document.addEventListener('DOMContentLoaded',fn);
  }

  onReady(function(){
    // Add initial reveal animations to key elements
    var hero = document.querySelectorAll('.jumbotron, .admin-header, .login-card, .card');
    hero && hero.forEach(function(el,i){
      // Stagger reveals slightly
      setTimeout(function(){ el.classList.add('reveal'); }, 80 * i);
    });

    // IntersectionObserver for reveal-on-scroll
    var observerOptions = {root:null, rootMargin:'0px', threshold:0.12};
    var io = null;
    if('IntersectionObserver' in window){
      io = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          if(entry.isIntersecting){
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, observerOptions);

      document.querySelectorAll('.reveal-on-scroll').forEach(function(el){
        io.observe(el);
      });
    } else {
      // Fallback: reveal all
      document.querySelectorAll('.reveal-on-scroll').forEach(function(el){ el.classList.add('is-visible'); });
    }

    // Small accessibility helper: ensure keyboard focus is visible when tabbing
    document.addEventListener('keyup', function(e){ if(e.key==='Tab') document.body.classList.add('show-focus-outline'); });
  });
})();
