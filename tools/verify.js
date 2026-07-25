/**
 * Quality gate for the rendered prototypes.
 *
 *   node tools/verify.js
 *
 * Checks the things that are cheap to get wrong and expensive to ship wrong on a
 * health publication: heading structure, image alt text, form labelling, unique
 * element ids, canonical/meta coverage and JSON-LD validity.
 *
 * Exits non-zero if any page fails, so it can gate a build.
 */

const fs = require('fs');
const path = require('path');

const DIR = path.join(__dirname, '..', 'static');
const failures = [];
const warnings = [];

const files = fs.readdirSync(DIR).filter((f) => f.endsWith('.html'));

/** Strip <script> and <style> bodies so their contents never match a check. */
const stripCode = (html) =>
  html.replace(/<script[\s\S]*?<\/script>/gi, '').replace(/<style[\s\S]*?<\/style>/gi, '');

files.forEach((file) => {
  const raw = fs.readFileSync(path.join(DIR, file), 'utf8');
  const html = stripCode(raw);
  const fail = (msg) => failures.push(`${file}: ${msg}`);
  const warn = (msg) => warnings.push(`${file}: ${msg}`);

  // --- head essentials ------------------------------------------------------
  if (!/<title>[^<]{10,}<\/title>/.test(raw)) fail('missing or too-short <title>');
  if (!/<meta name="description" content="[^"]{50,}"/.test(raw)) fail('missing meta description');
  if (!/<link rel="canonical"/.test(raw)) fail('missing canonical');
  if (!/<meta property="og:image"/.test(raw)) fail('missing og:image');
  if (!/<meta name="twitter:card"/.test(raw)) fail('missing twitter:card');
  if (!/<html lang="/.test(raw)) fail('missing lang attribute');

  // --- headings -------------------------------------------------------------
  const h1s = html.match(/<h1[\s>]/g) || [];
  if (h1s.length !== 1) fail(`expected exactly 1 <h1>, found ${h1s.length}`);

  // Heading order: never skip a level going down the document.
  const levels = [...html.matchAll(/<h([1-6])[\s>]/g)].map((m) => +m[1]);
  levels.reduce((prev, level) => {
    if (prev && level > prev + 1) warn(`heading jump h${prev} → h${level}`);
    return level;
  }, 0);

  // --- images ---------------------------------------------------------------
  const imgs = [...html.matchAll(/<img\b[^>]*>/g)].map((m) => m[0]);
  imgs.forEach((img) => {
    if (!/\balt=/.test(img)) fail(`<img> without alt: ${img.slice(0, 90)}`);
    if (!/\bwidth=/.test(img) || !/\bheight=/.test(img)) {
      warn(`<img> without intrinsic dimensions: ${img.slice(0, 90)}`);
    }
  });

  // --- forms ----------------------------------------------------------------
  // Ranges covered by a wrapping <label>, so implicit labelling counts too.
  const labelRanges = [...html.matchAll(/<label\b[^>]*>[\s\S]*?<\/label>/g)].map((m) => [
    m.index,
    m.index + m[0].length,
  ]);
  const insideLabel = (i) => labelRanges.some(([a, b]) => i > a && i < b);

  [...html.matchAll(/<(input|select|textarea)\b[^>]*>/g)].forEach((match) => {
    const el = match[0];
    if (/type="(hidden|submit|button)"/.test(el)) return;

    const id = (el.match(/id="([^"]+)"/) || [])[1];
    const explicit = id && new RegExp(`<label[^>]*for="${id}"`).test(html);

    if (!explicit && !insideLabel(match.index) && !/aria-label=/.test(el)) {
      fail(`form control without a label: ${el.slice(0, 80)}`);
    }
  });

  // --- interactive controls -------------------------------------------------
  [...html.matchAll(/<button\b[^>]*>([\s\S]*?)<\/button>/g)].forEach(([full, inner]) => {
    const text = inner.replace(/<[^>]+>/g, '').trim();
    if (!text && !/aria-label=/.test(full)) {
      fail(`icon-only button without aria-label: ${full.slice(0, 80)}`);
    }
  });

  // --- unique ids -----------------------------------------------------------
  const ids = [...html.matchAll(/\sid="([^"]+)"/g)].map((m) => m[1]);
  const dupes = ids.filter((id, i) => ids.indexOf(id) !== i);
  if (dupes.length) fail(`duplicate id(s): ${[...new Set(dupes)].join(', ')}`);

  // --- aria wiring ----------------------------------------------------------
  [...html.matchAll(/aria-controls="([^"]+)"/g)].forEach(([, target]) => {
    if (!ids.includes(target)) fail(`aria-controls points at a missing id: ${target}`);
  });

  // --- in-page anchors ------------------------------------------------------
  [...html.matchAll(/href="#([^"]+)"/g)].forEach(([, target]) => {
    if (target !== 'newsletter' && !ids.includes(target)) {
      warn(`in-page link to a missing anchor: #${target}`);
    }
  });

  // --- structured data ------------------------------------------------------
  const ld = raw.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/);
  if (!ld) {
    fail('no JSON-LD block');
  } else {
    try {
      const data = JSON.parse(ld[1]);
      if (!data['@context']) fail('JSON-LD missing @context');
      if (!Array.isArray(data['@graph']) || !data['@graph'].length) fail('JSON-LD graph is empty');

      // Every @id referenced inside the graph should resolve to a node in it.
      const nodeIds = new Set(data['@graph'].map((n) => n['@id']).filter(Boolean));
      const refs = [];
      const walk = (v) => {
        if (Array.isArray(v)) return v.forEach(walk);
        if (v && typeof v === 'object') {
          if (Object.keys(v).length === 1 && v['@id']) refs.push(v['@id']);
          Object.values(v).forEach(walk);
        }
      };
      data['@graph'].forEach(walk);
      refs.forEach((ref) => {
        if (!nodeIds.has(ref)) warn(`JSON-LD reference does not resolve: ${ref}`);
      });
    } catch (e) {
      fail(`JSON-LD does not parse: ${e.message}`);
    }
  }

  // --- affiliate hygiene ----------------------------------------------------
  [...html.matchAll(/<a\b[^>]*data-affiliate="1"[^>]*>/g)].forEach((m) => {
    if (!/rel="[^"]*sponsored/.test(m[0])) fail('affiliate link without rel="sponsored"');
  });
});

const line = (s) => console.log('  ' + s);

console.log(`\nVerified ${files.length} pages in static/\n`);

if (warnings.length) {
  console.log(`Warnings (${warnings.length}):`);
  warnings.forEach(line);
  console.log('');
}

if (failures.length) {
  console.log(`Failures (${failures.length}):`);
  failures.forEach(line);
  console.log('');
  process.exit(1);
}

console.log('All checks passed.\n');
