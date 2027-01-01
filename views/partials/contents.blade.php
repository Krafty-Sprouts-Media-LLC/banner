{{-- An article's main headings as links, given $headings and $place, the region it stands in. The script marks the one being read. --}}
<nav class="box contents" aria-labelledby="banner-contents-{{ $place }}">
    <h2 id="banner-contents-{{ $place }}">{{ __('In this article') }}</h2>
    <ol>
        @foreach ($headings as $heading)
            <li><a href="#{{ $heading['id'] }}">{{ $heading['text'] }}</a></li>
        @endforeach
    </ol>
</nav>
