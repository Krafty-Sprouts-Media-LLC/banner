{{--
    A story as a card, given $item and optionally $kind, $level, $section, $author, $dek, $snippet, $pictures and $size.
    $kind: top (picture above the words), mini (a small picture the title runs beside), wide (picture beside the words) or
    row (a story in a list). With no picture a top or wide card is a tinted block of words, and a row is tinted.
    $pictures turns the picture off, and $size is the picture's size on the page. $section shows the story's section, $author its writers, and $dek the excerpt, or the story's opening words when nobody wrote one.
    $snippet, safe HTML from Teme's search, takes the excerpt's place.
--}}
@php
    $kind ??= 'top';
    $level ??= 3;
    $named = ($section ?? true) && $item->kicker !== null;
    $bare = $item->image === null || ! ($pictures ?? true);
    $shape = match (true) {
        $kind === 'row' => 'rowcard'.($bare ? ' nopic' : ''),
        $kind === 'mini' => $bare ? 'text mini' : 'mini',
        default => $bare ? 'text' : $kind,
    };
    $words = ($dek ?? $bare) && $kind !== 'mini' ? trim((string) ($item->standfirst ?? $item->opening())) : '';
@endphp
<article class="card {{ $shape }}">
    @unless ($bare)
        <{{ $tag = $item->url === '' ? 'span' : 'a' }} class="pic"@if ($tag === 'a') href="{{ $item->url }}" tabindex="-1"@endif aria-hidden="true"><x-teme::image :id="$item->image->id" :context="$size ?? match ($kind) { 'mini' => 'thumb', 'row' => 'row', 'wide' => 'cover', default => 'card' }" :decorative="true" /></{{ $tag }}>
    @endunless
    <div class="words">
        @include('theme::partials.headline', ['title' => $item->title, 'url' => $item->url, 'level' => $level])
        @if (trim((string) ($snippet ?? '')) !== '')
            <p class="dek">{!! $snippet !!}</p>
        @elseif ($words !== '')
            <p class="dek">{{ $words }}</p>
        @endif
        <p class="meta">
            @if ($named)<a href="{{ $item->kicker->url }}">{{ $item->kicker->name }}</a>, @endif

            @include('theme::partials.date', ['inside' => $named])@if (($author ?? false) && $item->authors !== []), @include('theme::partials.authors', ['authors' => $item->authors, 'inside' => true])@endif</p>
    </div>
</article>
