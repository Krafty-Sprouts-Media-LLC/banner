{{-- The way back from a page, given $crumbs, Teme's trail to it. It ends with the page's own name, in plain words. --}}
@if (count($crumbs) > 1)
    <nav class="crumb" aria-label="{{ __('Breadcrumb') }}">
        <ol>
            @foreach ($crumbs as $crumb)
                @if ($loop->last)
                    <li><span aria-current="page">{{ $crumb->name }}</span></li>
                @else
                    <li><a href="{{ $crumb->url }}">{{ $crumb->name }}</a></li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif
