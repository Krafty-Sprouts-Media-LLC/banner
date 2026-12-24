{{--
    Every page's frame: core's document, the header and the bar, the page's one <main>, the footer and the two panels,
    with a place for an ad above and below. A page with nothing to read, such as an error, says so with a "no-ads"
    section and has none. A page to be read says so with a "progress" section and has the line under the bar.
--}}
@php($ads = ! $__env->hasSection('no-ads'))
<x-teme::document>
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
</x-teme::document>
