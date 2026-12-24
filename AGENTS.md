# AGENTS.md: Banner

Read this before changing the theme. The workshop's own rules are in `../../AGENTS.md`.

## What this is

A magazine theme for Teme (`krafty-sprouts/banner`, code `banner`), designed for animalofthings.com and meant for any Teme site. A title's length picks its size, so long titles don't break the page.

`PLAN.md` says what is done, what is next, what the owner decided and where Teme falls short. `README.md` is for the people who run a site.

## Where things are

| Path | What |
|---|---|
| `teme-theme.json` | The manifest: colours, fonts, menus, regions, settings, version |
| `views/layouts/base.blade.php` | Every page's frame |
| `views/templates/` | One file for each kind of page. `index` is the floor for those not drawn yet |
| `views/partials/` | The pieces. Each opens with a comment saying what it is given |
| `views/cards/featured-posts.blade.php` | Teme's Featured posts card as a front page section, a list on the black band, or a sidebar list |
| `views/partials/headline.blade.php` | The headline rule: a title's length to `data-fit` |
| `assets/css/theme.css`, `assets/js/theme.js` | The sources |
| `public/build/` | What `node build.mjs` writes. Committed, never edited by hand |
| `tests/` | The checks, below |
| `../../Demo/banner/` | The approved design as working pages. Not in this repository: it holds a site's own articles |


## Rules

1. **One stage at a time.** Build only the stage the owner said yes to, show it, and stop.
2. **The design and the theme match.** A change the owner asks for goes into both, or into `PLAN.md` with the reason.
3. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in `docs/reference/theme.md`. Never Teme's own `App\` classes. The one exception is `tests/browser/preview.php`, which never ships.
4. **No Tailwind, no Alpine, no libraries, no inline scripts.** Pages work with no script; the script only adds to them.
5. **Every headline goes through the headline partial.** Never set a title's size by hand.
6. **Ads belong to no network.** The places are regions, and an empty one takes no room.
7. **Invent nothing for the site:** no slogans, counts, menus or made-up links.
8. **Every printed word goes through `__()`,** in plain English and as a whole phrase with a `:place` for each name, never in pieces, and every direction is logical (`inline-start`, never `left`).
9. **Never commit a site's articles, people or pictures.** This repository is public.
10. **Never run Teme's tests on balafama.** They empty its database.
11. **A release waits for the owner's yes, every time.** On the yes: date the changelog's heading (`## 1.2.3 - dd/MM/yyyy`), commit, push, then `git tag -a v1.2.3 -m "Banner 1.2.3"` and push the tag. The workflow checks it and publishes the release. Never move or delete a pushed tag.

A gap in Teme goes on temecms/teme's issues and into `FINDINGS.md`, never worked around in silence.

## Change and check it

```bash
node build.mjs                           # after any change to assets/
php tests/logic/run.php                  # the headline rule
php tests/logic/opening.php              # when an excerpt is shown over the text
node tests/words.mjs                     # every word can be translated, and lang/en.json lists them (--write puts it right)
node tests/version.mjs                   # one version, within Teme's budgets
node tests/browser/run.mjs               # every page, at three widths, and what the script does
node tests/browser/run.mjs --saved sweep # one check, on the pages saved last time
node tests/browser/real.mjs              # some 70 real articles that hold every kind of block; minutes, so run it before a release
node tests/browser/screenshots.mjs       # the pictures in screenshots/, all made up, with the preview running
node tests/browser/preview.mjs           # balafama wearing Banner, at http://127.0.0.1:8312/. Ctrl+C stops it
```

The preview is read-only: it wears Banner, with made-up menus, in its own memory only. Add `?fill` for made-up cards, titles and ads in every place, `?fill&counts=1,2,6` for sections of those sizes, `?few` and `?none` for a new site, `?fill` or `?one` on a list, `?off` for every setting switched, `?long` for texts 40% longer, `?bare` for no menus, `?edge` for the awkward cases and `?sections=25` for that many sections. Balafama's own theme is never changed.

And from `balafama/`: `TEME_THEME_PATHS=workshop/themes/banner php artisan teme:theme:check banner`.

`BANNER_STORIES=<folder>` gives `real.mjs` articles from another site, as `stories.json` and `contents.json`. Keep that folder out of this repository.

The checks measure; they don't see. Look at the changed pages yourself, on a phone and a computer.

## Talking to the owner

Plain words, no jargon, short. Say what was not checked.
