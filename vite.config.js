import { createHash } from 'node:crypto';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import pxToRem from 'postcss-pxtorem';

const sourceDirectory = fileURLToPath(new URL('./src/', import.meta.url));
const partialsDirectory = fileURLToPath(new URL('./src/partials/', import.meta.url));

export default defineConfig({
  base: './',
  plugins: [{
    name: 'shared-page-markup',
    transformIndexHtml: {
      order: 'pre',
      handler(html, { filename }) {
        const home = filename.endsWith('/index.html') ? '' : './index.html';
        return html.replace(/<!-- include:(header|footer|dialogs) -->/g, (_, name) =>
          readFileSync(partialsDirectory + name + '.html', 'utf8').replaceAll('{{home}}', home));
      },
    },
    handleHotUpdate({ file, server }) {
      if (file.startsWith(partialsDirectory)) {
        server.ws.send({ type: 'full-reload', path: '*' });
        return [];
      }
    },
  }, {
    name: 'published-page-version',
    apply: 'build',
    generateBundle: {
      order: 'post',
      handler(_, bundle) {
        const pages = Object.keys(bundle).filter(name => name.endsWith('.html')).sort();
        const check = readFileSync(new URL('./src/check-site-version.js', import.meta.url), 'utf8');
        // The rendered pages already contain Vite's content hashes for their CSS and JS.
        const hash = createHash('sha256').update(check);
        for (const name of pages) hash.update(name).update(bundle[name].source);
        const version = hash.digest('hex').slice(0, 16);
        this.emitFile({ type: 'asset', fileName: 'site-version.txt', source: version });

        // Inline so even cached HTML pointing at removed JS chunks can recover.
        const script = `<script data-site-version="${version}">\n${check}</script>`;
        for (const name of pages) {
          bundle[name].source = bundle[name].source.replace('</head>', () => `${script}\n  </head>`);
        }
      },
    },
  }],
  css: {
    postcss: {
      plugins: [pxToRem({
        rootValue: 16,
        propList: ['*'],
        unitPrecision: 8,
        minPixelValue: 0.01, // Preserve typed zero lengths in calc(), min() and max().
        mediaQuery: false,
        exclude: (file) => !file?.startsWith(sourceDirectory),
      })],
    },
  },
  build: {
    manifest: true,
    rolldownOptions: {
      input: ['index.html', 'privacy-policy.html', 'personal-data.html', 'offer.html', 'user-agreement.html'],
    },
  },
});
