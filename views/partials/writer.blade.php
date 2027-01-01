{{-- About each writer who has something to show, a bio or a page of their own, given $authors. --}}
@foreach ($authors as $person)
    @if (($person->bio ?? '') !== '' || $person->url !== '')
        <section class="writer" aria-labelledby="banner-writer-{{ $loop->index }}">
            @include('theme::partials.initials', ['person' => $person, 'class' => 'big'])
            <div>
                <p class="by-label">{{ __('Written by') }}</p>
                <h2 class="writer-name" id="banner-writer-{{ $loop->index }}">@if ($person->url !== '')<a href="{{ $person->url }}">{{ $person->name }}</a>@else{{ $person->name }}@endif</h2>
                @if (($person->bio ?? '') !== '')
                    <p class="writer-bio">{{ $person->bio }}</p>
                @endif
                @includeWhen(($person->links ?? []) !== [], 'theme::partials.reach', ['links' => $person->links, 'name' => $person->name])
                @if ($person->url !== '')
                    <p><a class="button" href="{{ $person->url }}">{{ __('All articles by :name', ['name' => $person->name]) }}@include('theme::partials.icon', ['name' => 'arrow-right', 'size' => 18])</a></p>
                @endif
            </div>
        </section>
    @endif
@endforeach
