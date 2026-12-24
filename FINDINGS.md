# Findings: Teme's gaps

What Banner needed from Teme and didn't find, and what it does until that changes. `PLAN.md` has the table for the whole design.

## Open

| Issue | What | What Banner does meanwhile | Where |
|---|---|---|---|
| [#1407](https://github.com/temecms/teme/issues/1407) | Teme names a follow link's network, but not Pinterest or Telegram | Reads those from the link's address | `views/partials/follow.blade.php` |
| [#1406](https://github.com/temecms/teme/issues/1406) | A story in a list has no opening words unless someone wrote an excerpt | Shows none, and the card still looks finished | `views/partials/card.blade.php` |

## Good to know

- **`teme:theme:check` gives two warnings.** One is about plugins placing content between a list's items, which stages 2 and 3 settle, with the lists. The other takes Banner's share buttons for core's Share block: Banner has links to three networks beside Copy link, which core's block doesn't.
- **A view can't set `direction`.** Core refuses it, so the checks turn the page right to left in the browser.
- **The address for sharing** is `$site->url` joined to `$page->url`, which is site-relative.
