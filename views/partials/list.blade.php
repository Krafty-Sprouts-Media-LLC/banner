{{-- A list beside a sidebar, given $items, $pagination, $sorts and what rows.blade.php takes. The sidebar is the article's own place and ad, then the tall one that stays in view. --}}
@php($side = false)
@regionHasContent('beside') @php($side = true) @endregionHasContent
@regionHasContent('ad-beside') @php($side = true) @endregionHasContent
@regionHasContent('ad-latest') @php($side = true) @endregionHasContent
<div @class(['wrap', 'with-side', 'listing', 'alone' => ! $side])>
    <div class="main">
        @if (($sorts ?? null) !== null || $pagination->previous !== null || $pagination->next !== null)
            <div class="toolbar">
                <p>{{ $pagination->total === null ? __('Page :page', ['page' => $pagination->current]) : __('Page :page of :total', ['page' => $pagination->current, 'total' => \Illuminate\Support\Number::format($pagination->total, locale: app()->getLocale())]) }}</p>
                @include('theme::partials.sorts', ['sorts' => $sorts ?? null])
            </div>
        @endif
        @include('theme::partials.rows', ['ad' => true])
        @include('theme::partials.pages', ['pagination' => $pagination])
    </div>
    @if ($side)
        <div class="side">
            @regionHasContent('beside')
                <div class="beside"><x-teme::region name="beside" /></div>
            @endregionHasContent
            @include('theme::partials.ad', ['region' => 'ad-beside'])
            <div class="stay">@include('theme::partials.ad', ['region' => 'ad-latest'])</div>
        </div>
    @endif
</div>
