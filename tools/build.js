/**
 * Static prototype builder.
 *
 * Renders the HTML previews in /static from the same component set the
 * WordPress theme uses, so the design can be reviewed in a browser without a
 * PHP environment.
 *
 *   node tools/build.js
 *
 * Output: /static/*.html plus copies of the compiled CSS and JS.
 */

const fs = require('fs');
const path = require('path');

const C = require('./components');
const D = require('./data');
const images = require('./gen-images');

const { esc, icon, page, card, byline, sectionHead, newsletter, breadcrumbs, policyPage, formatDate, formatShort } = C;
const { site, people, topics, articles, studies, reviews, testimonials } = D;

const ROOT = path.join(__dirname, '..');
const OUT = path.join(ROOT, 'static');
const THEME = path.join(ROOT, 'wordpress', 'wp-content', 'themes', 'vitalis');

const pages = [];
const addPage = (slug, html) => pages.push([slug, html]);

/* =============================================================== schema ==
 * The prototypes emit the same JSON-LD graph the theme generates, so the
 * markup can be pasted straight into Google's Rich Results Test.
 * ======================================================================= */

const orgNode = {
  '@type': ['Organization', 'NewsMediaOrganization'],
  '@id': `${site.url}/#organization`,
  name: site.name,
  url: `${site.url}/`,
  description: site.description,
  logo: { '@type': 'ImageObject', '@id': `${site.url}/#logo`, url: `${site.url}/assets/img/favicon.svg`, width: 512, height: 512 },
  foundingDate: site.founded,
  publishingPrinciples: `${site.url}/editorial-policy/`,
  ethicsPolicy: `${site.url}/editorial-policy/`,
  correctionsPolicy: `${site.url}/corrections-policy/`,
  ownershipFundingInfo: `${site.url}/advertising-policy/`,
  masthead: `${site.url}/experts/`,
  address: {
    '@type': 'PostalAddress',
    streetAddress: site.address.street,
    addressLocality: site.address.city,
    addressRegion: site.address.region,
    postalCode: site.address.postal,
    addressCountry: site.address.country,
  },
  contactPoint: [
    { '@type': 'ContactPoint', contactType: 'editorial', email: site.email, availableLanguage: ['English'], areaServed: ['US', 'CA', 'GB', 'AU'] },
  ],
  knowsAbout: ['Nutrition science', 'Dietary supplements', 'Weight management', 'Gut health', 'Sleep health', 'Longevity'],
};

const siteNode = {
  '@type': 'WebSite',
  '@id': `${site.url}/#website`,
  url: `${site.url}/`,
  name: site.name,
  description: site.description,
  publisher: { '@id': `${site.url}/#organization` },
  inLanguage: 'en-US',
  potentialAction: [
    {
      '@type': 'SearchAction',
      target: { '@type': 'EntryPoint', urlTemplate: `${site.url}/?s={search_term_string}` },
      'query-input': 'required name=search_term_string',
    },
  ],
};

const personNode = (p, role = 'author') => ({
  '@type': 'Person',
  '@id': `${site.url}/#${role}-${p.slug}`,
  name: p.name,
  honorificSuffix: p.credentials,
  jobTitle: p.jobTitle,
  description: p.bio,
  url: `${site.url}/authors/${p.slug}/`,
  image: { '@type': 'ImageObject', url: `${site.url}/${p.avatar}` },
  worksFor: { '@id': `${site.url}/#organization` },
  knowsAbout: p.specialties,
  hasCredential: [
    ...(p.degrees || []).map((d) => ({ '@type': 'EducationalOccupationalCredential', credentialCategory: 'degree', name: d })),
    ...(p.certifications || []).map((c) => ({ '@type': 'EducationalOccupationalCredential', credentialCategory: 'certification', name: c })),
  ],
  sameAs: [p.linkedin, p.orcid].filter(Boolean),
});

const breadcrumbNode = (url_, trail) => ({
  '@type': 'BreadcrumbList',
  '@id': `${url_}#breadcrumb`,
  itemListElement: trail.map((c, i) => ({
    '@type': 'ListItem',
    position: i + 1,
    name: c[0],
    ...(i < trail.length - 1 ? { item: `${site.url}/${c[1]}` } : {}),
  })),
});

const graph = (nodes) => JSON.stringify({ '@context': 'https://schema.org', '@graph': nodes }, null, 0);

/* ================================================================ home == */

function buildHome() {
  const featured = articles.filter((a) => a.featured);
  const lead = featured[0];
  const secondary = featured.slice(1, 4);
  const picks = articles.slice(4, 8);
  const trending = articles.slice(1, 6);

  const body = `
<!-- ============================== HERO ============================== -->
<section class="v-hero" aria-labelledby="hero-title">
  <div class="v-container">
    <div class="v-hero__grid">
      <div>
        <span class="v-badge v-badge--info">${icon('shield')} Reviewed by licensed clinicians</span>
        <h1 class="v-hero__title" id="hero-title">Health advice you can <em>actually verify</em></h1>
        <p class="v-hero__lede">Nutrition, supplements and healthy living, written by registered dietitians, checked line by line against peer-reviewed research, and signed off by practising clinicians. Every source is linked. Every update is dated.</p>
        <div class="v-hero__actions">
          <a class="v-btn v-btn--lg" href="category.html">Start with nutrition ${icon('arrow-right')}</a>
          <a class="v-btn v-btn--lg v-btn--secondary" href="medical-review-process.html">How we review</a>
        </div>
        <dl class="v-stats">
          <div><dd class="v-stats__value"><span data-count-to="2400" data-count-suffix="+">2,400+</span></dd><dt class="v-stats__label">Articles reviewed</dt></div>
          <div><dd class="v-stats__value"><span data-count-to="38">38</span></dd><dt class="v-stats__label">Clinical reviewers</dt></div>
          <div><dd class="v-stats__value"><span data-count-to="19400" data-count-suffix="+">19,400+</span></dd><dt class="v-stats__label">Studies cited</dt></div>
          <div><dd class="v-stats__value"><span data-count-to="4.9">4.9</span><small>/5</small></dd><dt class="v-stats__label">Reader trust score</dt></div>
        </dl>
      </div>
      <div class="v-hero__media">
        <div class="v-hero__frame">
          <img src="assets/img/hero-portrait.svg" alt="Vitalis Health editorial illustration" width="900" height="900" fetchpriority="high" decoding="async">
        </div>
        <div class="v-hero__float">
          ${icon('flask')}
          <div>
            <strong>Independently tested</strong>
            <div class="v-meta">Third-party lab results published in full</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ NEWS TICKER ========================= -->
<div class="v-ticker">
  <div class="v-ticker__inner">
    <span class="v-ticker__label"><span class="v-badge v-badge--danger v-badge--live">Latest</span></span>
    <div class="v-ticker__items">
      ${articles.slice(0, 5).map((a) => `<a href="article.html">${esc(a.title)}</a>`).join('')}
    </div>
  </div>
</div>

<!-- =========================== TOPIC TILES ========================== -->
<section class="v-section" aria-labelledby="topics-title">
  <div class="v-container">
    ${sectionHead({
      eyebrow: 'Start here',
      title: 'Explore by topic',
      desc: 'Every topic hub is maintained by a named editor and re-reviewed on a fixed schedule.',
      linkLabel: 'All topics',
      linkHref: 'category.html',
      id: 'topics-title',
    })}
    <div class="v-grid v-grid--4">
      ${topics
        .map(
          (t) => `<a class="v-cat-tile v-reveal" href="category.html" style="--tile-tint:${t.tint};--tile-icon-bg:${t.tint};--tile-icon-fg:${t.fg}">
        <span class="v-cat-tile__icon">${icon(t.icon)}</span>
        <h3 class="v-cat-tile__title">${esc(t.name)}</h3>
        <p class="v-cat-tile__desc">${esc(t.desc)}</p>
        <span class="v-cat-tile__count">${t.count} articles</span>
      </a>`
        )
        .join('')}
    </div>
  </div>
</section>

<!-- ======================== LATEST + TRENDING ======================= -->
<section class="v-section v-section--sunken" aria-labelledby="latest-title">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Newsroom', title: 'Latest health news', linkLabel: 'All news', linkHref: 'category.html', id: 'latest-title' })}
    <div class="v-split">
      <div>${card(lead, { variant: 'lead' })}</div>
      <div class="v-stack-4">
        ${secondary.map((a) => card(a, { variant: 'horizontal', excerpt: false })).join('')}
      </div>
    </div>

    <div style="margin-top:var(--v-space-8)">
      ${sectionHead({ eyebrow: 'Most read this week', title: 'Trending now' })}
      <div class="v-picks">
        ${trending
          .map(
            (a, i) => `<a class="v-picks__item v-reveal" href="article.html">
          <span class="v-picks__num">${String(i + 1).padStart(2, '0')}</span>
          <span>
            <span class="v-picks__title">${esc(a.title)}</span>
            <span class="v-meta">${esc((topics.find((t) => t.slug === a.topic) || {}).name || '')}</span>
          </span>
        </a>`
          )
          .join('')}
      </div>
    </div>
  </div>
</section>

<!-- =========================== EDITOR'S PICKS ======================= -->
<section class="v-section" aria-labelledby="picks-title">
  <div class="v-container">
    ${sectionHead({
      eyebrow: 'Curated',
      title: "Editor's picks",
      desc: 'The features our editors think are worth your time this month.',
      id: 'picks-title',
    })}
    <div class="v-grid v-grid--4">
      ${picks.map((a) => card(a, { variant: 'overlay', excerpt: false })).join('')}
    </div>
  </div>
</section>

<!-- ========================= SUPPLEMENT RANKINGS ==================== -->
<section class="v-section v-section--sunken" aria-labelledby="rankings-title">
  <div class="v-container">
    ${sectionHead({
      eyebrow: 'Tested by our team',
      title: 'Best supplements, ranked',
      desc: 'Scored on ingredient quality, third-party testing, dosing accuracy and value. We buy every product at retail price.',
      linkLabel: 'All reviews',
      linkHref: 'review.html',
      id: 'rankings-title',
    })}
    <div class="v-grid v-grid--4">
      ${[...reviews]
        .sort((a, b) => b.score - a.score)
        .map((r, i) => card(r, { variant: 'ranked', rank: i + 1, excerpt: false }))
        .join('')}
    </div>
    <p class="v-meta" style="margin-top:var(--v-space-5)">
      We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission — this never affects our scoring.
      <a href="affiliate-disclosure.html">Full disclosure</a>
    </p>
  </div>
</section>

<!-- ============================ RESEARCH LOG ======================== -->
<section class="v-section" aria-labelledby="research-title">
  <div class="v-container">
    ${sectionHead({
      eyebrow: 'Research desk',
      title: 'Latest scientific studies',
      desc: 'New papers from PubMed, Cochrane and major journals — summarised, with the limitations stated up front.',
      linkLabel: 'Research archive',
      linkHref: 'category.html',
      id: 'research-title',
    })}
    <div>
      ${studies
        .map(
          (s) => `<article class="v-study v-reveal">
        <div class="v-study__date">${formatShort(s.date)}</div>
        <div>
          <h3 class="v-study__title"><a href="article.html">${esc(s.title)}</a></h3>
          <p class="v-meta" style="margin-bottom:var(--v-space-3)">${esc(s.excerpt)}</p>
          <div class="v-study__journal">
            <span class="v-badge v-badge--neutral">${esc(s.source)}</span>
            <span class="v-badge v-badge--info">${esc(s.evidence)}</span>
            <span>${s.readingTime} min read</span>
          </div>
        </div>
      </article>`
        )
        .join('')}
    </div>
  </div>
</section>

<!-- =========================== EXPERT OPINION ======================= -->
<section class="v-section v-section--sunken" aria-labelledby="expert-title">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Expert opinion', title: 'From our medical review board', id: 'expert-title' })}
    <div class="v-quote-block v-reveal">
      <img class="v-quote-block__portrait" src="${people['james-oyelaran'].avatar}" alt="${esc(people['james-oyelaran'].name)}" width="160" height="160" loading="lazy" decoding="async">
      <div>
        <blockquote>Most supplement marketing sells certainty. The honest answer is that a handful of compounds have solid trial data behind them, a much larger group has promising but preliminary evidence, and the rest is noise. Our job is to tell you which is which — and to say so plainly when the evidence simply is not there yet.</blockquote>
        <div class="v-byline">
          <img class="v-byline__avatar" src="${people['james-oyelaran'].avatar}" alt="" width="34" height="34" loading="lazy" decoding="async">
          <span>
            <a class="v-byline__name" href="author.html">${esc(people['james-oyelaran'].name)}, ${esc(people['james-oyelaran'].credentials)}</a>
            <span class="v-byline__role">${esc(people['james-oyelaran'].jobTitle)} · 18 years in practice</span>
          </span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================== VIDEO ============================= -->
<section class="v-section" aria-labelledby="video-title">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Watch', title: 'Inside our testing lab', desc: 'How we buy, blind-code and lab-test every supplement we score.', id: 'video-title' })}
    <div class="v-video v-reveal">
      <img src="assets/img/video-poster.svg" alt="Our supplement testing laboratory" width="1600" height="900" loading="lazy" decoding="async">
      <button class="v-video__play" type="button" aria-label="Play video: inside our testing lab"><span>${icon('play')}</span></button>
      <span class="v-video__caption">6:24 · Methodology</span>
    </div>
  </div>
</section>

<!-- =========================== TESTIMONIALS ========================= -->
<section class="v-section v-section--sunken" aria-labelledby="testimonials-title">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Reader trust', title: 'What readers tell us', id: 'testimonials-title' })}
    <div class="v-grid">
      ${testimonials
        .map(
          (t) => `<figure class="v-testimonial v-reveal">
        ${icon('quote', 'v-text-accent')}
        <blockquote>${esc(t.quote)}</blockquote>
        <figcaption class="v-testimonial__person">
          <div><strong>${esc(t.name)}</strong><span>${esc(t.role)}</span></div>
        </figcaption>
      </figure>`
        )
        .join('')}
    </div>
  </div>
</section>

<!-- ============================ NEWSLETTER ========================== -->
<section class="v-section">
  <div class="v-container">${newsletter()}</div>
</section>
`;

  addPage(
    'index',
    page({
      title: `${site.name} — Evidence-Based Nutrition, Supplements & Healthy Living`,
      desc: site.description,
      slug: 'index',
      body,
      bodyClass: 'v-home',
      schema: graph([orgNode, siteNode]),
    })
  );
}

/* ============================================================= article == */

const ARTICLE_BODY = `
<p>Search “supplements for sleep” and magnesium is the first answer you will get — from wellness brands, from your pharmacist, and increasingly from your doctor. The mechanism is plausible: magnesium is a cofactor in more than 300 enzymatic reactions, it regulates NMDA receptor activity, and low magnesium status is associated with poorer sleep in population surveys.</p>

<p>Plausible is not the same as proven. We read every randomised controlled trial of magnesium supplementation with a sleep endpoint published since 2010 — 14 in total, covering 1,196 participants — and graded them with the framework described in our <a href="fact-checking-policy.html">evidence policy</a>. The result is more interesting than either the marketing or the backlash suggests.</p>

<h2>What magnesium does in the body</h2>

<p>Magnesium is the fourth most abundant mineral in the human body, and around 60% of it is stored in bone. It is required for ATP to be biologically active, which is why deficiency shows up first as fatigue and muscle cramping.<a class="v-cite" href="#references">1</a></p>

<p>For sleep specifically, three mechanisms are proposed. Magnesium binds to GABA-A receptors, the same target as benzodiazepines, but with a fraction of the affinity. It antagonises NMDA receptors, dampening excitatory signalling. And it participates in the enzymatic conversion of tryptophan to melatonin.<a class="v-cite" href="#references">2</a></p>

<div class="v-callout">
  <span class="v-callout__icon">${icon('info')}</span>
  <div>
    <h3>Mechanism is not evidence</h3>
    <p>Every one of those pathways is real. None of them tells you whether swallowing 300 mg of magnesium at 10 pm will make you fall asleep faster. That question can only be answered by trials in humans — which is what the rest of this article covers.</p>
  </div>
</div>

<h3>How much do we actually get from food?</h3>

<p>The Recommended Dietary Allowance is 400–420 mg/day for adult men and 310–320 mg/day for adult women. National survey data suggests roughly 45% of US adults consume less than the Estimated Average Requirement, with intake lowest in adults over 70 and in adolescent girls.<a class="v-cite" href="#references">1</a></p>

<p>That gap matters for interpreting the trials: a supplement can only correct a deficit that exists. In a population that is already replete, adding more magnesium has no physiological room to work.</p>

<h2>What the 14 trials found</h2>

<p>Grouping the trials by baseline status makes the picture much clearer than pooling them all together.</p>

<h3>Adults with insomnia or low magnesium status</h3>

<p>Eight trials recruited participants with diagnosed insomnia, self-reported poor sleep, or serum magnesium in the lower quartile. Seven of the eight found a statistically significant improvement in sleep-onset latency, with a pooled effect of roughly 12–17 minutes. Two also found improvements in the Insomnia Severity Index that crossed the threshold for clinical relevance.<a class="v-cite" href="#references">2</a></p>

<p>The best-conducted of these — a double-blind, placebo-controlled trial in 46 older adults — reported a 17-minute reduction in sleep latency and a modest increase in serum melatonin over eight weeks.<a class="v-cite" href="#references">2</a> It is a small trial, and the effect size should be treated as an upper bound rather than an expectation.</p>

<h3>Healthy, magnesium-replete adults</h3>

<p>Six trials recruited healthy adults without sleep complaints. None found a significant effect on sleep-onset latency, total sleep time or sleep efficiency measured by polysomnography. Two found small improvements on subjective questionnaires that did not survive adjustment for multiple comparisons.<a class="v-cite" href="#references">3</a></p>

<p>This is the finding that gets lost in supplement marketing: if you are sleeping reasonably well and eating a varied diet, the honest expectation from magnesium is no measurable change.</p>

<h2>Which form should you take?</h2>

<p>Form matters far more for magnesium than for most minerals, because absorption varies by an order of magnitude between salts.</p>

<figure>
  <img src="assets/img/product-magnesium.svg" alt="Magnesium bisglycinate powder in a plain tub" width="1000" height="1000" loading="lazy" decoding="async">
  <figcaption>Bisglycinate — magnesium bound to two glycine molecules — is the form used in most of the trials that found a sleep benefit.</figcaption>
</figure>

<ul>
  <li><strong>Bisglycinate (glycinate).</strong> Well absorbed, gentle on the gut, and the form used in most positive sleep trials. Usually the right default.</li>
  <li><strong>Citrate.</strong> Also well absorbed, with a mild laxative effect that some people want and others do not.</li>
  <li><strong>Oxide.</strong> Around 4% elemental absorption. Cheap, common in supermarket products, and effectively a laxative rather than a supplement.</li>
  <li><strong>L-threonate.</strong> Marketed for cognition on the basis of one rodent study and one small human trial. Expensive, and the sleep evidence is thin.</li>
</ul>

<h2>Dosing, timing and tolerability</h2>

<p>The trials that found an effect used 320–500 mg of elemental magnesium per day, usually taken in the evening. The NIH tolerable upper intake level for <em>supplemental</em> magnesium is 350 mg/day for adults — food sources are not included in that limit, because dietary magnesium is regulated by the gut.<a class="v-cite" href="#references">1</a></p>

<p>Above roughly 350 mg in a single dose, loose stools are common and absorption efficiency falls. Splitting the dose across the day helps both problems.</p>

<h2>Safety and interactions</h2>

<p>Magnesium is safe for most healthy adults at supplemental doses within the upper limit. Three groups need to be careful:<a class="v-cite" href="#references">5</a></p>

<ul>
  <li><strong>Reduced kidney function.</strong> The kidneys clear excess magnesium; when they cannot, it accumulates. Do not supplement without medical supervision.</li>
  <li><strong>Certain antibiotics and thyroid medication.</strong> Magnesium binds tetracyclines, quinolones and levothyroxine in the gut. Separate doses by at least four hours.</li>
  <li><strong>Bisphosphonates and some diuretics.</strong> Absorption and excretion are both affected — check with a pharmacist.</li>
</ul>

<h2>What we still do not know</h2>

<p>No trial has run longer than 12 weeks, so the durability of the effect is unknown. Almost all participants were over 50, which leaves the effect in younger adults poorly characterised. And only three trials used polysomnography rather than self-report, which is the difference between measuring sleep and measuring how people feel about their sleep.</p>

<p>If a brand tells you magnesium is clinically proven to fix your sleep, they are describing a literature that does not exist yet. What the literature supports is narrower and still useful: if your intake is low or you have insomnia, a well-absorbed form is a low-risk, low-cost thing to try for a month.</p>
`;

const ARTICLE_TOC = [
  ['What magnesium does in the body', 'what-magnesium-does-in-the-body', 2],
  ['How much do we actually get from food?', 'how-much-do-we-actually-get-from-food', 3],
  ['What the 14 trials found', 'what-the-14-trials-found', 2],
  ['Adults with insomnia or low magnesium status', 'adults-with-insomnia-or-low-magnesium-status', 3],
  ['Healthy, magnesium-replete adults', 'healthy-magnesium-replete-adults', 3],
  ['Which form should you take?', 'which-form-should-you-take', 2],
  ['Dosing, timing and tolerability', 'dosing-timing-and-tolerability', 2],
  ['Safety and interactions', 'safety-and-interactions', 2],
  ['What we still do not know', 'what-we-still-do-not-know', 2],
];

/** Adds heading ids so in-page anchors and scroll-spy work in the prototype. */
function anchorHeadings(html) {
  const slugs = new Map(ARTICLE_TOC.map(([text, id]) => [text, id]));
  return html.replace(/<(h[23])>(.*?)<\/\1>/g, (m, tag, text) => {
    const plain = text.replace(/<[^>]+>/g, '');
    const id = slugs.get(plain);
    return id ? `<${tag} id="${id}">${text}</${tag}>` : m;
  });
}

function tocMarkup(inline = false) {
  const items = ARTICLE_TOC.map(
    ([text, id, level]) =>
      `<li><a href="#${id}"${level === 3 ? ' style="padding-inline-start:var(--v-space-5)"' : ''}>${esc(text)}</a></li>`
  ).join('');

  if (inline) {
    return `<nav class="v-toc v-toc--inline" aria-label="Table of contents">
      <button class="v-toc__title" type="button" data-toc-toggle aria-expanded="false">On this page ${icon('chevron')}</button>
      <ol hidden>${items}</ol>
    </nav>`;
  }

  return `<nav class="v-toc" data-toc aria-labelledby="toc-title">
    <h2 class="v-toc__title" id="toc-title">On this page</h2>
    <ol>${items}</ol>
  </nav>`;
}

function referencesMarkup(citations) {
  return `<section class="v-references" id="references" aria-labelledby="references-title">
  <div class="v-references__head">
    <h2 id="references-title">Sources</h2>
    <p>Every claim in this article is supported by peer-reviewed research or a recognised health authority.</p>
  </div>
  <ol>
    ${citations
      .map(
        ([source, title, href, year]) => `<li>
      <a href="${href}" rel="noopener nofollow" target="_blank"><cite>${esc(title)}</cite></a>
      <span class="v-references__source">${esc(source)}</span>
      <span class="v-meta">${esc(year)}</span>
    </li>`
      )
      .join('')}
  </ol>
</section>`;
}

function faqMarkup(faq) {
  return `<section class="v-faq" aria-labelledby="faq-title">
  <h2 id="faq-title">Frequently asked questions</h2>
  ${faq
    .map(
      ([q, a], i) => `<div class="v-faq__item">
    <h3 style="margin:0">
      <button class="v-faq__q" type="button" data-accordion-trigger aria-expanded="false" aria-controls="faq-panel-${i}">
        <span>${esc(q)}</span>
        <span class="v-faq__chev">${icon('chevron')}</span>
      </button>
    </h3>
    <div class="v-faq__a" id="faq-panel-${i}"><div><p>${esc(a)}</p></div></div>
  </div>`
    )
    .join('')}
</section>`;
}

const disclaimerMarkup = `<div class="v-disclaimer">
  <strong>Medical disclaimer</strong>
  <p>This article is for informational purposes only and is not a substitute for professional medical advice, diagnosis or treatment. Always consult a qualified healthcare provider before changing your diet, starting a supplement or altering any treatment.</p>
  <p><strong>Conflict of interest:</strong> The author and medical reviewer of this article report no financial relationship with any brand mentioned. Product recommendations are made independently of any commercial arrangement. <a href="editorial-policy.html">Read our editorial policy</a>.</p>
</div>`;

function authorBioMarkup(p) {
  return `<aside class="v-author-bio" aria-labelledby="author-bio-title">
  <img class="v-author-bio__photo" src="${p.avatar}" alt="${esc(p.name)}" width="96" height="96" loading="lazy" decoding="async">
  <div>
    <h2 class="v-author-bio__name" id="author-bio-title">${esc(p.name)}, ${esc(p.credentials)}</h2>
    <span class="v-author-bio__cred">${esc(p.jobTitle)} · ${p.experience} years of practice</span>
    <p class="v-author-bio__text">${esc(p.bio)}</p>
    <div class="v-row" style="margin-bottom:var(--v-space-3)">
      ${(p.certifications || []).map((c) => `<span class="v-badge v-badge--neutral">${esc(c)}</span>`).join('')}
    </div>
    <div class="v-author-bio__links">
      <a href="author.html">All articles by this author</a>
      ${p.linkedin ? `<a href="${p.linkedin}" rel="noopener nofollow" target="_blank">LinkedIn</a>` : ''}
      ${p.orcid ? `<a href="${p.orcid}" rel="noopener nofollow" target="_blank">Published research</a>` : ''}
    </div>
  </div>
</aside>`;
}

const shareMarkup = `<a href="#" rel="noopener nofollow" aria-label="Share on X">${icon('twitter')}</a>
<a href="#" rel="noopener nofollow" aria-label="Share on Facebook">${icon('facebook')}</a>
<a href="#" rel="noopener nofollow" aria-label="Share on LinkedIn">${icon('linkedin')}</a>
<button type="button" data-share-native data-copied-label="Link copied" aria-label="Copy link">${icon('link')}</button>`;

function buildArticle() {
  const a = articles[0];
  const author = people[a.author];
  const reviewer = people[a.reviewer];
  const checker = people[a.checker];
  const topic = topics.find((t) => t.slug === a.topic);
  const related = articles.slice(1, 4);
  const product = reviews[0];

  const trail = [['Home', 'index.html'], ['Sleep', 'category.html'], [a.title, 'article.html']];
  const pageUrl = `${site.url}/${a.slug}/`;

  const body = `
<div class="v-container">${breadcrumbs(trail)}</div>

<article class="v-article">
  <header class="v-article-header v-container--narrow">
    <a class="v-badge" href="category.html">${esc(topic.name)}</a>
    <h1 class="v-article-header__title">${esc(a.title)}</h1>
    <p class="v-article-header__standfirst">${esc(a.excerpt)}</p>

    <div class="v-authorship">
      <div class="v-authorship__people">
        ${byline(author, 'author')}
        ${byline(reviewer, 'reviewer')}
      </div>
      <div class="v-authorship__dates">
        <span>${icon('calendar')} Published <time datetime="${a.published}">${formatDate(a.published)}</time></span>
        <span>${icon('refresh')} Updated <time datetime="${a.updated}">${formatDate(a.updated)}</time></span>
        <span>${icon('clock')} ${a.readingTime} min read</span>
      </div>
    </div>
  </header>

  <figure class="v-container v-article-hero">
    <div class="v-ratio-16x9 v-rounded">
      <img src="${a.image}" alt="Illustration for an article about magnesium and sleep" width="1200" height="750" fetchpriority="high" decoding="async">
    </div>
    <figcaption class="v-meta" style="margin-top:var(--v-space-3)">We reviewed 14 randomised controlled trials covering 1,196 participants.</figcaption>
  </figure>

  <div class="v-container">
    <div class="v-article-grid">

      <aside class="v-article-rail">
        ${tocMarkup()}
        <div class="v-share" style="margin-top:var(--v-space-5)">
          <span class="v-share__label">Share</span>
          ${shareMarkup}
        </div>
      </aside>

      <div class="v-article-body" data-article-body>

        <div class="v-evidence-bar">
          <span class="v-evidence-bar__item">${icon('shield')}<span>Medically reviewed by <strong>${esc(reviewer.name)}, ${esc(reviewer.credentials)}</strong> · ${formatDate(a.reviewed)}</span></span>
          <span class="v-evidence-bar__item">${icon('check')}<span>Fact-checked by <strong>${esc(checker.name)}</strong></span></span>
          <span class="v-evidence-bar__item">${icon('flask')}<span><a href="#references">${a.citations.length} peer-reviewed sources</a></span></span>
          <span class="v-evidence-bar__item">${icon('target')}<span>Evidence: <strong>${esc(a.evidence)}</strong></span></span>
        </div>

        <div class="v-summary-box">
          <h2>The short answer</h2>
          <p>${esc(a.summary)}</p>
        </div>

        <div class="v-key-takeaways">
          <div class="v-key-takeaways__head">${icon('sparkle')}<h2>Key takeaways</h2></div>
          <ul>${a.takeaways.map((t) => `<li>${esc(t)}</li>`).join('')}</ul>
        </div>

        ${tocMarkup(true)}

        <div class="entry-content">
          ${anchorHeadings(ARTICLE_BODY)}
        </div>

        <!-- Recommendation comes after the evidence, never before it. -->
        <aside class="v-cta-card" aria-label="Editor recommendation">
          <img class="v-cta-card__media" src="${product.image}" alt="${esc(product.productName)}" width="400" height="400" loading="lazy" decoding="async">
          <div>
            <span class="v-badge v-badge--editors">Editor's pick</span>
            <h3 class="v-cta-card__title" style="margin-top:var(--v-space-3)">${esc(product.title)}</h3>
            <p class="v-cta-card__desc">${esc(product.excerpt)}</p>
            <div class="v-cta-card__meta">
              <span><strong>${product.score}/10</strong> tested score</span>
              <span>${esc(product.labTested)}</span>
              <span>${esc(product.price)} · ${esc(product.perServing)}/serving</span>
            </div>
          </div>
          <div class="v-cta-card__action">
            <a class="v-btn" href="review.html">Read the full review</a>
            <a class="v-btn v-btn--secondary v-btn--sm" href="#" rel="sponsored nofollow noopener" data-affiliate="1">Check current price</a>
          </div>
          <p class="v-cta-card__disclosure">We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission — this never affects our scoring.</p>
        </aside>

        ${faqMarkup(a.faq)}
        ${referencesMarkup(a.citations)}
        ${disclaimerMarkup}
        ${authorBioMarkup(author)}
      </div>
    </div>
  </div>
</article>

<section class="v-section v-section--sunken">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Keep reading', title: 'Related articles' })}
    <div class="v-grid">${related.map((r) => card(r)).join('')}</div>
  </div>
</section>

<section class="v-section">
  <div class="v-container">${newsletter()}</div>
</section>

<div class="v-container v-container--narrow" style="padding-bottom:var(--v-space-9)">
  <section class="v-comments" id="comments" aria-labelledby="comments-title">
    <h2 id="comments-title">3 comments</h2>
    <p class="v-meta">Comments are moderated. We remove medical advice from unverified accounts, and we do not publish product promotion.</p>
    <ol class="v-comments__list">
      <li>
        <div class="comment-body">
          <div class="comment-meta"><strong>Rachel W.</strong><span>· 3 days ago</span></div>
          <p>Thank you for separating the insomnia trials from the healthy-adult trials. Every other article I found pooled them and concluded magnesium "works".</p>
        </div>
      </li>
      <li>
        <div class="comment-body">
          <div class="comment-meta"><strong>Tom H.</strong><span>· 5 days ago</span></div>
          <p>Would love to see the same treatment for glycine and L-theanine.</p>
        </div>
        <ol class="children"><li>
          <div class="comment-body">
            <div class="comment-meta"><strong>Elena Marsh, MS, RD</strong><span class="v-verified">${icon('shield')} Author</span><span>· 4 days ago</span></div>
            <p>Glycine is on the desk for next month. The L-theanine literature is smaller but we will cover both.</p>
          </div>
        </li></ol>
      </li>
    </ol>
  </section>
</div>
`;

  const schemaNodes = [
    orgNode,
    siteNode,
    breadcrumbNode(pageUrl, trail),
    { '@type': 'ImageObject', '@id': `${pageUrl}#primaryimage`, url: `${site.url}/${a.image}`, width: 1200, height: 750 },
    {
      '@type': 'MedicalWebPage',
      '@id': `${pageUrl}#webpage`,
      url: pageUrl,
      name: a.title,
      description: a.excerpt,
      isPartOf: { '@id': `${site.url}/#website` },
      primaryImageOfPage: { '@id': `${pageUrl}#primaryimage` },
      datePublished: a.published,
      dateModified: a.updated,
      lastReviewed: a.reviewed,
      reviewedBy: { '@id': `${site.url}/#reviewer-${reviewer.slug}` },
      breadcrumb: { '@id': `${pageUrl}#breadcrumb` },
      inLanguage: 'en-US',
      about: { '@type': 'MedicalEntity', name: 'Magnesium supplementation' },
      audience: { '@type': 'MedicalAudience', audienceType: 'Patient' },
      speakable: { '@type': 'SpeakableSpecification', cssSelector: ['.v-summary-box', '.v-key-takeaways', '.v-article-header__standfirst'] },
    },
    {
      '@type': 'Article',
      '@id': `${pageUrl}#article`,
      headline: a.title,
      description: a.excerpt,
      articleSection: 'Sleep',
      mainEntityOfPage: { '@id': `${pageUrl}#webpage` },
      datePublished: a.published,
      dateModified: a.updated,
      image: { '@id': `${pageUrl}#primaryimage` },
      author: { '@id': `${site.url}/#author-${author.slug}` },
      reviewedBy: { '@id': `${site.url}/#reviewer-${reviewer.slug}` },
      contributor: { '@id': `${site.url}/#author-${checker.slug}` },
      publisher: { '@id': `${site.url}/#organization` },
      timeRequired: `PT${a.readingTime}M`,
      inLanguage: 'en-US',
      citation: a.citations.map(([source, title, href, year]) => ({
        '@type': 'ScholarlyArticle',
        name: title,
        url: href,
        datePublished: year,
        publisher: { '@type': 'Organization', name: source },
      })),
    },
    personNode(author, 'author'),
    personNode(reviewer, 'reviewer'),
    personNode(checker, 'author'),
    {
      '@type': 'FAQPage',
      '@id': `${pageUrl}#faq`,
      mainEntity: a.faq.map(([q, ans]) => ({
        '@type': 'Question',
        name: q,
        acceptedAnswer: { '@type': 'Answer', text: ans },
      })),
    },
  ];

  addPage(
    'article',
    page({
      title: `${a.title} | ${site.name}`,
      desc: a.summary.slice(0, 155),
      slug: 'article',
      body,
      progress: true,
      ogType: 'article',
      image: a.image,
      published: a.published,
      updated: a.updated,
      twitterLabels: `<meta name="twitter:label1" content="Reading time"><meta name="twitter:data1" content="${a.readingTime} min">
<meta name="twitter:label2" content="Medically reviewed by"><meta name="twitter:data2" content="${reviewer.name}, ${reviewer.credentials}">`,
      schema: graph(schemaNodes),
      bodyClass: 'v-singular',
    })
  );
}

/* ============================================================== review == */

function buildReview() {
  const r = reviews[0];
  const author = people[r.author];
  const reviewer = people[r.reviewer];
  const trail = [['Home', 'index.html'], ['Reviews', 'review.html'], ['Supplements', 'category.html'], [r.title, 'review.html']];
  const pageUrl = `${site.url}/reviews/${r.slug}/`;

  const rows = [
    { name: r.productName, brand: r.brand, score: r.score, price: r.price, lab: r.labTested, bestFor: 'Verified glycinate', image: r.image, self: true },
    ...r.alternatives,
  ].sort((a, b) => b.score - a.score);

  const body = `
<div class="v-container">${breadcrumbs(trail)}</div>

<article class="v-article v-review">
  <header class="v-article-header v-container--narrow">
    <span class="v-badge">Independent review</span>
    <h1 class="v-article-header__title">${esc(r.title)} review: tested for eight weeks</h1>
    <p class="v-article-header__standfirst">${esc(r.excerpt)}</p>
    <div class="v-authorship">
      <div class="v-authorship__people">
        ${byline(author, 'author')}
        ${byline(reviewer, 'reviewer')}
      </div>
      <div class="v-authorship__dates">
        <span>${icon('calendar')} Published <time datetime="${r.published}">${formatDate(r.published)}</time></span>
        <span>${icon('refresh')} Updated <time datetime="${r.updated}">${formatDate(r.updated)}</time></span>
        <span>${icon('clock')} ${r.readingTime} min read</span>
      </div>
    </div>
  </header>

  <div class="v-container">
    <div class="v-article-grid">
      <aside class="v-article-rail">
        <nav class="v-toc" data-toc aria-labelledby="rtoc-title">
          <h2 class="v-toc__title" id="rtoc-title">On this page</h2>
          <ol>
            <li><a href="#score">How it scored</a></li>
            <li><a href="#testing">How we tested it</a></li>
            <li><a href="#proscons">Pros and cons</a></li>
            <li><a href="#ingredients">Ingredients &amp; label check</a></li>
            <li><a href="#evidence">Scientific evidence</a></li>
            <li><a href="#safety">Safety &amp; side effects</a></li>
            <li><a href="#dosage">Dosage</a></li>
            <li><a href="#comparison">Price &amp; alternatives</a></li>
            <li><a href="#verdict">Verdict</a></li>
          </ol>
        </nav>
      </aside>

      <div class="v-article-body" data-article-body>

        <div class="v-evidence-bar">
          <span class="v-evidence-bar__item">${icon('shield')}<span>Medically reviewed by <strong>${esc(reviewer.name)}, ${esc(reviewer.credentials)}</strong></span></span>
          <span class="v-evidence-bar__item">${icon('flask')}<span>Lab assay commissioned by our team</span></span>
          <span class="v-evidence-bar__item">${icon('lock')}<span>Purchased at retail — <strong>not a PR sample</strong></span></span>
        </div>

        <!-- ---------------------------- SCORE ---------------------------- -->
        <section class="v-score" id="score" aria-labelledby="score-title" data-score="${r.score}">
          <div class="v-score__dial">
            <svg viewBox="0 0 160 160" aria-hidden="true" focusable="false">
              <defs><linearGradient id="vScoreGradient" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#33a17f"/><stop offset="1" stop-color="#0b6650"/></linearGradient></defs>
              <circle class="v-score__track" cx="80" cy="80" r="70"/>
              <circle class="v-score__value" cx="80" cy="80" r="70"/>
            </svg>
            <div>
              <div class="v-score__num">${r.score}<small>/10</small></div>
              <div class="v-score__label">Overall</div>
            </div>
          </div>
          <div>
            <h2 id="score-title" style="margin-bottom:var(--v-space-4)">How it scored</h2>
            <div class="v-score__breakdown">
              ${r.criteria
                .map(
                  ([label, value]) => `<div class="v-criterion" data-criterion="${value}">
                <span class="v-criterion__name">${esc(label)}</span>
                <span class="v-criterion__track"><span class="v-criterion__fill"></span></span>
                <span class="v-criterion__num">${value}</span>
              </div>`
                )
                .join('')}
            </div>
          </div>
        </section>

        <!-- --------------------------- TESTING --------------------------- -->
        <section class="v-testing" id="testing" aria-labelledby="testing-title">
          <div class="v-testing__head">${icon('flask')}<h2 id="testing-title">How we tested this product</h2></div>
          <p>${esc(r.methodology)}</p>
          <dl class="v-testing__grid">
            <div class="v-testing__stat"><dt>Days tested</dt><dd>${r.testedDays}</dd></div>
            <div class="v-testing__stat"><dt>Testers</dt><dd>${r.testers}</dd></div>
            <div class="v-testing__stat"><dt>Third-party lab</dt><dd style="font-size:var(--v-fs-lg)">${esc(r.labTested)}</dd></div>
            <div class="v-testing__stat"><dt>Purchased</dt><dd style="font-size:var(--v-fs-lg)">At retail price</dd></div>
          </dl>
        </section>

        <!-- -------------------------- PROS / CONS ------------------------ -->
        <section class="v-proscons" id="proscons" aria-label="Pros and cons">
          <div class="v-proscons__col v-proscons__col--pros">
            <h3>${icon('check')} What we liked</h3>
            <ul>${r.pros.map((p) => `<li>${esc(p)}</li>`).join('')}</ul>
          </div>
          <div class="v-proscons__col v-proscons__col--cons">
            <h3>${icon('alert')} What we did not</h3>
            <ul>${r.cons.map((c) => `<li>${esc(c)}</li>`).join('')}</ul>
          </div>
        </section>

        <div class="entry-content">
          <h2 id="ingredients">Ingredients and label check</h2>
          <p>The label declares 200 mg of elemental magnesium per scoop, sourced entirely from magnesium bisglycinate. Our commissioned assay returned 194 mg — a 3% variance, comfortably inside the tolerance the FDA expects for dietary supplements.<a class="v-cite" href="#references">2</a></p>
          <p>There is no proprietary blend, no magnesium oxide used as cheap filler, and no added sweetener. Heavy-metal screening returned lead, arsenic, cadmium and mercury all below the limit of quantification.</p>

          <h2 id="evidence">What the scientific evidence says</h2>
          <p>Bisglycinate is the form used in most trials that reported a sleep benefit, and it has consistently higher fractional absorption than oxide in comparative pharmacokinetic work.<a class="v-cite" href="#references">3</a> That is the honest case for this product: it is the well-studied form, made correctly.</p>
          <p>It is not, however, a treatment. As we set out in our <a href="article.html">review of the magnesium and sleep literature</a>, the measurable benefit is concentrated in adults with low intake or diagnosed insomnia. If you sleep well and eat a varied diet, expect nothing.</p>

          <h2 id="safety">Safety and side effects</h2>
          <p>Two of our six testers reported mild loose stools in week one at two scoops (400 mg), which resolved when the dose was split between morning and evening. No tester reported nausea or cramping.</p>
          <p>Magnesium binds tetracycline and quinolone antibiotics, levothyroxine and bisphosphonates in the gut. Separate doses by at least four hours. Anyone with reduced kidney function should not supplement without medical supervision.<a class="v-cite" href="#references">1</a></p>

          <h2 id="dosage">Dosage guidance</h2>
          <p>One scoop (200 mg elemental) is a sensible starting dose, taken in the evening with food. The trials showing benefit used 320–500 mg/day; the NIH upper intake level for supplemental magnesium is 350 mg/day, so anything above one and a half scoops is worth discussing with a clinician.</p>
        </div>

        <!-- ------------------------- SUITABILITY ------------------------- -->
        <section class="v-fitfor" aria-label="Who this product suits">
          <div class="v-fitfor__card" style="background:var(--v-accent-soft)">
            <h3>Buy it if…</h3>
            <ul>${r.buyIf.map((i) => `<li>${esc(i)}</li>`).join('')}</ul>
          </div>
          <div class="v-fitfor__card" style="background:var(--v-danger-soft)">
            <h3>Skip it if…</h3>
            <ul>${r.avoidIf.map((i) => `<li>${esc(i)}</li>`).join('')}</ul>
          </div>
        </section>

        <!-- -------------------------- COMPARISON ------------------------- -->
        <section class="v-comparison" id="comparison" aria-labelledby="comparison-title">
          <h2 id="comparison-title" class="screen-reader-text">Price and alternatives comparison</h2>
          <div class="v-comparison__scroll">
            <table>
              <caption class="screen-reader-text">How this product compares with the alternatives we have tested</caption>
              <thead>
                <tr>
                  <th scope="col">Product</th><th scope="col">Our score</th><th scope="col">Price</th>
                  <th scope="col">Third-party tested</th><th scope="col">Best for</th><th scope="col"><span class="screen-reader-text">Link</span></th>
                </tr>
              </thead>
              <tbody>
                ${rows
                  .map(
                    (row) => `<tr${row.self ? ' class="is-winner"' : ''}>
                  <th scope="row">
                    <span class="v-comparison__product">
                      <img src="${row.image}" alt="" width="46" height="46" loading="lazy" decoding="async">
                      <span><strong>${esc(row.name)}</strong><span>${esc(row.brand)}</span></span>
                    </span>
                  </th>
                  <td><span class="v-comparison__score">${row.score}</span></td>
                  <td>${esc(row.price)}</td>
                  <td>${esc(row.lab)}</td>
                  <td>${esc(row.bestFor)}</td>
                  <td><a class="v-btn v-btn--sm v-btn--secondary" href="review.html">${row.self ? 'You are here' : 'Read review'}</a></td>
                </tr>`
                  )
                  .join('')}
              </tbody>
            </table>
          </div>
          <p class="v-comparison__note">Prices are checked weekly and may vary by retailer and region. Scores reflect our own testing only — no brand can pay for placement in this table.</p>
        </section>

        <!-- --------------------------- VERDICT --------------------------- -->
        <section class="v-verdict" id="verdict" aria-labelledby="verdict-title">
          <h2 id="verdict-title">The verdict</h2>
          <div class="v-verdict__rating"><strong>${r.score}</strong><span>out of 10 · tested over 8 weeks</span></div>
          <p>This is the product to buy if you want certainty about what you are swallowing: the form is right, the assay matched the label, and the NSF certification means every batch is checked rather than one showcase sample. The only real criticism is price — you can get chemically equivalent magnesium for half the cost per serving, without the certification.</p>
          <a class="v-btn v-btn--lg v-btn--light" href="#" rel="sponsored nofollow noopener" data-affiliate="1">Check current price · ${esc(r.price)}</a>
          <p style="margin-top:var(--v-space-4);font-size:var(--v-fs-xs)">We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission — this never affects our scoring, and we bought this product at full retail price.</p>
        </section>

        ${faqMarkup(r.faq)}
        ${referencesMarkup(r.citations)}
        ${disclaimerMarkup}
        ${authorBioMarkup(author)}
      </div>
    </div>
  </div>
</article>

<section class="v-section v-section--sunken">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Keep reading', title: 'More tested supplements' })}
    <div class="v-grid">${reviews.slice(1, 4).map((x) => card(x)).join('')}</div>
  </div>
</section>

<section class="v-section"><div class="v-container">${newsletter()}</div></section>
`;

  const schemaNodes = [
    orgNode,
    siteNode,
    breadcrumbNode(pageUrl, trail),
    { '@type': 'ImageObject', '@id': `${pageUrl}#primaryimage`, url: `${site.url}/${r.image}`, width: 1000, height: 1000 },
    {
      '@type': 'MedicalWebPage',
      '@id': `${pageUrl}#webpage`,
      url: pageUrl,
      name: `${r.title} review`,
      description: r.excerpt,
      isPartOf: { '@id': `${site.url}/#website` },
      datePublished: r.published,
      dateModified: r.updated,
      lastReviewed: r.reviewed,
      reviewedBy: { '@id': `${site.url}/#reviewer-${reviewer.slug}` },
      breadcrumb: { '@id': `${pageUrl}#breadcrumb` },
      primaryImageOfPage: { '@id': `${pageUrl}#primaryimage` },
    },
    {
      '@type': ['Product', 'DietarySupplement'],
      '@id': `${pageUrl}#product`,
      name: r.productName,
      description: r.excerpt,
      brand: { '@type': 'Brand', name: r.brand },
      image: { '@id': `${pageUrl}#primaryimage` },
      offers: {
        '@type': 'Offer',
        price: r.price.replace(/[^0-9.]/g, ''),
        priceCurrency: 'USD',
        availability: 'https://schema.org/InStock',
        url: pageUrl,
      },
      review: { '@id': `${pageUrl}#review` },
    },
    {
      '@type': 'Review',
      '@id': `${pageUrl}#review`,
      itemReviewed: { '@id': `${pageUrl}#product` },
      reviewRating: { '@type': 'Rating', ratingValue: r.score, bestRating: 10, worstRating: 0 },
      name: `${r.title} review`,
      author: { '@id': `${site.url}/#author-${author.slug}` },
      publisher: { '@id': `${site.url}/#organization` },
      datePublished: r.published,
      positiveNotes: {
        '@type': 'ItemList',
        itemListElement: r.pros.map((p, i) => ({ '@type': 'ListItem', position: i + 1, name: p })),
      },
      negativeNotes: {
        '@type': 'ItemList',
        itemListElement: r.cons.map((c, i) => ({ '@type': 'ListItem', position: i + 1, name: c })),
      },
    },
    personNode(author, 'author'),
    personNode(reviewer, 'reviewer'),
    {
      '@type': 'FAQPage',
      '@id': `${pageUrl}#faq`,
      mainEntity: r.faq.map(([q, a]) => ({ '@type': 'Question', name: q, acceptedAnswer: { '@type': 'Answer', text: a } })),
    },
  ];

  addPage(
    'review',
    page({
      title: `${r.title} Review (${new Date().getFullYear()}): Lab-Tested Results | ${site.name}`,
      desc: r.excerpt,
      slug: 'review',
      body,
      progress: true,
      ogType: 'article',
      image: r.image,
      published: r.published,
      updated: r.updated,
      schema: graph(schemaNodes),
      bodyClass: 'v-singular',
    })
  );
}

/* ============================================================ category == */

function buildCategory() {
  const topic = topics[1];
  const trail = [['Home', 'index.html'], ['Topics', 'category.html'], [topic.name, 'category.html']];
  const list = [...articles, ...reviews].slice(0, 9);

  const body = `
<div class="v-page-hero">
  <div class="v-page-hero__inner">
    ${breadcrumbs(trail)}
    <h1>${esc(topic.name)}</h1>
    <p>Independent testing, dosing guidance and interaction risk for the supplements people actually take. We buy every product at retail price and publish the lab results in full — including the ones that fail.</p>
    <div class="v-page-hero__meta">
      <span>${icon('book')} ${topic.count} articles</span>
      <span>${icon('shield')} Reviewed by our medical team</span>
      <span>${icon('refresh')} Last updated July 2026</span>
    </div>
  </div>
</div>

<div class="v-container">
  <nav class="v-filter-rail" aria-label="Related topics">
    ${topics.map((t, i) => `<a class="v-chip${i === 1 ? ' is-active' : ''}" href="category.html">${esc(t.name)}</a>`).join('')}
  </nav>

  <h2 class="screen-reader-text" id="archive-list-title">Articles in ${esc(topic.name)}</h2>
  <div class="v-grid" style="margin-top:var(--v-space-6)" aria-labelledby="archive-list-title">
    ${list.map((a) => card(a)).join('')}
  </div>

  <nav class="v-pagination" aria-label="Archive pagination">
    <span class="page-numbers current">1</span>
    <a class="page-numbers" href="#">2</a>
    <a class="page-numbers" href="#">3</a>
    <span class="page-numbers dots">…</span>
    <a class="page-numbers" href="#">18</a>
    <a class="page-numbers" href="#" aria-label="Next page">${icon('arrow-right')}</a>
  </nav>
</div>

<section class="v-section"><div class="v-container">${newsletter()}</div></section>
`;

  addPage(
    'category',
    page({
      title: `${topic.name} — Independent Testing & Evidence | ${site.name}`,
      desc: `Evidence-based ${topic.name.toLowerCase()} coverage: lab-tested product reviews, dosing guidance and interaction risk, reviewed by licensed clinicians.`,
      slug: 'category',
      body,
      schema: graph([
        orgNode,
        siteNode,
        breadcrumbNode(`${site.url}/topics/${topic.slug}/`, trail),
        {
          '@type': 'CollectionPage',
          '@id': `${site.url}/topics/${topic.slug}/#collection`,
          name: topic.name,
          isPartOf: { '@id': `${site.url}/#website` },
          mainEntity: {
            '@type': 'ItemList',
            itemListElement: list.map((a, i) => ({ '@type': 'ListItem', position: i + 1, name: a.title, url: `${site.url}/${a.slug}/` })),
          },
        },
      ]),
    })
  );
}

/* ============================================================== author == */

function buildAuthor() {
  const p = people['elena-marsh'];
  const trail = [['Home', 'index.html'], ['Our experts', 'experts.html'], [p.name, 'author.html']];
  const written = articles.filter((a) => a.author === p.slug);

  const body = `
<div class="v-page-hero">
  <div class="v-page-hero__inner">
    ${breadcrumbs(trail)}
    <div class="v-quote-block" style="align-items:start">
      <img class="v-quote-block__portrait" src="${p.avatar}" alt="${esc(p.name)}" width="160" height="160" fetchpriority="high" decoding="async">
      <div>
        <h1 style="margin-bottom:var(--v-space-2)">${esc(p.name)}, ${esc(p.credentials)}</h1>
        <p class="v-eyebrow" style="margin-bottom:var(--v-space-4)">${esc(p.jobTitle)}</p>
        <p>${esc(p.bio)}</p>
        <div class="v-row" style="margin-top:var(--v-space-4)">
          ${p.specialties.map((s) => `<span class="v-chip">${esc(s)}</span>`).join('')}
        </div>
        <div class="v-row" style="margin-top:var(--v-space-4)">
          <a class="v-btn v-btn--sm v-btn--secondary" href="${p.linkedin}" rel="noopener nofollow">${icon('linkedin')} LinkedIn</a>
          <a class="v-btn v-btn--sm v-btn--secondary" href="${p.orcid}" rel="noopener nofollow">${icon('book')} Published research</a>
          <a class="v-btn v-btn--sm v-btn--secondary" href="contact.html">${icon('mail')} Contact</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="v-container v-section">
  <div class="v-grid v-grid--2" style="margin-bottom:var(--v-space-8)">
    <div class="v-key-takeaways">
      <div class="v-key-takeaways__head">${icon('book')}<h2>Education</h2></div>
      <ul>${p.degrees.map((d) => `<li>${esc(d)}</li>`).join('')}</ul>
    </div>
    <div class="v-key-takeaways">
      <div class="v-key-takeaways__head">${icon('award')}<h2>Credentials</h2></div>
      <ul>
        ${p.certifications.map((c) => `<li>${esc(c)}</li>`).join('')}
        <li>Licence / registration: ${esc(p.license)}</li>
        <li>${p.experience} years of clinical and editorial practice</li>
      </ul>
    </div>
  </div>

  ${sectionHead({ eyebrow: 'Published work', title: `Articles by ${p.name}` })}
  <div class="v-grid">${written.map((a) => card(a)).join('')}</div>
</div>
`;

  addPage(
    'author',
    page({
      title: `${p.name}, ${p.credentials} — ${p.jobTitle} | ${site.name}`,
      desc: p.bio.slice(0, 155),
      slug: 'author',
      body,
      image: p.avatar,
      schema: graph([
        orgNode,
        siteNode,
        breadcrumbNode(`${site.url}/authors/${p.slug}/`, trail),
        { ...personNode(p, 'author'), mainEntityOfPage: { '@type': 'ProfilePage', '@id': `${site.url}/authors/${p.slug}/` } },
      ]),
    })
  );
}

/* ============================================================= experts == */

function buildExperts() {
  const trail = [['Home', 'index.html'], ['Meet our experts', 'experts.html']];
  const board = Object.values(people).filter((p) => p.reviewer);
  const writers = Object.values(people).filter((p) => !p.reviewer);

  const expertCard = (p) => `<article class="v-expert v-reveal">
  <img class="v-expert__photo" src="${p.avatar}" alt="${esc(p.name)}" width="96" height="96" loading="lazy" decoding="async">
  <h3 class="v-expert__name"><a href="author.html" style="text-decoration:none;color:inherit">${esc(p.name)}, ${esc(p.credentials)}</a></h3>
  <span class="v-expert__cred">${esc(p.jobTitle)}</span>
  <p class="v-expert__bio">${esc(p.bio)}</p>
  <div class="v-expert__tags">${p.specialties.slice(0, 3).map((s) => `<span class="v-badge v-badge--neutral">${esc(s)}</span>`).join('')}</div>
</article>`;

  const body = `
<div class="v-page-hero">
  <div class="v-page-hero__inner">
    ${breadcrumbs(trail)}
    <h1>Meet our experts</h1>
    <p>Every article on this site is written by a qualified nutrition professional and reviewed by a licensed clinician. These are the people accountable for what you read here — with their real credentials, licence numbers and published work.</p>
    <div class="v-page-hero__meta">
      <span>${icon('users')} 38 contributors</span>
      <span>${icon('shield')} 12 on the medical review board</span>
      <span>${icon('globe')} US · UK · Canada · Australia</span>
    </div>
  </div>
</div>

<div class="v-container v-section">
  ${sectionHead({
    eyebrow: 'Clinical oversight',
    title: 'Medical review board',
    desc: 'Licensed physicians, registered dietitians and pharmacists who sign off our health content before it publishes.',
  })}
  <div class="v-expertise-grid" style="margin-bottom:var(--v-space-9)">${board.map(expertCard).join('')}</div>

  ${sectionHead({ eyebrow: 'Newsroom', title: 'Writers and editors' })}
  <div class="v-expertise-grid">${writers.map(expertCard).join('')}</div>
</div>

<section class="v-section v-section--sunken">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'Accountability', title: 'How a Vitalis article gets published' })}
    <div class="v-process">
      <div class="v-process__step v-reveal"><h3>Commission</h3><p>An editor defines the question, the audience and the evidence threshold before a word is written.</p></div>
      <div class="v-process__step v-reveal"><h3>Research</h3><p>The writer works from primary literature — PubMed, Cochrane, NIH — not from other articles.</p></div>
      <div class="v-process__step v-reveal"><h3>Fact-check</h3><p>A second editor verifies every claim against its cited source, line by line.</p></div>
      <div class="v-process__step v-reveal"><h3>Medical review</h3><p>A licensed clinician signs off accuracy, risk and framing, and their name goes on the page.</p></div>
      <div class="v-process__step v-reveal"><h3>Re-review</h3><p>Every health article is re-checked within 24 months, or immediately when major evidence changes.</p></div>
    </div>
  </div>
</section>
`;

  addPage(
    'experts',
    page({
      title: `Meet Our Experts — Medical Review Board & Editorial Team | ${site.name}`,
      desc: 'The registered dietitians, physicians and pharmacists who write and review every article on Vitalis Health, with full credentials and licence details.',
      slug: 'experts',
      body,
      schema: graph([
        orgNode,
        siteNode,
        breadcrumbNode(`${site.url}/experts/`, trail),
        ...Object.values(people).map((p) => personNode(p, p.reviewer ? 'reviewer' : 'author')),
      ]),
    })
  );
}

/* =============================================================== about == */

function buildAbout() {
  const trail = [['Home', 'index.html'], ['About us', 'about.html']];

  const body = `
<div class="v-page-hero">
  <div class="v-page-hero__inner">
    ${breadcrumbs(trail)}
    <h1>We publish health information you can check</h1>
    <p>Vitalis Health is an independent digital health publication reaching 6.4 million readers a month across the United States, Canada, the United Kingdom and Australia.</p>
  </div>
</div>

<div class="v-container v-section">
  <div class="v-article-grid">
    <div></div>
    <div class="entry-content">
      <p>We started in 2019 with a narrow frustration: the most-read nutrition content on the internet was written by people with no training, reviewed by nobody, and funded by the products it recommended. Readers could not tell the difference between a claim backed by three randomised trials and one backed by a press release.</p>

      <h2>What we do differently</h2>
      <p>Three commitments define how this publication works, and all three are auditable from the outside.</p>

      <div class="v-key-takeaways">
        <div class="v-key-takeaways__head">${icon('shield')}<h3>Our commitments</h3></div>
        <ul>
          <li><strong>Named accountability.</strong> Every article carries the writer, the fact-checker and the clinician who reviewed it — with credentials and licence numbers you can verify.</li>
          <li><strong>Primary sources only.</strong> We cite the study, not the news article about the study. Every reference links out.</li>
          <li><strong>Commercial separation.</strong> No brand can pay for a review, a score or a placement. Our commerce team has no input into editorial scoring.</li>
        </ul>
      </div>

      <h2>How we are funded</h2>
      <p>Vitalis Health is funded by affiliate commissions on products we recommend, display advertising, and reader newsletter sponsorship. We publish the full breakdown in our <a href="advertising-policy.html">advertising policy</a>, and every page carrying a commercial link says so in plain language.</p>
      <p>Affiliate revenue creates an obvious conflict of interest. We manage it structurally rather than with a promise: scoring rubrics are fixed before testing begins, products are bought at retail, the testing lead does not see the commercial terms, and negative reviews publish unchanged. Three of the ten most-read reviews on this site recommend against buying the product.</p>

      <h2>Our editorial standards</h2>
      <p>Our full standards are public: the <a href="editorial-policy.html">editorial policy</a>, the <a href="medical-review-process.html">medical review process</a>, the <a href="fact-checking-policy.html">fact-checking policy</a> and the <a href="corrections-policy.html">corrections policy</a>. If we get something wrong, the correction is dated and stays on the page.</p>

      <h2>Who we are</h2>
      <p>The masthead is public. Thirty-eight contributors, twelve of them on the medical review board — <a href="experts.html">meet the team</a>.</p>

      <h2>Company details</h2>
      <p>${esc(site.legalName)}<br>${esc(site.address.street)}<br>${esc(site.address.city)}, ${esc(site.address.region)} ${esc(site.address.postal)}, United States<br>Registered 2019 · <a href="mailto:${site.email}">${site.email}</a></p>
    </div>
  </div>
</div>

<section class="v-section v-section--sunken">
  <div class="v-container">
    ${sectionHead({ eyebrow: 'By the numbers', title: 'Vitalis Health today' })}
    <dl class="v-stats" style="border:0">
      <div><dd class="v-stats__value"><span data-count-to="6.4">6.4</span>M</dd><dt class="v-stats__label">Monthly readers</dt></div>
      <div><dd class="v-stats__value"><span data-count-to="2400" data-count-suffix="+">2,400+</span></dd><dt class="v-stats__label">Articles published</dt></div>
      <div><dd class="v-stats__value"><span data-count-to="19400" data-count-suffix="+">19,400+</span></dd><dt class="v-stats__label">Studies cited</dt></div>
      <div><dd class="v-stats__value"><span data-count-to="147">147</span></dd><dt class="v-stats__label">Corrections published</dt></div>
    </dl>
  </div>
</section>

<section class="v-section"><div class="v-container">${newsletter()}</div></section>
`;

  addPage(
    'about',
    page({
      title: `About Us — Independent Health Publishing | ${site.name}`,
      desc: 'Who we are, how we are funded, and the editorial standards behind every article on Vitalis Health.',
      slug: 'about',
      body,
      schema: graph([orgNode, siteNode, breadcrumbNode(`${site.url}/about/`, trail)]),
    })
  );
}

/* ============================================================= contact == */

function buildContact() {
  const trail = [['Home', 'index.html'], ['Contact', 'contact.html']];

  const body = `
<div class="v-page-hero">
  <div class="v-page-hero__inner">
    ${breadcrumbs(trail)}
    <h1>Contact the newsroom</h1>
    <p>Corrections, editorial questions, partnership enquiries and press requests all reach a named person on our team. We answer within two business days.</p>
  </div>
</div>

<div class="v-container">
  <div class="v-contact">
    <div class="entry-content">
      <form class="v-stack" method="post" action="#">
        <div class="v-field">
          <label for="contact-name">Your name</label>
          <input type="text" id="contact-name" name="name" required autocomplete="name">
        </div>
        <div class="v-field">
          <label for="contact-email">Email address</label>
          <input type="email" id="contact-email" name="email" required autocomplete="email">
        </div>
        <div class="v-field">
          <label for="contact-subject">What is this about?</label>
          <select id="contact-subject" name="subject">
            <option>Report a factual error</option>
            <option>Editorial question</option>
            <option>Medical review board enquiry</option>
            <option>Press or partnership</option>
            <option>Something else</option>
          </select>
        </div>
        <div class="v-field">
          <label for="contact-message">Message</label>
          <textarea id="contact-message" name="message" required></textarea>
          <span class="v-hint">If you are reporting an error, please include the article URL and the specific claim.</span>
        </div>
        <label class="v-checkbox">
          <input type="checkbox" name="consent" required>
          <span>I agree that my message may be stored and used to respond to my enquiry, in line with the <a href="privacy-policy.html">privacy policy</a>.</span>
        </label>
        <button class="v-btn" type="submit" style="align-self:flex-start">Send message</button>
      </form>
    </div>

    <aside class="v-contact__panel">
      <dl>
        <dt>Editorial</dt>
        <dd><a href="mailto:${site.email}">${site.email}</a></dd>
        <dt>Corrections</dt>
        <dd><a href="mailto:corrections@vitalishealth.com">corrections@vitalishealth.com</a><br><span class="v-meta">Reviewed within two business days.</span></dd>
        <dt>Press</dt>
        <dd><a href="mailto:press@vitalishealth.com">press@vitalishealth.com</a></dd>
        <dt>Registered office</dt>
        <dd>${esc(site.legalName)}<br>${esc(site.address.street)}<br>${esc(site.address.city)}, ${esc(site.address.region)} ${esc(site.address.postal)}</dd>
        <dt>Response time</dt>
        <dd>Monday to Friday, within two business days.</dd>
      </dl>
    </aside>
  </div>
</div>
`;

  addPage(
    'contact',
    page({
      title: `Contact Us | ${site.name}`,
      desc: 'Reach the Vitalis Health newsroom: corrections, editorial questions, medical review board enquiries and press requests.',
      slug: 'contact',
      body,
      schema: graph([
        orgNode,
        siteNode,
        breadcrumbNode(`${site.url}/contact/`, trail),
        { '@type': 'ContactPage', '@id': `${site.url}/contact/#webpage`, name: 'Contact Us', isPartOf: { '@id': `${site.url}/#website` } },
      ]),
    })
  );
}

/* =============================================================== 404 ==== */

function build404() {
  const body = `
<div class="v-container v-404">
  <p class="v-404__code">404</p>
  <h1>That page has moved on</h1>
  <p class="v-lede v-mx-auto" style="margin-bottom:var(--v-space-6)">We retire articles that are no longer supported by current evidence. Search for the topic instead — it may have been replaced by an updated review.</p>
  <div style="max-width:560px;margin-inline:auto">
    <form role="search" method="get" action="#" class="v-searchform">
      <label class="screen-reader-text" for="v-404-search">Search for:</label>
      <div class="v-search__field">
        ${icon('search')}
        <input type="search" id="v-404-search" name="s" placeholder="Search nutrition, supplements, conditions…">
        <button class="v-btn v-btn--sm" type="submit">Search</button>
      </div>
    </form>
  </div>
  <div class="v-row" style="justify-content:center;margin-top:var(--v-space-6)">
    <a class="v-btn" href="index.html">Back to home</a>
    <a class="v-btn v-btn--secondary" href="category.html">Browse topics</a>
  </div>
</div>
`;

  addPage(
    '404',
    page({
      title: `Page not found | ${site.name}`,
      desc: 'The page you were looking for is no longer available.',
      slug: '404',
      body,
      schema: graph([orgNode, siteNode]),
    })
  );
}

/* ====================================================== policy pages ==== */

const POLICIES = require('./policies');

function buildPolicies() {
  POLICIES.forEach((p) => {
    const trail = [['Home', 'index.html'], [p.title, `${p.slug}.html`]];

    addPage(
      p.slug,
      page({
        title: `${p.title} | ${site.name}`,
        desc: p.intro.slice(0, 155),
        slug: p.slug,
        body: policyPage({ ...p, trail }),
        schema: graph([
          orgNode,
          siteNode,
          breadcrumbNode(`${site.url}/${p.slug}/`, trail),
          {
            '@type': 'WebPage',
            '@id': `${site.url}/${p.slug}/#webpage`,
            name: p.title,
            description: p.intro,
            isPartOf: { '@id': `${site.url}/#website` },
            dateModified: p.updated,
            breadcrumb: { '@id': `${site.url}/${p.slug}/#breadcrumb` },
          },
        ]),
      })
    );
  });
}

/* ================================================================ run === */

function copyAssets() {
  const pairs = [
    [path.join(THEME, 'assets/css/main.css'), path.join(OUT, 'assets/css/main.css')],
    [path.join(THEME, 'assets/css/critical.css'), path.join(OUT, 'assets/css/critical.css')],
    [path.join(THEME, 'assets/js/main.js'), path.join(OUT, 'assets/js/main.js')],
  ];

  pairs.forEach(([from, to]) => {
    fs.mkdirSync(path.dirname(to), { recursive: true });
    fs.copyFileSync(from, to);
  });

  console.log(`  assets  css + js copied from the theme`);
}

function run() {
  fs.mkdirSync(OUT, { recursive: true });

  images.build();
  copyAssets();

  buildHome();
  buildArticle();
  buildReview();
  buildCategory();
  buildAuthor();
  buildExperts();
  buildAbout();
  buildContact();
  build404();
  buildPolicies();

  pages.forEach(([slug, html]) => {
    fs.writeFileSync(path.join(OUT, `${slug}.html`), html);
  });

  const bytes = pages.reduce((n, [, html]) => n + Buffer.byteLength(html), 0);
  console.log(`  pages   ${pages.length} HTML files → static/ (${(bytes / 1024).toFixed(0)} KB total)`);
}

run();
