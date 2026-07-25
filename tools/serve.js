/**
 * Zero-dependency static server for the prototypes.
 *
 *   npm run serve   →  http://localhost:4321
 *
 * Only exists so the previews can be opened over http:// rather than file://,
 * which is what the service-worker-free but fetch-using parts of the page need.
 */

const http = require('http');
const fs = require('fs');
const path = require('path');

const ROOT = path.join(__dirname, '..', 'static');
const PORT = process.env.PORT || 4321;

const TYPES = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.webp': 'image/webp',
  '.json': 'application/json',
};

http
  .createServer((req, res) => {
    const url = decodeURIComponent(req.url.split('?')[0]);
    let file = path.join(ROOT, url === '/' ? 'index.html' : url);

    if (!file.startsWith(ROOT)) {
      res.writeHead(403).end('Forbidden');
      return;
    }

    if (!path.extname(file)) file += '.html';

    fs.readFile(file, (err, data) => {
      if (err) {
        fs.readFile(path.join(ROOT, '404.html'), (e2, notFound) => {
          res.writeHead(404, { 'Content-Type': TYPES['.html'] }).end(notFound || 'Not found');
        });
        return;
      }

      res.writeHead(200, {
        'Content-Type': TYPES[path.extname(file)] || 'application/octet-stream',
        'Cache-Control': 'no-cache',
      });
      res.end(data);
    });
  })
  .listen(PORT, () => {
    console.log(`Vitalis prototypes → http://localhost:${PORT}`);
  });
