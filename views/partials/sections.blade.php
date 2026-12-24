{{-- A run of the front page's sections, given $region, the place the owner adds them to. Nothing while it is empty. --}}
@regionHasContent($region)
    <div class="wrap sections {{ $region }}"><x-teme::region :name="$region" /></div>
@endregionHasContent
