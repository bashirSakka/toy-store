// Product filter tabs ("All Items" plus one tab per category).
// A tab shows the products whose class equals its data-pType; "allItems" shows all.
// Only pages that have the tabs get the click handlers; elsewhere this does nothing.
let filterTabs = document.querySelectorAll("ul li[data-pType]");
// Only the "Trending Toy" slider is filtered, not the other product sections.
let products = document.querySelectorAll(".swiper-filter div[data-filter='products']");

filterTabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    let type = tab.dataset.ptype;
    navArrowsDisplay(type);

    products.forEach((p) => {
      p.style.display =
        type === "allItems" || p.classList.contains(type) ? "flex" : "none";
    });
  });
});

// Disable the slider arrows when the filtered list fits without scrolling.
function navArrowsDisplay(type) {
  let visibleCount = Array.from(products).filter(
    (p) => type === "allItems" || p.classList.contains(type)
  ).length;

  document.querySelectorAll(".rt-arrow, .lt-arrow").forEach((arrow) => {
    arrow.classList.toggle("disabled", visibleCount <= 5);
  });
}

let ulFilter = document.querySelectorAll("#shop-hover");

//effects for products slider (when mouse enters)
ulFilter.forEach((ul) => {
  ul.addEventListener("mouseleave", (e) => {
    let compare = ul.querySelector("li[data-filter='compare']");
    let eye = ul.querySelector("li[data-filter='eye']");
    let btn = ul.querySelector("#filter-transition");
    let card = ul.querySelector(".card-body");
    if (compare && eye && btn && card) {
      eye.style.transform = "translateY(10px)";
      eye.style.opacity = "0";
      compare.style.transform = "translateY(10px)";
      compare.style.opacity = "0";
      card.style.transform = "translateY(0)";
      btn.style.bottom = "-44px";
      btn.style.opacity = "0";
    }
  });
});

////effects for products slider (when mouse leaves)

ulFilter.forEach((ul) => {
  ul.addEventListener("mouseenter", () => {
    let compare = ul.querySelector("li[data-filter='compare']");
    let eye = ul.querySelector("li[data-filter='eye']");
    let btn = ul.querySelector("#filter-transition");
    let card = ul.querySelector(".card-body");
    if (compare && eye && btn && card) {
      eye.style.transform = "translateY(0)";
      eye.style.opacity = "1";
      compare.style.transform = "translateY(0)";
      compare.style.opacity = "1";
      card.style.transform = "translateY(-40%)";

      btn.style.bottom = "10px";
      btn.style.opacity = "1";
    }
  });
});
