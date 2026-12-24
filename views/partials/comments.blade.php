{{-- The thread, given $comments. Nothing while comments are off, or when they are closed and there are none. The form is core's, and core's script finds the data-teme-* hooks, never these classes. --}}
@if ($comments !== null && ($comments->open || $comments->count > 0))
<section class="comments" id="comments" aria-labelledby="comments-h">
    <div class="comments-top">
        <h2 id="comments-h" data-teme-count="{{ $comments->count }}">{{ $comments->count === 0 ? __('Comments') : ($comments->count === 1 ? __('1 comment') : __(':count comments', ['count' => \Illuminate\Support\Number::format($comments->count, locale: app()->getLocale())])) }}</h2>
        @if ($comments->form !== null)
            <a class="button" href="#respond">{{ __('Leave a comment') }}</a>
        @endif
    </div>
    @if ($comments->count === 0)
        <p class="c-empty" data-teme-empty>{{ __('No comments yet. Start the conversation.') }}</p>
    @endif
    <ol class="c-thread" data-teme-thread data-teme-depth="{{ $comments->depth }}"@if ($comments->items === []) hidden @endif>
        @foreach ($comments->items as $comment)
            @include('theme::partials.comment', ['comment' => $comment])
        @endforeach
    </ol>
    @if ($comments->total > 1)
        {{-- Oldest first, so back is Older and on is Newer. --}}
        <nav class="pages" aria-label="{{ __('Pages of comments') }}">
            <ol>
                @if ($comments->pagination->previous !== null)
                    <li><a class="turn" href="{{ $comments->pagination->previous }}" rel="prev">{{ __('Older comments') }}</a></li>
                @endif
                @foreach ($comments->pagination->pages() as $link)
                    @php($number = $link['number'] === null ? '' : \Illuminate\Support\Number::format($link['number'], locale: app()->getLocale()))
                    <li>@if ($link['number'] === null)<span class="gap" aria-hidden="true">…</span>@elseif ($link['current'])<span aria-current="page"><span class="vh">{{ __('Page :page', ['page' => $number]) }}</span><span aria-hidden="true">{{ $number }}</span></span>@else<a href="{{ $link['url'] }}"><span class="vh">{{ __('Page :page', ['page' => $number]) }}</span><span aria-hidden="true">{{ $number }}</span></a>@endif</li>
                @endforeach
                @if ($comments->pagination->next !== null)
                    <li><a class="turn" href="{{ $comments->pagination->next }}" rel="next">{{ __('Newer comments') }}</a></li>
                @endif
            </ol>
        </nav>
    @endif
    @if ($comments->form !== null)
        <x-teme::comment-form :form="$comments->form" />
    @else
        <p class="c-closed">{{ __('Comments are closed.') }}</p>
        <x-teme::thread-script />
    @endif
</section>
@endif
