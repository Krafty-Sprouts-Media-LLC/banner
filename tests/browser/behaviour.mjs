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
await page.locator('.bar [data-open=search]').click();
ok('the search button opens the search panel', await open('search'));
ok('with the field ready to type in', await page.evaluate(() => document.activeElement?.name === 's'));
await page.keyboard.press('Escape');
ok('Escape closes it', !(await open('search')));

await page.setViewportSize({ width: 375, height: 800 });
await page.evaluate(() => scrollTo(0, 0));
await page.locator('[data-open=menu]').click();
ok('the menu button opens the menu', await open('menu'));
ok('which lists the sections', (await page.locator('#menu .menu-list a').count()) === 12);
await page.locator('#menu [data-close]').click();
ok('and Close closes it', !(await open('menu')));

// An article: the contents list follows the reader, the line fills, and Copy link copies.
const story = await chrome.page({
    viewport: { width: 1366, height: 800 },
    permissions: ['clipboard-read', 'clipboard-write'],
});
await story.goto(site + pages.list);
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

// With no script the same buttons are links to the sections and the search in the footer.
const plain = await chrome.page({ viewport: { width: 375, height: 800 }, javaScriptEnabled: false });
await plain.goto(site + pages.front);
for (const which of ['menu', 'search']) {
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
await chrome.close();
finish(chrome.errors);
