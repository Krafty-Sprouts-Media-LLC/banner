// Banner's script. Every page works without it: it opens the menu and the search as panels, and brings the site's name
// into the bar once the header has scrolled away.
const $ = (q, el = document) => el.querySelector(q);

const mast = $('.mast');
if (mast)
    new IntersectionObserver((seen) => {
        const now = seen.at(-1);
        document.body.classList.toggle('stuck', !now.isIntersecting && now.boundingClientRect.top < 0);
    }).observe(mast);

addEventListener('click', (e) => {
    const open = e.target.closest?.('[data-open]');
    if (open) {
        e.preventDefault();
        const panel = document.getElementById(open.dataset.open);
        panel.showModal();
        if (open.dataset.open === 'search') $('input', panel).focus();
    }
    if (e.target.closest?.('[data-close]') || e.target.matches?.('dialog'))
        e.target.closest('dialog').close();
});
// The two openers are links that act as buttons, so the space bar works them too.
addEventListener('keydown', (e) => {
    if (e.key !== ' ' || !e.target.matches?.('a[data-open]')) return;
    e.preventDefault();
    e.target.click();
});

// Copy link, and the device's own share sheet where it has one: hidden until here, since neither works without a script.
const copied = document.createElement('p');
copied.className = 'vh';
copied.setAttribute('role', 'status');
for (const button of document.querySelectorAll('[data-copy], [data-share]')) {
    if (button.dataset.share !== undefined && !navigator.share) continue;
    button.closest('[hidden]').hidden = false;
    document.body.append(copied);
    button.addEventListener('click', async () => {
        if (button.dataset.share !== undefined) {
            navigator.share({ title: button.dataset.share, url: button.dataset.address }).catch(() => {});
            return;
        }
        await navigator.clipboard.writeText(button.dataset.copy);
        const words = $('span', button);
        const before = words.textContent;
        words.textContent = copied.textContent = button.dataset.done;
        button.classList.add('done');
        setTimeout(() => {
            words.textContent = before;
            copied.textContent = '';
            button.classList.remove('done');
        }, 2200);
    });
}

// While reading: the line under the bar fills, and the contents list marks the part on screen.
const prose = $('.story .prose');
if (prose) {
    const line = $('.progress i');
    const links = [...document.querySelectorAll('.contents a')];
    const heads = links.map((a) => document.getElementById(decodeURIComponent(a.hash.slice(1))));
    let waiting = false;
    const mark = () => {
        waiting = false;
        const box = prose.getBoundingClientRect();
        if (line)
            line.style.scale = `${Math.min(1, Math.max(0, (innerHeight / 2 - box.top) / box.height))} 1`;
        let now = -1;
        heads.forEach((head, i) => {
            if (head && head.getBoundingClientRect().top < 160) now = i;
        });
        links.forEach((a, i) => {
            a.classList.toggle('here', i === now);
            if (i === now) a.setAttribute('aria-current', 'true');
            else a.removeAttribute('aria-current');
        });
    };
    addEventListener(
        'scroll',
        () => {
            if (waiting) return;
            waiting = true;
            requestAnimationFrame(mark);
        },
        { passive: true },
    );
    mark();
}
