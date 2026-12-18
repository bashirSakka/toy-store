# Front-end audit: security, performance, design

Scope: the static site in `front-end/` (`html/`, `js/`, `src/scss/`). Audited 2026-12-18.
✅ = fixed in this pass · ⬜ = still open

## Security

| | Finding | Fix |
|---|---|---|
| ✅ | **DOM XSS in `products.js`.** Product name, price and image URL are written to `sessionStorage` and later injected with `innerHTML` / `img.src`. Anything that can write to storage (another script on the origin, a crafted value) could run code on the product page. | Everything read from storage is parsed in a `try` block and written with `textContent`. Image URLs must be same-origin http(s) (`safeImageUrl`), so `javascript:` URLs are rejected. Checked with a payload in the browser: it renders as plain text. |
| ✅ | **No Content-Security-Policy.** | Every page has a `<meta>` CSP: `script-src 'self'` (no inline scripts or handlers), `object-src 'none'`, `base-uri 'self'`, `form-action 'self'`, and only Google Fonts and Google Maps are allowed as third parties. Inline `style=""` still needs `'unsafe-inline'` for styles (see below). |
| ✅ | Inline `onload="this.rel='stylesheet'"` on contact page (would need `unsafe-inline` scripts) | Replaced with a normal stylesheet link |
| ✅ | No referrer policy | `strict-origin-when-cross-origin` on all pages and the Maps iframe |
| ✅ | `target="_blank"` links with empty `href` (home); external `_blank` without `rel` (checkout) | Removed the pointless `target`; added `rel="noopener noreferrer"` |
| ✅ | `for (c of …)` created an implicit global (throws in module/strict mode) | `for (const c of …)` |
| ⬜ | **Headers a `<meta>` CSP can't set.** `frame-ancestors` (clickjacking), `X-Content-Type-Options: nosniff`, HSTS and `Permissions-Policy` must come from the web server or host. | Configure these on the server (e.g. Apache/Nginx, or in WordPress via a header plugin or `send_headers`). |
| ⬜ | The checkout privacy-policy link and the blog links on home point to a third-party demo site (`radiustheme.com/demo/...`) | Point them at your own pages |
| ⬜ | `node_modules/` and ~5,600 Font Awesome SVGs are committed; there's no `.gitignore` | Add a `.gitignore`, then `git rm -r --cached node_modules` |
| ⬜ | Inline `style=""` attributes (~140 left on home, mostly hover start states set by `filtering.js`) keep `style-src 'unsafe-inline'` in the CSP | Move them into CSS classes, then drop `'unsafe-inline'` |

## Performance

Home page on first load: **6.4 MB / 50 requests → 1.0 MB / 21 requests**. The rest loads lazily as the user scrolls.

| | Finding | Fix |
|---|---|---|
| ✅ | `bootstrap.min.css.map` (576 KB) was loaded as a **stylesheet** on every page | Removed |
| ✅ | `fontawesome.min.css` loaded next to `all.min.css`, which already contains it | Removed the duplicate |
| ✅ | Google Fonts loaded through `@import` inside `main.css`: a render-blocking chain, and in WordPress it loaded twice because the theme also enqueues it | Removed from SCSS; pages now use `<link rel="preconnect">` plus a stylesheet link |
| ✅ | Hero rocket served as a 2.2 MB PNG when a 238 KB `.webp` of it was already in `images/` | Switched to the `.webp` (the only used image with an existing webp copy) |
| ✅ | Above-the-fold logos were `loading="lazy"`; ~100 below-the-fold images were not | Logos and hero load eagerly, and the hero image has `fetchpriority="high"`. Everything else is lazy with `decoding="async"` |
| ✅ | No `width`/`height` on any `<img>`, which causes layout shift (CLS) | Real dimensions added to 220 images. The CSS guard `:where(img[width][height]){width:auto;height:auto}` keeps rendering identical (checked in the browser) |
| ✅ | Vendor scripts were parser-blocking | `defer` on vendor scripts, ES modules for the site's own scripts (both run in document order after parsing) |
| ✅ | 3 separate scroll handlers (incl. `window.onscroll`) wrote styles on every scroll event | One passive, `requestAnimationFrame`-throttled handler that writes only when state changes |
| ✅ | Memory leak: image-swap hover and info-card hover added a **new** listener on every `mouseenter` | Listeners attached once; hover image preloaded on first hover |
| ✅ | `console.log` left in production code | Removed |
| ✅ | **Images were heavy: 16 MB in `images/`, mostly PNG.** The biggest were `tlted_rocket.png` at 2.2 MB and `kid_play.jpg` at 1.6 MB, plus many 150–290 KB cut-out PNGs | `npm run images` (`scripts/optimize-images.mjs`, uses sharp) creates WebP versions capped at 1200 px (1920 px for CSS backgrounds) and rewrites the HTML/SCSS references. **61 images: 8.8 MB → 1.0 MB.** The originals stay, because the WordPress templates still use them. Rerun it after adding images, then `npm run sass` |
| ⬜ | Full Bootstrap CSS (227 KB) and Font Awesome `all.min.css` (all icon sets) ship to every page | Build Bootstrap from SCSS with only the components you use; load only the `solid` + `regular` FA sets, or use inline SVGs |
| ⬜ | No minification of `main.css` / site JS; no cache-busting version on asset URLs | `sass --style=compressed`, add `?v=` hashes or a bundler |

## Design, accessibility and SEO

| | Finding | Fix |
|---|---|---|
| ✅ | Every checkout and contact field was announced as **"Username"** (copy-pasted `aria-label`) | Each field's label now matches its placeholder; `autocomplete` tokens added (name, address, postal code, tel, email); phone uses `type="tel"` |
| ✅ | Burger menu, side-menu +/- toggles and back-to-top were mouse-only `div`/`i` elements | `role="button"`, `tabindex="0"`, Enter/Space support, `aria-expanded`, `aria-label` |
| ✅ | No visible keyboard focus indicator | `:focus-visible` outline (mouse users don't see it) |
| ✅ | Lots of looping animation and no `prefers-reduced-motion` handling | Animations and transitions are switched off when the OS asks for reduced motion; back-to-top respects it too |
| ✅ | Hero carousel arrows only appeared on mouse hover | They now appear on keyboard focus as well |
| ✅ | Logos had empty `alt` | `alt="Toyup"` |
| ✅ | Titles were generic or "Document"; no meta description | A unique `<title>` and description per page, plus `theme-color` |
| ✅ | No landmarks | `role="banner"` on the site header and `role="contentinfo"` on the footer |
| ✅ | Maps iframe had no title and loaded eagerly | `title`, `loading="lazy"` |
| ✅ | 166 copies of `style="color:#FFD43B"` on stars | `.text-star` class |
| ✅ | Bug in `filtering.js`: `eye.style.bottom = "translateY(0)"` meant the "quick view" icon never animated back in | Now sets `transform` |
| ⬜ | **No `<h1>` on any page**; heading levels are used for styling (price as `<h3>`, many `<h2>Money Return`) | One `<h1>` per page (the hero title on home), and headings that follow the outline |
| ⬜ | Product images have `alt=""`. Fine for decoration, but product photos need the product name | Use the product name as alt text |
| ⬜ | Clickable `div`s and icons are still widespread (wishlist, cart, compare, quick view, product cards, filter tabs) | Use `<button>` / `<a>`, or the same `role="button"` pattern |
| ⬜ | No `<main>` / `<nav>` landmarks; no skip-to-content link | Wrap the page content in `<main>`, menus in `<nav>`, and add a skip link |
| ⬜ | Duplicate IDs: `#shop-hover`, `#filter-transition`, `#single_product_img`, `#fixed` (2 headers on cart/checkout/product), `#country_input`, `#coupon-code` | Use classes or data attributes. `front-page.php` in the WordPress theme uses the same IDs, so change both together |
| ⬜ | Forms aren't `<form>` elements and have no `name` attributes, so they can't submit and there's no native validation | Wrap them in `<form>` with names, `required`, and a POST to the backend |
| ⬜ | Some decorative images are stretched by CSS that fixes both width and height (hero helicopter and rocket at 76×93, `out_toys` at 120×120) | `object-fit: contain` on those classes |
| ⬜ | No favicon / web manifest | Add them |

## Functional bugs found while testing (existing, not changed)

- **Checkout country search doesn't filter.** `products.js` collects the country links before the checkout `<template>` is cloned, and the IDs are duplicated, so the cloned list is never searched.
- **The cart page never shows an empty or filled state.** It loads `products.js`, but `cart.html` has no `[data-no-products]` / `[data-toBuy-products]` templates.
- **Clicking a product on the Shop page does nothing** because `Shop.html` doesn't load `products.js`. Product navigation also uses the absolute path `/front-end/html/product.html`, which only works when the repo root is the web root.
- `updatePrice` uses `parseInt` for the unit price, so cents are dropped.

## Shared with the WordPress theme

`npm run theme:assets` copies `front-end/js` and the compiled CSS into `wordpress-theme/toyshop/assets`. Changes here reach the theme on the next sync:

- `main.js` is wrapped in an IIFE, so it doesn't leak globals when WordPress loads it as a classic script.
- `carousel.js` no longer uses `import`. Before this, it was a syntax error under WordPress's classic `wp_enqueue_script`.
- `main.css` no longer `@import`s Google Fonts, which the theme already enqueues.
