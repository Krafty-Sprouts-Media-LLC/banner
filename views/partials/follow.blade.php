{{--
    The site's social links as icons: the menu in the Follow icons place, or Teme's own Social links when that is empty.
    A network Banner has no mark for gets Teme's from Social links, and any other link shows its words. Teme doesn't name
    Pinterest in a menu, so its address is read here.
    $words shows each link's words beside its icon.
--}}
@php
    $follows = array_values(array_filter($navigation['social'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null));
    if ($follows === []) {
        $follows = array_map(fn ($link): array => ['url' => $link->url, 'label' => $link->name, 'network' => $link->network, 'opensNewTab' => false, 'icon' => $link->network !== null ? $link->icon() : ''], $site->social);
    }
@endphp
@if ($follows !== [])
    <ul class="follow" aria-label="{{ __('Follow :name', ['name' => $site->name]) }}">
        @foreach ($follows as $item)
            @php
                $network = $item['network'] ?? (preg_match('~^https?://([a-z]+\.)?(pinterest|pin)\.~i', $item['url']) === 1 ? 'pinterest' : (preg_match('~^https?://(t|telegram)\.me/~i', $item['url']) === 1 ? 'telegram' : ''));
                $mark = trim(view('theme::partials.mark', ['network' => $network])->render()) ?: ($item['icon'] ?? '');
            @endphp
            <li><a href="{{ $item['url'] }}" rel="me noopener"@if ($item['opensNewTab']) target="_blank"@endif @if ($mark === '') class="words"@endif>@if ($mark !== ''){!! $mark !!}<span @class(['vh' => ! ($words ?? false)])>{{ $item['label'] }}</span>@else{{ $item['label'] }}@endif</a></li>
        @endforeach
    </ul>
@endif
