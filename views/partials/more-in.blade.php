{{-- The newest articles of an article's section, beside it, from <x-teme::items>, given $items, without what the page shows already, and $term, the section. --}}
<section class="box picks more-in" aria-labelledby="banner-more-h">
    <h2 id="banner-more-h">{{ __('More in :section', ['section' => $term->name]) }}</h2>
    <div class="stack">
        @foreach ($items as $item)
            @include('theme::partials.card', ['item' => $item, 'kind' => 'mini', 'level' => 3, 'section' => false])
        @endforeach
    </div>
    <p class="box-foot"><a href="{{ $term->url }}">{{ __('All :count articles', ['count' => \Illuminate\Support\Number::format($term->count(), locale: app()->getLocale())]) }}@include('theme::partials.icon', ['name' => 'arrow-right', 'size' => 18])</a></p>
</section>
