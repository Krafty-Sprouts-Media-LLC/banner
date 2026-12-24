{{-- The way back from a page, given $crumbs, Teme's trail to it. The page's own name is left off, since it follows in large type. --}}
@if (count($crumbs) > 1)
    <nav class="crumb" aria-label="{{ __('Breadcrumb') }}">
        <ol>
            @foreach (array_slice($crumbs, 0, -1) as $crumb)
                <li><a href="{{ $crumb->url }}">{{ $crumb->name }}</a></li>
            @endforeach
        </ol>
    </nav>
@endif
