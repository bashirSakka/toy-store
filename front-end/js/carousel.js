// Slide the prev/next arrows in when the mouse is over the hero carousel.
// Only the home page has this carousel, so do nothing on other pages.
// No import/export: the WordPress theme loads this as a classic script, where an
// `import` statement is a syntax error.
(() => {
  const carousel = document.querySelector(".carousel");
  const nextBtn = document.querySelector(".next-carousel");
  const prevBtn = document.querySelector(".prev-carousel");
  if (!carousel || !nextBtn || !prevBtn) return;

  const show = (on) => {
    nextBtn.style.transform = on ? "translateX(12px)" : "translateX(30px)";
    prevBtn.style.transform = on ? "translateX(-12px)" : "translateX(-30px)";
    nextBtn.style.opacity = prevBtn.style.opacity = on ? "1" : "0";
  };

  carousel.addEventListener("mouseenter", () => show(true));
  carousel.addEventListener("mouseleave", () => show(false));
  // Keyboard users tabbing into the carousel need to see the arrows too.
  carousel.addEventListener("focusin", () => show(true));
  carousel.addEventListener("focusout", (e) => {
    if (!carousel.contains(e.relatedTarget)) show(false);
  });
})();
