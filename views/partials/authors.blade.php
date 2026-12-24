{{--
    Who wrote a story, given $authors, each linked to their page unless $plain, and optionally $topic, the section it is in.
    A whole phrase each time, so a translator can put its words in any order. $inside a line it opens with a small letter.
    Nothing when there is neither.
--}}
@php
    $people = array_map(fn ($author): string => ! ($plain ?? false) && $author->url !== '' ? '<a href="'.e($author->url).'" rel="author">'.e($author->name).'</a>' : e($author->name), $authors);
    $last = array_pop($people);
    $names = $people === [] ? $last : strtr(e(__(':names and :last')), [':names' => implode(', ', $people), ':last' => $last]);
    $place = ($topic ?? null) === null ? null : '<a href="'.e($topic->url).'">'.e($topic->name).'</a>';
    $phrase = match (true) {
        $names === null && $place === null => '',
        $names === null => __('In :section'),
        $place !== null => __('By :names in :section'),
        $inside ?? false => __('by :names'),
        default => __('By :names'),
    };
@endphp
{!! strtr(e($phrase), [':names' => (string) $names, ':section' => (string) $place]) !!}
