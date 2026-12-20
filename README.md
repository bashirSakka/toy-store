# Toy Shop

A toy store built twice: first as a hand-written static front-end (HTML, SCSS, JavaScript), then turned into a custom **WooCommerce theme** where the products, cart, checkout and blog are real.

![Home page with the hero banner, shop benefits and trending toys](docs/screenshots/home.webp)

This is a portfolio project. The products and prices are sample data, and nothing is for sale.

## Features

**Store**
- Home page sections filled from WooCommerce: newest toys with category tabs, categories, sale items, featured products and best sellers
- Shop and category pages with a category list, price filter, search and sorting
- Product pages with an image gallery, quantity buttons, description and review tabs, and a related products slider
- Add to cart without a page reload; the cart count and slide-out cart update on their own
- Cart, checkout and customer accounts through WooCommerce

**Content and forms**
- Contact form and newsletter signup with nonce checks and input validation; the contact form also has a honeypot against bots
- Messages and subscribers are saved in WP admin, so nothing is lost if the server can't send email
- "Last News" shows the latest blog posts

**Front-end**
- Responsive layout on the Bootstrap grid
- First load of the static home page cut from 6.4 MB to 1.0 MB with WebP images, lazy loading and fewer requests
- Keyboard-friendly menus, visible focus and reduced-motion support

The full list of fixes, and what is still open, is in the [front-end audit](front-end/AUDIT.md).

## Screenshots

| Home page sections | Shop |
|---|---|
| ![Deal of the day, special items and hot deals](docs/screenshots/home-sections.webp) | ![Shop page with filters and product grid](docs/screenshots/shop.webp) |

![Product page for a teddy bear with price, stock and add to cart button](docs/screenshots/product.webp)

## Built with

- **WordPress and WooCommerce:** custom classic theme in PHP, with WooCommerce template overrides
- **SCSS**, **Bootstrap 5** and **Font Awesome 7**
- **JavaScript** (ES modules, no framework) and **Swiper 11** for the sliders
- **Node.js scripts** to build the theme assets and optimize images (sharp)

## How it fits together

```text
front-end/               Static site: the source of the design
  html/                  Home, shop, product, cart, checkout, contact
  js/                    Menus, sliders, filter tabs
  src/                   SCSS, compiled to dist/css/main.css
scripts/                 Asset sync and image optimization
images/                  Shared images
wordpress-theme/toyshop/ The WooCommerce theme
  inc/home.php           Product and news sections on the home page
  inc/forms.php          Contact form and newsletter
  inc/woocommerce.php    Cart updates, product cards, related products
  woocommerce/           WooCommerce template overrides
```

The theme reuses the static site's CSS, JavaScript and images. `npm run theme:build` copies them into the theme's `assets/` folder, so styles are only edited in one place.

## Run it locally

You need [Node.js](https://nodejs.org/) and a local WordPress site with PHP 8.0 or newer, for example with [Laragon](https://laragon.org/).

**1. Get the code and build the theme assets**

```bash
git clone https://github.com/bashirSakka/toy-store.git
cd toy-store
npm install
npm run theme:build
```

**2. Install the theme**

Copy `wordpress-theme/toyshop` into your site's `wp-content/themes/` folder. Then, in WP admin:

1. Install and activate WooCommerce, then activate the **Toy Shop** theme.
2. Under **Settings → Reading**, choose a static page as the homepage.
3. Under **Settings → Permalinks**, choose **Post name**.
4. Create a page with the slug `contact`.
5. Add product categories and products. The sample products are in the database, not in this repo.

The [theme README](wordpress-theme/toyshop/README.md) has more detail, including which static page became which template.

**Only want the static site?** Serve the repo root with any web server and open `front-end/html/home.html`:

```bash
npx http-server .
```

### Commands

| Command | What it does |
|---|---|
| `npm run theme:build` | Compiles the SCSS and copies all assets into the theme |
| `npm run theme:assets` | Copies the assets without compiling |
| `npm run sass` | Compiles the SCSS only |
| `npm run images` | Creates WebP copies of the images and updates the references |

## Known limits

- Cash on delivery is the only payment method in the demo store.
- The newsletter form stores addresses but isn't connected to a mailing service.
- The footer menu and social icons are placeholders and do not link anywhere yet.

## Credits

The visual design and logo are based on the Toyup demo theme by [RadiusTheme](https://www.radiustheme.com/). This project is for learning and isn't affiliated with them.
