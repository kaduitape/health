/**
 * Shared markup components for the static preview build.
 *
 * Each function mirrors a PHP template part in the WordPress theme one-to-one,
 * so the prototypes and the production theme cannot drift apart visually.
 *   components.header()  ↔ template-parts/header/site-header.php
 *   components.card()    ↔ template-parts/content/card.php
 *   components.footer()  ↔ footer.php
 */

const { site, topics, people } = require('./data');

/* ---------------------------------------------------------------- helpers */

const esc = (s = '') =>
  String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

/** Path prefix — every page lives at the root of /static, so this is flat. */
const url = (path) => path;

const formatDate = (iso) =>
  new Date(iso + 'T12:00:00Z').toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    timeZone: 'UTC',
  });

const formatShort = (iso) =>
  new Date(iso + 'T12:00:00Z').toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    timeZone: 'UTC',
  });

/* ------------------------------------------------------------------ icons */
/** Mirrors vitalis_icon() in inc/template-tags.php. */
const ICONS = {
  clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  calendar: '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
  refresh: '<path d="M21 12a9 9 0 1 1-2.6-6.4"/><path d="M21 4v5h-5"/>',
  shield: '<path d="M12 3l7 3v6c0 4.4-2.9 7.9-7 9-4.1-1.1-7-4.6-7-9V6z"/><path d="M9.5 12.5l2 2 3.5-4"/>',
  check: '<path d="M20 6L9 17l-5-5"/>',
  search: '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
  menu: '<path d="M3 6h18M3 12h18M3 18h18"/>',
  close: '<path d="M18 6L6 18M6 6l12 12"/>',
  chevron: '<path d="M6 9l6 6 6-6"/>',
  'arrow-right': '<path d="M5 12h14M13 6l6 6-6 6"/>',
  'arrow-up': '<path d="M12 19V5M6 11l6-6 6 6"/>',
  sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
  moon: '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
  star: '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.6l6.2-.9z"/>',
  flask: '<path d="M9 3h6M10 3v6L4.5 18a2 2 0 0 0 1.7 3h11.6a2 2 0 0 0 1.7-3L14 9V3"/><path d="M7.5 14h9"/>',
  book: '<path d="M4 5a2 2 0 0 1 2-2h13v18H6a2 2 0 0 1-2-2z"/><path d="M8 3v18"/>',
  users: '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M17 5.5a3.5 3.5 0 0 1 0 7M18 20a6.5 6.5 0 0 0-2-4.7"/>',
  heart: '<path d="M12 20s-7-4.5-9-9a4.8 4.8 0 0 1 9-3 4.8 4.8 0 0 1 9 3c-2 4.5-9 9-9 9z"/>',
  leaf: '<path d="M20 4S9 3 6 8s2 12 2 12"/><path d="M20 4c0 9-6 12-12 16"/>',
  brain: '<path d="M9 4a3 3 0 0 0-3 3 3 3 0 0 0-1 5.8V16a3 3 0 0 0 4 2.8V4z"/><path d="M15 4a3 3 0 0 1 3 3 3 3 0 0 1 1 5.8V16a3 3 0 0 1-4 2.8V4z"/>',
  'moon-sleep': '<path d="M20 13a8 8 0 1 1-9-9 6 6 0 0 0 9 9z"/><path d="M15 3h4l-4 4h4"/>',
  scale: '<path d="M12 3v18M5 7h14"/><path d="M5 7l-3 7h6zM19 7l-3 7h6z"/>',
  play: '<path d="M8 5l12 7-12 7z" fill="currentColor" stroke="none"/>',
  mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
  link: '<path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/>',
  quote: '<path d="M9 7H5v6h4l-2 4h3l2-4V7zM19 7h-4v6h4l-2 4h3l2-4V7z" fill="currentColor" stroke="none"/>',
  award: '<circle cx="12" cy="9" r="5"/><path d="M8.5 13.5L7 21l5-2.5L17 21l-1.5-7.5"/>',
  target: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/>',
  alert: '<path d="M12 3l9.5 17H2.5z"/><path d="M12 9v5M12 17.5v.5"/>',
  info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
  lock: '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
  twitter:
    '<path d="M22 5.9a8 8 0 0 1-2.4.7 4 4 0 0 0 1.8-2.2 8 8 0 0 1-2.6 1A4.1 4.1 0 0 0 11.7 9 11.6 11.6 0 0 1 3.3 4.7a4.1 4.1 0 0 0 1.3 5.5A4 4 0 0 1 2.8 9.7a4.1 4.1 0 0 0 3.3 4 4.1 4.1 0 0 1-1.9.1 4.1 4.1 0 0 0 3.8 2.9A8.3 8.3 0 0 1 2 18.4a11.6 11.6 0 0 0 6.3 1.8c7.5 0 11.7-6.3 11.7-11.8v-.5A8.3 8.3 0 0 0 22 5.9z"/>',
  facebook: '<path d="M14 8.5V7c0-.8.2-1.2 1.4-1.2H17V3h-2.5C11.7 3 11 4.4 11 6.6v1.9H9V11h2v10h3V11h2.2l.3-2.5z"/>',
  linkedin: '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 10v7M8 7v.5M12 17v-4a2 2 0 0 1 4 0v4"/>',
  instagram: '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
  youtube: '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9.5l5 2.5-5 2.5z" fill="currentColor" stroke="none"/>',
  share: '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 10.6l6.8-4M8.6 13.4l6.8 4"/>',
  globe: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18z"/>',
  sparkle:
    '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M18 15l.8 2.2L21 18l-2.2.8L18 21l-.8-2.2L15 18l2.2-.8z"/>',
};

const icon = (name, cls = '') =>
  ICONS[name]
    ? `<svg class="v-icon ${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">${ICONS[name]}</svg>`
    : '';

/* ------------------------------------------------------------------ shell */

/**
 * Full document wrapper.
 *
 * @param {object} o Page options.
 * @param {string} o.title    <title> content.
 * @param {string} o.desc     Meta description.
 * @param {string} o.slug     File name, used for canonical + og:url.
 * @param {string} o.body     Page markup.
 * @param {string} [o.schema] JSON-LD graph (already stringified).
 * @param {boolean}[o.progress] Render the reading-progress bar.
 * @param {string} [o.image]  Social sharing image.
 */
function page(o) {
  const canonical = `${site.url}/${o.slug === 'index' ? '' : o.slug + '/'}`;

  return `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>${esc(o.title)}</title>
<meta name="description" content="${esc(o.desc)}">
<link rel="canonical" href="${canonical}">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="theme-color" content="#0e7a5f" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0a100e" media="(prefers-color-scheme: dark)">

<!-- Open Graph -->
<meta property="og:type" content="${o.ogType || 'website'}">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="${esc(site.name)}">
<meta property="og:title" content="${esc(o.title)}">
<meta property="og:description" content="${esc(o.desc)}">
<meta property="og:url" content="${canonical}">
<meta property="og:image" content="${site.url}/${o.image || 'assets/img/og-default.svg'}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="${esc(o.title)}">
${o.published ? `<meta property="article:published_time" content="${o.published}">` : ''}
${o.updated ? `<meta property="article:modified_time" content="${o.updated}">` : ''}

<!-- Twitter / X -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="${site.twitter}">
<meta name="twitter:title" content="${esc(o.title)}">
<meta name="twitter:description" content="${esc(o.desc)}">
<meta name="twitter:image" content="${site.url}/${o.image || 'assets/img/og-default.svg'}">
${o.twitterLabels || ''}

<link rel="alternate" hreflang="en" href="${canonical}">
<link rel="alternate" hreflang="x-default" href="${canonical}">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400&display=swap" media="print" onload="this.media='all'">

<!-- Critical CSS is inlined; the full sheet loads without blocking render. -->
<link rel="stylesheet" href="assets/css/critical.css">
<link rel="stylesheet" href="assets/css/main.css" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="assets/css/main.css"></noscript>

<script>(function(){var d=document.documentElement;d.classList.add('js');try{var t=localStorage.getItem('vitalis-theme');if(t){d.setAttribute('data-theme',t);}}catch(e){}})();</script>

<script type="application/ld+json">${o.schema || '{}'}</script>
</head>
<body class="v-site${o.bodyClass ? ' ' + o.bodyClass : ''}">

<a class="skip-link" href="#main">Skip to main content</a>
${o.progress ? `<div class="v-progress" role="progressbar" aria-label="Reading progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="v-progress__bar" data-progress></div></div>` : ''}
${topbar()}
${header(o.nav)}
${searchOverlay()}
${drawer()}

<main id="main" class="v-main">
${o.body}
</main>

${footer()}
${toTop()}
${noticeBar()}

<script src="assets/js/main.js" defer></script>
</body>
</html>
`;
}

/* ----------------------------------------------------------------- chrome */

let logoSeq = 0;

function logo() {
  // A gradient id must be unique per document — the mark renders in the header,
  // the drawer and the footer on the same page.
  const id = `vmark-${++logoSeq}`;

  return `<svg viewBox="0 0 40 40" role="img" aria-label="${esc(site.name)}" focusable="false">
  <defs><linearGradient id="${id}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#33a17f"/><stop offset="1" stop-color="#0b6650"/></linearGradient></defs>
  <rect width="40" height="40" rx="11" fill="url(#${id})"/>
  <path d="M9 22.5h5.2l2.6-6.4 3.6 12 3-8.2 1.8 2.6H31" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>`;
}

function topbar() {
  return `<div class="v-topbar">
  <div class="v-topbar__inner">
    <div class="v-topbar__trust">
      <span class="v-topbar__badge">${icon('shield')} Every article medically reviewed</span>
      <span class="v-topbar__badge">${icon('flask')} Sourced from peer-reviewed research</span>
      <span class="v-topbar__badge">${icon('lock')} No sponsored rankings</span>
    </div>
    <nav class="v-topbar__nav v-row" aria-label="Utility">
      <a href="${url('editorial-policy.html')}">Editorial policy</a>
      <span aria-hidden="true">·</span>
      <a href="${url('experts.html')}">Our experts</a>
      <span aria-hidden="true">·</span>
      <a href="${url('contact.html')}">Contact</a>
    </nav>
  </div>
</div>`;
}

/** Four mega-menu groups built from the topic taxonomy. */
const MEGA = [
  {
    label: 'Nutrition',
    href: 'category.html',
    columns: [
      { title: 'Foundations', links: ['Macronutrients', 'Micronutrients', 'Protein & amino acids', 'Fibre', 'Hydration'] },
      { title: 'Eating patterns', links: ['Mediterranean diet', 'Plant-based', 'Low-carb & keto', 'Intermittent fasting', 'DASH'] },
      { title: 'Life stages', links: ['Nutrition after 50', 'Pregnancy', 'Youth athletes', 'Menopause'] },
    ],
    feature: { title: 'Who actually needs a vitamin D supplement in winter?', href: 'article.html', img: 'assets/img/photo-nutrition.svg', meta: '10 min read' },
  },
  {
    label: 'Supplements',
    href: 'category.html',
    columns: [
      { title: 'By goal', links: ['Sleep', 'Energy & focus', 'Joint health', 'Immunity', 'Muscle & recovery'] },
      { title: 'By compound', links: ['Magnesium', 'Creatine', 'Omega-3', 'Vitamin D', 'Probiotics'] },
      { title: 'Buying guides', links: ['How we test', 'Reading a label', 'Third-party seals', 'Interaction checker'] },
    ],
    feature: { title: 'Thorne Magnesium Bisglycinate — tested over 8 weeks', href: 'review.html', img: 'assets/img/product-magnesium.svg', meta: 'Score 9.1/10' },
  },
  {
    label: 'Healthy living',
    href: 'category.html',
    columns: [
      { title: 'Body', links: ['Weight management', 'Fitness', 'Gut health', 'Heart health'] },
      { title: 'Mind', links: ['Sleep', 'Stress & cortisol', 'Mental health', 'Cognition'] },
      { title: 'Longevity', links: ['Healthy ageing', 'Metabolic health', 'Bone density', 'Preventive screening'] },
    ],
    feature: { title: 'Fibre diversity beats fibre quantity for microbiome health', href: 'article.html', img: 'assets/img/photo-gut.svg', meta: '8 min read' },
  },
  {
    label: 'Research',
    href: 'category.html',
    columns: [
      { title: 'The desk', links: ['Latest studies', 'Evidence grading', 'Study design explained', 'Retractions we track'] },
      { title: 'Sources we use', links: ['PubMed', 'Cochrane Library', 'NIH ODS', 'WHO', 'FDA'] },
      { title: 'Our process', links: ['Medical review process', 'Fact-checking policy', 'Corrections policy'] },
    ],
    feature: { title: 'Time-restricted eating: no weight advantage in a 12-month RCT', href: 'article.html', img: 'assets/img/photo-research.svg', meta: 'Research digest' },
  },
];

function header(activeNav = '') {
  const items = MEGA.map(
    (item, i) => `
      <div class="v-nav__item" data-mega-parent>
        <a class="v-nav__link" href="${url(item.href)}" aria-expanded="false" aria-controls="mega-${i}"${
      activeNav === item.label ? ' aria-current="page"' : ''
    }>${esc(item.label)} ${icon('chevron')}</a>
        <div class="v-mega" id="mega-${i}">
          <div class="v-mega__grid">
            ${item.columns
              .map(
                (col) => `<div>
              <span class="v-mega__col-title">${esc(col.title)}</span>
              <ul class="v-mega__list">${col.links.map((l) => `<li><a href="${url('category.html')}">${esc(l)}</a></li>`).join('')}</ul>
            </div>`
              )
              .join('')}
            <div class="v-mega__feature">
              <span class="v-mega__col-title">Featured</span>
              <div class="v-mega__feature-media"><img src="${item.feature.img}" alt="" width="640" height="400" loading="lazy" decoding="async"></div>
              <h4><a href="${url(item.feature.href)}">${esc(item.feature.title)}</a></h4>
              <span class="v-meta">${esc(item.feature.meta)}</span>
            </div>
          </div>
          <div class="v-mega__footer">
            <span>All articles in this section are reviewed by our medical team.</span>
            <a class="v-section-head__link" href="${url(item.href)}">Browse ${esc(item.label)} ${icon('arrow-right')}</a>
          </div>
        </div>
      </div>`
  ).join('');

  return `<header class="v-header" data-header>
  <div class="v-header__inner">
    <a class="v-header__brand" href="${url('index.html')}" rel="home">
      ${logo()}
      <span>${esc(site.name)}<small>${esc(site.tagline)}</small></span>
    </a>

    <nav class="v-nav" aria-label="Primary">
      ${items}
      <div class="v-nav__item"><a class="v-nav__link" href="${url('review.html')}">Reviews</a></div>
    </nav>

    <div class="v-header__actions">
      <button class="v-icon-btn" type="button" data-search-open aria-label="Open search">${icon('search')}</button>
      <button class="v-icon-btn v-theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="Switch to dark theme">
        ${icon('sun', 'v-theme-toggle__sun')}${icon('moon', 'v-theme-toggle__moon')}
      </button>
      <a class="v-btn v-btn--sm d-none d-lg-inline-flex" href="#newsletter">${icon('mail')} Newsletter</a>
      <button class="v-icon-btn v-icon-btn--mobile-only" type="button" data-drawer-open aria-expanded="false" aria-controls="v-drawer" aria-label="Open menu">${icon('menu')}</button>
    </div>
  </div>
</header>`;
}

function searchOverlay() {
  return `<div class="v-search" data-search aria-hidden="true" role="dialog" aria-modal="true" aria-label="Search the site">
  <div class="v-search__panel">
    <form role="search" method="get" action="#">
      <label class="screen-reader-text" for="v-search-field">Search for:</label>
      <div class="v-search__field">
        ${icon('search')}
        <input type="search" id="v-search-field" name="s" placeholder="Search nutrition, supplements, conditions…" autocomplete="off">
        <button class="v-icon-btn" type="button" data-search-close aria-label="Close search">${icon('close')}</button>
      </div>
    </form>
    <p class="v-search__hint">Popular topics</p>
    <div class="v-row">
      ${topics.slice(0, 6).map((t) => `<a class="v-chip" href="${url('category.html')}">${esc(t.name)}</a>`).join('')}
    </div>
  </div>
</div>`;
}

function drawer() {
  return `<div class="v-drawer" id="v-drawer" data-drawer aria-hidden="true">
  <div class="v-drawer__scrim" data-drawer-close></div>
  <div class="v-drawer__panel" role="dialog" aria-modal="true" aria-label="Site menu">
    <div class="v-drawer__head">
      <a class="v-header__brand" href="${url('index.html')}">${logo()}<span>${esc(site.name)}</span></a>
      <button class="v-icon-btn" type="button" data-drawer-close aria-label="Close menu">${icon('close')}</button>
    </div>
    ${MEGA.map(
      (item, i) => `<div class="v-drawer__group">
      <button class="v-drawer__toggle" type="button" data-drawer-toggle aria-expanded="false" aria-controls="drawer-sub-${i}">
        ${esc(item.label)} ${icon('chevron')}
      </button>
      <div class="v-drawer__sub" id="drawer-sub-${i}"><div><ul>
        <li><a href="${url(item.href)}"><strong>All articles</strong></a></li>
        ${item.columns.flatMap((c) => c.links).map((l) => `<li><a href="${url('category.html')}">${esc(l)}</a></li>`).join('')}
      </ul></div></div>
    </div>`
    ).join('')}
    <div class="v-drawer__group">
      <ul style="list-style:none;padding:0;margin:var(--v-space-5) 0 0">
        <li><a class="v-drawer__toggle" href="${url('review.html')}">Reviews</a></li>
        <li><a class="v-drawer__toggle" href="${url('experts.html')}">Our experts</a></li>
        <li><a class="v-drawer__toggle" href="${url('about.html')}">About us</a></li>
      </ul>
    </div>
    <a class="v-btn v-btn--block" style="margin-top:var(--v-space-5)" href="#newsletter">${icon('mail')} Join the newsletter</a>
  </div>
</div>`;
}

function footer() {
  const cols = [
    {
      title: 'Topics',
      links: [
        ['Nutrition', 'category.html'],
        ['Supplements', 'category.html'],
        ['Weight loss', 'category.html'],
        ['Gut health', 'category.html'],
        ['Sleep', 'category.html'],
        ['Longevity', 'category.html'],
      ],
    },
    {
      title: 'Editorial',
      links: [
        ['Editorial policy', 'editorial-policy.html'],
        ['Medical review process', 'medical-review-process.html'],
        ['Fact-checking policy', 'fact-checking-policy.html'],
        ['Corrections policy', 'corrections-policy.html'],
        ['Scientific sources', 'scientific-sources.html'],
      ],
    },
    {
      title: 'Company',
      links: [
        ['About us', 'about.html'],
        ['Meet our experts', 'experts.html'],
        ['Author archive', 'author.html'],
        ['Contact', 'contact.html'],
        ['Advertising policy', 'advertising-policy.html'],
      ],
    },
    {
      title: 'Legal',
      links: [
        ['Privacy policy', 'privacy-policy.html'],
        ['Cookie policy', 'cookie-policy.html'],
        ['Affiliate disclosure', 'affiliate-disclosure.html'],
        ['Terms of use', 'terms.html'],
        ['Page not found', '404.html'],
      ],
    },
  ];

  return `<footer class="v-footer">
  <div class="v-footer__top">
    <div>
      <a class="v-footer__brand" href="${url('index.html')}">${logo()}<span>${esc(site.name)}</span></a>
      <p class="v-footer__about">Independent health journalism for readers in the US, Canada, the UK and Australia. Written by qualified nutrition professionals, reviewed by licensed clinicians and sourced exclusively from peer-reviewed research.</p>
      <div class="v-footer__social">
        <a href="#" rel="noopener me" aria-label="X">${icon('twitter')}</a>
        <a href="#" rel="noopener me" aria-label="Facebook">${icon('facebook')}</a>
        <a href="#" rel="noopener me" aria-label="Instagram">${icon('instagram')}</a>
        <a href="#" rel="noopener me" aria-label="LinkedIn">${icon('linkedin')}</a>
        <a href="#" rel="noopener me" aria-label="YouTube">${icon('youtube')}</a>
      </div>
      <div class="v-footer__badges">
        <span class="v-footer__badge">${icon('lock')} HTTPS secured</span>
        <span class="v-footer__badge">${icon('shield')} Medically reviewed</span>
        <span class="v-footer__badge">${icon('flask')} Peer-reviewed sources</span>
      </div>
    </div>
    ${cols
      .map(
        (c) => `<div>
      <span class="v-footer__col-title">${esc(c.title)}</span>
      <ul>${c.links.map(([label, href]) => `<li><a href="${url(href)}">${esc(label)}</a></li>`).join('')}</ul>
    </div>`
      )
      .join('')}
  </div>

  <div class="v-footer__disclaimer">
    <p><strong>Medical disclaimer:</strong> This site is for informational purposes only and is not a substitute for professional medical advice, diagnosis or treatment. Always consult a qualified healthcare provider before changing your diet, starting a supplement or altering any treatment.</p>
    <p><strong>Affiliate disclosure:</strong> We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission. This never affects our assessment or scoring, and no brand can pay for placement.</p>
  </div>

  <div class="v-footer__legal">
    <div class="v-footer__legal-inner">
      <span>© ${new Date().getFullYear()} ${esc(site.legalName)}. All rights reserved. ${esc(site.address.street)}, ${esc(site.address.city)}, ${esc(site.address.region)} ${esc(site.address.postal)}.</span>
      <nav aria-label="Legal">
        <a href="${url('privacy-policy.html')}">Privacy</a>
        <a href="${url('terms.html')}">Terms</a>
        <a href="${url('cookie-policy.html')}">Cookies</a>
        <a href="${url('contact.html')}">Contact</a>
      </nav>
    </div>
  </div>
</footer>`;
}

const toTop = () =>
  `<button class="v-to-top" type="button" data-to-top aria-label="Back to top">${icon('arrow-up')}</button>`;

const noticeBar = () => `<aside class="v-notice-bar" data-notice hidden>
  <p>We use cookies to measure how our articles perform and to keep the site fast. Some product links earn us a commission — this never influences our scores.</p>
  <div class="v-notice-bar__actions">
    <button class="v-btn v-btn--sm" type="button" data-notice-dismiss>Got it</button>
    <a class="v-btn v-btn--sm v-btn--secondary" href="${url('cookie-policy.html')}">Cookie policy</a>
  </div>
</aside>`;

/* ------------------------------------------------------------- components */

function breadcrumbs(trail) {
  return `<nav class="v-breadcrumbs" aria-label="Breadcrumb"><ol>
    ${trail
      .map((c, i) =>
        i === trail.length - 1
          ? `<li><span aria-current="page">${esc(c[0])}</span></li>`
          : `<li><a href="${url(c[1])}">${esc(c[0])}</a></li>`
      )
      .join('')}
  </ol></nav>`;
}

/**
 * Article card.
 *
 * @param {object} post    Article or review record.
 * @param {object} [opts]  variant | rank | excerpt | href
 */
function card(post, opts = {}) {
  const variant = opts.variant ? ` v-card--${opts.variant}` : '';
  const topic = topics.find((t) => t.slug === post.topic);
  const href = opts.href || (post.score ? 'review.html' : 'article.html');
  const showExcerpt = opts.excerpt !== false;

  return `<article class="v-card${variant} v-reveal">
  ${opts.rank ? `<div class="v-card__rank" aria-hidden="true">${opts.rank}</div>` : ''}
  <div class="v-card__badges">
    ${post.score ? `<span class="v-badge v-badge--solid">${icon('award')} ${post.score}/10</span>` : ''}
    ${post.reviewer ? `<span class="v-badge v-badge--info">${icon('shield')} Reviewed</span>` : ''}
  </div>
  <div class="v-card__media">
    <img src="${post.image}" alt="${esc(post.title)}" width="640" height="400" loading="lazy" decoding="async">
  </div>
  <div class="v-card__body">
    ${topic ? `<a class="v-card__cat" href="${url('category.html')}">${esc(topic.name)}</a>` : ''}
    <h3 class="v-card__title"><a href="${url(href)}">${esc(post.title)}</a></h3>
    ${showExcerpt ? `<p class="v-card__excerpt">${esc(post.excerpt)}</p>` : ''}
    <div class="v-card__footer">
      <span>${formatShort(post.updated || post.published)}</span>
      <span aria-hidden="true">·</span>
      <span>${post.readingTime} min read</span>
    </div>
  </div>
</article>`;
}

/** Byline used in article headers and expert blocks. */
function byline(person, label) {
  return `<div class="v-byline">
    <img class="v-byline__avatar" src="${person.avatar}" alt="" width="34" height="34" loading="lazy" decoding="async">
    <span>
      ${label === 'reviewer' ? `<span class="v-verified">${icon('shield')} Medically reviewed by</span>` : 'Written by'}
      <a class="v-byline__name" href="${url('author.html')}"${label === 'author' ? ' rel="author"' : ''}>${esc(person.name)}, ${esc(person.credentials)}</a>
      <span class="v-byline__role">${esc(person.jobTitle)}</span>
    </span>
  </div>`;
}

function sectionHead({ eyebrow, title, desc, linkLabel, linkHref, id }) {
  return `<div class="v-section-head">
    <div>
      ${eyebrow ? `<span class="v-eyebrow">${esc(eyebrow)}</span>` : ''}
      <h2${id ? ` id="${id}"` : ''}>${esc(title)}</h2>
      ${desc ? `<p>${esc(desc)}</p>` : ''}
    </div>
    ${linkLabel ? `<a class="v-section-head__link" href="${url(linkHref)}">${esc(linkLabel)} ${icon('arrow-right')}</a>` : ''}
  </div>`;
}

function newsletter(compact = false) {
  return `<section class="v-newsletter${compact ? ' v-newsletter--compact' : ''} v-reveal" id="newsletter" aria-labelledby="newsletter-title">
  <div class="v-newsletter__grid">
    <div>
      <span class="v-eyebrow" style="color:var(--v-brand-300)">The Evidence Brief</span>
      <h2 id="newsletter-title">What the research actually says — every Thursday</h2>
      <p>One email. Three studies that matter, translated into plain English by our nutrition team, with the caveats the headlines leave out.</p>
      <ul class="v-newsletter__points">
        <li>${icon('check')} Written by registered dietitians, reviewed by clinicians</li>
        <li>${icon('check')} No sponsored content, ever</li>
        <li>${icon('check')} Unsubscribe in one click</li>
      </ul>
    </div>
    <div>
      <form class="v-newsletter__form" action="#" method="post">
        <label class="screen-reader-text" for="newsletter-email">Email address</label>
        <input type="email" id="newsletter-email" name="email" required autocomplete="email" placeholder="you@example.com">
        <button class="v-btn v-btn--light" type="submit">Subscribe free</button>
      </form>
      <p class="v-newsletter__legal">By subscribing you agree to our <a href="${url('privacy-policy.html')}">privacy policy</a>. Joined by <strong>184,000+</strong> readers across the US, UK, Canada and Australia.</p>
    </div>
  </div>
</section>`;
}

/** Reusable policy-page shell with a sticky mini-nav built from the sections. */
function policyPage({ title, intro, updated, sections, trail }) {
  const toc = sections
    .map((s) => `<li><a href="#${s.id}">${esc(s.h)}</a></li>`)
    .join('');

  const body = sections
    .map((s) => `<h2 id="${s.id}">${esc(s.h)}</h2>\n${s.body}`)
    .join('\n');

  return `<div class="v-page-hero">
  <div class="v-page-hero__inner">
    ${breadcrumbs(trail)}
    <h1>${esc(title)}</h1>
    <p>${esc(intro)}</p>
    <div class="v-page-hero__meta">
      <span>${icon('refresh')} Last updated ${formatDate(updated)}</span>
      <span>${icon('users')} Owned by the editorial board</span>
    </div>
  </div>
</div>

<div class="v-container">
  <div class="v-doc">
    <aside class="v-article-rail">
      <nav class="v-toc" data-toc aria-labelledby="doc-toc-title">
        <h2 class="v-toc__title" id="doc-toc-title">On this page</h2>
        <ol>${toc}</ol>
      </nav>
    </aside>
    <div class="v-doc__body" data-article-body>
      <span class="v-doc__updated">${icon('refresh')} Last updated ${formatDate(updated)}</span>
      ${body}
      <div class="v-callout" style="margin-top:var(--v-space-8)">
        <span class="v-callout__icon">${icon('mail')}</span>
        <div>
          <h3>Questions about this policy?</h3>
          <p>Write to <a href="mailto:${site.email}">${site.email}</a> and a named editor will respond within two business days.</p>
        </div>
      </div>
    </div>
  </div>
</div>`;
}

module.exports = {
  esc,
  url,
  icon,
  page,
  logo,
  breadcrumbs,
  card,
  byline,
  sectionHead,
  newsletter,
  policyPage,
  formatDate,
  formatShort,
  MEGA,
};
