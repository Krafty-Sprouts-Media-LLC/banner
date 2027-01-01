{{--
    Every page's frame: core's document, the header and the bar, the page's one <main>, the footer and the two panels,
    with a place for an ad above and below. A page with nothing to read, such as an error, says so with a "no-ads"
    section and has none. A page to be read says so with a "progress" section and has the line under the bar.
    The whole page wears one section's colours: an article's own, a category's, or the top story's on the front page.
--}}
@php
    $ads = ! $__env->hasSection('no-ads');
    $wears = $page->kicker ?? $page->lead->kicker ?? null;
    $paths = match (true) {
        $wears !== null => [$wears->url, ...array_map(fn ($above): string => $above->url, array_reverse($wears->ancestors()))],
        ($page->subject->kind ?? null) === 'term' => [$page->subject->url, $page->subject->parent?->url],
        default => [],
    };
@endphp
<x-teme::document>
    <div class="page @include('theme::partials.tone', ['paths' => $paths])">
    <span id="banner-top"></span>
    @if ($isFront)
        <h1 class="vh">{{ $site->name }}</h1>
    @endif
    @includeWhen($ads, 'theme::partials.ad', ['region' => 'ad-top'])
    @include('theme::partials.header')
    @include('theme::partials.bar', ['progress' => $__env->hasSection('progress')])
    <main id="main" tabindex="-1">
        @yield('main')
    </main>
    @includeWhen($ads, 'theme::partials.ad', ['region' => 'ad-end'])
    @include('theme::partials.footer')
    @include('theme::partials.panels')
    </div>
</x-teme::document>
