/**
 * Generates the artwork used by the static prototypes.
 *
 * The prototypes ship no stock photography — using licensed images of people
 * in a health context would misrepresent a demo as real editorial work. Instead
 * every slot is filled with generated SVG art: layered organic gradients with a
 * soft grain, drawn from the same palette as the design tokens. They are a few
 * kilobytes each, resolution-independent, and readable in light and dark mode.
 *
 * In production these files are replaced by the publication's own commissioned
 * photography, at the sizes registered in inc/setup.php.
 */

const fs = require('fs');
const path = require('path');

const OUT = path.join(__dirname, '..', 'static', 'assets', 'img');

/** Deterministic pseudo-random so rebuilds produce byte-identical files. */
function rng(seed) {
  let s = 0;
  for (let i = 0; i < seed.length; i++) s = (s * 31 + seed.charCodeAt(i)) >>> 0;
  return () => {
    s = (s * 1664525 + 1013904223) >>> 0;
    return s / 4294967296;
  };
}

/** Palettes keyed to the topic they illustrate. */
const PALETTES = {
  sleep: ['#141d38', '#2c2f6b', '#5b3fc4', '#7fb7d8'],
  fitness: ['#0a2f4d', '#1a4fae', '#38a0cf', '#7ce0c0'],
  gut: ['#4a2230', '#a8324a', '#e07a5f', '#f0c98d'],
  weight: ['#5c3d0b', '#a76a06', '#e0a53c', '#f5d9a3'],
  nutrition: ['#06302a', '#0b6650', '#5cbf8e', '#d7c86a'],
  mental: ['#2e1b52', '#5b3fc4', '#8f7ae0', '#d5cbf5'],
  longevity: ['#08302f', '#0e7a5f', '#57c0a0', '#e3b86b'],
  hydration: ['#0d3b52', '#1f6f9c', '#4fb0d4', '#bfe4f2'],
  research: ['#101c33', '#1f3f70', '#4478c8', '#67c9b0'],
  product: ['#f1f5f3', '#cfe0d8', '#0e7a5f', '#e8eeeb'],
  neutral: ['#0f2a24', '#0e7a5f', '#6cbfa1', '#eaf6f1'],
};

/**
 * Organic gradient composition.
 *
 * @param {string} name    Output file name (no extension).
 * @param {string} palette Palette key.
 * @param {number} w       Width.
 * @param {number} h       Height.
 * @param {string} [motif] Optional overlay: 'bottle' | 'jar' | 'tub'.
 */
function artwork(name, palette, w, h, motif) {
  const colors = PALETTES[palette] || PALETTES.neutral;
  const rand = rng(name);
  const id = name.replace(/[^a-z0-9]/gi, '');

  // Six soft blobs positioned deterministically inside the frame. Sizes and
  // opacities vary widely so the result reads as depth rather than a flat wash.
  const blobs = Array.from({ length: 6 }, (_, i) => {
    const cx = Math.round((0.1 + rand() * 0.85) * w);
    const cy = Math.round((0.05 + rand() * 0.9) * h);
    const r = Math.round((0.14 + rand() * 0.34) * Math.max(w, h));
    const fill = colors[(i + 2) % colors.length];
    const op = (0.28 + rand() * 0.55).toFixed(2);
    return `<circle cx="${cx}" cy="${cy}" r="${r}" fill="${fill}" opacity="${op}"/>`;
  }).join('');

  // A soft directional light gives the composition depth, the way a lit
  // photograph does, without introducing a hard edge.
  const sweep = `<rect width="${w}" height="${h}" fill="url(#light${id})"/>`;

  const motifs = {
    bottle: `<g transform="translate(${w / 2},${h / 2})" opacity=".92">
      <rect x="-64" y="-96" width="128" height="196" rx="26" fill="rgba(255,255,255,.94)"/>
      <rect x="-40" y="-124" width="80" height="34" rx="10" fill="rgba(255,255,255,.94)"/>
      <rect x="-46" y="-46" width="92" height="112" rx="12" fill="${colors[2]}" opacity=".16"/>
      <rect x="-46" y="-46" width="92" height="10" rx="5" fill="${colors[2]}" opacity=".5"/>
      <rect x="-46" y="-24" width="64" height="7" rx="3.5" fill="${colors[2]}" opacity=".32"/>
      <rect x="-46" y="-8" width="74" height="7" rx="3.5" fill="${colors[2]}" opacity=".32"/>
    </g>`,
    jar: `<g transform="translate(${w / 2},${h / 2})" opacity=".92">
      <rect x="-78" y="-70" width="156" height="150" rx="22" fill="rgba(255,255,255,.94)"/>
      <rect x="-86" y="-96" width="172" height="34" rx="12" fill="rgba(255,255,255,.98)"/>
      <circle cx="0" cy="6" r="44" fill="${colors[2]}" opacity=".18"/>
      <path d="M-30 6h60M-30 26h42" stroke="${colors[2]}" stroke-width="7" stroke-linecap="round" opacity=".4"/>
    </g>`,
    tub: `<g transform="translate(${w / 2},${h / 2})" opacity=".92">
      <path d="M-86 -60h172l-14 150a16 16 0 0 1-16 14h-96a16 16 0 0 1-16-14z" fill="rgba(255,255,255,.94)"/>
      <rect x="-94" y="-86" width="188" height="32" rx="12" fill="rgba(255,255,255,.98)"/>
      <rect x="-52" y="-24" width="104" height="12" rx="6" fill="${colors[2]}" opacity=".45"/>
      <rect x="-52" y="4" width="76" height="9" rx="4.5" fill="${colors[2]}" opacity=".3"/>
      <rect x="-52" y="22" width="88" height="9" rx="4.5" fill="${colors[2]}" opacity=".3"/>
    </g>`,
  };

  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${w} ${h}" width="${w}" height="${h}" role="img" aria-label="${name.replace(/-/g, ' ')}">
  <defs>
    <linearGradient id="bg${id}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="${colors[0]}"/>
      <stop offset="1" stop-color="${colors[1]}"/>
    </linearGradient>
    <filter id="soft${id}" x="-30%" y="-30%" width="160%" height="160%">
      <feGaussianBlur stdDeviation="${Math.round(Math.min(w, h) / 9)}"/>
    </filter>
    <linearGradient id="light${id}" x1="0.15" y1="1" x2="0.85" y2="0">
      <stop offset="0" stop-color="#ffffff" stop-opacity="0"/>
      <stop offset="0.55" stop-color="#ffffff" stop-opacity="0.14"/>
      <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
    </linearGradient>
    <filter id="grain${id}">
      <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="3" stitchTiles="stitch"/>
      <feColorMatrix type="saturate" values="0"/>
    </filter>
  </defs>
  <rect width="${w}" height="${h}" fill="url(#bg${id})"/>
  <g filter="url(#soft${id})">${blobs}</g>
  ${sweep}
  ${motif ? motifs[motif] : ''}
  <rect width="${w}" height="${h}" filter="url(#grain${id})" opacity=".14" style="mix-blend-mode:overlay"/>
</svg>
`;
}

/**
 * Avatar: initials on a two-tone field. Honest about being a placeholder while
 * still reading as a portrait slot in the layout.
 */
function avatar(name, initials, palette) {
  const colors = PALETTES[palette] || PALETTES.neutral;
  const id = name.replace(/[^a-z0-9]/gi, '');

  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 192" width="192" height="192" role="img" aria-label="${initials}">
  <defs>
    <linearGradient id="a${id}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="${colors[1]}"/>
      <stop offset="1" stop-color="${colors[0]}"/>
    </linearGradient>
  </defs>
  <rect width="192" height="192" fill="url(#a${id})"/>
  <circle cx="96" cy="74" r="34" fill="rgba(255,255,255,.22)"/>
  <path d="M28 192c0-37.6 30.4-68 68-68s68 30.4 68 68z" fill="rgba(255,255,255,.22)"/>
  <text x="96" y="112" text-anchor="middle" font-family="Georgia, serif" font-size="62" font-weight="600" fill="rgba(255,255,255,.95)">${initials}</text>
</svg>
`;
}

const FILES = [
  ['photo-sleep', () => artwork('photo-sleep', 'sleep', 1200, 750)],
  ['photo-fitness', () => artwork('photo-fitness', 'fitness', 1200, 750)],
  ['photo-gut', () => artwork('photo-gut', 'gut', 1200, 750)],
  ['photo-weight', () => artwork('photo-weight', 'weight', 1200, 750)],
  ['photo-nutrition', () => artwork('photo-nutrition', 'nutrition', 1200, 750)],
  ['photo-mental', () => artwork('photo-mental', 'mental', 1200, 750)],
  ['photo-longevity', () => artwork('photo-longevity', 'longevity', 1200, 750)],
  ['photo-hydration', () => artwork('photo-hydration', 'hydration', 1200, 750)],
  ['photo-research', () => artwork('photo-research', 'research', 1200, 750)],
  ['hero-portrait', () => artwork('hero-portrait', 'nutrition', 900, 900)],
  ['video-poster', () => artwork('video-poster', 'research', 1600, 900)],
  ['product-magnesium', () => artwork('product-magnesium', 'product', 1000, 1000, 'tub')],
  ['product-creatine', () => artwork('product-creatine', 'product', 1000, 1000, 'tub')],
  ['product-protein', () => artwork('product-protein', 'product', 1000, 1000, 'tub')],
  ['product-omega', () => artwork('product-omega', 'product', 1000, 1000, 'bottle')],
  ['product-capsules', () => artwork('product-capsules', 'product', 1000, 1000, 'bottle')],
  ['product-value', () => artwork('product-value', 'product', 1000, 1000, 'jar')],
  ['product-blend', () => artwork('product-blend', 'product', 1000, 1000, 'jar')],
  ['og-default', () => artwork('og-default', 'nutrition', 1200, 630)],
  ['avatar-elena', () => avatar('avatar-elena', 'EM', 'nutrition')],
  ['avatar-james', () => avatar('avatar-james', 'JO', 'fitness')],
  ['avatar-priya', () => avatar('avatar-priya', 'PR', 'mental')],
  ['avatar-sofia', () => avatar('avatar-sofia', 'SL', 'research')],
  ['avatar-daniel', () => avatar('avatar-daniel', 'DO', 'longevity')],
  ['avatar-maya', () => avatar('avatar-maya', 'MC', 'gut')],
];

const FAVICON = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40" height="40">
  <defs><linearGradient id="f" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#33a17f"/><stop offset="1" stop-color="#0b6650"/></linearGradient></defs>
  <rect width="40" height="40" rx="11" fill="url(#f)"/>
  <path d="M9 22.5h5.2l2.6-6.4 3.6 12 3-8.2 1.8 2.6H31" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
`;

function build() {
  fs.mkdirSync(OUT, { recursive: true });

  FILES.forEach(([name, fn]) => {
    fs.writeFileSync(path.join(OUT, `${name}.svg`), fn());
  });

  fs.writeFileSync(path.join(OUT, 'favicon.svg'), FAVICON);

  console.log(`  images  ${FILES.length + 1} SVG files → static/assets/img/`);
}

if (require.main === module) build();

module.exports = { build };
