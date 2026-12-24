{{-- A plain search form, given $id, $look (dark, light or large) and optionally $value, the words already searched for. It works with no script. --}}
<form class="find {{ $look }}" role="search" action="{{ $language->home }}" method="get">
    <label class="vh" for="{{ $id }}">{{ __('Search the stories') }}</label>
    <input id="{{ $id }}" type="search" name="s" value="{{ $value ?? '' }}" autocomplete="off" placeholder="{{ __('Search the stories') }}">
    <button type="submit" aria-label="{{ __('Search') }}">@include('theme::partials.icon', ['name' => 'search'])</button>
</form>
