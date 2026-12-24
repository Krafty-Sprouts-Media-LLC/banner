{{--
    Stories as a list, given $items and optionally $level, $signed (whether to name the writers), $within (the address of the
    section the list is of, which isn't named again), $snippets (the words that matched a search) and $ad (a place after the fifth).
--}}
<div class="rows">
    @foreach ($items as $item)
        @include('theme::partials.card', ['item' => $item, 'kind' => 'row', 'level' => $level ?? 2, 'author' => $signed ?? true, 'section' => ($within ?? null) === null || $item->kicker?->url !== $within, 'dek' => true, 'snippet' => $snippets[$loop->index] ?? null])
        <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
        @if (($ad ?? false) && $loop->iteration === 5 && ! $loop->last)
            @include('theme::partials.ad', ['region' => 'ad-list'])
        @endif
    @endforeach
</div>
