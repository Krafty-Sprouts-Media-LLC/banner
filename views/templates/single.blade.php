{{--
    An article: its title on the band with who wrote it and ways to share, then its picture and text beside a sidebar of
    whatever the site puts there, more from its section and an ad. A plain page has its title, its picture and its text.
--}}
@extends('theme::layouts.base')

@php
    $plain = $page->type === 'page';
    $on = fn (string $key): bool => (bool) ($themeSettings[$key] ?? true);
    $address = str_starts_with($page->url, 'http') ? $page->url : rtrim($site->url, '/').'/'.ltrim($page->url, '/');
    $headings = array_values(array_filter($page->headings, fn (array $heading): bool => $heading['level'] === 2));
    $talk = $page->comments !== null && ($page->comments->open || $page->comments->count > 0);
    $beside = $plain ? '' : trim(view('theme::partials.place', ['name' => 'beside', 'headings' => $headings])->render());
    $after = trim(view('theme::partials.place', ['name' => 'after-content', 'headings' => $headings])->render());
    $more = ! $plain && $on('show_more') && $page->kicker !== null && $page->kicker->count() > 1;
    $side = $beside !== '' || $more;
    $caption = trim((string) $page->lead?->caption);
    $credit = trim((string) $page->lead?->credit);
@endphp
@unless ($plain)
    @section('progress', '1')
@endunless

@section('main')
    @unless ($plain)
        @regionHasContent('ad-beside') @php($side = true) @endregionHasContent
        @regionHasContent('ad-beside-stay') @php($side = true) @endregionHasContent
    @endunless
    <article class="story">
        <header class="band">
            <div class="wrap">
                <x-teme::around-title where="before" />
                @include('theme::partials.headline', ['title' => $page->title, 'level' => $isFront ? 2 : 1])
                <x-teme::around-title where="after" />
                @include('theme::partials.opening', ['excerpt' => $page->standfirst, 'body' => $page->bodyHtml])
                @unless ($plain)
                    <div class="top-row">
                        @include('theme::partials.byline', ['page' => $page])
                        <div class="acts">
                            @if ($talk)
                                <a class="jump" href="#comments">@include('theme::partials.icon', ['name' => 'comment', 'size' => 20])<span>{{ $page->comments->count === 0 ? __('Comment') : ($page->comments->count === 1 ? __('1 comment') : __(':count comments', ['count' => \Illuminate\Support\Number::format($page->comments->count, locale: app()->getLocale())])) }}</span></a>
                            @endif
                            @if ($on('show_share'))
                                @include('theme::partials.share', ['title' => $page->title, 'address' => $address])
                            @endif
                        </div>
                    </div>
                @endunless
            </div>
        </header>
        <div @class(['wrap', 'with-side', 'alone' => ! $side])>
            <div class="main">
                @if ($page->lead !== null && $page->leadIsFeatured)
                    <figure class="hero"><x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" />@if ($caption !== '' || $credit !== '')<figcaption>{{ $caption }} @if ($credit !== '')<span class="credit">{{ $credit }}</span>@endif</figcaption>@endif</figure>
                @endif
                <div @class(['read-row', 'no-rail' => $plain || ! $on('show_share'), 'first' => $page->lead === null || ! $page->leadIsFeatured])>
                    @if (! $plain && $on('show_share'))
                        <div class="rail">@include('theme::partials.share', ['title' => $page->title, 'address' => $address])</div>
                    @endif
                    <div class="prose">
                        @include('theme::partials.field-list', ['fields' => $page->shownFields('before')])
                        {!! $page->bodyHtml !!}
                        @include('theme::partials.field-list', ['fields' => $page->shownFields('after')])
                    </div>
                </div>
                @if ($page->tags !== [])
                    <ul class="tags" aria-label="{{ __('Tags') }}">@foreach ($page->tags as $tag)<li><a href="{{ $tag->url }}" rel="tag">{{ $tag->name }}</a></li>@endforeach</ul>
                @endif
                @unless ($plain)
                    @if ($on('show_share'))
                        <section class="share-end" aria-labelledby="banner-share-h">
                            <h2 id="banner-share-h">{{ __('Share this article') }}</h2>
                            @include('theme::partials.share', ['title' => $page->title, 'address' => $address, 'words' => true])
                            <div class="copy-row">
                                <label class="vh" for="banner-address">{{ __('This article’s address') }}</label>
                                <input id="banner-address" type="text" readonly value="{{ $address }}">
                                <button type="button" data-copy="{{ $address }}" data-done="{{ __('Copied') }}" data-failed="{{ __('Couldn’t copy') }}" hidden><span>{{ __('Copy') }}</span></button>
                            </div>
                        </section>
                    @endif
                    @if ($on('show_writer'))
                        @include('theme::partials.writer', ['authors' => $page->authors])
                    @endif
                @endunless
                @if ($after !== '')
                    <div class="after">{!! $after !!}</div>
                @endif
                @include('theme::partials.comments', ['comments' => $page->comments])
            </div>
            @if ($side)
                <div class="side">
                    @if ($beside !== '')
                        <div class="beside">{!! $beside !!}</div>
                    @endif
                    @include('theme::partials.ad', ['region' => 'ad-beside'])
                    @if ($more)
                        <x-teme::items type="post" :term="$page->kicker" :limit="4" :unique="true" partial="partials.more-in" />
                    @endif
                    <div class="stay">@include('theme::partials.ad', ['region' => 'ad-beside-stay'])</div>
                </div>
            @endif
        </div>
    </article>
    @if ($page->related !== [] && $on('show_related'))
        <div class="wrap">
            <section class="block" aria-labelledby="banner-next-h">
                <header><h2 id="banner-next-h">{{ __('Read next') }}</h2></header>
                <div class="grid three">
                    @foreach ($page->related as $related)
                        @include('theme::partials.card', ['item' => $related['item'], 'level' => 3])
                    @endforeach
                </div>
            </section>
        </div>
    @endif
@endsection
