{{-- The floor every kind of page without a template of its own falls to. Any view model may land here, so it reads nothing from $page. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="wrap">
        <{{ $isFront ? 'h2' : 'h1' }} class="page-title">{{ __('Newest articles') }}</{{ $isFront ? 'h2' : 'h1' }}>
        <x-teme::items type="post" :limit="6" partial="partials.newest" />
    </div>
@endsection
