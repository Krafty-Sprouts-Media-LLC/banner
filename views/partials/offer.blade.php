{{-- Somewhere to go next, for a page with nothing of its own to show: the six newest stories, given as $newest or read here. --}}
<div class="wrap">
    <section class="block" aria-labelledby="banner-new-h">
        <header>
            <h2 id="banner-new-h">{{ __('Newest articles') }}</h2>
            <p><a href="{{ $language->home }}">{{ __('Go to the front page') }}</a></p>
        </header>
        @if (isset($newest))
            @include('theme::partials.newest', ['items' => $newest])
        @else
            <x-teme::items type="post" :limit="6" partial="partials.newest" />
        @endif
    </section>
</div>
