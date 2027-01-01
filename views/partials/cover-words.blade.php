{{-- A top story's opening sentence, writer, section and date, given what cover.blade.php is. --}}
@php
    $by = $signed && $item->authors !== [];
    $in = $item->kicker !== null && $item->kicker->url !== $within;
    $opening = trim((string) ($item->standfirst ?? $item->opening()));
@endphp
@if ($opening !== '')
    <p class="stand">{{ $opening }}</p>
@endif
<p class="meta">@include('theme::partials.authors', ['authors' => $by ? $item->authors : [], 'topic' => $in ? $item->kicker : null])@if ($by || $in)<br>@endif<time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
