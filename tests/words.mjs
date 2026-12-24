// Every word Banner prints can be translated, and its links home keep the reader's language: node tests/words.mjs
// It reads the views and names any words between tags, or in a label or a placeholder, that don't go through __().
import { readdirSync, readFileSync } from 'node:fs';

const views = new URL('../views/', import.meta.url);
const found = [];
for (const file of readdirSync(views, { recursive: true }).filter((name) => name.endsWith('.blade.php'))) {
    let text = readFileSync(new URL(file.replaceAll('\\', '/'), views), 'utf8');
    // $site->url is the default language's home. Only an address joined to it, for sharing, may use it.
    if (text.replace(/rtrim\(\$site->url/g, '').includes('$site->url'))
        found.push(`${file}: goes home with $site->url, not $language->home`);
    text = text
        .replace(/\{\{--[\s\S]*?--\}\}/g, '')
        .replace(/\s:[\w-]+="[^"]*"/g, '')
        .replace(/@php\n[\s\S]*?@endphp/g, '')
        .replace(/\{\{[\s\S]*?\}\}|\{!![\s\S]*?!!\}/g, '');
    // Directives with their brackets, which may hold brackets of their own.
    for (let at = text.search(/@\w+\s?\(/); at !== -1; at = text.search(/@\w+\s?\(/)) {
        let depth = 0;
        let end = text.indexOf('(', at);
        do {
            depth += { '(': 1, ')': -1 }[text[end]] ?? 0;
            end++;
        } while (depth > 0 && end < text.length);
        text = text.slice(0, at) + text.slice(end);
    }
    text = text.replace(/@\w+/g, '');
    for (const [, words] of text.matchAll(/\b(?:aria-label|placeholder|title|alt)="([^"]*\p{L}{2,}[^"]*)"/gu))
        found.push(`${file}: "${words}"`);
    for (const words of text.replace(/<[^>]*>/g, '\n').split('\n'))
        if (/\p{L}{2,}/u.test(words)) found.push(`${file}: ${words.trim()}`);
}
if (found.length) {
    console.error(found.join('\n'));
    process.exit(1);
}
console.log('Every word goes through __(), and every link home keeps the language.');
