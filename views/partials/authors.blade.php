{{-- "By" and an item's authors, given $authors, each linked to their page unless $plain. Nothing when it credits no one. --}}
@php
    $names = array_map(fn ($author): string => ! ($plain ?? false) && $author->url !== '' ? '<a href="'.e($author->url).'" rel="author">'.e($author->name).'</a>' : e($author->name), $authors);
    $last = array_pop($names);
@endphp
@if ($last !== null){{ __('By') }} {!! $names === [] ? $last : implode(', ', $names).' '.e(__('and')).' '.$last !!}@endif
