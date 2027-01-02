<?php

// The site wearing Banner, for the browser checks and to look at: tests/browser/run.mjs starts it, and
// node tests/browser/preview.mjs leaves it running. Read-only and GET only: the active theme, the menus and the made-up
// places are set in this process's memory, never saved, and the page cache is off.
// It uses Teme's own classes, so a Teme update may break it. It never ships.
$root = getenv('TEME_ROOT') ?: throw new RuntimeException('Start it with tests/browser/run.mjs.');
$theme = dirname(__DIR__, 2);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || str_contains($path, '..')) {
    http_response_code(405);

    return;
}
$file = match (true) {
    str_starts_with($path, '/themes/banner/') => $theme.'/public/'.substr($path, 15),
    str_starts_with($path, '/storage/') => $root.'/storage/app/public/'.substr($path, 9),
    default => $root.'/public'.$path,
};
if ($path !== '/' && is_file($file) && ! str_ends_with($file, '.php')) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);

    return;
}
foreach (['TEME_THEME_PATHS' => $theme, 'PAGE_CACHE_ENABLED' => 'false', 'APP_URL' => 'http://'.$_SERVER['HTTP_HOST']] as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}
chdir($root.'/public');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root.'/public/index.php';
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->booted(function ($app): void {
    // Settings as they would be, put in what this request remembers of them and never in the store behind it.
    $set = function (string $group, array $new) use ($app): void {
        $memo = Illuminate\Support\Facades\Cache::memo()->getStore();
        $app->make(App\Domain\Settings\SettingsRepository::class)->group($group);
        $key = App\Domain\Settings\SettingsRepository::cacheKey($group);
        (function () use ($key, $new): void {
            $at = $this->prefix($key);
            $this->cache[$at] = $new + (array) ($this->cache[$at] ?? []);
        })->call($memo);
    };
    $app->make(App\Domain\Themes\ThemeRegistry::class)->find('banner') ?? throw new RuntimeException('No theme called banner.');
    $set('design', ['theme' => 'banner']);
    $app->make(App\Domain\Themes\ActiveTheme::class)->forget();
    $copy = function (object $o, array $new): object {
        $values = array_merge((fn (): array => get_object_vars($this))->call($o), $new);
        $class = new ReflectionClass($o);

        return $class->newInstanceArgs(array_map(fn ($p) => $values[$p->getName()], $class->getConstructor()->getParameters()));
    };
    // A page's trail, for one under a made-up title.
    $ending = fn (array $crumbs, string $title): array => [...array_slice($crumbs, 0, -1), new App\Domain\Site\ViewModels\Crumb($title, end($crumbs)->url)];
    $views = Illuminate\Support\Facades\View::getFacadeRoot();
    // Real stories that have pictures, under made-up titles of every length, as a magazine's are.
    $pictured = function () use ($app, $copy): array {
        static $made = null;
        $field = App\Domain\Fields\BuiltInFields::FEATURED_IMAGE;
        $ids = $made !== null ? [] : Illuminate\Support\Facades\DB::table('contents')->join('content_revisions', 'content_revisions.id', '=', 'contents.published_revision_id')
            ->where('contents.type', 'post')->whereNotNull('contents.published_at')->whereRaw("contents.fields->?->>'id' is not null", [$field])
            ->orderByDesc('contents.published_at')->limit(60)->pluck('contents.id')->map(fn ($id): string => (string) $id)->all();
        $titles = [
            'Example State Lets You Hunt Possums Year-Round, but Killing a Nuisance Possum Without a Damage Permit Can Still Get You Cited',
            'Example Holds Dog Owners Liable for Unprovoked Bites by Statute, but Provocation and Trespassing Can End a Claim',
            'The Law Gives You 48 Hours to Report a Stray Dog You Find',
            'Example Lets You Keep a Road-Killed Deer, but Only After Law Enforcement Issues You a Salvage Tag',
            'Example Tracks Thousands of Wildlife Crashes a Year, but November Is the Month Your Odds of Hitting a Deer Peak',
            'Big Cat Ownership Laws: What Is Banned and Who Is Exempt',
            'Beaver Season Runs November 1 to April 15, but Body-Gripping Traps Still Need an Emergency Permit',
            'Types of Eagles',
            'Example Requires Dead Animals to Be Disposed of Within 72 Hours, and You Cannot Dump Them on Someone Else’s Land',
            'Are There Coral Snakes Here? What Lives Here and What Doesn’t',
            'Example Bans Shining Deer With Lights After 11 p.m., but Owners Can Watch Wildlife Earlier on Their Own Land',
            'Can You Keep an Elk You Hit? What the Law Actually Says',
        ];

        return $made ??= array_map(fn ($s, int $i) => $copy($s, ['title' => $titles[$i % 12], 'standfirst' => $i % 3 === 0 ? 'A made-up opening sentence, about as long as the ones a magazine’s writers give their stories.' : null]), $all = array_values(array_filter($app->make(App\Domain\Site\ListingViews::class)->items($ids), fn ($s) => $s->image !== null)), array_keys($all));
    };
    if (isset($_GET['fill'])) {
        $views->composer('theme::templates.latest', function ($view) use ($copy, $pictured): void {
            $page = $view->getData()['page'];
            $all = $pictured();
            $view->with('page', $copy($page, ['lead' => $all[0], 'featured' => [], 'feed' => $copy($page->feed, ['items' => array_slice($all, 1, 11)])]));
        });
    }
    if (isset($_GET['fill'])) {
        // A picture with a caption and a credit, a change a week after publishing, not more, and a writer with links.
        $profiles = new App\Domain\People\PublicProfiles;
        (function (): void {
            $links = [['X', 'https://x.com/example'], ['Facebook', 'https://www.facebook.com/example'], ['LinkedIn', 'https://www.linkedin.com/in/example'], ['Instagram', 'https://www.instagram.com/example']];
            $this->read['made-up'] = ['role' => null, 'coverage' => null, 'links' => array_map(fn (array $l) => new App\Domain\Site\ViewModels\ProfileLink(...$l), $links)];
        })->call($profiles);
        $app->instance(App\Domain\People\PublicProfiles::class, $profiles);
        $views->composer('theme::templates.single', function ($view) use ($copy, $pictured): void {
            $page = $view->getData()['page'];
            $view->with('page', $copy($page, [
                'lead' => $copy($pictured()[0]->image, ['caption' => 'A made-up caption, long enough to run on to a second line where the screen is a narrow one.', 'credit' => 'Photo by A Reader']),
                'leadIsFeatured' => true,
                'authors' => [$copy($page->authors[0], [
                    'bio' => 'A made-up bio, longer than most, so that it runs on over several lines where the screen is a narrow one. It says what the writer covers, where the facts come from, and how often the dates and rules in their articles are looked at again.',
                    'account' => 'made-up',
                ])],
                'updated' => $page->published->modify('+7 days'),
                'updatedText' => 'A week later',
            ]));
        });
    }
    if (isset($_GET['edge'])) {
        // A title that can't break, a very long one, and stories with no picture and a writer with no account.
        $views->composer('theme::templates.latest', function ($view) use ($copy): void {
            $page = $view->getData()['page'];
            $items = $page->feed->items;
            $plain = ['image' => null, 'standfirst' => null];
            $made = [
                $copy($items[0], ['title' => str_repeat('Unbreakable', 6), ...$plain]),
                $copy($items[0], ['title' => rtrim(str_repeat('A very long title that goes on ', 7)), ...$plain]),
                ...$items,
            ];
            $view->with('page', $copy($page, ['lead' => $copy($page->lead, ['title' => str_repeat('Unbreakable', 9), ...$plain]), 'feed' => $copy($page->feed, ['items' => $made])]));
        });
        $views->composer('theme::templates.single', function ($view) use ($copy): void {
            $page = $view->getData()['page'];
            $writer = new App\Domain\Site\ViewModels\Person(...array_merge(array_fill_keys(array_map(fn ($p) => $p->getName(), (new ReflectionClass(App\Domain\Site\ViewModels\Person::class))->getConstructor()->getParameters()), null), ['name' => 'Ada Lovelace', 'url' => '', 'bio' => 'Writes about engines.', 'picture' => null]));
            $view->with('page', $copy($page, ['lead' => null, 'leadIsFeatured' => false, 'authors' => [$writer]]));
        });
    }
    // Pages a site can't show on its own, drawn at the address core's script asks for waiting comments.
    if (isset($_GET['show'])) {
        $router = $app['router'];
        $router->getRoutes()->refreshNameLookups();
        $pending = $router->getRoutes()->getByName('teme.comments.pending');
        $show = function (Illuminate\Http\Request $request) use ($app, $copy, $ending): object {
            $draw = function (string $kind, object $view, ?int $code = null) use ($request): object {
                App\Http\Site\PublicPage::start($request);

                return App\Http\Site\PublicPage::render($code === null ? new App\Domain\Themes\ViewIntent($kind) : new App\Domain\Themes\ViewIntent($kind, code: $code), $view);
            };
            $locked = new App\Domain\Site\ViewModels\ProtectedView('Example Notes for the People Who Subscribe, but Not Yet for Anyone Else', 'post', '/');
            $reply = fn () => $app->make(App\Domain\Site\RespondViews::class)->reply('01erd614b8000000nfce30stj5');
            $errors = array_map(fn (string $f): array => ['field' => $f, 'message' => "A made-up message about the $f", 'target' => "c-$f"], ['text', 'name', 'email', 'url']);

            // For tests/browser/real.mjs: articles that between them hold every kind of block, the longest and shortest, and the pages.
            if ($_GET['show'] === 'real') {
                $of = fn (string $where, string $order, int $many): array => array_column(Illuminate\Support\Facades\DB::select("select '/' || p.path || '/' as u from contents c join content_revisions r on r.id = c.published_revision_id join paths p on p.target_id = c.id::text and p.is_current and p.target_type = 'content' where c.status = 'published' and c.deleted_at is null and c.visibility = 'public' and $where order by $order limit $many"), 'u');
                $urls = [...$of("c.type = 'page'", 'c.id', 30), ...$of("c.type = 'post'", 'length(r.title) desc', 5), ...$of("c.type = 'post'", 'length(r.title)', 3), ...$of("c.type = 'post'", 'r.word_count desc', 3), ...$of("c.type = 'post'", 'r.word_count', 3), ...$of("c.type = 'post'", 'md5(c.id::text)', 10)];
                foreach (['orderedList', 'horizontalRule', 'embed', 'image', 'table', 'button', 'blockquote', 'imported', 'codeBlock', 'faq', 'plugin-card'] as $type) {
                    $urls = [...$urls, ...$of("r.document->'content' @> '[{\"type\": \"$type\"}]'", 'md5(c.id::text)', 3)];
                }

                return response()->json(array_values(array_unique($urls)));
            }

            return match ($_GET['show']) {
                // A page that chose the Writers layout: the site's About page, renamed.
                'writers' => (function () use ($app, $copy, $ending, $request): object {
                    $id = Illuminate\Support\Facades\DB::table('paths')->where('path', 'about')->where('target_type', 'content')->where('is_current', true)->value('target_id');
                    $view = $app->make(App\Domain\Site\ArticleViews::class)->published(App\Domain\Contents\Models\Content::findOrFail($id));
                    App\Http\Site\PublicPage::start($request);

                    return App\Http\Site\PublicPage::render(new App\Domain\Themes\ViewIntent('single', type: 'page', template: 'writers'), $copy($view, ['title' => 'Writers', 'breadcrumbs' => $ending($view->breadcrumbs, 'Writers'), 'bodyHtml' => '<p>The made-up people who research and write this site.</p>', 'comments' => null]));
                })(),
                'locked' => $draw('protected', $locked),
                'wrong' => $draw('protected', $locked->withError('That isn’t the password. Check it, then try again.')),
                'broken' => $draw('error', new App\Domain\Site\ViewModels\ErrorView(500), 500),
                'busy' => $draw('error', new App\Domain\Site\ViewModels\ErrorView(429), 429),
                'refused' => $draw('respond', $copy($reply(), ['hint' => 'A made-up hint about where this goes.', 'form' => $copy($reply()->form, ['errors' => $errors, 'values' => ['text' => 'My words are kept.', 'name' => 'Sample reader', 'email' => 'name']])])),
                'waiting' => $draw('respond', $copy($reply(), ['heading' => 'Your comment is waiting', 'lead' => ['A made-up line from <strong>Teme</strong>.'], 'context' => null, 'form' => null, 'echoHtml' => '<p>What the reader wrote.</p>', 'keep' => 'What the reader wrote.', 'links' => [['href' => '/', 'text' => 'Back to the story'], ['href' => '/about/', 'text' => 'How comments work']]])),
                'older' => (function () use ($app, $draw, $copy): object {
                    $id = Illuminate\Support\Facades\DB::table('comment_stats')->orderByDesc('approved_count')->value('content_id');
                    $view = $app->make(App\Domain\Site\CommentViews::class)->page(App\Domain\Contents\Models\Content::findOrFail($id), 1, '/a-story/');

                    return $draw('comments', $copy($view, ['comments' => $copy($view->comments, ['current' => 2, 'total' => 3, 'items' => array_slice($view->comments->items, 0, 3), 'pagination' => new App\Domain\Site\ViewModels\Pagination(2, 3, '/a-story/#comments', '/a-story/comments/page/3/')])]));
                })(),
            };
        };
        $pending->setAction(['uses' => $show] + array_diff_key($pending->getAction(), ['controller' => true]));
    }
    // An article from another site, from the file BANNER_STORIES names, as Teme's importer would bring it in. Never kept.
    if (isset($_GET['story']) && is_dir((string) getenv('BANNER_STORIES'))) {
        $views->composer('theme::templates.single', function ($view) use ($app, $copy): void {
            $read = fn (string $file): array => json_decode((string) file_get_contents(getenv('BANNER_STORIES')."/$file.json"), true);
            $slug = (string) $_GET['story'];
            $story = $read('stories')['stories'][$slug];
            $ids = new App\Domain\Cards\HeadingIds;
            $document = $app->make(App\Domain\ManageApi\HtmlBodies::class)->convert($read('contents')[$slug])['document'];
            $body = $app->make(App\Domain\Cards\DocumentRenderer::class)->html($document, new App\Domain\Cards\RenderContext($app->make(App\Domain\Cards\LinkResolver::class), headings: $ids));
            $view->with('page', $copy($view->getData()['page'], ['title' => $story['title'], 'standfirst' => $story['excerpt'], 'bodyHtml' => $body, 'headings' => $ids->outline(), 'lead' => null, 'leadIsFeatured' => false, 'comments' => null, 'related' => []]));
        });
    }
    // Teme's own Social links: networks Banner has a mark for, one it hasn't, and a site that is no network.
    if (isset($_GET['social'])) {
        $set('general', ['social_links' => array_map(fn (string $url): array => ['url' => $url, 'name' => ''], ['https://www.facebook.com/example', 'https://x.com/example', 'https://www.pinterest.com/example', 'https://www.instagram.com/example', 'https://www.youtube.com/@example', 'https://news.example.org/us'])]);
    }
    // Writers with a role, a long bio and links, a short bio, and nothing at all.
    if (($_GET['show'] ?? '') === 'writers') {
        $views->composer('theme::partials.people', function ($view) use ($copy): void {
            $writers = $view->getData()['writers'];
            $links = array_map(fn (array $l) => new App\Domain\Site\ViewModels\ProfileLink(...$l), [['My site', 'https://www.example.com/me'], ['X', 'https://x.com/example'], ['LinkedIn', 'https://www.linkedin.com/in/example']]);
            $writers[0] = $copy($writers[0], ['role' => 'Senior writer', 'links' => $links, 'person' => $copy($writers[0]->person, ['bio' => str_repeat('A made-up bio that runs on over many lines. ', 12)])]);
            $writers[1] = $copy($writers[1], ['links' => $links, 'person' => $copy($writers[1]->person, ['bio' => 'A short made-up bio.'])]);
            $view->with('writers', $writers);
        });
    }
    // Who owns the site's publisher, as Settings › Search and social names it. Nobody, unless asked.
    $set('seo', ['publisher_type' => 'Organization', 'publisher_name' => '', 'publisher_owner_name' => isset($_GET['owner']) ? 'Example Group' : '', 'publisher_owner_url' => 'https://example.com/']);
    // Every setting the other way, with a logo and a brand colour.
    if (isset($_GET['off'])) {
        $logo = Illuminate\Support\Facades\DB::table('media')->where('kind', 'image')->whereNull('deleted_at')->where('width', '>', Illuminate\Support\Facades\DB::raw('height * 2'))->orderBy('id')->value('id');
        $set('theme.banner', ['colours' => 'yellow', 'front_sections' => 0, 'use_brand_colour' => true, 'show_name_with_logo' => true, 'show_share' => false, 'show_contents' => false, 'show_progress' => false, 'show_writer' => false, 'show_related' => false]);
        $set('design', ['brand' => '#1b2a6b', 'site_logo' => $logo]);
    }
    // Yellow and black, and one colour for every page, to see each of the thirteen: ?yellow, ?tone=sky.
    if (isset($_GET['yellow'])) {
        $set('theme.banner', ['colours' => 'yellow']);
    }
    if (isset($_GET['tone'])) {
        $views->composer('theme::partials.tone', fn ($view) => $view->with('paths', ['/only/']));
    }
    if (isset($_GET['fill']) || isset($_GET['one']) || isset($_GET['pictured'])) {
        $views->composer('theme::templates.archive', function ($view) use ($copy, $ending, $pictured): void {
            $page = $view->getData()['page'];
            // Stories with pictures and nothing beside them, as most sites have; pictured=5 for a short list.
            if (isset($_GET['pictured'])) {
                $view->with('page', $copy($page, ['items' => array_slice($pictured(), 0, (int) $_GET['pictured'] ?: 11)]));

                return;
            }
            if (isset($_GET['one'])) {
                $view->with('page', $copy($page, ['subject' => $copy($page->subject, ['title' => 'Conservationists']), 'breadcrumbs' => $ending($page->breadcrumbs, 'Conservationists'), 'items' => array_slice($page->items, 0, 1), 'total' => 1, 'pagination' => new App\Domain\Site\ViewModels\Pagination(1, 1, null, null)]));

                return;
            }
            $term = fn (string $name) => new App\Domain\Site\ViewModels\TermLink($name, '/category/'.strtolower(strtr($name, ' ', '-')).'/', 'category');
            $url = $page->subject->url;
            $made = $page->subject->kind === 'term'
                ? ['description' => 'A made-up line about this section, with “quotes” & an <b>angle</b>, for the readers who land here first.', 'parent' => $term('Animals'), 'children' => array_map($term, ['Dog breeds', 'Dog laws', 'Puppies', 'Training'])]
                : ['description' => 'A made-up bio, about as long as a writer gives of themselves on a site like this one.', 'role' => 'Senior writer', 'coverage' => 'Laws and wildlife', 'links' => array_map(fn (array $l) => new App\Domain\Site\ViewModels\ProfileLink(...$l), [['My site', 'https://www.example.com/me'], ['X', 'https://x.com/example'], ['LinkedIn', 'https://www.linkedin.com/in/example'], ['Pinterest', 'https://www.pinterest.com/example']])];
            $all = array_slice($pictured(), 0, 11);
            if ($page->subject->kind === 'author') {
                // A page in a second language has its language before its address; the writer's own address hasn't.
                $made['url'] = "/fr$url";
                // Any real picture will do for a face.
                preg_match('~src="([^"]+)"~', app(App\Domain\Media\ImageMarkup::class)->render($all[4]->image->id, 'avatar', false, null, true, ''), $found);
                $face = $found[1] ?? '';
                $all[1] = $copy($all[1], ['authors' => [$copy($all[1]->authors[0], ['url' => $url, 'picture' => ['url' => $face, 'alt' => '']])]]);
            }
            $sorts = [['newest', 'Newest', $url], ['most-read', 'Most read', "$url?sort=most-read"], ['a-z', 'A to Z', "$url?sort=a-z"]];
            $view->with('page', $copy($page, [
                'subject' => $copy($page->subject, $made),
                'items' => $all,
                'sorts' => ['current' => 'newest', 'options' => array_map(fn (array $s): array => ['key' => $s[0], 'label' => $s[1], 'url' => $s[2], 'current' => $s[0] === 'newest'], $sorts)],
            ]));
        });
    }
    foreach (['few', 'none', 'posts'] as $case) {
        if (! isset($_GET[$case])) {
            continue;
        }
        $views->composer('theme::templates.latest', function ($view) use ($copy, $case): void {
            $page = $view->getData()['page'];
            $view->with('page', match ($case) {
                'few' => $copy($page, ['lead' => $copy($page->lead, ['image' => null, 'authors' => [], 'url' => '']), 'featured' => [], 'feed' => $copy($page->feed, ['sorts' => ['current' => 'a-z', 'options' => [['key' => 'a-z', 'label' => 'A to Z', 'url' => '/', 'current' => true]]], 'items' => array_slice($page->feed->items, 0, 2), 'pagination' => new App\Domain\Site\ViewModels\Pagination(1, 1, null, null)])]),
                'none' => $copy($page, ['lead' => null, 'featured' => [], 'feed' => $copy($page->feed, ['items' => [], 'pagination' => new App\Domain\Site\ViewModels\Pagination(1, 1, null, null)])]),
                'posts' => $copy($page, ['lead' => $copy($page->lead, ['url' => '']), 'feed' => $copy($page->feed, ['subject' => new App\Domain\Site\ViewModels\Subject('posts', 'All our stories')])]),
            });
        });
    }
    $views->creator('theme::*', function () use ($app, $copy, $pictured): void {
        // Every text of Banner's, marked and 40% longer.
        static $long = false;
        if (isset($_GET['long']) && ! $long) {
            $long = true;
            $words = $app->make('translator');
            $words->get('A text to make it read its files');
            $made = [];
            foreach (array_keys((array) json_decode((string) file_get_contents(dirname(__DIR__, 2).'/lang/en.json'), true)) as $text) {
                $made[$text] = '⟦'.$text.' '.trim(chunk_split(str_repeat('ō', 0).str_repeat('o', max(2, (int) ceil(mb_strlen($text) * .4))), 7, ' ')).'⟧';
            }
            (fn () => $this->loaded['*']['*'][$words->getLocale()] = $made + ($this->loaded['*']['*'][$words->getLocale()] ?? []))->call($words);
        }
        static $toned = false;
        if (isset($_GET['tone']) && ! $toned) {
            $toned = true;
            $design = $app->make(App\Domain\Design\SiteDesign::class);
            $worn = ['tone_topic_1' => (object) ['url' => '/only/'], 'tone_1' => $_GET['tone']] + $design->themeSettings();
            (fn () => $this->themeSettings = $worn)->call($design);
        }
        if (isset($_GET['bare'])) {
            return;
        }
        // As Teme does: Dogs is the page's own item on its first page, and on any page but the front one it is what the page is inside.
        $at = request()->getPathInfo();
        $link = fn (string $l, string $u, array $c = [], ?string $n = null): array => ['label' => $l, 'url' => $u, 'current' => $l === 'Dogs' && $at === '/category/dogs/', 'inside' => $l === 'Dogs' && ! in_array($at, ['/', '/category/dogs/'], true), 'opensNewTab' => $n !== null, 'heading' => false, 'network' => $n === 'none' ? null : $n, 'children' => $c];
        $names = ['Amphibians', 'Birds', 'Bovidae', 'Cats', 'Dogs', 'Fish', 'Horses', 'Insects', 'Invertebrates', 'Mammals', 'Reptiles', 'Rodents', 'Farm animals', 'Wildlife law', 'Hunting', 'Fishing', 'Pets', 'Livestock', 'Exotic pets', 'Snakes', 'Spiders', 'Butterflies', 'Owls', 'Hawks', 'Marine life'];
        // The site's own largest categories stand behind the made-up names, as a menu's links to categories do.
        static $terms = null;
        $terms ??= array_values($app->make(App\Domain\Site\ListingViews::class)->termLinks(Illuminate\Support\Facades\DB::table('terms')->where('taxonomy', 'category')->whereNull('parent_id')->where('published_count', '>', 0)->orderByDesc('published_count')->limit(12)->pluck('id')->map(fn ($id): string => (string) $id)->all()));
        $section = function (string $n, int $at) use ($link, $terms): array {
            $term = $n === 'Dogs' ? null : $terms[$at] ?? null;

            return ['term' => $term] + $link($n, $term->url ?? '/category/'.strtolower($n).'/');
        };
        $names = array_slice($names, 0, (int) ($_GET['sections'] ?? 12));
        $slots = [
            'primary' => ['label' => 'p', 'tree' => array_map($section, $names, array_keys($names))],
            'network' => ['label' => 'n', 'tree' => [$link('Example Homes', 'https://example.com/1', [], 'none'), $link('Example Films', 'https://example.com/2', [], 'none'), $link('Example Plants', 'https://example.com/3', [], 'none')]],
            'footer' => ['label' => 'f', 'tree' => [$link('About', '/about/'), $link('Contact', '/contact/'), $link('Privacy policy', '/privacy/'), $link('Terms of use', '/terms/')]],
            'social' => ['label' => 's', 'tree' => [$link('Facebook', 'https://facebook.com/example', [], 'facebook'), $link('Pinterest', 'https://www.pinterest.com/example/', [], 'none'), $link('Threads', 'https://threads.com/example', [], 'threads'), $link('X', 'https://x.com/example', [], 'x')]],
        ];
        if (isset($_GET['top'])) {
            $slots['top'] = ['label' => 't', 'tree' => [$link('Write for us', '/write/'), $link('Contact', '/contact/'), $link('Newsletter', '/newsletter/'), $link('Advertise', '/advertise/')]];
        }
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        // Once: the cards made below are views too.
        static $filled = false;
        if (! isset($_GET['fill']) || $filled) {
            return;
        }
        $filled = true;
        $design = $app->make(App\Domain\Design\SiteDesign::class);
        $own = ['publisher' => 'Example Media', 'about' => 'A made-up line about the site, for its readers.', 'footer_question' => 'Looking for a made-up animal?'] + $design->themeSettings();
        (fn () => $this->themeSettings = $own)->call($design);
        $region = fn (string $html, ?int $min = null): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        $titles = ['Example Lets You Keep a Found Deer, but Only After an Officer Issues You a Free Salvage Tag', 'Types of Eagles', 'How Many Hours You Have to Report a Stray Dog You Find'];
        $list = '<section><h2>Most read</h2><ol>'.implode('', array_map(fn (string $t): string => '<li><a href="/">'.$t.'</a></li>', $titles)).'</ol></section>';
        $own = '<div class="card-theme card-theme-contents" data-theme-card="banner:contents">'.view('theme::cards.own.contents')->render().'</div>';
        $made = ['beside' => $region($own.$list), 'after-content' => $region('<p>A card after the article.</p>')];
        // Sections as the owner would add them: core's Featured posts cards, on real stories.
        $stories = $pictured();
        $turn = 0;
        $named = array_values(array_filter($stories, fn ($s) => $s->kicker !== null))[0]->kicker;
        $card = function (string $slug, ?string $heading, int $count, array $change = [], bool $images = true) use ($stories, $copy, $named, &$turn): string {
            // Each section starts at another story.
            $own = array_map(fn (int $i) => $stories[($turn + $i) % count($stories)], range(0, $count - 1));
            $turn += $count;
            $own[0] = $change === [] ? $own[0] : $copy($own[0], $change);

            return view('theme::cards.featured-posts', ['heading' => $heading, 'items' => $own, 'images' => $images, 'term' => $heading === $named->name ? $named : null, 'region' => $slug, 'regionInfo' => new Teme\Contracts\Cards\CardRegion($slug, 'banner')])->render();
        };
        if (isset($_GET['counts'])) {
            $made['front-first'] = $region(implode('', array_map(fn (string $n): string => $card('front-first', "Set of $n", (int) $n), explode(',', $_GET['counts']))));
            $made['front-band'] = $region($card('front-band', 'Chosen by us', 4));
            $plain = '<h2>A plain heading</h2><p class="t-plain">Words the owner wrote, with <a href="/about/">a link</a> in them.</p><figure><figcaption class="t-caption" style="color: var(--teme-muted)">A caption</figcaption></figure>';
            $made['front-band']['html'] .= $plain;
            $made['front-last'] = $region($plain.$card('front-last', 'Words on grey', 3, [], false));
            $made['front-second'] = $region($card('front-second', null, 3).$card('front-second', 'Words only', 5, [], false));
        } else {
            $made['front-first'] = $region($card('front-first', $named->name, 5).$card('front-first', 'Example birds', 3));
            $made['front-band'] = $region($list);
            $made['front-second'] = $region($card('front-second', 'Example insects', 3, ['image' => null, 'standfirst' => 'A made-up opening sentence, for a story that has no picture of its own.']));
            $made['front-last'] = $region($card('front-last', 'Example reptiles', 4).$card('front-last', 'Example mammals', 3));
        }
        $made['beside']['html'] .= $card('beside', 'Example picks', 3);
        foreach (['ad-list' => null, 'ad-front' => null, 'ad-front-middle' => null, 'ad-front-latest' => null, 'ad-latest' => null, 'ad-top' => null, 'ad-beside' => null, 'ad-beside-stay' => 1101, 'ad-end' => null] as $slug => $min) {
            $made[$slug] = $region('<span class="fake">'.$slug.'</span>', $min);
        }
        // An ad that brings its own label, as Ad Placr's does.
        $made['ad-beside'] = $region('<div class="adplacr"><p class="adplacr__label">Advertisement</p><span class="fake">ad-beside</span></div>');
        // An ad of a fixed width, which should stand in the middle of its place.
        $made['ad-end'] = $region('<div class="fixed-ad" style="width: 120px">ad-end</div>');
        (fn () => $this->drawn = $made + $this->drawn)->call($app->make(App\Domain\Regions\Regions::class));
    });
});
$app->handleRequest(Illuminate\Http\Request::capture());
