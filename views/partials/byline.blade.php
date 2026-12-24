{{-- Who wrote an article, in which section and when, given $page. --}}
<div class="byline">
    @if ($page->authors !== [])
        @include('theme::partials.initials', ['person' => $page->authors[0]])
    @endif
    <p class="meta">
        @include('theme::partials.authors', ['authors' => $page->authors, 'topic' => $page->kicker])
        <br><time datetime="{{ $page->published->format(DATE_ATOM) }}">{{ $page->publishedText }}</time>@if ($page->updated !== null), {!! strtr(e(__('updated :date')), [':date' => '<time datetime="'.e($page->updated->format(DATE_ATOM)).'">'.e($page->updatedText).'</time>']) !!}@endif
    </p>
</div>
