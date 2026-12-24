# Banner Stage 1 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** A Teme theme, `banner`, that draws the frame of every page and the article page as the approved demo shows them, running on balafama straight from its folder.

**Architecture:** Blade views that read only Teme's view data and `<x-teme::…>` components; one plain stylesheet and one plain script, built by a package-free `build.mjs`; every place for the owner's content is a menu, a region or a setting. Headline sizes come from one partial that turns a title's length into a `data-fit` value the stylesheet reads.

**Tech Stack:** PHP 8.4 Blade (Teme 2.2.0, contracts 1.x), CSS with container queries, vanilla JavaScript, Node for the build and the checks. No Tailwind, no Alpine, no libraries.

**Spec:** `../../../PLAN.md` (the owner's decisions and Teme's gaps) and the working demo in `workshop/Demo/banner/` (`banner.css`, `banner.js`, `build.mjs`, `frame.mjs`). Where this plan gives no value, the demo's value is the spec.

## Global Constraints

- Work only in `workshop/themes/banner/`. Never edit `balafama/` outside `workshop/`, never read or copy `balafama/.env`.
- Never run Teme's own tests, `migrate:*` (except forward `migrate`), `db:*` or `config:cache` on balafama.
- Read only what `balafama/docs/reference/theme.md` lists. Never `App\…` classes. The one exception is `tests/browser/preview.php`, which never ships.
- Manifest: `"code": "banner"` (the folder's name), `"requires": { "teme": ">=1.23.0 <2.0" }`, `"license": "MIT"`, `"author": "Krafty Sprouts Media, LLC"`.
- No inline `<script>`, no `on…=` attributes. Pages work with the script off; the script only adds to them.
- Exactly one `<h1>` on every page. On the home page it is the site's name; elsewhere the page's title.
- Every printed word goes through `__()` with the English sentence as its key.
- Budgets, gzip level 9: stylesheet 15 KB, script 20 KB. The demo's are 9.5 KB and 3.5 KB.
- Fonts and icons are self-hosted. Nothing loads from another host.
- Logical CSS properties (`inline-start`, not `left`). Never write `dir` or `lang`.
- An ad place is a region with the word "Advertisement" over it, and draws nothing while empty. No ad code in the theme.
- Never commit a site's articles, people or pictures. `design/` and `tests/browser/saved/` are git-ignored.
- Every view opens with a comment saying what it draws and what it is given. Every change other than documentation bumps `version` and adds a `CHANGELOG.md` heading.
- Colours: `base #ffffff`, `contrast #111318`, `muted #4a4f5a`, `rule #c9cdd6`, `accent #ffd60a`, `on-accent #111318`; surface `#eef0f3` and dark `#111318` as `custom_tokens`.
- Commit after every task, Conventional Commits, ending with `Co-Authored-By: Claude Fable 5.2 <noreply@anthropic.com>`.
- Stop after Task 9 and show the owner. Stage 2 starts only on their yes.

## Review Focus

1. **A story with no picture.** The article page and every card must look finished: no empty box, no broken image. Test in Task 6 (article) and Task 3 (card).
2. **A title with no spaces to break at, or 200 characters long.** It must wrap inside its card and never scroll the page sideways. Test in Task 3.
3. **No menus chosen, and empty regions.** `$navigation['primary']` is null on a new site. The header, bar, phone menu and footer must draw without them, and an empty ad place must leave no gap. Test in Task 4.
4. **A writer with no account.** `Person::$url` is `''` and `$picture` is null. The byline and the writer box must show the name as plain text and initials for the picture. Test in Task 6.
5. **Comments off.** `$page->comments` is null. No heading, no form, and the "comments" link at the top is gone. Test in Task 7.

---

## File Structure

| Path | Responsibility |
|---|---|
| `teme-theme.json` | Manifest: tokens, fonts, image contexts, menus, regions, settings |
| `composer.json`, `LICENSE`, `.gitignore`, `.gitattributes` | Package files, as Wari's |
| `AGENTS.md`, `CLAUDE.md`, `README.md`, `CHANGELOG.md`, `FINDINGS.md` | The theme's documents, as Wari's |
| `build.mjs` | Writes `public/build/` from `assets/`; copied from Wari |
| `assets/css/theme.css` | The one stylesheet, ported from the demo's `banner.css` |
| `assets/js/theme.js` | The one script, ported from the demo's `banner.js` |
| `public/fonts/` | Self-hosted woff2 files and their licences |
| `views/layouts/base.blade.php` | Every page's frame |
| `views/templates/index.blade.php` | The floor for kinds of page not drawn yet |
| `views/templates/single.blade.php` | An article or a page |
| `views/partials/headline.blade.php` | A headline with its `data-fit` |
| `views/partials/card.blade.php` | A story as a card, in four kinds |
| `views/partials/ad.blade.php` | One ad place |
| `views/partials/header.blade.php`, `bar.blade.php`, `panels.blade.php`, `footer.blade.php` | The frame's pieces |
| `views/partials/follow.blade.php`, `mark.blade.php`, `icon.blade.php` | Social links and icons |
| `views/partials/byline.blade.php`, `share.blade.php`, `writer.blade.php`, `contents.blade.php`, `comments.blade.php` | The article's pieces |
| `tests/logic/run.php`, `tests/logic/titles.json` | Runs the headline partial's own code on sample titles |
| `tests/version.mjs` | One version everywhere, within the budgets; copied from Wari |
| `tests/browser/preview.php`, `lib.mjs`, `run.mjs`, `sweep.mjs` | balafama wearing Banner, read-only, and checks on its pages; adapted from Livery |

---

### Task 1: The package, and a page that loads

**Files:**
- Create: `teme-theme.json`, `composer.json`, `LICENSE`, `.gitignore`, `.gitattributes`, `AGENTS.md`, `CLAUDE.md`, `README.md`, `CHANGELOG.md`, `FINDINGS.md`, `build.mjs`, `assets/css/theme.css`, `assets/js/theme.js`, `views/layouts/base.blade.php`, `views/templates/index.blade.php`
- Test: `tests/version.mjs`, `tests/browser/preview.php`, `tests/browser/lib.mjs`, `tests/browser/run.mjs`, `tests/browser/sweep.mjs`

**Interfaces:**
- Produces: the layout `theme::layouts.base` with one section, `main`, and an optional section `no-ads`; the preview at `http://127.0.0.1:8199/`; `node tests/browser/run.mjs [check…]`; the check `sweep`, which every later task adds assertions to.

- [ ] **Step 1: Copy the checks.** Copy `../wari/tests/version.mjs` unchanged. Copy `../livery/tests/browser/{preview.php,lib.mjs,run.mjs,sweep.mjs}`; in them replace `livery` with `banner`, the port with `8199`, and the made-up menus and regions with Banner's (Task 4's names). In `lib.mjs` set `pages` to the home page and one article with a long title.

- [ ] **Step 2: Write the failing check.** In `sweep.mjs`, for every page in `pages` at widths 375, 768 and 1366:

```js
assert(status === 200, `${page} answers 200`);
assert(count('h1') === 1, `${page} has one h1`);
assert(doc.scrollWidth <= doc.clientWidth, `${page} does not scroll sideways at ${width}`);
assert(count('script:not([src])') === 0, `${page} has no inline script`);
```

- [ ] **Step 3: Run it.** `node tests/browser/run.mjs sweep`. Expected: FAIL, "No theme called banner".

- [ ] **Step 4: Write the manifest.** Keys as Wari's, with these values:

```json
"layout": { "content": 760, "wide": 880, "full": null },
"per_page": 11,
"breadcrumbs": true,
"images": {
    "content": "(min-width: 69rem) 760px, 100vw",
    "wide": "(min-width: 69rem) 880px, 100vw",
    "feature": "(min-width: 69rem) 880px, 100vw",
    "cover": "(min-width: 56rem) 820px, 100vw",
    "card": "(min-width: 56rem) 400px, (min-width: 37.5rem) 50vw, 100vw",
    "row": "(min-width: 37.5rem) 300px, 100vw",
    "thumb": "148px",
    "avatar": "128px",
    "logo": "480px"
},
"navigations": {
    "primary": "Section bar: your sections",
    "network": "Publisher line: your sister sites",
    "footer": "Footer: pages such as About and Contact",
    "social": "Follow icons"
},
"regions": {
    "beside": { "label": "Beside the article, such as most read", "max": 4 },
    "after-content": { "label": "After the article", "max": 5 },
    "ad-top": { "label": "Above the header, every page", "group": "Ad placements", "size": "970x90", "max": 3 },
    "ad-beside": { "label": "Beside the article, first", "group": "Ad placements", "size": "300x250", "max": 3 },
    "ad-beside-stay": { "label": "Beside the article, staying in view, computers only", "group": "Ad placements", "size": "300x250", "minWidth": 1101, "max": 3 },
    "ad-end": { "label": "Above the footer, every page", "group": "Ad placements", "size": "970x250", "max": 3 }
}
```

Settings, all `fieldset: "site"` unless said: `publisher` (text, default `""`), `about` (textarea, default `""`, "A line about the site, shown in the footer"), `use_brand_colour` (boolean, default `false`), and in `fieldset: "content"`: `show_share`, `show_contents`, `show_progress`, `show_writer` (boolean, default `true` each).

- [ ] **Step 5: Write `base.blade.php` and `index.blade.php`.** The base is `<x-teme::document>` holding, in order: the skip link, `partials.ad` for `ad-top` unless the page has a `no-ads` section, `<main id="main" tabindex="-1">` with `@yield('main')`, and `partials.ad` for `ad-end`. On the home page `main` opens with `<h1 class="vh">{{ $site->name }}</h1>` until Task 4 moves the h1 to the header. `index.blade.php` is Wari's, with Banner's name.

- [ ] **Step 6: Build and check.**

Run: `node build.mjs && node tests/version.mjs && node tests/browser/run.mjs sweep`
Expected: PASS on all three.

Run from `balafama/`: `TEME_THEME_PATHS=workshop/themes/banner php artisan teme:theme:check banner`
Expected: no errors.

- [ ] **Step 7: Commit.** `git init`, then `feat: start Banner with its package and a page that loads`.

---

### Task 2: Fonts, colours and the base styles

**Files:**
- Create: `public/fonts/*.woff2`, `public/fonts/OFL-*.txt`
- Modify: `teme-theme.json` (`fonts`, `tokens`, `custom_tokens`), `assets/css/theme.css`

**Interfaces:**
- Produces: custom properties `--teme-base`, `--teme-contrast`, `--teme-muted`, `--teme-rule`, `--teme-accent`, `--teme-on-accent`, `--teme-surface`, `--teme-dark`, `--teme-font-heading`, `--teme-font-body`, and Banner's own `--name` (the site-name face) and `--read` (the reading face); classes `.wrap`, `.vh`, `.button`, `.avatar`.

**Needs the owner's yes first:** downloading the fonts. Ask, naming the four families and the source (Fontsource packages, as Egberipiribo used), before Step 2.

- [ ] **Step 1: Write the failing check.** In `sweep.mjs`:

```js
assert(await fontLoaded('800 20px "Sofia Sans Condensed"'), 'the headline face loads from this site');
assert(requests.every((url) => new URL(url).host === new URL(site).host), 'nothing loads from another host');
```

- [ ] **Step 2: Add the fonts.** Latin and Latin Extended subsets only, variable where the family has it: Sofia Sans Condensed (`wght 500 900`, preloaded), Sofia Sans Extra Condensed (`900`), Sofia Sans (`400 700`), Source Serif 4 (`400 700`, roman and italic). Declare each in `fonts` with `"face": true` except the preloaded one, as Wari does.

- [ ] **Step 3: Port the base styles** from the demo's `banner.css`: the reset, `.wrap` (max 1312px, gutter 32px, 16px under 900px), `.vh`, `.skip`, `.button`, `.avatar`, focus rings, `::selection`. Replace every raw colour with a token.

- [ ] **Step 4: Run.** `node build.mjs && node tests/browser/run.mjs sweep`. Expected: PASS.

- [ ] **Step 5: Commit.** `feat: self-hosted fonts, colours and base styles`.

---

### Task 3: The headline rule and the story card

**Files:**
- Create: `views/partials/headline.blade.php`, `views/partials/card.blade.php`, `views/partials/story-list.blade.php`, `tests/logic/run.php`, `tests/logic/titles.json`
- Modify: `views/templates/index.blade.php`, `assets/css/theme.css`

**Interfaces:**
- Produces:
  - `@include('theme::partials.headline', ['title' => string, 'url' => ?string, 'level' => int])` → `<h{level} class="hed" data-fit="s|m|l|xl">`, with the title inside a link when `url` is neither null nor `''`.
  - `@include('theme::partials.card', ['item' => ListingItem, 'kind' => 'top'|'mini'|'wide'|'row', 'level' => int, 'section' => bool, 'author' => bool, 'dek' => bool])`.
  - `partials.story-list`, given `$items`, a list of `ListingItem`: a grid of `card` of kind `top`. The floor template draws the newest six posts with it, through `<x-teme::items type="post" :limit="6" partial="partials.story-list" />`, so the home page has stories to check until stage 2 gives it its own template.
  - The first `@php` block of `headline.blade.php` sets `$fit` from `$title`. `tests/logic/run.php` runs that block, as Livery's does.

- [ ] **Step 1: Write the failing test.** `tests/logic/titles.json` holds `[title, expected]` pairs; `run.php` runs the partial's first `@php` block on each and compares.

```json
[
  ["11 Birds With Red Eyes", "s"],
  ["Types of Eagles in Colorado", "s"],
  ["Michigan Law Gives You 48 Hours to Report a Stray Dog You Find", "m"],
  ["Iowa Lets You Keep a Road-Killed Deer, but Only After Law Enforcement Issues You a Salvage Tag", "l"],
  ["West Virginia Lets You Hunt Possums Year-Round, but Killing a Nuisance Possum Without a Damage Permit Can Still Get You Cited", "xl"],
  ["", "s"],
  ["Ölçülü başlık: çok baytlı harfler tek sayılır, 45 karakter", "m"]
]
```

The last pair pins `mb_strlen`: the title is 58 characters and more bytes.

- [ ] **Step 2: Run it.** `php tests/logic/run.php`. Expected: FAIL, "headline.blade.php has 0 @php blocks, not 1".

- [ ] **Step 3: Write `headline.blade.php`.** The rule: `mb_strlen($title)` up to 45 is `s`, up to 80 `m`, up to 108 `l`, longer `xl`.

- [ ] **Step 4: Run it.** `php tests/logic/run.php`. Expected: 7 passes.

- [ ] **Step 5: Write `card.blade.php` and port the card styles** (`.hed` and its four `data-fit` values, `.card`, `.card.top`, `.card.mini`, `.card.wide`, `.rowcard`, `.dek`, `.meta`, and the tablet and phone rules) from the demo. The picture is `<x-teme::image :id="$item->image->id" context="…" :decorative="true" />`, cropped by the stylesheet to 3:2. With no picture a `top` card is the tinted text card and a `row` card is the `nopic` row. `dek` prints `$item->standfirst` only when it is not null. `author` prints the first of `$item->authors`, linked only when its `url` is not `''`.

- [ ] **Step 6: List stories on the floor template, and write the browser check.** Add the `<x-teme::items>` line above to `index.blade.php`. In `sweep.mjs`, on the home page:

```js
for (const hed of all('.hed')) {
    const n = [...hed.textContent.trim()].length;
    assert(hed.dataset.fit === (n <= 45 ? 's' : n <= 80 ? 'm' : n <= 108 ? 'l' : 'xl'), `fit matches the title's length: ${hed.textContent.slice(0, 40)}`);
    assert(lines(hed) <= (width < 900 ? 5 : 4), `at most ${width < 900 ? 5 : 4} lines at ${width}`);
}
assert(all('.card img').every((img) => img.naturalWidth > 0), 'no broken picture');
```

`preview.php` has no such switch yet, so add one: with `?edge` it gives `partials.story-list` two made-up stories besides the real ones, one whose title is a single 60-character word and one of 200 characters, both with no picture. Assert the page does not scroll sideways with `?edge` at 375, and that neither card holds an `<img>`.

- [ ] **Step 7: Run.** `node build.mjs && php tests/logic/run.php && node tests/browser/run.mjs sweep`. Expected: PASS.

- [ ] **Step 8: Commit.** `feat: headlines sized by their title's length, and the story card`.

---

### Task 4: The header, the section bar and the panels

**Files:**
- Create: `views/partials/header.blade.php`, `bar.blade.php`, `panels.blade.php`, `follow.blade.php`, `mark.blade.php`, `icon.blade.php`, `ad.blade.php`
- Modify: `views/layouts/base.blade.php`, `assets/css/theme.css`, `assets/js/theme.js`

**Interfaces:**
- Consumes: `.wrap`, `.vh`, tokens (Task 2).
- Produces: `@include('theme::partials.ad', ['region' => string])`; `@include('theme::partials.icon', ['name' => string, 'size' => int])`; `@include('theme::partials.follow', ['words' => bool])`; the body class `stuck`, set by the script once the masthead has scrolled away; `<dialog id="menu">` and `<dialog id="search">`, opened by any `[data-open="menu|search"]` and closed by `[data-close]`.

- [ ] **Step 1: Write the failing check.** In `sweep.mjs`:

```js
assert(lines('.mast .name') === 1 || width < 900, 'the site name is on one line');
assert(lines('.bar-name') === 1, 'the name in the bar is on one line');
assert(count('h1') === 1, 'still one h1');
click('[data-open="menu"]'); assert(open('#menu'), 'the menu opens');
click('#menu [data-close]'); assert(!open('#menu'), 'and closes');
assert(smallTargets().length === 0, 'every link and button is at least 44px tall');
```

and, with `?bare` (no menus, no regions): `status === 200`, `count('.ad') === 0`, `count('.bar nav a') === 0`, and the page does not scroll sideways.

- [ ] **Step 2: Run it.** Expected: FAIL, "the site name is on one line" (no header yet).

- [ ] **Step 3: Write the partials.**
  - `ad.blade.php`: Wari's, unchanged.
  - `icon.blade.php`: one inline SVG per `name` (`search`, `menu`, `close`, `caret`, `arrow-up`, `arrow-right`, `link`, `share`, `comment`, `globe`), from Phosphor Bold (MIT), `aria-hidden="true"`.
  - `mark.blade.php` and `follow.blade.php`: Wari's, with Pinterest and Telegram read from the address; add Threads, LinkedIn and Instagram marks.
  - `header.blade.php`: the publisher line (Wari's `top-line` logic without the date), then the masthead: the search form (`GET` to `$site->url`, field `name="s"`), the name (`$site->logo` through `<x-teme::image context="logo">` when set, else `$site->name`; an `<h1>` on the home page, a `<p>` elsewhere), `$site->tagline`, and `follow`.
  - `bar.blade.php`: the menu button, the small name, the `primary` menu's top-level links with `aria-current="page"` where `current`, and the search button. Draw the links only when `$navigation['primary']` is not null.
  - `panels.blade.php`: the two dialogs. The menu holds the search form, `primary` in two columns, `footer` and `follow`. The search dialog holds `<x-teme::search-overlay id="banner-search" />`.

- [ ] **Step 4: Port the styles and the script.** From the demo: `.head`, `.util`, `.publisher`, `.mast`, `.find`, `.follow`, `.bar`, the dialogs, and their smaller-screen rules; from `banner.js` the `IntersectionObserver` that sets `stuck` and the click handler for `data-open` and `data-close`. Remove the home page's hidden h1 from `base.blade.php`.

- [ ] **Step 5: Run.** `node build.mjs && node tests/browser/run.mjs sweep`, and `teme:theme:check banner` from `balafama/`. Expected: PASS, no errors.

- [ ] **Step 6: Commit.** `feat: the header, the section bar, the phone menu and search`.

---

### Task 5: The footer

**Files:**
- Create: `views/partials/footer.blade.php`
- Modify: `views/layouts/base.blade.php`, `assets/css/theme.css`

**Interfaces:**
- Consumes: `partials.follow`, `partials.icon` (Task 4).

- [ ] **Step 1: Write the failing check.** Add a switch to `preview.php`: `?sections=N` gives `primary` that many made-up links.

```js
for (const n of [3, 7, 12, 25]) {
    const doc = await load(`/?sections=${n}`, 1366);
    assert(doc.scrollWidth <= doc.clientWidth, `${n} sections: no sideways scroll`);
    assert(columnsOf('.foot .sections li') === (n <= 6 ? 1 : n <= 16 ? 2 : 5), `${n} sections: the right number of columns`);
    assert(!overlaps('.foot .about .name', '.foot .sections'), `${n} sections: the name does not run into the list`);
}
```

- [ ] **Step 2: Run it.** Expected: FAIL, no `.foot`.

- [ ] **Step 3: Write `footer.blade.php`.** The yellow band: a heading, "Looking for something?", and the search form. Then four columns, each drawn only when it has something: the name with `$themeSettings['about']` and `follow` with words; `primary` as "Sections"; `footer` as "The site"; `network` as "Our publications". Then `© {{ $site->year }} {{ $themeSettings['publisher'] ?: $site->name }}` and a "Back to top" link to `#top`. Port `.seek`, `.cols`, `.about`, `.col`, `.base` and the `:has()` rules that change the columns.

- [ ] **Step 4: Run.** Expected: PASS.

- [ ] **Step 5: Commit.** `feat: the footer, which adapts to the number of sections`.

---

### Task 6: The article page

**Files:**
- Create: `views/templates/single.blade.php`, `views/partials/byline.blade.php`, `share.blade.php`, `writer.blade.php`, `contents.blade.php`
- Modify: `assets/css/theme.css`, `assets/js/theme.js`

**Interfaces:**
- Consumes: `partials.headline`, `partials.card` (Task 3), `partials.ad`, `partials.icon` (Task 4).
- Produces: `@include('theme::partials.share', ['title' => string, 'url' => string, 'words' => bool])`; `[data-copy="…"]`, which the script copies; `.progress i`, whose `scale` the script sets; `.contents a.here`.

- [ ] **Step 1: Write the failing check.** On the long-title article at 1366:

```js
assert(lines('h1.hed') <= 3, 'the headline takes three lines at most');
assert(gap('.prose', '.side') <= 64, 'no empty strip between the text and the sidebar');
assert(count('.contents a') === count('.prose h2'), 'the contents list has one link for each main heading');
scrollTo('.prose h2:nth-of-type(2)'); assert(text('.contents .here') === text('.prose h2:nth-of-type(2)'), 'it marks the part being read');
assert(count('.share-list a[href^="https://www.facebook.com/sharer"]') >= 1, 'there is a Facebook share link');
```

and on a story with no picture and a writer with no account (`?edge`): `count('.hero') === 0`, `count('.byline a') === 0`, `text('.writer .avatar').length === 2`.

- [ ] **Step 2: Run it.** Expected: FAIL, the article falls to `index`.

- [ ] **Step 3: Write `single.blade.php`.** In order: the yellow band with `<x-teme::around-title where="before" />`, `headline` at level 1 with no link, `<x-teme::around-title where="after" />`, `byline`, the "comments" link when `$page->comments !== null`, and `share` without words when `show_share`. Then two columns:
  - Main: the lead picture whole (`context="feature"`, `:priority="true"`) when `$page->lead !== null && $page->leadIsFeatured`, with its caption and credit; `$page->shownFields('before')`; the share rail; `{!! $page->bodyHtml !!}`; `$page->shownFields('after')`; tags; `share` with words and the Copy row; `writer` when `show_writer`; `<x-teme::region name="after-content" />`; `comments` (Task 7).
  - Side, drawn only when something fills it: `<x-teme::region name="beside" />`, `ad` for `ad-beside`, then a sticky group of `contents` (when `show_contents` and `$page->headings` has three or more at level 2) and `ad` for `ad-beside-stay`.
  - Under both: "Read next", up to three `card` of kind `top` from `$page->related`, drawn only when it is not empty.
  - The progress line is in the bar, when `show_progress`. A page (`$page->type === 'page'`) draws no byline, writer box, sidebar or Read next.

  The share addresses are `$site->url` joined to `$page->url`. Confirm in the preview that the joined address is right before relying on it; if `$page->url` is already absolute, use it alone and note it in `FINDINGS.md`.

- [ ] **Step 4: Write the small partials.** `byline`: each of `$page->authors` (linked only when `url !== ''`), the kicker, `publishedText`, and `updatedText` when not null. `writer`: for the first author, the picture (`$picture['url']`) or two initials, the name, `bio` when not null, and a link to their page when they have one. `contents`: an ordered list of the level-2 `$page->headings`, each `<a href="#{{ $h['id'] }}">`.

- [ ] **Step 5: Port the styles and the script.** From the demo: `.story .band`, `.byline`, `.acts`, `.share-list`, `.with-side`, `.read-row`, `.rail`, `.prose` (including tables scrolled inside their own box with CSS on `.prose table`'s wrapper that core writes, not by editing the HTML), `.share-end`, `.copy-row`, `.writer`, `.box`, `.contents`, `.progress`, `.stay`; from `banner.js` the copy button and the scroll handler for the progress line and `.here`.

- [ ] **Step 6: Run.** `node build.mjs && node tests/browser/run.mjs sweep && node tests/version.mjs`, and `teme:theme:check banner`. Expected: PASS, no errors, within the budgets.

- [ ] **Step 7: Commit.** `feat: the article page with its sidebar, sharing and contents list`.

---

### Task 7: Comments

**Files:**
- Create: `views/partials/comments.blade.php`
- Modify: `views/templates/single.blade.php`, `assets/css/theme.css`

**Interfaces:**
- Consumes: `$page->comments` (`CommentsView`): `count`, `open`, `items` (each `CommentView` with `name`, `url`, `byAuthor`, `initials`, `iso`, `dateText`, `bodyHtml`, `permalink`, `replyUrl`, `replies`, `removed`), `pagination`, `form`.

- [ ] **Step 1: Write the failing check.** On an article with comments:

```js
assert(count('#comments .comment') === expected.comments, 'every comment is drawn');
assert(count('#comments .comment.reply') === expected.replies, 'replies are set in');
assert(count('#comments form[data-teme-form]') === 1, 'the form is core’s');
```

and on one with comments off: `count('#comments') === 0` and `count('.jump') === 0`.

- [ ] **Step 2: Run it.** Expected: FAIL, no `#comments`.

- [ ] **Step 3: Write `comments.blade.php`.** Follow `balafama/themes/default/views/partials/comments.blade.php` for the `data-teme-*` hooks core's script needs, and keep every one. Draw the count, a "Leave a comment" link to the form when `open`, the thread (each comment: `initials` in an avatar, `name`, a "Staff" mark when `byAuthor`, `dateText` linked to `permalink`, `bodyHtml`, a Reply link to `replyUrl`; `replies` nested; a `removed` comment as a quiet line), the pagination, and `<x-teme::comment-form :form="$page->comments->form" />` when `open`. Port `.comments`, `.comment`, `.who`, `.staff`, `.said`, and style core's form fields to match the demo's `.respond`.

- [ ] **Step 4: Run.** Expected: PASS.

- [ ] **Step 5: Commit.** `feat: comments drawn in Banner's style, with core's form`.

---

### Task 8: Words, right-to-left and the theme check

**Files:**
- Create: `lang/en.json`
- Modify: any view the checks below name

- [ ] **Step 1: Write the failing checks.** A script, `tests/words.mjs`, that reads every view and fails on text between tags that is not inside `__()`, `{{ … }}` or a comment; and in `sweep.mjs`, with `?rtl`, a switch to add to `preview.php` that shares `direction` as `rtl` with every view: the page does not scroll sideways at 375 and 1366.

- [ ] **Step 2: Run them.** `node tests/words.mjs && node tests/browser/run.mjs sweep`. Expected: FAIL on whatever was missed.

- [ ] **Step 3: Fix what they name.** Wrap stray words in `__()`; replace any `left`, `right`, `margin-left` or `padding-right` in `theme.css` with its logical property. Write `lang/en.json` as `{}`: the keys are the English sentences.

- [ ] **Step 4: Run everything.**

Run: `node build.mjs && php tests/logic/run.php && node tests/version.mjs && node tests/words.mjs && node tests/browser/run.mjs`
Expected: PASS on all.

Run from `balafama/`: `TEME_THEME_PATHS=workshop/themes/banner php artisan teme:theme:check banner`
Expected: no errors. Record each warning in `FINDINGS.md` under "Good to know", with why it stands.

- [ ] **Step 5: Commit.** `fix: every word translatable, and right-to-left safe`.

---

### Task 9: Match the demo, write it up, and stop

**Files:**
- Modify: `PLAN.md`, `CHANGELOG.md`, `README.md`, `FINDINGS.md`

- [ ] **Step 1: Compare with the demo.** Open the preview's article page and the demo's `stories/roadkill-laws-in-iowa.html` side by side at 375, 768 and 1366. For the header, bar, band, sidebar, share block, writer box, comments and footer, list every difference. Fix each, or write it in `PLAN.md` under "Open" with the reason.

- [ ] **Step 2: File Teme's gaps.** For each row of `PLAN.md`'s "What Teme can't give a theme today" that stage 1 met, search `gh issue list --repo temecms/teme --state all --search "<words>"`; comment on an existing issue or open one (`type/enhancement`, `area/themes`, `when/later`), written as public text. Put its number in `FINDINGS.md`. Also report the two places the handbook disagrees with the code: sort order in `themes/template-data.md`, and the Custom HTML card in `themes/regions.md`.

- [ ] **Step 3: Update the documents.** `PLAN.md`: stage 1 "Done" with the date, stage 2 "Next". `CHANGELOG.md`: what stage 1 added, under `0.1.0 - not released`. `README.md`: what the theme draws so far and how to set up its menus, regions and settings.

- [ ] **Step 4: Run everything once more** (Task 8, Step 4). Expected: PASS.

- [ ] **Step 5: Commit, and stop.** `docs: stage 1 done`. Show the owner the preview's address and the list of differences. Do not start stage 2, create a GitHub repository or release without their yes.
