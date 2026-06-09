(function () {
  "use strict";

  /* Mobile nav */
  const burger = document.querySelector(".ge-nav__burger");
  const mobileMenu = document.getElementById("ge-mobile-menu");
  if (burger && mobileMenu) {
    burger.addEventListener("click", function () {
      const open = burger.getAttribute("aria-expanded") === "true";
      burger.setAttribute("aria-expanded", String(!open));
      mobileMenu.hidden = open;
      mobileMenu.classList.toggle("is-open", !open);
    });
    mobileMenu.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        burger.setAttribute("aria-expanded", "false");
        mobileMenu.hidden = true;
        mobileMenu.classList.remove("is-open");
      });
    });
  }

  /* Scroll reveal */
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const revealEls = document.querySelectorAll(".ge-reveal");
  if (!reducedMotion && revealEls.length && "IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -40px 0px" }
    );
    revealEls.forEach(function (el) {
      io.observe(el);
    });
  } else {
    revealEls.forEach(function (el) {
      el.classList.add("is-visible");
    });
  }

  /* Contact bulb glow on scroll */
  const contactGlow = document.querySelector("[data-contact-glow]");
  if (contactGlow) {
    let lastY = window.scrollY;
    window.addEventListener(
      "scroll",
      function () {
        const y = window.scrollY;
        const dy = y - lastY;
        if (Math.abs(dy) < 4) return;
        contactGlow.classList.toggle("is-on", dy > 0);
        lastY = y;
      },
      { passive: true }
    );
  }

  /* Contact form (client-side validation mock submit) */
  const form = document.querySelector("[data-contact-form]");
  const success = document.querySelector("[data-contact-success]");
  const resetBtn = document.querySelector("[data-contact-reset]");
  if (form && success) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const data = new FormData(form);
      const values = {
        name: String(data.get("name") || "").trim(),
        email: String(data.get("email") || "").trim(),
        phone: String(data.get("phone") || "").trim(),
        message: String(data.get("message") || "").trim(),
      };
      const errors = {};
      if (!values.name) errors.name = "Name is required";
      if (!values.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) errors.email = "Invalid email";
      if (!values.phone || values.phone.length < 7) errors.phone = "Invalid phone";
      if (!values.message) errors.message = "Message is required";

      form.querySelectorAll("[data-error]").forEach(function (el) {
        const key = el.getAttribute("data-error");
        if (errors[key]) {
          el.textContent = errors[key];
          el.hidden = false;
        } else {
          el.textContent = "";
          el.hidden = true;
        }
      });

      if (Object.keys(errors).length) return;

      const label = form.querySelector("[data-submit-label]");
      if (label) label.textContent = "Sending";
      setTimeout(function () {
        form.hidden = true;
        success.hidden = false;
        if (label) label.textContent = "Get a Quote";
        form.reset();
      }, 600);
    });

    if (resetBtn) {
      resetBtn.addEventListener("click", function () {
        success.hidden = true;
        form.hidden = false;
      });
    }
  }

  /* Contact page form */
  const cpForm = document.querySelector("[data-contact-page-form]");
  const cpSuccess = document.querySelector("[data-contact-page-success]");
  const cpReset = document.querySelector("[data-contact-page-reset]");
  if (cpForm && cpSuccess) {
    cpForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const data = new FormData(cpForm);
      const values = {
        name: String(data.get("name") || "").trim(),
        email: String(data.get("email") || "").trim(),
        phone: String(data.get("phone") || "").trim(),
        inquiry: String(data.get("inquiry") || "").trim(),
        message: String(data.get("message") || "").trim(),
      };
      const errors = {};
      if (!values.name) errors.name = "Name is required";
      if (!values.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) errors.email = "Invalid email";
      if (!values.phone || values.phone.length < 7) errors.phone = "Invalid phone";
      if (!values.inquiry) errors.inquiry = "Please choose an option";
      if (!values.message) errors.message = "Message is required";

      cpForm.querySelectorAll("[data-cp-error]").forEach(function (el) {
        const key = el.getAttribute("data-cp-error");
        const field = el.closest(".ge-cp-form__field");
        if (errors[key]) {
          el.textContent = errors[key];
          el.hidden = false;
          if (field) field.classList.add("is-error");
        } else {
          el.textContent = "";
          el.hidden = true;
          if (field) field.classList.remove("is-error");
        }
      });

      if (Object.keys(errors).length) return;

      const label = cpForm.querySelector("[data-cp-submit-label]");
      const btn = cpForm.querySelector(".ge-cp-form__submit");
      if (label) label.textContent = "Sending";
      if (btn) btn.disabled = true;
      setTimeout(function () {
        cpForm.hidden = true;
        cpSuccess.hidden = false;
        if (label) label.textContent = "Submit Now";
        if (btn) btn.disabled = false;
        cpForm.reset();
      }, 600);
    });

    if (cpReset) {
      cpReset.addEventListener("click", function () {
        cpSuccess.hidden = true;
        cpForm.hidden = false;
      });
    }
  }

  /* About page testimonial carousel */
  const testimonialRoot = document.querySelector("[data-about-testimonials]");
  if (testimonialRoot) {
    const slides = Array.from(testimonialRoot.querySelectorAll("[data-slide]"));
    const interval = parseInt(testimonialRoot.getAttribute("data-interval") || "5000", 10);
    let index = 0;
    let paused = false;
    let timer = null;

    const showSlide = function (nextIndex) {
      index = (nextIndex + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        slide.hidden = i !== index;
      });
    };

    const next = function () { showSlide(index + 1); };
    const prev = function () { showSlide(index - 1); };

    testimonialRoot.addEventListener("click", function (e) {
      if (e.target.closest("[data-testimonial-prev]")) {
        e.preventDefault();
        prev();
      }
      if (e.target.closest("[data-testimonial-next]")) {
        e.preventDefault();
        next();
      }
    });

    testimonialRoot.addEventListener("mouseenter", function () { paused = true; });
    testimonialRoot.addEventListener("mouseleave", function () { paused = false; });
    testimonialRoot.addEventListener("touchstart", function () { paused = true; }, { passive: true });
    testimonialRoot.addEventListener("touchend", function () { paused = false; });

    if (interval > 0 && slides.length > 1) {
      timer = setInterval(function () {
        if (!paused) next();
      }, interval);
    }
  }

  /* FAQ accordion */
  document.querySelectorAll("[data-faq-item]").forEach(function (item) {
    const btn = item.querySelector(".ge-faq__question");
    if (!btn) return;
    btn.addEventListener("click", function () {
      const open = item.classList.contains("is-open");
      document.querySelectorAll("[data-faq-item].is-open").forEach(function (other) {
        if (other !== item) {
          other.classList.remove("is-open");
          const otherBtn = other.querySelector(".ge-faq__question");
          if (otherBtn) otherBtn.setAttribute("aria-expanded", "false");
        }
      });
      item.classList.toggle("is-open", !open);
      btn.setAttribute("aria-expanded", String(!open));
    });
  });

  /* Projects carousel */
  const track = document.querySelector("[data-projects-track]");
  const prevBtn = document.querySelector("[data-projects-prev]");
  const nextBtn = document.querySelector("[data-projects-next]");
  if (track) {
    const getStep = function () {
      const first = track.firstElementChild;
      if (!first) return 0;
      const second = first.nextElementSibling;
      const gap = second ? second.offsetLeft - (first.offsetLeft + first.offsetWidth) : 0;
      return first.offsetWidth + gap;
    };

    const scrollByCards = function (dir) {
      const step = getStep();
      if (!step) return;
      const max = track.scrollWidth - track.clientWidth;
      const atEnd = dir === 1 && track.scrollLeft >= max - 4;
      const atStart = dir === -1 && track.scrollLeft <= 4;
      if (atEnd) {
        track.scrollTo({ left: 0, behavior: "smooth" });
        return;
      }
      if (atStart) {
        track.scrollTo({ left: max, behavior: "smooth" });
        return;
      }
      track.scrollBy({ left: dir * step, behavior: "smooth" });
    };

    if (prevBtn) prevBtn.addEventListener("click", function () { scrollByCards(-1); });
    if (nextBtn) nextBtn.addEventListener("click", function () { scrollByCards(1); });

    let paused = false;
    track.closest(".ge-projects")?.addEventListener("mouseenter", function () { paused = true; });
    track.closest(".ge-projects")?.addEventListener("mouseleave", function () { paused = false; });
    setInterval(function () {
      if (!paused) scrollByCards(1);
    }, 4200);
  }

  /* About video modal */
  const videoOpen = document.querySelector("[data-video-open]");
  const videoModal = document.querySelector("[data-video-modal]");
  const videoClose = document.querySelector("[data-video-close]");
  const showcaseVideo = document.querySelector("[data-showcase-video]");
  if (videoOpen && videoModal) {
    videoOpen.addEventListener("click", function () {
      videoModal.classList.add("is-open");
      if (showcaseVideo) {
        showcaseVideo.currentTime = 0;
        showcaseVideo.play();
      }
    });
    const closeModal = function () {
      videoModal.classList.remove("is-open");
      if (showcaseVideo) showcaseVideo.pause();
    };
    if (videoClose) videoClose.addEventListener("click", closeModal);
    videoModal.addEventListener("click", function (e) {
      if (e.target === videoModal) closeModal();
    });
  }

  /* Smooth anchor scroll for hash links */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      const id = anchor.getAttribute("href");
      if (!id || id === "#") return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: reducedMotion ? "auto" : "smooth", block: "start" });
    });
  });

  /* Lucide icons */
  if (window.lucide && typeof lucide.createIcons === "function") {
    lucide.createIcons();
  }

  /* Scroll-to-top button */
  const scrollBtn = document.getElementById("ge-scroll-top");
  const scrollRing = scrollBtn ? scrollBtn.querySelector(".ge-scroll-top__ring") : null;
  if (scrollBtn && scrollRing) {
    const updateScrollTop = function () {
      const st = window.scrollY;
      const dh = document.documentElement.scrollHeight - window.innerHeight;
      const progress = dh > 0 ? st / dh : 0;
      scrollRing.style.background =
        "conic-gradient(var(--brand) " + progress * 360 + "deg, rgba(255,255,255,0.06) 0deg)";
      scrollBtn.classList.toggle("is-visible", st > 400);
    };
    window.addEventListener("scroll", updateScrollTop, { passive: true });
    updateScrollTop();
    scrollBtn.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: reducedMotion ? "auto" : "smooth" });
    });
  }
})();
