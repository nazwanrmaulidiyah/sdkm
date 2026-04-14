import './bootstrap';
import '../css/app.css';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Simple Tailwind-friendly Hero Slider
document.addEventListener('DOMContentLoaded', () => {
  const slides = Array.from(document.querySelectorAll('.carousel-slide'));
  const prevBtn = document.getElementById('hero-prev');
  const nextBtn = document.getElementById('hero-next');
  const dots = Array.from(document.querySelectorAll('.hero-dot'));

  if (!slides.length) return;

  let current = 0;
  let interval = null;
  const delay = 5000;

  function show(index) {
    slides.forEach((s, i) => {
      if (i === index) {
        s.classList.remove('opacity-0');
        s.classList.add('opacity-100');
        s.style.zIndex = 20;
      } else {
        s.classList.remove('opacity-100');
        s.classList.add('opacity-0');
        s.style.zIndex = 10;
      }
    });

    dots.forEach((d, i) => {
      if (i === index) {
        d.classList.remove('bg-white/40');
        d.classList.add('bg-[#8d2f29]','scale-110');
      } else {
        d.classList.remove('bg-[#8d2f29]','scale-110');
        d.classList.add('bg-white/40');
      }
    });

    current = index;
  }

  function next() {
    show((current + 1) % slides.length);
  }
  function prev() {
    show((current - 1 + slides.length) % slides.length);
  }

  // Wire buttons
  if (nextBtn) nextBtn.addEventListener('click', () => { next(); reset(); });
  if (prevBtn) prevBtn.addEventListener('click', () => { prev(); reset(); });

  // Wire dots
  dots.forEach(d => {
    d.addEventListener('click', (e) => {
      const idx = parseInt(e.currentTarget.dataset.index, 10) || 0;
      show(idx);
      reset();
    });
  });

  // Autoplay
  function start() {
    stop();
    interval = setInterval(next, delay);
  }
  function stop() {
    if (interval) { clearInterval(interval); interval = null; }
  }
  function reset() {
    stop();
    start();
  }

  // Pause on hover
  const carousel = document.querySelector('#hero-slider .relative');
  if (carousel) {
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
  }

  // init
  show(0);
  start();

  // accessibility: keyboard
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') { prev(); reset(); }
    if (e.key === 'ArrowRight') { next(); reset(); }
  });
});
