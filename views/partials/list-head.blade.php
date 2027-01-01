{{--
    What a list is about, from $page: the trail to it, its name, its description and how many stories it has. A category has
    the ones above and under it, and a writer their picture, role and links. The longest word's length, --w, keeps the name on the page,
    and a very long one has the line to itself.
--}}
@php
    $subject = $page->subject;
    $title = $page->heading ?? $subject?->title ?? '';
    $writer = $subject?->kind === 'author';
    $number = fn (int $n): string => \Illuminate\Support\Number::format($n, locale: app()->getLocale());
    $total = $page->total ?? $subject?->publishedCount;
    $around = [...($subject?->parent !== null ? [$subject->parent] : []), ...($subject?->children ?? [])];
    $longest = max(4, ...array_map('mb_strlen', preg_split('/[\s-]+/u', $title) ?: ['']));
    // Teme gives a writer's page no picture, but the stories they are credited on carry it. In a second language the
    // page's address has the language before it, and the writer's own hasn't.
    $person = (object) ['name' => $title, 'picture' => null];
    foreach ($writer ? $page->items : [] as $item) {
        foreach ($item->authors as $author) {
            if ($person->picture === null && $author->url !== '' && str_ends_with((string) $subject->url, $author->url)) {
                $person = $author;
            }
        }
    }
@endphp
<header @class(['list-head', 'person' => $writer])>
    <div class="wrap">
        @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs ?? []])
        <div @class(['lh', 'long' => ! $writer && $longest > 12])>
            @if ($writer)
                @include('theme::partials.initials', ['person' => $person, 'class' => 'huge'])
            @else
                <h1 style="--w:{{ $longest }}">{{ $title }}</h1>
            @endif
            <div>
                @if ($writer)
                    <h1>{{ $title }}</h1>
                    @if (($subject->role ?? '') !== '')
                        <p class="role">{{ $subject->role }}</p>
                    @endif
                @endif
                @if (($page->introHtml ?? '') !== '')
                    <div class="intro">{!! $page->introHtml !!}</div>
                @elseif (($subject?->description ?? '') !== '')
                    <p class="intro">{{ $subject->description }}</p>
                @endif
                @if (($subject?->coverage ?? '') !== '')
                    <p class="covers"><b>{{ __('Writes about') }}</b> {{ $subject->coverage }}</p>
                @endif
                @if ($total !== null && $total > 0)
                    <p class="count">{{ $total === 1 ? __('1 article') : __(':count articles', ['count' => $number($total)]) }}</p>
                @endif
                @include('theme::partials.at', ['pagination' => $page->pagination])
                @includeWhen(($subject?->links ?? []) !== [], 'theme::partials.reach', ['links' => $subject?->links, 'name' => $title])
            </div>
        </div>
        @if ($around !== [])
            <nav class="kinds" aria-label="{{ __('Sections near this one') }}">
                @foreach ($around as $term)
                    @if ($loop->index === ($subject->parent === null ? 0 : 1))
                        <a href="{{ $subject->url }}" aria-current="page">{{ $title }}</a>
                    @endif
                    <a href="{{ $term->url }}">{{ $term === $subject->parent ? __('All :section', ['section' => $term->name]) : $term->name }}</a>
                @endforeach
                @if ($subject->children === [])
                    <a href="{{ $subject->url }}" aria-current="page">{{ $title }}</a>
                @endif
            </nav>
        @endif
    </div>
</header>
