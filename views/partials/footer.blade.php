{{-- The foot of the page: a search, then the site's name with a line about it, its sections, its pages and its sister sites. Each column is drawn only when it has something, and the sections' columns follow how many there are. --}}
@php($publisher = html_entity_decode(trim(view('theme::partials.publisher')->render()), ENT_QUOTES | ENT_HTML5))
@php($words = trim((string) ($themeSettings['about'] ?? '')))
@php($question = trim((string) ($themeSettings['footer_question'] ?? '')))
<footer class="foot" id="banner-foot">
    <div class="seek" id="banner-seek">
        <div class="wrap">
            <h2>{{ $question !== '' ? $question : __('Looking for something?') }}</h2>
            @include('theme::partials.find', ['id' => 'banner-find-foot', 'look' => 'light'])
        </div>
    </div>
    <div class="wrap cols">
        <div class="about">
            <p class="name">@include('theme::partials.site-name')</p>
            @if ($words !== '')
                <p>{{ $words }}</p>
            @endif
            @include('theme::partials.follow', ['words' => true])
        </div>
        @foreach (['primary' => [__('Sections'), 'wide'], 'footer' => [__('The site'), ''], 'network' => [__('Our publications'), '']] as $slot => [$title, $class])
            @if (($navigation[$slot] ?? []) !== [])
                <nav class="col {{ $class }}" aria-labelledby="banner-foot-{{ $slot }}">
                    <h2 id="banner-foot-{{ $slot }}">{{ $title }}</h2>
                    <ul>@include('theme::partials.links', ['items' => $navigation[$slot]])</ul>
                </nav>
            @endif
        @endforeach
    </div>
    <div class="wrap base">
        <p>{{ __('© :year :name. All rights reserved.', ['year' => $site->year, 'name' => $publisher === '' ? $site->name : $publisher]) }}</p>
        <a href="#banner-top">{{ __('Back to top') }}@include('theme::partials.icon', ['name' => 'arrow-up', 'size' => 16])</a>
    </div>
</footer>
