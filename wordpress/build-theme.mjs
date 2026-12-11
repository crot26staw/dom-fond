import { copyFile, mkdir, readFile, readdir, unlink, writeFile } from 'node:fs/promises';
import path from 'node:path';

const directory = 'wordpress/theme/dom-fond/build';

// Convert the original documents into native editor blocks for the first import.
// Only the text inside the document belongs in post_content.
function initialDocument(slug, html) {
  function paragraphs(markup) {
    return [...markup.matchAll(/<p>[\s\S]*?<\/p>/g)].map(([p]) => `<!-- wp:paragraph -->\n${p}\n<!-- /wp:paragraph -->`).join('\n\n');
  }
  if (slug !== 'privacy-policy') {
    const body = html.match(/<div class="legal-layout legal-layout-pending">([\s\S]*?)<\/div>/)?.[1];
    const content = paragraphs(body ?? '');
    if (!content) throw new Error(`Отсутствует текст документа ${slug}`);
    return content;
  }
  const sections = [...html.matchAll(/<section id="([\w-]+)" tabindex="-1">\s*<h2>([\s\S]*?)<\/h2>([\s\S]*?)<\/section>/g)];
  if (!sections.length) throw new Error('В политике конфиденциальности отсутствуют разделы');
  return sections.map(([, id, title, body]) => {
    const heading = `<!-- wp:heading -->\n<h2 class="wp-block-heading">${title}</h2>\n<!-- /wp:heading -->`;
    const group = JSON.stringify({ tagName: 'section', anchor: id });
    return `<!-- wp:group ${group} -->\n<section id="${id}" class="wp-block-group">${heading}\n\n${paragraphs(body)}</section>\n<!-- /wp:group -->`;
  }).join('\n\n');
}

// Vite may merge the four legal entries. The emitted heads list the final
// stylesheet order and all entry modules even when a page has no manifest key.
const entries = {};
const documents = {};
for (const filename of (await readdir(directory)).filter(name => name.endsWith('.html'))) {
  const file = path.join(directory, filename);
  const html = await readFile(file, 'utf8');
  const head = html.match(/<head>([\s\S]*?)<\/head>/i)?.[1];
  if (!head) throw new Error(`Отсутствует head в ${filename}`);
  const styles = [...head.matchAll(/<link rel="stylesheet"[^>]+href="\.\/(assets\/[^"]+)"/g)];
  const modules = [...head.matchAll(/<script type="module"[^>]+src="\.\/(assets\/[^"]+)"/g)];
  if (!styles.length || !modules.length) throw new Error(`Нет ресурсов Vite для ${filename}`);
  const slug = path.basename(filename, '.html');
  entries[slug] = { styles: styles.map(match => match[1]), modules: modules.map(match => match[1]) };
  if (slug !== 'index') documents[slug] = initialDocument(slug, html);
  await unlink(file);
}
await writeFile(path.join(directory, 'entries.json'), JSON.stringify(entries, null, 2));
await writeFile(path.join(directory, 'legal-defaults.json'), JSON.stringify(documents, null, 2));
const fontDirectory = 'src/assets/fonts';
const licenses = path.join(directory, 'licenses');
await mkdir(licenses, { recursive: true });
for (const name of (await readdir(fontDirectory)).filter(name => name.endsWith('-OFL.txt'))) {
  await copyFile(path.join(fontDirectory, name), path.join(licenses, name));
}
console.log(`Тема dom-fond собрана. Страниц: ${Object.keys(entries).length}.`);
