{{-- A place for an ad, given $region, its region's slug: the word Advertisement, then the ad, with its space held before it arrives. Nothing while the region is empty. --}}
@regionHasContent($region)
    <div class="ad {{ $region }}">
        <p>{{ __('Advertisement') }}</p>
        <div class="ad-space"><x-teme::region :name="$region" /></div>
    </div>
@endregionHasContent
