# Banner

A bold magazine theme for [Teme](https://github.com/temecms/teme). A banner headline is one that runs across the whole page. Banner sets its top story that way, and sizes every other headline by the length of its title, so a site with long titles keeps an even page.

It was designed for [Animal of Things](https://animalofthings.com/), by [Krafty Sprouts Media](https://kraftysprouts.com). Any Teme site will be able to use it.

> **Not ready to install.** The theme is being built in stages. [PLAN.md](PLAN.md) says what is done and what is next.

## What it draws so far

- **Every page:** the header, a bar of sections that stays in view, a menu and a search panel, and the footer.
- **The front page,** with your sections, a black band, and the latest stories.
- **Articles and plain pages,** with sharing, a list of headings, the writer, related stories and comments.
- **Lists:** categories, tags, dates and writers, with links to change their order when Settings › Reading allows more than one.
- **Search and "page not found".**
- **Replies, older comments, passwords and errors.**

## Set it up

1. Under **Content › Navigation**, give its places a menu. Each is optional: **Section bar** (your sections), **Publisher line** (your sister sites), **Footer** (pages such as About) and **Follow icons** (your social pages). Links placed under another link in a menu aren't drawn; those under a heading are.
2. Under **Settings › Design**, add the publisher's name and a line about the site, and turn off what you don't want on articles.
3. Under **Content › Regions**, build the front page. Add a **Featured posts** card for each section to *Front page: your first sections*, *sections after the black band* or *your last sections*. Give it the section's name as its heading, choose its category, and say how many stories it shows. Three, four and five each look different. The black band takes one card, such as a plugin's Most read or stories you choose.
4. In the same place, fill *Beside articles and lists* and *After the article*, and the nine *Ad placements*. A numbered list beside the article, such as a plugin's Most read, is drawn in Banner's style.

## Translate it

Banner is in English. To word it in another language, copy `lang/en.json` to a file named for the language, such as `lang/fr.json` or `lang/pt_BR.json`, and translate the right-hand side of each line. Keep the words that start with a colon, such as `:name`: Teme puts names and numbers there, and they can go anywhere in the sentence. A text you leave out shows in Teme's own translation when it has one, and in English when it hasn't.

## Licence

MIT. See [LICENSE](LICENSE). The fonts are Sofia Sans and Source Serif 4, under the SIL Open Font License; their licences are in `public/fonts`. The icons are Phosphor (MIT).
