{{-- A writer's picture, or the first letters of their name, given $person and optionally $class. Decoration: the name is always beside it. --}}
@if ($person->picture !== null)
    <img class="avatar {{ $class ?? '' }}" src="{{ $person->picture['url'] }}" alt="" width="128" height="128"@if (($class ?? '') !== 'huge') loading="lazy"@endif>
@else
    <span class="avatar {{ $class ?? '' }}" aria-hidden="true">{{ mb_strtoupper(implode('', array_map(fn (string $word): string => mb_substr($word, 0, 1), array_slice(preg_split('/\s+/u', trim($person->name)) ?: [], 0, 2)))) }}</span>
@endif
