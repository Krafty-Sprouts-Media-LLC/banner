{{-- The menu and the search, as panels the bar's buttons open. The search suggests stories as the reader types: that is core's own block. Phones have no top of the page, so its links stand here with the footer's, each once. --}}
@php
    $footer = $navigation['footer'] ?? [];
    $known = array_filter(array_column($footer, 'url'));
    $pages = [...array_filter($navigation['top'] ?? [], fn (array $item): bool => ! in_array($item['url'] ?? null, $known, true)), ...$footer];
@endphp
<dialog id="banner-menu" aria-label="{{ __('Menu') }}">
    <div class="panel-top"><p class="name">{{ $site->name }}</p><button class="close" type="button" data-close>{{ __('Close') }}</button></div>
    @include('theme::partials.find', ['id' => 'banner-find-menu', 'look' => 'dark'])
    @if (($navigation['primary'] ?? []) !== [])
        <h2>{{ __('Sections') }}</h2>
        <ul class="menu-list">@include('theme::partials.links', ['items' => $navigation['primary']])</ul>
    @endif
    @if ($pages !== [])
        <ul class="menu-site">@include('theme::partials.links', ['items' => $pages])</ul>
    @endif
    @include('theme::partials.follow')
</dialog>
<dialog id="banner-search" aria-label="{{ __('Search') }}">
    <div class="panel-top"><p class="name">{{ __('Search') }}</p><button class="close" type="button" data-close>{{ __('Close') }}</button></div>
    <x-teme::search-overlay id="banner-find-panel" :action="$language->home" class="suggest" />
</dialog>
