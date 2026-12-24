// Banner's browser checks, on balafama's real content: node tests/browser/run.mjs
// Name one or more to run only those: node tests/browser/run.mjs ads parity
// --saved uses the pages saved last time, for a second look after changing a check rather than the theme.
//
// It starts private, read-only previews (preview.php), saves each page once, runs the checks on the copies side by side,
// and stops the previews. It needs Chrome, balafama's database, and Teme's node_modules.
import { spawn } from 'node:child_process';
import { existsSync, mkdirSync, openSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { pages, php, port, root, saved } from './lib.mjs';

const here = fileURLToPath(new URL('./', import.meta.url));
const all = ['sweep', 'behaviour'];
const asked = process.argv.slice(2).filter((a) => !a.startsWith('--'));
const unknown = asked.filter((a) => !all.includes(a));
if (unknown.length) {
    console.error(`No check called ${unknown.join(', ')}. There are: ${all.join(', ')}.`);
    process.exit(2);
}
if (!existsSync(join(root, 'artisan'))) {
    console.error(`No Teme at ${root}. Set TEME_ROOT.`);
    process.exit(2);
}

// Three previews, since each answers one page at a time. The copies all carry the first one's address.
const ports = [port, port + 10, port + 11];
const at = (p) => `http://127.0.0.1:${p}`;
for (const p of ports) {
    const taken = await fetch(at(p), { signal: AbortSignal.timeout(1500) }).then(
        () => true,
        (e) => e.name === 'TimeoutError',
    );
    if (taken) {
        console.error(`Something already answers at ${at(p)}. Stop it, or set BANNER_PORT.`);
        process.exit(2);
    }
}
mkdirSync(saved, { recursive: true });
const logged = join(saved, 'preview.log');
const log = openSync(logged, 'w');
const previews = ports.map((p) =>
    spawn(php, ['-d', 'max_execution_time=180', '-S', `127.0.0.1:${p}`, join(here, 'preview.php')], {
        cwd: here,
        env: { ...process.env, TEME_ROOT: root },
        stdio: ['ignore', log, log],
    }),
);
const stop = () => previews.forEach((preview) => preview.kill());
process.on('exit', stop);
process.on('SIGINT', () => process.exit(130));

let failed = false;
try {
    // A file, not a page: it answers as soon as the preview is up.
    for (let tries = 0, ready = 0; ready < ports.length; tries++) {
        const up = await fetch(`${at(ports[ready])}/favicon.ico`, {
            signal: AbortSignal.timeout(60_000),
        }).catch(() => null);
        if (up) {
            ready++;
            continue;
        }
        if (tries > 60) throw new Error('The preview did not start. See tests/browser/.saved/preview.log.');
        await new Promise((done) => setTimeout(done, 500));
    }
    const again = process.argv.includes('--saved');
    const wanted = Object.entries(pages).filter(
        ([name]) => !again || !existsSync(join(saved, `${name}.html`)),
    );
    if (wanted.length) {
        const from = Date.now();
        const save = async (p, name, path) => {
            const due = path.startsWith('/no-such') ? 404 : 200;
            const ask = () => fetch(at(p) + path, { signal: AbortSignal.timeout(200_000) });
            let answer = await ask();
            // Once more: a busy computer can run a page past PHP's time limit.
            if (answer.status !== due) answer = await ask();
            if (answer.status !== due) {
                const said = (await answer.text()).match(
                    /const markdown = '# ([^\n]{0,400}?)(?:\\n\\nPHP|')/,
                )?.[1];
                const why =
                    said ??
                    readFileSync(logged, 'utf8')
                        .match(/PHP Fatal error.*/g)
                        ?.at(-1) ??
                    '';
                throw new Error(`${path} answered ${answer.status}, not ${due}. ${why}`);
            }
            const html = (await answer.text()).replaceAll(`127.0.0.1:${p}`, `127.0.0.1:${port}`);
            writeFileSync(join(saved, `${name}.html`), html);
        };
        const count = wanted.length;
        await Promise.all(
            ports.map(async (p) => {
                for (let next = wanted.shift(); next; next = wanted.shift()) await save(p, ...next);
            }),
        );
        console.log(`${count} pages saved in ${Math.round((Date.now() - from) / 1000)}s`);
    }
    // Together, each one's words printed when it ends.
    await Promise.all(
        (asked.length ? asked : all).map(async (check) => {
            const from = Date.now();
            const run = spawn(process.execPath, [join(here, `${check}.mjs`)]);
            let said = '';
            for (const stream of [run.stdout, run.stderr]) stream.on('data', (words) => (said += words));
            const code = await new Promise((done) => run.on('close', done));
            failed ||= code !== 0;
            const took = Math.round((Date.now() - from) / 1000);
            console.log(`\n${check}\n${said}${check}: ${code === 0 ? 'good' : 'FAILED'}, ${took}s`);
        }),
    );
} catch (error) {
    failed = true;
    console.error(error.message);
}
stop();
console.log(failed ? '\nSomething failed.' : '\nAll good.');
process.exit(failed ? 1 : 0);
