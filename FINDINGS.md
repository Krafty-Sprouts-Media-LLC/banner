# Findings: Teme's gaps

What Banner needed from Teme and didn't find, and what it does until that changes. `PLAN.md` has the table for the whole design.

## Open

| Issue | What | What Banner does meanwhile | Where |
|---|---|---|---|
| [#1407](https://github.com/temecms/teme/issues/1407) | Teme names a follow link's network, but not Pinterest or Telegram | Reads those from the link's address | `views/partials/follow.blade.php` |
| [#1406](https://github.com/temecms/teme/issues/1406) | A story in a list has no opening words unless someone wrote an excerpt | Shows none, and the card still looks finished | `views/partials/card.blade.php` |
