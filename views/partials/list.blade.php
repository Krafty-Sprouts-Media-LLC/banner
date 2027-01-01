{{-- A list beside a sidebar, given $items, $pagination, $sorts and what rows.blade.php takes. The sidebar is the article's own place and ad, then the tall one that stays in view. --}}
@php
    $beside = trim(view('theme::partials.place', ['name' => 'beside', 'headings' => []])->render());
    $side = $beside !== '';
@endphp
@regionHasContent('ad-beside') @php($side = true) @endregionHasContent
@regionHasContent('ad-latest') @php($side = true) @endregionHasContent
<div @class(['wrap', 'with-side', 'listing', 'alone' => ! $side])>
    <div class="main">
        @if (($sorts ?? null) !== null)
            <div class="toolbar">@include('theme::partials.sorts')</div>
        @endif
        @include('theme::partials.rows', ['ad' => true])
        @include('theme::partials.pages', ['pagination' => $pagination])
    </div>
    @if ($side)
        <div class="side">
            @if ($beside !== '')
                <div class="beside">{!! $beside !!}</div>
            @endif
            @include('theme::partials.ad', ['region' => 'ad-beside'])
            <div class="stay">@include('theme::partials.ad', ['region' => 'ad-latest'])</div>
        </div>
    @endif
</div>
