// The pictures in screenshots/, for the README and Teme's directory: node tests/browser/screenshots.mjs, with the preview running.
// This repository is public, so no site's articles, people or pictures may be in them: every title, name and picture on
// the page is swapped for the made-up ones below before anything is photographed.
import { mkdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join } from 'node:path';
import { root, theme } from './lib.mjs';

const { chromium } = createRequire(join(root, 'package.json'))('playwright');
const out = join(theme, 'screenshots');
const site = `http://127.0.0.1:${process.env.BANNER_PORT ?? 8312}`;

const draw = (ground, things) =>
    `data:image/svg+xml,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" width="1200" height="800" preserveAspectRatio="xMidYMid slice"><rect width="1200" height="800" fill="${ground}"/>${things}</svg>`)}`;
const pictures = [
    // A fox at dusk
    draw(
        '#2f4a4f',
        '<circle cx="930" cy="190" r="90" fill="#f3e3b3"/><path d="M0 640q300-90 600 0t600 0v160H0z" fill="#1f3337"/><path d="M400 300 440 130l130 110h60l130-110 40 170q30 190-200 330-230-140-200-330z" fill="#e2762d"/><path d="M400 400q100 0 200 170 100-170 200-170-10 140-200 230-190-90-200-230z" fill="#fff4e6"/><path d="m452 180 70 68-62 34zM748 180l-70 68 62 34z" fill="#3a2320"/><circle cx="510" cy="390" r="20" fill="#1d1413"/><circle cx="690" cy="390" r="20" fill="#1d1413"/><path d="M566 574h68l-34 40z" fill="#1d1413"/>',
    ),
    // An owl on a branch
    draw(
        '#c9d8c5',
        '<path d="M0 640q600-70 1200 10v44Q600 640 0 690z" fill="#6b4a35"/><ellipse cx="600" cy="420" rx="210" ry="250" fill="#8a6547"/><path d="M420 240 400 130l120 60M780 240l20-110-120 60" fill="#8a6547"/><ellipse cx="600" cy="490" rx="130" ry="160" fill="#e8d6b8"/><path d="M520 430l20 22 20-22 20 22 20-22 20 22 20-22 20 22 20-22M530 500l18 22 18-22 18 22 18-22 18 22 18-22 18 22" fill="none" stroke="#8a6547" stroke-width="10"/><circle cx="515" cy="310" r="72" fill="#fff8e8"/><circle cx="685" cy="310" r="72" fill="#fff8e8"/><circle cx="520" cy="314" r="36" fill="#1f1a17"/><circle cx="680" cy="314" r="36" fill="#1f1a17"/><path d="m575 350 25 56 25-56z" fill="#e6a02c"/><path d="M530 654v30m30-30v32m80-32v32m30-32v30" stroke="#e6a02c" stroke-width="14"/>',
    ),
    // Two fish
    draw(
        '#1c6f8c',
        '<path d="M0 700q200-60 400 0t400 0 400 0v100H0z" fill="#d9c08a"/><path d="M260 360q200-190 430-20l130-110v250L690 380q-230 170-430-20z" fill="#f2a33a"/><path d="M430 262q50 96 0 192M530 250q56 110 0 218" stroke="#fff" stroke-width="26" fill="none"/><circle cx="350" cy="342" r="18" fill="#152a33"/><path d="M960 560q-110-100-230-10l-70-56v130l70-52q120 90 230-12z" fill="#f6dd6b"/><circle cx="905" cy="548" r="11" fill="#152a33"/><circle cx="190" cy="250" r="16" fill="#8cc7d6"/><circle cx="215" cy="190" r="11" fill="#8cc7d6"/><path d="M1060 720q-40-120 10-230 40 110 0 230M1110 720q-20-80 26-160 14 90-10 160" fill="#2f8a5b"/>',
    ),
    // A bird on a wire
    draw(
        '#f1c9b5',
        '<path d="M0 560q600 70 1200 0" stroke="#33302f" stroke-width="10" fill="none"/><path d="M400 420q-20-200 170-210 90-4 140 66l90 24-80 40q20 200-150 220-140 10-170-140z" fill="#2c5f9e"/><path d="M400 420 190 520l230 10z" fill="#1f4676"/><path d="M470 420q90-40 170 30-60 90-150 70z" fill="#1f4676"/><path d="M560 560q80 0 140-90-10-60-50-100-20 130-90 190z" fill="#f4e6d6"/><circle cx="640" cy="276" r="15" fill="#fff"/><circle cx="643" cy="277" r="8" fill="#111"/><path d="M540 560v36M590 560v36" stroke="#33302f" stroke-width="10"/>',
    ),
    // A beetle
    draw(
        '#e4e0d0',
        '<path d="M330 300 220 220M320 420H180M340 540 220 640M870 300l110-80M880 420h140M860 540l120 100" stroke="#20251f" stroke-width="22" stroke-linecap="round"/><ellipse cx="600" cy="440" rx="270" ry="250" fill="#b3202a"/><path d="M400 262q200-190 400 0-200 60-400 0z" fill="#20251f"/><path d="M600 290v400" stroke="#20251f" stroke-width="12"/><circle cx="480" cy="400" r="46" fill="#20251f"/><circle cx="720" cy="400" r="46" fill="#20251f"/><circle cx="500" cy="560" r="38" fill="#20251f"/><circle cx="700" cy="560" r="38" fill="#20251f"/><path d="M530 190q-20-80-90-90M670 190q20-80 90-90" stroke="#20251f" stroke-width="12" fill="none"/>',
    ),
    // A snake
    draw(
        '#d7b46a',
        '<path d="M0 690h1200v110H0z" fill="#b98f45"/><path d="M170 640h560q130 0 130-110t-130-110H470q-110 0-110-90t110-90h330" fill="none" stroke="#3f6b3a" stroke-width="84" stroke-linecap="round" stroke-linejoin="round"/><path d="M190 640h540q130 0 130-110t-130-110H470q-110 0-110-90t110-90h300" fill="none" stroke="#a9c46c" stroke-width="22" stroke-dasharray="46 40"/><ellipse cx="840" cy="236" rx="92" ry="56" fill="#3f6b3a"/><circle cx="868" cy="216" r="13" fill="#fff"/><circle cx="871" cy="216" r="7" fill="#111"/><path d="M930 244h60l28-18m-28 18 28 18" stroke="#b3202a" stroke-width="8" fill="none"/>',
    ),
    // A cat at a window
    draw(
        '#6d5a7d',
        '<rect x="260" y="70" width="680" height="560" fill="#fff"/><path d="M290 100h295v240H290zM615 100h295v240H615zM290 370h295v230H290zM615 370h295v230H615z" fill="#a8d2dc"/><path d="M200 630h800v50H200z" fill="#e9dfe9"/><path d="M470 630q-40-210 60-300l-20-120 80 60h70l80-60-14 130q90 90 50 290z" fill="#26222b"/><circle cx="585" cy="330" r="17" fill="#ffd60a"/><circle cx="672" cy="330" r="17" fill="#ffd60a"/><path d="M618 366h22l-11 13z" fill="#e58a9a"/><path d="M770 600q130 40 120-90-4-50-50-40" fill="none" stroke="#26222b" stroke-width="34" stroke-linecap="round"/>',
    ),
    // A deer
    draw(
        '#dfe7e3',
        '<path d="M0 620q600-110 1200 0v180H0z" fill="#7b9a63"/><path d="M130 620V240h50v380M1000 600V160h60v440M880 600V300h40v300" fill="#6b5440"/><path d="M430 420h260q70 0 80-90l20-90 70 10 40 46-70 24q-10 170-90 210v150h-34V560H520v130h-34V550q-70-20-56-130z" fill="#a8683a"/><path d="M800 240q-30-90-100-110m70 60q-10-70 20-110m20 160q10-90 90-120m-66 74q0-60-30-96" stroke="#5b3b22" stroke-width="13" fill="none" stroke-linecap="round"/><circle cx="836" cy="272" r="9" fill="#1d1413"/><circle cx="500" cy="450" r="12" fill="#f4e2cc"/><circle cx="560" cy="440" r="12" fill="#f4e2cc"/><circle cx="620" cy="454" r="12" fill="#f4e2cc"/>',
    ),
];
const titles = [
    'A Fox in the Garden Is Usually Passing Through, but a Den Under the Shed Needs a Different Plan Before the Cubs Arrive',
    'Owls Hunt by Ear First, So a Quiet Garden Helps More Than a Dark One',
    'How Many Fish Can Share One Tank?',
    'Small Birds Gather on Wires Before They Travel, and the Weather Decides the Day',
    'Red Beetles Worth Knowing',
    'Most Garden Snakes Want to Leave as Much as You Want Them To, So Give Them a Way Out',
    'Why Cats Sit at Windows for Hours',
    'Deer Return to the Same Path Every Evening Until Something on It Changes',
    'What to Feed a Hedgehog, and What Never to Leave Out Overnight',
    'Moths You Can See by Day',
    'Building a Pond That Frogs Will Find by Themselves in a Season',
    'Bats in the Loft: What You May Do, and When to Leave Them Be',
];
const sections = ['Mammals', 'Birds', 'Fish', 'Birds', 'Insects', 'Reptiles', 'Cats', 'Mammals'];
const words = [
    'Most visits last a night or two. Watch for a week before you decide that anything needs to be done.',
    'Look along the fence for a worn gap, and at the lawn for small round holes. A regular path means a regular visitor. A single hole usually means a passing one.',
    'Close the gap only when you are sure nobody is at home. Lay twigs across it in the evening. If they are still standing after three nights, the den is empty.',
];

/** Runs in the page: every word and picture that came from a site is replaced. */
const dress = ({ pictures, titles, sections, words, topic }) => {
    const all = (query) => [...document.querySelectorAll(query)];
    const fit = (hed, title) => {
        (hed.querySelector('a') ?? hed).textContent = title;
        hed.dataset.fit =
            title.length <= 45 ? 's' : title.length <= 80 ? 'm' : title.length <= 108 ? 'l' : 'xl';
    };
    const blocks = ['Mammals', 'Birds', 'Insects', 'Reptiles', 'Fish'];
    all('.sections .block > header h2').forEach(
        (head, n) => ((head.querySelector('a') ?? head).textContent = blocks[n % blocks.length]),
    );
    for (const time of all('main time')) time.textContent = 'December 24, 2026';
    for (const time of all('.byline time:first-of-type')) time.textContent = 'December 12, 2026';
    all('.cover, .card').forEach((item, n) => {
        fit(item.querySelector('.hed'), titles[n % titles.length]);
        for (const picture of item.querySelectorAll('.pic img'))
            picture.replaceWith(
                Object.assign(new Image(1200, 800), { src: pictures[n % pictures.length], alt: '' }),
            );
        for (const line of item.querySelectorAll('.dek, .stand')) line.textContent = words[0];
        for (const link of item.querySelectorAll('.meta a'))
            link.textContent =
                link.rel === 'author' ? 'The Wild Desk' : (topic ?? sections[n % sections.length]);
    });
    all('.beside ol a, .front-band li a').forEach(
        (link, n) => (link.textContent = titles[(n + 2) % titles.length]),
    );
    all('.picks:not(.more-in)').forEach((box) => box.remove());
    for (const head of all('.more-in h2')) head.textContent = 'More in Mammals';
    for (const link of all('.more-in .box-foot a')) link.childNodes[0].textContent = 'All 128 articles';
    for (const name of all('.name a, .bar-name a')) {
        name.textContent = 'Wild & Tame';
        name.style.setProperty('--n', 11);
    }
    for (const line of all('.publisher summary, .foot .about > p:not(.name), .base p'))
        line.childNodes[0].textContent =
            { SUMMARY: 'An Example Media publication ' }[line.tagName] ??
            (line.closest('.base')
                ? '© 2026 Example Media. All rights reserved.'
                : 'A made-up magazine about animals.');
    for (const ad of all('.ad')) ad.remove();
    const story = document.querySelector('.story');
    if (story) {
        fit(story.querySelector('.hed'), titles[0]);
        for (const name of story.querySelectorAll('.byline [rel=author]')) name.textContent = 'The Wild Desk';
        for (const face of story.querySelectorAll('.byline .avatar')) face.textContent = 'TW';
        for (const place of story.querySelectorAll('.byline .meta a:not([rel])'))
            place.textContent = 'Mammals';
        story.querySelector('.hero')?.remove();
        story
            .querySelector('.main')
            .insertAdjacentHTML(
                'afterbegin',
                `<figure class="hero"><img src="${pictures[0]}" width="1200" height="800" alt=""></figure>`,
            );
        story.querySelector('.read-row').classList.remove('first');
        story.querySelector('.prose').innerHTML =
            `<p>${words[0]} ${words[1]}</p><h2>Is it a visit or a den?</h2><p>${words[1]}</p><h2>What to do first</h2><p>${words[2]}</p><p>${words[1]}</p>`;
        for (const extra of story.querySelectorAll('.tags, .writer, .comments, .after')) extra.remove();
        all('.contents a').forEach((link, n) =>
            n < 5
                ? (link.textContent = [
                      'Is it a visit or a den?',
                      'What to do first',
                      'When to wait',
                      'Closing the gap',
                      'Who to call',
                  ][n])
                : link.closest('li').remove(),
        );
    }
    const head = document.querySelector('.list-head');
    if (head) {
        head.querySelector('h1').textContent = topic;
        const intro = head.querySelector('.intro');
        if (intro)
            intro.textContent =
                'From the fox at the bottom of the garden to the bats in the loft: how they live, and how to live beside them.';
        const count = head.querySelector('.count');
        if (count) count.textContent = '128 articles';
        ['All animals', topic, 'Foxes', 'Deer', 'Bats', 'Hedgehogs'].forEach((name, n) => {
            const link = head.querySelectorAll('.kinds a')[n];
            if (link) link.textContent = name;
        });
    }
    for (const link of all('.bar nav a, .menu-list a')) {
        if (topic && link.textContent.trim() === topic) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
    }
};

mkdirSync(out, { recursive: true });
const chrome = await chromium.launch({ channel: 'chrome' });
const shots = [
    ['front', '/?fill&tone=orange', 1366, 1024, null],
    ['article', '/the-15-most-popular-vegan-protein-sources/?fill&tone=orange', 1366, 1024, 'Mammals'],
    ['section', '/category/dogs/?fill', 1366, 1024, 'Mammals'],
    ['phone', '/?fill&tone=orange', 390, 844, null],
];
for (const [name, path, width, height, topic] of shots) {
    const page = await chrome.newPage({
        viewport: { width, height },
        reducedMotion: 'reduce',
        deviceScaleFactor: name === 'phone' ? 2 : 1,
    });
    await page.goto(site + path, { timeout: 120_000 });
    await page.evaluate(dress, { pictures, titles, sections, words, topic });
    await page.evaluate(() =>
        Promise.all([document.fonts.ready, ...[...document.images].map((i) => i.decode().catch(() => {}))]),
    );
    // Nothing of the real site may be left: every picture is a drawing.
    const left = await page.evaluate(
        () =>
            [...document.querySelectorAll('main img')].filter((i) => !i.src.startsWith('data:image/svg'))
                .length,
    );
    if (left) throw new Error(`${name}: ${left} pictures of the site's own are still there.`);
    await page.waitForTimeout(300);
    await page.screenshot({ path: join(out, `${name}.png`) });
    await page.close();
    console.log(`screenshots/${name}.png`);
}
await chrome.close();
