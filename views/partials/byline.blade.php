{{-- Who wrote an article, in which section and when, given $page. --}}
<div class="byline">
    @if ($page->authors !== [])
        @include('theme::partials.initials', ['person' => $page->authors[0]])
    @endif
    <p class="meta">
        @if ($page->authors !== [])<span class="by">@include('theme::partials.authors', ['authors' => $page->authors])</span>@endif
        @if ($page->kicker !== null){{ $page->authors !== [] ? __('in') : __('In') }} <a href="{{ $page->kicker->url }}">{{ $page->kicker->name }}</a>@endif
        <br><time datetime="{{ $page->published->format(DATE_ATOM) }}">{{ $page->publishedText }}</time>@if ($page->updated !== null), {{ __('updated') }} <time datetime="{{ $page->updated->format(DATE_ATOM) }}">{{ $page->updatedText }}</time>@endif
    </p>
</div>
