# Toy Shop WordPress theme

Classic WooCommerce theme built from the static pages in `front-end/html/`.

## Build the assets

`assets/` is generated and not committed. From the repo root:

```powershell
npm run theme:build   # compile SCSS, then copy CSS/JS/images/vendor into assets/
npm run theme:assets  # copy only (when main.css is already compiled)
```

## Install

1. Copy (or symlink) this `toyshop` folder into `wp-content/themes/` of a WordPress site.
2. Install and activate **WooCommerce**, run its setup wizard (it creates Shop, Cart, Checkout, My Account pages).
3. Activate **Toy Shop** under Appearance → Themes.
4. Settings → Reading → "A static page" → pick any page as the Homepage (`front-page.php` renders it).
5. Create a page with the slug `contact` (or pick the "Contact" template).
6. Add product categories (with thumbnails) and products. They appear in the header's "All Categories" menu and the shop sidebar.

## What maps where

| Static page | Theme file |
|---|---|
| header / nav / mobile menu | `header.php` |
| side cart + footer | `footer.php` (side cart = WooCommerce mini cart) |
| `home.html` | `front-page.php`, product sections filled by `inc/home.php` |
| `Shop.html` | `woocommerce/archive-product.php` + `woocommerce/content-product.php` |
| `product.html` | WooCommerce default single product, wrapped and styled (`css/woocommerce.css`) |
| `cart.html`, `checkout.html` | WooCommerce Cart / Checkout pages through `page.php` |
| `contact_1.html` | `page-contact.php`; the contact form and newsletter signup are handled in `inc/forms.php` and saved under **Messages** / **Subscribers** in WP admin |

`products.js` and `filtering.js` are not loaded: WooCommerce now handles the cart and filtering.
