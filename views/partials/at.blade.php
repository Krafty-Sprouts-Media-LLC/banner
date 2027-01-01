{{-- Which page of a list this is, given $pagination; nothing on the first. --}}
@if ($pagination->current > 1)
    <p class="at">{{ $pagination->total === null ? __('Page :page', ['page' => $pagination->current]) : __('Page :page of :total', ['page' => $pagination->current, 'total' => \Illuminate\Support\Number::format($pagination->total, locale: app()->getLocale())]) }}</p>
@endif
