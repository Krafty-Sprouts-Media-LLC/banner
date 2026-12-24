{{-- A top story's opening sentence, writer, section and date, given what cover.blade.php is. --}}
@php
    $by = $signed && $item->authors !== [];
    $in = $item->kicker !== null && $item->kicker->url !== $within;
@endphp
@if (trim((string) $item->standfirst) !== '')
    <p class="stand">{{ $item->standfirst }}</p>
@endif
<p class="meta">@if ($by)@include('theme::partials.authors', ['authors' => $item->authors])@endif @if ($in){{ $by ? __('in') : __('In') }} <a href="{{ $item->kicker->url }}">{{ $item->kicker->name }}</a>@endif @if ($by || $in)<br>@endif<time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
