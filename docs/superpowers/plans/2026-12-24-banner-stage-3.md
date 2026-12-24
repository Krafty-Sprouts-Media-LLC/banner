# Banner stage 3: lists, search and "page not found"

> **For agentic workers:** use superpowers:executing-plans. The checks come first and are seen failing.

**Goal:** every list a site has, its search and its "page not found", as the approved demo draws a section and a writer.

**Spec:** `PLAN.md` ("Category and writer pages", "Ads") and `workshop/Demo/banner/sections/dogs.html`, `writers/`.

## Global constraints

Those in `AGENTS.md`. Also: stories keep the order Teme gives them, none is drawn twice, and later pages have the list alone.

## The pages

| Page | File | What it has |
|---|---|---|
| Category, tag, date, a type's own page | `views/templates/archive.blade.php` | Trail, name, description, count, the sections above and under it, the first story on the band, then the list beside a sidebar |
| Writer | The same file | The same, with their picture or initials, role, bio, coverage and links |
| Search | `views/templates/search.blade.php` | The field filled in, how many match, kinds of result, each story with the words that matched |
| Not found | `views/templates/notfound.blade.php` | Said plainly on the band, a search, and six of the newest stories. No ads |
| Plain pages | `views/templates/single.blade.php`, from stage 1 | Checked again |

Shared: `partials/{list,list-head,rows,sorts,trail,reach}.blade.php`, and the front page's `cover` and `pages`.

**Sidebar and ads.** Lists use the article's *Beside* place and first ad, and Latest's tall ad, so an owner fills each once. One new place, `ad-list`, sits after the fifth story.

**Order.** Where the site allows more than one, the choices are links over every list, the front page's too.

## Checks

A category's first and second page, a tag, an empty tag, a date, a writer, a search with results, with none and blank, a missing address, and a made-up list with everything: parent, children, description, choices of order, links, ads. The list never repeats the top story, a story's own section isn't named on that section's page, a writer isn't named on their own page, and the matched words are marked.

## Review focus

A list of one story or none; a name of one very long word; a description with quotes; a writer with no bio, picture or links; a search for HTML; right to left; a list with no sidebar.
