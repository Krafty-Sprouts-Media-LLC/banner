<?php

// balafama wearing Banner, for the browser checks and to look at: tests/browser/run.mjs starts it, and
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
    $app->resolving(App\Domain\Themes\ActiveTheme::class, function ($active) use ($app): void {
        $banner = $app->make(App\Domain\Themes\ThemeRegistry::class)->find('banner') ?? throw new RuntimeException('No theme called banner.');
        (fn () => [$this->read, $this->theme] = [true, $banner])->call($active);
        (fn () => $this->point())->call($active);
    });
    $copy = function (object $o, array $new): object {
        $values = array_merge((fn (): array => get_object_vars($this))->call($o), $new);
        $class = new ReflectionClass($o);

        return $class->newInstanceArgs(array_map(fn ($p) => $values[$p->getName()], $class->getConstructor()->getParameters()));
    };
    $views = Illuminate\Support\Facades\View::getFacadeRoot();
    if (isset($_GET['edge'])) {
        // A title that can't break, a very long one, and stories with no picture and a writer with no account.
        $views->composer('theme::partials.story-list', function ($view) use ($copy): void {
            $items = $view->getData()['items'];
            $plain = ['image' => null, 'standfirst' => null];
            $view->with('items', [
                $copy($items[0], ['title' => str_repeat('Unbreakable', 6), ...$plain]),
                $copy($items[0], ['title' => rtrim(str_repeat('A very long title that goes on ', 7)), ...$plain]),
                ...$items,
            ]);
        });
        $views->composer('theme::templates.single', function ($view) use ($copy): void {
            $page = $view->getData()['page'];
            $writer = new App\Domain\Site\ViewModels\Person(...array_merge(array_fill_keys(array_map(fn ($p) => $p->getName(), (new ReflectionClass(App\Domain\Site\ViewModels\Person::class))->getConstructor()->getParameters()), null), ['name' => 'Ada Lovelace', 'url' => '', 'bio' => 'Writes about engines.', 'picture' => null]));
            $view->with('page', $copy($page, ['lead' => null, 'leadIsFeatured' => false, 'authors' => [$writer]]));
        });
    }
    $views->creator('theme::*', function () use ($app): void {
        if (isset($_GET['bare'])) {
            return;
        }
        $link = fn (string $l, string $u, array $c = [], ?string $n = null): array => ['label' => $l, 'url' => $u, 'current' => $l === 'Dogs', 'opensNewTab' => $n !== null, 'heading' => false, 'network' => $n === 'none' ? null : $n, 'children' => $c];
        $names = ['Amphibians', 'Birds', 'Bovidae', 'Cats', 'Dogs', 'Fish', 'Horses', 'Insects', 'Invertebrates', 'Mammals', 'Reptiles', 'Rodents', 'Farm animals', 'Wildlife law', 'Hunting', 'Fishing', 'Pets', 'Livestock', 'Exotic pets', 'Snakes', 'Spiders', 'Butterflies', 'Owls', 'Hawks', 'Marine life'];
        $slots = [
            'primary' => ['label' => 'p', 'tree' => array_map(fn (string $n): array => $link($n, '/category/'.strtolower($n).'/'), array_slice($names, 0, (int) ($_GET['sections'] ?? 12)))],
            'network' => ['label' => 'n', 'tree' => [$link('Example Homes', 'https://example.com/1', [], 'none'), $link('Example Films', 'https://example.com/2', [], 'none'), $link('Example Plants', 'https://example.com/3', [], 'none')]],
            'footer' => ['label' => 'f', 'tree' => [$link('About', '/about/'), $link('Contact', '/contact/'), $link('Privacy policy', '/privacy/'), $link('Terms of use', '/terms/')]],
            'social' => ['label' => 's', 'tree' => [$link('Facebook', 'https://facebook.com/example', [], 'facebook'), $link('Pinterest', 'https://www.pinterest.com/example/', [], 'none'), $link('Threads', 'https://threads.com/example', [], 'threads'), $link('X', 'https://x.com/example', [], 'x')]],
        ];
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        if (! isset($_GET['fill'])) {
            return;
        }
        $design = $app->make(App\Domain\Design\SiteDesign::class);
        $own = ['publisher' => 'Example Media', 'about' => 'A made-up line about the site, for its readers.'] + $design->themeSettings();
        (fn () => $this->themeSettings = $own)->call($design);
        $region = fn (string $html, ?int $min = null): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        $titles = ['Example Lets You Keep a Found Deer, but Only After an Officer Issues You a Free Salvage Tag', 'Types of Eagles', 'How Many Hours You Have to Report a Stray Dog You Find'];
        $list = '<section><h2>Most read</h2><ol>'.implode('', array_map(fn (string $t): string => '<li><a href="/">'.$t.'</a></li>', $titles)).'</ol></section>';
        $made = ['beside' => $region($list), 'after-content' => $region('<p>A card after the article.</p>')];
        foreach (['ad-top' => null, 'ad-beside' => null, 'ad-beside-stay' => 1101, 'ad-end' => null] as $slug => $min) {
            $made[$slug] = $region('<span class="fake">'.$slug.'</span>', $min);
        }
        (fn () => $this->drawn = $made + $this->drawn)->call($app->make(App\Domain\Regions\Regions::class));
    });
});
$app->handleRequest(Illuminate\Http\Request::capture());
