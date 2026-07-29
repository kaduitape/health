/**
 * Single-file build of the prototypes.
 *
 *   node tools/build-standalone.js [outDir]
 *
 * Takes the pages in static/ and folds every dependency into the document:
 * the two stylesheets become one inline <style>, the script becomes an inline
 * <script>, and each SVG is embedded as a data URI. The result is one portable
 * .html file per page — it opens from a phone, an email attachment or a
 * sandboxed viewer with no server, no relative paths and no external requests.
 *
 * Webfont links are dropped rather than inlined: the type stack degrades to
 * Georgia and the system UI face by design, so the pages stay faithful without
 * carrying ~200 KB of font binaries per file.
 *
 * Output defaults to dist-preview/ (git-ignored — these are derived files).
 */

const fs = require('fs');
const path = require('path');

const ROOT = path.join(__dirname, '..');
const SRC = path.join(ROOT, 'static');
const OUT = process.argv[2] ? path.resolve(process.argv[2]) : path.join(ROOT, 'dist-preview');

/** Cache of data URIs so a repeated image is only encoded once. */
const dataUris = new Map();

function toDataUri(relPath) {
  if (dataUris.has(relPath)) return dataUris.get(relPath);

  const file = path.join(SRC, relPath);
  if (!fs.existsSync(file)) return relPath;

  const svg = fs.readFileSync(file);
  const uri = 'data:image/svg+xml;base64,' + svg.toString('base64');
  dataUris.set(relPath, uri);

  return uri;
}

/**
 * Fold one page into a self-contained document.
 *
 * @param {string} file    Page file name, e.g. "index.html".
 * @param {object} links   Optional map of "other.html" → replacement href.
 * @param {boolean} bare   Strip the document shell (for Artifact publishing).
 * @returns {string}
 */
function inline(file, links = {}, bare = false) {
  let html = fs.readFileSync(path.join(SRC, file), 'utf8');

  const css =
    fs.readFileSync(path.join(SRC, 'assets/css/critical.css'), 'utf8') +
    '\n' +
    fs.readFileSync(path.join(SRC, 'assets/css/main.css'), 'utf8');

  const js = fs.readFileSync(path.join(SRC, 'assets/js/main.js'), 'utf8');

  // Drop external stylesheet + font requests, keep one inline <style>.
  html = html
    .replace(/<link rel="preconnect"[^>]*>\s*/g, '')
    .replace(/<link rel="stylesheet" href="https:\/\/fonts[^>]*>\s*/g, '')
    // A replacer FUNCTION, never a string: `$$` and `$&` in the injected CSS or
    // JS would otherwise be read as replacement patterns and silently corrupt
    // the payload (this is how `$$(...)` became `$(...)` once).
    .replace(/<link rel="stylesheet" href="assets\/css\/critical\.css">\s*/, () => `<style>\n${css}\n</style>\n`)
    .replace(/<link rel="stylesheet" href="assets\/css\/main\.css"[^>]*>\s*/, '')
    .replace(/<noscript><link rel="stylesheet" href="assets\/css\/main\.css"><\/noscript>\s*/, '')
    .replace(/<link rel="icon"[^>]*>\s*/, '');

  // Inline the behaviour script.
  html = html.replace(
    /<script src="assets\/js\/main\.js" defer><\/script>/,
    () => `<script>\n${js}\n</script>`
  );

  // Embed images.
  html = html.replace(/(src|href)="(assets\/img\/[^"]+\.svg)"/g, (m, attr, rel) => `${attr}="${toDataUri(rel)}"`);

  // Point cross-page links at wherever those pages now live.
  html = html.replace(/href="([a-z0-9-]+\.html)"/g, (m, target) =>
    links[target] ? `href="${links[target]}"` : m
  );

  if (!bare) return html;

  // Artifact publishing: the host supplies <!doctype>, <html>, <head>, <body>,
  // so hand back only the title, the styles and the page content.
  const title = (html.match(/<title>([^<]*)<\/title>/) || [, 'Vitalis Health'])[1];
  const head = html.slice(html.indexOf('<style>'), html.indexOf('</head>'));
  const body = html.slice(html.indexOf('<body'), html.lastIndexOf('</body>')).replace(/^<body[^>]*>/, '');

  return `<title>${title}</title>\n${head}\n${body}`;
}

function build() {
  fs.mkdirSync(OUT, { recursive: true });

  const pages = fs.readdirSync(SRC).filter((f) => f.endsWith('.html'));

  pages.forEach((file) => {
    fs.writeFileSync(path.join(OUT, file), inline(file));
  });

  const total = pages.reduce((n, f) => n + fs.statSync(path.join(OUT, f)).size, 0);

  console.log(`  standalone  ${pages.length} self-contained pages → ${path.relative(ROOT, OUT)}/ (${(total / 1024 / 1024).toFixed(1)} MB)`);
}

if (require.main === module) build();

module.exports = { inline, build };
