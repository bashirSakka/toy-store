// Single product page: quantity +/- buttons and the Description / Reviews tabs.
// Takes over these two jobs from front-end/js/products.js, which the theme doesn't load.

document.querySelectorAll("[data-toyshop-qty]").forEach((box) => {
  const input = box.querySelector("input.qty");
  if (!input) return;

  box.querySelectorAll("[data-qty-step]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const step = Number(btn.dataset.qtyStep);
      const min = Number(input.min) || 1;
      const max = input.max ? Number(input.max) : Infinity;
      const next = Math.min(max, Math.max(min, (Number(input.value) || min) + step));
      input.value = next;
      input.dispatchEvent(new Event("change", { bubbles: true }));
    });
  });
});

const tabs = document.querySelector("[data-toyshop-tabs]");
if (tabs) {
  const buttons = tabs.querySelectorAll("[role='tab']");
  const panels = tabs.querySelectorAll("[role='tabpanel']");

  const show = (id) => {
    buttons.forEach((b) => {
      const on = b.getAttribute("aria-controls") === id;
      b.classList.toggle("selected-btn", on);
      b.setAttribute("aria-selected", on ? "true" : "false");
    });
    panels.forEach((p) => {
      p.style.display = p.id === id ? "block" : "none";
    });
  };

  buttons.forEach((b) => b.addEventListener("click", () => show(b.getAttribute("aria-controls"))));

  // "(n customer reviews)" link, and coming back after posting a review (#reviews / #comment-123).
  const openReviews = () => {
    if (!tabs.querySelector("#review_panel")) return;
    show("review_panel");
    tabs.scrollIntoView({ behavior: "smooth" });
  };
  document.querySelectorAll(".toyshop-reviews-link").forEach((a) =>
    a.addEventListener("click", (e) => {
      e.preventDefault();
      openReviews();
    })
  );
  if (/^#(reviews|review_panel|comment-\d+|respond)$/.test(window.location.hash)) openReviews();
}
