{{--
    The top of the page on computers: who publishes the site, which opens the list of its sister sites, then search, the
    site's name and the follow icons. Phones have the bar instead. The site's name is the home page's one h1.
--}}
@php
    $publisher = trim((string) ($themeSettings['publisher'] ?? ''));
    $published = preg_match('/^[aeiou]/i', $publisher) === 1 ? __('An :name publication', ['name' => $publisher]) : __('A :name publication', ['name' => $publisher]);
    $sisters = $navigation['network'] ?? [];
@endphp
<header class="head">
    @if ($publisher !== '' || ($navigation['footer'] ?? []) !== [])
        <div class="wrap util">
            @if ($publisher !== '' && $sisters !== [])
                <details class="publisher">
                    <summary>{{ $published }}@include('theme::partials.icon', ['name' => 'caret', 'size' => 14])</summary>
                    <ul>@include('theme::partials.links', ['items' => $sisters])</ul>
                </details>
            @elseif ($publisher !== '')
                <p class="publisher">{{ $published }}</p>
            @else
                <span></span>
            @endif
            <ul class="quick">@include('theme::partials.links', ['items' => array_slice($navigation['footer'] ?? [], 0, 3)])</ul>
        </div>
    @endif
    <div class="wrap mast">
        @include('theme::partials.find', ['id' => 'find-top', 'look' => 'dark'])
        <div class="brand">
            <{{ $isFront ? 'h1' : 'p' }} class="name">@include('theme::partials.site-name')</{{ $isFront ? 'h1' : 'p' }}>
            @if ($site->tagline !== '')
                <p class="tagline">{{ $site->tagline }}</p>
            @endif
        </div>
        @include('theme::partials.follow')
    </div>
</header>
