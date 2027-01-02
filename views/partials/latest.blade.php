{{-- The latest stories as a list with page numbers, and a place for a tall ad beside it, given $items, $pagination, $sorts and, on a posts page, its $title. A site that lists them another way than newest first has that way's name over them. The front page says how many articles there are in all. --}}
@php
    $chosen = array_values(array_filter($sorts['options'] ?? [], fn (array $sort): bool => $sort['current'] && $sort['key'] !== 'newest'));
@endphp
<section class="block latest" aria-labelledby="banner-latest-h">
    <header>
        @if ($title !== null)
            <h1 id="banner-latest-h">{{ $title }}</h1>
        @else
            <h2 id="banner-latest-h">{{ $chosen[0]['label'] ?? __('Latest') }}</h2>
        @endif
        @include('theme::partials.at')
        @if ($title === null && $pagination->current === 1 && $site->published > 1)
            <p>{{ __(':count articles', ['count' => \Illuminate\Support\Number::format($site->published, locale: app()->getLocale())]) }}</p>
        @endif
        @include('theme::partials.sorts', ['at' => 'banner-latest-h'])
    </header>
    <div class="with-rail">
        <div>
            @include('theme::partials.rows', ['level' => $title !== null ? 2 : 3])
            @include('theme::partials.pages', ['pagination' => $pagination])
        </div>
        @include('theme::partials.ad', ['region' => 'ad-latest'])
    </div>
</section>
