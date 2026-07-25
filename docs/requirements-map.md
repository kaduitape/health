# Requirements → implementation map

Where each item from the brief lives in the codebase. Paths are relative to the repository
root; theme paths are shortened from `wordpress/wp-content/themes/vitalis/`.

## Home page structure

| Requirement | Implementation |
| --- | --- |
| Sticky header | `template-parts/header/site-header.php`, `scss/components/_header.scss` |
| Mega menu | `inc/navigation.php` (topic-driven) + `.v-mega` |
| Search | `template-parts/header/search-overlay.php`, `/` keyboard shortcut |
| Latest news | `template-parts/home/latest.php` (lead + stacked secondaries) |
| Trending topics | `template-parts/home/latest.php` trending rail, `inc/related.php` view counter |
| Featured articles | `template-parts/home/latest.php`, `card` variants `lead`/`horizontal` |
| Editor's picks | `template-parts/home/editors-picks.php` (`editors-pick` tag) |
| Nutrition / Supplements / Weight loss / Recipes / Healthy living | `template-parts/home/categories.php` from the `topic` taxonomy |
| Research · latest studies | `template-parts/home/research.php`, `study` post type |
| Best supplements / products / expert reviews / comparisons / buying guides | `template-parts/home/rankings.php`, `review` post type, `template-parts/review/comparison.php` |
| Newsletter | `template-parts/global/newsletter.php` |
| Footer | `footer.php` |

## Required pages

`about`, `editorial-policy`, `medical-review-process`, `scientific-sources`, `experts`,
`author`, `contact`, `privacy-policy`, `cookie-policy`, `affiliate-disclosure`, `terms`,
`corrections-policy`, `advertising-policy`, `fact-checking-policy` — all rendered in
`static/`, sourced from `tools/policies.js`; in WordPress they are pages using
`page.php`, `page-templates/template-experts.php` and `page-templates/template-contact.php`.

## Blog post template

| Block | Implementation |
| --- | --- |
| Large hero image | `single.php` (`vitalis-hero`, preloaded, `fetchpriority=high`) |
| Category · reading time · dates | `template-parts/content/authorship.php`, `vitalis_reading_time()` |
| Medical reviewer · author | `template-parts/content/authorship.php`, `evidence-bar.php` |
| Table of contents | `inc/toc.php` + `content/toc.php` (sticky) and `toc-inline.php` (mobile) |
| Summary box · key takeaways | `single.php` from `_vitalis_summary` / `_vitalis_takeaways` |
| Main content | `entry-content` styles in `scss/base/_typography.scss` |
| Scientific citations | `content/references.php`, `vitalis_get_citations()` |
| Medical disclaimer | `content/disclaimer.php` (+ conflict-of-interest statement) |
| FAQs | `content/faq.php`, emitted as `FAQPage` |
| Related articles | `content/related.php`, `inc/related.php` term-overlap ranking |
| Recommended products | `content/recommended.php` (after the evidence, never before) |
| Newsletter · comments | `template-parts/global/newsletter.php`, `comments.php` |

## Product review template

`single-review.php` renders, in order: overall score dial + criterion breakdown → testing
methodology → pros/cons → ingredients, evidence, safety, dosage (`entry-content`) →
who should buy / avoid → price and alternatives comparison (`template-parts/review/comparison.php`)
→ verdict + CTA → FAQ → sources → disclaimer → author bio. Affiliate disclosure appears in
the CTA card, the verdict block and the footer.

## SEO requirements

| Requirement | Implementation |
| --- | --- |
| Semantic HTML5, single H1, heading order | All templates; `inc/toc.php` enforces anchored H2/H3 |
| Breadcrumbs | `inc/breadcrumbs.php` (HTML + `BreadcrumbList` from one source) |
| Internal linking · topic clusters | `topic` taxonomy, `inc/related.php`, archive sibling rail |
| FAQ / Article / Review / Product / Organization / Person / Author / MedicalWebPage / MedicalEntity / Speakable / Image / Video / WebSite / SearchAction schema | `inc/schema.php` |
| Canonical URL · pagination SEO | `inc/seo.php` (`vitalis_canonical_url()`, `rel=prev/next`) |
| Author · tag · category pages | `author.php`, `archive.php` |
| Optimised URL structure | `inc/post-types.php` rewrite rules |
| Auto TOC · related articles · progress bar · reading time | `inc/toc.php`, `inc/related.php`, `assets/js/main.js`, `vitalis_reading_time()` |
| Image optimisation · automatic alt text | `inc/media.php` |

## UX

Premium animations and micro-interactions (`scss` transitions with `prefers-reduced-motion`
guards), smooth scrolling, sticky TOC with scroll-spy, hover states, loading skeletons
(`.v-skeleton`), animated counters, reading progress, dark mode, and WCAG AA behaviour —
all in `assets/js/main.js` and the component stylesheets.

## Performance

See the performance table in `README.md`. The measurable claims in this repository:
site CSS ≈ 20 KB gzipped, critical CSS 13.7 KB, JS ~7 KB minified, zero third-party requests
on first paint (webfonts are non-blocking and degrade to system faces).
