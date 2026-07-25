# Vitalis Health

An enterprise WordPress theme and a set of static HTML prototypes for an international
health, nutrition and supplements publication — built to read as a premium medical
publication (Healthline, Verywell Health, Medical News Today) rather than an affiliate blog.

Two deliverables live in this repository:

| Path | What it is |
| --- | --- |
| `wordpress/wp-content/themes/vitalis/` | Production WordPress theme (PHP, SCSS, vanilla JS) |
| `static/` | 19 rendered HTML pages for reviewing the design in a browser, no PHP needed |

---

## Quick start

### View the prototypes

```bash
npm install
npm run build          # compiles SCSS, generates artwork, renders static/*.html
npm run serve          # http://localhost:4321
```

Or simply open `static/index.html` in a browser — every page works from `file://`.

Pages: `index`, `article`, `review`, `category`, `author`, `experts`, `about`, `contact`,
`404`, plus nine policy pages (`editorial-policy`, `medical-review-process`,
`fact-checking-policy`, `corrections-policy`, `affiliate-disclosure`, `advertising-policy`,
`scientific-sources`, `privacy-policy`, `cookie-policy`, `terms`).

### Install the theme

```bash
cp -r wordpress/wp-content/themes/vitalis /path/to/wordpress/wp-content/themes/
wp theme activate vitalis
```

Requires WordPress 6.4+ and PHP 8.0+. No plugins are required — the theme ships its own
SEO meta, schema, breadcrumbs, table of contents and related-content engine, and stands
down automatically if Yoast, Rank Math or AIOSEO is active.

### Build commands

| Command | Effect |
| --- | --- |
| `npm run build:css` | Compiles `main.css`, `main.min.css`, `critical.css`, `editor.css` |
| `npm run build:static` | Regenerates the SVG artwork and every page in `static/` |
| `npm run watch:css` | Watches SCSS during development |
| `npm run lint:php` | `php -l` across every theme file |

---

## Architecture

### Theme layout

```
wordpress/wp-content/themes/vitalis/
├── functions.php              Boot: loads inc/ modules in dependency order
├── inc/
│   ├── setup.php              Theme supports, menus, image sizes, widget areas
│   ├── enqueue.php            Critical CSS inline, async stylesheet, deferred JS, preloads
│   ├── post-types.php         review + study CPTs, topic/product_type/evidence_level taxonomies
│   ├── navigation.php         Mega-menu structure derived from the topic taxonomy
│   ├── template-tags.php      Reading time, dates, icons, card renderer, pagination
│   ├── breadcrumbs.php        One trail, rendered as HTML and as BreadcrumbList
│   ├── toc.php                Heading anchors + automatic table of contents
│   ├── media.php              Lazy loading, WebP, automatic alt text, accurate sizes
│   ├── eeat.php               Author credentials, medical reviewer, citations, review data
│   ├── related.php            Topic-cluster related posts, trending, recommended products
│   ├── seo.php                Titles, meta, canonical, robots, OG, Twitter, hreflang, affiliate rel
│   ├── schema.php             One connected JSON-LD @graph per page
│   ├── customizer.php         Brand, company, social and disclosure settings
│   └── performance.php        Core Web Vitals housekeeping + security headers
├── template-parts/
│   ├── header/                topbar · site-header (mega menu) · search overlay · drawer
│   ├── home/                  hero · ticker · categories · latest · editors-picks ·
│   │                          rankings · research · expert-opinion · video · testimonials
│   ├── content/               card · authorship · evidence-bar · toc · toc-inline ·
│   │                          references · faq · disclaimer · recommended · related ·
│   │                          author-bio · share
│   ├── review/                comparison
│   └── global/                logo · newsletter
├── page-templates/            Meet our experts · Contact
├── assets/scss/               Design tokens → base → layout → components → pages
├── assets/js/main.js          13 optional modules, no dependencies
└── *.php                      front-page, single, single-review, archive, author, page,
                               search, 404, comments, index, searchform
```

### Design system

`assets/scss/abstracts/_tokens.scss` is the single source of truth: colour, type scale,
spacing, radii, elevation, motion, layout — all exposed as CSS custom properties, with a
full dark-mode remap keyed to both `prefers-color-scheme` and an explicit `data-theme`
override so the user's choice always wins.

Bootstrap 5 supplies the grid, containers and a **curated subset** of the utility API
(31 groups instead of 97). Reboot and the Bootstrap component library are deliberately not
imported — this theme has its own. Result: the entire site stylesheet is **≈20 KB gzipped**.

### JavaScript

One deferred file, no dependencies, ~7 KB minified. Every module exits immediately if its
markup is absent: theme toggle, sticky header, mega menu (hover + keyboard), mobile drawer
with focus trap, search overlay (`/` shortcut), reading progress, TOC scroll-spy, ARIA
accordions, scroll reveal, animated counters, review score dials, back-to-top, Web Share,
transparency notice, and a click-to-load video facade.

The site is fully readable and navigable with JavaScript disabled — scroll-reveal only
hides content once `.js` is on `<html>`.

---

## E-E-A-T implementation

The credibility layer is structured data, not decoration. Everything below is a real field
that renders on the page *and* feeds the JSON-LD graph.

### Experience
- Product testing block: days tested, number of testers, third-party lab, purchase method
- Testing methodology written per review (`_vitalis_methodology`)
- Pros and cons drawn from hands-on use, not spec sheets
- "Buy it if / Skip it if" suitability panels
- Every review states that products are bought at retail, not accepted as PR samples

### Expertise
- Per-contributor profile fields: post-nominals, job title, degrees, certifications, licence
  number, specialties, years of practice, LinkedIn, ORCID/PubMed
- Author archive rendered as a full professional profile (`author.php`)
- Editorial masthead page listing the medical review board separately from writers
- Bylines always carry credentials and link to the verifiable profile

### Authoritativeness
- Structured citation model: `Source | Title | URL | Year`, rendered as a labelled source
  list and emitted as `ScholarlyArticle` citations
- Source hierarchy documented publicly (`scientific-sources`), preferring NIH, PubMed,
  Cochrane, WHO, FDA, Harvard and Mayo Clinic
- Evidence-level taxonomy (strong / moderate / limited / preliminary) shown on the article
- Medical reviewer name, credentials and review date on the page and in `reviewedBy`
- `publishingPrinciples`, `ethicsPolicy`, `correctionsPolicy`, `ownershipFundingInfo` and
  `masthead` all declared on the Organization node

### Trustworthiness
- Nine policy pages: editorial, medical review, fact-checking, corrections, affiliate
  disclosure, advertising, scientific sources, privacy, cookies, terms
- Medical disclaimer and conflict-of-interest statement on every article
- Published date, updated date and last-medically-reviewed date, all machine-readable
- Affiliate links automatically get `rel="sponsored nofollow noopener"` and a disclosure
  block on the same screen — never buried in the footer alone
- Admin column flags any article without a medical reviewer in red
- Real company details, contact routes and response times in the footer and on `contact`

---

## SEO coverage

**Schema.org** — one connected `@graph` per page with stable `@id`s so relationships
resolve: `Organization` + `NewsMediaOrganization`, `WebSite` + `SearchAction`, `WebPage`,
`MedicalWebPage` (with `lastReviewed`, `reviewedBy`, `MedicalAudience`, `MedicalEntity`),
`Article` / `ScholarlyArticle`, `Review`, `Product` + `DietarySupplement`, `Person` with
`hasCredential`, `FAQPage`, `BreadcrumbList`, `ImageObject`, `CollectionPage`, `ProfilePage`
and `SpeakableSpecification`.

**Technical** — semantic HTML5 with exactly one `H1` per page, ordered heading structure,
canonical URLs including paged archives, `rel="prev"/"next"`, robots directives that keep
thin archives out of the index, hreflang for the English-language markets, OpenGraph and
Twitter Cards with reading-time and reviewer labels, and an XML-sitemap-friendly permalink
structure (`/topics/…`, `/reviews/…`, `/research/…`).

**Content architecture** — hierarchical `topic` taxonomy drives topic clusters: pillar
archives, cluster siblings surfaced as a filter rail, related articles ranked by shared term
overlap rather than recency, automatic TOC with anchored headings, and reading-time
estimates that account for images.

---

## Performance

| Technique | Where |
| --- | --- |
| Critical CSS inlined (13.7 KB, under the 14 KB congestion window) | `inc/enqueue.php` |
| Full stylesheet loaded non-blocking with `<noscript>` fallback | `inc/enqueue.php` |
| LCP image preloaded with `fetchpriority="high"`, never lazy-loaded | `inc/enqueue.php`, `inc/media.php` |
| Fixed aspect ratios on every media box (CLS ≈ 0) | `_mixins.scss` |
| Accurate `sizes` per registered image size | `inc/media.php` |
| WebP/AVIF upload + transcode | `inc/media.php` |
| Emoji script, generator tags and core block CSS removed | `inc/performance.php` |
| `speculationrules` prerendering, excluding affiliate links | `inc/performance.php` |
| Video facade — third-party player only loads on click | `assets/js/main.js` |
| rAF-throttled, passive scroll listeners | `assets/js/main.js` |

Security headers (`X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS on
HTTPS) ship from `inc/performance.php`.

## Accessibility

Targets WCAG 2.1 AA: skip link, visible focus rings everywhere, focus trap in the drawer,
`aria-expanded` / `aria-controls` on every disclosure, `aria-current` on the active
breadcrumb and nav item, screen-reader text for icon-only controls, `prefers-reduced-motion`
honoured by every animation, semantic landmarks and heading order, and colour pairings that
hold contrast in both themes.

---

## Editorial workflow in WordPress

1. **Contributors** complete their profile (Users → Profile → *Vitalis editorial profile*).
   Tick *Available as medical reviewer* for clinical staff.
2. **Writing** a post or review: fill the *Evidence & citations* box — summary, key
   takeaways, citations (`Source | Title | URL | Year`), FAQ pairs.
3. **Reviews** additionally use the *Product assessment* box: brand, price, score, criteria
   (`Criterion | Score`), pros, cons, suitability and testing methodology.
4. **Accountability** sidebar: assign the medical reviewer, the fact-checker and the review
   date. The Posts list shows "Not reviewed" in red until this is done.
5. Everything above renders on the front end *and* is emitted as structured data — there is
   no second place to keep it in sync.

---

## Notes and assumptions

- **Imagery.** The prototypes ship generated SVG artwork rather than stock photography, so
  nothing in the demo misrepresents a real person, product or clinical result. Replace
  `static/assets/img/*` (and supply a real 1200×630 JPG for `og-default`) with commissioned
  photography before launch; social platforms do not accept SVG for `og:image`.
- **Demo content.** Contributors, products, scores, lab results and reader quotes in
  `tools/data.js` are illustrative. The article copy demonstrates the evidence-grading voice
  and must not be published as health guidance without a real editorial and medical review
  pass.
- **Legal pages.** `tools/policies.js` is a working template written to reflect FTC, UK CMA,
  ACCC and GDPR expectations. Have counsel review the privacy, cookie and terms pages against
  your jurisdictions and actual data processors before publishing.
- **Lighthouse.** The architecture targets 100/100/100/100 with LCP < 2 s and CLS < 0.05.
  Actual scores depend on hosting, image weight and any plugins added on top — measure on
  your own infrastructure with real content.
