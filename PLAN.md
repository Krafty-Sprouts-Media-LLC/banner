# Plan

What is done, what is next, and what the owner decided.

**The theme is built one stage at a time.** Each stage ends with something to look at, and the next starts only on the owner's yes.

Banner is a magazine theme for [Teme](https://github.com/temecms/teme), designed for animalofthings.com and meant for any Teme site. A banner headline is one that runs across the whole page; Banner sets its top story that way, and sizes every other headline by the length of its title, so long titles don't break the layout.

The approved design is the working demo in `workshop/Demo/banner/`. Open `index.html` there in a browser.

## Stages

| Stage | What | State |
|---|---|---|
| 0 | The design, the name and this plan | Done, 24/12/2026 |
| 1 | The frame of every page (header, section bar, phone menu, search, footer, top ad) and the article page with its sidebar, sharing and comments | Done, 24/12/2026 |
| 2 | The front page: top story, top row, a block for each section, Latest with page numbers, the ad places | Done, 24/12/2026 |
| 3 | Category, tag, date, writer and search pages, plain pages and "page not found" | Done, 24/12/2026 |
| 4 | The theme's settings, the reply and password pages, error pages, and every printed word ready for translation | Done, 24/12/2026 |
| 5 | Checks on real content, screenshots and version 0.1.0 | Done, released 24/12/2026 |

The detailed steps are in `docs/superpowers/plans/`.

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
| Beside Latest and every list, staying in view | 300 × 600 | 300 × 250, under the list |
| In a category's list, after the fifth story | 728 × 90 | 300 × 250 |
| Beside an article, twice, and beside a list, once | 300 × 250 | The first only, after the article or list |
| Above the footer, every page | 970 × 250 | 300 × 250 |
| Inside the article | Ad Placr's work, not the theme's | the same |

## Where each part of the demo comes from

Checked against Teme 2.14.0 on 24/12/2026. What a theme is given hasn't changed since 2.2.0, but a **plugin** can now supply much of the rest, as a card the owner places in one of Banner's places. Read from Teme's documents and code, not yet tried: balafama runs 2.2.0.

| In the demo | In Teme 2.14.0 | What Banner does |
|---|---|---|
| "Most read" | A plugin can count visits and draw its own card. Teme's own counter plugin is planned ([#1048](https://github.com/temecms/teme/issues/1048)) but has no code yet | Offers the places, and styles a list in them |
| "More in this section" beside an article | A plugin's addition to a place is told the article's sections, so it can draw this | Offers the place. The theme itself draws up to three related stories as "Read next" |
| A block for each section on the front page | The owner adds a Featured posts card for each. The card doesn't tell the theme its category, so the name can't link to it ([#1403](https://github.com/temecms/teme/issues/1403)) | Styles that card for any number of stories. Its name links to the section when a story in it is filed under a section of that name |
| The Writers page | A plugin can list the writers' names, but not their page, bio or picture ([#1404](https://github.com/temecms/teme/issues/1404)) | Leaves it out for now |
| Story counts | Only for the list being shown ([#1405](https://github.com/temecms/teme/issues/1405)) | Drops the numbers elsewhere |
| An opening sentence on every card | Only an excerpt a person wrote ([#1406](https://github.com/temecms/teme/issues/1406)). A plugin's own card can make one | Shows an excerpt when there is one. Every card also looks right with none |
| Oldest first on a list | Newest, Most read and A to Z. More sorts are planned ([#790](https://github.com/temecms/teme/issues/790), [#1200](https://github.com/temecms/teme/issues/1200)) | Shows the choices Teme gives over every list, the front page's too. The site allows them under Settings › Reading |
| A Pinterest icon | Not named by Teme ([#1407](https://github.com/temecms/teme/issues/1407)) | Reads it from the link's address |
| A fixed picture shape | No crop a theme can ask for | Crops with the stylesheet. The article page shows the picture whole |

## Needs the owner's yes

- **A companion plugin** for Most read, More in this section and section blocks with opening sentences. It would be a project of its own, not part of the theme.
- **Each stage**, before it starts.
- **Each release.**

## Settled while building

- **The site's name sizes itself** by its length, so a short or a long name stays on one line. The demo only knew one name. A logo takes its place when the site has one.
- **With no script,** Menu and Search lead to the lists and the search in the footer.
- **The footer asks "Looking for something?"** The demo's words were about animals.
- **The writer's box** shows a writer's bio and page. Website and social links are only on a writer's own page, because Teme doesn't give them to an article.
- **Copy link** is one button among the share buttons. The demo also printed the address in a field.

- **The first seven stories** come from Teme's latest posts: the top story, three beside it and three in a row. Latest carries on after them, so nothing is drawn twice. Pinned posts come first.
- **"Also today" became "More stories".** The stories beside the top one aren't always from today, and pinned ones can be old.
- **A section's layout follows how many stories its card shows:** one is wide, two or three stand in a row, four are a wide one over three small ones, five a large one beside four small ones, and more add rows of three.
- **The front page's sections go in three places,** before the black band, after it, and last. The first of the last is the one on grey.
- **A list's top story is its first one,** in the order Teme gives. The demo chose the first with a picture, which would break an A to Z list.
- **Lists share their sidebar with articles:** one place for Most read and one for the first ad, and Latest's tall ad. The owner fills each once.
- **A category shows the ones above and under it.** The demo had none to show.
- **A writer's picture** comes from the stories they are credited on, since Teme doesn't give it to their page. With none, their initials show.
- **Later pages have the list alone,** without the top story, the sections or their ads.

- **Replies, passwords and errors** weren't in the demo. They take the article's band and the comment form's look, and the words on replies and passwords are Teme's own.
- **Two settings were added:** Read next can be turned off, and the site's name can stand beside a logo that is only a mark.
- **Every text is a whole phrase,** listed in `lang/en.json` for translators. No translation ships yet.

- **An article's opening sentence** is left off the band when the text begins with the same words, as the flagship's do.
- **Quotations, buttons, code and small headings** inside articles have a look of their own. The demo's articles held none.

## Open

- **Which ad sizes the flagship will really use.** The table above is the design's. The ad network may want others.
- **A writer's social addresses.** Teme lets a writer show up to six links. The icons will be drawn from those, so each writer has to fill theirs in.
- **Tables and notes inside articles.** The demo styles a paragraph that starts with a bold label, such as "Key Insight:", as a tinted note. Livery does this too; whether Banner should is the owner's call in stage 1.
