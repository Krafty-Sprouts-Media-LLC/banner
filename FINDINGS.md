# Findings: Teme's gaps

What Banner needed from Teme and didn't find, and what it does until that changes. Checked against Teme 4.12.2 on 29/12/2026, by reading its documents and code. Banner itself has run on 2.2.0 only. `PLAN.md` has the table for the whole design.

## Open

| Issue | What | What Banner does meanwhile | Where |
|---|---|---|---|
| [#1759](https://github.com/temecms/teme/issues/1759) | No Most read list a theme can place | Offers the places and styles a numbered list | `views/partials/sections.blade.php` |
| [#1888](https://github.com/temecms/teme/issues/1888) | A theme can't list one category's stories, so no "More in this section" | Draws up to three related stories as "Read next" | `views/templates/single.blade.php` |
| [#1413](https://github.com/temecms/teme/issues/1413), [#1910](https://github.com/temecms/teme/issues/1910) | A story at the top of the front page can show again in a section below | Nothing: a story left out would leave a hole | `views/cards/featured-posts.blade.php` |
| [#1200](https://github.com/temecms/teme/issues/1200), [#790](https://github.com/temecms/teme/issues/790) | No Oldest first on a list | Shows the sorts Teme gives | `views/partials/list-head.blade.php` |
| [#1993](https://github.com/temecms/teme/issues/1993), [#1986](https://github.com/temecms/teme/issues/1986), [#1988](https://github.com/temecms/teme/issues/1988) | The Share block has no links to networks, no icon by name and no full address | Draws its own row, so `teme:theme:check` gives one warning | `views/partials/share.blade.php` |
| [#1994](https://github.com/temecms/teme/issues/1994) | No picture cut to a shape | Crops with the stylesheet, so readers download the parts cut off | `assets/css/theme.css` |
| [#1965](https://github.com/temecms/teme/issues/1965) | A region has one size, with none for phones | Declares the computer's size | `teme-theme.json` |
| [#1996](https://github.com/temecms/teme/issues/1996) | A heading in an article can take an id the theme uses | Starts each of its ids with `banner-` | every view |
| [#1997](https://github.com/temecms/teme/issues/1997) | Search suggestions are titles only | Shows titles | `views/partials/panels.blade.php` |
| [#1999](https://github.com/temecms/teme/issues/1999) | Nothing says when the excerpt repeats the first sentence | Compares the two and leaves the excerpt out | `views/partials/opening.blade.php` |
| [#1942](https://github.com/temecms/teme/issues/1942) | A writer's page isn't given their picture | Takes it from the credits on their stories | `views/partials/list-head.blade.php` |
| [#1951](https://github.com/temecms/teme/issues/1951) | A writer's links don't name their network | Reads it from the address | `views/partials/reach.blade.php` |
| [#1904](https://github.com/temecms/teme/issues/1904) | An article's writers come without role and links | Shows the name, picture and bio | `views/templates/single.blade.php` |
| [#1992](https://github.com/temecms/teme/issues/1992) | In a second language a writer's link leads to the default language's list | Nothing | `Person::$url` in Teme |
| [#1991](https://github.com/temecms/teme/issues/1991) | `$site->url` is always the default language's home | Uses `$language->home` for links home and for search | `views/partials/site-name.blade.php`, `find.blade.php` |
| [#803](https://github.com/temecms/teme/issues/803) | The names of settings and menu places can't be translated for the admin | English only | `teme-theme.json` |
| [#1989](https://github.com/temecms/teme/issues/1989) | No way to see the rare pages while building | Its own preview, made with Teme's internal classes | `tests/browser/preview.php` |

## Given by newer Teme, not used yet

Closed since 0.1.0, which still works around them. [Banner's issue 2](https://github.com/Krafty-Sprouts-Media-LLC/banner/issues/2) is the work.

| Issue | What a theme gets now |
|---|---|
| [#1403](https://github.com/temecms/teme/issues/1403) | A Featured posts card's category, as `$term` |
| [#1404](https://github.com/temecms/teme/issues/1404) | The writers, with picture, role, links and number of stories, from `<x-teme::writers>` |
| [#1405](https://github.com/temecms/teme/issues/1405) | How many stories a category or the site has |
| [#1406](https://github.com/temecms/teme/issues/1406) | A story's opening words, from `opening()` |
| [#1407](https://github.com/temecms/teme/issues/1407) | Pinterest and Telegram named in menus |
| [#1345](https://github.com/temecms/teme/issues/1345) | The site's social links, with icons, as `$site->social` |

## Good to know

- **`teme:theme:check` gives one warning.** It takes Banner's share buttons for core's Share block: Banner has links to three networks beside Copy link, which core's block doesn't.
- **A view can't set `direction`.** Core refuses it, so the checks turn the page right to left in the browser.
- **The address for sharing** is `$site->url` joined to `$page->url`, which is site-relative.
