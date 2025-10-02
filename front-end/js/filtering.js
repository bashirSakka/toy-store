let allItems = document.querySelector("ul li[data-pType='allItems']");
let inToys = document.querySelector("ul li[data-pType='inToys']");
let eduToys = document.querySelector("ul li[data-pType='eduToys']");
let dolls = document.querySelector("ul li[data-pType='dolls']");
let products = document.querySelectorAll("div[data-filter='products']");

allItems.addEventListener("click", (e) => {
  navArrowsDisplay(allItems);

  products.forEach((p) => {
    p.style.display = "none";
  });

  products.forEach((p) => {
    p.style.display = "flex";
  });
});

inToys.addEventListener("click", (e) => {
  navArrowsDisplay(inToys);

  products.forEach((p) => {
    p.style.display = "none";
  });

  products.forEach((p) => {
    p.classList.contains(e.currentTarget.dataset.ptype)
      ? (p.style.display = "flex")
      : (p.style.display = "none");
  });
});

eduToys.addEventListener("click", (e) => {
  navArrowsDisplay(eduToys);
  products.forEach((p) => {
    p.style.display = "none";
  });

  products.forEach((p) => {
    p.classList.contains(e.currentTarget.dataset.ptype)
      ? (p.style.display = "flex")
      : (p.style.display = "none");
  });
});

dolls.addEventListener("click", (e) => {
  navArrowsDisplay(dolls);
  products.forEach((p) => {
    p.style.display = "none";
  });

  products.forEach((p) => {
    p.classList.contains(e.currentTarget.dataset.ptype)
      ? (p.style.display = "flex")
      : (p.style.display = "none");
  });
});

function navArrowsDisplay(filterType) {
  // Find all visible products
  let visibleProducts = Array.from(products).filter((p) =>
    filterType.dataset.ptype === "allItems"
      ? true // show all
      : p.classList.contains(filterType.dataset.ptype)
  );

  if (visibleProducts.length <= 5) {
    document.querySelector(".rt-arrow").classList.add("disabled");
    document.querySelector(".lt-arrow").classList.add("disabled");
  } else {
    document.querySelector(".rt-arrow").classList.remove("disabled");
    document.querySelector(".lt-arrow").classList.remove("disabled");
  }
}

let ulFilter = document.querySelectorAll("#shop-hover");

//effects for products slider (when mouse enters)
ulFilter.forEach((ul) => {
  ul.addEventListener("mouseleave", (e) => {
    let compare = ul.querySelector("li[data-filter='compare']");
    let eye = ul.querySelector("li[data-filter='eye']");
    let btn = ul.querySelector("#filter-transition");
    let card = ul.querySelector(".card-body");
    if (compare && eye) {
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
    if (compare && eye) {
      eye.style.bottom = "translateY(0)";
      eye.style.opacity = "1";
      compare.style.transform = "translateY(0)";
      compare.style.opacity = "1";
      card.style.transform = "translateY(-40%)";

      btn.style.bottom = "10px";
      btn.style.opacity = "1";
    }
  });
});
