# Banner stage 2: the front page

> **For agentic workers:** use superpowers:executing-plans. The checks come first and are seen failing.

**Goal:** the front page of the approved demo, drawn from what Teme gives, on any site.

**Spec:** `PLAN.md` ("Front page", "Ads") and the demo, `workshop/Demo/banner/index.html`.

## Global constraints

Those in `AGENTS.md`. Also: no story is drawn twice by the latest posts, none is skipped between page 1 and page 2, and an empty place takes no room.

## The page, top to bottom

`views/templates/latest.blade.php`, given `LatestView`. Page 1 at the site's own address has all of it; later pages, and a posts page, have Latest alone.

| Part | From | File |
|---|---|---|
| Top story | `$page->lead` | `partials/cover.blade.php` |
| Three more beside it, three in a row | pinned posts, then the feed's first | `cover`, `card` |
| Ad | region `ad-front` | `partials/ad` |
| First sections | region `front-first` | `cards/featured-posts.blade.php` |
| Black band | region `front-band` | any card; core's own list is drawn there too |
| Second sections | region `front-second` | |
| Ad | region `ad-front-middle` | |
| Last sections, the first on grey | region `front-last` | |
| Ad | region `ad-front-latest` | |
| Latest, with page numbers | what is left of the feed | `partials/latest`, `partials/pages` |
| Ad beside Latest | region `ad-latest` | |

**How the feed is shared out on page 1.** With nine stories or more besides the lead: three beside it, three in the row, the rest in Latest. With four to eight: three beside it, the rest in Latest. With fewer: all in Latest.

**A section's layout follows its number of stories,** the number set on its card: two or three across; four, one wide story over three small ones; five, one large story beside four small ones. More than five add rows of three. One alone is wide. The first of three without a picture gets the wider, tinted place.

**A section's name links to its page** when a story in it is filed under a section of that name. Teme doesn't tell the card its category (#1403).

## Tasks

1. The template, the top story, the row, Latest, page numbers. Checks: the shares above, no story twice, page 2 is the list alone, no picture, few stories, a posts page's own h1.
2. Sections. Checks: every number from 1 to 12, no empty column, the name's link, the same card beside an article.
3. The black band and four ad places. Checks: empty places take no room; a plugin's numbered list is styled.
4. Look at 375, 768 and 1366 beside the demo; documents; review; stop for the owner.

## Review focus

A site with one story or none; no pictures at all; a very long unbroken title in each place; a section card with no heading; images turned off on the card; right-to-left; the site's own posts-per-page setting.
