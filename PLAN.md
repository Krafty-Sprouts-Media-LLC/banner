# Plan

What is done, what is next, and what the owner decided.

**The theme is built one stage at a time.** Each stage ends with something to look at, and the next starts only on the owner's yes.

Banner is a magazine theme for [Teme](https://github.com/temecms/teme), designed for animalofthings.com and meant for any Teme site. A banner headline is one that runs across the whole page; Banner sets its top story that way, and sizes every other headline by the length of its title, so long titles don't break the layout.

The approved design is the working demo in `workshop/Demo/banner/`. Open `index.html` there in a browser.

## Stages

| Stage | What | State |
|---|---|---|
| 0 | The design, the name and this plan | Done, 24/12/2026 |
| 1 | The frame of every page (header, section bar, phone menu, search, footer, top ad) and the article page with its sidebar, sharing and comments | Next, waiting for the owner's yes |
| 2 | The front page: top story, top row, a block for each section, Latest with page numbers, the ad places | |
| 3 | Category, tag, date, writer and search pages, plain pages and "page not found" | |
| 4 | The theme's settings, the reply and password pages, error pages, and every printed word ready for translation | |
| 5 | Checks on real content, screenshots and version 0.1.0 | |

The detailed steps for stage 1 are in `docs/superpowers/plans/2026-12-24-banner-stage-1.md`.

## Decided

**Name and look**

- The name is Banner. Couplet was dropped with the two-part headline it was named for.
- White pages, near-black text and one accent, yellow (`#ffd60a`), which a site can change under Settings › Design.
- Headlines are set in Sofia Sans Condensed, the site's name in Sofia Sans Extra Condensed, reading text in Source Serif 4.
- No dark mode in version 0.1.0. The design has none.

**Headlines**

- A title's length picks its size: up to 45 characters, up to 80, up to 108, and longer. The size is measured against the card the headline sits in.
- No headline is cut off. With the flagship's titles the demo needs five lines at most on a phone and four on a computer.
- Headlines in one row stay close in size.

**Every page**

- The header is one black block: the site's name in the middle, search on the left, follow icons on the right, then every section in a bar that stays at the top while scrolling.
- "A … publication" at the top opens the list of sister sites.
- The footer has a yellow search band, then the site's name and a line about it, the sections, the site's pages and the sister sites. The sections list adapts: one column for six or fewer, two for seven to sixteen, a row of its own for more.
- Phones get a bar with a menu button, the name and search. The menu is a full-height panel.

**Front page**

- The top story's headline runs across a yellow band, with its opening sentence and writer beside it, and its picture overlapping the band.
- Section names run across the top of their blocks in capitals, as on a category page. The side column for section names was dropped.
- Latest uses the category page's story list, with page numbers under it.
- One section sits on a light grey band, so the page isn't one run of white.

**Category and writer pages**

- One layout, a list: picture, headline, opening sentence, date and writer. The grid view was removed.
- A writer's page shows their name, bio, website and social icons.

**Article**

- The headline is on the yellow band with the writer, date, a link to the comments and share buttons.
- The text fills its column up to the sidebar.
- Share buttons appear at the top, beside the text on computers, and at the end with a Copy button.
- A contents list ("In this story") follows the reader in the sidebar, and a line under the bar shows how far they have read. Wari and Vervain have no contents list; Banner has one because the flagship's articles have many headings. A setting turns it off.
- Comments are drawn by the theme; the form is Teme's own.

**Ads**

Each place belongs to no ad network and takes no room while it is empty.

| Place | Computers | Phones |
|---|---|---|
| Above the header, every page | 970 × 90 | 320 × 100 |
| Front page, after the top stories | 970 × 90 | 300 × 250 |
| Front page, between sections | 970 × 250 | 300 × 250 |
| Front page, before Latest | 970 × 90 | 300 × 250 |
| Beside Latest, staying in view | 300 × 600 | 300 × 250, under the list |
| In a category's list, after the fifth story | 728 × 90 | 300 × 250 |
| Beside an article, twice | 300 × 250 | 300 × 250, after the article |
| Above the footer, every page | 970 × 250 | 300 × 250 |
| Inside the article | Ad Placr's work, not the theme's | the same |

## What Teme can't give a theme today

Checked against Teme 2.2.0's theme reference on 24/12/2026. Each gap gets an issue on temecms/teme before the stage that meets it, and a line in `FINDINGS.md`.

| In the demo | What Teme gives | What Banner will do |
|---|---|---|
| "Most read" on the front page, in the sidebar and on category pages | No view counts reach a theme. A plugin can draw its own list in a place the theme offers | Offer the places. They stay hidden until a plugin fills them |
| The Writers page | No list of all writers | Leave it out, and report the gap |
| Story counts, such as "All 2,473 stories" and "Search 14,235 stories" | Only the count of the list being shown | Drop the numbers: "All Dogs stories", "Search the stories" |
| A block for each section on the front page, written into the page | The owner adds a "Featured posts" card for each section, in the order they want | Style that card. The page must cope with any number of sections and stories |
| Newest and Oldest on a list | Newest, Most read and A to Z, as the site allows | Show the choices Teme gives |
| An opening sentence on every card | Only one a person wrote by hand | Every card must also look right with none |
| "More in this section" beside an article | Up to three related stories | Three under the article as "Read next". The sidebar place is the owner's to fill |
| A Pinterest icon | Teme names many networks, but not Pinterest | Read it from the link's address, as Wari does |
| A fixed picture shape | No crop a theme can ask for | Crop with the stylesheet. The article page shows the picture whole |

## Needs the owner's yes

- **The fonts.** The demo loads them from Google. The theme must carry its own copies, which means downloading four font families, all under the SIL Open Font License.
- **A public repository** on GitHub for the theme, as Wari and Vervain have.
- **Each stage**, before it starts.
- **Each release.**

## Open

- **Which ad sizes the flagship will really use.** The table above is the design's. The ad network may want others.
- **A writer's social addresses.** Teme lets a writer show up to six links. The icons will be drawn from those, so each writer has to fill theirs in.
- **Tables and notes inside articles.** The demo styles a paragraph that starts with a bold label, such as "Key Insight:", as a tinted note. Livery does this too; whether Banner should is the owner's call in stage 1.
