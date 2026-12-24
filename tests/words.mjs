// Every word Banner prints can be translated, in whole phrases, and lang/en.json lists them all: node tests/words.mjs
// --write puts lang/en.json right. It also sees that links home keep the reader's language.
import { readdirSync, readFileSync, writeFileSync } from 'node:fs';

const views = new URL('../views/', import.meta.url);
const list = new URL('../lang/en.json', import.meta.url);
const found = [];
const texts = new Set();
for (const file of readdirSync(views, { recursive: true }).filter((name) => name.endsWith('.blade.php'))) {
    let text = readFileSync(new URL(file.replaceAll('\\', '/'), views), 'utf8').replace(
        /\{\{--[\s\S]*?--\}\}/g,
        '',
    );
    for (const [, , said] of text.matchAll(/\b__\(\s*(['"])((?:\\.|(?!\1).)*)\1/g))
        texts.add(said.replace(/\\(.)/g, '$1'));
    for (const [call] of text.matchAll(/\b__\(\s*[^'"\s]\S*/g))
        found.push(`${file}: ${call} can't be listed; write the text in the view`);
    // $site->url is the default language's home. Only an address joined to it, for sharing, may use it.
    if (text.replace(/rtrim\(\$site->url/g, '').includes('$site->url'))
        found.push(`${file}: goes home with $site->url, not $language->home`);
    if (text.includes('number_format('))
        found.push(`${file}: writes a number the English way. Use Number::format with the locale`);
    text = text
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
// A piece of a sentence can't be translated: other languages put its words in another order.
for (const text of texts)
    if (/^\p{Ll}/u.test(text) && !/:[a-z]/.test(text))
        found.push(`"${text}" is a piece of a sentence. Write the whole of it, with a :place for each name`);
const whole =
    JSON.stringify(
        Object.fromEntries([...texts].sort((a, b) => a.localeCompare(b, 'en')).map((text) => [text, text])),
        null,
        4,
    ) + '\n';
if (process.argv.includes('--write')) writeFileSync(list, whole);
else if (readFileSync(list, 'utf8').replaceAll('\r\n', '\n') !== whole)
    found.push('lang/en.json is out of step. Run: node tests/words.mjs --write');
// A translation that loses a :place would lose a name or a number without a word.
const places = (text) => (text.match(/:[a-z]+/g) ?? []).sort().join(' ');
for (const file of readdirSync(new URL('./', list)).filter((name) => name.endsWith('.json')))
    for (const [text, said] of Object.entries(JSON.parse(readFileSync(new URL(file, list), 'utf8'))))
        if (places(text) !== places(said))
            found.push(`lang/${file}: "${said}" doesn't have the places of "${text}"`);
if (found.length) {
    console.error(found.join('\n'));
    process.exit(1);
}
console.log(
    `All ${texts.size} texts go through __() and are in lang/en.json, and every link home keeps the language.`,
);
