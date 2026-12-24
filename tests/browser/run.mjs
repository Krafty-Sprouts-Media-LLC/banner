// Banner's browser checks, on balafama's real content: node tests/browser/run.mjs
// Name one or more to run only those: node tests/browser/run.mjs ads parity
// --saved uses the pages saved last time, for a second look after changing a check rather than the theme.
//
// It starts a private, read-only preview (preview.php), saves each page once, runs the checks on the copies one after
// another, and stops the preview. It needs Chrome, balafama's database, and Teme's node_modules.
import { spawn, spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, openSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { pages, php, port, root, saved, site } from './lib.mjs';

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

const taken = await fetch(site, { signal: AbortSignal.timeout(1500) }).then(
    () => true,
    (e) => e.name === 'TimeoutError',
);
if (taken) {
    console.error(`Something already answers at ${site}. Stop it, or set BANNER_PORT.`);
    process.exit(2);
}
mkdirSync(saved, { recursive: true });
const logged = join(saved, 'preview.log');
const log = openSync(logged, 'w');
const preview = spawn(
    php,
    ['-d', 'max_execution_time=180', '-S', `127.0.0.1:${port}`, join(here, 'preview.php')],
    { cwd: here, env: { ...process.env, TEME_ROOT: root }, stdio: ['ignore', log, log] },
);
const stop = () => preview.kill();
process.on('exit', stop);
process.on('SIGINT', () => process.exit(130));

let failed = false;
try {
    // A file, not a page: it answers as soon as the preview is up.
    for (let tries = 0; ; tries++) {
        const up = await fetch(`${site}/favicon.ico`, { signal: AbortSignal.timeout(60_000) }).catch(
            () => null,
        );
        if (up) break;
        if (tries > 60) throw new Error('The preview did not start. See tests/browser/.saved/preview.log.');
        await new Promise((done) => setTimeout(done, 500));
    }
    const again = process.argv.includes('--saved');
    const wanted = Object.entries(pages).filter(
        ([name]) => !again || !existsSync(join(saved, `${name}.html`)),
    );
    if (wanted.length) {
        const from = Date.now();
        for (const [name, path] of wanted) {
            const due = name.startsWith('missing') ? 404 : 200;
            const ask = () => fetch(site + path, { signal: AbortSignal.timeout(200_000) });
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
            writeFileSync(join(saved, `${name}.html`), await answer.text());
        }
        console.log(`${wanted.length} pages saved in ${Math.round((Date.now() - from) / 1000)}s`);
    }
    for (const check of asked.length ? asked : all) {
        console.log(`\n${check}`);
        const from = Date.now();
        const run = spawnSync(process.execPath, [join(here, `${check}.mjs`)], { stdio: 'inherit' });
        failed ||= run.status !== 0;
        console.log(
            `${check}: ${run.status === 0 ? 'good' : 'FAILED'}, ${Math.round((Date.now() - from) / 1000)}s`,
        );
    }
} catch (error) {
    failed = true;
    console.error(error.message);
}
stop();
console.log(failed ? '\nSomething failed.' : '\nAll good.');
process.exit(failed ? 1 : 0);
