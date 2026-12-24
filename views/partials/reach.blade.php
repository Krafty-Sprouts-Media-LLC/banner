{{-- Where else a writer can be found, given $links, the ones they chose to show, and $name. A known network is its mark, and any other site a globe with its address. --}}
@php
    $networks = ['facebook.com' => 'facebook', 'x.com' => 'x', 'twitter.com' => 'x', 'instagram.com' => 'instagram', 'linkedin.com' => 'linkedin', 'threads.com' => 'threads', 'threads.net' => 'threads', 't.me' => 'telegram'];
@endphp
<ul class="reach" aria-label="{{ __('Follow :name', ['name' => $name]) }}">
    @foreach ($links as $link)
        @php
            $host = preg_replace('/^(www|m)\./', '', mb_strtolower((string) parse_url($link->url, PHP_URL_HOST)));
            $network = $networks[$host] ?? (preg_match('/(^|\.)(pinterest\.[a-z.]+|pin\.it)$/', $host) === 1 ? 'pinterest' : (str_ends_with($host, '.linkedin.com') ? 'linkedin' : null));
        @endphp
        <li><a href="{{ $link->url }}" rel="me noopener"@if ($network === null) class="site"@endif>@if ($network !== null)@include('theme::partials.mark', ['network' => $network])<span class="vh">{{ $link->label }}</span>@else @include('theme::partials.icon', ['name' => 'globe', 'size' => 20])<span>{{ $link->label !== '' ? $link->label : $host }}</span>@endif</a></li>
    @endforeach
</ul>
