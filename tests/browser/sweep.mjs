// Every page Banner draws, at three widths: what must hold wherever a reader lands.
import { browser, pages, report, site } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();
const asked = new Set();
page.on('request', (r) => asked.add(new URL(r.url()).origin));
for (const [name, path] of Object.entries(pages)) {
    await page.goto(site + path);
    if (name === 'rtl') await page.evaluate(() => (document.documentElement.dir = 'rtl'));
    await page.evaluate(() => document.fonts.ready);
    for (const width of [375, 768, 1366]) {
        await page.setViewportSize({ width, height: 800 });
        await page.waitForTimeout(80);
        const problems = await page.evaluate(look, width);
        ok(`${name} at ${width}`, problems.length === 0, problems);
    }
}
ok(
    'nothing loads from another site',
    [...asked].every((o) => o === site || o === 'null'),
    [...asked],
);
await chrome.close();
finish(chrome.errors);

function look(width) {
    const out = [];
    const all = (q) => [...document.querySelectorAll(q)];
    const root = document.documentElement;
    if (all('h1').length !== 1) out.push(`${all('h1').length} h1`);
    if (root.scrollWidth > root.clientWidth) out.push(`scrolls sideways: ${root.scrollWidth} > ${width}`);
    if (!all('link[rel=stylesheet][href*="/themes/banner/"]').length) out.push('not drawn by Banner');
    for (const face of [
        '800 20px "Sofia Sans Condensed"',
        '400 20px "Sofia Sans"',
        '400 20px "Source Serif 4"',
        '900 20px "Sofia Sans Extra Condensed"',
    ])
        if (![...document.fonts].some((f) => f.family.replace(/["']/g, '') === face.split('"')[1]))
            out.push(`no face ${face}`);
    if (getComputedStyle(document.body).marginTop !== '0px') out.push('the base styles are missing');
    return out;
}
