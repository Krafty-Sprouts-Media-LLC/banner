{{--
    The top story, given $item and $beside, up to three more. Its headline runs across the band with its opening sentence
    and writer, and its picture overlaps the band. With no picture the others stand in a row under the band.
    On a short list, $aside puts the words beside the picture instead. On any list, $signed false leaves out the writer, and $within is the address
    of the section the list is of, which isn't named again.
--}}
@php
    $signed ??= true;
    $within ??= null;
    $under = ($aside ?? false) && $item->image !== null;
@endphp
<article @class(['cover', 'in-band' => ! $under, 'no-pic' => $item->image === null])>
    <div class="band">
        <div class="wrap">
            @include('theme::partials.headline', ['title' => $item->title, 'url' => $item->url, 'level' => 2])
            @unless ($under)
                <div class="band-side">@include('theme::partials.cover-words')</div>
            @endunless
        </div>
    </div>
    @if ($item->image !== null || $beside !== [])
        <div @class(['wrap', 'under', 'only-pic' => $beside === [] && ! $under])>
            @if ($item->image !== null)
                <{{ $tag = $item->url === '' ? 'span' : 'a' }} class="pic"@if ($tag === 'a') href="{{ $item->url }}" tabindex="-1"@endif aria-hidden="true"><x-teme::image :id="$item->image->id" :context="$beside === [] && ! $under ? 'lead' : 'cover'" :priority="true" :decorative="true" /></{{ $tag }}>
            @endif
            @if ($under)
                <div class="aside">@include('theme::partials.cover-words')</div>
            @endif
            @if ($beside !== [])
                <section class="also aside" aria-labelledby="banner-also-h">
                    <h2 id="banner-also-h">{{ __('More articles') }}</h2>
                    @foreach ($beside as $other)
                        @include('theme::partials.card', ['item' => $other, 'kind' => 'mini', 'pictures' => false, 'section' => $within === null || $other->kicker?->url !== $within])
                    @endforeach
                </section>
            @endif
        </div>
    @endif
</article>
