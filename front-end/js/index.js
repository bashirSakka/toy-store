let toTop = document.getElementById("ScrollUp");
let filtered_items = document.getElementById("filter-items");
let lists = document.querySelectorAll("ul li[data-footer='lists']");

console.log(lists);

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
        document.getElementById("main").style.marginTop = "60px";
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

const swiper = new Swiper(".swiper", {
  // Optional parameters

  loop: false,

  // If we need pagination

  // Navigation arrows
  navigation: {
    nextEl: ".lt-arrow",
    prevEl: ".rt-arrow",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    756: {
      slidesPerView: 4,
    },
    1024: {
      slidesPerView: 5,
    },
  },
  spaceBetween: 10,
});
