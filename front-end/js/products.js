// sessionStorage is writable by any script on the origin (and by the user), so
// everything read back from it is treated as untrusted: parsed defensively,
// written with textContent (never innerHTML) and URLs checked before use.
function readStoredJSON(key, fallback) {
  try {
    const value = JSON.parse(sessionStorage.getItem(key));
    return value ?? fallback;
  } catch {
    return fallback;
  }
}

// Only allow images served from this site (relative or same-origin http/https).
function safeImageUrl(url) {
  try {
    const u = new URL(url, window.location.href);
    if ((u.protocol === "http:" || u.protocol === "https:") && u.origin === window.location.origin) {
      return u.href;
    }
  } catch {
    /* invalid URL */
  }
  return null;
}

let no_products = document.querySelector("[data-no-products]");
let bought_products = document.querySelector("[data-toBuy-products]");
window.addEventListener("DOMContentLoaded", () => {
  if (!sessionStorage.getItem("product_detail")) {
    if (no_products) {
      no_bought_products(no_products);
    }
  } else {
    if (bought_products) {
      Bought_products(bought_products);
      getProductsDetails();
    }
  }
});

let cart_product_count = document.querySelectorAll(
  "div[data-products='cart-items']"
);
let cart_product_price = document.querySelectorAll(
  'div[data-products="cart-items-price"]'
);
let cart_btn = document.querySelector(".add-to-cart");
let product_price = document.querySelector("[single_product_price]");
let plus_btn_products = document.getElementById("plus_product_btn");
let minus_btn_products = document.getElementById("minus_product_btn");
let single_product_info = document.getElementById("single-product-info");
let cart_state = "";
let cart_items_price = document.querySelectorAll(
  "[data-products='cart-items-price']"
);
let cart_products = [].concat(readStoredJSON("cart_products", []));

let product_amount = document.querySelector(
  ".count-products input[type='number']"
);

let counter_sideCart = document.querySelector("#side_cart_counter");

let clicked_coupon = document.querySelector("#if_coupon");

let couponCard = document.getElementById("has_coupon");

if (clicked_coupon) {
  clicked_coupon.addEventListener("click", () => {
    couponCard.classList.toggle("closed");
  });
}

// sessionStorage.clear();
if (cart_btn) {
  cart_btn.addEventListener("click", () => {
    // Get or initialize cart
    let cart_products =
      [].concat(readStoredJSON("cart_products", []));

    // Get current product data
    let product_img = document.querySelector("#single_product_img img").src;
    let product_amount_value = parseInt(product_amount.value);
    let product_price = 0;

    // Calculate product price
    cart_product_price.forEach((price) => {
      product_price = updatePrice(price);
    });

    // Check if product already exists
    let existing_product = cart_products.find(
      (item) => item.img === product_img
    );

    if (existing_product) {
      // Increase amount and optionally update price
      existing_product.amount += product_amount_value;
      existing_product.price = product_price; // optional if price can change
    } else {
      // Create new product entry
      let purchase_detail = {
        img: product_img,
        amount: product_amount_value,
        price: product_price,
      };
      cart_products.push(purchase_detail);
    }

    // Save back to sessionStorage
    sessionStorage.setItem("cart_products", JSON.stringify(cart_products));

    // Recalculate total amount
    let total_amount = cart_products.reduce(
      (sum, p) => sum + parseInt(p.amount),
      0
    );

    // Update all counters visually
    cart_product_count.forEach((cart) => {
      cart.textContent = total_amount;
    });

    // Show cart overlay
    document.querySelector(".shop-status-bg").classList.remove("d-none");

    // Update counter in side cart
    counter_sideCart.value = total_amount;
  });

  // Quantity buttons
  if (plus_btn_products) {
    plus_btn_products.addEventListener("click", () => {
      addProducts(product_amount);
    });
  }

  if (minus_btn_products) {
    minus_btn_products.addEventListener("click", () => {
      if (parseInt(product_amount.value) > 1) removeProducts(product_amount);
    });
  }
}

let products = document.querySelectorAll("div[data-filter='products']");
products.forEach((product) => {
  product.addEventListener("click", () => {
    let card_text = product.querySelector(".card-text").textContent.trim();
    let newImg = product.querySelector("img").src;
    let price = product.querySelector('h3[data-product="price"]').textContent.trim();

    let productData = {
      name: card_text,
      img: newImg,
      price: price,
    };

    sessionStorage.setItem("product_detail", JSON.stringify(productData));

    window.location.href = "/front-end/html/product.html";
  });
});
window.addEventListener("DOMContentLoaded", () => {
  getProductsDetails();
});
let description_btn = document.querySelector("#description_btn");
let reviews_btn = document.querySelector("#reviews_btn");
let review_panel = document.querySelector("#review_panel");
let description_panel = document.querySelector("#description_panel");

let product_btns = document.querySelectorAll(
  "div[data-products='single_product_info']"
);
product_btns.forEach((btn) => {
  btn.addEventListener("click", (e) => {
    product_btns.forEach((btn) => {
      btn.classList.remove("selected-btn");
    });
    e.currentTarget.classList.add("selected-btn");
    if (e.currentTarget.id == "reviews_btn") {
      description_panel.style.display = "none";
      review_panel.style.display = "block";
    } else {
      review_panel.style.display = "none";
      description_panel.style.display = "block";
    }
  });
});

let product_delete = document.querySelectorAll(
  "div[data-products='side_cart']"
);
product_delete.forEach((item) => {
  item.addEventListener("click", () => {
    let wrapper = item.parentElement;
    wrapper.remove();
  });
});

let plus_cart_btn = document.querySelectorAll(
  'div[data-products="plus_cart_btn"]'
);
let minus_cart_btn = document.querySelectorAll(
  'div[data-products="minus_cart_btn"]'
);
if (plus_cart_btn) {
  plus_cart_btn.forEach((item) => {
    let cart;
    item.addEventListener("click", (e) => {
      let wrapper = item.parentElement;
      cart = wrapper.querySelector("#side_cart_counter");
      addProducts(cart);
      updateProductsThroughCart(cart);
    });
    cart_product_price.forEach((price) => {
      //  price.innerHtml =
    });
  });
}

if (minus_cart_btn) {
  minus_cart_btn.forEach((item) => {
    let cart;
    item.addEventListener("click", (e) => {
      let wrapper = item.parentElement;
      cart = wrapper.querySelector("#side_cart_counter");
      removeProducts(cart);
      updateProductsThroughCart(cart);
    });
  });
}
function addProducts(target) {
  target.value = parseInt(target.value) + 1;
}

function removeProducts(target) {
  if (target.value == 0) {
    target.closest(".product-row").remove();
  } else {
    target.value = parseInt(target.value) - 1;
  }
}
function updatePrice(price) {
  let unitPrice = parseInt(product_price.textContent.replace(/[^0-9.]/g, ""));
  let oldPrice = parseFloat(price.textContent.replace(/[^0-9.]/g, ""));
  let quantity = parseFloat(product_amount.value);
  let text = oldPrice + unitPrice * quantity;
  price.textContent = `$${text}`;
  return `${text}`;
}

function updateProductsThroughCart(value) {
  let counter_value = parseInt(value.value);
  let price = parseFloat(product_price.textContent.replace(/[^0-9.]/g, ""));

  let updated_price = price * counter_value;
  cart_product_price.forEach((cart) => {
    cart.textContent = `$${updated_price}`;
  });
}

let countryItems = document.querySelectorAll("a[data-order='country']");

let country_input = document.getElementById("country_input");

if (countryItems) {
  countryItems.forEach((country) => {
    country.addEventListener("click", () => {
      country_input.value = country.textContent.trim();
    });
  });
}

let searchInput = document.getElementById("search");

if (searchInput) {
  searchInput.addEventListener("input", (e) => {
    countryItems.forEach((item) => {
      item.classList.remove("search_found");
    });

    let input = e.target.value;

    let filter = input.toLowerCase();

    let firstFound;

    for (const c of countryItems) {
      if (c.textContent.toLowerCase().includes(filter)) {
        firstFound = c;
        break;
      }
    }
    countryItems.forEach((c) => {
      if (c.textContent.toLowerCase().includes(filter)) {
        c.style.display = "block";
        firstFound.classList.add("search_found");
      } else {
        c.style.display = "none";
      }
    });
  });
}
function no_bought_products(el) {
  const clone = el.content.cloneNode(true).children[0];

  document.querySelector(".noProducts").append(clone);
}
function Bought_products(el) {
  const clone = el.content.cloneNode(true).children[0];

  document.querySelector(".ExistsProducts").append(clone);
}

function getProductsDetails() {
  let data = readStoredJSON("product_detail", null);
  if (!data) return;

  document
    .querySelectorAll("[data-product-text='single_card_text']")
    .forEach((t) => {
      if (t.parentElement.id === "added_toast") {
        t.textContent = `"${String(data.name ?? "")}"`;
      } else t.textContent = String(data.name ?? "");
    });
  document.querySelectorAll(" #single_product_img img").forEach((img) => {
    const src = safeImageUrl(data.img);
    if (src) img.src = src;
  });
  document.querySelectorAll("[single_product_price]").forEach((p) => {
    p.textContent = String(data.price ?? "");
  });
}
