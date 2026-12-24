{{-- An article's main headings as links, given $headings. The script marks the one being read. --}}
<nav class="box contents" aria-labelledby="contents-h">
    <h2 id="contents-h">{{ __('In this story') }}</h2>
    <ol>
        @foreach ($headings as $heading)
            <li><a href="#{{ $heading['id'] }}">{{ $heading['text'] }}</a></li>
        @endforeach
    </ol>
</nav>
