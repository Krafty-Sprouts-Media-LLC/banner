{{-- The newest stories as a grid of cards, given $items. The floor template draws it until stage 2 gives the front page its own. --}}
<div class="grid three">
    @foreach ($items as $item)
        @include('theme::partials.card', ['item' => $item, 'level' => 2])
    @endforeach
</div>
