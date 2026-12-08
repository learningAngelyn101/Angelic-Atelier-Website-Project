/* Angelic Atelier: tiny progressive enhancements. The site works without this. */
(function () {
  'use strict';

  /* ---- Hero slider -------------------------------------------------- */
  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.hero-dot'));
  if (slides.length > 1) {
    var current = 0, timer = null;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var show = function (n) {
      current = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
      dots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === current);
        d.setAttribute('aria-current', i === current ? 'true' : 'false');
      });
    };
    var start = function () { if (!reduce) timer = window.setInterval(function () { show(current + 1); }, 6500); };
    var stop = function () { if (timer) { window.clearInterval(timer); timer = null; } };
    dots.forEach(function (d) {
      d.addEventListener('click', function () { stop(); show(parseInt(d.getAttribute('data-go'), 10) || 0); start(); });
    });
    var hero = document.querySelector('.hero');
    if (hero) {
      hero.addEventListener('mouseenter', stop);
      hero.addEventListener('mouseleave', start);
    }
    start();
  }

  /* ---- Product gallery thumbnails ----------------------------------- */
  var main = document.getElementById('gallery-main-img');
  var thumbs = Array.prototype.slice.call(document.querySelectorAll('.thumb'));
  if (main && thumbs.length) {
    thumbs.forEach(function (t) {
      t.addEventListener('click', function (ev) {
        ev.preventDefault();
        main.src = t.getAttribute('data-src');
        thumbs.forEach(function (x) { x.classList.remove('is-active'); });
        t.classList.add('is-active');
      });
    });
  }

  /* ---- Search icon in the header jumps straight to the search box ---- */
  if (window.location.hash === '#search') {
    var box = document.getElementById('search');
    if (box) { box.focus(); }
  }
})();
