{{--
    What the owner put in a place beside or after an article, given $name, the region's slug, and $headings, the article's
    main headings, or none on a list. Where the owner placed the card "In this article" the headings stand, when there are
    three or more. Nothing when that leaves the place empty.
--}}
@php
    ob_start();
@endphp
<x-teme::region :name="$name" />
@php
    $html = trim((string) ob_get_clean());
    $list = count($headings) >= 3 ? trim(view('theme::partials.contents', ['headings' => $headings, 'place' => $name])->render()) : '';
    $html = $list === ''
        ? preg_replace('~<div class="card-theme card-theme-contents"[^>]*>\s*<!--banner-contents-->\s*</div>~', '', $html)
        : str_replace('<!--banner-contents-->', $list, $html);
    $empty = preg_match('~^(?:<div class="teme-region[^>]*>\s*</div>)?$~', trim((string) $html)) === 1;
@endphp
@if (! $empty)
{!! $html !!}
@endif
