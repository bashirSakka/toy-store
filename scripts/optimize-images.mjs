// Creates resized WebP versions of the PNG/JPEG images the static site uses,
// then points the HTML, SCSS and JS at them. Originals are kept (the WordPress
// theme templates still reference some of them).
// Run from the repo root:  npm run images   (then npm run sass)
import { readFileSync, writeFileSync, readdirSync, existsSync, statSync } from "node:fs";
import { join, dirname, extname, basename } from "node:path";
import { fileURLToPath } from "node:url";
import sharp from "sharp";

// On Windows sharp's cache keeps files open, which blocks overwriting them.
sharp.cache(false);

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const imagesDir = join(root, "images");
const htmlDir = join(root, "front-end", "html");
const scssDir = join(root, "front-end", "src", "scss");
const hoverJs = join(root, "front-end", "js", "main.js");

const MAX_CONTENT = 1200; // <img> content: largest renders ~540 CSS px, 2x for retina
const MAX_BACKGROUND = 1920; // CSS background images can span the viewport
const RASTER = /\.(png|jpe?g|jfif)$/i;

const walk = (dir) =>
  readdirSync(dir, { withFileTypes: true }).flatMap((e) =>
    e.isDirectory() ? walk(join(dir, e.name)) : [join(dir, e.name)],
  );

const htmlFiles = readdirSync(htmlDir).filter((f) => f.endsWith(".html")).map((f) => join(htmlDir, f));
const scssFiles = walk(scssDir).filter((f) => f.endsWith(".scss"));
const ref = /images\/([^"')\s?#]+)/g;
const names = (text) => [...text.matchAll(ref)].map((m) => decodeURIComponent(m[1]));

// Which images are used, and whether as a CSS background.
const used = new Map(); // name -> max dimension
for (const f of htmlFiles) for (const n of names(readFileSync(f, "utf8"))) used.set(n, Math.max(used.get(n) || 0, MAX_CONTENT));
for (const f of scssFiles) for (const n of names(readFileSync(f, "utf8"))) used.set(n, MAX_BACKGROUND);
// Hover-swap targets in main.js are file names, not paths.
for (const m of readFileSync(hoverJs, "utf8").matchAll(/"([\w.-]+\.(?:png|jpe?g))"/g)) used.set(m[1], Math.max(used.get(m[1]) || 0, MAX_CONTENT));

// Pages that already use a .webp whose PNG/JPEG source is here: rebuild the
// .webp from the source so it gets resized too.
for (const [name, max] of [...used]) {
  if (!name.endsWith(".webp")) continue;
  for (const ext of [".png", ".jpg", ".jpeg"]) {
    const src = name.slice(0, -5) + ext;
    if (!existsSync(join(imagesDir, src))) continue;
    // Never replace a .webp with one built from a lower-resolution source.
    const [a, b] = await Promise.all([sharp(join(imagesDir, src)).metadata(), sharp(join(imagesDir, name)).metadata()]);
    if (a.width >= b.width) used.set(src, max);
    break;
  }
}

const webpName = (n) => n.replace(RASTER, ".webp");
let before = 0, after = 0;
const converted = new Set();

for (const [name, max] of used) {
  if (!RASTER.test(name)) continue;
  const src = join(imagesDir, name);
  if (!existsSync(src)) { console.warn(`missing: ${name}`); continue; }
  const out = join(imagesDir, webpName(name));
  const buf = await sharp(src)
    .rotate()
    .resize({ width: max, height: max, fit: "inside", withoutEnlargement: true })
    .webp({ quality: 80, alphaQuality: 90, effort: 5 })
    .toBuffer();
  const orig = statSync(src).size;
  if (buf.length >= orig) { console.log(`keep ${name} (webp not smaller)`); continue; }
  writeFileSync(out, buf);
  converted.add(name);
  before += orig;
  after += buf.length;
  console.log(`${name.padEnd(48)} ${(orig / 1024).toFixed(0).padStart(6)} KB -> ${(buf.length / 1024).toFixed(0).padStart(5)} KB`);
}

// Point references at the WebP files and refresh the width/height attributes
// (same aspect ratio, new intrinsic size).
const dims = new Map();
for (const n of converted) {
  const m = await sharp(join(imagesDir, webpName(n))).metadata();
  dims.set(n, [m.width, m.height]);
}
const swap = (text) =>
  text.replace(ref, (all, n) => {
    const name = decodeURIComponent(n);
    return converted.has(name) ? all.slice(0, all.length - n.length) + webpName(n) : all;
  });

for (const f of htmlFiles) {
  let html = readFileSync(f, "utf8");
  html = html.replace(/<img\b[^>]*>/g, (tag) => {
    const n = (tag.match(/images\/([^"]+)"/) || [])[1];
    const name = n && decodeURIComponent(n);
    if (!name || !converted.has(name)) return tag;
    const [w, h] = dims.get(name);
    return swap(tag).replace(/width="\d+" height="\d+"/, `width="${w}" height="${h}"`);
  });
  writeFileSync(f, swap(html));
}
for (const f of scssFiles) writeFileSync(f, swap(readFileSync(f, "utf8")));

console.log(`\n${converted.size} images: ${(before / 1048576).toFixed(1)} MB -> ${(after / 1048576).toFixed(1)} MB`);
