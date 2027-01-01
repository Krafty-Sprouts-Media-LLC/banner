{{--
    The one date an article shows, given $item, an article or one in a list: when it was published, or "Updated …" in its
    place when it was changed more than seven days after. $inside a line it opens with a small letter.
    It is printed from PHP, so no space comes after it where a comma follows.
--}}
@php
    $changed = $item->updated !== null && $item->updated->getTimestamp() - $item->published->getTimestamp() > 7 * 86400;
    $time = '<time datetime="'.e(($changed ? $item->updated : $item->published)->format(DATE_ATOM)).'">'.e($changed ? $item->updatedText : $item->publishedText).'</time>';
    echo $changed ? strtr(e(($inside ?? false) ? __('updated :date') : __('Updated :date')), [':date' => $time]) : $time;
@endphp
