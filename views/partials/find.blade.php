{{-- A plain search form, given $id, $look (dark, light or large) and optionally $value, the words already searched for. It says how many articles there are to search, and works with no script. --}}
<form class="find {{ $look }}" role="search" action="{{ $language->home }}" method="get">
    <label class="vh" for="{{ $id }}">{{ __('Search the articles') }}</label>
    <input id="{{ $id }}" type="search" name="s" value="{{ $value ?? '' }}" autocomplete="off" placeholder="{{ $site->published > 1 ? __('Search :count articles', ['count' => \Illuminate\Support\Number::format($site->published, locale: app()->getLocale())]) : __('Search the articles') }}">
    <button type="submit" aria-label="{{ __('Search') }}">@include('theme::partials.icon', ['name' => 'search'])</button>
</form>
