{{-- Everyone who writes for the site as boxes, given $writers by Teme's writers component: picture, name, role, how many articles, bio and links. --}}
<ul class="people">
    @foreach ($writers as $writer)
        @php
            $person = $writer->person;
            $count = $writer->published === 1 ? __('1 article') : __(':count articles', ['count' => \Illuminate\Support\Number::format($writer->published, locale: app()->getLocale())]);
            $tag = $person->url === '' ? 'div' : 'a';
        @endphp
        <li>
            <{{ $tag }} class="person-top"@if ($tag === 'a') href="{{ $person->url }}"@endif>
                @include('theme::partials.initials', ['person' => $person, 'class' => 'big'])
                <span><b>{{ $person->name }}</b>@if (($writer->role ?? '') !== '')<small>{{ $writer->role }}</small>@endif<small>{{ $count }}</small></span>
            </{{ $tag }}>
            @if (($person->bio ?? '') !== '')
                <p>{{ $person->bio }}</p>
            @endif
            @includeWhen($writer->links !== [], 'theme::partials.reach', ['links' => $writer->links, 'name' => $person->name])
        </li>
    @endforeach
</ul>
