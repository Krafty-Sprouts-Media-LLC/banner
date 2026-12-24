{{-- The menu and the search, as panels the bar's buttons open. The search suggests stories as the reader types: that is core's own block. --}}
<dialog id="banner-menu" aria-label="{{ __('Menu') }}">
    <div class="panel-top"><p class="name">{{ $site->name }}</p><button class="close" type="button" data-close>{{ __('Close') }}</button></div>
    @include('theme::partials.find', ['id' => 'banner-find-menu', 'look' => 'dark'])
    @if (($navigation['primary'] ?? []) !== [])
        <h2>{{ __('Sections') }}</h2>
        <ul class="menu-list">@include('theme::partials.links', ['items' => $navigation['primary']])</ul>
    @endif
    @if (($navigation['footer'] ?? []) !== [])
        <ul class="menu-site">@include('theme::partials.links', ['items' => $navigation['footer']])</ul>
    @endif
    @include('theme::partials.follow')
</dialog>
<dialog id="banner-search" aria-label="{{ __('Search') }}">
    <div class="panel-top"><p class="name">{{ __('Search') }}</p><button class="close" type="button" data-close>{{ __('Close') }}</button></div>
    <x-teme::search-overlay id="banner-find-panel" :action="$language->home" class="suggest" />
</dialog>
