import { readFileSync, readdirSync } from 'node:fs';
import path from 'node:path';

// Register the exact source files used by the PHP templates and their initial
// field values. Rollup deduplicates files also referenced by HTML, CSS or JS.
export function themeAssets() {
  const references = new Map();
  return {
    name: 'wordpress-template-media',
    apply: (_, { command, mode }) => command === 'build' && mode === 'wordpress',
    buildStart() {
      const directory = 'wordpress/theme/dom-fond/blocks';
      for (const file of readdirSync(directory).filter(name => name.endsWith('.php'))) {
        const template = readFileSync(path.join(directory, file), 'utf8');
        for (const [, source] of template.matchAll(/['"]((?:src\/assets\/)?[\w.-]+\.(?:webp|svg|png|jpe?g|mp4|mp3))['"]/gi)) {
          if (references.has(source)) continue;
          references.set(source, this.emitFile({
            type: 'asset', name: path.basename(source), originalFileName: source, source: readFileSync(source),
          }));
        }
      }
    },
    generateBundle() {
      const files = Object.fromEntries([...references].map(([source, ref]) => [source, this.getFileName(ref)]));
      this.emitFile({ type: 'asset', fileName: 'theme-media.json', source: JSON.stringify(files, null, 2) });
    },
  };
}
