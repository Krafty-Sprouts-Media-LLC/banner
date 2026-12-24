{{--
    The bar that stays at the top: the sections, and once the header has gone the site's name and a search button. On
    phones it is the whole header. Menu and Search open panels; with no script they lead to the footer's lists.
--}}
<div class="bar">
    <div class="wrap">
        <a class="icon menu-button" href="#banner-foot" data-open="banner-menu" role="button" aria-label="{{ __('Menu') }}">@include('theme::partials.icon', ['name' => 'menu', 'size' => 24])</a>
        <div class="bar-name">@include('theme::partials.site-name')</div>
        @if (($navigation['primary'] ?? []) !== [])
            <nav aria-label="{{ __('Sections') }}"><ul>@include('theme::partials.links', ['items' => $navigation['primary']])</ul></nav>
        @endif
        <a class="icon bar-search" href="#banner-seek" data-open="banner-search" role="button" aria-label="{{ __('Search') }}">@include('theme::partials.icon', ['name' => 'search', 'size' => 24])</a>
    </div>
    @if (($progress ?? false) && ($themeSettings['show_progress'] ?? true))
        <div class="progress" aria-hidden="true"><i></i></div>
    @endif
</div>
