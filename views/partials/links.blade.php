{{-- A menu's top links as list items, given $items. A heading with no address gives way to the links under it. The page's own link is marked, and the one it is inside, such as its section. --}}
@foreach ($items ?? [] as $item)
    @if (($item['url'] ?? null) !== null)
        <li><a href="{{ $item['url'] }}"@if ($item['current']) aria-current="page"@elseif ($item['inside'] ?? false) aria-current="true"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a></li>
    @elseif ($item['children'] !== [])
        @include('theme::partials.links', ['items' => $item['children']])
    @endif
@endforeach
