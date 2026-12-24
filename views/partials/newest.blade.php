{{-- The newest stories as a grid of cards, given $items, for a page that has nothing of its own to show. --}}
<div class="grid three">
    @foreach ($items as $item)
        @include('theme::partials.card', ['item' => $item, 'kind' => 'top', 'level' => 3])
    @endforeach
</div>
