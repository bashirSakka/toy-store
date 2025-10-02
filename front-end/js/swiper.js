const swiper_stars = new Swiper(".swiper-stars", {
  // Optional parameters

  loop: true,

  // If we need pagination

  // Navigation arrows

  // And if we need scrollbar
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    800: {
      slidesPerView: 3,
    },
    1024: {
      slidesPerView: 4,
    },
    1550: {
      slidesPerView: 6,
    },
  },
  spaceBetween: 10,
});
const img = new Swiper(".img_link_swiper", {
  // Optional parameters

  loop: true,

  // If we need pagination

  // Navigation arrows

  // And if we need scrollbar
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    800: {
      slidesPerView: 3,
    },
    1024: {
      slidesPerView: 4,
    },
    1550: {
      slidesPerView: 7,
    },
  },
  spaceBetween: 10,
});

//
const swiper_popular = new Swiper(".swiper_popular", {
  // Optional parameters

  loop: false,

  // If we need pagination
  // Navigation arrows
  navigation: {
    nextEl: ".popular-after-arrow",
    prevEl: ".popular-prev-arrow",
  },
  // And if we need scrollbar
  breakpoints: {
    0: {
      slidesPerView: 1,
      navigation: {
        enabled: false,
      },
    },
    800: {
      slidesPerView: 3,
    },
    1024: {
      slidesPerView: 4,
    },
    1550: {
      slidesPerView: 5,
    },
  },
  spaceBetween: 10,
});

const swiper = new Swiper(".swiper-filter", {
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
      navigation: {
        enabled: false,
      },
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

const swiper_category = new Swiper(".swiper-category", {
  // Optional parameters

  loop: true,

  // If we need pagination

  // Navigation arrows
  navigation: {
    nextEl: ".category-prev-arrow",
    prevEl: ".category-after-arrow",
  },
  observer: true,
  observeParents: true,
  resizeObserver: true,
  // And if we need scrollbar
  breakpoints: {
    0: {
      slidesPerView: 1,
      navigation: {
        enabled: false,
      },
    },
    800: {
      slidesPerView: 3,
    },
    1024: {
      slidesPerView: 4,
    },
    1500: {
      slidesPerView: 6,
    },
  },
  spaceBetween: 10,
});
