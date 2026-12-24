{{-- The floor every kind of page without a template of its own falls to. Any view model may land here, so it reads nothing from $page. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="wrap">
        @unless ($isFront)
            <h1 class="page-title">{{ __('Newest stories') }}</h1>
        @endunless
        <x-teme::items type="post" :limit="6" partial="partials.story-list" />
    </div>
@endsection
