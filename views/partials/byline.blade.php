{{-- Who wrote an article, in which section and when, given $page. --}}
<div class="byline">
    @if ($page->authors !== [])
        @include('theme::partials.initials', ['person' => $page->authors[0]])
    @endif
    <p class="meta">
        @include('theme::partials.authors', ['authors' => $page->authors, 'topic' => $page->kicker])
        <br>@include('theme::partials.date', ['item' => $page])
    </p>
</div>
