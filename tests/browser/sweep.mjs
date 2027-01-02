// Every page Banner draws, at three widths: what must hold wherever a reader lands.
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { browser, pages, report, site, theme } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const words = Object.keys(JSON.parse(readFileSync(join(theme, 'lang/en.json'), 'utf8'))).filter(
    (text) => !/:[a-z]/.test(text),
);
const asked = new Set();
const waiting = Object.entries(pages);
// Three tabs share the pages between them.
await Promise.all(
    [1, 2, 3].map(async () => {
        const page = await chrome.page();
        page.on('request', (r) => asked.add(new URL(r.url()).origin));
        for (let next = waiting.shift(); next; next = waiting.shift()) {
            const [name, path] = next;
            await page.goto(site + path);
            if (name.startsWith('rtl')) await page.evaluate(() => (document.documentElement.dir = 'rtl'));
            await page.evaluate(() => document.fonts.ready);
            for (const width of [375, 768, 1366]) {
                await page.setViewportSize({ width, height: 800 });
                await page.waitForTimeout(80);
                const problems = await page.evaluate(look, [width, words]);
                ok(`${name} at ${width}`, problems.length === 0, problems);
            }
        }
    }),
);
ok(
    'nothing loads from another site',
    // Teme's own scripts come from its development server while someone on this computer runs it.
    [...asked].every((o) => o === site || o === 'null' || o === 'http://localhost:5173'),
    [...asked],
);
// Page 2 goes on from page 1: nothing shown again.
const both = await chrome.page();
const stories = async (path) => {
    await both.goto(site + path);
    return both.evaluate(() => [...document.querySelectorAll('.latest-page .hed a')].map((a) => a.href));
};
const first = await stories(pages.front);
const again = (await stories(pages.page2)).filter((href) => first.includes(href));
ok('page 2 repeats nothing from page 1', first.length > 6 && again.length === 0, [first.length, ...again]);
await chrome.close();
finish(chrome.errors);

function look([width, words]) {
    const out = [];
    const all = (q) => [...document.querySelectorAll(q)];
    const root = document.documentElement;
    // The preview can't tell Teme it draws a posts page, so that one has the home page's heading too.
    const postsPage = location.search === '?posts';
    if (all('h1').length !== (postsPage ? 2 : 1)) out.push(`${all('h1').length} h1`);
    const ids = all('[id]').map((e) => e.id);
    const twice = new Set(ids.filter((id, i) => ids.indexOf(id) !== i));
    if (twice.size) out.push(`the same id twice: ${[...twice].slice(0, 3).join(', ')}`);
    if (!all('h1').some((e) => e.checkVisibility())) out.push('the h1 is hidden');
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

    // Headlines: the size follows the title, and none takes too many lines. The edge pages hold titles made to be too long.
    const lines = (e) => {
        const tops = new Set();
        const words = document.createTreeWalker(e, NodeFilter.SHOW_TEXT);
        for (let node = words.nextNode(); node; node = words.nextNode()) {
            if (!node.data.trim()) continue;
            const range = document.createRange();
            range.selectNodeContents(node);
            for (const r of range.getClientRects()) if (r.width > 1) tops.add(Math.round(r.top));
        }
        return tops.size;
    };
    const shown = (q) => all(q).filter((e) => e.checkVisibility());
    // Colours: every word can be read on what is behind it, whichever section's colours the page wears.
    const pen = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const rgba = (colour) => {
        pen.clearRect(0, 0, 1, 1);
        pen.fillStyle = colour;
        pen.fillRect(0, 0, 1, 1);
        return [...pen.getImageData(0, 0, 1, 1).data];
    };
    const light = (colour) => {
        const [r, g, b] = rgba(colour).map((v) => (v / 255 <= 0.04045 ? v / 3294.6 : ((v / 255 + 0.055) / 1.055) ** 2.4));
        return 0.2126 * r + 0.7152 * g + 0.0722 * b;
    };
    const contrast = (e) => {
        let behind = e;
        while (behind && rgba(getComputedStyle(behind).backgroundColor)[3] < 250) behind = behind.parentElement;
        const two = [light(getComputedStyle(e).color), behind ? light(getComputedStyle(behind).backgroundColor) : 1];
        return (Math.max(...two) + 0.05) / (Math.min(...two) + 0.05);
    };
    if (location.search.includes('tone=') || location.search.includes('yellow') || location.pathname === '/')
        for (const e of shown('body *')) {
            // A plugin's own colours, such as a network's on its share button, aren't Banner's to choose.
            if (e.closest('.sharely') || ![...e.childNodes].some((n) => n.nodeType === 3 && n.data.trim())) continue;
            const { fontSize, fontWeight } = getComputedStyle(e);
            const large = parseFloat(fontSize) >= 24 || (parseFloat(fontSize) >= 18.66 && fontWeight >= 700);
            if (contrast(e) < (large ? 3 : 4.5))
                out.push(`hard to read, ${contrast(e).toFixed(1)}: ${e.textContent.trim().slice(0, 24)}`);
        }
    const worn = (e) => /tone-(\w+)/.exec(e?.className ?? '')?.[1] ?? null;
    const plain = location.search.includes('yellow') || location.search === '?off';
    if ((worn(document.querySelector('.page')) === null) !== plain) out.push('the wrong colour scheme');
    const own = all('.own .block');
    if (own.some((e, i) => i > 0 && !plain && !location.search.includes('tone=') && worn(e) === worn(own[i - 1])))
        out.push('two sections side by side in one colour');
    if (location.search === '' && location.pathname === '/' && own.length !== 6)
        out.push(`${own.length} sections, not 6`);
    const links = all('.cover .hed a, .also .hed a, .first .hed a, .own .hed a, .rows .hed a').map((a) => a.href);
    if (location.search === '' && new Set(links).size !== links.length) out.push('a section repeats a story');
    for (const hed of shown('.hed')) {
        const words = hed.textContent.trim();
        const n = [...words].length;
        const fit = n <= 45 ? 's' : n <= 80 ? 'm' : n <= 108 ? 'l' : 'xl';
        if (hed.dataset.fit !== fit)
            out.push(`${n} letters set as ${hed.dataset.fit}: ${words.slice(0, 30)}`);
        if (n <= 130 && !location.search.includes('edge') && lines(hed) > (width < 900 ? 5 : 4))
            out.push(`${lines(hed)} lines: ${words.slice(0, 40)}`);
        if (hed.scrollWidth > hed.clientWidth + 1) out.push(`runs out of its card: ${words.slice(0, 30)}`);
    }
    // The frame: header, bar, footer and places for ads.
    for (const q of location.search === '?off' ? [] : ['.head .name', '.bar-name', '.foot .name'])
        for (const e of shown(q)) if (lines(e) !== 1) out.push(`${q} is on ${lines(e)} lines`);
    if (!shown('.bar').length) out.push('no bar');
    if (!shown('.foot').length) out.push('no footer');
    for (const e of shown('.foot .follow span, .head .quick a'))
        if (!getComputedStyle(e).fontFamily.includes('Sofia Sans'))
            out.push(`small words in ${getComputedStyle(e).fontFamily.slice(0, 20)}`);
    const bare = location.search === '?bare';
    const filled = new URLSearchParams(location.search).has('fill');
    if (bare && all('.bar nav a, .foot nav').length) out.push('menus drawn with none chosen');
    // The Top links menu, or the footer's first three in its place; on phones they join the footer's, each once.
    const named = (q) => [...document.querySelectorAll(q)].map((a) => a.textContent.trim()).join(', ');
    const top = location.search === '?top';
    if (!bare && location.search !== '?bare&social' && document.querySelector('.head')) {
        const want = top ? 'Write for us, Contact, Newsletter, Advertise' : 'About, Contact, Privacy policy';
        if (named('.quick a') !== want) out.push(`the top links are ${named('.quick a')}`);
    }
    if (top && named('.menu-site a') !== 'Write for us, Newsletter, Advertise, About, Contact, Privacy policy, Terms of use')
        out.push(`the phone menu has ${named('.menu-site a')}`);
    // The sister sites open from the top of the page, under the publisher's name or, with none, Our publications.
    const line = document.querySelector('.head details.publisher summary')?.textContent.trim();
    if (['', '?top', '?fill'].includes(location.search) && document.querySelector('.head')) {
        const want = filled ? 'An Example Media publication' : 'Our publications';
        if (line !== want || all('.head .publisher li a').length !== 3) out.push(`the publisher line says ${line}`);
    }
    // Page numbers: on phones the buttons fill a line and the numbers fill the one under it. Elsewhere, as before.
    for (const nav of shown('.pages')) {
        const box = nav.querySelector('ol').getBoundingClientRect();
        const rects = (q) => [...nav.querySelectorAll(q)].filter((e) => e.checkVisibility()).map((e) => e.getBoundingClientRect());
        const turns = rects('.turn');
        const numbers = rects('li > :is(a, span):not(.turn)');
        const fills = (row) => Math.abs(row[0].left - box.left) < 2 && Math.abs(row.at(-1).right - box.right) < 2;
        const level = (row) => new Set(row.map((r) => Math.round(r.top))).size === 1;
        if (width === 375 && getComputedStyle(document.documentElement).direction === 'ltr') {
            if (turns.length && (!level(turns) || !fills(turns))) out.push('the page buttons don’t fill their line');
            if (numbers.length && (!level(numbers) || !fills(numbers))) out.push('the page numbers don’t fill one line');
            if (turns.length && numbers.length && numbers[0].top < turns[0].bottom) out.push('the page numbers aren’t under the buttons');
            if (numbers.length > 7) out.push(`${numbers.length} page numbers on a phone`);
            if (rects('li > :is(a, span):not(.turn, .gap)').some((r) => r.width < 44 || r.height < 44)) out.push('a page number too small for a thumb');
        }
        if (width >= 768 && !/long/.test(location.search) && turns.length && numbers.length && turns[0].top !== numbers[0].top) out.push('the page buttons left the numbers’ line');
        const said = [...nav.querySelectorAll('li > :is(a, span):not(.turn)')].filter((e) => e.checkVisibility()).map((e) => (e.matches('.gap') ? '…' : Number(e.lastElementChild.textContent.replace(/\D/g, ''))));
        if (said.some((n, i) => i && n !== '…' && said[i - 1] !== '…' && n !== said[i - 1] + 1)) out.push(`page numbers missing with no gap: ${said.join(' ')}`);
    }
    // With Banner's own box empty, the publisher is the one Teme's settings name.
    if (location.search === '?owner') {
        if (line !== 'An Example Group publication') out.push(`with an owner named, the publisher line says ${line}`);
        if (!document.querySelector('.foot .base p').textContent.includes('Example Group'))
            out.push('the copyright line leaves out the owner');
    }
    const question = document.querySelector('.foot .seek h2')?.textContent.trim();
    if (question && !/long/.test(location.search)) {
        const want = filled ? 'Looking for a made-up animal?' : 'Looking for something?';
        if (question !== want) out.push(`the footer asks "${question}"`);
    }
    if (all('.cover .meta br').length) out.push('the large article’s date is on a line of its own');
    if (location.pathname === '/' && /^(\?fill|\?top)?$/.test(location.search)) {
        const said = document.querySelector('.latest > header p')?.textContent.trim() ?? '';
        if (!/^[\d,]+ articles$/.test(said)) out.push(`beside Latest it says "${said}"`);
    }
    if (/show=writers/.test(location.search)) {
        const boxes = shown('.people > li');
        if (boxes.length < 2) out.push(`${boxes.length} writers`);
        const columns = new Set(boxes.map((e) => Math.round(e.getBoundingClientRect().left))).size;
        const want = Math.min(boxes.length, width === 1366 ? 3 : width === 768 ? 2 : 1);
        if (columns !== want) out.push(`writers in ${columns} columns, not ${want}`);
        if (boxes.some((e) => !/\d/.test(e.querySelector('small:last-child')?.textContent ?? ''))) out.push('a writer with no count');
        const bio = boxes[0].querySelector('p');
        if (!bio || bio.clientHeight > 5.5 * Number.parseFloat(getComputedStyle(bio).lineHeight)) out.push('a long bio isn’t cut short');
        const feet = boxes.slice(0, 2).map((e) => Math.round(e.querySelector('.reach')?.getBoundingClientRect().bottom ?? 0));
        if (!feet[0] || (width >= 768 && feet[0] !== feet[1])) out.push(`writers’ links end at ${feet.join(' and ')}`);
        if (!document.querySelector('.list-head .intro')?.textContent.includes('made-up people'))
            out.push('the page’s own words are missing');
    }
    // Teme's Social links stand in for the Follow icons menu, and only for an empty one.
    const follows = [...document.querySelectorAll('.foot .follow a')];
    if (location.search === '?bare&social' && (follows.length !== 6 || all('.foot .follow svg').length !== 5))
        out.push(`${follows.length} social links in the footer, with ${all('.foot .follow svg').length} icons`);
    if (location.search === '?social' && (follows.length !== 4 || follows.some((a) => a.href.includes('youtube'))))
        out.push('Social links shown beside the Follow icons menu');
    // The section a page is in is marked: on its first page, its later ones and its articles, and none on the front page.
    if (document.querySelector('.bar nav a') && !/sections=3/.test(location.search)) {
        const marked = [...document.querySelectorAll('.bar nav [aria-current]')];
        const own = location.pathname === '/category/dogs/' ? 'page' : 'true';
        const said = marked.map((a) => `${a.textContent.trim()} ${a.getAttribute('aria-current')}`).join(', ');
        const want = location.pathname === '/' ? '' : `Dogs ${own}`;
        if (said !== want) out.push(`the section marked is "${said}", not "${want}"`);
        const plain = document.querySelector('.bar nav a:not([aria-current])');
        const look = (e) => getComputedStyle(e).color + getComputedStyle(e).boxShadow;
        if (marked[0]?.checkVisibility() && look(marked[0]) === look(plain)) out.push('the marked section looks like the rest');
    }
    // The trail starts at Home and ends with the page's own name, which leads nowhere.
    for (const trail of shown('.crumb')) {
        const steps = [...trail.querySelectorAll('li')];
        const [first, last] = [steps[0].textContent.trim(), steps.at(-1)];
        const title = document.querySelector('.list-head h1').textContent.trim();
        if (first !== 'Home' || last.textContent.trim() !== title || last.querySelector('a') || !last.querySelector('[aria-current="page"]'))
            out.push(`the trail is "${steps.map((e) => e.textContent.trim()).join(' / ')}" on ${title}`);
        if (steps.slice(0, -1).some((e) => !e.querySelector('a[href]'))) out.push('a step of the trail leads nowhere');
    }
    if (location.pathname === '/category/dogs/' && !shown('.crumb').length) out.push('no trail on a section');
    // An ad's box is as wide as its place before the ad comes, and an ad of a fixed width stands in the middle.
    for (const space of shown('.ad-space')) {
        const [a, b] = [space.getBoundingClientRect(), space.querySelector('.teme-region').getBoundingClientRect()];
        if (Math.abs(a.width - b.width) > 1) out.push(`an ad's box is ${Math.round(b.width)}px in a place of ${Math.round(a.width)}px`);
        if (getComputedStyle(space).backgroundColor === 'rgba(0, 0, 0, 0)') out.push('an ad place is a white hole');
        if (a.width > 971) out.push(`an ad place is ${Math.round(a.width)}px wide, wider than any ad`);
        if (!space.textContent.includes('Advertisement') && !/long/.test(location.search)) out.push('an ad’s label is outside its box');
        const fixed = space.querySelector('.fixed-ad')?.getBoundingClientRect();
        if (fixed && Math.abs(fixed.left - a.left - (a.right - fixed.right)) > 2) out.push('an ad of a fixed width is not in the middle');
    }
    if (!filled && all('.ad').length) out.push('an empty ad place takes room');
    if (filled && all('.ad-list').length > 1) out.push('the ad in a list is there twice');
    if (filled && all('.ad.ad-top, .ad.ad-end').length !== 2) out.push('the ad places are missing');
    if (width <= 1100 && all('.ad-beside-stay').some((e) => e.checkVisibility()))
        out.push('room kept for an ad that only computers get');
    if (filled && !document.querySelector('details.publisher li a')) out.push('no list of sister sites');
    if (filled && !document.querySelector('.publisher summary')?.textContent.includes('An Example'))
        out.push('A Example');
    if (filled && !document.querySelector('.foot .about')?.textContent.includes('made-up line'))
        out.push('no line about the site');
    const asked = /sections=(\d+)/.exec(location.search);
    if (asked && width === 1366) {
        const lefts = new Set(all('.foot .wide li').map((e) => Math.round(e.getBoundingClientRect().left)))
            .size;
        const want = asked[1] <= 6 ? 1 : asked[1] <= 16 ? 2 : 5;
        if (lefts !== want) out.push(`${asked[1]} sections in ${lefts} columns, not ${want}`);
    }
    const about = document.querySelector('.foot .about .name');
    const wide = document.querySelector('.foot .wide');
    if (about && wide) {
        const range = document.createRange();
        range.selectNodeContents(about);
        const [a, b] = [range.getBoundingClientRect(), wide.getBoundingClientRect()];
        if (a.right > b.left && a.left < b.right && a.bottom > b.top && a.top < b.bottom)
            out.push('the footer name runs into the sections');
    }
    const inWords =
        '.hed, .t-plain, .stand, .prose, .meta, .pic, .byline, .who, .said, .c-head, .ad-space, .beside, .publisher ul, form p, .crumb, .extra';
    for (const e of shown('a, button, summary'))
        if (
            !e.closest(inWords) &&
            !e.classList.contains('skip') &&
            !/teme/.test(e.className) &&
            e.getBoundingClientRect().height < 43.5
        )
            out.push(`small target: ${e.textContent.trim().slice(0, 20) || e.getAttribute('aria-label')}`);
    // An article: its band, its text beside its sidebar, and what a story without a picture or a known writer shows.
    if (document.body.innerText && document.querySelector('.story')) {
        const aPage = location.pathname === '/about/';
        const edge = location.search === '?edge';
        if (!shown('.story .band h1.hed').length) out.push('no headline on the band');
        if (!shown('.story .prose').length) out.push('no text');
        if (all('.story img').some((i) => i.complete && !i.naturalWidth && i.loading !== 'lazy'))
            out.push('a broken picture');
        if (aPage && all('.byline, .writer, .side, .share-list').length)
            out.push('a plain page dressed as a story');
        if (!aPage && !shown('.byline').length) out.push('no byline');
        if (
            !aPage &&
            location.search !== '?off' &&
            !all('.share-list a[href^="https://www.facebook.com/sharer/sharer.php?u=http"]').length
        )
            out.push('no Facebook share link');
        if (edge && all('.hero').length) out.push('a story with no picture has a place for one');
        if (edge && all('.byline [rel=author], .writer h2 a').length)
            out.push('a writer with no page is linked');
        if (edge && document.querySelector('.writer .avatar')?.textContent.trim() !== 'AL')
            out.push('no initials for the writer');
        const headings = all('.prose h2').length;
        const wanted = filled && headings >= 3 ? headings : 0;
        if (all('.contents a').length !== wanted)
            out.push(`${all('.contents a').length} in the contents list, not ${wanted}`);
        for (const e of all('.contents li').slice(0, 1))
            if (getComputedStyle(e, '::before').content !== 'none') out.push('the article’s headings are numbered');
        if (document.body.innerHTML.includes('banner-contents-->')) out.push('the mark of a card is left in the page');
        if (parseFloat(getComputedStyle(document.querySelector('.prose')).fontSize) < 20)
            out.push('the text is smaller than 20px');
        if (!aPage && all('.byline time').length !== 1) out.push(`${all('.byline time').length} dates, not one`);
        if (filled && document.querySelector('.byline').textContent.includes('A week later'))
            out.push('a change within a week replaced the date');
        const caption = document.querySelector('.hero figcaption');
        if (filled && !caption?.querySelector('.credit')) out.push('no credit under the picture');
        if (caption) {
            const [under, above] = [caption, caption.previousElementSibling].map((e) => e.getBoundingClientRect());
            if (Math.abs(under.top - above.bottom) > 1 || Math.abs(under.width - above.width) > 1)
                out.push('the caption stands apart from its picture');
            const words = document.createRange();
            words.selectNodeContents(caption);
            if (words.getBoundingClientRect().left < 10) out.push('the caption touches the edge of the screen');
        }
        if (all('.more-in .hed a').some((a) => a.pathname === location.pathname))
            out.push('the article is offered beside itself');
        const bio = shown('.writer-bio')[0];
        if (bio && width === 375 && bio.getBoundingClientRect().left - bio.closest('.writer').getBoundingClientRect().left > 24)
            out.push('the writer’s words are squeezed beside the picture');
        const more = bio?.parentElement.querySelector('.button');
        if (more && more.getBoundingClientRect().top - bio.getBoundingClientRect().bottom < 10)
            out.push('a button touches the writer’s words');
        if (filled && shown('.writer .reach a').length !== 4) out.push('the writer’s links are missing');
        const row = shown('.copy-row')[0];
        if (row && !row.querySelector('input').value.startsWith('http')) out.push('no address to copy');
        if (row && Math.abs(row.getBoundingClientRect().right - row.parentElement.querySelector('ul').getBoundingClientRect().right) > 1)
            out.push('the address is not as wide as the buttons’ row');
        for (const ad of shown('.ad:has(.adplacr__label)'))
            if ([...ad.querySelectorAll('p')].filter((e) => e.checkVisibility()).length !== 1)
                out.push('an ad labelled twice');
        if (filled && !shown('.side .beside').length) out.push('nothing beside the article');
        if (filled && all('.beside .block').length) out.push('a front page section beside an article');
        if (filled && !all('.beside .picks .card').length) out.push('no chosen stories beside the article');
        if (width === 1366 && document.querySelector('.side') && !all('.hero').length) {
            const by = Math.abs(
                document.querySelector('.prose').getBoundingClientRect().top -
                    document.querySelector('.side').getBoundingClientRect().top,
            );
            if (by > 12) out.push(`with no picture the text starts ${Math.round(by)}px below the sidebar`);
        }
        if (
            filled &&
            Math.abs(
                document.querySelector('.after').getBoundingClientRect().left -
                    document.querySelector('.share-end').getBoundingClientRect().left,
            ) > 1
        )
            out.push('what follows the article is out of line');
        // Comments: each one drawn, core's form with core's hooks, and nothing at all where they are off.
        const thread = document.querySelector('#comments');
        const story = location.pathname;
        if (story.includes('gotv')) {
            const n = Number(document.querySelector('[data-teme-count]')?.dataset.temeCount);
            if (!(n > 0) || all('#comments [data-teme-comment]').length !== n)
                out.push(`${all('#comments [data-teme-comment]').length} comments drawn of ${n}`);
            if (!all('#comments [data-teme-replies] [data-teme-comment]').length)
                out.push('no reply is set under its comment');
            if (all('#comments form[data-teme-form]').length !== 1) out.push('no comment form');
            if (!document.querySelector('.jump[href="#comments"]')) out.push('no link to the comments');
        }
        if ((story.includes('10-best') || aPage) && (thread || document.querySelector('.jump')))
            out.push('comments are off but something of them shows');
        const [text, side] = [document.querySelector('.prose'), document.querySelector('.side')];
        if (width === 1366 && side) {
            const [t, d] = [text.getBoundingClientRect(), side.getBoundingClientRect()];
            const gap = document.documentElement.dir === 'rtl' ? t.left - d.right : d.left - t.right;
            if (gap < 24 || gap > 64) out.push(`${Math.round(gap)}px between the text and the sidebar`);
        }
    }
    for (const e of shown('.meta')) if (/, By /.test(e.textContent)) out.push('a capital By inside a line');
    for (const e of shown('.block header p a'))
        if (e.offsetHeight > 48) out.push('All stories is on two lines');
    for (const head of shown('.block > header'))
        for (const e of head.children)
            if (
                e.getBoundingClientRect().right > head.getBoundingClientRect().right + 1 ||
                e.getBoundingClientRect().left < head.getBoundingClientRect().left - 1
            )
                out.push(`${e.textContent.trim().slice(0, 20)} runs past the edge`);
    // The front page, and the pages after it.
    const ask = new URLSearchParams(location.search);
    if (document.querySelector('.latest-page')) {
        const own = all('.cover .hed a, .also .hed a, .first .hed a, .rows .hed a').map((a) => a.href);
        if (!ask.has('edge') && new Set(own).size !== own.length) out.push('a story is drawn twice');
        const covers = all('.cover').length;
        const alone = location.pathname !== '/' || ask.has('posts');
        if (covers !== (alone || ask.has('none') ? 0 : 1)) out.push(`${covers} top stories`);
        if (alone && all('.also, .first, .ad-front').length) out.push('more than the list on a later page');
        if (ask.has('posts') && !shown('h1').some((e) => e.textContent.trim() === 'All our stories'))
            out.push('a posts page without its name');
        if (ask.has('few') && (all('.also, .first').length || all('.rows .card').length !== 2))
            out.push('three stories are shared out wrongly');
        if (all('.latest-page a[href=""]').length) out.push('a link to nowhere');
        if (ask.has('few') && !document.querySelector('.cover .meta').textContent.trim().startsWith('In '))
            out.push('a small letter begins the line');
        if (ask.has('few') && document.querySelector('.latest h2').textContent.trim() !== 'A to Z')
            out.push('an A to Z list called Latest');
        if (ask.has('posts') && all('.rows h3').length) out.push('a heading level skipped');
        if (ask.has('few') && all('.cover .pic').length)
            out.push('a top story with no picture has a place for one');
        if (
            ask.has('none') &&
            !document.querySelector('.latest-page').innerText.includes('Nothing published yet')
        )
            out.push('an empty site says nothing');
        if (![...ask.keys()].some((k) => ['few', 'none', 'posts'].includes(k)) && !alone) {
            if (all('.also .card').length !== 3 || all('.first .card').length !== 3)
                out.push('not three and three');
            if (!all('.rows .card').length) out.push('nothing in Latest');
        }
        if (!ask.has('few') && !ask.has('none') && !shown('.pages [aria-current="page"]').length)
            out.push('no page numbers');
        const places = all('.ad-front, .ad-front-middle, .ad-front-latest, .ad-latest').length;
        if (filled && places !== (ask.has('none') ? 3 : 4)) out.push(`${places} places for ads, not 4`);
        if (filled) {
            const band = document.querySelector('.front-band');
            for (const a of all('.t-plain a'))
                if (!getComputedStyle(a).textDecorationLine.includes('underline'))
                    out.push('a link that doesn’t look like one');
            const caption = document.querySelector('.front-band .t-caption');
            if (caption && contrast(caption) < 4.5) out.push('a caption too dark for the dark band');
            for (const p of all('.sections .t-plain')) {
                const gap =
                    p.getBoundingClientRect().top - p.previousElementSibling.getBoundingClientRect().bottom;
                if (gap > 32) out.push(`${Math.round(gap)}px between a heading and its words`);
                const above = p.closest('.sections').previousElementSibling.getBoundingClientRect().bottom;
                if (p.previousElementSibling.getBoundingClientRect().top - above < 40)
                    out.push('a card touches what is above it');
            }
            for (const e of all('.front-last .teme-region > .block .card.text:not(.mini) .words'))
                if (getComputedStyle(e).backgroundColor !== 'rgb(255, 255, 255)')
                    out.push('grey words on grey');
            if (!band || light(getComputedStyle(band).backgroundColor) > 0.06) out.push('no dark band');
            if (!ask.has('counts') && !document.querySelector('.block > header h2 a[href*="/"]'))
                out.push('no section name leads to its page');
            const grey = all('.front-last .block').map(
                (e) => getComputedStyle(e).backgroundColor !== 'rgba(0, 0, 0, 0)',
            );
            if (!ask.has('counts') && String(grey) !== 'true,false') out.push(`grey sections: ${grey}`);
        }
        for (const e of all('.block .card + .grid'))
            if (e.getBoundingClientRect().top - e.previousElementSibling.getBoundingClientRect().bottom < 24)
                out.push('small cards touch the one above them');
        // No row of a section stops short of its edge.
        if (width >= 768)
            for (const grid of all('.block .grid, .first')) {
                const edge = grid.getBoundingClientRect();
                const ends = [...grid.children].map((e) => e.getBoundingClientRect());
                const low = Math.max(...ends.map((r) => r.top));
                const last = ends.filter((r) => Math.abs(r.top - low) < 2);
                const reach = Math.max(...last.map((r) => r.right)) - Math.min(...last.map((r) => r.left));
                if (edge.width - reach > 2)
                    out.push(
                        `a gap of ${Math.round(edge.width - reach)}px ends ${grid.closest('.block')?.querySelector('h2')?.textContent ?? 'the row'}`,
                    );
            }
    } else if (!ask.has('s') && (location.pathname === '/' || location.pathname.startsWith('/page/')))
        out.push('not the front page template');
    if (/@(include|if|else|end|php|foreach)|\{\{|\$[a-z]+->/i.test(document.body.innerText))
        out.push('the page shows its own code');
    const elsewhere = /^\/($|page|_teme|category|tag|author|no-such|\d{4}\/)/;
    if (!elsewhere.test(location.pathname) && !document.querySelector('.story')) out.push('not an article');
    lists();
    last();
    if (
        location.pathname === '/' &&
        !ask.has('s') &&
        !ask.has('few') &&
        !ask.has('none') &&
        shown('.card').length < 6
    )
        out.push(`${shown('.card').length} stories on the home page`);
    if (location.search === '?edge' && location.pathname === '/' && all('.card.text img').length)
        out.push('a story with no picture holds one');
    return out;

    // Categories, tags, dates, writers, search and a missing page.
    function lists() {
        const path = location.pathname;
        const list = /^\/(category|tag|author|\d{4})\//.test(path);
        const want = list
            ? '.list-page'
            : ask.has('s')
              ? '.search-page'
              : path.startsWith('/no-such')
                ? '.lost'
                : null;
        if (want === null) return;
        const root = document.querySelector(want);
        if (!root) return void out.push(`not drawn as ${want}`);
        const own = all('.cover .hed a, .rows .hed a').map((a) => a.href);
        if (new Set(own).size !== own.length) out.push('a story is drawn twice');
        if (ask.has('s') && path.includes('/page/') !== /Page \d+ of/.test(root.innerText))
            out.push('the page number is missing, or on the first page');
        const later = path.includes('/page/');
        const empty = path.includes('festive');
        if (list) {
            if (all('.cover').length !== (empty ? 0 : 1))
                out.push(`${all('.cover').length} top stories`);
            if (empty && !root.innerText.includes('Nothing here yet')) out.push('an empty list says nothing');
            if (empty && all('.card').length !== 6) out.push('an empty list leads nowhere');
            if (ask.has('one') && all('.rows, .toolbar').length) out.push('a list drawn for one story');
            if (!empty && !ask.has('one') && !all('.rows .card').length)
                out.push('no list');
            if (/Page \d+ of/.test(root.innerText) !== later) out.push('the page number is missing, or on the first page');
            // Beside the first story's picture: the next three, or its own words where the list is short.
            const next = all('.also .hed a').length;
            const pictured = all('.cover .pic').length > 0;
            if (next !== (pictured && all('.rows .card').length + next >= 6 ? 3 : 0))
                out.push(`${next} stories beside the first one's picture`);
            if (!empty && !/\d articles?/.test(document.querySelector('.count')?.textContent ?? ''))
                out.push('no count of articles');
            const here = document.querySelector('.list-head h1').textContent.trim();
            if (
                path.startsWith('/category') &&
                !filled &&
                all('.rows .meta a').some((a) => a.textContent.trim() === here)
            )
                out.push('names the section on its own page');
            if (
                path.startsWith('/author') &&
                !filled &&
                all('.rows [rel=author], .cover [rel=author]').some((a) => a.textContent.trim() === here)
            )
                out.push('names the writer on their own page');
        }
        if (filled && list) {
            if (all('.sorts a').length !== 3 || !document.querySelector('.sorts [aria-current]'))
                out.push('no choices of order');
            if (all('.ad-list').length !== 1 || !shown('.side .beside').length)
                out.push('no ad in the list, or nothing beside it');
            if (path.startsWith('/category') && all('.kinds a').length !== 6)
                out.push(`${all('.kinds a').length} sections around it`);
            if (path.startsWith('/category') && !root.innerText.includes('<b>angle</b>'))
                out.push('the description lost its marks');
            if (
                path.startsWith('/author') &&
                (all('.reach a').length !== 4 || all('.reach svg').length !== 4)
            )
                out.push('the writer’s links lack icons');
            if (path.startsWith('/author') && !shown('.avatar').length) out.push('no picture or initials');
            if (width === 1366) {
                const gap =
                    document.querySelector('.side').getBoundingClientRect().top -
                    document.querySelector('.main').getBoundingClientRect().top;
                if (Math.abs(gap) > 2) out.push('the sidebar isn’t beside the list');
            }
        }
        if (ask.has('one') && lines(document.querySelector('.list-head h1')) !== 1)
            out.push('a one-word name is split');
        if (filled && path.startsWith('/author')) {
            const face = document.querySelector('.list-head .avatar');
            if (face.tagName !== 'IMG') out.push('the writer’s picture is missing');
            if (face.loading === 'lazy') out.push('the picture at the top loads late');
            if (
                width === 375 &&
                face.getBoundingClientRect().bottom >
                    document.querySelector('.list-head h1').getBoundingClientRect().top
            )
                out.push('the writer’s words are squeezed beside the picture');
        }
        if (ask.has('section') && !all('.kinds a').some((a) => a.textContent.trim() === 'All'))
            out.push('no way back to every kind');
        if (list && !filled && all('.side').length) out.push('an empty sidebar');
        if (ask.has('s')) {
            const q = ask.get('s');
            if (root.querySelector('input[name=s]').value !== q) out.push('the field forgot the words');
            if (q === 'fear' && (!all('.rows mark').length || !/\d results/.test(root.innerText)))
                out.push('no marked words, or no count');
            if (q.startsWith('zz') && (!root.innerText.includes(`“${q}”`) || !all('.card').length))
                out.push('an empty search offers nothing');
            if (q === '' && all('.rows').length) out.push('results for nothing');
        }
        if (want === '.lost') {
            if (Number.parseFloat(getComputedStyle(root.querySelector('h1')).fontSize) < 38)
                out.push('a small headline');
            if (all('.card').length !== 6) out.push(`${all('.card').length} stories offered`);
            if (!root.querySelector('input[name=s]')) out.push('no search');
        }
    }

    // Replies, older comments, passwords and errors; every setting switched; and every text of Banner's marked and longer.
    function last() {
        const show = ask.get('show') ?? (location.pathname.endsWith('/reply') ? 'reply' : null);
        const see = (q) => shown(q).length > 0;
        if (show !== null) {
            const h1 = document.querySelector('main h1');
            if (!h1 || Number.parseFloat(getComputedStyle(h1).fontSize) < 26) out.push('no headline of ours');
            if (['reply', 'refused', 'waiting', 'locked', 'wrong'].includes(show) && h1?.id !== 'page-h')
                out.push('core can’t find the page’s heading');
            if (['locked', 'wrong'].includes(show)) {
                const field = document.querySelector('form[action="/_teme/unlock"] input[type=password]');
                if (!field || field.getBoundingClientRect().height < 44)
                    out.push('no field for the password');
                if (
                    show === 'wrong' &&
                    getComputedStyle(document.querySelector('#teme-password-error')).color !==
                        'rgb(179, 18, 47)'
                )
                    out.push('the refusal doesn’t stand out');
            }
            if (['reply', 'refused'].includes(show) && (!see('form[data-teme-form]') || !see('.c-comment')))
                out.push('no form, or not the comment it answers');
            if (show === 'refused' && all('[aria-invalid=true]').length < 3)
                out.push('the mistakes aren’t marked');
            if (show === 'refused')
                for (const e of shown('.teme-error'))
                    if (getComputedStyle(e).color !== 'rgb(179, 18, 47)')
                        out.push('a mistake in plain words');
            for (const e of shown('[aria-invalid=true]'))
                if (getComputedStyle(e).borderTopColor !== 'rgb(179, 18, 47)')
                    out.push('a refused field looks like any other');
            if (
                show === 'waiting' &&
                (!see('.teme-comment-body') || !see('textarea[readonly]') || all('.c-next a').length !== 2)
            )
                out.push('the reader’s words, or the way on, are missing');
            if (
                show === 'older' &&
                (!see('main a[href]') ||
                    !document.querySelector('main').innerText.includes('Read the article') ||
                    !document.querySelector('main').innerText.includes('Page 2 of 3'))
            )
                out.push('no way back to the story');
            if (['broken', 'busy'].includes(show) && !see('.lost .button'))
                out.push('no way on from an error');
        }
        if (ask.has('off')) {
            for (const q of ['.share-list', '.contents', '.progress', '.writer', '#banner-next-h'])
                if (all(q).length) out.push(`${q} is there though it is off`);
            const band = getComputedStyle(document.querySelector('.band'));
            if (band.backgroundColor !== 'rgb(27, 42, 107)' || band.color !== 'rgb(255, 255, 255)')
                out.push(`the brand colour is ${band.backgroundColor} with ${band.color}`);
            for (const q of [width < 900 ? '.bar-name' : '.head .name', '.foot .name']) {
                const name = document.querySelector(q);
                if (!name.querySelector('img') || name.innerText.trim() === '')
                    out.push(`${q} lacks the logo or the name`);
            }
        }
        if (ask.has('long')) {
            const missed = new Set();
            const walk = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
            for (let node = walk.nextNode(); node; node = walk.nextNode())
                if (
                    words.includes(node.data.trim()) &&
                    !node.parentElement.closest('script, style, .prose, .adplacr, .kinds a:not(:first-child)')
                )
                    missed.add(node.data.trim());
            for (const e of all('[aria-label], [placeholder]'))
                for (const said of [e.getAttribute('aria-label'), e.getAttribute('placeholder')])
                    if (words.includes(said)) missed.add(said);
            if (missed.size) out.push(`not translated: ${[...missed].join(' | ')}`);
            if (!document.body.innerText.includes('⟦')) out.push('nothing is translated');
            for (const e of shown(
                '.button, .kinds a, .sorts a, .pages a, .block header a, .share-list a, .share-list button, .find button',
            ))
                if (e.scrollWidth > e.clientWidth + 1)
                    out.push(`a longer text doesn’t fit: ${e.textContent.trim().slice(0, 30)}`);
        }
    }
}
