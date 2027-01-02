{{--
    A list's pages, given $pagination: the page before, the numbers, and the next. Nothing for one page. On phones the two
    buttons fill a line and the numbers the one under it.
--}}
@if ($pagination->previous !== null || $pagination->next !== null)
    <nav class="pages" aria-label="{{ __('Pages') }}">
        <ol>
            @if ($pagination->previous !== null)
                <li class="to"><a class="turn" href="{{ $pagination->previous }}" rel="prev">{{ __('Previous page') }}</a></li>
            @endif
            @include('theme::partials.numbers')
            @if ($pagination->next !== null)
                <li class="to"><a class="turn" href="{{ $pagination->next }}" rel="next">{{ __('Next page') }}</a></li>
            @endif
        </ol>
    </nav>
@endif
