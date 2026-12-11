import { createHash } from 'node:crypto';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import pxToRem from 'postcss-pxtorem';
import { themeAssets } from './wordpress/theme-assets.mjs';

const sourceDirectory = fileURLToPath(new URL('./src/', import.meta.url));
const partialsDirectory = fileURLToPath(new URL('./src/partials/', import.meta.url));

export default defineConfig({
  base: './',
  server: {
    fs: {
      // Supplying deny replaces Vite's defaults. Keep its credentials and VCS exclusions.
      deny: ['.env', '.env.*', '*.{crt,pem,key,p12,pfx,cer,der}', '.npmrc', '.yarnrc.yml',
        '**/.git/**', '**/wordpress/**', '*.sql', '*.sql.*', '*.bak', '*.log'],
    },
  },
  plugins: [themeAssets(), {
    name: 'shared-page-markup',
    transformIndexHtml: {
      order: 'pre',
      handler(html, { filename }) {
        const home = filename.endsWith('/index.html') ? '' : './index.html';
        return html.replace(/<!-- include:(header|footer|dialogs) -->/g, (_, name) => {
          return readFileSync(partialsDirectory + name + '.html', 'utf8').replaceAll('{{home}}', home);
        });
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
    apply: (_, { command, mode }) => command === 'build' && mode !== 'wordpress',
    generateBundle: {
      order: 'post',
      handler(_, bundle) {
        const pages = Object.keys(bundle).filter(name => name.endsWith('.html')).sort();
        const check = readFileSync(new URL('./src/check-site-version.js', import.meta.url), 'utf8');
        // Inline so even cached HTML pointing at removed JS chunks can recover.
        const inline = '\n' + check;
        const digest = createHash('sha256').update(inline).digest('base64');
        const policy = [
          "default-src 'self'", "base-uri 'none'", "object-src 'none'", "frame-src 'none'",
          "form-action 'none'", `script-src 'self' 'sha256-${digest}'`,
          "style-src 'self' 'unsafe-inline'", "img-src 'self' data:", "font-src 'self' data:",
        ].join('; ');
        // Include policy changes as well as Vite's content hashes in the page revision.
        const hash = createHash('sha256').update(policy);
        for (const name of pages) hash.update(name).update(bundle[name].source);
        const version = hash.digest('hex').slice(0, 16);
        this.emitFile({ type: 'asset', fileName: 'site-version.txt', source: version });

        const script = `<script data-site-version="${version}">${inline}</script>`;
        for (const name of pages) {
          bundle[name].source = bundle[name].source
            .replace('<head>', `<head>\n    <meta http-equiv="Content-Security-Policy" content="${policy}">`)
            .replace('</head>', () => `${script}\n  </head>`);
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
