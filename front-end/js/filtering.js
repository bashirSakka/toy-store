let allItems = document.querySelector("ul li[data-pType='allItems']");
let inToys = document.querySelector("ul li[data-pType='inToys']");
let eduToys = document.querySelector("ul li[data-pType='eduToys']");
let dolls = document.querySelector("ul li[data-pType='dolls']");
let products = document.querySelectorAll("div[data-filter='products']");

allItems.addEventListener("click", (e) => {
  products.forEach((p) => {
    p.style.display = "none";
  });

  products.forEach((p) => {
    p.style.display = "flex";
  });
});

inToys.addEventListener("click", (e) => {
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
  products.forEach((p) => {
    p.style.display = "none";
  });

  products.forEach((p) => {
    p.classList.contains(e.currentTarget.dataset.ptype)
      ? (p.style.display = "flex")
      : (p.style.display = "none");
  });
});
