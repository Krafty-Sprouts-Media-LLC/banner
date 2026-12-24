{{-- A plain search form, given $id and $look (dark or light). It works with no script. --}}
<form class="find {{ $look }}" role="search" action="{{ $site->url }}" method="get">
    <label class="vh" for="{{ $id }}">{{ __('Search the stories') }}</label>
    <input id="{{ $id }}" type="search" name="s" autocomplete="off" placeholder="{{ __('Search the stories') }}">
    <button type="submit" aria-label="{{ __('Search') }}">@include('theme::partials.icon', ['name' => 'search'])</button>
</form>
