{{-- Core's pages about writing a comment with no script: the reply page, and the answer to a posted form. The words are core's, so no theme can misstate what happened. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="answer">
        @include('theme::partials.answer-head', ['title' => $page->heading, 'lines' => $page->lead, 'hint' => $page->hint])
        <div class="wrap narrow comments">
            @if ($page->context !== null)
                <div class="c-context">@include('theme::partials.comment-card', ['comment' => $page->context, 'withReply' => false])</div>
            @endif
            @if ($page->echoHtml !== null)
                <section class="c-context" aria-labelledby="echo-h">
                    <h2 id="echo-h">{{ __('What you wrote') }}</h2>
                    <div class="teme-comment-body">{!! $page->echoHtml !!}</div>
                </section>
            @endif
            @if ($page->keep !== null)
                <div class="teme-field"><label for="c-keep">{{ __('Your comment') }}</label><textarea id="c-keep" rows="6" readonly>{{ $page->keep }}</textarea></div>
            @endif
            @if ($page->form !== null)
                <x-teme::comment-form :form="$page->form" />
            @endif
            @if ($page->links !== [])
                <ul class="c-next">
                    @foreach ($page->links as $link)
                        <li><a class="button" href="{{ $link['href'] }}">{{ $link['text'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
