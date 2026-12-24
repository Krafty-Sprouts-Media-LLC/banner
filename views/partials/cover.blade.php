{{--
    The top story, given $item and $beside, up to three more. Its headline runs across the band with its opening sentence
    and writer, and its picture overlaps the band. With no picture the others stand in a row under the band.
--}}
<article @class(['cover', 'in-band', 'no-pic' => $item->image === null])>
    <div class="band">
        <div class="wrap">
            @include('theme::partials.headline', ['title' => $item->title, 'url' => $item->url, 'level' => 2])
            <div class="band-side">
                @if (trim((string) $item->standfirst) !== '')
                    <p class="stand">{{ $item->standfirst }}</p>
                @endif
                <p class="meta">@include('theme::partials.authors', ['authors' => $item->authors])@if ($item->kicker !== null) {{ $item->authors === [] ? __('In') : __('in') }} <a href="{{ $item->kicker->url }}">{{ $item->kicker->name }}</a>@endif @if ($item->authors !== [] || $item->kicker !== null)<br>@endif<time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
            </div>
        </div>
    </div>
    @if ($item->image !== null || $beside !== [])
        <div @class(['wrap', 'under', 'only-pic' => $beside === []])>
            @if ($item->image !== null)
                <{{ $tag = $item->url === '' ? 'span' : 'a' }} class="pic"@if ($tag === 'a') href="{{ $item->url }}" tabindex="-1"@endif aria-hidden="true"><x-teme::image :id="$item->image->id" :context="$beside === [] ? 'lead' : 'cover'" :priority="true" :decorative="true" /></{{ $tag }}>
            @endif
            @if ($beside !== [])
                <section class="also aside" aria-labelledby="banner-also-h">
                    <h2 id="banner-also-h">{{ __('More stories') }}</h2>
                    @foreach ($beside as $other)
                        @include('theme::partials.card', ['item' => $other, 'kind' => 'mini', 'pictures' => false])
                    @endforeach
                </section>
            @endif
        </div>
    @endif
</article>
