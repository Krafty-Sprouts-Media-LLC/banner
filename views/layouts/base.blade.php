{{-- Every page's frame: core's document, then the page's one <main>, with a place for an ad above and below. A page with nothing to read, such as an error, says so with a "no-ads" section and has none. --}}
<x-teme::document>
    <main id="main" tabindex="-1">
        @if ($isFront)
            <h1 class="vh">{{ $site->name }}</h1>
        @endif
        @yield('main')
    </main>
</x-teme::document>
