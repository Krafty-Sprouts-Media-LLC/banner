{{-- The orders a reader may choose for a list, given $sorts and optionally $at, the id to come back to. Nothing unless the site allows more than one. --}}
@if ($sorts !== null)
    <nav class="sorts" aria-label="{{ __('Order') }}">
        @foreach ($sorts['options'] as $sort)
            <a href="{{ $sort['url'] }}{{ isset($at) ? '#'.$at : '' }}" rel="nofollow"@if ($sort['current']) aria-current="true"@endif>{{ $sort['label'] }}</a>
        @endforeach
    </nav>
@endif
