# Banner

A bold magazine theme for [Teme](https://github.com/temecms/teme) that sizes every headline by the length of its title, so long titles never break the page.

It was designed for [Animal of Things](https://animalofthings.com/), by [Krafty Sprouts Media](https://kraftysprouts.com). Any site on Teme 5.0 or newer can use it.

![The front page: a long title running across a band of colour, with three more articles beside its picture](screenshots/front.png)

## What it looks like

- **Headlines that fit.** A short title is set large and a long one smaller, so both take about the same room. None is cut off.
- **A colour for each section**, worn by its page and its articles, or yellow and black everywhere.
- **A front page** that opens on one article across the whole page, then builds your sections by itself, with a dark band for a list such as most read, and the latest articles.
- **Articles** with share buttons, more from the same section, the writer, related articles and comments.
- **Pages of their own** for categories, tags, dates, writers, search, "page not found", replies, passwords and errors.
- **A bar of your sections** that stays in view, and a full-height menu on phones.
- **Places for ads** that belong to no ad network and take no room while they are empty.

| An article | A category | On a phone |
|---|---|---|
| ![An article with a list of its headings beside it](screenshots/article.png) | ![A category with buttons for the ones around it](screenshots/section.png) | ![The front page on a phone](screenshots/phone.png) |

The articles and pictures in these are made up.

## Set it up

1. Add the theme's folder to `TEME_THEME_PATHS`, or install the package, then check it: `php artisan teme:theme:check banner`.
2. Choose it under **Themes**.
3. Under **Content › Navigation**, give its places a menu. Each is optional:
   - **Section bar**: your sections. The colours and the front page follow this menu, so link it to your categories.
   - **Publisher line**: your sister sites. They open from the top of the page, under the publisher's name you give in step 4.
   - **Top links**: pages at the top right. Leave it empty to use the first three of the footer's.
   - **Footer**: pages such as About and Contact.
   - **Follow icons**: your social pages. Leave it empty to use **Social links** from Settings › General.

   Links placed under another link in a menu aren't drawn. Those under a heading are.
4. Under **Themes › Customise**, add the publisher's name, a line about the site and the question over the footer's search, and turn off what you don't want on articles. With no publisher there, Banner uses the owner or publisher named under Settings › Search and social.
5. Under **Regions**, fill the sidebar and the place after articles. An empty place shows nothing. The **In this article** card lists an article's headings there.

A writer's links, from *On your author page* in their profile, show on their page and under their articles.

For a page that lists your writers, edit a page and choose **Writers** under **Template**. Its own words stand at the top, and the writers follow, those with the most articles first.

## Colours

Each category in your section menu gets a colour by its place there. Under **Themes › Customise › Site › Colours** you can give up to three another one, or choose **Yellow and black** for the whole site, with your own brand colour in place of the yellow if you like.

## Setting up the front page

The top article is the newest one you pinned, and the next three pinned stand beside it. With nothing pinned, the newest articles are used.

Under them come your sections, built from the categories in your section menu and in its order. Under **Themes › Customise › Latest posts** choose how many, which ones, and how many articles each shows. No article shows twice.

To build one yourself, add a **Featured posts** card to *Front page: your first sections*, *sections after the black band* or *your last sections*. Yours come after Banner's own; set the number of sections to 0 to have only yours. What one looks like depends on how many articles its card shows:

| Articles | What it looks like |
|---|---|
| 1 | One wide article |
| 2 or 3 | A row |
| 4 | A wide one over three small ones |
| 5 | A large one beside four small ones |
| 6, 9 or 12 | Rows of three |
| 7 or 10 | A wide one over rows of three |
| 8 or 11 | A large one beside four small ones, over rows of three |

The **black band** takes one card: a plugin's numbered list, or articles you choose yourself. Banner doesn't count reads.

## Places for ads

| Place | Size on computers | Where |
|---|---|---|
| Top of page | 970x90 | Above the header, on every page with something to read |
| Front page 1 | 970x90 | After the top articles |
| Front page 2 | 970x250 | Between sections |
| Front page 3 | 970x90 | Before Latest |
| In the list: archives | 728x90 | After the fifth article of an archive |
| Sidebar 1: articles, archives | 300x250 | At the top of the sidebar |
| Sidebar 2: homepage, archives | 300x600 | Beside Latest on the homepage, and under Sidebar 1 on archives. Stays in view |
| Sidebar 2: articles | 300x250 | Under Sidebar 1, computers only. Stays in view |
| Bottom of page | 970x250 | Above the footer, on every page with something to read |

Archives are sections, tags, writers' pages and search. Sidebar 1 and Sidebar 2 can be on screen together, so give each an ad of its own.

Pages with nothing to read, such as errors and passwords, have no ads. On phones the top place keeps room for 320x100 and the others for 300x250.

## Translate it

Banner is in English. To word it in another language, copy `lang/en.json` to a file named for the language, such as `lang/fr.json` or `lang/pt_BR.json`, and translate the right-hand side of each line. Keep the words that start with a colon, such as `:name`: Teme puts names and numbers there, and they can go anywhere in the sentence. A text you leave out shows in Teme's own translation when it has one, and in English when it hasn't.

## Licence

MIT. See [LICENSE](LICENSE). The fonts are Sofia Sans and Source Serif 4, under the SIL Open Font License; their licences are in `public/fonts`. The icons are Phosphor's, under the MIT licence in `public/PHOSPHOR-LICENSE.txt`.
