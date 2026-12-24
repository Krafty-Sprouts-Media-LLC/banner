// Banner on real articles, more than the everyday checks look at: node tests/browser/real.mjs
// It asks the preview for a mix of balafama's that holds every kind of block. With BANNER_STORIES naming a folder with
// stories.json and contents.json, it draws those articles too, as Teme's importer would bring them in.
// It takes some minutes, so run.mjs leaves it out. Everything it saves stays in .saved/, which is never committed.
import { spawn } from 'node:child_process';
import { existsSync, mkdirSync, openSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { browser, pages, php, port, report, root, saved, site } from './lib.mjs';

const here = fileURLToPath(new URL('./', import.meta.url));
const folder = join(saved, 'real');
const again = process.argv.includes('--saved') && existsSync(join(folder, 'list.json'));
const stories = process.env.BANNER_STORIES;
if (!again) {
    rmSync(folder, { recursive: true, force: true });
    mkdirSync(folder, { recursive: true });
    const log = openSync(join(saved, 'real.log'), 'w');
    const ports = [port + 20, port + 21, port + 22];
    const previews = ports.map((p) =>
        spawn(php, ['-d', 'max_execution_time=180', '-S', `127.0.0.1:${p}`, join(here, 'preview.php')], {
            cwd: here,
            env: { ...process.env, TEME_ROOT: root },
            stdio: ['ignore', log, log],
        }),
    );
    process.on('exit', () => previews.forEach((preview) => preview.kill()));
    process.on('SIGINT', () => process.exit(130));
    const ask = async (p, path) => {
        for (let tries = 0; ; tries++) {
            const answer = await fetch(`http://127.0.0.1:${p}${path}`, {
                signal: AbortSignal.timeout(170_000),
            }).catch(() => null);
            if (answer?.ok || tries === 3) return answer;
            await new Promise((done) => setTimeout(done, 1000));
        }
    };
    const list = await (await ask(ports[0], '/_teme/comments/pending?show=real')).json();
    if (stories)
        for (const slug of Object.keys(
            JSON.parse(readFileSync(join(stories, 'stories.json'), 'utf8')).stories,
        ))
            list.push(`${pages.list}?story=${slug}`);
    const all = [...new Set(list)];
    const waiting = all.map((path, i) => [path, i]);
    const from = Date.now();
    const kept = [];
    await Promise.all(
        ports.map(async (p) => {
            for (let next = waiting.shift(); next; next = waiting.shift()) {
                const [path, i] = next;
                const answer = await ask(p, path);
                if (!answer?.ok) {
                    console.log('FAIL', path, 'answered', answer?.status ?? 'nothing');
                    process.exitCode = 1;
                    continue;
                }
                const html = (await answer.text()).replaceAll(`127.0.0.1:${p}`, `127.0.0.1:${port}`);
                writeFileSync(join(folder, `${i}.html`), html);
                kept.push([path, i]);
            }
        }),
    );
    writeFileSync(join(folder, 'list.json'), JSON.stringify(kept.sort((a, b) => a[1] - b[1])));
    previews.forEach((preview) => preview.kill());
    console.log(
        `${kept.length} of ${all.length} articles saved in ${Math.round((Date.now() - from) / 1000)}s`,
    );
}

const chrome = await browser();
const { ok, finish } = report();
const waiting = JSON.parse(readFileSync(join(folder, 'list.json'), 'utf8'));
await Promise.all(
    [1, 2, 3].map(async () => {
        const page = await chrome.page();
        let body = '';
        await page.route(`${site}/real/*`, (route) =>
            route.fulfill({ contentType: 'text/html; charset=utf-8', body }),
        );
        for (let next = waiting.shift(); next; next = waiting.shift()) {
            const [path, i] = next;
            body = readFileSync(join(folder, `${i}.html`));
            await page.goto(`${site}/real/${i}`, { waitUntil: 'domcontentloaded' });
            await page.evaluate(() => document.fonts.ready);
            const problems = [];
            for (const width of [375, 768, 1366]) {
                await page.setViewportSize({ width, height: 800 });
                await page.waitForTimeout(60);
                problems.push(...(await page.evaluate(look, width)).map((problem) => `${width}: ${problem}`));
            }
            ok(
                `${path.includes('story=') ? path.split('story=')[1] : path} [${i}]`,
                problems.length === 0,
                problems,
            );
        }
    }),
);
await chrome.close();
finish(chrome.errors);

function look(width) {
    const out = [];
    const all = (q) => [...document.querySelectorAll(q)];
    const root = document.documentElement;
    if (root.scrollWidth > root.clientWidth) {
        const wide = all('main *').find(
            (e) => e.getBoundingClientRect().right > width + 1 && !e.closest('table, pre'),
        );
        out.push(`scrolls sideways to ${root.scrollWidth}: ${wide?.outerHTML.slice(0, 120)}`);
    }
    if (all('h1').length !== 1) out.push(`${all('h1').length} h1`);
    const ids = all('[id]').map((e) => e.id);
    const twice = ids.filter((id, i) => ids.indexOf(id) !== i);
    if (twice.length) out.push(`the same id twice: ${twice.slice(0, 3)}`);
    const prose = document.querySelector('.prose');
    if (!prose) return [...out, 'no text'];
    const box = prose.getBoundingClientRect();
    for (const e of prose.querySelectorAll('*')) {
        if (!e.checkVisibility() || e.closest('table, pre, svg') !== null) continue;
        const r = e.getBoundingClientRect();
        if (
            r.width > 0 &&
            (r.right > box.right + 2 || r.left < box.left - 2) &&
            getComputedStyle(e).position !== 'absolute'
        ) {
            out.push(`runs out of the text: ${e.outerHTML.slice(0, 120)}`);
            break;
        }
    }
    for (const e of prose.querySelectorAll('table, pre'))
        if (
            e.scrollWidth > e.clientWidth + 1 &&
            !['auto', 'scroll'].includes(getComputedStyle(e).overflowX) &&
            !['auto', 'scroll'].includes(getComputedStyle(e.parentElement).overflowX)
        )
            out.push(`cut off: ${e.outerHTML.slice(0, 80)}`);
    // A list keeps its marks, unless it is a card's own.
    for (const e of prose.querySelectorAll(':scope > ul, :scope > ol'))
        if (getComputedStyle(e).listStyleType === 'none' && !e.className) out.push('a list with no marks');
    const opening = document.querySelector('.story .band .stand')?.textContent.trim();
    if (opening && prose.innerText.replace(/\s+/g, ' ').trim().startsWith(opening.replace(/\s+/g, ' ')))
        out.push('the opening sentence is there twice');
    const text = Number.parseFloat(getComputedStyle(prose).fontSize);
    for (const e of prose.querySelectorAll(':scope > blockquote')) {
        const s = getComputedStyle(e.querySelector('p') ?? e);
        if (Number.parseFloat(s.fontSize) <= text) out.push('a quotation looks like the text around it');
    }
    for (const e of prose.querySelectorAll('.card-button')) {
        const s = getComputedStyle(e);
        if (
            s.textDecorationLine.includes('underline') ||
            s.backgroundColor === 'rgba(0, 0, 0, 0)' ||
            e.getBoundingClientRect().height < 44
        )
            out.push('a button that doesn’t look like one');
    }
    for (const e of prose.querySelectorAll(':scope > :is(h4, h5, h6)'))
        if (!getComputedStyle(e).fontFamily.includes('Condensed'))
            out.push('a small heading in the reading font');
    const hed = document.querySelector('.story .hed');
    const range = document.createRange();
    range.selectNodeContents(hed);
    const lines = new Set(
        [...range.getClientRects()].filter((r) => r.width > 1).map((r) => Math.round(r.top)),
    ).size;
    if (lines > (width < 900 ? 6 : 4)) out.push(`the title takes ${lines} lines`);
    if (
        /@(include|if|foreach)|\{\{|\[\/?[a-z_]+( [a-z_]+=[^\]]*)?\]/.test(prose.innerText) &&
        !prose.querySelector('pre')
    )
        out.push(
            `code in the text: ${prose.innerText.match(/@(include|if|foreach)|\{\{|\[\/?[a-z_]+( [a-z_]+=[^\]]*)?\]/)[0].slice(0, 40)}`,
        );
    return out;
}
