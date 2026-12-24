{{-- An article's excerpt under its title, given $excerpt and $body, its HTML. Many sites use the first sentence as the excerpt, so nothing is drawn when the text opens with the same words. --}}
@php
    $flat = fn (string $html): string => trim((string) preg_replace('/[\s\x{A0}]+/u', ' ', html_entity_decode(strip_tags((string) preg_replace('~<figure\b.*?</figure>|</(?:p|h[1-6]|li|div|blockquote)>|<br ?/?>~is', ' ', $html)), ENT_QUOTES | ENT_HTML5)));
    $said = trim((string) $excerpt);
    $start = rtrim($flat(e($said)), " .…");
    $text = $flat(mb_substr((string) $body, 0, 20000));
    $doubled = $start !== '' && str_starts_with($text, $start) && preg_match('/^[\p{L}\p{N}]/u', mb_substr($text, mb_strlen($start), 1)) !== 1;
@endphp
@if ($said !== '' && ! $doubled)
    <p class="stand">{{ $said }}</p>
@endif
