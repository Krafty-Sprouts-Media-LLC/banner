// What the browser checks share: where things are, the pages they look at, and a browser that reads saved copies of them.
import { existsSync, readFileSync, statSync } from 'node:fs';
import { createRequire } from 'node:module';
import { homedir } from 'node:os';
import { join, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

export const theme = fileURLToPath(new URL('../../', import.meta.url));
export const root = resolve(process.env.TEME_ROOT ?? join(theme, '../../..'));
export const saved = join(theme, 'tests/browser/.saved');
export const port = Number(process.env.BANNER_PORT ?? 8311);
export const site = `http://127.0.0.1:${port}`;
const herd = join(homedir(), '.config/herd/bin/php84/php.exe');
export const php = process.env.PHP_BIN ?? (existsSync(herd) ? herd : 'php');

// What differs from site to site, in site.local.json beside this file, which isn't in the repository:
// a writer with stories, by the last part of their page's address.
const local = new URL('site.local.json', import.meta.url);
export const { writer = 'admin' } = existsSync(local) ? JSON.parse(readFileSync(local, 'utf8')) : {};

// Real pages of the site. The words after a ? are switches preview.php reads: fill puts made-up cards and ads in every
// place, bare takes the menus away, edge gives the awkward cases, sections=N gives that many sections, counts=1,2 sets how
// many stories each front page section has, few and none leave a site with three stories and with none, and posts makes it
// a posts page. On a list, fill also gives it a parent, children, a description and choices of order.
// off turns every setting the other way, with a logo and a brand colour, and long makes every text of Banner's 40% longer.
export const pages = {
    front: '/',
    article:
        '/register-to-attend-famsagas-week-long-health-conference-towards-sustainable-development-18th-24th-november/',
    list: '/the-15-most-popular-vegan-protein-sources/',
    comments: '/gotv-error-codes/',
    closed: '/10-best-shoulder-braces-for-pain-and-reasons-why-you-might-need-them/',
    noPicture: '/how-to-waterproof-hiking-boots-leather-gore-tex-and-synthetic-methods-that-work/',
    page: '/about/',
    filled: '/the-15-most-popular-vegan-protein-sources/?fill',
    frontEdge: '/?edge',
    articleEdge: '/the-15-most-popular-vegan-protein-sources/?edge',
    frontYellow: '/?yellow',
    yellow: '/the-15-most-popular-vegan-protein-sources/?fill&yellow',
    // Every section colour, in pairs of an article and a list, for the contrast of their words.
    teal: '/gotv-error-codes/?tone=teal',
    sky: '/gotv-error-codes/?tone=sky',
    brown: '/category/dogs/?tone=brown',
    violet: '/gotv-error-codes/?tone=violet',
    orange: '/gotv-error-codes/?tone=orange',
    blue: '/category/dogs/?tone=blue',
    gold: '/gotv-error-codes/?tone=gold',
    lime: '/?fill&tone=lime',
    pink: '/gotv-error-codes/?tone=pink',
    forest: '/?fill&tone=forest',
    crimson: '/gotv-error-codes/?tone=crimson',
    grey: '/category/dogs/?tone=grey',
    bare: '/?bare',
    social: '/?bare&social',
    menuFirst: '/?social',
    topLinks: '/?top',
    owner: '/?owner',
    writers: '/_teme/comments/pending?show=writers',
    writersLong: '/_teme/comments/pending?show=writers&long',
    sections3: '/?sections=3',
    sections7: '/?sections=7',
    sections25: '/?sections=25',
    page2: '/page/2/',
    page4: '/page/4/',
    page300: '/page/300/',
    frontFilled: '/?fill',
    counts: '/?fill&counts=1,2,6,7,8,11',
    few: '/?few',
    none: '/?none',
    noneFilled: '/?fill&none',
    posts: '/?posts',
    category: '/category/dogs/',
    category2: '/category/dogs/page/2/',
    tag: '/tag/condition/',
    tagEmpty: '/tag/festive/',
    date: '/2020/03/',
    writer: `/author/${writer}/`,
    listFilled: '/category/dogs/?fill',
    listPictured: '/category/dogs/?pictured',
    listLater: '/category/dogs/page/2/?fill',
    listShort:'/category/dogs/?pictured=5',
    writerPictured: `/author/${writer}/?pictured`,
    searchLater: '/page/2/?s=fear',
    listOne: '/category/health/?one',
    writerFilled: `/author/${writer}/?fill`,
    search: '/?s=fear',
    searchNone: '/?s=zzqqxx%3Cb%3E',
    searchKind: '/?s=dishabiliophobia&section=page',
    searchBlank: '/?s=',
    missing: '/no-such-page/',
    reply: '/_teme/comment/01erd614b8000000nfce30stj5/reply',
    refused: '/_teme/comments/pending?show=refused',
    waiting: '/_teme/comments/pending?show=waiting',
    older: '/_teme/comments/pending?show=older',
    locked: '/_teme/comments/pending?show=locked',
    wrong: '/_teme/comments/pending?show=wrong',
    broken: '/_teme/comments/pending?show=broken',
    busy: '/_teme/comments/pending?show=busy',
    off: '/the-15-most-popular-vegan-protein-sources/?off',
    longFront: '/?fill&long',
    longArticle: '/the-15-most-popular-vegan-protein-sources/?fill&long',
    longComments: '/gotv-error-codes/?long',
    longList: '/category/dogs/?fill&long',
    longSearch: '/?s=fear&long',
    longNone: '/?s=zzqqxx&long',
    longLost: '/no-such-page/?long',
    longOlder: '/_teme/comments/pending?show=older&long',
    longBusy: '/_teme/comments/pending?show=busy&long',
    // The sweep turns these right to left.
    rtlFront: '/?fill&turned',
    rtlReply: '/_teme/comments/pending?show=refused&turned',
    rtlList: '/category/dogs/?fill&turned',
    rtl: '/the-15-most-popular-vegan-protein-sources/?turned',
};
const byAddress = Object.fromEntries(Object.entries(pages).map(([name, path]) => [path, name]));

/** The file behind an address, so a picture or a stylesheet doesn't cost a whole request to Teme, or null. */
function onDisk(path) {
    if (path.includes('..') || path.endsWith('/')) return null;
    const places = [
        ['/themes/banner/', join(theme, 'public')],
        ['/storage/', join(root, 'storage/app/public')],
        ['/', join(root, 'public')],
    ];
    const [prefix, folder] = places.find(([start]) => path.startsWith(start));
    const file = join(folder, path.slice(prefix.length));
    return !file.endsWith('.php') && existsSync(file) && statSync(file).isFile() ? file : null;
}

/** Starts Chrome. Playwright comes from Teme's own node_modules, so Banner needs no packages. */
export async function browser() {
    const { chromium } = createRequire(join(root, 'package.json'))('playwright');
    const chrome = await chromium.launch({ channel: 'chrome' });
    const errors = [];
    return {
        errors,
        close: () => chrome.close(),
        /** A page that gets what is in `pages` as its saved copy, and files from the disk. The rest is asked of the preview. */
        async page(options = {}) {
            const context = await chrome.newContext({
                viewport: { width: 1536, height: 742 },
                reducedMotion: 'reduce',
                ...options,
            });
            context.setDefaultNavigationTimeout(90_000);
            await context.route(
                (url) => url.origin === site,
                (route) => {
                    const url = new URL(route.request().url());
                    const name = byAddress[url.pathname + url.search];
                    if (name !== undefined)
                        return route.fulfill({
                            contentType: 'text/html; charset=utf-8',
                            body: readFileSync(join(saved, `${name}.html`)),
                        });
                    const file = onDisk(decodeURIComponent(url.pathname));
                    return file ? route.fulfill({ path: file }) : route.continue();
                },
            );
            const page = await context.newPage();
            page.on('pageerror', (error) => errors.push(error.message));
            return page;
        },
    };
}

/** Counts passes and failures; finish() ends the process with the answer. */
export function report() {
    let failed = 0;
    return {
        ok(what, passed, got) {
            if (!passed) failed++;
            console.log(
                passed ? 'pass' : 'FAIL',
                what,
                passed || got === undefined ? '' : JSON.stringify(got).slice(0, 500),
            );
        },
        finish(errors = []) {
            errors.slice(0, 5).forEach((message) => console.log('FAIL script error:', message));
            process.exitCode = failed + errors.length > 0 ? 1 : 0;
        },
    };
}

export const noSideScroll = (page) => page.evaluate(() => document.documentElement.scrollWidth <= innerWidth);
/** The first one on show, or null. */
export const box = (page, selector) =>
    page.evaluate((q) => {
        const e = [...document.querySelectorAll(q)].find((x) => x.checkVisibility());
        return e ? e.getBoundingClientRect().toJSON() : null;
    }, selector);
