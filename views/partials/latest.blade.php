{{-- The latest stories as a list with page numbers, and a place for a tall ad beside it, given $items, $pagination and, on a posts page, its $title. --}}
<section class="block latest" aria-labelledby="banner-latest-h">
    <header>
        @if ($title !== null)
            <h1 id="banner-latest-h">{{ $title }}</h1>
        @else
            <h2 id="banner-latest-h">{{ __('Latest') }}</h2>
        @endif
        @if ($pagination->current > 1)
            <p>{{ $pagination->total === null ? __('Page :page', ['page' => $pagination->current]) : __('Page :page of :total', ['page' => $pagination->current, 'total' => \Illuminate\Support\Number::format($pagination->total, locale: app()->getLocale())]) }}</p>
        @endif
    </header>
    <div class="with-rail">
        <div>
            <div class="rows">
                @foreach ($items as $item)
                    @include('theme::partials.card', ['item' => $item, 'kind' => 'row', 'author' => true, 'dek' => true])
                    <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @endforeach
            </div>
            @include('theme::partials.pages', ['pagination' => $pagination])
        </div>
        @include('theme::partials.ad', ['region' => 'ad-latest'])
    </div>
</section>
