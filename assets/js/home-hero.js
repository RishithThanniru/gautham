(function () {
  "use strict";

  const slides = document.querySelectorAll("[data-hero-slide]");
  const copies = document.querySelectorAll("[data-hero-copy]");
  const dots = document.querySelectorAll("[data-hero-dot]");
  const cards = document.querySelectorAll("[data-brand-card]");
  if (!slides.length) return;

  let active = 0;
  let paused = false;
  let timer = null;
  const INTERVAL = 5000;

  function goTo(index) {
    const total = slides.length;
    active = ((index % total) + total) % total;

    slides.forEach(function (slide, i) {
      slide.classList.toggle("is-active", i === active);
      const video = slide.querySelector("video");
      if (video) {
        if (i === active) {
          video.play().catch(function () {});
        } else {
          video.pause();
        }
      }
    });

    copies.forEach(function (copy, i) {
      const on = i === active;
      copy.classList.toggle("is-active", on);
      copy.hidden = !on;
    });

    dots.forEach(function (dot, i) {
      dot.classList.toggle("is-active", i === active);
    });

    cards.forEach(function (card, i) {
      card.classList.toggle("is-active", i === active);
    });

    copies.forEach(function (copy, i) {
      copy.classList.remove("is-active");
      if (i === active) {
        copy.classList.add("is-active");
      }
    });
  }

  function next() {
    goTo(active + 1);
  }

  function prev() {
    goTo(active - 1);
  }

  function startAutoplay() {
    stopAutoplay();
    if (paused) return;
    timer = setInterval(next, INTERVAL);
  }

  function stopAutoplay() {
    if (timer) clearInterval(timer);
    timer = null;
  }

  dots.forEach(function (dot) {
    dot.addEventListener("click", function () {
      goTo(Number(dot.getAttribute("data-hero-dot")));
      startAutoplay();
    });
  });

  cards.forEach(function (card) {
    card.addEventListener("click", function () {
      goTo(Number(card.getAttribute("data-brand-card")));
      startAutoplay();
    });
  });

  const heroWrap = document.querySelector(".ge-hero-wrap");
  if (heroWrap) {
    heroWrap.addEventListener("mouseenter", function () {
      paused = true;
      stopAutoplay();
    });
    heroWrap.addEventListener("mouseleave", function () {
      paused = false;
      startAutoplay();
    });

    let touchStartX = null;
    heroWrap.addEventListener("touchstart", function (e) {
      touchStartX = e.touches[0].clientX;
    }, { passive: true });
    heroWrap.addEventListener("touchend", function (e) {
      if (touchStartX == null) return;
      const dx = e.changedTouches[0].clientX - touchStartX;
      if (Math.abs(dx) > 50) (dx < 0 ? next : prev)();
      touchStartX = null;
      startAutoplay();
    }, { passive: true });
  }

  goTo(0);
  startAutoplay();
})();
