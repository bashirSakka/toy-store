let cart_product_count = document.querySelectorAll("#cart-items");
let cart_product_price = document.querySelectorAll("#cart-items-price");
let cart_btn = document.querySelector(".add-to-cart");
let product_price = document.querySelector("#single_product_price");
let plus_btn_products = document.getElementById("plus_product_btn");
let minus_btn_products = document.getElementById("minus_product_btn");
let single_product_info = document.getElementById("single-product-info");

let product_amount = document.querySelector(
  ".count-products input[type='number']"
);
if (cart_btn) {
  cart_btn.addEventListener("click", () => {
    cart_product_count.forEach((cart) => {
      let old_amount = parseInt(cart.innerHTML);

      cart.innerHTML = parseInt(product_amount.value) + old_amount;
    });

    cart_product_price.forEach((price) => {
      let unitPrice = parseInt(product_price.innerHTML.replace(/[^0-9.]/g, ""));
      let oldPrice = parseFloat(price.innerHTML.replace(/[^0-9.]/g, ""));
      let quantity = parseFloat(product_amount.value);
      let text = oldPrice + unitPrice * quantity;
      price.innerHTML = `$${text}`;
    });
  });

  plus_btn_products.addEventListener("click", () => {
    product_amount.value = parseInt(product_amount.value) + 1;
  });

  minus_btn_products.addEventListener("click", () => {
    if (parseInt(product_amount.value) > 1)
      product_amount.value = parseInt(product_amount.value) - 1;
  });
}

let products = document.querySelectorAll("div[data-filter='products']");
products.forEach((product) => {
  product.addEventListener("click", () => {
    let card_text = product.querySelector("a.card-text").innerHTML;
    let newImg = product.querySelector("img").src;
    let price = product.querySelector("h3[data-product='price']").innerHTML;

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
  let data = JSON.parse(sessionStorage.getItem("product_detail"));
  if (!data) return;
  console.log(data.price);
  document.getElementById("single_card_text").innerHTML = data.name;
  document.querySelector(" #single_product_img img").src = data.img;
  document.getElementById(
    "div[data-products='single_product_price']"
  ).innerHTML = data.price;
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
