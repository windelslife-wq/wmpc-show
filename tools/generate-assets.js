/**
 * Developer utility (NOT needed on the server).
 * Generates the optimised image assets in public_html/assets/images
 * from the official logo in brand/windels-logo-original.webp
 * (logo, favicons, Open Graph image and the marketplace concept preview).
 *
 * Requires: npm i sharp @fortawesome/fontawesome-free  (run from a scratch dir)
 * Usage:    NODE_PATH=/path/to/node_modules node tools/generate-assets.js
 */
const fs = require('fs');
const path = require('path');
const sharp = require('sharp');

const ROOT = path.join(__dirname, '..', 'public_html');
const IMG = path.join(ROOT, 'assets', 'images');
fs.mkdirSync(IMG, { recursive: true });

const faDir = path.dirname(require.resolve('@fortawesome/fontawesome-free/package.json'));
function fa(name, x, y, size, color) {
  const svg = fs.readFileSync(path.join(faDir, 'svgs', 'solid', `${name}.svg`), 'utf8');
  const viewBox = svg.match(/viewBox="([^"]+)"/)[1];
  const d = [...svg.matchAll(/<path[^>]*\sd="([^"]+)"/g)].map((m) => m[1]).join(' ');
  return `<svg x="${x}" y="${y}" width="${size}" height="${size}" viewBox="${viewBox}"><path fill="${color}" d="${d}"/></svg>`;
}

/* ------------------------------------------------------------------ */
/* Official logo + cart icon (derived from the official logo)          */
/* ------------------------------------------------------------------ */
const BRAND_ORANGE = '#e67817';
const LOGO_SRC = path.join(__dirname, '..', 'brand', 'windels-logo-original.webp');
const LOGO_RATIO = 2210 / 512;

async function officialLogo() {
  // Trim the thin 4px edge line around the supplied artwork.
  return sharp(LOGO_SRC).extract({ left: 4, top: 4, width: 2210, height: 512 }).png().toBuffer();
}

async function cartIcon(size, padRatio = 0.14) {
  // Cart graphic from the left of the logo; the start of the "W" is painted over.
  const cart = await sharp(LOGO_SRC)
    .extract({ left: 4, top: 4, width: 510, height: 512 })
    .composite([{ input: { create: { width: 74, height: 470, channels: 3, background: BRAND_ORANGE } }, left: 436, top: 42 }])
    .png().toBuffer();
  const inner = Math.round(size * (1 - padRatio * 2));
  const resized = await sharp(cart).resize(inner, inner, { fit: 'contain', background: BRAND_ORANGE }).png().toBuffer();
  return sharp({ create: { width: size, height: size, channels: 3, background: BRAND_ORANGE } })
    .composite([{ input: resized, gravity: 'center' }]).png().toBuffer();
}

/* ------------------------------------------------------------------ */
/* Open Graph image 1200x630                                           */
/* ------------------------------------------------------------------ */
function gridLines(w, h, step, color) {
  let s = '';
  for (let x = 0; x <= w; x += step) s += `<line x1="${x}" y1="0" x2="${x}" y2="${h}" stroke="${color}" stroke-width="1"/>`;
  for (let y = 0; y <= h; y += step) s += `<line x1="0" y1="${y}" x2="${w}" y2="${y}" stroke="${color}" stroke-width="1"/>`;
  return s;
}

const ogSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">
  <defs>
    <radialGradient id="g1" cx="0.1" cy="0.15" r="0.6"><stop offset="0" stop-color="#e67817" stop-opacity="0.32"/><stop offset="1" stop-color="#e67817" stop-opacity="0"/></radialGradient>
    <radialGradient id="g2" cx="0.92" cy="0.9" r="0.55"><stop offset="0" stop-color="#f59e0b" stop-opacity="0.22"/><stop offset="1" stop-color="#f59e0b" stop-opacity="0"/></radialGradient>
    <linearGradient id="tg" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#ff8a1f"/><stop offset="1" stop-color="#ffc078"/></linearGradient>
  </defs>
  <rect width="1200" height="630" fill="#0e0c0b"/>
  <g opacity="0.5">${gridLines(1200, 630, 60, 'rgba(255,255,255,0.05)')}</g>
  <rect width="1200" height="630" fill="url(#g1)"/>
  <rect width="1200" height="630" fill="url(#g2)"/>

  <rect x="80" y="218" width="330" height="42" rx="21" fill="rgba(230,120,23,0.14)" stroke="rgba(230,120,23,0.55)"/>
  <circle cx="106" cy="239" r="6" fill="#ff8a1f"/>
  <text x="124" y="245" font-family="Inter" font-weight="600" font-size="16" letter-spacing="2" fill="#ffb066">PLATFORM UNDER DEVELOPMENT</text>

  <text x="80" y="336" font-family="Sora" font-weight="700" font-size="62" letter-spacing="-1.5" fill="#ffffff">BUILDING THE FUTURE OF</text>
  <text x="80" y="410" font-family="Sora" font-weight="700" font-size="62" letter-spacing="-1.5" fill="url(#tg)">GLOBAL DIGITAL COMMERCE.</text>

  <text x="80" y="474" font-family="Inter" font-weight="400" font-size="23" fill="#b5aea7">Connecting buyers, vendors, manufacturers, suppliers and digital creators.</text>

  <line x1="80" y1="530" x2="1120" y2="530" stroke="rgba(255,255,255,0.1)"/>
  <text x="80" y="572" font-family="Inter" font-weight="500" font-size="20" fill="#d6d3d1">Windels Innovations Limited  ·  Nigeria</text>
  <text x="1120" y="572" text-anchor="end" font-family="Inter" font-weight="600" font-size="20" fill="#ff9f43">windelslife.com</text>
</svg>`;

/* ------------------------------------------------------------------ */
/* Marketplace concept preview 1200x800                                */
/* ------------------------------------------------------------------ */
const navItems = [
  ['store', 'Marketplace'], ['users-gear', 'Vendors'], ['industry', 'Suppliers'],
  ['cloud-arrow-down', 'Digital Products'], ['key', 'Licensing'], ['truck-fast', 'Logistics'],
  ['shield-halved', 'Payments'], ['gears', 'Automation'],
];
let nav = '';
navItems.forEach(([ic, label], i) => {
  const y = 118 + i * 50;
  const active = i === 0;
  if (active) nav += `<rect x="16" y="${y - 6}" width="208" height="44" rx="10" fill="rgba(230,120,23,0.18)"/><rect x="16" y="${y + 6}" width="3" height="20" rx="1.5" fill="#ff8a1f"/>`;
  nav += fa(ic, 36, y + 6, 18, active ? '#ff9f43' : '#78716c');
  nav += `<text x="68" y="${y + 21}" font-family="Inter" font-weight="${active ? 600 : 500}" font-size="15" fill="${active ? '#ffffff' : '#a8a29e'}">${label}</text>`;
});

const chips = ['All categories', 'Electronics', 'Industrial', 'Fashion', 'Software', 'Digital media'];
let chipSvg = '';
let cx = 272;
chips.forEach((c, i) => {
  const w = c.length * 7.2 + 32;
  chipSvg += `<rect x="${cx}" y="178" width="${w}" height="34" rx="17" fill="${i === 0 ? '#1c1917' : '#ffffff'}" stroke="${i === 0 ? '#1c1917' : '#e7e5e4'}"/>`;
  chipSvg += `<text x="${cx + w / 2}" y="200" text-anchor="middle" font-family="Inter" font-weight="500" font-size="13.5" fill="${i === 0 ? '#ffffff' : '#57534e'}">${c}</text>`;
  cx += w + 10;
});

const products = [
  { icon: 'microchip', title: 'Smart Home Hub', cat: 'Electronics', from: '#e0f2fe', to: '#bae6fd', color: '#0369a1' },
  { icon: 'industry', title: 'Industrial Supplies', cat: 'Manufacturer', from: '#ffedd5', to: '#fed7aa', color: '#c2580a' },
  { icon: 'key', title: 'Software Licence', cat: 'Digital product', from: '#ede9fe', to: '#ddd6fe', color: '#7c3aed' },
  { icon: 'boxes-stacked', title: 'Wholesale Goods', cat: 'Supplier', from: '#d1fae5', to: '#a7f3d0', color: '#059669' },
];
let productSvg = '<defs>';
products.forEach((p, i) => {
  productSvg += `<linearGradient id="pg${i}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="${p.from}"/><stop offset="1" stop-color="${p.to}"/></linearGradient>`;
});
productSvg += '</defs>';
products.forEach((p, i) => {
  const x = 272 + i * (212 + 16);
  const y = 398;
  productSvg += `
    <rect x="${x}" y="${y}" width="212" height="246" rx="16" fill="#ffffff" stroke="#e7e5e4"/>
    <path d="M${x + 16} ${y}h180a16 16 0 0 1 16 16v114h-212v-114a16 16 0 0 1 16 -16z" fill="url(#pg${i})"/>
    <circle cx="${x + 106}" cy="${y + 65}" r="38" fill="rgba(255,255,255,0.7)"/>
    ${fa(p.icon, x + 86, y + 45, 40, p.color)}
    <rect x="${x + 14}" y="${y + 14}" width="${p.cat.length * 6.6 + 20}" height="24" rx="12" fill="rgba(255,255,255,0.85)"/>
    <text x="${x + 24}" y="${y + 30}" font-family="Inter" font-weight="600" font-size="11.5" fill="#44403c">${p.cat}</text>
    <text x="${x + 16}" y="${y + 160}" font-family="Sora" font-weight="600" font-size="15.5" fill="#1c1917">${p.title}</text>
    ${fa('circle-check', x + 16, y + 174, 13, '#059669')}
    <text x="${x + 35}" y="${y + 185}" font-family="Inter" font-weight="500" font-size="12.5" fill="#57534e">Verified vendor</text>
    <rect x="${x + 16}" y="${y + 202}" width="132" height="30" rx="9" fill="#fff3e6"/>
    <text x="${x + 82}" y="${y + 222}" text-anchor="middle" font-family="Inter" font-weight="600" font-size="12.5" fill="#b9530a">View details</text>
    <rect x="${x + 158}" y="${y + 202}" width="38" height="30" rx="9" fill="#e67817"/>
    ${fa('cart-shopping', x + 169, y + 209, 16, '#ffffff')}`;
});

const features = [
  ['lock', 'Secure payments', 'Payment infrastructure'],
  ['globe', 'Global delivery', 'Logistics integration'],
  ['key', 'Digital licensing', 'Activation infrastructure'],
];
let featureSvg = '';
features.forEach(([ic, t, s], i) => {
  const x = 272 + i * (288 + 16);
  const y = 664;
  featureSvg += `
    <rect x="${x}" y="${y}" width="288" height="96" rx="16" fill="#ffffff" stroke="#e7e5e4"/>
    <rect x="${x + 18}" y="${y + 24}" width="48" height="48" rx="12" fill="#fff3e6"/>
    ${fa(ic, x + 30, y + 36, 24, '#e67817')}
    <text x="${x + 82}" y="${y + 52}" font-family="Sora" font-weight="600" font-size="15" fill="#1c1917">${t}</text>
    <text x="${x + 82}" y="${y + 74}" font-family="Inter" font-weight="400" font-size="12.5" fill="#78716c">${s}</text>
    <rect x="${x + 206}" y="${y + 12}" width="68" height="22" rx="11" fill="#f5f5f4" stroke="#e7e5e4"/>
    <text x="${x + 240}" y="${y + 27}" text-anchor="middle" font-family="Inter" font-weight="600" font-size="11" fill="#44403c">Planned</text>`;
});

let previewSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800">
  <defs>
    <linearGradient id="banner" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#1c1917"/><stop offset="0.6" stop-color="#2a211b"/><stop offset="1" stop-color="#3b2614"/>
    </linearGradient>
    <radialGradient id="bannerGlow" cx="0.9" cy="0.1" r="0.6"><stop offset="0" stop-color="#e67817" stop-opacity="0.6"/><stop offset="1" stop-color="#e67817" stop-opacity="0"/></radialGradient>
  </defs>
  <rect width="1200" height="800" fill="#faf7f4"/>

  <!-- Sidebar -->
  <rect width="240" height="800" fill="#171412"/>
  <image x="22" y="26" width="40" height="40" href="CART_ICON_DATA_URI"/>
  <text x="74" y="46" font-family="Sora" font-weight="700" font-size="19" fill="#ffffff">WMPC</text>
  <text x="74" y="64" font-family="Inter" font-weight="500" font-size="11" fill="#a8a29e">Marketplace</text>
  ${nav}
  <rect x="16" y="686" width="208" height="90" rx="14" fill="rgba(230,120,23,0.1)" stroke="rgba(230,120,23,0.4)"/>
  <circle cx="38" cy="712" r="5" fill="#ff8a1f"/>
  <text x="52" y="717" font-family="Inter" font-weight="600" font-size="13" fill="#ffb066">Platform status</text>
  <text x="32" y="742" font-family="Inter" font-weight="500" font-size="12.5" fill="#d6d3d1">Officially under</text>
  <text x="32" y="760" font-family="Inter" font-weight="500" font-size="12.5" fill="#d6d3d1">development</text>

  <!-- Top bar -->
  <rect x="240" y="0" width="960" height="76" fill="#ffffff"/>
  <line x1="240" y1="76" x2="1200" y2="76" stroke="#e7e5e4"/>
  <rect x="272" y="19" width="470" height="40" rx="12" fill="#faf7f4" stroke="#e7e5e4"/>
  <circle cx="295" cy="37" r="7" fill="none" stroke="#94a3b8" stroke-width="2.2"/>
  <line x1="300" y1="42" x2="305" y2="47" stroke="#94a3b8" stroke-width="2.2" stroke-linecap="round"/>
  <text x="318" y="44" font-family="Inter" font-size="14" fill="#94a3b8">Search products, vendors and suppliers</text>
  <rect x="930" y="22" width="150" height="34" rx="17" fill="rgba(230,120,23,0.12)" stroke="rgba(230,120,23,0.45)"/>
  <circle cx="950" cy="39" r="5" fill="#e67817"/>
  <text x="963" y="44" font-family="Inter" font-weight="600" font-size="13" fill="#9a4a08">Concept preview</text>
  <circle cx="1124" cy="39" r="19" fill="#f5f5f4"/>
  ${fa('user', 1116, 31, 16, '#57534e')}

  <!-- Heading -->
  <text x="272" y="128" font-family="Sora" font-weight="700" font-size="26" fill="#1c1917">Discover the marketplace</text>
  <text x="272" y="156" font-family="Inter" font-size="14.5" fill="#78716c">Products from vendors, manufacturers, suppliers and digital creators</text>
  ${chipSvg}

  <!-- Banner -->
  <rect x="272" y="230" width="896" height="148" rx="18" fill="url(#banner)"/>
  <rect x="272" y="230" width="896" height="148" rx="18" fill="url(#bannerGlow)"/>
  <circle cx="1080" cy="300" r="110" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="2"/>
  <circle cx="1080" cy="300" r="70" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="2"/>
  ${fa('globe', 1046, 266, 68, '#ff8a1f')}
  <text x="304" y="286" font-family="Sora" font-weight="700" font-size="27" fill="#ffffff">Global commerce, one platform</text>
  <text x="304" y="316" font-family="Inter" font-size="15" fill="#d6d3d1">Buy, sell and source products and digital goods across borders.</text>
  <rect x="304" y="332" width="120" height="32" rx="9" fill="#e67817"/>
  <text x="364" y="353" text-anchor="middle" font-family="Inter" font-weight="600" font-size="13.5" fill="#ffffff">Explore</text>

  ${productSvg}
  ${featureSvg}
</svg>`;

/* ------------------------------------------------------------------ */
/* Write files                                                         */
/* ------------------------------------------------------------------ */
(async () => {
  const out = (f) => path.join(IMG, f);
  const logo = await officialLogo();

  // Header/footer logo (displayed ~46px tall; 640px wide covers high-density screens).
  await sharp(logo).resize(640).png({ compressionLevel: 9, palette: true, quality: 95, effort: 10 }).toFile(out('logo.png'));
  await sharp(logo).resize(640).webp({ quality: 90 }).toFile(out('logo.webp'));

  // Icons from the cart graphic.
  fs.writeFileSync(out('apple-touch-icon.png'), await sharp(await cartIcon(180)).png({ compressionLevel: 9 }).toBuffer());
  fs.writeFileSync(out('icon-192.png'), await sharp(await cartIcon(192)).png({ compressionLevel: 9, palette: true }).toBuffer());
  fs.writeFileSync(out('icon-512.png'), await sharp(await cartIcon(512)).png({ compressionLevel: 9, palette: true }).toBuffer());
  fs.writeFileSync(out('favicon-32.png'), await sharp(await cartIcon(32, 0.06)).png().toBuffer());
  for (const sz of [16, 32, 48]) {
    fs.writeFileSync(path.join('/tmp', `fav-${sz}.png`), await sharp(await cartIcon(sz, 0.06)).png().toBuffer());
  }
  if (fs.existsSync(out('favicon.svg'))) fs.unlinkSync(out('favicon.svg'));

  // Open Graph image with the official logo.
  const ogLogo = await sharp(logo).resize({ height: 104 }).png().toBuffer();
  await sharp(Buffer.from(ogSvg))
    .composite([{ input: ogLogo, left: 80, top: 72 }])
    .jpeg({ quality: 86, mozjpeg: true }).toFile(out('og-image.jpg'));

  // Marketplace concept preview.
  const cart80 = await cartIcon(80, 0.12);
  previewSvg = previewSvg.replace('CART_ICON_DATA_URI', 'data:image/png;base64,' + cart80.toString('base64'));
  const preview = sharp(Buffer.from(previewSvg));
  await preview.clone().png({ compressionLevel: 9, effort: 10 }).toFile(out('marketplace-preview.png'));
  await preview.clone().webp({ quality: 80 }).toFile(out('marketplace-preview.webp'));

  console.log('Assets generated in', IMG, '(logo ratio', LOGO_RATIO.toFixed(2) + ')');
})();
