// Shared site behaviour: header, burger menu, back-to-top, dropdowns and hover effects.
// Loaded as an ES module by the static pages and as a classic script by the
// WordPress theme, so it must not use import/export and must not leak globals.
(() => {
  "use strict";

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Let non-button elements that act as buttons (role="button") work with Enter/Space.
  function onActivate(el, handler) {
    el.addEventListener("click", handler);
    el.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        handler(e);
      }
    });
  }

  // ---- Burger menu ---------------------------------------------------------
  const menu = document.querySelector(".menu-btn");
  if (menu) {
    onActivate(menu, () => {
      menu.querySelector("#first_burger_line")?.classList.toggle("bar-1");
      menu.querySelector("#second_burger_line")?.classList.toggle("bar-2");
      menu.querySelector("#third_burger_line")?.classList.toggle("bar-3");
      const sideMenu = document.querySelector(".burger-side-menu");
      const open = sideMenu ? sideMenu.classList.toggle("show_side_menu") : false;
      menu.setAttribute("aria-expanded", String(open));
      menu.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      document.querySelectorAll(".side-menu-title").forEach((s) => {
        s.classList.toggle("side-menu-content");
      });
    });
  }

  // ---- Side menu sub-lists (+ / − toggles) --------------------------------
  function createToggle(expanded) {
    const i = document.createElement("i");
    i.classList.add(
      "fa-solid",
      "fa-lg",
      "side_drop_down",
      "shop-primary-text",
      expanded ? "fa-circle-minus" : "fa-circle-plus",
    );
    i.setAttribute("role", "button");
    i.setAttribute("tabindex", "0");
    i.setAttribute("aria-expanded", String(expanded));
    i.setAttribute("aria-label", expanded ? "Collapse section" : "Expand section");
    onActivate(i, (e) => {
      const subMenu = i.parentElement.nextElementSibling;
      if (subMenu) subMenu.classList.toggle("display-block", !expanded);
      const next = createToggle(!expanded);
      e.currentTarget.replaceWith(next);
      next.focus();
    });
    return i;
  }

  document.querySelectorAll(".side_drop_down").forEach((btn) => {
    btn.replaceWith(createToggle(false));
  });

  // ---- Scroll: sticky header + back-to-top --------------------------------
  // One passive listener, throttled to one update per animation frame, that only
  // touches the DOM when the state actually changes.
  const toTop = document.getElementById("ScrollUp");
  const header = document.getElementById("fixed");
  const main = document.getElementById("main");
  const headerThreshold = main ? 156 : 92;
  let headerFixed = null;
  let toTopShown = null;
  let ticking = false;

  if (toTop) {
    toTop.style.display = "flex";
    toTop.style.justifyContent = "center";
    toTop.style.alignItems = "center";
  }

  function updateOnScroll() {
    ticking = false;
    const y = window.scrollY;

    if (header) {
      const fixed = main ? y > headerThreshold : y >= headerThreshold;
      if (fixed !== headerFixed) {
        headerFixed = fixed;
        header.classList.toggle("fixed-header", fixed);
        if (main) main.style.marginTop = fixed ? "100px" : "0px";
      }
    }

    if (toTop) {
      const show = y >= 400;
      if (show !== toTopShown) {
        toTopShown = show;
        toTop.style.marginRight = show ? "20px" : "-200px";
      }
    }
  }

  window.addEventListener(
    "scroll",
    () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(updateOnScroll);
      }
    },
    { passive: true },
  );
  updateOnScroll();

  if (toTop) {
    toTop.setAttribute("role", "button");
    toTop.setAttribute("tabindex", "0");
    toTop.setAttribute("aria-label", "Back to top");
    onActivate(toTop, () => {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? "auto" : "smooth" });
    });
  }

  // ---- Sorting dropdown (Shop page) ---------------------------------------
  const drp = document.querySelector(".show-toys-drp");
  const drpContent = document.getElementById("myDropdown");
  if (drp && drpContent) {
    drp.addEventListener("click", (ev) => {
      ev.stopPropagation();
      drpContent.classList.toggle("show_sorting");
    });
  }

  // Close open dropdowns when clicking anywhere else.
  window.addEventListener("click", (event) => {
    if (drp && drpContent && !drp.contains(event.target) && !drpContent.contains(event.target)) {
      drpContent.classList.remove("show_sorting");
    }
    if (!event.target.matches(".dropbtn")) {
      document.querySelectorAll(".dropdown-content.show").forEach((d) => d.classList.remove("show"));
    }
  });

  // ---- Slider arrow reveal on hover ---------------------------------------
  function navBtnEffectEnter(nextBtn, prevBtn) {
    if (!nextBtn || !prevBtn) return;
    nextBtn.style.transform = "translateX(12px)";
    nextBtn.style.opacity = "1";
    prevBtn.style.transform = "translateX(-12px)";
    prevBtn.style.opacity = "1";
  }
  function navBtnEffectLeave(nextBtn, prevBtn) {
    if (!nextBtn || !prevBtn) return;
    nextBtn.style.transform = "translateX(30px)";
    nextBtn.style.opacity = "0";
    prevBtn.style.transform = "translateX(-30px)";
    prevBtn.style.opacity = "0";
  }

  document.querySelectorAll(".container-category").forEach((slide) => {
    const max = slide.closest(".max");
    if (!max) return;
    const prevBtn = max.querySelector(".cat-prev");
    const afterBtn = max.querySelector(".cat-after");
    slide.addEventListener("mouseenter", () => navBtnEffectEnter(afterBtn, prevBtn));
    slide.addEventListener("mouseleave", () => navBtnEffectLeave(afterBtn, prevBtn));
  });

  // ---- Button fill animation ----------------------------------------------
  document.querySelectorAll(".btn-effect").forEach((btn) => {
    btn.addEventListener("mouseenter", () => btn.style.setProperty("--animation-name", "btn-effect-enter"));
    btn.addEventListener("mouseleave", () => btn.style.setProperty("--animation-name", "btn-effect-leave"));
  });

  // ---- Image swap on hover ------------------------------------------------
  // Keyed by file name so it works for both the static pages (../../images/x.png)
  // and the WordPress theme (full https://…/assets/images/x.png URLs).
  const hoverMap = {
    "slide-game.png": "guitar-outdoor-removebg-preview.png",
    "swimming-tyre-removebg-preview.png": "building-removebg-preview.png",
    "larger-slide.png": "kids_building_toys-removebg-preview.png",
    "kitchen-toys-removebg-preview.png": "parade-cows-removebg-preview.png",
    "blue-lego-car-removebg-preview.png": "green-lego-car-removebg-preview.png",
  };

  document.querySelectorAll("div[data-hover='img_toggle']").forEach((div) => {
    const img = div.querySelector("img");
    if (!img) return;
    const originalUrl = img.getAttribute("src");
    const fileName = originalUrl.split("/").pop();
    // Match regardless of extension, and keep the page's format: the static
    // pages use the .webp copies, the WordPress templates still use .png.
    const ext = fileName.slice(fileName.lastIndexOf("."));
    const key = Object.keys(hoverMap).find((k) => k.replace(/\.\w+$/, ext) === fileName);
    if (!key) return;
    const hoverUrl = originalUrl.slice(0, -fileName.length) + hoverMap[key].replace(/\.\w+$/, ext);
    let timer;
    let preloaded = false;

    // Listeners are attached once (previously a new mouseleave listener was
    // added on every mouseenter, piling up handlers).
    div.addEventListener("mouseenter", () => {
      if (!preloaded) {
        new Image().src = hoverUrl;
        preloaded = true;
      }
      clearTimeout(timer);
      img.style.opacity = "0";
      img.style.transform = "scale(0.6)";
      timer = setTimeout(() => {
        img.src = hoverUrl;
        img.style.transform = "scale(1)";
        img.style.opacity = "1";
      }, 100);
    });

    div.addEventListener("mouseleave", () => {
      clearTimeout(timer);
      img.style.opacity = "0";
      timer = setTimeout(() => {
        img.src = originalUrl;
        img.style.transform = "scale(1)";
        img.style.opacity = "1";
      }, 100);
    });
  });

  // ---- Lift info items on hover -------------------------------------------
  const itemsInfo = document.querySelector("div[data-item='info']");
  if (itemsInfo) {
    itemsInfo.querySelectorAll(".item-info").forEach((item) => {
      item.style.position = "relative";
      item.addEventListener("mouseenter", () => (item.style.transform = "translateY(-10px)"));
      item.addEventListener("mouseleave", () => (item.style.transform = "translateY(0)"));
    });
  }
})();
