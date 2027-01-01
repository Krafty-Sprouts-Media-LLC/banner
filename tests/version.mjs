// The version is the same everywhere: node tests/version.mjs
// With a tag, as the release does it: node tests/version.mjs v1.2.3 > notes.md
// That also asks for a dated heading, and prints the version's changelog as the release's notes.
import { execFileSync } from 'node:child_process';
import { gzipSync } from 'node:zlib';
import { readdirSync, readFileSync } from 'node:fs';

const read = (path) => readFileSync(new URL(`../${path}`, import.meta.url), 'utf8').replace(/\r\n/g, '\n');
const problems = [];
const { version } = JSON.parse(read('teme-theme.json'));
const [, heading, rest] = read('CHANGELOG.md').match(/^## (.+)\n([\s\S]*?)(?=\n## |$(?![\s\S]))/m) ?? [];
if (!heading?.startsWith(`${version} - `))
    problems.push(`teme-theme.json says ${version}; the changelog starts at "${heading}".`);

// Teme reads the version of an uploaded ZIP from here.
const composer = JSON.parse(read('composer.json')).version;
if (composer !== version) problems.push(`teme-theme.json says ${version}; composer.json says ${composer}.`);

const tag = process.argv[2];
if (tag) {
    if (tag !== `v${version}`) problems.push(`The tag is ${tag}; teme-theme.json says ${version}.`);
    if (!/ - \d{2}\/\d{2}\/\d{4}$/.test(heading ?? ''))
        problems.push(`The changelog heading "${heading}" has no date.`);
}

// Teme's budgets for a theme, compressed.
const assets = new URL('../public/build/assets/', import.meta.url);
for (const [kind, most] of [
    ['css', 15],
    ['js', 20],
]) {
    const size = readdirSync(assets)
        .filter((name) => name.endsWith(`.${kind}`))
        .reduce((sum, name) => sum + gzipSync(readFileSync(new URL(name, assets))).length, 0);
    if (size > most * 1024)
        problems.push(`The ${kind} is ${(size / 1024).toFixed(1)} KB; the most is ${most} KB.`);
}

// This repository is public, so no picture of a site's own goes into it: only Banner's screenshots, which are made up.
const kept = execFileSync('git', ['ls-files'], { cwd: new URL('../', import.meta.url), encoding: 'utf8' });
for (const file of kept.split('\n'))
    if (/\.(png|jpe?g|webp|gif|avif|html?)$/i.test(file) && !file.startsWith('screenshots/'))
        problems.push(`${file} is in the repository. Only screenshots/ may hold pictures.`);

// Nor do working notes: plans, gaps and instructions stay on the computer they are written on.
for (const file of kept.split('\n'))
    if (/^(AGENTS|CLAUDE|PLAN|FINDINGS)\.md$|^docs\//.test(file))
        problems.push(`${file} is in the repository. Working notes stay out of it.`);

if (problems.length) {
    console.error(problems.join('\n'));
    process.exit(1);
}
console.log(tag ? rest.trim() : `${version}: the manifest, the changelog and the budgets agree.`);
