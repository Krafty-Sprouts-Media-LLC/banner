{{-- An article's main headings as links, given $headings. The script marks the one being read. --}}
<nav class="box contents" aria-labelledby="banner-contents-h">
    <h2 id="banner-contents-h">{{ __('In this article') }}</h2>
    <ol>
        @foreach ($headings as $heading)
            <li><a href="#{{ $heading['id'] }}">{{ $heading['text'] }}</a></li>
        @endforeach
    </ol>
</nav>
