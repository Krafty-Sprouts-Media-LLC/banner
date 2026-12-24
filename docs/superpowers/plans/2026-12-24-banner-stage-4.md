# Banner stage 4: the last pages, the settings and the words

> **For agentic workers:** use superpowers:executing-plans. The checks come first and are seen failing.

**Goal:** no page falls to Teme's plain design, every setting does what it says, and Banner can be translated without touching a view.

**Spec:** `PLAN.md`, and core's contract for these pages in `docs/reference/theme.md`. The demo has none of these pages, so they take the article's and the lists' look.

## Global constraints

Those in `AGENTS.md`. Also: core's words on these pages are printed as given, and none of them carries an ad, except the older comments.

## Pages

| Page | File |
|---|---|
| Writing a reply, and the answer to a comment posted with no script | `views/templates/respond.blade.php` |
| Older comments | `views/templates/comments.blade.php` |
| A password | `views/templates/protected.blade.php` |
| Any other error | `views/templates/error.blade.php`, reading only the number, so there is little to fail on |

## Settings

Seven exist. Two join them, as the sibling themes have: **Read next** can be turned off, and **the site's name can stand beside a logo** that is only a mark. Each is checked switched the other way, the brand colour and a logo included.

## Words

- Whole phrases with places for names, never pieces such as "by" and "in": other languages order words differently.
- `lang/en.json` lists every text Banner prints, for a translator to copy. `node tests/words.mjs` fails when it is out of step, and `--write` puts it right.
- The checks draw the main pages with every text marked and 40% longer. A text that isn't marked was missed, and one that doesn't fit shows.

## Review focus

A reply at the deepest level; errors on every field; a refused password; an error page while the database is down; a writer's name with a colon in it, such as `:section`; right to left; a site whose menus are empty.
