// Banner's build: node build.mjs. Takes comments and spare space out of the stylesheet and the script, names each
// file by its contents so browsers fetch a changed one, and writes the manifest Teme reads. No packages needed.
import { createHash } from 'node:crypto';
import { mkdirSync, readFileSync, readdirSync, unlinkSync, writeFileSync } from 'node:fs';

const out = new URL('./public/build/', import.meta.url),
    manifest = {},
    kept = new Set();
mkdirSync(new URL('assets/', out), { recursive: true });
const lighter = {
    css: (s) =>
        s
            .replace(/\/\*[\s\S]*?\*\//g, '')
            .replace(/\s+/g, ' ')
            .replace(/ ?([{};,]) ?/g, '$1')
            .replace(/;}/g, '}')
            .trim(),
    js: (s) =>
        s
            .replace(/^\s*\/\/.*$/gm, '')
            .replace(/\/\*[\s\S]*?\*\//g, '')
            .replace(/^\s+/gm, '')
            .trim(),
};
for (const [source, kind] of [
    ['assets/css/theme.css', 'css'],
    ['assets/js/theme.js', 'js'],
]) {
    const code =
        lighter[kind](readFileSync(new URL(source, import.meta.url), 'utf8').replace(/\r\n/g, '\n')) + '\n';
    const name = `theme-${createHash('sha256').update(code).digest('hex').slice(0, 8)}.${kind}`;
    writeFileSync(new URL(`assets/${name}`, out), code);
    kept.add(name);
    manifest[source] = { file: `assets/${name}`, src: source, isEntry: true };
    console.log(name, code.length, 'bytes');
}
for (const old of readdirSync(new URL('assets/', out)))
    if (/^theme-[0-9a-f]{8}\.(css|js)$/.test(old) && !kept.has(old))
        unlinkSync(new URL(`assets/${old}`, out));
writeFileSync(new URL('manifest.json', out), JSON.stringify(manifest, null, 2) + '\n');
