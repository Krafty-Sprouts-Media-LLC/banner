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
