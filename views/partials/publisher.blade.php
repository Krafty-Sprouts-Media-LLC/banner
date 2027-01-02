{{--
    The publisher's name as plain text, already escaped, or nothing: Banner's own setting, else the owner named under
    Settings › Search and social, else the publisher named there. The site's own name isn't a publisher's.
--}}
@php
    $named = trim((string) ($themeSettings['publisher'] ?? '')) ?: ($site->publisherOwner?->name ?? $site->publisher?->name ?? '');
    echo e($named === $site->name ? '' : $named);
@endphp
