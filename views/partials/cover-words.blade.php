{{-- A top story's opening sentence, writer, section and date, given what cover.blade.php is. --}}
@php
    $by = $signed && $item->authors !== [];
    $in = $item->kicker !== null && $item->kicker->url !== $within;
    $opening = trim((string) ($item->standfirst ?? $item->opening()));
@endphp
@if ($opening !== '')
    <p class="stand">{{ $opening }}</p>
@endif
<p class="meta">@if ($by || $in){!! trim(view('theme::partials.authors', ['authors' => $by ? $item->authors : [], 'topic' => $in ? $item->kicker : null])->render()) !!}, @endif @include('theme::partials.date', ['inside' => $by || $in])</p>
