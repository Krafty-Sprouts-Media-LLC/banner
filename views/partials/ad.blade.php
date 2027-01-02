{{-- A place for an ad, given $region, its region's slug: a grey box with the word Advertisement and the ad, with its space held before it arrives. Nothing while the region is empty. --}}
@regionHasContent($region)
    <div class="ad {{ $region }}">
        <div class="ad-space">
            <p>{{ __('Advertisement') }}</p>
            <x-teme::region :name="$region" />
        </div>
    </div>
@endregionHasContent
