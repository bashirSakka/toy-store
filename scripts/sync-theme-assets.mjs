// Copies the static front-end's built assets into the WordPress theme.
// Run from the repo root:  npm run theme:assets
import { cpSync, mkdirSync, readFileSync, writeFileSync, existsSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const fe = join(root, "front-end");
const out = join(root, "wordpress-theme", "toyshop", "assets");

const copy = (from, to) => {
  if (!existsSync(from)) {
    console.warn(`skip (missing): ${from}`);
    return;
  }
  mkdirSync(dirname(to), { recursive: true });
  cpSync(from, to, { recursive: true });
};

// Images
copy(join(root, "images"), join(out, "images"));

// Compiled site CSS. In front-end/dist/css it points at ../../../images/,
// in the theme the images sit at assets/images, i.e. ../images/ from assets/css.
const css = readFileSync(join(fe, "dist", "css", "main.css"), "utf8")
  .replaceAll("../../../images/", "../images/")
  .replace(/\/\*# sourceMappingURL=.*?\*\//g, "");
mkdirSync(join(out, "css"), { recursive: true });
writeFileSync(join(out, "css", "main.css"), css);

// Site JS
copy(join(fe, "js"), join(out, "js"));

// Vendor libraries
const bs = join(fe, "vendor", "bootstrap", "dist");
copy(join(bs, "css", "bootstrap.min.css"), join(out, "vendor", "bootstrap", "bootstrap.min.css"));
copy(join(bs, "js", "bootstrap.bundle.min.js"), join(out, "vendor", "bootstrap", "bootstrap.bundle.min.js"));

const sw = join(fe, "vendor", "swiper");
copy(join(sw, "swiper-bundle.min.css"), join(out, "vendor", "swiper", "swiper-bundle.min.css"));
copy(join(sw, "swiper-bundle.min.js"), join(out, "vendor", "swiper", "swiper-bundle.min.js"));

const fa = join(root, "fontawesome-free-7.0.0-web");
copy(join(fa, "css", "all.min.css"), join(out, "vendor", "fontawesome", "css", "all.min.css"));
copy(join(fa, "webfonts"), join(out, "vendor", "fontawesome", "webfonts"));

console.log(`Theme assets copied to ${out}`);
