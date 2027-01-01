{{-- A section the front page builds by itself, given $term, a category, and $items, its newest stories that the page doesn't show already. Teme's list component draws it, and draws nothing when there are none. --}}
<div class="wrap sections own">@include('theme::partials.section', ['heading' => $term?->name, 'items' => $items, 'images' => true, 'term' => $term])</div>
