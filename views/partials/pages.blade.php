{{-- A list's pages, given $pagination: the page before, the numbers Teme works out, and the next. Nothing for one page. --}}
@if ($pagination->previous !== null || $pagination->next !== null)
    <nav class="pages" aria-label="{{ __('Pages') }}">
        <ol>
            @if ($pagination->previous !== null)
                <li><a class="turn" href="{{ $pagination->previous }}" rel="prev">{{ __('Previous page') }}</a></li>
            @endif
            @foreach ($pagination->pages() as $link)
                @php($number = $link['number'] === null ? '' : \Illuminate\Support\Number::format($link['number'], locale: app()->getLocale()))
                <li>@if ($link['number'] === null)<span class="gap" aria-hidden="true">…</span>@elseif ($link['current'])<span aria-current="page"><span class="vh">{{ __('Page :page', ['page' => $number]) }}</span><span aria-hidden="true">{{ $number }}</span></span>@else<a href="{{ $link['url'] }}"><span class="vh">{{ __('Page :page', ['page' => $number]) }}</span><span aria-hidden="true">{{ $number }}</span></a>@endif</li>
            @endforeach
            @if ($pagination->next !== null)
                <li><a class="turn" href="{{ $pagination->next }}" rel="next">{{ __('Next page') }}</a></li>
            @endif
        </ol>
    </nav>
@endif
