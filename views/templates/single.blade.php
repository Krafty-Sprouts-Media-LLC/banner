{{--
    An article: its title on the band with who wrote it and ways to share, then its picture and text beside a sidebar of
    whatever the site puts there, its headings and an ad. A plain page has its title, its picture and its text.
--}}
@extends('theme::layouts.base')

@php
    $plain = $page->type === 'page';
    $on = fn (string $key): bool => (bool) ($themeSettings[$key] ?? true);
    $address = str_starts_with($page->url, 'http') ? $page->url : rtrim($site->url, '/').'/'.ltrim($page->url, '/');
    $headings = array_values(array_filter($page->headings, fn (array $heading): bool => $heading['level'] === 2));
    $contents = ! $plain && $on('show_contents') && count($headings) >= 3;
    $talk = $page->comments !== null && ($page->comments->open || $page->comments->count > 0);
    $side = $contents;
@endphp
@unless ($plain)
    @section('progress', '1')
@endunless

@section('main')
    @unless ($plain)
        @regionHasContent('beside') @php($side = true) @endregionHasContent
        @regionHasContent('ad-beside') @php($side = true) @endregionHasContent
        @regionHasContent('ad-beside-stay') @php($side = true) @endregionHasContent
    @endunless
    <article class="story">
        <header class="band">
            <div class="wrap">
                <x-teme::around-title where="before" />
                @include('theme::partials.headline', ['title' => $page->title, 'level' => $isFront ? 2 : 1])
                <x-teme::around-title where="after" />
                @if (($page->standfirst ?? '') !== '')
                    <p class="stand">{{ $page->standfirst }}</p>
                @endif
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
                    @php($caption = trim(($page->lead->caption ?? '').' '.($page->lead->credit ?? '')))
                    <figure class="hero"><x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" />@if ($caption !== '')<figcaption>{{ $caption }}</figcaption>@endif</figure>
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
                            <h2 id="banner-share-h">{{ __('Share this story') }}</h2>
                            @include('theme::partials.share', ['title' => $page->title, 'address' => $address, 'words' => true])
                        </section>
                    @endif
                    @if ($on('show_writer'))
                        @include('theme::partials.writer', ['authors' => $page->authors])
                    @endif
                @endunless
                @regionHasContent('after-content')
                    <div class="after"><x-teme::region name="after-content" /></div>
                @endregionHasContent
                @include('theme::partials.comments', ['comments' => $page->comments])
            </div>
            @if ($side)
                <div class="side">
                    @regionHasContent('beside')
                        <div class="beside"><x-teme::region name="beside" /></div>
                    @endregionHasContent
                    @include('theme::partials.ad', ['region' => 'ad-beside'])
                    <div class="stay">
                        @includeWhen($contents, 'theme::partials.contents', ['headings' => $headings])
                        @include('theme::partials.ad', ['region' => 'ad-beside-stay'])
                    </div>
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
