// What the script adds: the panels, the bar that keeps the name in view, copying a link, and the marks for a reader's place.
import { browser, pages, report, site } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();

const page = await chrome.page({ viewport: { width: 1366, height: 800 } });
await page.goto(site + pages.front);
const open = (id) => page.evaluate((i) => document.getElementById(i)?.open === true, id);
ok('the bar holds no name at the top of the page', !(await page.locator('.bar-name').isVisible()));
await page.evaluate(() => scrollTo(0, 900));
const soon = (q) =>
    page
        .locator(q)
        .first()
        .waitFor({ timeout: 8000 })
        .then(
            () => true,
            () => false,
        );
ok('and shows it once the header has gone', await soon('.bar-name'));
await page.locator('.bar [data-open=banner-search]').click();
ok('the search button opens the search panel', await open('banner-search'));
ok('with the field ready to type in', await page.evaluate(() => document.activeElement?.name === 's'));
await page.keyboard.press('Escape');
ok('Escape closes it', !(await open('banner-search')));

await page.setViewportSize({ width: 375, height: 800 });
await page.evaluate(() => scrollTo(0, 0));
await page.locator('[data-open=banner-menu]').click();
ok('the menu button opens the menu', await open('banner-menu'));
ok('which lists the sections', (await page.locator('#banner-menu .menu-list a').count()) === 12);
await page.locator('#banner-menu [data-close]').click();
ok('and Close closes it', !(await open('banner-menu')));

// An article with the card "In this article" beside it: the list follows the reader, the line fills, and Copy link copies.
const story = await chrome.page({
    viewport: { width: 1366, height: 800 },
    permissions: ['clipboard-read', 'clipboard-write'],
});
await story.goto(site + pages.filled);
await story.evaluate(() => {
    const h = document.querySelectorAll('.prose h2')[2];
    scrollTo(0, h.getBoundingClientRect().top + scrollY - 100);
});
const marked = await story
    .waitForFunction(
        () =>
            document.querySelector('.contents .here')?.hash.slice(1) ===
            document.querySelectorAll('.prose h2')[2].id,
        null,
        { timeout: 8000 },
    )
    .then(
        () => true,
        () => false,
    );
ok('the contents list marks the part being read', marked);
const filled = await story.evaluate(() =>
    Number.parseFloat(document.querySelector('.progress i').style.scale),
);
ok('the line shows how far', filled > 0 && filled < 1, filled);
const copy = story.locator('.share-end [data-copy]').first();
await copy.click();
ok(
    'Copy link copies the address',
    (await story.evaluate(() => navigator.clipboard.readText())) === site + pages.list,
    await story.evaluate(() => navigator.clipboard.readText()),
);
ok('and says so', (await copy.textContent()).includes('Copied'));
await story.evaluate(() => navigator.clipboard.writeText('something else'));
await story.locator('.copy-row button').click();
ok(
    'Copy beside the address copies it',
    (await story.evaluate(() => navigator.clipboard.readText())) ===
        (await story.locator('.copy-row input').inputValue()),
    await story.evaluate(() => navigator.clipboard.readText()),
);

// With no script the same buttons are links to the sections and the search in the footer.
const plain = await chrome.page({ viewport: { width: 375, height: 800 }, javaScriptEnabled: false });
await plain.goto(site + pages.front);
for (const which of ['banner-menu', 'banner-search']) {
    const target = await plain.locator(`.bar [data-open=${which}]`).getAttribute('href');
    ok(
        `with no script the ${which} button leads somewhere on the page`,
        target?.startsWith('#') && (await plain.locator(target).count()) === 1,
        target,
    );
}
await plain.goto(site + pages.list);
ok(
    'with no script an article has no Copy button that does nothing',
    (await plain.locator('[data-copy]:visible').count()) === 0,
);

// Faults a reader met in stage 1, each kept from coming back.
const again = await chrome.page({ viewport: { width: 1366, height: 800 }, permissions: ['clipboard-write'] });
await again.goto(site + pages.list);
const drawn = await again.evaluate(async () => {
    const prose = document.querySelector('.prose');
    prose.insertAdjacentHTML(
        'afterbegin',
        '<h2 id="search">Search</h2><h2 id="menu">Menu</h2><ol id="t-ol"><li>One</li></ol>',
    );
    const name = document.querySelector('.foot .name a');
    name.innerHTML = `<img id="t-logo" width="1200" height="200" src="data:image/svg+xml,${encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="200"/>')}">`;
    await document.querySelector('#t-logo').decode();
    const logo = document.querySelector('#t-logo').getBoundingClientRect();
    return {
        list: getComputedStyle(document.querySelector('#t-ol')).listStyleType,
        ratio: logo.width / logo.height,
    };
});
ok('a numbered list in an article has its numbers', drawn.list === 'decimal', drawn.list);
ok('a wide logo keeps its shape', Math.abs(drawn.ratio - 6) < 0.1, drawn.ratio);
await again.evaluate(() => scrollTo(0, 900));
for (const which of ['menu', 'search']) {
    await again.evaluate((w) => document.querySelector(`.bar [data-open$=${w}]`).click(), which);
    ok(
        `an article heading called ${which} doesn't break the ${which} button`,
        (await again.locator('dialog[open]').count()) === 1,
    );
    await again.evaluate(() => document.querySelector('dialog[open]')?.close());
}
const twice = again.locator('.share-end [data-copy]').first();
await twice.click();
await twice.click();
await again.waitForTimeout(4700);
const after = (await twice.textContent()).trim();
ok('Copy link pressed twice still goes back to its own words', after === 'Copy link', after);
// Core's script heads the form with the words of the Reply link that was pressed.
const talk = await chrome.page({ viewport: { width: 1366, height: 800 } });
await talk.goto(site + pages.comments);
const link = talk.locator('[data-teme-reply]').first();
const who = await talk.locator('.c-comment:has([data-teme-reply]) .c-name').first().textContent();
await link.click();
await talk
    .waitForFunction(() => /^Reply/.test(document.querySelector('#respond-h')?.textContent.trim()), null, {
        timeout: 8000,
    })
    .catch(() => {});
const headed = (await talk.locator('#respond-h').textContent()).trim();
ok('pressing Reply heads the form with whom it answers', headed === `Reply to ${who.trim()}`, headed);
const http = await chrome.page({ viewport: { width: 1366, height: 800 } });
await http.addInitScript(() => Object.defineProperty(Navigator.prototype, 'clipboard', { value: undefined }));
await http.goto(site + pages.list);
ok(
    'where the browser can’t copy there is no Copy button',
    (await http.locator('[data-copy]:visible').count()) === 0,
);
// A dark brand colour: words stay readable on it, and it is lightened on the dark blocks.
const dark = await chrome.page({ viewport: { width: 1366, height: 800 } });
await dark.goto(site + pages.filled);
await dark.evaluate(() => {
    document.documentElement.style.setProperty('--teme-accent', '#1b2a6b');
    document.documentElement.style.setProperty('--teme-on-accent', '#ffffff');
});
const light = (rgb) => {
    const [r, g, b] = rgb.map((v) => ((v /= 255) <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4));
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
};
const contrast = (a, b) => (Math.max(light(a), light(b)) + 0.05) / (Math.min(light(a), light(b)) + 0.05);
const colours = (selector) =>
    dark.evaluate((q) => {
        const px = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
        const rgb = (colour) => {
            px.clearRect(0, 0, 1, 1);
            px.fillStyle = colour;
            px.fillRect(0, 0, 1, 1);
            return [...px.getImageData(0, 0, 1, 1).data];
        };
        const e = document.querySelector(q);
        let behind = e;
        while (behind.parentElement && rgb(getComputedStyle(behind).backgroundColor)[3] === 0)
            behind = behind.parentElement;
        return [
            rgb(getComputedStyle(e).color).slice(0, 3),
            rgb(getComputedStyle(behind).backgroundColor).slice(0, 3),
        ];
    }, selector);
for (const q of ['.foot .col h2', '.band .hed']) {
    const [a, b] = await colours(q);
    ok(`with a dark brand colour ${q} is readable`, contrast(a, b) >= 4.5, contrast(a, b));
}
await dark.locator('.writer .button').first().hover();
await dark.waitForTimeout(300);
const [words, under] = await colours('.writer .button');
ok('and so is a button under the pointer', contrast(words, under) >= 4.5, contrast(words, under));
await chrome.close();
finish(chrome.errors);
