{{-- The newest stories as a grid of cards, given $items, for a page with no template of its own until stage 3 gives it one. --}}
<div class="grid three">
    @foreach ($items as $item)
        @include('theme::partials.card', ['item' => $item, 'level' => 2])
    @endforeach
</div>
