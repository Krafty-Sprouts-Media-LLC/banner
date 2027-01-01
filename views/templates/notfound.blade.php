{{-- Nothing at this address: said plainly, with a search and the newest stories. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="lost">
        <header class="band">
            <div class="wrap">
                <h1 class="hed" data-fit="s">{{ __('We can’t find that page') }}</h1>
                <p class="stand">{{ __('The address may be wrong, or the article may have moved. Search for it, or pick a section from the menu.') }}</p>
                @include('theme::partials.find', ['id' => 'banner-find-page', 'look' => 'large'])
            </div>
        </header>
        @includeWhen($page->latest !== [], 'theme::partials.offer', ['newest' => $page->latest])
    </div>
@endsection
