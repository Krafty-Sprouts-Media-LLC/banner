{{-- The site's social links as icons, from the menu in the Follow icons place. A link with no mark of its own shows its words. Teme doesn't name Pinterest, so its address is read here (see FINDINGS.md). $words shows each link's words beside its icon. --}}
@if (($navigation['social'] ?? []) !== [])
    <ul class="follow" aria-label="{{ __('Follow :name', ['name' => $site->name]) }}">
        @foreach ($navigation['social'] as $item)
            @if (($item['url'] ?? null) !== null)
                @php($network = $item['network'] ?? (preg_match('~^https?://([a-z]+\.)?(pinterest|pin)\.~i', $item['url']) === 1 ? 'pinterest' : (preg_match('~^https?://(t|telegram)\.me/~i', $item['url']) === 1 ? 'telegram' : '')))
                @php($mark = trim(view('theme::partials.mark', ['network' => $network])->render()))
                <li><a href="{{ $item['url'] }}" rel="me noopener"@if ($item['opensNewTab']) target="_blank"@endif @if ($mark === '') class="words"@endif>@if ($mark !== ''){!! $mark !!}<span @class(['vh' => ! ($words ?? false)])>{{ $item['label'] }}</span>@else{{ $item['label'] }}@endif</a></li>
            @endif
        @endforeach
    </ul>
@endif
