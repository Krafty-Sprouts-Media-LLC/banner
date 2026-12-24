{{-- The latest stories as a list with page numbers, and a place for a tall ad beside it, given $items, $pagination, $sorts and, on a posts page, its $title. A site that lists them another way than newest first has that way's name over them. --}}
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
        @if ($pagination->current > 1)
            <p>{{ $pagination->total === null ? __('Page :page', ['page' => $pagination->current]) : __('Page :page of :total', ['page' => $pagination->current, 'total' => \Illuminate\Support\Number::format($pagination->total, locale: app()->getLocale())]) }}</p>
        @endif
    </header>
    <div class="with-rail">
        <div>
            <div class="rows">
                @foreach ($items as $item)
                    @include('theme::partials.card', ['item' => $item, 'kind' => 'row', 'level' => $title !== null ? 2 : 3, 'author' => true, 'dek' => true])
                    <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @endforeach
            </div>
            @include('theme::partials.pages', ['pagination' => $pagination])
        </div>
        @include('theme::partials.ad', ['region' => 'ad-latest'])
    </div>
</section>
