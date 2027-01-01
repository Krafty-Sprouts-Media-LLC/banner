{{-- Ways to share a story, given $title, its whole $address, and optionally $words to name each beside its icon. The script shows Copy link, and More where the reader's device has a share sheet. --}}
@php
    $words ??= false;
    $to = [
        'facebook' => ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($address)],
        'x' => ['X', 'https://x.com/intent/post?url='.rawurlencode($address).'&text='.rawurlencode($title)],
        'pinterest' => ['Pinterest', 'https://www.pinterest.com/pin/create/button/?url='.rawurlencode($address).'&description='.rawurlencode($title)],
    ];
@endphp
<ul @class(['share-list', 'words' => $words])>
    @foreach ($to as $network => [$name, $link])
        <li><a href="{{ $link }}" target="_blank" rel="noopener nofollow">@include('theme::partials.mark', ['network' => $network])@if ($words)<span class="vh">{{ __('Share on :name', ['name' => $name]) }}</span><span aria-hidden="true">{{ $name }}</span>@else<span class="vh">{{ __('Share on :name', ['name' => $name]) }}</span>@endif</a></li>
    @endforeach
    <li hidden><button type="button" data-copy="{{ $address }}" data-done="{{ __('Copied') }}" data-failed="{{ __('Couldn’t copy') }}">@include('theme::partials.icon', ['name' => 'link'])<span @class(['vh' => ! $words])>{{ __('Copy link') }}</span></button></li>
    <li hidden><button type="button" data-share="{{ $title }}" data-address="{{ $address }}">@include('theme::partials.icon', ['name' => 'share'])<span @class(['vh' => ! $words])>{{ $words ? __('More') : __('More ways to share') }}</span></button></li>
</ul>
