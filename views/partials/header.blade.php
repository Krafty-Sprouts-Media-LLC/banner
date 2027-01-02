{{--
    The top of the page on computers: who publishes the site, or Our publications when nobody is named, which opens the
    list of its sister sites, and the Top links
    menu, or the footer's first three links when that is empty; then search, the site's name and the follow icons. Phones
    have the bar instead.
--}}
@php
    $publisher = html_entity_decode(trim(view('theme::partials.publisher')->render()), ENT_QUOTES | ENT_HTML5);
    $published = preg_match('/^[aeiou]/i', $publisher) === 1 ? __('An :name publication', ['name' => $publisher]) : __('A :name publication', ['name' => $publisher]);
    $sisters = $navigation['network'] ?? [];
    $quick = ($navigation['top'] ?? []) ?: array_slice($navigation['footer'] ?? [], 0, 3);
@endphp
<header class="head">
    @if ($publisher !== '' || $sisters !== [] || $quick !== [])
        <div class="wrap util">
            @if ($sisters !== [])
                <details class="publisher">
                    <summary>{{ $publisher !== '' ? $published : __('Our publications') }}@include('theme::partials.icon', ['name' => 'caret', 'size' => 14])</summary>
                    <ul>@include('theme::partials.links', ['items' => $sisters])</ul>
                </details>
            @elseif ($publisher !== '')
                <p class="publisher">{{ $published }}</p>
            @else
                <span></span>
            @endif
            <ul class="quick">@include('theme::partials.links', ['items' => $quick])</ul>
        </div>
    @endif
    <div class="wrap mast">
        @include('theme::partials.find', ['id' => 'banner-find-top', 'look' => 'dark'])
        <div class="brand">
            <p class="name">@include('theme::partials.site-name')</p>
            @if ($site->tagline !== '')
                <p class="tagline">{{ $site->tagline }}</p>
            @endif
        </div>
        @include('theme::partials.follow')
    </div>
</header>
