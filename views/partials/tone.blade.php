{{--
    The class that gives a page, or a part of one, its section's colours, given $paths: a category's address, then those of
    the categories it is under. Nothing when the owner keeps the site in yellow and black.
    A colour the owner chose for a category wins. Otherwise a section's place in the section menu picks it, so neighbours
    differ. A page under none of them is slate blue.
--}}
@php
    $tones = ['teal', 'sky', 'brown', 'violet', 'orange', 'blue', 'gold', 'lime', 'pink', 'forest', 'crimson', 'grey'];
    $tone = null;
    if (($themeSettings['colours'] ?? 'sections') === 'sections') {
        $chosen = [];
        foreach (range(1, 3) as $n) {
            $topic = $themeSettings["tone_topic_{$n}"] ?? null;
            if ($topic !== null) {
                $chosen[$topic->url] = $themeSettings["tone_{$n}"] ?? $tones[0];
            }
        }
        $order = [];
        $place = 0;
        foreach ($navigation['primary'] ?? [] as $item) {
            foreach ($item['url'] === null ? $item['children'] : [$item] as $link) {
                foreach ([$link, ...$link['children']] as $each) {
                    $order[$each['url'] ?? ''] ??= $tones[$place % count($tones)];
                }
                $place++;
            }
        }
        foreach (array_filter($paths) as $path) {
            $tone ??= $chosen[$path] ?? $order[$path] ?? null;
        }
        $tone ??= 'slate';
    }
@endphp
{{ $tone === null ? '' : "tone tone-{$tone}" }}
