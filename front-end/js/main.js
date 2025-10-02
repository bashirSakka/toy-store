let toTop = document.getElementById("ScrollUp");
let filtered_items = document.getElementById("filter-items");
let lists = document.querySelectorAll("ul li[data-footer='lists']");

if (toTop) {
  window.onscroll = function () {
    if (window.scrollY >= 400) {
      toTop.style.marginRight = "20px";
      toTop.style.display = "flex";
      toTop.style.justifyContent = "center";
      toTop.style.alignItems = "center";
    } else {
      toTop.style.marginRight = "-200px";
    }
  };

  toTop.onclick = function () {
    window.scrollTo(0, 0);
  };
}

if (document.getElementById("main")) {
  document.addEventListener("DOMContentLoaded", function () {
    window.addEventListener("scroll", function () {
      const element = document.getElementById("fixed");
      const scrollPosition = window.scrollY;

      if (scrollPosition > 156) {
        element.classList.add("fixed-header");
        document.getElementById("main").style.marginTop = "100px";
      } else {
        element.classList.remove("fixed-header");
        document.getElementById("main").style.marginTop = "0px";
      }
    });
  });
}

function showItems() {
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown menu if the user clicks outside of it
window.onclick = function (event) {
  if (!event.target.matches(".dropbtn")) {
    var dropdowns = document.getElementsByClassName("dropdown-content");
    var i;
    for (i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains("show")) {
        openDropdown.classList.remove("show");
      }
    }
  }
};

document.addEventListener("DOMContentLoaded", function () {
  window.addEventListener("scroll", function () {
    const element = document.getElementById("fixed");
    const scrollPosition = window.scrollY;

    if (scrollPosition >= 92) {
      element.classList.add("fixed-header");
    } else {
      element.classList.remove("fixed-header");
    }
  });
});

// import { navBtnEffect_Enter, navBtnEffect_Leave } from "./modules/effects.js";
function navBtnEffect_Enter(nextBtn, prevBtn) {
  nextBtn.style.transform = "translateX(12px)";
  nextBtn.style.opacity = "1";

  prevBtn.style.transform = "translateX(-12px)";
  prevBtn.style.opacity = "1";
}
function navBtnEffect_Leave(nextBtn, prevBtn) {
  nextBtn.style.transform = "translateX(30px)";
  nextBtn.style.opacity = "0";

  prevBtn.style.transform = "translateX(-30px)";
  prevBtn.style.opacity = "0";
}
let slide_category_container = document.querySelectorAll(".container-category");
let slider = document.querySelectorAll(".category-slide .swiper-slide");

console.log(slide_category_container);
slide_category_container.forEach((slide) => {
  slide.addEventListener("mouseenter", () => {
    let max = slide.closest(".max");
    let prevBtn = max.querySelector(".cat-prev");
    let afterBtn = max.querySelector(".cat-after");

    navBtnEffect_Enter(afterBtn, prevBtn);
  });

  slide.addEventListener("mouseleave", () => {
    let max = slide.closest(".max");
    let prevBtn = max.querySelector(".cat-prev");
    let afterBtn = max.querySelector(".cat-after");
    navBtnEffect_Leave(afterBtn, prevBtn);
  });
});

let btn_effect = document.querySelectorAll(".btn-effect");
btn_effect.forEach((btn) => {
  btn.addEventListener("mouseenter", (e) => {
    e.currentTarget.style.setProperty("--animation-name", "btn-effect-enter");
  });

  btn.addEventListener("mouseleave", (e) => {
    e.currentTarget.style.setProperty("--animation-name", "btn-effect-leave");
  });
});
let img_toggle = document.querySelectorAll("div[data-hover='img_toggle']");
const hoverMap = {
  "/images/slide-game.png": "../../images/guitar-outdoor-removebg-preview.png",
  "/images/swimming-tyre-removebg-preview.png":
    "../../images/building-removebg-preview.png",
  "/images/larger-slide.png": "/images/kids_building_toys-removebg-preview.png",
  "/images/kitchen-toys-removebg-preview.png":
    "/images/parade-cows-removebg-preview.png",
  "/images/blue-lego-car-removebg-preview.png":
    "/images/green-lego-car-removebg-preview.png",
};

img_toggle.forEach((div) => {
  div.addEventListener("mouseenter", () => {
    let img = div.querySelector("img");
    let originalUrl = img.getAttribute("src");

    const hoverUrl = hoverMap[originalUrl];

    img.style.opacity = "0";
    img.style.transform = "scale(0.6)";
    setTimeout(() => {
      img.src = hoverUrl;
      img.style.transform = "scale(1)";
      img.style.opacity = "1";
    }, 100);

    div.addEventListener("mouseleave", () => {
      img.style.opacity = "0";
      setTimeout(() => {
        img.src = originalUrl;
        img.style.opacity = "1";
      }, 100);
    });
  });
});

let items_info = document.querySelector(" div[data-item='info']");

items_info.addEventListener("mouseenter", () => {
  let items = items_info.querySelectorAll(".item-info");
  items.forEach((item) => {
    item.addEventListener("mouseenter", () => {
      item.style.transform = "translateY(-10px)";
      item.style.position = "relative";
    });
  });
});
items_info.addEventListener("mouseleave", () => {
  let items = items_info.querySelectorAll(".item-info");
  items.forEach((item) => {
    item.addEventListener("mouseleave", () => {
      item.style.transform = "translateY(0)";
      item.style.position = "relative";
    });
  });
});
