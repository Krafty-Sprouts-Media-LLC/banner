{{-- The top of a page that answers a reader, given $title, $lines, HTML that core built and escaped, and optionally $hint. Core's script moves to its heading by the id. --}}
<header class="band">
    <div class="wrap">
        @include('theme::partials.headline', ['title' => $title, 'url' => '', 'level' => 1, 'anchor' => 'page-h'])
        @foreach ($lines as $line)
            <p class="stand">{!! $line !!}</p>
        @endforeach
        @if (($hint ?? null) !== null)
            <p class="stand">{{ $hint }}</p>
        @endif
    </div>
</header>
